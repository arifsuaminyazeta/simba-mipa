<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\SemesterEvaluation;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SemesterEvaluationController extends Controller
{
    private const WARNING_MARGIN = 0.25;

    public function create(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'mahasiswa', 403);

        $scholarship = $this->activeScholarship($user);

        $evaluations = $user->semesterEvaluations()
            ->with('scholarship')
            ->orderByDesc('semester_ke')
            ->get();

        $latest = $evaluations->first();

        $blockReason = null;
        if (! $user->is_awardee) {
            $blockReason = 'Unggah KHS hanya untuk mahasiswa penerima beasiswa (awardee).';
        } elseif ($user->academic_status === 'lulus') {
            $blockReason = 'Status akademik Anda sudah lulus, pelaporan KHS dikunci.';
        } elseif (! $scholarship) {
            $blockReason = 'Data beasiswa aktif Anda belum ditemukan. Hubungi admin.';
        }

        return view('akademik.upload-khs', compact('scholarship', 'evaluations', 'latest', 'blockReason'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'mahasiswa' && $user->is_awardee, 403);

        if ($user->academic_status === 'lulus') {
            return back()->withErrors(['semester_ke' => 'Status akademik lulus, pelaporan KHS dikunci.']);
        }

        $scholarship = $this->activeScholarship($user);

        if (! $scholarship) {
            return back()->withErrors(['semester_ke' => 'Data beasiswa aktif Anda belum ditemukan.']);
        }

        $data = $request->validate([
            'semester_ke' => ['required', 'integer', 'between:1,14'],
            'ips_score' => ['required', 'numeric', 'between:0,4'],
            'ipk_score' => ['required', 'numeric', 'between:0,4'],
            'khs_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        $existing = SemesterEvaluation::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->where('semester_ke', $data['semester_ke'])
            ->first();

        if ($existing && $existing->verification_status !== 'revision') {
            return back()
                ->withErrors(['semester_ke' => 'KHS semester ini sudah pernah dilaporkan dan sedang diproses atau sudah terverifikasi.'])
                ->withInput();
        }

        $newFilePath = $request->file('khs_file')->store('khs', 'public');
        $ewsStatus = $this->calculateEws((float) $data['ipk_score'], (float) $scholarship->min_gpa);

        if ($existing && $existing->verification_status === 'revision') {
            if ($existing->khs_file && Storage::disk('public')->exists($existing->khs_file)) {
                Storage::disk('public')->delete($existing->khs_file);
            }

            $existing->update([
                'ips_score' => $data['ips_score'],
                'ipk_score' => $data['ipk_score'],
                'khs_file' => $newFilePath,
                'verification_status' => 'pending',
                'evaluator_notes' => null,
                'ews_status' => $ewsStatus,
            ]);

            return redirect()->route('akademik.upload')->with('success', 'Revisi KHS Semester ' . $data['semester_ke'] . ' berhasil dikirim ulang dan menunggu verifikasi Dosen PA.');
        }

        SemesterEvaluation::create([
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'semester_ke' => $data['semester_ke'],
            'ips_score' => $data['ips_score'],
            'ipk_score' => $data['ipk_score'],
            'khs_file' => $newFilePath,
            'verification_status' => 'pending',
            'ews_status' => $ewsStatus,
        ]);

        return redirect()->route('akademik.upload')->with('success', 'KHS berhasil dikirim dan menunggu verifikasi Dosen PA.');
    }

    public function monitoring(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === 'dosen_pa', 403);

        $search = trim((string) $request->input('search', ''));
        $ewsFilter = $request->input('ews', 'all');
        $verifFilter = $request->input('verif', 'all');

        $base = SemesterEvaluation::whereHas(
            'user',
            fn ($query) => $query->where('dosen_pa_id', $user->id)
        );

        $evaluations = (clone $base)
            ->with(['user', 'scholarship'])
            ->when($ewsFilter !== 'all', function ($query) use ($ewsFilter) {
                if ($ewsFilter === 'kritis') {
                    $query->whereIn('ews_status', ['kritis', 'revoked']);
                } else {
                    $query->where('ews_status', $ewsFilter);
                }
            })
            ->when($verifFilter !== 'all', fn ($query) => $query->where('verification_status', $verifFilter))
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . mb_strtolower($search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->whereHas('user', function ($u) use ($term) {
                        $u->whereRaw('LOWER(name) LIKE ?', [$term])
                          ->orWhereRaw('LOWER(nim_nip) LIKE ?', [$term]);
                    })->orWhereHas('scholarship', function ($s) use ($term) {
                        $s->whereRaw('LOWER(name) LIKE ?', [$term]);
                    });
                });
            })
            ->orderByDesc('semester_ke')
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        $safeCount = (clone $base)->where('ews_status', 'aman')->count();
        $warningCount = (clone $base)->where('ews_status', 'warning')->count();
        $criticalCount = (clone $base)->whereIn('ews_status', ['kritis', 'revoked'])->count();
        $totalCount = (clone $base)->count();

        return view('akademik.monitoring-khs', compact(
            'evaluations',
            'safeCount',
            'warningCount',
            'criticalCount',
            'totalCount',
            'ewsFilter',
            'verifFilter'
        ));
    }

    public function verify(Request $request, SemesterEvaluation $evaluation)
    {
        $user = $request->user();
        abort_unless($user->role === 'dosen_pa', 403);
        abort_unless($evaluation->user?->dosen_pa_id === $user->id, 403);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['verify', 'revision'])],
            'evaluator_notes' => ['nullable', 'required_if:decision,revision', 'string', 'max:2000'],
        ], [
            'decision.required' => 'Keputusan verifikasi KHS wajib dipilih.',
            'evaluator_notes.required_if' => 'Catatan revisi wajib diisi jika KHS dikembalikan untuk perbaikan.',
        ]);

        $evaluation->update([
            'verification_status' => $data['decision'] === 'verify' ? 'verified' : 'revision',
            'evaluator_notes' => $data['evaluator_notes'] ?? null,
        ]);

        $msg = $data['decision'] === 'verify'
            ? 'KHS mahasiswa berhasil diverifikasi.'
            : 'KHS dikembalikan kepada mahasiswa untuk revisi.';

        return redirect()->route('akademik.monitoring')->with('success', $msg);
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'verification_status' => ['nullable', Rule::in(['pending', 'verified', 'revision'])],
            'ews_status' => ['nullable', Rule::in(['aman', 'warning', 'kritis', 'revoked'])],
            'semester_ke' => ['nullable', 'integer', 'between:1,14'],
            'scholarship_id' => ['nullable', 'integer'],
            'major' => ['nullable', 'string', 'max:50'],
        ]);

        $evaluations = SemesterEvaluation::query()
            ->with(['user', 'scholarship'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%")
                            ->orWhere('nim_nip', 'ilike', "%{$search}%");
                    })->orWhereHas('scholarship', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%");
                    });
                });
            })
            ->when($filters['verification_status'] ?? null, fn ($q, $v) => $q->where('verification_status', $v))
            ->when($filters['ews_status'] ?? null, fn ($q, $v) => $q->where('ews_status', $v))
            ->when($filters['semester_ke'] ?? null, fn ($q, $v) => $q->where('semester_ke', $v))
            ->when($filters['scholarship_id'] ?? null, fn ($q, $v) => $q->where('scholarship_id', $v))
            ->when($filters['major'] ?? null, fn ($q, $v) => $q->whereHas('user', fn ($u) => $u->where('major', $v)))
            ->orderByDesc('semester_ke')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalEvaluations = SemesterEvaluation::count();
        $safeCount = SemesterEvaluation::where('ews_status', 'aman')->count();
        $warningCount = SemesterEvaluation::where('ews_status', 'warning')->count();
        $criticalCount = SemesterEvaluation::whereIn('ews_status', ['kritis', 'revoked'])->count();
        $pendingCount = SemesterEvaluation::where('verification_status', 'pending')->count();

        $scholarships = Scholarship::orderBy('name')->get(['id', 'name']);
        $majors = ['Ilmu Komputer', 'Matematika', 'Fisika', 'Kimia', 'Biologi'];

        return view('akademik.evaluasi', compact(
            'evaluations',
            'filters',
            'scholarships',
            'majors',
            'totalEvaluations',
            'safeCount',
            'warningCount',
            'criticalCount',
            'pendingCount'
        ));
    }

    private function calculateEws(float $ipk, float $minGpa): string
    {
        if (round($ipk, 2) < round($minGpa, 2)) {
            return 'kritis';
        }

        if (round($ipk, 2) < round($minGpa + self::WARNING_MARGIN, 2)) {
            return 'warning';
        }

        return 'aman';
    }

    private function activeScholarship(User $user): ?Scholarship
    {
        return ScholarshipApplication::with('scholarship')
            ->where('user_id', $user->id)
            ->where('status', 'awardee_confirmed')
            ->latest()
            ->first()
            ?->scholarship
            ?? $user->semesterEvaluations()->with('scholarship')->latest()->first()?->scholarship;
    }
}
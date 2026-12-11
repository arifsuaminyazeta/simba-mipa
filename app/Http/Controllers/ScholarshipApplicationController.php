<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScholarshipApplicationController extends Controller
{
    public function mahasiswaIndex(Request $request)
    {
        abort_unless($request->user()?->role === 'mahasiswa', 403);

        $applications = ScholarshipApplication::with('scholarship')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('pendaftaran.index', compact('applications'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()?->role === 'mahasiswa', 403);

        $scholarships =$this->openScholarships();
        $latestEvaluation =$request->user()->semesterEvaluations()->latest('semester_ke')->first();
        $latestGpa =$latestEvaluation?->ipk_score;

        return view('pendaftaran.create', compact('scholarships', 'latestEvaluation', 'latestGpa'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->role === 'mahasiswa', 403);

        $data = $request->validate([
            'scholarship_id' => ['required', 'exists:scholarships,id'],
            'gpa_score' => ['nullable', 'numeric', 'between:0,4'],
            'document_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'statement_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'achievement_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'motivation_letter_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'declaration' => ['accepted'],
        ]);

        $scholarship = Scholarship::findOrFail($data['scholarship_id']);
        $gpaScore = $this->validateEligibility($user, $scholarship, $data['gpa_score'] ?? null);

        ScholarshipApplication::create([
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'gpa_score' => $gpaScore,
            'document_file' => $request->file('document_file')->store('applications', 'public'),
            'statement_file' => $request->file('statement_file')->store('applications', 'public'),
            'achievement_file' => $request->hasFile('achievement_file')
                ? $request->file('achievement_file')->store('applications', 'public')
                : null,
            'motivation_letter_file' => $request->file('motivation_letter_file')->store('applications', 'public'),
            'status' => 'pending',
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Pengajuan beasiswa berhasil dikirim.');
    }

    public function edit(Request $request, ScholarshipApplication$application)
    {
        $this->authorizeStudentApplication($request,$application);
        abort_unless($application->status === 'pending', 422);

        $scholarships =$this->openScholarships();
        $latestEvaluation =$request->user()->semesterEvaluations()->latest('semester_ke')->first();
        $latestGpa =$latestEvaluation?->ipk_score;

        return view('pendaftaran.create', compact('application', 'scholarships', 'latestEvaluation', 'latestGpa'));
    }

    public function update(Request $request, ScholarshipApplication $application)
    {
        $user = $this->authorizeStudentApplication($request, $application);
        abort_unless($application->status === 'pending', 422);

        $data = $request->validate([
            'scholarship_id' => ['required', 'exists:scholarships,id'],
            'gpa_score' => ['nullable', 'numeric', 'between:0,4'],
            'document_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'statement_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'achievement_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'motivation_letter_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'declaration' => ['accepted'],
        ]);

        $scholarship = Scholarship::findOrFail($data['scholarship_id']);
        $gpaScore = $this->validateEligibility($user, $scholarship, $data['gpa_score'] ?? null, $application);

        $payload = [
            'scholarship_id' => $scholarship->id,
            'gpa_score' => $gpaScore,
        ];

        foreach (['document_file', 'statement_file', 'achievement_file', 'motivation_letter_file'] as $field) {
            if ($request->hasFile($field)) {
                if ($application->{$field}) {
                    Storage::disk('public')->delete($application->{$field});
                }

                $payload[$field] = $request->file($field)->store('applications', 'public');
            }
        }

        $application->update($payload);

        return redirect()->route('pendaftaran.show', $application)->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function destroy(Request $request, ScholarshipApplication $application)
    {
        $this->authorizeStudentApplication($request, $application);
        abort_unless($application->status === 'pending', 422);

        foreach (['document_file', 'statement_file', 'achievement_file', 'motivation_letter_file'] as $field) {
            if ($application->{$field}) {
                Storage::disk('public')->delete($application->{$field});
            }
        }

        $application->delete();

        return redirect()->route('pendaftaran.index')->with('success', 'Pengajuan beasiswa berhasil dibatalkan.');
    }

    public function uploadForm(Request $request, ScholarshipApplication$application)
    {
        $this->authorizeStudentApplication($request,$application);
        abort_unless($application->status === 'approved_by_admin', 422);

        return view('pendaftaran.upload', compact('application'));
    }

    public function uploadAcceptanceProof(Request $request, ScholarshipApplication$application)
    {
        $this->authorizeStudentApplication($request,$application);
        abort_unless($application->status === 'approved_by_admin', 422);

        $data =$request->validate([
            'acceptance_proof_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        $application->update([
            'acceptance_proof_file' => $request->file('acceptance_proof_file')
                ->store('acceptance-proofs', 'public'),
            'status' => 'loa_submitted',
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'LoA/SK berhasil diunggah.');
    }

    public function dosenIndex(Request $request)
    {
        abort_unless($request->user()?->role === 'dosen_pa', 403);

        $dosenId = $request->user()->id;
        $statusFilter = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));

        $verifiedStatuses = [
            'verified_by_dosen',
            'assessed_by_reviewer',
            'approved_by_admin',
            'rejected_by_admin',
            'loa_submitted',
            'awardee_confirmed',
        ];

        $baseQuery = ScholarshipApplication::whereHas(
            'user',
            fn ($query) => $query->where('dosen_pa_id', $dosenId)
        );

        $applications = (clone $baseQuery)
            ->with(['user', 'scholarship'])
            ->when($statusFilter !== 'all', function ($query) use ($statusFilter, $verifiedStatuses) {
                if ($statusFilter === 'pending') {
                    $query->where('status', 'pending');
                } elseif ($statusFilter === 'verified') {
                    $query->whereIn('status', $verifiedStatuses);
                } elseif ($statusFilter === 'rejected') {
                    $query->where('status', 'rejected_by_dosen');
                }
            })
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
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        $countPending = (clone $baseQuery)->where('status', 'pending')->count();
        $countVerified = (clone $baseQuery)->whereIn('status', $verifiedStatuses)->count();
        $countRejected = (clone $baseQuery)->where('status', 'rejected_by_dosen')->count();

        return view('verifikasi.awal', compact(
            'applications',
            'countPending',
            'countVerified',
            'countRejected',
            'statusFilter'
        ));
    }

    public function reviewerIndex(Request $request)
    {
        abort_unless($request->user()?->role === 'tim_penilai', 403);

        $statusFilter = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));
        $scholarshipId = $request->input('scholarship_id');

        $assessedStatuses = [
            'assessed_by_reviewer',
            'approved_by_admin',
            'rejected_by_admin',
            'loa_submitted',
            'awardee_confirmed',
        ];

        $baseQuery = ScholarshipApplication::query()
            ->whereIn('status', array_merge(['verified_by_dosen'], $assessedStatuses));

        $applications = (clone $baseQuery)
            ->with(['user', 'scholarship', 'reviewer'])
            ->when($statusFilter === 'pending', fn ($q) => $q->where('status', 'verified_by_dosen'))
            ->when($statusFilter === 'assessed', fn ($q) => $q->whereIn('status', $assessedStatuses))
            ->when(filled($scholarshipId), fn ($q) => $q->where('scholarship_id', $scholarshipId))
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($q) use ($term) {
                    $q->whereHas('user', function ($u) use ($term) {
                        $u->whereRaw('LOWER(name) LIKE ?', [$term])
                            ->orWhereRaw('LOWER(nim_nip) LIKE ?', [$term]);
                    })->orWhereHas('scholarship', function ($s) use ($term) {
                        $s->whereRaw('LOWER(name) LIKE ?', [$term]);
                    });
                });
            })
            ->orderByRaw("CASE WHEN status = 'verified_by_dosen' THEN 0 ELSE 1 END")
            ->orderByDesc('final_score')
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        $countWaiting = ScholarshipApplication::where('status', 'verified_by_dosen')->count();
        $countAssessed = ScholarshipApplication::whereIn('status', $assessedStatuses)->count();
        $scholarships = Scholarship::orderBy('name')->get(['id', 'name']);

        return view('penilaian.index', compact(
            'applications',
            'countWaiting',
            'countAssessed',
            'statusFilter',
            'scholarships'
        ));
    }

    public function assessByReviewer(Request $request, ScholarshipApplication $application)
    {
        $reviewer = $request->user();
        abort_unless($reviewer?->role === 'tim_penilai', 403);
        abort_unless($application->status === 'verified_by_dosen', 422);

        $application->loadMissing('scholarship');

        $data = $request->validate([
            'achievement_score' => ['required', 'numeric', 'between:0,100'],
            'motivation_score' => ['required', 'numeric', 'between:0,100'],
            'reviewer_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'achievement_score.required' => 'Skor Prestasi & Keaktifan wajib diisi (0–100).',
            'achievement_score.between' => 'Skor Prestasi & Keaktifan harus berada di rentang 0 sampai 100.',
            'motivation_score.required' => 'Skor Motivation Letter wajib diisi (0–100).',
            'motivation_score.between' => 'Skor Motivation Letter harus berada di rentang 0 sampai 100.',
        ]);

        $academicWeight = (int) ($application->scholarship->academic_weight ?? 40);
        $achievementWeight = (int) ($application->scholarship->achievement_weight ?? 30);
        $motivationWeight = (int) ($application->scholarship->motivation_weight ?? 30);

        $academicScore = ScholarshipApplication::calculateAcademicScore((float) $application->gpa_score);
        $achievementScore = round((float) $data['achievement_score'], 2);
        $motivationScore = round((float) $data['motivation_score'], 2);
        $finalScore = ScholarshipApplication::calculateFinalScore(
            $academicScore,
            $achievementScore,
            $motivationScore,
            $academicWeight,
            $achievementWeight,
            $motivationWeight
        );

        $application->update([
            'academic_score' => $academicScore,
            'achievement_score' => $achievementScore,
            'motivation_score' => $motivationScore,
            'academic_weight' => $academicWeight,
            'achievement_weight' => $achievementWeight,
            'motivation_weight' => $motivationWeight,
            'final_score' => $finalScore,
            'reviewer_notes' => $data['reviewer_notes'] ?? null,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'status' => 'assessed_by_reviewer',
        ]);

        return redirect()
            ->route('penilaian.index')
            ->with('success', "Penilaian berhasil disimpan (Skor Akhir: {$finalScore}) dan diteruskan ke Admin untuk pemeringkatan kuota.");
    }

    public function adminIndex(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['all', 'pending', 'approved', 'rejected'])],
            'scholarship_id' => ['nullable', 'integer', 'exists:scholarships,id'],
        ]);
        $search = trim((string) ($filters['search'] ?? ''));
        $statusFilter = $filters['status'] ?? 'all';
        $scholarshipId = $filters['scholarship_id'] ?? null;

        $applicationsForStatuses = function (array $statuses, string $pageName, bool $orderByScore = false) use ($search, $scholarshipId) {
            return ScholarshipApplication::with(['user', 'scholarship', 'reviewer'])
                ->whereIn('status', $statuses)
                ->when($scholarshipId, fn ($q) => $q->where('scholarship_id', $scholarshipId))
                ->when($search !== '', function ($query) use ($search) {
                    $term = '%'.mb_strtolower($search).'%';
                    $query->whereHas('user', fn ($userQuery) => $userQuery
                        ->whereRaw('LOWER(name) LIKE ?', [$term]));
                })
                ->when(
                    $orderByScore,
                    fn ($q) => $q->orderBy('scholarship_id')->orderByDesc('final_score')->orderByDesc('gpa_score')->orderBy('created_at'),
                    fn ($q) => $q->latest()
                )
                ->paginate(10, ['*'], $pageName)
                ->withQueryString();
        };

        $showPending = in_array($statusFilter, ['all', 'pending'], true);
        $showApproved = in_array($statusFilter, ['all', 'approved'], true);
        $showRejected = in_array($statusFilter, ['all', 'rejected'], true);

        $recommendationApplications = $showPending
            ? $applicationsForStatuses(['assessed_by_reviewer'], 'recommendations_page', true)
            : null;
        $loaApplications = $showPending
            ? $applicationsForStatuses(['loa_submitted'], 'loa_page')
            : null;
        $approvedApplications = $showApproved
            ? $applicationsForStatuses(['approved_by_admin', 'awardee_confirmed'], 'approved_page')
            : null;
        $rejectedApplications = $showRejected
            ? $applicationsForStatuses(['rejected_by_admin'], 'rejected_page')
            : null;

        // Compute dynamic ranking per scholarship among all scored applications
        $ranksByAppId = $this->computeScholarshipRanks($scholarshipId ? [(int) $scholarshipId] : null);

        $countPending = ScholarshipApplication::whereIn('status', ['assessed_by_reviewer', 'loa_submitted'])->count();
        $countApproved = ScholarshipApplication::whereIn('status', ['approved_by_admin', 'awardee_confirmed'])->count();
        $countRejected = ScholarshipApplication::where('status', 'rejected_by_admin')->count();
        $scholarships = Scholarship::orderBy('name')->get(['id', 'name', 'quota']);
        $selectedScholarship = $scholarshipId ? $scholarships->firstWhere('id', (int) $scholarshipId) : null;

        return view('verifikasi.akhir', compact(
            'recommendationApplications',
            'loaApplications',
            'approvedApplications',
            'rejectedApplications',
            'ranksByAppId',
            'scholarships',
            'selectedScholarship',
            'countPending',
            'countApproved',
            'countRejected',
            'statusFilter'
        ));
    }

    public function show(Request $request, ScholarshipApplication $application)
    {
        $user = $request->user();
        abort_unless(in_array($user?->role, ['admin', 'dosen_pa', 'tim_penilai', 'mahasiswa'], true), 403);

        $application->load(['user', 'scholarship', 'reviewer']);

        $ranksMap = $this->computeScholarshipRanks([$application->scholarship_id]);
        $computedRank = $application->rank ?? ($ranksMap[$application->id]['rank'] ?? null);
        $totalRanked = $ranksMap[$application->id]['total'] ?? 0;

        if ($user->role === 'mahasiswa') {
            abort_unless($application->user_id === $user->id, 403);

            return view('pendaftaran.show', compact('application', 'computedRank', 'totalRanked'));
        }

        if ($user->role === 'dosen_pa') {
            abort_unless($application->user?->dosen_pa_id === $user->id, 403);
        }

        if ($user->role === 'tim_penilai') {
            abort_unless(in_array($application->status, [
                'verified_by_dosen',
                'assessed_by_reviewer',
                'approved_by_admin',
                'rejected_by_admin',
                'loa_submitted',
                'awardee_confirmed',
            ], true), 403);
        }

        return view('verifikasi.detail', compact('application', 'computedRank', 'totalRanked'));
    }

    public function verifyByDosen(Request $request, ScholarshipApplication $application)
    {
        $user = $request->user();
        abort_unless($user?->role === 'dosen_pa', 403);
        abort_unless($application->user?->dosen_pa_id === $user->id, 403);
        abort_unless($application->status === 'pending', 422);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['verify', 'reject'])],
            'dosen_notes' => ['nullable', 'required_if:decision,reject', 'string', 'max:2000'],
        ], [
            'decision.required' => 'Keputusan verifikasi wajib dipilih.',
            'dosen_notes.required_if' => 'Alasan penolakan wajib diisi pada catatan verifikasi.',
        ]);

        $application->update([
            'status' => $data['decision'] === 'verify' ? 'verified_by_dosen' : 'rejected_by_dosen',
            'dosen_notes' => $data['dosen_notes'] ?? null,
        ]);

        $message = $data['decision'] === 'verify'
            ? 'Berkas mahasiswa berhasil diverifikasi dan diteruskan ke Tim Penilai.'
            : 'Berkas mahasiswa telah ditolak beserta catatan revisi.';

        return redirect()->route('verifikasi.awal')->with('success', $message);
    }

    public function verifyByAdmin(Request $request, ScholarshipApplication $application)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        abort_unless(in_array($application->status, ['assessed_by_reviewer', 'loa_submitted'], true), 422);

        $application->loadMissing('scholarship');

        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'award_start_date' => [
                Rule::requiredIf($application->status === 'loa_submitted' && $request->input('decision') === 'approve'),
                'nullable',
                'date',
            ],
            'recommendation_letter_file' => [
                $application->status === 'assessed_by_reviewer' && $request->input('decision') === 'approve' ? 'required' : 'nullable',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ]);

        if ($application->status === 'assessed_by_reviewer') {
            $ranksMap = $this->computeScholarshipRanks([$application->scholarship_id]);
            $currentRank = $ranksMap[$application->id]['rank'] ?? null;

            if ($data['decision'] === 'approve' && $application->scholarship->quota !== null) {
                $usedQuota = ScholarshipApplication::where('scholarship_id', $application->scholarship_id)
                    ->whereIn('status', ['approved_by_admin', 'loa_submitted', 'awardee_confirmed'])
                    ->count();

                if ($usedQuota >= $application->scholarship->quota) {
                    return back()->withErrors([
                        'decision' => "Kuota beasiswa ini ({$application->scholarship->quota} orang) sudah terpenuhi. Pendaftar ini tidak dapat disetujui.",
                    ])->withInput();
                }
            }

            $payload = [
                'status' => $data['decision'] === 'approve' ? 'approved_by_admin' : 'rejected_by_admin',
                'admin_notes' => $data['admin_notes'] ?? ($data['decision'] === 'reject' ? 'Tidak lolos kuota seleksi fakultas.' : null),
                'rank' => $currentRank,
            ];

            if ($data['decision'] === 'approve') {
                $payload['recommendation_letter_file'] = $request->file('recommendation_letter_file')
                    ->store('recommendations', 'public');
            }

            $application->update($payload);
        } else {
            if ($data['decision'] === 'approve') {
                if (! $application->scholarship->duration_months) {
                    return back()->withErrors([
                        'award_start_date' => 'Durasi beasiswa belum diatur. Atur durasi sebelum menetapkan Awardee.',
                    ])->withInput();
                }

                if (! $application->acceptance_proof_file) {
                    return back()->withErrors(['decision' => 'Bukti kelolosan (LoA/SK) belum diunggah.']);
                }

                DB::transaction(function () use ($application, $data) {
                    $application->update([
                        'status' => 'awardee_confirmed',
                        'award_start_date' => $data['award_start_date'],
                        'award_duration_months' => $application->scholarship->duration_months,
                        'admin_notes' => $data['admin_notes'] ?? $application->admin_notes,
                    ]);

                    $application->user->update([
                        'is_awardee' => true,
                        'is_alumni_awardee' => false,
                    ]);
                });
            } else {
                $application->update([
                    'status' => 'rejected_by_admin',
                    'admin_notes' => $data['admin_notes'] ?? $application->admin_notes,
                ]);
            }
        }

        return redirect()->route('verifikasi.akhir')->with('success', 'Keputusan Admin berhasil disimpan.');
    }

    public function adminRankings(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $filters = $request->validate([
            'scholarship_id' => ['nullable', 'integer', 'exists:scholarships,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $scholarshipId = $filters['scholarship_id'] ?? null;
        $search = trim((string) ($filters['search'] ?? ''));

        $allScholarships = Scholarship::orderBy('name')->get(['id', 'name', 'provider', 'quota', 'status']);

        $scholarships = Scholarship::query()
            ->when($scholarshipId, fn ($q) => $q->where('id', $scholarshipId))
            ->with([
                'applications' => function ($query) {
                    $query->with(['user', 'reviewer'])
                        ->whereNotNull('final_score')
                        ->whereIn('status', [
                            'assessed_by_reviewer',
                            'approved_by_admin',
                            'rejected_by_admin',
                            'loa_submitted',
                            'awardee_confirmed',
                        ])
                        ->orderByDesc('final_score')
                        ->orderByDesc('gpa_score')
                        ->orderBy('created_at');
                },
            ])
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get()
            ->map(function (Scholarship $scholarship) use ($search) {
                $ranked = $scholarship->applications->values()->map(function (ScholarshipApplication $app, int $idx) {
                    $app->setAttribute('computed_rank', $idx + 1);

                    return $app;
                });

                if ($search !== '') {
                    $needle = mb_strtolower($search);
                    $ranked = $ranked->filter(function (ScholarshipApplication $app) use ($needle) {
                        return str_contains(mb_strtolower((string) $app->user?->name), $needle)
                            || str_contains(mb_strtolower((string) $app->user?->nim_nip), $needle);
                    })->values();
                }

                $scholarship->setRelation('rankedApplications', $ranked);
                $scholarship->setAttribute('total_scored_count', $scholarship->applications->count());
                $scholarship->setAttribute(
                    'pending_outside_quota_count',
                    $scholarship->quota !== null
                        ? $scholarship->applications->values()->filter(
                            fn (ScholarshipApplication $app, int $idx) => ($idx + 1) > $scholarship->quota && $app->status === 'assessed_by_reviewer'
                        )->count()
                        : 0
                );

                return $scholarship;
            });

        return view('verifikasi.peringkat', compact('scholarships', 'allScholarships', 'scholarshipId', 'search'));
    }

    public function finalizeQuota(Request $request, Scholarship $scholarship)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        if ($scholarship->quota === null) {
            return back()->with('error', 'Beasiswa ini tidak memiliki batas kuota.');
        }

        $scored = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->whereIn('status', ['assessed_by_reviewer', 'approved_by_admin', 'loa_submitted', 'awardee_confirmed'])
            ->orderByDesc('final_score')
            ->orderByDesc('gpa_score')
            ->orderBy('created_at')
            ->get();

        $rejectedCount = 0;

        DB::transaction(function () use ($scored, $scholarship, &$rejectedCount): void {
            foreach ($scored as $index => $app) {
                $rank = $index + 1;

                if ($rank > $scholarship->quota && $app->status === 'assessed_by_reviewer') {
                    $app->update([
                        'rank' => $rank,
                        'status' => 'rejected_by_admin',
                        'admin_notes' => 'Tidak lolos kuota seleksi fakultas (Peringkat #'.$rank.' dari kuota '.$scholarship->quota.').',
                    ]);
                    $rejectedCount++;
                } elseif ($app->rank !== $rank) {
                    $app->update(['rank' => $rank]);
                }
            }
        });

        return back()->with('success', "Pemeringkatan kuota {$scholarship->name} diperbarui. {$rejectedCount} pendaftar di luar kuota ({$scholarship->quota} besar) ditetapkan tidak lolos kuota.");
    }

    /**
     * @param  array<int>|null  $scholarshipIds
     * @return array<int, array{rank: int, total: int}>
     */
    private function computeScholarshipRanks(?array $scholarshipIds = null): array
    {
        $query = ScholarshipApplication::query()
            ->whereNotNull('final_score')
            ->whereIn('status', [
                'assessed_by_reviewer',
                'approved_by_admin',
                'rejected_by_admin',
                'loa_submitted',
                'awardee_confirmed',
            ])
            ->when($scholarshipIds !== null, fn ($q) => $q->whereIn('scholarship_id', $scholarshipIds))
            ->orderBy('scholarship_id')
            ->orderByDesc('final_score')
            ->orderByDesc('gpa_score')
            ->orderBy('created_at')
            ->get(['id', 'scholarship_id']);

        $result = [];

        foreach ($query->groupBy('scholarship_id') as $group) {
            $total = $group->count();
            foreach ($group->values() as $idx => $item) {
                $result[$item->id] = [
                    'rank' => $idx + 1,
                    'total' => $total,
                ];
            }
        }

        return $result;
    }

    public function replaceRecommendation(Request $request, ScholarshipApplication $application)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        abort_unless(in_array($application->status, ['approved_by_admin', 'loa_submitted', 'awardee_confirmed'], true), 422);

        $request->validate([
            'recommendation_letter_file' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        if ($application->recommendation_letter_file && Storage::disk('public')->exists($application->recommendation_letter_file)) {
            Storage::disk('public')->delete($application->recommendation_letter_file);
        }

        $application->update([
            'recommendation_letter_file' => $request->file('recommendation_letter_file')->store('recommendations', 'public'),
        ]);

        return back()->with('success', 'Surat rekomendasi berhasil diperbarui.');
    }

    public function downloadRecommendation(Request $request, ScholarshipApplication$application)
    {
        $user =$this->authorizeStudentApplication($request,$application);
        abort_unless(in_array($application->status, ['approved_by_admin', 'loa_submitted', 'awardee_confirmed'], true), 404);
        abort_unless($application->recommendation_letter_file, 404);

        $disk = Storage::disk('public');
        abort_unless(
            $disk->exists($application->recommendation_letter_file),
            404,
            'File surat rekomendasi tidak ditemukan. Minta Admin mengunggah ulang berkas.'
        );

        return $disk->download(
            $application->recommendation_letter_file,
            basename($application->recommendation_letter_file)
        );
    }

    private function openScholarships()
    {
        return Scholarship::where('status', 'open')
            ->whereDate('open_date', '<=', today())
            ->whereDate('close_date', '>=', now()->toDateString())
            ->latest()
            ->get();
    }

    private function latestGpa(User $user): ?float
    {
        $score =$user->semesterEvaluations()
            ->whereNotNull('ipk_score')
            ->latest()
            ->value('ipk_score');

        return $score === null ? null : (float) $score;
    }

    private function authorizeStudentApplication(Request $request, ScholarshipApplication$application): User
    {
        $user =$request->user();
        abort_unless($user?->role === 'mahasiswa', 403);
        abort_unless($application->user_id ===$user->id, 403);

        return $user;
    }
    private function validateEligibility(
        User $user,
        Scholarship $scholarship,
        ?float $submittedGpa,
        ?ScholarshipApplication $currentApplication = null
    ): float {
        if (! $user->dosen_pa_id) {
            throw ValidationException::withMessages([
                'scholarship_id' => 'Akun Anda belum dipetakan ke Dosen Pembimbing Akademik (PA). Silakan hubungi Admin Subbag Kemahasiswaan terlebih dahulu sebelum mengajukan beasiswa.',
            ]);
        }

        if ($user->hasActiveScholarship()) {
            $activeApp = $user->activeAwardeeApplication();
            $endDate = $activeApp?->expectedEndDate();
            $until = $endDate ? ' hingga '.$endDate->translatedFormat('d F Y') : '';

            throw ValidationException::withMessages([
                'scholarship_id' => "Anda masih menerima beasiswa aktif{$until} dan belum dapat mendaftar beasiswa baru sampai masa beasiswa berakhir.",
            ]);
        }

        if ($user->academic_status === 'lulus') {
            throw ValidationException::withMessages([
                'scholarship_id' => 'Mahasiswa yang sudah lulus tidak dapat mendaftar beasiswa baru.',
            ]);
        }

        if (
            $scholarship->status !== 'open'
            || $scholarship->open_date->gt(today())
            || $scholarship->close_date->lt(today())
        ) {
            throw ValidationException::withMessages([
                'scholarship_id' => 'Pendaftaran beasiswa ini sudah ditutup.',
            ]);
        }

        $gpa = $this->latestGpa($user) ?? $submittedGpa;
        if ($gpa === null || $gpa < (float) $scholarship->min_gpa) {
            throw ValidationException::withMessages([
                'scholarship_id' => $gpa === null
                    ? 'IPK terbaru belum tersedia.'
                    : 'IPK Anda belum memenuhi syarat minimal beasiswa ini.',
            ]);
        }

        $duplicate = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->when($currentApplication, fn ($query) => $query->where('id', '!=', $currentApplication->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'scholarship_id' => 'Anda sudah pernah mengajukan beasiswa ini.',
            ]);
        }

        return $gpa;
    }
}
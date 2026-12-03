<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private const MAJORS = ['Ilmu Komputer', 'Matematika', 'Fisika', 'Kimia', 'Biologi'];

    private const ACADEMIC_STATUSES = ['aktif', 'cuti', 'lulus'];

    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $filters = $request->validate([
            'tab' => ['nullable', Rule::in(['dosen_pa', 'mahasiswa'])],
            'search' => ['nullable', 'string', 'max:100'],
            'major' => ['nullable', Rule::in(self::MAJORS)],
            'academic_status' => ['nullable', Rule::in(self::ACADEMIC_STATUSES)],
            'student_category' => ['nullable', Rule::in(['umum', 'awardee', 'alumni_awardee'])],
        ]);

        $hasStudentFilter = filled($filters['search'] ?? null)
            || filled($filters['major'] ?? null)
            || filled($filters['academic_status'] ?? null)
            || filled($filters['student_category'] ?? null)
            || $request->filled('students_page');

        $activeTab = $filters['tab'] ?? ($hasStudentFilter ? 'mahasiswa' : 'dosen_pa');
        $majors = self::MAJORS;

        $lecturers = User::query()
            ->where('role', 'dosen_pa')
            ->withCount([
                'advisees as active_advisees_count' => fn ($query) => $query
                    ->where('role', 'mahasiswa')
                    ->where('academic_status', 'aktif'),
            ])
            ->orderBy('major')
            ->orderBy('name')
            ->paginate(10, ['*'], 'lecturers_page')
            ->withQueryString();

        $activeAdvisors = User::query()
            ->where('role', 'dosen_pa')
            ->where('is_active', true)
            ->orderBy('major')
            ->orderBy('name')
            ->get(['id', 'name', 'major']);

        $studentQuery = User::query()
            ->where('role', 'mahasiswa')
            ->with(['academicAdvisor', 'latestConfirmedScholarshipApplication.scholarship'])
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $search = trim($filters['search']);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('nim_nip', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['major'] ?? null, fn ($query, string $major) => $query->where('major', $major))
            ->when($filters['academic_status'] ?? null, fn ($query, string $status) => $query->where('academic_status', $status))
            ->when($filters['student_category'] ?? null, function ($query, string $category) {
                if ($category === 'umum') {
                    $query->where('is_awardee', false)
                        ->where('is_alumni_awardee', false);
                } elseif ($category === 'awardee') {
                    $query->where('is_awardee', true)
                        ->where('is_alumni_awardee', false)
                        ->where('academic_status', '!=', 'lulus');
                } else {
                    $query->where(function ($subQuery) {
                        $subQuery->where('is_alumni_awardee', true)
                            ->orWhere(function ($legacyQuery) {
                                $legacyQuery->where('is_awardee', true)
                                    ->where('academic_status', 'lulus');
                            });
                    });
                }
            });

        $activeStudentQuery = (clone $studentQuery)->where('academic_status', 'aktif');
        $activeStudentCount = (clone $activeStudentQuery)->count();
        $assignedStudentCount = (clone $activeStudentQuery)->whereNotNull('dosen_pa_id')->count();
        $unassignedStudentCount = $activeStudentCount - $assignedStudentCount;

        $students = $studentQuery
            ->orderBy('major')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact(
            'activeTab',
            'lecturers',
            'activeAdvisors',
            'majors',
            'activeStudentCount',
            'assignedStudentCount',
            'unassignedStudentCount',
            'students'
        ));
    }

    public function editStudent(Request $request, User $student)
    {
        $this->ensureAdmin($request);
        abort_unless($student->role === 'mahasiswa', 404);

        $advisors = User::query()
            ->where('role', 'dosen_pa')
            ->where('is_active', true)
            ->orderBy('major')
            ->orderBy('name')
            ->get();

        $category = $student->is_alumni_awardee || ($student->is_awardee && $student->academic_status === 'lulus')
            ? 'alumni_awardee'
            : ($student->is_awardee ? 'awardee' : 'umum');

        return view('users.edit-student', compact('student', 'advisors', 'category'));
    }

    public function updateStudent(Request $request, User $student)
    {
        $this->ensureAdmin($request);
        abort_unless($student->role === 'mahasiswa', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->id)],
            'nim_nip' => ['required', 'string', 'max:255', Rule::unique('users', 'nim_nip')->ignore($student->id)],
            'major' => ['required', Rule::in(self::MAJORS)],
            'phone' => ['nullable', 'string', 'max:30'],
            'student_category' => ['required', Rule::in(['umum', 'awardee', 'alumni_awardee'])],
            'academic_status' => ['required', Rule::in(self::ACADEMIC_STATUSES)],
            'award_start_date' => ['nullable', 'date'],
            'dosen_pa_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query
                ->where('role', 'dosen_pa')
                ->where(function ($advisorQuery) use ($student) {
                    $advisorQuery->where('is_active', true);
                    if ($student->dosen_pa_id !== null) {
                        $advisorQuery->orWhere('id', $student->dosen_pa_id);
                    }
                }))],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $category = $data['student_category'];
        unset($data['student_category']);
        if ($data['academic_status'] === 'lulus' && $category === 'awardee') {
            $category = 'alumni_awardee';
        }
        $hasAwardStartDate = array_key_exists('award_start_date', $data);
        $awardStartDate = $data['award_start_date'] ?? null;
        unset($data['award_start_date']);

        $data['is_awardee'] = $category === 'awardee';
        $data['is_alumni_awardee'] = $category === 'alumni_awardee';
        $data['dosen_pa_id'] = $data['academic_status'] === 'lulus'
            ? null
            : ($data['dosen_pa_id'] ?? null);
        $data['is_active'] = $request->boolean('is_active');

        $awardeeApplication = null;

        if ($hasAwardStartDate) {
            $awardeeApplication = $student->latestConfirmedScholarshipApplication()
                ->with('scholarship')
                ->first();

            if (! $awardeeApplication) {
                throw ValidationException::withMessages([
                    'award_start_date' => 'Tidak ditemukan pengajuan beasiswa terkonfirmasi untuk mahasiswa ini.',
                ]);
            }
        }

        DB::transaction(function () use ($student, $data, $hasAwardStartDate, $awardStartDate, $awardeeApplication): void {
            $student->update($data);

            if ($hasAwardStartDate && $awardeeApplication) {
                $awardeeApplication->update([
                    'award_start_date' => $awardStartDate,
                    'award_duration_months' => $awardStartDate
                        ? ($awardeeApplication->award_duration_months ?? $awardeeApplication->scholarship->duration_months)
                        : $awardeeApplication->award_duration_months,
                ]);
            }
        });

        return redirect()
            ->route('users.index', ['student_category' => $category])
            ->with('success', 'Data dan status mahasiswa berhasil diperbarui.');
    }

    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        return view('users.create', [
            'lecturer' => null,
            'majors' => self::MAJORS,
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nim_nip' => ['required', 'string', 'max:255', 'unique:users,nim_nip'],
            'major' => ['required', Rule::in(self::MAJORS)],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            ...$data,
            'role' => 'dosen_pa',
            'academic_status' => 'aktif',
            'is_awardee' => false,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun Dosen PA berhasil dibuat.');
    }

    public function edit(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        $this->ensureLecturer($user);

        return view('users.create', [
            'lecturer' => $user,
            'majors' => self::MAJORS,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        $this->ensureLecturer($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'nim_nip' => ['required', 'string', 'max:255', Rule::unique('users', 'nim_nip')->ignore($user->id)],
            'major' => ['required', Rule::in(self::MAJORS)],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun Dosen PA berhasil diperbarui.');
    }

    public function updateAcademicStatus(Request $request, User $user)
    {
        $this->ensureAdmin($request);
        abort_unless($user->role === 'mahasiswa', 404);

        $validated = $request->validate([
            'academic_status' => ['required', Rule::in(self::ACADEMIC_STATUSES)],
        ]);

        $statusChanges = [
            'academic_status' => $validated['academic_status'],
            'dosen_pa_id' => $validated['academic_status'] === 'lulus' ? null : $user->dosen_pa_id,
        ];
        if ($validated['academic_status'] === 'lulus' && $user->is_awardee) {
            $statusChanges['is_awardee'] = false;
            $statusChanges['is_alumni_awardee'] = true;
        }
        $user->update($statusChanges);

        return redirect()
            ->back()
            ->with('success', "Status akademik {$user->name} berhasil diubah menjadi {$validated['academic_status']}.");
    }

    public function toggleActive(Request $request, User $user)
    {
        $this->ensureAdmin($request);

        if ($request->user()->id === $user->id) {
            return redirect()
                ->back()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = ! (bool) $user->is_active;

        $user->update([
            'is_active' => $newStatus,
        ]);

        $statusLabel = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->back()
            ->with('success', "Akun {$user->name} berhasil {$statusLabel}.");
    }

    public function advisees(Request $request, User $dosen)
    {
        $this->ensureAdmin($request);
        $this->ensureLecturer($dosen);

        $students = User::query()
            ->where('role', 'mahasiswa')
            ->where('academic_status', 'aktif')
            ->with('academicAdvisor')
            ->orderBy('major')
            ->orderBy('name')
            ->get();

        $assignedStudentIds = $dosen->advisees()
            ->where('role', 'mahasiswa')
            ->where('academic_status', 'aktif')
            ->pluck('id')
            ->all();

        return view('users.advisees', compact('dosen', 'students', 'assignedStudentIds'));
    }

    public function updateAdvisees(Request $request, User $dosen)
    {
        $this->ensureAdmin($request);
        $this->ensureLecturer($dosen);

        $validated = $request->validate([
            'student_ids' => ['sometimes', 'array'],
            'student_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'mahasiswa')
                        ->where('academic_status', 'aktif');
                }),
            ],
        ]);

        DB::transaction(function () use ($dosen, $validated): void {
            User::query()
                ->where('dosen_pa_id', $dosen->id)
                ->where('role', 'mahasiswa')
                ->where('academic_status', 'aktif')
                ->update(['dosen_pa_id' => null]);

            if (! empty($validated['student_ids'])) {
                User::query()
                    ->whereIn('id', $validated['student_ids'])
                    ->where('role', 'mahasiswa')
                    ->where('academic_status', 'aktif')
                    ->update(['dosen_pa_id' => $dosen->id]);
            }
        });

        return redirect()
            ->route('users.advisees', $dosen)
            ->with('success', 'Pemetaan mahasiswa bimbingan berhasil diperbarui.');
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }

    private function ensureLecturer(User $user): void
    {
        abort_unless($user->role === 'dosen_pa', 404);
    }
}

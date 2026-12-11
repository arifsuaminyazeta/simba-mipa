<?php

namespace App\Http\Controllers;

use App\Models\AlumniTracer;
use App\Models\Announcement;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\SemesterEvaluation;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const FMIPA_MAJORS = ['Ilmu Komputer', 'Matematika', 'Fisika', 'Kimia', 'Biologi'];

    public function admin(Request $request)
    {
        $admin =$request->user();
        abort_unless($admin &&$admin->role === 'admin', 403);

        $totalApplications = ScholarshipApplication::query()->count();$openScholarshipsCount = Scholarship::query()->where('status', 'open')->count();

        $pendingFinalVerificationsQuery = ScholarshipApplication::query()
            ->whereIn('status', ['assessed_by_reviewer', 'loa_submitted']);

        $pendingFinalVerificationsCount = (clone$pendingFinalVerificationsQuery)->count();

        $pendingFinalApplications = (clone$pendingFinalVerificationsQuery)
            ->with(['user', 'scholarship'])
            ->latest()
            ->take(6)
            ->get();

        $ewsAlertsCount = SemesterEvaluation::query()
            ->whereIn('ews_status', ['warning', 'kritis'])
            ->count();

        $activeAwardeesCount = User::query()
            ->where('role', 'mahasiswa')
            ->where('is_awardee', true)
            ->where('academic_status', 'aktif')
            ->count();

        $alumniAwardeesCount = User::query()
            ->where('role', 'mahasiswa')
            ->where(function ($query) {
                $query->where('is_alumni_awardee', true)
                    ->orWhere(function ($legacyQuery) {
                        $legacyQuery->where('is_awardee', true)
                            ->where('academic_status', 'lulus');
                    });
            })
            ->count();

        $tracerSubmittedCount = AlumniTracer::query()
            ->whereHas('user', fn ($q) => $q
                ->where('academic_status', 'lulus')
                ->where(fn ($userQuery) => $userQuery
                    ->where('is_awardee', true)
                    ->orWhere('is_alumni_awardee', true)))
            ->count();

        $awardeesByMajor = User::query()
            ->where('role', 'mahasiswa')
            ->where('is_awardee', true)
            ->where('academic_status', 'aktif')
            ->selectRaw('major, count(*) as total')
            ->groupBy('major')
            ->pluck('total', 'major');

        $ewsByMajor = SemesterEvaluation::query()
            ->join('users', 'users.id', '=', 'semester_evaluations.user_id')
            ->whereIn('semester_evaluations.ews_status', ['warning', 'kritis'])
            ->selectRaw('users.major, count(*) as total')
            ->groupBy('users.major')
            ->pluck('total', 'major');

        $majorStats = collect(self::FMIPA_MAJORS)->map(function (string$major) use ($awardeesByMajor,$ewsByMajor) {
            return [
                'major' => $major,
                'awardees' => (int) ($awardeesByMajor[$major] ?? 0),
                'ews' => (int) ($ewsByMajor[$major] ?? 0),
            ];
        });

        $recentEwsEvaluations = SemesterEvaluation::query()
            ->with(['user', 'scholarship'])
            ->whereIn('ews_status', ['warning', 'kritis'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', [
            'admin' => $admin,
            'totalApplications' => $totalApplications,
            'openScholarshipsCount' => $openScholarshipsCount,
            'pendingFinalVerificationsCount' => $pendingFinalVerificationsCount,
            'pendingFinalApplications' => $pendingFinalApplications,
            'ewsAlertsCount' => $ewsAlertsCount,
            'activeAwardeesCount' => $activeAwardeesCount,
            'alumniAwardeesCount' => $alumniAwardeesCount,
            'tracerSubmittedCount' => $tracerSubmittedCount,
            'majorStats' => $majorStats,
            'recentEwsEvaluations' => $recentEwsEvaluations,
        ]);
    }

    public function dosen(Request $request)
    {
        $dosen =$request->user();
        abort_unless($dosen &&$dosen->role === 'dosen_pa', 403);

        $adviseesQuery = User::query()
            ->where('role', 'mahasiswa')
            ->where('dosen_pa_id', $dosen->id);

        $totalAdvisees = (clone$adviseesQuery)->count();
        $activeAwardeesCount = (clone$adviseesQuery)
            ->where('is_awardee', true)
            ->where('academic_status', 'aktif')
            ->count();

        $pendingApplicationsQuery = ScholarshipApplication::query()
            ->where('status', 'pending')
            ->whereHas('user', fn ($q) => $q->where('dosen_pa_id',$dosen->id));

        $pendingVerificationsCount = (clone$pendingApplicationsQuery)->count();

        $pendingApplications = (clone$pendingApplicationsQuery)
            ->with(['user', 'scholarship'])
            ->latest()
            ->take(5)
            ->get();

        $ewsAlertsCount = SemesterEvaluation::query()
            ->whereIn('ews_status', ['warning', 'kritis'])
            ->whereHas('user', fn ($q) => $q->where('dosen_pa_id',$dosen->id))
            ->count();

        $pendingKhsCount = SemesterEvaluation::query()
            ->where('verification_status', 'pending')
            ->whereHas('user', fn ($q) => $q->where('dosen_pa_id',$dosen->id))
            ->count();

        $recentEvaluations = SemesterEvaluation::query()
            ->with(['user', 'scholarship'])
            ->whereHas('user', fn ($q) => $q->where('dosen_pa_id',$dosen->id))
            ->latest()
            ->take(5)
            ->get();

        $advisees = (clone$adviseesQuery)
            ->with(['semesterEvaluations' => fn ($q) =>$q->latest('semester_ke')->latest()])
            ->orderBy('name')
            ->get();

        return view('dashboard.dosen', [
            'dosen' => $dosen,
            'totalAdvisees' => $totalAdvisees,
            'activeAwardeesCount' => $activeAwardeesCount,
            'pendingVerificationsCount' => $pendingVerificationsCount,
            'pendingApplications' => $pendingApplications,
            'ewsAlertsCount' => $ewsAlertsCount,
            'pendingKhsCount' => $pendingKhsCount,
            'recentEvaluations' => $recentEvaluations,
            'advisees' => $advisees,
        ]);
    }

    public function penilai(Request $request)
    {
        $reviewer = $request->user();
        abort_unless($reviewer && $reviewer->role === 'tim_penilai', 403);

        $waitingAssessmentCount = ScholarshipApplication::query()
            ->where('status', 'verified_by_dosen')
            ->count();

        $assessedCount = ScholarshipApplication::query()
            ->whereNotNull('final_score')
            ->count();

        $assessedByMeCount = ScholarshipApplication::query()
            ->where('reviewed_by', $reviewer->id)
            ->count();

        $averageFinalScore = ScholarshipApplication::query()
            ->whereNotNull('final_score')
            ->avg('final_score');

        $pendingAssessments = ScholarshipApplication::query()
            ->with(['user', 'scholarship'])
            ->where('status', 'verified_by_dosen')
            ->latest()
            ->take(8)
            ->get();

        $recentAssessments = ScholarshipApplication::query()
            ->with(['user', 'scholarship', 'reviewer'])
            ->whereNotNull('final_score')
            ->latest('reviewed_at')
            ->take(6)
            ->get();

        $scholarshipRecaps = Scholarship::query()
            ->withCount([
                'applications as total_applicants_count',
                'applications as waiting_review_count' => fn ($q) => $q->where('status', 'verified_by_dosen'),
                'applications as assessed_count' => fn ($q) => $q->whereNotNull('final_score'),
                'applications as approved_count' => fn ($q) => $q->whereIn('status', ['approved_by_admin', 'loa_submitted', 'awardee_confirmed']),
            ])
            ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('dashboard.penilai', [
            'reviewer' => $reviewer,
            'waitingAssessmentCount' => $waitingAssessmentCount,
            'assessedCount' => $assessedCount,
            'assessedByMeCount' => $assessedByMeCount,
            'averageFinalScore' => $averageFinalScore,
            'pendingAssessments' => $pendingAssessments,
            'recentAssessments' => $recentAssessments,
            'scholarshipRecaps' => $scholarshipRecaps,
        ]);
    }

    public function mahasiswa(Request $request)
    {
        $student =$request->user();
        abort_unless($student &&$student->role === 'mahasiswa', 403);

        $isGraduated = $student->academic_status === 'lulus';
        $isAwardee = (bool) $student->is_awardee;
        $isAlumniAwardee = (bool) $student->is_alumni_awardee;

        $studentMode = match (true) {
            $isGraduated && ($isAwardee || $isAlumniAwardee) => 'alumni_awardee',
            $isGraduated => 'alumni_umum',
            $isAlumniAwardee => 'alumni_awardee_active',
            $isAwardee => 'awardee',
            default => 'mahasiswa_umum',
        };

        $dosenPa =$student->dosen_pa_id
            ? User::query()->find($student->dosen_pa_id)
            : null;

        $applications = ScholarshipApplication::query()
            ->with('scholarship')
            ->where('user_id', $student->id)
            ->latest()
            ->get();

        $activeApplication = $applications->first(function ($app) {
            return in_array($app->status, ['awardee_confirmed', 'accepted', 'approved', 'loa_submitted'], true);
        }) ?? $applications->first();

        $evaluations = SemesterEvaluation::query()
            ->with('scholarship')
            ->where('user_id', $student->id)
            ->orderByDesc('semester_ke')
            ->latest()
            ->get();

        $latestEvaluation =$evaluations->first();

        $tracer = AlumniTracer::query()
            ->where('user_id', $student->id)
            ->first();

        $announcements = Announcement::query()
            ->where('is_active', true)
            ->whereIn('target_role', ['public', 'all', 'mahasiswa'])
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.mahasiswa', [
            'student' => $student,
            'studentMode' => $studentMode,
            'dosenPa' => $dosenPa,
            'applications' => $applications,
            'activeApplication' => $activeApplication,
            'evaluations' => $evaluations,
            'latestEvaluation' => $latestEvaluation,
            'tracer' => $tracer,
            'announcements' => $announcements,
        ]);
    }
}
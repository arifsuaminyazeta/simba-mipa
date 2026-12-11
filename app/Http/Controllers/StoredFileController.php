<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use App\Models\SemesterEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoredFileController extends Controller
{
    public function application(Request $request, ScholarshipApplication $application, string $document)
    {
        $fields = [
            'application' => 'document_file',
            'statement' => 'statement_file',
            'achievement' => 'achievement_file',
            'motivation' => 'motivation_letter_file',
            'recommendation' => 'recommendation_letter_file',
            'acceptance' => 'acceptance_proof_file',
        ];

        abort_unless(isset($fields[$document]), 404);

        $user = $request->user();
        $reviewerAllowedStatuses = [
            'verified_by_dosen',
            'assessed_by_reviewer',
            'approved_by_admin',
            'rejected_by_admin',
            'loa_submitted',
            'awardee_confirmed',
        ];

        $isAuthorized = match ($user->role) {
            'admin' => true,
            'mahasiswa' => (string) $application->user_id === (string) $user->getKey(),
            'dosen_pa' => (string) $application->user?->dosen_pa_id === (string) $user->getKey(),
            'tim_penilai' => in_array($application->status, $reviewerAllowedStatuses, true),
            default => false,
        };

        abort_unless($isAuthorized, 403);

        return $this->inline($application->{$fields[$document]});
    }

    public function evaluation(Request $request, SemesterEvaluation $evaluation)
    {
        $user = $request->user();
        $isAuthorized = match ($user->role) {
            'admin' => true,
            'mahasiswa' => (string) $evaluation->user_id === (string) $user->getKey(),
            'dosen_pa' => (string) $evaluation->user?->dosen_pa_id === (string) $user->getKey(),
            default => false,
        };

        abort_unless($isAuthorized, 403);

        return $this->inline($evaluation->khs_file);
    }

    public function avatar(Request $request)
    {
        return $this->inline($request->user()->avatar);
    }

    private function inline(?string $path)
    {
        abort_unless($path, 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404, 'File tidak ditemukan pada penyimpanan.');

        return $disk->response($path, basename($path));
    }
}

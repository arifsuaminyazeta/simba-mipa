<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ScholarshipApiController extends Controller
{
    /**
     * GET /api/scholarships
     * Menampilkan daftar katalog beasiswa aktif dalam format JSON.
     */
    public function scholarships(): JsonResponse
    {
        $scholarships = Scholarship::query()
            ->whereIn('status', ['open', 'active'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Scholarship $scholarship): array {
                return [
                    'id' => $scholarship->id,
                    'name' => $scholarship->name,
                    'provider' => $scholarship->provider,
                    'description' => $scholarship->description,
                    'min_gpa' => (float) $scholarship->min_gpa,
                    'quota' => $scholarship->quota,
                    'duration_months' => $scholarship->duration_months,
                    'open_date' => $scholarship->open_date?->format('Y-m-d'),
                    'close_date' => $scholarship->close_date?->format('Y-m-d'),
                    'registration_url' => $scholarship->registration_url,
                    'status' => $scholarship->status,
                ];
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar katalog beasiswa aktif FMIPA Universitas Lampung',
            'total' => $scholarships->count(),
            'data' => $scholarships,
        ]);
    }

/**
     * GET /api/awardees/statistics
     * Menampilkan statistik ringkas awardee aktif per jurusan di FMIPA.
     */
    public function awardeeStatistics(): JsonResponse
    {
        $byMajor = User::query()
            ->where('role', 'mahasiswa')
            ->where('is_awardee', true)
            ->select(
                DB::raw("COALESCE(NULLIF(TRIM(major), ''), 'Belum Diisi') as jurusan"),
                DB::raw('COUNT(*) as total_awardee')
            )
            ->groupBy('jurusan')
            ->orderByDesc('total_awardee')
            ->get()
            ->map(fn ($row): array => [
                'jurusan' => $row->jurusan,
                'total_awardee' => (int) $row->total_awardee,
            ]);

        $totalAlumniAwardee = User::query()
            ->where(function ($query): void {
                $query->where('is_alumni_awardee', true)
                    ->orHas('alumniTracer');
            })
            ->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Statistik ringkas penerima beasiswa (Awardee) FMIPA Universitas Lampung',
            'summary' => [
                'total_awardee_aktif' => $byMajor->sum('total_awardee'),
                'total_alumni_awardee' => $totalAlumniAwardee,
            ],
            'data' => $byMajor,
        ]);
    }
}
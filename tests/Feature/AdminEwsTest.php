<?php

use App\Models\Scholarship;
use App\Models\SemesterEvaluation;
use App\Models\User;

it('shows EWS summaries and filters semester evaluations by status, major, and semester', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => '2026-09-01',
        'close_date' => '2026-12-01',
        'duration_months' => 12,
        'status' => 'open',
    ]);

    $matchingStudent = User::factory()->create([
        'name' => 'Mahasiswa Waspada',
        'nim_nip' => '234567',
        'major' => 'Matematika',
        'is_active' => true,
    ]);
    $otherStudent = User::factory()->create([
        'name' => 'Mahasiswa Aman',
        'nim_nip' => '123456',
        'major' => 'Fisika',
        'is_active' => true,
    ]);

    SemesterEvaluation::create([
        'user_id' => $matchingStudent->id,
        'scholarship_id' => $scholarship->id,
        'semester_ke' => 3,
        'ips_score' => 2.80,
        'ipk_score' => 3.10,
        'khs_file' => 'khs/234567.pdf',
        'verification_status' => 'verified',
        'ews_status' => 'warning',
    ]);
    SemesterEvaluation::create([
        'user_id' => $otherStudent->id,
        'scholarship_id' => $scholarship->id,
        'semester_ke' => 4,
        'ips_score' => 3.60,
        'ipk_score' => 3.60,
        'khs_file' => 'khs/123456.pdf',
        'verification_status' => 'pending',
        'ews_status' => 'aman',
    ]);

    $this->actingAs($admin)
        ->get(route('akademik.evaluasi'))
        ->assertOk()
        ->assertSee('Total Evaluasi')
        ->assertSee('Mahasiswa Aman')
        ->assertSee('Mahasiswa Waspada')
        ->assertSee('Indikator EWS')
        ->assertSee('class="px-4 py-4 text-center font-bold text-slate-700"', false);

    $this->actingAs($admin)
        ->get(route('akademik.evaluasi', [
            'ews_status' => 'warning',
            'major' => 'Matematika',
            'semester_ke' => 3,
        ]))
        ->assertOk()
        ->assertSee('Mahasiswa Waspada')
        ->assertDontSee('Mahasiswa Aman')
        ->assertSee('value="Matematika" selected', false)
        ->assertSee('value="3" selected', false);
});

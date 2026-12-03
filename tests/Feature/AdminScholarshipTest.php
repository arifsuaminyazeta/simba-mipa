<?php

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;

it('does not reduce scholarship quota below approved and finally confirmed awardees', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 3,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'duration_months' => 12,
        'status' => 'open',
    ]);

    foreach (['approved_by_admin', 'loa_submitted', 'awardee_confirmed'] as $status) {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        ScholarshipApplication::create([
            'user_id' => $student->id,
            'scholarship_id' => $scholarship->id,
            'gpa_score' => 3.50,
            'document_file' => 'applications/' . $student->id . '.pdf',
            'status' => $status,
        ]);
    }

    $this->actingAs($admin)
        ->put(route('beasiswa.update', $scholarship), [
            'name' => $scholarship->name,
            'provider' => $scholarship->provider,
            'registration_url' => $scholarship->registration_url,
            'min_gpa' => $scholarship->min_gpa,
            'quota' => 2,
            'open_date' => $scholarship->open_date->toDateString(),
            'close_date' => $scholarship->close_date->toDateString(),
            'duration_months' => $scholarship->duration_months,
            'status' => $scholarship->status,
        ])
        ->assertSessionHasErrors('quota');

    expect($scholarship->fresh()->quota)->toBe(3);
});

it('searches both admin verification queues by a partial student name', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);
    $student = User::factory()->create([
        'name' => 'Siti Nurhaliza',
        'role' => 'mahasiswa',
    ]);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'duration_months' => 12,
        'status' => 'open',
    ]);
    ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.50,
        'document_file' => 'applications/student.pdf',
        'status' => 'verified_by_dosen',
    ]);

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir', ['search' => 'Nurha']))
        ->assertOk()
        ->assertSee('Siti Nurhaliza');
});

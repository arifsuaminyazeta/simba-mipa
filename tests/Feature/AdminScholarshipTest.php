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

it('filters admin verification applications from the summary cards', function () {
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
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'duration_months' => 12,
        'status' => 'open',
    ]);

    $applications = collect([
        ['name' => 'Mahasiswa Menunggu Rekomendasi', 'status' => 'verified_by_dosen'],
        ['name' => 'Mahasiswa Menunggu LoA', 'status' => 'loa_submitted'],
        ['name' => 'Mahasiswa Disetujui Admin', 'status' => 'approved_by_admin'],
        ['name' => 'Mahasiswa Awardee', 'status' => 'awardee_confirmed'],
        ['name' => 'Mahasiswa Ditolak Admin', 'status' => 'rejected_by_admin'],
    ])->map(function (array $data) use ($scholarship) {
        $student = User::factory()->create([
            'name' => $data['name'],
            'role' => 'mahasiswa',
        ]);

        return ScholarshipApplication::create([
            'user_id' => $student->id,
            'scholarship_id' => $scholarship->id,
            'gpa_score' => 3.50,
            'document_file' => 'applications/' . $student->id . '.pdf',
            'status' => $data['status'],
        ]);
    });
    $approvedApplication = $applications->firstWhere('status', 'approved_by_admin');
    $rejectedApplication = $applications->firstWhere('status', 'rejected_by_admin');

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir', ['status' => 'pending']))
        ->assertOk()
        ->assertSee('Mahasiswa Menunggu Rekomendasi')
        ->assertSee('Mahasiswa Menunggu LoA')
        ->assertDontSee('Mahasiswa Disetujui Admin')
        ->assertDontSee('Mahasiswa Ditolak Admin');

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir', ['status' => 'approved']))
        ->assertOk()
        ->assertSee('Riwayat Pengajuan Disetujui')
        ->assertSee('Mahasiswa Disetujui Admin')
        ->assertSee('Mahasiswa Awardee')
        ->assertSee("document.getElementById('history-detail-modal-{$approvedApplication->id}').showModal()", false)
        ->assertDontSee('Mahasiswa Menunggu Rekomendasi')
        ->assertDontSee('Mahasiswa Ditolak Admin');

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir', ['status' => 'rejected']))
        ->assertOk()
        ->assertSee('Riwayat Pengajuan Ditolak')
        ->assertSee('Mahasiswa Ditolak Admin')
        ->assertDontSee('Mahasiswa Menunggu LoA')
        ->assertDontSee('Mahasiswa Disetujui Admin')
        ->assertSee("document.getElementById('history-detail-modal-{$rejectedApplication->id}').showModal()", false)
        ->assertSee('Dokumen Pengajuan')
        ->assertSee('Catatan Admin')
        ->assertSee(route('verifikasi.akhir', ['status' => 'pending']), false)
        ->assertSee(route('verifikasi.akhir', ['status' => 'all']), false);
});

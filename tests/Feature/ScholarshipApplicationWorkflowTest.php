<?php

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\SemesterEvaluation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

it('casts advisor IDs returned as strings to integers', function () {
    $user = new User;
    $user->setRawAttributes(['dosen_pa_id' => '42']);

    expect($user->dosen_pa_id)->toBe(42);
});

it('casts application owner IDs returned as strings to integers', function () {
    $application = new ScholarshipApplication;
    $application->setRawAttributes(['user_id' => '42']);

    expect($application->user_id)->toBe(42);
});

it('stores eligible scholarship applications and blocks duplicates', function () {
    $student = User::factory()->create(['role' => 'mahasiswa']);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'status' => 'open',
    ]);

    SemesterEvaluation::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'semester_ke' => 4,
        'ips_score' => 3.50,
        'ipk_score' => 3.55,
        'khs_file' => 'khs/latest.pdf',
    ]);

    $payload = [
        'scholarship_id' => $scholarship->id,
        'document_file' => UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4 transcript'),
        'statement_file' => UploadedFile::fake()->createWithContent('pernyataan.pdf', '%PDF-1.4 statement'),
        'motivation_file' => UploadedFile::fake()->createWithContent('esai.pdf', '%PDF-1.4 essay'),
        'declaration' => '1',
    ];

    $this->actingAs($student)
        ->post(route('pendaftaran.store'), $payload)
        ->assertRedirect(route('pendaftaran.index', absolute: false));

    $application = ScholarshipApplication::firstOrFail();
    expect($application->status)->toBe('pending')
        ->and((float) $application->gpa_score)->toBe(3.55);

    $this->actingAs($student)
        ->get(route('pendaftaran.index'))
        ->assertOk()
        ->assertSee('Beasiswa Sains')
        ->assertSee('Menunggu Verifikasi Dosen PA');

    $this->actingAs($student)
        ->get(route('pendaftaran.show', $application))
        ->assertOk()
        ->assertSee('Catatan Dosen PA')
        ->assertSee('Catatan Admin');

    $this->actingAs($student)
        ->post(route('pendaftaran.store'), $payload)
        ->assertSessionHasErrors('scholarship_id');

    expect(ScholarshipApplication::count())->toBe(1);
});

it('rejects an IPK below the scholarship minimum', function () {
    $student = User::factory()->create(['role' => 'mahasiswa']);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'status' => 'open',
    ]);

    $this->actingAs($student)
        ->post(route('pendaftaran.store'), [
            'scholarship_id' => $scholarship->id,
            'gpa_score' => 2.90,
            'document_file' => UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4 transcript'),
            'statement_file' => UploadedFile::fake()->createWithContent('pernyataan.pdf', '%PDF-1.4 statement'),
            'motivation_file' => UploadedFile::fake()->createWithContent('esai.pdf', '%PDF-1.4 essay'),
            'declaration' => '1',
        ])
        ->assertSessionHasErrors('scholarship_id');
});

it('allows a current student alumni awardee to apply but blocks students who have graduated', function () {
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'aktif',
        'is_awardee' => false,
        'is_alumni_awardee' => true,
    ]);
    $previousScholarship = Scholarship::create([
        'name' => 'Beasiswa Sebelumnya',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/previous',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subYear(),
        'close_date' => today()->subMonths(6),
        'duration_months' => 12,
        'status' => 'closed',
    ]);
    ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $previousScholarship->id,
        'gpa_score' => 3.55,
        'document_file' => 'applications/previous.pdf',
        'status' => 'awardee_confirmed',
    ]);
    $newScholarship = Scholarship::create([
        'name' => 'Beasiswa Baru',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/new',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'duration_months' => 12,
        'status' => 'open',
    ]);

    $this->actingAs($student)
        ->post(route('pendaftaran.store'), [
            'scholarship_id' => $newScholarship->id,
            'gpa_score' => 3.55,
            'document_file' => UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4'),
            'statement_file' => UploadedFile::fake()->createWithContent('pernyataan.pdf', '%PDF-1.4'),
            'motivation_file' => UploadedFile::fake()->createWithContent('motivasi.pdf', '%PDF-1.4'),
            'declaration' => 'yes',
        ])
        ->assertRedirect(route('pendaftaran.index', absolute: false));

    expect(ScholarshipApplication::query()
        ->where('user_id', $student->id)
        ->where('scholarship_id', $newScholarship->id)
        ->value('status'))->toBe('pending');

    $graduate = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'lulus',
        'is_awardee' => false,
        'is_alumni_awardee' => true,
    ]);

    $this->actingAs($graduate)
        ->post(route('pendaftaran.store'), [
            'scholarship_id' => $newScholarship->id,
            'gpa_score' => 3.55,
            'document_file' => UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4'),
            'statement_file' => UploadedFile::fake()->createWithContent('pernyataan.pdf', '%PDF-1.4'),
            'motivation_file' => UploadedFile::fake()->createWithContent('motivasi.pdf', '%PDF-1.4'),
            'declaration' => 'yes',
        ])
        ->assertSessionHasErrors('scholarship_id');

    expect(ScholarshipApplication::query()->where('user_id', $graduate->id)->count())->toBe(0);
});

it('allows editing and cancelling a pending application only', function () {
    $student = User::factory()->create(['role' => 'mahasiswa']);
    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'status' => 'open',
    ]);
    SemesterEvaluation::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'semester_ke' => 4,
        'ips_score' => 3.50,
        'ipk_score' => 3.55,
        'khs_file' => 'khs/latest.pdf',
    ]);
    $application = ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.55,
        'document_file' => 'applications/transkrip.pdf',
        'status' => 'pending',
    ]);

    $this->actingAs($student)
        ->get(route('pendaftaran.edit', $application))
        ->assertOk();

    $this->actingAs($student)
        ->put(route('pendaftaran.update', $application), [
            'scholarship_id' => $scholarship->id,
            'declaration' => '1',
        ])
        ->assertRedirect(route('pendaftaran.show', $application, absolute: false));

    $this->actingAs($student)
        ->delete(route('pendaftaran.destroy', $application))
        ->assertRedirect(route('pendaftaran.index', absolute: false));

    expect(ScholarshipApplication::find($application->id))->toBeNull();
});

it('requires a recommendation and confirms an awardee only after LoA review', function () {
    $advisor = User::factory()->create(['role' => 'dosen_pa']);
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'aktif',
        'is_awardee' => false,
        'is_alumni_awardee' => true,
        'dosen_pa_id' => $advisor->id,
    ]);
    $admin = User::factory()->create(['role' => 'admin']);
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
    $application = ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.55,
        'document_file' => 'applications/transkrip.pdf',
        'status' => 'pending',
    ]);
    Storage::disk('public')->put('applications/transkrip.pdf', '%PDF-1.4 transcript');

    $this->actingAs($student)
        ->get(route('files.application', [$application, 'application']))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');

    $this->actingAs($advisor)
        ->get(route('files.application', [$application, 'application']))
        ->assertOk();

    $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
    $this->actingAs($otherStudent)
        ->get(route('files.application', [$application, 'application']))
        ->assertForbidden();

    $this->actingAs($advisor)
        ->post(route('verifikasi.dosen', $application), [
            'decision' => 'verify',
            'dosen_notes' => 'Dokumen lengkap.',
        ])
        ->assertRedirect(route('verifikasi.awal', absolute: false));

    $application->refresh();
    expect($application->status)->toBe('verified_by_dosen');

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir'))
        ->assertOk()
        ->assertSee('Antrean Surat Rekomendasi')
        ->assertSee('Antrean Konfirmasi LoA/SK');

    $this->actingAs($admin)
        ->get(route('verifikasi.detail', $application))
        ->assertOk()
        ->assertSee('Surat Rekomendasi (PDF)')
        ->assertSee('Catatan Dosen PA')
        ->assertSee('Catatan Admin');

    $this->actingAs($admin)
        ->post(route('verifikasi.admin', $application), [
            'decision' => 'approve',
            'admin_notes' => 'Disetujui.',
        ])
        ->assertSessionHasErrors('recommendation_letter_file');

    $this->actingAs($admin)
        ->post(route('verifikasi.admin', $application), [
            'decision' => 'approve',
            'admin_notes' => 'Disetujui.',
            'recommendation_letter_file' => UploadedFile::fake()->createWithContent('recommendation.pdf', '%PDF-1.4 recommendation'),
        ])
        ->assertRedirect(route('verifikasi.akhir', absolute: false));

    $application->refresh();
    expect($application->status)->toBe('approved_by_admin')
        ->and($application->recommendation_letter_file)->not->toBeNull();

    $this->actingAs($admin)
        ->get(route('verifikasi.akhir'))
        ->assertOk()
        ->assertSee('Unggah ulang Surat Rekomendasi (PDF)');

    $this->actingAs($admin)
        ->from(route('verifikasi.akhir'))
        ->patch(route('verifikasi.recommendation.replace', $application), [
            'recommendation_letter_file' => UploadedFile::fake()->createWithContent('recommendation-revised.pdf', '%PDF-1.4 revised recommendation'),
        ])
        ->assertRedirect(route('verifikasi.akhir', absolute: false));

    $application->refresh();

    $this->actingAs($student)
        ->get(route('mahasiswa.pendaftaran.recommendation', $application))
        ->assertDownload(basename($application->recommendation_letter_file));

    Storage::disk('public')->delete($application->recommendation_letter_file);

    $this->actingAs($student)
        ->get(route('mahasiswa.pendaftaran.recommendation', $application))
        ->assertNotFound();

    $this->actingAs($student)
        ->get(route('pendaftaran.show', $application))
        ->assertOk()
        ->assertSee('Beasiswa Sains');

    $this->actingAs($student)
        ->get(route('pendaftaran.upload', $application))
        ->assertOk()
        ->assertSee('Bukti kelolosan resmi LoA/SK');

    $this->actingAs($student)
        ->post(route('pendaftaran.upload-sk.store', $application), [
            'acceptance_proof_file' => UploadedFile::fake()->createWithContent('loa.pdf', '%PDF-1.4 loa'),
        ])
        ->assertRedirect(route('pendaftaran.index', absolute: false));

    $application->refresh();
    expect($application->status)->toBe('loa_submitted');

    $this->actingAs($admin)
        ->post(route('verifikasi.admin', $application), [
            'decision' => 'approve',
            'admin_notes' => 'LoA terverifikasi.',
        ])
        ->assertSessionHasErrors('award_start_date');

    $startDate = today()->subMonths(13)->toDateString();

    $this->actingAs($admin)
        ->post(route('verifikasi.admin', $application), [
            'decision' => 'approve',
            'admin_notes' => 'LoA terverifikasi.',
            'award_start_date' => $startDate,
        ])
        ->assertRedirect(route('verifikasi.akhir', absolute: false));

    expect($application->fresh()->status)->toBe('awardee_confirmed')
        ->and($application->fresh()->award_start_date->toDateString())->toBe($startDate)
        ->and($application->fresh()->award_duration_months)->toBe(12)
        ->and($student->fresh()->is_awardee)->toBeTrue()
        ->and($student->fresh()->is_alumni_awardee)->toBeFalse();
});

it('locks catalog search and new applications while an awardee scholarship is active and unlocks after expiry', function () {
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'is_awardee' => true,
    ]);

    $currentScholarship = Scholarship::create([
        'name' => 'Beasiswa Aktif',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/old',
        'min_gpa' => 3.00,
        'quota' => 10,
        'duration_months' => 6,
        'open_date' => today()->subMonths(3),
        'close_date' => today()->subMonths(2),
        'status' => 'closed',
    ]);

    $newScholarship = Scholarship::create([
        'name' => 'Beasiswa Baru Terbuka',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/new',
        'min_gpa' => 3.00,
        'quota' => 10,
        'duration_months' => 12,
        'open_date' => today()->subDay(),
        'close_date' => today()->addMonth(),
        'status' => 'open',
    ]);

    $application = ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $currentScholarship->id,
        'gpa_score' => 3.75,
        'document_file' => 'applications/doc.pdf',
        'acceptance_proof_file' => 'acceptance-proofs/loa.pdf',
        'award_start_date' => today()->subMonth(),
        'award_duration_months' => 6,
        'status' => 'awardee_confirmed',
    ]);

    $this->actingAs($student)
        ->get(route('mahasiswa.beasiswa.katalog'))
        ->assertOk()
        ->assertSee('Pencarian & Pendaftaran Beasiswa Terkunci')
        ->assertDontSee('Beasiswa Baru Terbuka');

    $payload = [
        'scholarship_id' => $newScholarship->id,
        'gpa_score' => 3.75,
        'document_file' => UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4 transcript'),
        'statement_file' => UploadedFile::fake()->createWithContent('pernyataan.pdf', '%PDF-1.4 statement'),
        'motivation_file' => UploadedFile::fake()->createWithContent('esai.pdf', '%PDF-1.4 essay'),
        'declaration' => '1',
    ];

    $this->actingAs($student)
        ->post(route('pendaftaran.store'), $payload)
        ->assertSessionHasErrors('scholarship_id');

    $application->update([
        'award_start_date' => today()->subMonths(7),
        'award_duration_months' => 6,
    ]);

    $this->actingAs($student->fresh())
        ->get(route('mahasiswa.beasiswa.katalog'))
        ->assertOk()
        ->assertSee('Beasiswa Baru Terbuka');

    $this->actingAs($student->fresh())
        ->post(route('pendaftaran.store'), $payload)
        ->assertRedirect(route('pendaftaran.index', absolute: false));

    expect(ScholarshipApplication::where('scholarship_id', $newScholarship->id)->exists())->toBeTrue();
});

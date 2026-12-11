<?php

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('runs the full 4-PDF and 4-role competitive scholarship selection flow with quota ranking and transparency', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $dosen = User::factory()->create(['role' => 'dosen_pa', 'is_active' => true, 'major' => 'Ilmu Komputer']);
    $reviewer = User::factory()->create(['role' => 'tim_penilai', 'is_active' => true, 'major' => 'Kimia']);

    $studentA = User::factory()->create([
        'role' => 'mahasiswa',
        'is_active' => true,
        'academic_status' => 'aktif',
        'is_awardee' => false,
        'dosen_pa_id' => $dosen->id,
        'major' => 'Ilmu Komputer',
    ]);

    $studentB = User::factory()->create([
        'role' => 'mahasiswa',
        'is_active' => true,
        'academic_status' => 'aktif',
        'is_awardee' => false,
        'dosen_pa_id' => $dosen->id,
        'major' => 'Matematika',
    ]);

    $scholarship = Scholarship::create([
        'name' => 'Beasiswa Kompetitif FMIPA 2026',
        'provider' => 'FMIPA Unila',
        'min_gpa' => 3.00,
        'quota' => 1,
        'open_date' => now()->subDay()->toDateString(),
        'close_date' => now()->addDays(10)->toDateString(),
        'duration_months' => 12,
        'status' => 'open',
    ]);

    // 1. Both students can apply even though quota = 1; studentA uploads 4 PDFs, studentB omits optional achievement_file
    $this->actingAs($studentA)->post(route('pendaftaran.store'), [
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.80,
        'document_file' => UploadedFile::fake()->create('khs-a.pdf', 100, 'application/pdf'),
        'statement_file' => UploadedFile::fake()->create('pernyataan-a.pdf', 100, 'application/pdf'),
        'achievement_file' => UploadedFile::fake()->create('prestasi-a.pdf', 100, 'application/pdf'),
        'motivation_letter_file' => UploadedFile::fake()->create('motivation-a.pdf', 100, 'application/pdf'),
        'declaration' => '1',
    ])->assertRedirect(route('pendaftaran.index'));

    $this->actingAs($studentB)->post(route('pendaftaran.store'), [
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.40,
        'document_file' => UploadedFile::fake()->create('khs-b.pdf', 100, 'application/pdf'),
        'statement_file' => UploadedFile::fake()->create('pernyataan-b.pdf', 100, 'application/pdf'),
        'motivation_letter_file' => UploadedFile::fake()->create('motivation-b.pdf', 100, 'application/pdf'),
        'declaration' => '1',
    ])->assertRedirect(route('pendaftaran.index'));

    $appA = ScholarshipApplication::where('user_id', $studentA->id)->firstOrFail();
    $appB = ScholarshipApplication::where('user_id', $studentB->id)->firstOrFail();

    expect($appA->achievement_file)->not->toBeNull();
    expect($appA->motivation_letter_file)->not->toBeNull();
    expect($appB->achievement_file)->toBeNull();
    expect($appB->motivation_letter_file)->not->toBeNull();

    // 2. Dosen PA verifies both
    $this->actingAs($dosen)->post(route('verifikasi.dosen', $appA), [
        'decision' => 'verify',
        'dosen_notes' => 'KHS dan surat pernyataan valid.',
    ])->assertRedirect(route('verifikasi.awal'));

    $this->actingAs($dosen)->post(route('verifikasi.dosen', $appB), [
        'decision' => 'verify',
        'dosen_notes' => 'Berkas valid.',
    ])->assertRedirect(route('verifikasi.awal'));

    expect($appA->fresh()->status)->toBe('verified_by_dosen');
    expect($appB->fresh()->status)->toBe('verified_by_dosen');

    // 3. Tim Penilai accesses dashboard, files, and scores both (40/30/30)
    $this->actingAs($reviewer)->get(route('dashboard.penilai'))->assertOk();
    $this->actingAs($reviewer)->get(route('files.application', [$appA, 'motivation']))->assertOk();

    // Student A: IPK 3.80 -> Academic 95.00; Achievement 90; Motivation 80 -> Final = 38 + 27 + 24 = 89.00
    $this->actingAs($reviewer)->post(route('penilaian.store', $appA), [
        'achievement_score' => 90,
        'motivation_score' => 80,
        'reviewer_notes' => 'Prestasi sangat baik.',
    ])->assertRedirect(route('penilaian.index'));

    // Student B: IPK 3.40 -> Academic 85.00; Achievement 0 (no file); Motivation 70 -> Final = 34 + 0 + 21 = 55.00
    $this->actingAs($reviewer)->post(route('penilaian.store', $appB), [
        'achievement_score' => 0,
        'motivation_score' => 70,
        'reviewer_notes' => 'Belum melampirkan sertifikat prestasi.',
    ])->assertRedirect(route('penilaian.index'));

    $appA->refresh();
    $appB->refresh();

    expect($appA->status)->toBe('assessed_by_reviewer');
    expect((float) $appA->academic_score)->toBe(95.0);
    expect((float) $appA->final_score)->toBe(89.0);
    expect((float) $appB->academic_score)->toBe(85.0);
    expect((float) $appB->final_score)->toBe(55.0);

    // 4. Admin ranks and approves #1 (Student A), then finalizes quota to reject #2 (Student B)
    $this->actingAs($admin)->get(route('verifikasi.akhir', ['scholarship_id' => $scholarship->id]))
        ->assertOk()
        ->assertSee('89.00')
        ->assertSee('55.00');

    $this->actingAs($admin)->post(route('verifikasi.admin', $appA), [
        'decision' => 'approve',
        'recommendation_letter_file' => UploadedFile::fake()->create('rekom-a.pdf', 100, 'application/pdf'),
        'admin_notes' => 'Lolos kuota peringkat #1.',
    ])->assertRedirect(route('verifikasi.akhir'));

    expect($appA->fresh()->status)->toBe('approved_by_admin');
    expect($appA->fresh()->rank)->toBe(1);

    // Quota is now full (1/1): trying to approve Student B must fail validation
    $this->actingAs($admin)->post(route('verifikasi.admin', $appB), [
        'decision' => 'approve',
        'recommendation_letter_file' => UploadedFile::fake()->create('rekom-b.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors('decision');

    // Finalize quota automatically rejects Student B
    $this->actingAs($admin)->post(route('verifikasi.quota.finalize', $scholarship))
        ->assertRedirect();

    expect($appB->fresh()->status)->toBe('rejected_by_admin');
    expect($appB->fresh()->rank)->toBe(2);

    // 5. Student transparency page shows scores, rank, and reviewer feedback
    $this->actingAs($studentA)->get(route('mahasiswa.pendaftaran.show', $appA))
        ->assertOk()
        ->assertSee('95.00')
        ->assertSee('90.00')
        ->assertSee('80.00')
        ->assertSee('89.00')
        ->assertSee('Prestasi sangat baik.');
});

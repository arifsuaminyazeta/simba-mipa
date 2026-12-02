<?php

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;

it('allows administrators to create lecturers and map active students', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lecturer = User::factory()->create([
        'name' => 'Dosen Pembimbing',
        'role' => 'dosen_pa',
        'major' => 'Ilmu Komputer',
    ]);
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'aktif',
        'dosen_pa_id' => null,
    ]);
    $secondStudent = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'aktif',
        'dosen_pa_id' => null,
    ]);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Manajemen Pengguna')
        ->assertSee('Dosen Pembimbing');

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Dosen Baru',
            'email' => 'dosen.baru@example.test',
            'nim_nip' => '198001012009011001',
            'major' => 'Fisika',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('users.index'));

    $createdLecturer = User::query()->where('email', 'dosen.baru@example.test')->firstOrFail();
    expect($createdLecturer->role)->toBe('dosen_pa');
    expect($createdLecturer->academic_status)->toBe('aktif');

    $this->actingAs($admin)
        ->get(route('users.advisees', $lecturer))
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($secondStudent->name);

    $this->actingAs($admin)
        ->put(route('users.advisees.update', $lecturer), [
            'student_ids' => [$student->id, $secondStudent->id],
        ])
        ->assertRedirect(route('users.advisees', $lecturer));

    expect($student->fresh()->dosen_pa_id)->toBe($lecturer->id)
        ->and($secondStudent->fresh()->dosen_pa_id)->toBe($lecturer->id);
});

it('rejects mapping non-active or non-student accounts to an advisor', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lecturer = User::factory()->create(['role' => 'dosen_pa']);
    $inactiveStudent = User::factory()->create([
        'role' => 'mahasiswa',
        'academic_status' => 'lulus',
    ]);

    $this->actingAs($admin)
        ->put(route('users.advisees.update', $lecturer), [
            'student_ids' => [$inactiveStudent->id],
        ])
        ->assertSessionHasErrors('student_ids.0');

    expect($inactiveStudent->fresh()->dosen_pa_id)->toBeNull();
});

it('shows only the selected user type in user management', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lecturer = User::factory()->create([
        'name' => 'Dosen Khusus Tab',
        'role' => 'dosen_pa',
    ]);
    $student = User::factory()->create([
        'name' => 'Mahasiswa Khusus Tab',
        'role' => 'mahasiswa',
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'dosen_pa']))
        ->assertOk()
        ->assertSee($lecturer->name)
        ->assertDontSee($student->name);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa']))
        ->assertOk()
        ->assertSee($student->name)
        ->assertDontSee($lecturer->name);
});

it('shows an awardee alumni date and lets administrators set a missing start date', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $student = User::factory()->create([
        'name' => 'Awardee Tanpa Tanggal',
        'role' => 'mahasiswa',
        'nim_nip' => '202400123',
        'major' => 'Matematika',
        'academic_status' => 'aktif',
        'is_awardee' => true,
        'dosen_pa_id' => null,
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
    $application = ScholarshipApplication::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'gpa_score' => 3.55,
        'document_file' => 'applications/transkrip.pdf',
        'status' => 'awardee_confirmed',
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa']))
        ->assertOk()
        ->assertSee('Tanggal mulai belum diisi');

    $startDate = today()->subYear()->subDay()->toDateString();

    $this->actingAs($admin)
        ->put(route('users.students.update', $student), [
            'name' => $student->name,
            'email' => $student->email,
            'nim_nip' => $student->nim_nip,
            'major' => $student->major,
            'phone' => $student->phone,
            'student_category' => 'awardee',
            'academic_status' => 'aktif',
            'award_start_date' => $startDate,
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index', ['student_category' => 'awardee']));

    expect($application->fresh()->award_start_date->toDateString())->toBe($startDate)
        ->and($application->fresh()->award_duration_months)->toBe(12);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa', 'student_category' => 'awardee']))
        ->assertOk()
        ->assertSee('Jadwal ubah ke Alumni');
});

it('keeps an alumni awardee academically active with their advisor and allows reclassification', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $advisor = User::factory()->create([
        'name' => 'Dosen PA Alumni Awardee',
        'role' => 'dosen_pa',
        'is_active' => true,
    ]);
    $student = User::factory()->create([
        'name' => 'Mahasiswa Alumni Awardee',
        'role' => 'mahasiswa',
        'nim_nip' => '202400456',
        'major' => 'Fisika',
        'academic_status' => 'aktif',
        'is_awardee' => true,
        'is_alumni_awardee' => false,
        'dosen_pa_id' => $advisor->id,
    ]);

    $this->actingAs($admin)
        ->put(route('users.students.update', $student), [
            'name' => $student->name,
            'email' => $student->email,
            'nim_nip' => $student->nim_nip,
            'major' => $student->major,
            'phone' => $student->phone,
            'student_category' => 'alumni_awardee',
            'academic_status' => 'aktif',
            'dosen_pa_id' => $advisor->id,
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index', ['student_category' => 'alumni_awardee']));

    expect($student->fresh()->academic_status)->toBe('aktif')
        ->and($student->fresh()->is_awardee)->toBeFalse()
        ->and($student->fresh()->is_alumni_awardee)->toBeTrue()
        ->and($student->fresh()->dosen_pa_id)->toBe($advisor->id);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa', 'student_category' => 'alumni_awardee']))
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($advisor->name)
        ->assertSee('Aktif Kuliah')
        ->assertSee('Alumni Awardee');

    $this->actingAs($student)
        ->get(route('dashboard.mahasiswa'))
        ->assertOk()
        ->assertSee('Alumni Awardee (Masih Kuliah)')
        ->assertSee('Lihat Katalog Beasiswa')
        ->assertSee($advisor->name);
});

it('reclassifies graduated awardees as alumni awardees and counts the filtered active students', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $graduatingAwardee = User::factory()->create([
        'name' => 'Awardee Lulus',
        'role' => 'mahasiswa',
        'academic_status' => 'aktif',
        'is_awardee' => true,
        'is_alumni_awardee' => false,
    ]);

    foreach (range(1, 5) as $index) {
        User::factory()->create([
            'name' => "Awardee Aktif {$index}",
            'role' => 'mahasiswa',
            'academic_status' => 'aktif',
            'is_awardee' => true,
            'is_alumni_awardee' => false,
        ]);
    }

    foreach (range(1, 3) as $index) {
        User::factory()->create([
            'role' => 'mahasiswa',
            'academic_status' => 'aktif',
            'is_awardee' => false,
            'is_alumni_awardee' => false,
        ]);
    }

    $this->actingAs($admin)
        ->get(route('users.index', [
            'tab' => 'mahasiswa',
            'student_category' => 'awardee',
            'search' => 'Awardee Aktif',
        ]))
        ->assertOk()
        ->assertSeeInOrder(['Mahasiswa Aktif', '5'])
        ->assertSee('Awardee Aktif 1')
        ->assertDontSee('Awardee Lulus');

    User::factory()->create([
        'name' => 'Awardee Lulus Lama',
        'role' => 'mahasiswa',
        'academic_status' => 'lulus',
        'is_awardee' => true,
        'is_alumni_awardee' => false,
    ]);

    $this->actingAs($admin)
        ->put(route('users.students.update', $graduatingAwardee), [
            'name' => $graduatingAwardee->name,
            'email' => $graduatingAwardee->email,
            'nim_nip' => $graduatingAwardee->nim_nip,
            'major' => $graduatingAwardee->major,
            'student_category' => 'awardee',
            'academic_status' => 'lulus',
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index', ['student_category' => 'alumni_awardee']));

    expect($graduatingAwardee->fresh()->is_awardee)->toBeFalse()
        ->and($graduatingAwardee->fresh()->is_alumni_awardee)->toBeTrue();

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa', 'student_category' => 'alumni_awardee']))
        ->assertOk()
        ->assertSee('Awardee Lulus')
        ->assertSee('Awardee Lulus Lama')
        ->assertSee('Alumni Awardee');
});

it('restricts user management to administrators and lecturer records', function () {
    $student = User::factory()->create(['role' => 'mahasiswa']);
    $lecturer = User::factory()->create(['role' => 'dosen_pa']);

    $this->actingAs($student)
        ->get(route('users.index'))
        ->assertForbidden();

    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('users.edit', $student))
        ->assertNotFound();

    $this->actingAs($admin)
        ->get(route('users.advisees', $lecturer))
        ->assertOk();
});

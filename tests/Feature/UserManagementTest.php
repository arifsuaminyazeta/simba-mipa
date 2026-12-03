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
        ->assertSee('Dosen Pembimbing')
        ->assertSee('type="hidden" name="is_active" value="0"', false);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Dosen Baru',
            'email' => 'dosen.baru@example.test',
            'nim_nip' => '198001012009011001',
            'major' => 'Fisika',
            'phone' => str_repeat('8', 25),
            'is_active' => '0',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('users.index'));

    $createdLecturer = User::query()->where('email', 'dosen.baru@example.test')->firstOrFail();
    expect($createdLecturer->role)->toBe('dosen_pa')
        ->and($createdLecturer->academic_status)->toBe('aktif')
        ->and($createdLecturer->phone)->toBe(str_repeat('8', 25))
        ->and($createdLecturer->is_active)->toBeFalse();

    $passwordHash = $createdLecturer->getAuthPassword();

    $this->actingAs($admin)
        ->put(route('users.update', $createdLecturer), [
            'name' => 'Dosen Baru Diperbarui',
            'email' => $createdLecturer->email,
            'nim_nip' => $createdLecturer->nim_nip,
            'major' => 'Fisika',
            'phone' => str_repeat('9', 25),
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index'));

    expect($createdLecturer->fresh()->name)->toBe('Dosen Baru Diperbarui')
        ->and($createdLecturer->fresh()->phone)->toBe(str_repeat('9', 25))
        ->and($createdLecturer->fresh()->is_active)->toBeTrue()
        ->and($createdLecturer->fresh()->getAuthPassword())->toBe($passwordHash);

    $this->actingAs($admin)
        ->put(route('users.update', $createdLecturer), [
            'name' => 'Dosen Baru Diperbarui',
            'email' => $createdLecturer->email,
            'nim_nip' => $createdLecturer->nim_nip,
            'major' => 'Fisika',
            'phone' => str_repeat('9', 25),
            'is_active' => '0',
        ])
        ->assertRedirect(route('users.index'));

    expect($createdLecturer->fresh()->is_active)->toBeFalse();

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
        'is_active' => false,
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

it('shows every active lecturer as an advisor option and excludes inactive lecturers', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    foreach (range(1, 11) as $index) {
        User::factory()->create([
            'name' => "Dosen PA {$index}",
            'role' => 'dosen_pa',
            'major' => 'Matematika',
            'is_active' => true,
        ]);
    }

    $inactiveLecturer = User::factory()->create([
        'name' => 'Dosen PA Nonaktif',
        'role' => 'dosen_pa',
        'major' => 'Matematika',
        'is_active' => false,
    ]);
    User::factory()->create([
        'name' => 'Mahasiswa Untuk Opsi PA',
        'role' => 'mahasiswa',
        'major' => 'Matematika',
        'academic_status' => 'aktif',
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa']))
        ->assertOk()
        ->assertSee('Dosen PA 11 · Matematika')
        ->assertDontSee($inactiveLecturer->name);
});

it('shows only database-mapped students on the lecturer dashboard', function () {
    $lecturer = User::factory()->create([
        'name' => 'Dosen PA Aktual',
        'role' => 'dosen_pa',
        'major' => 'Ilmu Komputer',
    ]);
    $assignedStudent = User::factory()->create([
        'name' => 'Mahasiswa Bimbingan Aktual',
        'role' => 'mahasiswa',
        'dosen_pa_id' => $lecturer->id,
    ]);
    $unassignedStudent = User::factory()->create([
        'name' => 'Mahasiswa Tanpa Pembimbing',
        'role' => 'mahasiswa',
        'dosen_pa_id' => null,
    ]);

    $this->actingAs($lecturer)
        ->get(route('dashboard.dosen'))
        ->assertOk()
        ->assertSee($lecturer->name)
        ->assertSee($assignedStudent->name)
        ->assertDontSee($unassignedStudent->name);
});

it('filters students by major and academic status and offers only active advisors', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $activeAdvisor = User::factory()->create([
        'name' => 'Dosen Aktif Filter',
        'role' => 'dosen_pa',
        'is_active' => true,
    ]);
    $inactiveAdvisor = User::factory()->create([
        'name' => 'Dosen Nonaktif Filter',
        'role' => 'dosen_pa',
        'is_active' => false,
    ]);
    $matchingStudent = User::factory()->create([
        'name' => 'Mahasiswa Matematika Aktif',
        'role' => 'mahasiswa',
        'major' => 'Matematika',
        'academic_status' => 'aktif',
        'dosen_pa_id' => $activeAdvisor->id,
    ]);
    $otherStudent = User::factory()->create([
        'name' => 'Mahasiswa Fisika Cuti',
        'role' => 'mahasiswa',
        'major' => 'Fisika',
        'academic_status' => 'cuti',
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', [
            'tab' => 'mahasiswa',
            'major' => 'Matematika',
            'academic_status' => 'aktif',
        ]))
        ->assertOk()
        ->assertSee($matchingStudent->name)
        ->assertSee($activeAdvisor->name)
        ->assertDontSee($otherStudent->name)
        ->assertDontSee($inactiveAdvisor->name)
        ->assertSee('name="major"', false)
        ->assertSee('name="academic_status"', false)
        ->assertSee('value="Matematika" selected', false)
        ->assertSee('value="aktif" selected', false);

    $this->actingAs($admin)
        ->put(route('users.students.update', $matchingStudent), [
            'name' => $matchingStudent->name,
            'email' => $matchingStudent->email,
            'nim_nip' => $matchingStudent->nim_nip,
            'major' => $matchingStudent->major,
            'student_category' => 'umum',
            'academic_status' => 'aktif',
            'dosen_pa_id' => $inactiveAdvisor->id,
            'is_active' => '1',
        ])
        ->assertSessionHasErrors('dosen_pa_id');
});

it('retains a currently assigned inactive advisor but does not offer inactive advisors for new assignments', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $inactiveAdvisor = User::factory()->create([
        'name' => 'Dosen Nonaktif Saat Ini',
        'role' => 'dosen_pa',
        'is_active' => false,
    ]);
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'nim_nip' => '202400789',
        'major' => 'Matematika',
        'academic_status' => 'aktif',
        'dosen_pa_id' => $inactiveAdvisor->id,
    ]);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa']))
        ->assertOk()
        ->assertSee('Dosen Nonaktif Saat Ini (nonaktif, penugasan saat ini)');

    $this->actingAs($admin)
        ->put(route('users.students.update', $student), [
            'name' => $student->name,
            'email' => $student->email,
            'nim_nip' => $student->nim_nip,
            'major' => $student->major,
            'student_category' => 'umum',
            'academic_status' => 'aktif',
            'dosen_pa_id' => $inactiveAdvisor->id,
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index', ['student_category' => 'umum']));

    expect($student->fresh()->dosen_pa_id)->toBe($inactiveAdvisor->id);
});

it('preserves student edit values and displays validation errors after an invalid update', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $existingStudent = User::factory()->create([
        'role' => 'mahasiswa',
        'email' => 'already-used@example.test',
    ]);
    $student = User::factory()->create(['role' => 'mahasiswa']);
    $student->update([
        'nim_nip' => '202400890',
        'major' => 'Matematika',
    ]);

    $this->actingAs($admin)
        ->from(route('users.index', ['tab' => 'mahasiswa']))
        ->followingRedirects()
        ->put(route('users.students.update', $student), [
            'form_mode' => 'edit-student-'.$student->id,
            'name' => 'Nama Baru Tertahan',
            'email' => $existingStudent->email,
            'nim_nip' => $student->nim_nip,
            'major' => $student->major,
            'student_category' => 'umum',
            'academic_status' => 'aktif',
            'is_active' => '1',
        ])
        ->assertOk()
        ->assertSee('value="Nama Baru Tertahan"', false)
        ->assertSee('Periksa kembali data yang dimasukkan:')
        ->assertSee('already been taken');
});

it('shows the confirmed LoA date in the scholarship period and does not edit it from student management', function () {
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
        ->assertSee('Tanggal mulai belum diisi')
        ->assertDontSee('name="award_start_date"', false);

    $startDate = today()->subYear()->subDay()->toDateString();
    $application->update([
        'award_start_date' => $startDate,
        'award_duration_months' => 12,
    ]);

    $this->actingAs($admin)
        ->put(route('users.students.update', $student), [
            'name' => $student->name,
            'email' => $student->email,
            'nim_nip' => $student->nim_nip,
            'major' => $student->major,
            'phone' => $student->phone,
            'student_category' => 'awardee',
            'academic_status' => 'aktif',
            'award_start_date' => today()->toDateString(),
            'is_active' => '1',
        ])
        ->assertRedirect(route('users.index', ['student_category' => 'awardee']));

    expect($application->fresh()->award_start_date->toDateString())->toBe($startDate)
        ->and($application->fresh()->award_duration_months)->toBe(12);

    $this->actingAs($admin)
        ->get(route('users.index', ['tab' => 'mahasiswa', 'student_category' => 'awardee']))
        ->assertOk()
        ->assertSee('Masa Beasiswa')
        ->assertDontSee('name="award_start_date"', false)
        ->assertSee('Mulai:')
        ->assertSee(today()->subYear()->subDay()->format('d M Y'))
        ->assertSee('Selesai:')
        ->assertSee(today()->subYear()->subDay()->addMonthsNoOverflow(12)->format('d M Y'))
        ->assertSee('Dari konfirmasi LoA/SK')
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

    $this->actingAs($student->fresh())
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
        'nim_nip' => '202400789',
        'major' => 'Fisika',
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

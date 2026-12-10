<?php

use App\Models\Scholarship;
use App\Models\SemesterEvaluation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

it('serves KHS files to the student and their assigned advisor only', function () {
    $advisor = User::factory()->create(['role' => 'dosen_pa']);
    $student = User::factory()->create([
        'role' => 'mahasiswa',
        'dosen_pa_id' => $advisor->id,
    ]);
    $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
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
    $evaluation = SemesterEvaluation::create([
        'user_id' => $student->id,
        'scholarship_id' => $scholarship->id,
        'semester_ke' => 4,
        'ips_score' => 3.50,
        'ipk_score' => 3.55,
        'khs_file' => 'khs/latest.pdf',
    ]);
    Storage::disk('public')->put($evaluation->khs_file, '%PDF-1.4 KHS');

    $this->actingAs($student)
        ->get(route('files.evaluation', $evaluation))
        ->assertOk();

    $this->actingAs($advisor)
        ->get(route('files.evaluation', $evaluation))
        ->assertOk();

    $this->actingAs($otherStudent)
        ->get(route('files.evaluation', $evaluation))
        ->assertForbidden();
});

it('serves the authenticated user avatar from storage', function () {
    $user = User::factory()->create();
    $avatar = UploadedFile::fake()->image('avatar.png')->store('avatars', 'public');
    $user->update(['avatar' => $avatar]);

    $this->actingAs($user)
        ->get(route('profile.avatar'))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');
});

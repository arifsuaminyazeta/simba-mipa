<?php

use App\Models\Scholarship;
use App\Models\User;

it('allows administrators to create, update, and delete scholarships with optional fields', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->post(route('beasiswa.store'), [
            'name' => 'Beasiswa CRUD',
            'provider' => 'FMIPA',
            'description' => 'Program untuk menguji formulir administrasi.',
            'registration_url' => '',
            'min_gpa' => 3.00,
            'quota' => '',
            'open_date' => today()->toDateString(),
            'close_date' => today()->addMonth()->toDateString(),
            'duration_months' => 12,
            'status' => 'open',
        ])
        ->assertRedirect(route('beasiswa.index'));

    $scholarship = Scholarship::query()->where('name', 'Beasiswa CRUD')->firstOrFail();
    expect($scholarship->registration_url)->toBeNull()
        ->and($scholarship->quota)->toBeNull()
        ->and($scholarship->duration_months)->toBe(12);

    $this->actingAs($admin)
        ->put(route('beasiswa.update', $scholarship), [
            'name' => 'Beasiswa CRUD Diperbarui',
            'provider' => 'FMIPA',
            'description' => 'Informasi terbaru.',
            'registration_url' => '',
            'min_gpa' => 3.25,
            'quota' => 5,
            'open_date' => today()->toDateString(),
            'close_date' => today()->addMonth()->toDateString(),
            'duration_months' => 6,
            'status' => 'closed',
        ])
        ->assertRedirect(route('beasiswa.index'));

    expect($scholarship->fresh()->description)->toBe('Informasi terbaru.')
        ->and($scholarship->fresh()->quota)->toBe(5)
        ->and($scholarship->fresh()->duration_months)->toBe(6);

    $this->actingAs($admin)
        ->delete(route('beasiswa.destroy', $scholarship))
        ->assertRedirect(route('beasiswa.index'));

    $this->assertDatabaseMissing('scholarships', ['id' => $scholarship->id]);
});

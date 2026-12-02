<?php

use App\Models\Scholarship;
use App\Models\User;

it('requires and saves a scholarship duration in months', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $scholarshipData = [
        'name' => 'Beasiswa Sains',
        'provider' => 'FMIPA',
        'registration_url' => 'https://example.test/registration',
        'min_gpa' => 3.00,
        'quota' => 10,
        'open_date' => today()->toDateString(),
        'close_date' => today()->addMonth()->toDateString(),
        'status' => 'open',
    ];

    $this->actingAs($admin)
        ->post(route('beasiswa.store'), $scholarshipData)
        ->assertSessionHasErrors('duration_months');

    $this->actingAs($admin)
        ->post(route('beasiswa.store'), $scholarshipData + ['duration_months' => 12])
        ->assertRedirect(route('beasiswa.index'));

    expect(Scholarship::query()->where('name', 'Beasiswa Sains')->value('duration_months'))->toBe(12);
});

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'email_verified_at',
    'password',
    'role',
    'nim_nip',
    'major',
    'phone',
    'academic_status',
    'is_awardee',
    'is_alumni_awardee',
    'is_active',
    'avatar',
    'dosen_pa_id',
])]

#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function academicAdvisor(): BelongsTo
    {
        return $this->belongsTo(self::class, 'dosen_pa_id');
    }

    public function advisees(): HasMany
    {
        return $this->hasMany(self::class, 'dosen_pa_id');
    }

    public function scholarshipApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function latestConfirmedScholarshipApplication(): HasOne
    {
        return $this->hasOne(ScholarshipApplication::class)
            ->where('status', 'awardee_confirmed')
            ->latestOfMany();
    }

    public function semesterEvaluations(): HasMany
    {
        return $this->hasMany(SemesterEvaluation::class);
    }

    public function alumniTracer(): HasOne
    {
        return $this->hasOne(AlumniTracer::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_awardee' => 'boolean',
            'is_alumni_awardee' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
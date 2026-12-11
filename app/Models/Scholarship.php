<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    protected $fillable = [
        'name',
        'provider',
        'description',
        'registration_url',
        'min_gpa',
        'quota',
        'open_date',
        'close_date',
        'duration_months',
        'academic_weight',
        'achievement_weight',
        'motivation_weight',
        'status',
    ];

    protected $casts = [
        'open_date' => 'date',
        'close_date' => 'date',
        'min_gpa' => 'decimal:2',
        'quota' => 'integer',
        'duration_months' => 'integer',
        'academic_weight' => 'integer',
        'achievement_weight' => 'integer',
        'motivation_weight' => 'integer',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function semesterEvaluations(): HasMany
    {
        return $this->hasMany(SemesterEvaluation::class);
    }
}
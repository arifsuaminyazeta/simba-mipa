<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ScholarshipApplication extends Model
{
    protected $fillable = [
        'user_id',
        'scholarship_id',
        'gpa_score',
        'document_file',
        'statement_file',
        'achievement_file',
        'motivation_letter_file',
        'recommendation_letter_file',
        'acceptance_proof_file',
        'award_start_date',
        'award_duration_months',
        'status',
        'dosen_notes',
        'academic_score',
        'achievement_score',
        'motivation_score',
        'academic_weight',
        'achievement_weight',
        'motivation_weight',
        'final_score',
        'reviewer_notes',
        'reviewed_by',
        'reviewed_at',
        'rank',
        'admin_notes',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'gpa_score' => 'decimal:2',
        'academic_score' => 'decimal:2',
        'achievement_score' => 'decimal:2',
        'motivation_score' => 'decimal:2',
        'academic_weight' => 'integer',
        'achievement_weight' => 'integer',
        'motivation_weight' => 'integer',
        'final_score' => 'decimal:2',
        'reviewed_by' => 'integer',
        'reviewed_at' => 'datetime',
        'rank' => 'integer',
        'award_start_date' => 'date',
        'award_duration_months' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public static function calculateAcademicScore(float $gpa): float
    {
        return round((min(max($gpa, 0.0), 4.0) / 4.0) * 100, 2);
    }

    public static function calculateFinalScore(
        float $academicScore,
        float $achievementScore,
        float $motivationScore,
        int $academicWeight = 40,
        int $achievementWeight = 30,
        int $motivationWeight = 30
    ): float {
        return round(
            ($academicScore * ($academicWeight / 100))
            + ($achievementScore * ($achievementWeight / 100))
            + ($motivationScore * ($motivationWeight / 100)),
            2
        );
    }

    public function expectedEndDate(): ?Carbon
    {
        $durationMonths = $this->award_duration_months ?? $this->scholarship?->duration_months;

        if (! $this->award_start_date || ! $durationMonths) {
            return null;
        }

        return $this->award_start_date->copy()->addMonthsNoOverflow($durationMonths);
    }
}
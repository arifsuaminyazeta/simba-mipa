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
        'motivation_file',
        'recommendation_letter_file',
        'acceptance_proof_file',
        'award_start_date',
        'award_duration_months',
        'status',
        'dosen_notes',
        'admin_notes',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'gpa_score' => 'decimal:2',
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

    public function expectedEndDate(): ?Carbon
    {
        $durationMonths = $this->award_duration_months ?? $this->scholarship?->duration_months;

        if (! $this->award_start_date || ! $durationMonths) {
            return null;
        }

        return $this->award_start_date->copy()->addMonthsNoOverflow($durationMonths);
    }
}
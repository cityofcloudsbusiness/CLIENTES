<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'client_attempt_uuid',
    'user_id',
    'challenge_id',
    'selected_option_id',
    'found_hotspot_ids',
    'attempt_number',
    'is_correct',
    'accuracy_score',
    'hesitation_seconds',
    'xp_earned',
    'is_spaced_review',
    'review_stage',
    'synced_from_offline',
    'completed_at',
])]
class ChallengeAttempt extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'found_hotspot_ids' => 'array',
            'attempt_number' => 'integer',
            'is_correct' => 'boolean',
            'accuracy_score' => 'float',
            'hesitation_seconds' => 'integer',
            'xp_earned' => 'integer',
            'is_spaced_review' => 'boolean',
            'synced_from_offline' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(ChallengeOption::class, 'selected_option_id');
    }
}

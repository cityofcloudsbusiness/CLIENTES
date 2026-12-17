<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'challenge_id',
    'stage',
    'ease_factor',
    'consecutive_correct',
    'error_count',
    'hesitation_flagged',
    'next_review_at',
    'last_reviewed_at',
    'retained_day_7',
    'retained_day_30',
])]
class SpacedRepetitionItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ease_factor' => 'float',
            'consecutive_correct' => 'integer',
            'error_count' => 'integer',
            'hesitation_flagged' => 'boolean',
            'next_review_at' => 'datetime',
            'last_reviewed_at' => 'datetime',
            'retained_day_7' => 'boolean',
            'retained_day_30' => 'boolean',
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
}

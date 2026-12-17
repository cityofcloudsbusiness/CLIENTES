<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'challenge_id',
    'option_key',
    'label',
    'is_correct',
    'risk_level',
    'consequence_title',
    'consequence_narrative',
    'consequence_animation',
    'next_challenge_id',
    'sort_order',
])]
class ChallengeOption extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function nextChallenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class, 'next_challenge_id');
    }
}

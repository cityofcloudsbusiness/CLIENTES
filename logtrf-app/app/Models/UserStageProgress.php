<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'game_module_id',
    'stage_number',
    'stars',
    'best_score_percent',
    'attempts_count',
    'is_passed',
    'passed_at',
])]
class UserStageProgress extends Model
{
    protected $table = 'user_stage_progress';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'game_module_id' => 'integer',
            'stage_number' => 'integer',
            'stars' => 'integer',
            'best_score_percent' => 'float',
            'attempts_count' => 'integer',
            'is_passed' => 'boolean',
            'passed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gameModule(): BelongsTo
    {
        return $this->belongsTo(GameModule::class);
    }
}

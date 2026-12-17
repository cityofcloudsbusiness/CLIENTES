<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'challenge_id',
    'label',
    'risk_category',
    'severity',
    'x_percent',
    'y_percent',
    'radius_percent',
    'feedback_message',
    'rtm_hop_rule',
    'xp_bonus',
])]
class RiskHotspot extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'x_percent' => 'float',
            'y_percent' => 'float',
            'radius_percent' => 'float',
            'xp_bonus' => 'integer',
        ];
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}

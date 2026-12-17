<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'order_index',
    'name',
    'short_name',
    'discipline_focus',
    'description',
    'emoji',
    'scenery_type',
    'bg_top_hex',
    'bg_bottom_hex',
    'road_hex',
    'accent_hex',
    'is_active',
])]
class GameModule extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order_index' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class)->orderBy('stage_number')->orderBy('stage_order');
    }

    public function stageProgress(): HasMany
    {
        return $this->hasMany(UserStageProgress::class);
    }
}

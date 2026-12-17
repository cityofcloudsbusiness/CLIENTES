<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'slug', 'name', 'framework_reference', 'description', 'color_hex', 'icon', 'sort_order', 'is_active'])]
class SafetyTrack extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class);
    }

    public function ddsAlerts(): HasMany
    {
        return $this->hasMany(DdsAlert::class);
    }
}

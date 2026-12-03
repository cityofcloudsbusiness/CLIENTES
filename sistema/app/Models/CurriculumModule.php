<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumModule extends Model
{
    protected $fillable = [
        'curriculum_template_id',
        'order_index',
        'title',
        'description',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'order_index' => 'integer',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CurriculumTemplate::class, 'curriculum_template_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(CurriculumLesson::class)->orderBy('sequence_number');
    }

    public function handouts(): HasMany
    {
        return $this->hasMany(Handout::class);
    }
}

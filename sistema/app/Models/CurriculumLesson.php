<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumLesson extends Model
{
    protected $fillable = [
        'curriculum_template_id',
        'curriculum_module_id',
        'sequence_number',
        'title',
        'content',
        'duration_minutes',
        'external_resource_url',
    ];

    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CurriculumTemplate::class, 'curriculum_template_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CurriculumModule::class, 'curriculum_module_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassSessionLog extends Model
{
    protected $fillable = [
        'class_group_id',
        'teacher_id',
        'sequence_number',
        'session_date',
        'planned_title',
        'taught_content',
        'homework_notes',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'session_date' => 'date',
        ];
    }

    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}

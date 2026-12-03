<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Handout extends Model
{
    protected $fillable = [
        'course_id',
        'curriculum_module_id',
        'title',
        'description',
        'file_path',
        'original_filename',
        'file_size',
        'mime_type',
        'external_url',
        'order_index',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'order_index' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CurriculumModule::class, 'curriculum_module_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function formattedSize(): string
    {
        if (! $this->file_size) {
            return $this->external_url ? 'Link externo' : '—';
        }

        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2, ',', '.').' MB';
        }

        return number_format(max(1, $this->file_size / 1024), 1, ',', '.').' KB';
    }
}

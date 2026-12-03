<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumTemplate extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'duration_months',
        'lessons_per_week',
        'lesson_duration_minutes',
        'external_source_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_months' => 'integer',
            'lessons_per_week' => 'integer',
            'lesson_duration_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CurriculumModule::class)->orderBy('order_index');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(CurriculumLesson::class)->orderBy('sequence_number');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function durationFormatted(): string
    {
        return match ($this->duration_months) {
            6 => '6 meses',
            12 => '1 ano',
            18 => '1 ano e meio',
            24 => '2 anos',
            default => $this->duration_months.' meses',
        };
    }

    public function lessonDurationFormatted(): string
    {
        $hours = intdiv($this->lesson_duration_minutes, 60);
        $mins = $this->lesson_duration_minutes % 60;

        if ($hours > 0 && $mins > 0) {
            return "{$hours}h".str_pad((string) $mins, 2, '0', STR_PAD_LEFT);
        }

        return $hours > 0 ? "{$hours}h" : "{$mins} min";
    }

    public function resequenceLessons(): void
    {
        $seq = 1;
        $modules = $this->modules()->with(['lessons' => fn ($q) => $q->orderBy('sequence_number')->orderBy('id')])->get();
        foreach ($modules as $module) {
            foreach ($module->lessons as $lesson) {
                if ($lesson->sequence_number !== $seq) {
                    $lesson->update(['sequence_number' => $seq]);
                }
                $seq++;
            }
        }
    }
}

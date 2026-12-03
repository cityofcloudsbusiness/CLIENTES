<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'duration_months',
        'duration_label',
        'lesson_duration_minutes',
        'lessons_per_week',
        'curriculum_template_id',
        'accent_color',
        'featured_on_home',
        'is_active',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'duration_months' => 'integer',
            'lesson_duration_minutes' => 'integer',
            'lessons_per_week' => 'integer',
            'featured_on_home' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $base = Str::slug($course->name);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $course->slug = $slug;
            }
        });
    }

    public function curriculumTemplate(): BelongsTo
    {
        return $this->belongsTo(CurriculumTemplate::class);
    }

    public function handouts(): HasMany
    {
        return $this->hasMany(Handout::class)->orderBy('order_index')->orderBy('id');
    }

    public function classGroups(): HasMany
    {
        return $this->hasMany(ClassGroup::class)->orderBy('day_of_week')->orderBy('start_time');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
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
}

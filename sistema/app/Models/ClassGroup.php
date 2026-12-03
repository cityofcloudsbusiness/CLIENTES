<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassGroup extends Model
{
    public const DAYS_OF_WEEK = [
        0 => 'Domingo',
        1 => 'Segunda-feira',
        2 => 'Terça-feira',
        3 => 'Quarta-feira',
        4 => 'Quinta-feira',
        5 => 'Sexta-feira',
        6 => 'Sábado',
    ];

    public const DAYS_SHORT = [
        0 => 'Dom',
        1 => 'Seg',
        2 => 'Ter',
        3 => 'Qua',
        4 => 'Qui',
        5 => 'Sex',
        6 => 'Sáb',
    ];

    protected $fillable = [
        'course_id',
        'teacher_id',
        'name',
        'day_of_week',
        'start_time',
        'duration_minutes',
        'room',
        'max_students',
        'current_sequence_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'duration_minutes' => 'integer',
            'max_students' => 'integer',
            'current_sequence_number' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeEnrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class)->where('status', Enrollment::STATUS_ACTIVE);
    }

    public function sessionLogs(): HasMany
    {
        return $this->hasMany(ClassSessionLog::class)->orderBy('sequence_number');
    }

    public function dayOfWeekLabel(): string
    {
        return self::DAYS_OF_WEEK[$this->day_of_week] ?? 'Segunda-feira';
    }

    public function dayShort(): string
    {
        return self::DAYS_SHORT[$this->day_of_week] ?? 'Seg';
    }
}

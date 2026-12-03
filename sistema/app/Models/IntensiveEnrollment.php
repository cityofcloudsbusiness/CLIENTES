<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntensiveEnrollment extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'student_id',
        'teacher_id',
        'course_id',
        'title',
        'planned_hours',
        'start_date',
        'expected_end_date',
        'status',
        'final_grade',
        'syllabus_notes',
        'conclusion_notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'planned_hours' => 'decimal:2',
            'final_grade' => 'decimal:2',
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(IntensiveSession::class)->orderBy('session_date')->orderBy('id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'Concluído',
            self::STATUS_PAUSED => 'Pausado',
            self::STATUS_CANCELLED => 'Cancelado',
            default => 'Em Andamento',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800',
            self::STATUS_PAUSED => 'bg-amber-100 text-amber-900',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800',
            default => 'bg-sky-100 text-sky-800',
        };
    }

    public function metrics(): array
    {
        $sessions = $this->relationLoaded('sessions') ? $this->sessions : $this->sessions()->get();

        $effectiveSessions = $sessions->whereIn('attendance_status', ['present', 'makeup_completed']);
        $totalMinutes = (int) $effectiveSessions->sum('duration_minutes');
        $completedHours = round($totalMinutes / 60, 2);
        $plannedMinutes = (int) round((float) $this->planned_hours * 60);
        $progressPercent = $plannedMinutes > 0 ? min(100, (int) round(($totalMinutes / $plannedMinutes) * 100)) : 0;

        $hoursInt = intdiv($totalMinutes, 60);
        $minsRem = $totalMinutes % 60;
        $formattedTime = $hoursInt > 0
            ? ($minsRem > 0 ? "{$hoursInt}h".str_pad((string) $minsRem, 2, '0', STR_PAD_LEFT) : "{$hoursInt}h")
            : "{$minsRem} min";

        return [
            'total_sessions' => $sessions->count(),
            'present_count' => $sessions->where('attendance_status', 'present')->count(),
            'absent_count' => $sessions->where('attendance_status', 'absent')->count(),
            'makeup_scheduled_count' => $sessions->where('attendance_status', 'makeup_scheduled')->count(),
            'makeup_completed_count' => $sessions->where('attendance_status', 'makeup_completed')->count(),
            'total_minutes' => $totalMinutes,
            'completed_hours' => $completedHours,
            'formatted_time' => $formattedTime,
            'progress_percent' => $progressPercent,
        ];
    }
}

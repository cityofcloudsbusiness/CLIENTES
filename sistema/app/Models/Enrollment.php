<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'student_id',
        'course_id',
        'class_group_id',
        'curriculum_template_id',
        'start_date',
        'expected_end_date',
        'day_of_week',
        'start_time',
        'lessons_per_week',
        'current_sequence_offset',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'day_of_week' => 'integer',
            'lessons_per_week' => 'integer',
            'current_sequence_offset' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class);
    }

    public function curriculumTemplate(): BelongsTo
    {
        return $this->belongsTo(CurriculumTemplate::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(StudentLesson::class)->orderBy('scheduled_date')->orderBy('sequence_number');
    }

    public function needs(): HasMany
    {
        return $this->hasMany(StudentNeed::class)->latest();
    }

    public function grades(): HasMany
    {
        return $this->hasMany(StudentGrade::class)->orderByDesc('evaluated_date')->orderByDesc('id');
    }

    public function makeupRequests(): HasMany
    {
        return $this->hasMany(MakeupRequest::class)->latest();
    }

    public function gradeStats(): array
    {
        $grades = $this->relationLoaded('grades') ? $this->grades : $this->grades()->get();
        $count = $grades->count();

        if ($count === 0) {
            return [
                'count' => 0,
                'average' => null,
                'module_average' => null,
                'participation_average' => null,
            ];
        }

        $normalize = fn (StudentGrade $g) => (float) $g->max_score > 0
            ? ((float) $g->score / (float) $g->max_score) * 10
            : (float) $g->score;

        $moduleGrades = $grades->where('grade_type', StudentGrade::TYPE_MODULE);
        $partGrades = $grades->where('grade_type', StudentGrade::TYPE_PARTICIPATION);

        return [
            'count' => $count,
            'average' => round($grades->avg($normalize), 2),
            'module_average' => $moduleGrades->isNotEmpty() ? round($moduleGrades->avg($normalize), 2) : null,
            'participation_average' => $partGrades->isNotEmpty() ? round($partGrades->avg($normalize), 2) : null,
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Ativo',
            self::STATUS_COMPLETED => 'Concluído',
            self::STATUS_PAUSED => 'Trancado',
            self::STATUS_CANCELLED => 'Cancelado',
            default => ucfirst($this->status),
        };
    }

    public function dayOfWeekLabel(): string
    {
        return ClassGroup::DAYS_OF_WEEK[$this->day_of_week] ?? 'Segunda-feira';
    }

    public function attendanceStats(): array
    {
        $lessons = $this->relationLoaded('lessons') ? $this->lessons : $this->lessons()->get();

        $total = $lessons->count();
        $present = $lessons->where('attendance_status', StudentLesson::STATUS_PRESENT)->count();
        $makeupCompleted = $lessons->where('attendance_status', StudentLesson::STATUS_MAKEUP_COMPLETED)->count();
        $absent = $lessons->where('attendance_status', StudentLesson::STATUS_ABSENT)->count();
        $makeupScheduled = $lessons->where('attendance_status', StudentLesson::STATUS_MAKEUP_SCHEDULED)->count();
        $excused = $lessons->where('attendance_status', StudentLesson::STATUS_EXCUSED)->count();
        $scheduled = $lessons->where('attendance_status', StudentLesson::STATUS_SCHEDULED)->count();

        $completedEffective = $present + $makeupCompleted;
        $evaluated = $present + $makeupCompleted + $absent + $makeupScheduled;

        $attendanceRate = $evaluated > 0 ? round(($completedEffective / $evaluated) * 100) : 100;
        $progressPercent = $total > 0 ? round(($completedEffective / $total) * 100) : 0;

        return [
            'total' => $total,
            'present' => $present,
            'makeup_completed' => $makeupCompleted,
            'completed_effective' => $completedEffective,
            'absent' => $absent,
            'makeup_scheduled' => $makeupScheduled,
            'pending_makeup' => $absent + $makeupScheduled,
            'excused' => $excused,
            'scheduled' => $scheduled,
            'evaluated' => $evaluated,
            'attendance_rate' => $attendanceRate,
            'progress_percent' => $progressPercent,
        ];
    }

    public function nextLesson(): ?StudentLesson
    {
        $lessons = $this->relationLoaded('lessons') ? $this->lessons : $this->lessons()->get();

        return $lessons
            ->where('attendance_status', StudentLesson::STATUS_SCHEDULED)
            ->sortBy('scheduled_date')
            ->first();
    }

    public function latestCompletedLesson(): ?StudentLesson
    {
        $lessons = $this->relationLoaded('lessons') ? $this->lessons : $this->lessons()->get();

        return $lessons
            ->whereIn('attendance_status', [StudentLesson::STATUS_PRESENT, StudentLesson::STATUS_MAKEUP_COMPLETED])
            ->sortByDesc('scheduled_date')
            ->first();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentLesson extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_PRESENT = 'present';
    public const STATUS_ABSENT = 'absent';
    public const STATUS_MAKEUP_SCHEDULED = 'makeup_scheduled';
    public const STATUS_MAKEUP_COMPLETED = 'makeup_completed';
    public const STATUS_EXCUSED = 'excused';

    protected $fillable = [
        'enrollment_id',
        'curriculum_lesson_id',
        'sequence_number',
        'module_title',
        'lesson_title',
        'lesson_content',
        'external_resource_url',
        'scheduled_date',
        'scheduled_time',
        'attendance_status',
        'attendance_marked_at',
        'attendance_marked_by',
        'makeup_date',
        'makeup_time',
        'makeup_notes',
        'teacher_notes',
        'taught_content',
        'student_need_flag',
        'student_need_level',
        'student_need_details',
        'is_locked_history',
    ];

    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'scheduled_date' => 'date',
            'attendance_marked_at' => 'datetime',
            'makeup_date' => 'date',
            'student_need_flag' => 'boolean',
            'is_locked_history' => 'boolean',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function curriculumLesson(): BelongsTo
    {
        return $this->belongsTo(CurriculumLesson::class);
    }

    public function markedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attendance_marked_by');
    }

    public function needs(): HasMany
    {
        return $this->hasMany(StudentNeed::class);
    }

    public function statusLabel(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => 'Presente',
            self::STATUS_ABSENT => 'Faltou',
            self::STATUS_MAKEUP_SCHEDULED => 'Reposição Agendada',
            self::STATUS_MAKEUP_COMPLETED => 'Reposição Feita',
            self::STATUS_EXCUSED => 'Justificada',
            default => 'Agendada',
        };
    }

    public function statusShort(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => 'P',
            self::STATUS_ABSENT => 'F',
            self::STATUS_MAKEUP_SCHEDULED => 'RA',
            self::STATUS_MAKEUP_COMPLETED => 'RF',
            self::STATUS_EXCUSED => 'J',
            default => '•',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => 'bg-emerald-500 text-white border-emerald-600 shadow-emerald-200',
            self::STATUS_ABSENT => 'bg-rose-600 text-white border-rose-700 shadow-rose-200',
            self::STATUS_MAKEUP_SCHEDULED => 'bg-amber-400 text-slate-900 border-amber-500 shadow-amber-200',
            self::STATUS_MAKEUP_COMPLETED => 'bg-teal-600 text-white border-teal-700 shadow-teal-200',
            self::STATUS_EXCUSED => 'bg-sky-500 text-white border-sky-600',
            default => 'bg-slate-100 text-slate-500 border-slate-200',
        };
    }

    public function statusPillClasses(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-500/30',
            self::STATUS_ABSENT => 'bg-rose-100 text-rose-800 ring-1 ring-rose-500/30',
            self::STATUS_MAKEUP_SCHEDULED => 'bg-amber-100 text-amber-900 ring-1 ring-amber-500/30',
            self::STATUS_MAKEUP_COMPLETED => 'bg-teal-100 text-teal-800 ring-1 ring-teal-500/30',
            self::STATUS_EXCUSED => 'bg-sky-100 text-sky-800 ring-1 ring-sky-500/30',
            default => 'bg-slate-100 text-slate-600 ring-1 ring-slate-300/60',
        };
    }
}

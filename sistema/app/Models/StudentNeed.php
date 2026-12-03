<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentNeed extends Model
{
    public const SEVERITY_INFO = 'info';
    public const SEVERITY_ATTENTION = 'attention';
    public const SEVERITY_URGENT = 'urgent';

    public const STATUS_OPEN = 'open';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';

    protected $fillable = [
        'enrollment_id',
        'student_id',
        'student_lesson_id',
        'teacher_id',
        'topic',
        'severity',
        'description',
        'recommendation',
        'status',
        'visible_to_guardian',
    ];

    protected function casts(): array
    {
        return [
            'visible_to_guardian' => 'boolean',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(StudentLesson::class, 'student_lesson_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function severityLabel(): string
    {
        return match ($this->severity) {
            self::SEVERITY_URGENT => 'Prioridade Alta',
            self::SEVERITY_ATTENTION => 'Atenção / Reforço',
            default => 'Observação Pedagógica',
        };
    }

    public function severityClasses(): string
    {
        return match ($this->severity) {
            self::SEVERITY_URGENT => 'bg-rose-100 text-rose-800 ring-1 ring-rose-500/30',
            self::SEVERITY_ATTENTION => 'bg-amber-100 text-amber-900 ring-1 ring-amber-500/30',
            default => 'bg-sky-100 text-sky-800 ring-1 ring-sky-500/30',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_RESOLVED => 'Superado',
            self::STATUS_IN_PROGRESS => 'Em acompanhamento',
            default => 'Em aberto',
        };
    }
}

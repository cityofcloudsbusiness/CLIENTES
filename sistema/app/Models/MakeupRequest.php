<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MakeupRequest extends Model
{
    public const STATUS_PENDING = 'pending_approval';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'enrollment_id',
        'student_id',
        'student_lesson_id',
        'lesson_summary',
        'requested_by',
        'requested_by_role',
        'assigned_teacher_id',
        'confirmed_by',
        'scheduled_date',
        'scheduled_time',
        'duration_minutes',
        'room',
        'status',
        'confirmed_at',
        'teacher_acknowledged_at',
        'completed_at',
        'request_notes',
        'admin_notes',
        'completion_notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'duration_minutes' => 'integer',
            'confirmed_at' => 'datetime',
            'teacher_acknowledged_at' => 'datetime',
            'completed_at' => 'datetime',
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

    public function studentLesson(): BelongsTo
    {
        return $this->belongsTo(StudentLesson::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function assignedTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_teacher_id');
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Aguardando Confirmação',
            self::STATUS_CONFIRMED => 'Confirmada pela Direção',
            self::STATUS_COMPLETED => 'Concluída',
            self::STATUS_REJECTED => 'Recusada',
            self::STATUS_CANCELLED => 'Cancelada',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-900 ring-1 ring-amber-400/50',
            self::STATUS_CONFIRMED => 'bg-sky-100 text-sky-900 ring-1 ring-sky-400/50',
            self::STATUS_COMPLETED => 'bg-teal-100 text-teal-900 ring-1 ring-teal-500/40',
            self::STATUS_REJECTED => 'bg-rose-100 text-rose-800 ring-1 ring-rose-400/50',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}

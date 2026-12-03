<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntensiveSession extends Model
{
    protected $fillable = [
        'intensive_enrollment_id',
        'teacher_id',
        'session_date',
        'start_time',
        'duration_minutes',
        'content_taught',
        'attendance_status',
        'makeup_date',
        'makeup_time',
        'makeup_notes',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'makeup_date' => 'date',
            'duration_minutes' => 'integer',
        ];
    }

    public function intensiveEnrollment(): BelongsTo
    {
        return $this->belongsTo(IntensiveEnrollment::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function formattedDuration(): string
    {
        $h = intdiv($this->duration_minutes, 60);
        $m = $this->duration_minutes % 60;

        if ($h > 0 && $m > 0) {
            return "{$h}h".str_pad((string) $m, 2, '0', STR_PAD_LEFT);
        }

        return $h > 0 ? "{$h}h" : "{$m} min";
    }

    public function statusLabel(): string
    {
        return match ($this->attendance_status) {
            'present' => 'Presente',
            'absent' => 'Faltou',
            'makeup_scheduled' => 'Reposição Agendada',
            'makeup_completed' => 'Reposição Concluída',
            default => ucfirst($this->attendance_status),
        };
    }

    public function statusPillClasses(): string
    {
        return match ($this->attendance_status) {
            'present' => 'bg-emerald-100 text-emerald-800',
            'absent' => 'bg-rose-100 text-rose-800',
            'makeup_scheduled' => 'bg-amber-100 text-amber-900',
            'makeup_completed' => 'bg-teal-100 text-teal-800',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}

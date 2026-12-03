<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    public const TYPE_MODULE = 'module';
    public const TYPE_PARTICIPATION = 'participation';
    public const TYPE_PROJECT = 'project';
    public const TYPE_EXAM = 'exam';

    protected $fillable = [
        'enrollment_id',
        'student_id',
        'teacher_id',
        'grade_type',
        'module_title',
        'title',
        'score',
        'max_score',
        'evaluated_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'evaluated_date' => 'date',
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

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function typeLabel(): string
    {
        return match ($this->grade_type) {
            self::TYPE_MODULE => 'Nota de Módulo',
            self::TYPE_PARTICIPATION => 'Participação',
            self::TYPE_PROJECT => 'Projeto Prático',
            self::TYPE_EXAM => 'Avaliação / Prova',
            default => ucfirst($this->grade_type),
        };
    }

    public function typeBadgeClasses(): string
    {
        return match ($this->grade_type) {
            self::TYPE_MODULE => 'bg-indigo-100 text-indigo-800',
            self::TYPE_PARTICIPATION => 'bg-emerald-100 text-emerald-800',
            self::TYPE_PROJECT => 'bg-amber-100 text-amber-900',
            self::TYPE_EXAM => 'bg-rose-100 text-rose-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function scoreColorClass(): string
    {
        $ratio = (float) $this->max_score > 0 ? ((float) $this->score / (float) $this->max_score) : 0;

        if ($ratio >= 0.7) {
            return 'text-emerald-700 bg-emerald-50 border-emerald-200';
        }
        if ($ratio >= 0.5) {
            return 'text-amber-800 bg-amber-50 border-amber-200';
        }

        return 'text-rose-700 bg-rose-50 border-rose-200';
    }
}

<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';
    public const ROLE_GUARDIAN = 'guardian';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'cpf',
        'birth_date',
        'notes',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isGuardian(): bool
    {
        return $this->role === self::ROLE_GUARDIAN;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrador',
            self::ROLE_TEACHER => 'Professor',
            self::ROLE_STUDENT => 'Aluno',
            self::ROLE_GUARDIAN => 'Pai / Responsável',
            default => ucfirst($this->role),
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => route('admin.dashboard'),
            self::ROLE_TEACHER => route('teacher.dashboard'),
            self::ROLE_STUDENT => route('student.dashboard'),
            self::ROLE_GUARDIAN => route('guardian.dashboard'),
            default => route('home'),
        };
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    public function teachingClasses(): HasMany
    {
        return $this->hasMany(ClassGroup::class, 'teacher_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'guardian_student', 'guardian_id', 'student_id')
            ->withPivot('relationship')
            ->withTimestamps();
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'guardian_student', 'student_id', 'guardian_id')
            ->withPivot('relationship')
            ->withTimestamps();
    }

    public function studentNeeds(): HasMany
    {
        return $this->hasMany(StudentNeed::class, 'student_id');
    }

    public function assignedMakeups(): HasMany
    {
        return $this->hasMany(MakeupRequest::class, 'assigned_teacher_id')->orderBy('scheduled_date');
    }

    public function intensiveEnrollments(): HasMany
    {
        return $this->hasMany(IntensiveEnrollment::class, 'student_id')->latest();
    }

    public function teachingIntensives(): HasMany
    {
        return $this->hasMany(IntensiveEnrollment::class, 'teacher_id')->latest();
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: ['U'];
        $first = mb_substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first.$last);
    }
}

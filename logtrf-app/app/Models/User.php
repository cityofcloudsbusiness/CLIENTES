<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'ctr_code',
    'name',
    'email',
    'cpf_last4',
    'cpf_hash',
    'password',
    'pin_hash',
    'unit_id',
    'job_role_id',
    'shift',
    'xp_total',
    'level',
    'rank_title',
    'streak_days',
    'longest_streak',
    'last_activity_date',
    'is_admin',
    'access_role',
    'approved_by_user_id',
    'approved_at',
    'is_active',
    'login_count',
    'has_completed_tutorial',
    'tutorial_completed_at',
    'avatar_initials',
])]
#[Hidden(['password', 'pin_hash', 'cpf_hash', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_activity_date' => 'date',
            'xp_total' => 'integer',
            'level' => 'integer',
            'streak_days' => 'integer',
            'longest_streak' => 'integer',
            'is_admin' => 'boolean',
            'approved_manager_at' => 'datetime',
            'is_active' => 'boolean',
            'approved_at' => 'datetime',
            'login_count' => 'integer',
            'has_completed_tutorial' => 'boolean',
            'tutorial_completed_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function jobRole(): BelongsTo
    {
        return $this->belongsTo(JobRole::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ChallengeAttempt::class);
    }

    public function spacedRepetitionItems(): HasMany
    {
        return $this->hasMany(SpacedRepetitionItem::class);
    }

    public function userMissions(): HasMany
    {
        return $this->hasMany(UserMission::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot('awarded_at')
            ->withTimestamps();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isSupremeManager(): bool
    {
        return $this->access_role === 'supreme_manager';
    }

    public function isManager(): bool
    {
        return in_array($this->access_role, ['manager', 'supreme_manager'], true);
    }

    public function isLeadershipOrAdmin(): bool
    {
        return $this->isManager() || $this->is_admin;
    }

    /**
     * Compute XP progress details for the HUD progress bar.
     *
     * @return array{level: int, rank_title: string, xp_total: int, current_level_min_xp: int, next_level_xp: int, xp_to_next: int, progress_percent: int}
     */
    public function levelProgress(): array
    {
        $levels = [
            1 => ['min' => 0, 'title' => 'Recruta da Prevenção'],
            2 => ['min' => 200, 'title' => 'Observador de Risco'],
            3 => ['min' => 450, 'title' => 'Condutor Consciente'],
            4 => ['min' => 750, 'title' => 'Guardião da Segurança'],
            5 => ['min' => 1100, 'title' => 'Especialista RTM'],
            6 => ['min' => 1550, 'title' => 'Embaixador HOP'],
            7 => ['min' => 2100, 'title' => 'Mestre Zero Acidentes'],
        ];

        $xp = (int) $this->xp_total;
        $currentLevel = 1;
        $currentTitle = $levels[1]['title'];
        $currentMin = 0;
        $nextXp = 200;

        foreach ($levels as $lvl => $meta) {
            if ($xp >= $meta['min']) {
                $currentLevel = $lvl;
                $currentTitle = $meta['title'];
                $currentMin = $meta['min'];
            } else {
                $nextXp = $meta['min'];
                break;
            }
        }

        if ($currentLevel === count($levels)) {
            $nextXp = $currentMin + 500;
        }

        $span = max(1, $nextXp - $currentMin);
        $percent = (int) min(100, round((($xp - $currentMin) / $span) * 100));

        return [
            'level' => $currentLevel,
            'rank_title' => $currentTitle,
            'xp_total' => $xp,
            'current_level_min_xp' => $currentMin,
            'next_level_xp' => $nextXp,
            'xp_to_next' => max(0, $nextXp - $xp),
            'progress_percent' => $percent,
        ];
    }
}

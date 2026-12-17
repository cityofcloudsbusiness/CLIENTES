<?php

namespace App\Services;

use App\Jobs\RefreshRankingCacheJob;
use App\Models\AuditLog;
use App\Models\Badge;
use App\Models\Challenge;
use App\Models\ChallengeAttempt;
use App\Models\Mission;
use App\Models\User;
use App\Models\UserMission;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class GamificationService
{
    /**
     * HOP-compliant XP calculation: rewards accuracy, risk perception, and learning effort — never speed or rushing.
     */
    public function calculateXp(Challenge $challenge, bool $isCorrect, float $accuracyScore, bool $isSpacedReview): int
    {
        if ($challenge->modality === 'find_the_risk') {
            $base = (int) round(($accuracyScore / 100) * $challenge->xp_reward);

            return max(15, $base);
        }

        if ($isCorrect) {
            return $isSpacedReview
                ? (int) round($challenge->xp_reward * 0.8)
                : $challenge->xp_reward;
        }

        // HOP principle: learning from an error still rewards engagement and reflection
        return 15;
    }

    /**
     * Apply XP, level progression, daily streak, mission progress, and badges to the collaborator.
     *
     * @return array{xp_earned: int, leveled_up: bool, new_level: int, rank_title: string, streak_days: int, unlocked_badges: array<int, array<string, mixed>>, completed_missions: array<int, array<string, mixed>>}
     */
    public function rewardAttempt(User $user, Challenge $challenge, ChallengeAttempt $attempt): array
    {
        $previousLevel = (int) $user->level;
        $xpEarned = (int) $attempt->xp_earned;

        $today = Carbon::today();
        $lastDate = $user->last_activity_date ? Carbon::parse($user->last_activity_date) : null;

        if ($lastDate === null) {
            $user->streak_days = 1;
        } elseif ($lastDate->isYesterday()) {
            $user->streak_days = $user->streak_days + 1;
        } elseif (! $lastDate->isToday()) {
            $user->streak_days = 1;
        }

        $user->longest_streak = max((int) $user->longest_streak, (int) $user->streak_days);
        $user->last_activity_date = $today;
        $user->xp_total = (int) $user->xp_total + $xpEarned;

        $progress = $user->levelProgress();
        $user->level = $progress['level'];
        $user->rank_title = $progress['rank_title'];
        $user->save();

        $completedMissions = $this->updateMissions($user, $challenge, $attempt);
        $unlockedBadges = $this->evaluateBadges($user, $challenge, $attempt, $completedMissions);

        // Recalculate XP/level if missions or badges awarded bonus XP
        $user->refresh();
        $finalProgress = $user->levelProgress();
        if ($finalProgress['level'] !== (int) $user->level) {
            $user->level = $finalProgress['level'];
            $user->rank_title = $finalProgress['rank_title'];
            $user->save();
        }

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'challenge_attempt_recorded',
            'auditable_type' => Challenge::class,
            'auditable_id' => $challenge->id,
            'metadata' => [
                'challenge_code' => $challenge->code,
                'is_correct' => $attempt->is_correct,
                'accuracy_score' => $attempt->accuracy_score,
                'xp_earned' => $xpEarned,
                'is_spaced_review' => $attempt->is_spaced_review,
            ],
            'created_at' => now(),
        ]);

        $this->invalidateRankingCaches($user);
        RefreshRankingCacheJob::dispatch($user->unit_id, $user->job_role_id);

        return [
            'xp_earned' => $xpEarned,
            'leveled_up' => $user->level > $previousLevel,
            'new_level' => (int) $user->level,
            'rank_title' => (string) $user->rank_title,
            'streak_days' => (int) $user->streak_days,
            'unlocked_badges' => $unlockedBadges,
            'completed_missions' => $completedMissions,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function updateMissions(User $user, Challenge $challenge, ChallengeAttempt $attempt): array
    {
        $activeMissions = Mission::query()
            ->where('is_active', true)
            ->whereDate('starts_at', '<=', now()->toDateString())
            ->whereDate('ends_at', '>=', now()->toDateString())
            ->get();

        $newlyCompleted = [];

        foreach ($activeMissions as $mission) {
            $matches = match ($mission->mission_type) {
                'daily_challenges' => $challenge->modality === 'daily_scenario' && $attempt->is_correct,
                'find_risks' => $challenge->modality === 'find_the_risk' && $attempt->accuracy_score >= 80,
                'memory_reviews' => $attempt->is_spaced_review && $attempt->is_correct,
                'sustainability' => $challenge->safetyTrack?->code === 'SUS' && $attempt->is_correct,
                'streak_days' => true,
                default => false,
            };

            if (! $matches) {
                continue;
            }

            $userMission = UserMission::query()->firstOrCreate(
                ['user_id' => $user->id, 'mission_id' => $mission->id],
                ['progress_count' => 0, 'is_completed' => false]
            );

            if ($userMission->is_completed) {
                continue;
            }

            if ($mission->mission_type === 'streak_days') {
                $userMission->progress_count = min($mission->target_count, (int) $user->streak_days);
            } else {
                $userMission->progress_count = min($mission->target_count, $userMission->progress_count + 1);
            }

            if ($userMission->progress_count >= $mission->target_count) {
                $userMission->is_completed = true;
                $userMission->completed_at = now();
                $userMission->xp_claimed_at = now();
                $user->increment('xp_total', $mission->xp_reward);

                $newlyCompleted[] = [
                    'id' => $mission->id,
                    'title' => $mission->title,
                    'xp_reward' => $mission->xp_reward,
                    'badge_code' => $mission->badge_code,
                ];
            }

            $userMission->save();
        }

        return $newlyCompleted;
    }

    /**
     * @param  array<int, array<string, mixed>>  $completedMissions
     * @return array<int, array<string, mixed>>
     */
    private function evaluateBadges(User $user, Challenge $challenge, ChallengeAttempt $attempt, array $completedMissions): array
    {
        $candidateCodes = [];

        if ($attempt->is_correct && $challenge->safetyTrack?->code === 'CHU') {
            $candidateCodes[] = 'GUARDIAO_CHUVA';
        }

        if ($challenge->modality === 'find_the_risk' && $attempt->accuracy_score >= 100) {
            $candidateCodes[] = 'CACADOR_RISCOS';
        }

        if ($attempt->is_correct && $challenge->safetyTrack?->code === 'HOP') {
            $candidateCodes[] = 'EMBAIXADOR_HOP';
        }

        if ($attempt->is_correct && $challenge->safetyTrack?->code === 'SUS') {
            $candidateCodes[] = 'GUARDIAO_VERDE';
        }

        if ($user->streak_days >= 5) {
            $candidateCodes[] = 'OFENSIVA_5';
        }

        foreach ($completedMissions as $mission) {
            if (! empty($mission['badge_code'])) {
                $candidateCodes[] = (string) $mission['badge_code'];
            }
        }

        $candidateCodes = array_values(array_unique($candidateCodes));
        if ($candidateCodes === []) {
            return [];
        }

        $existingIds = $user->badges()->pluck('badges.id')->all();
        $badges = Badge::query()->whereIn('code', $candidateCodes)->whereNotIn('id', $existingIds)->get();

        $unlocked = [];
        foreach ($badges as $badge) {
            $user->badges()->attach($badge->id, ['awarded_at' => now()]);
            $user->increment('xp_total', $badge->xp_bonus);
            $unlocked[] = [
                'id' => $badge->id,
                'code' => $badge->code,
                'name' => $badge->name,
                'description' => $badge->description,
                'tier' => $badge->tier,
                'xp_bonus' => $badge->xp_bonus,
            ];
        }

        return $unlocked;
    }

    /**
     * Retrieve cached dynamic leaderboard by scope: general, unit, or role.
     *
     * @return array{scope: string, user_position: int, total_competitors: int, entries: array<int, array<string, mixed>>}
     */
    public function getRanking(User $user, string $scope = 'unit'): array
    {
        $cacheKey = match ($scope) {
            'unit' => "ranking:unit:{$user->unit_id}",
            'role' => "ranking:role:{$user->job_role_id}",
            default => 'ranking:general',
        };

        /** @var array<int, array<string, mixed>> $entriesArray */
        $entriesArray = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($user, $scope): array {
            $query = User::query()
                ->with(['unit:id,code,name', 'jobRole:id,slug,name'])
                ->where('is_active', true)
                ->where('is_admin', false)
                ->orderByDesc('xp_total')
                ->orderByDesc('streak_days')
                ->orderBy('name');

            if ($scope === 'unit' && $user->unit_id !== null) {
                $query->where('unit_id', $user->unit_id);
            } elseif ($scope === 'role' && $user->job_role_id !== null) {
                $query->where('job_role_id', $user->job_role_id);
            }

            return $query->get()->values()->map(function (User $u, int $index): array {
                return [
                    'position' => $index + 1,
                    'user_id' => $u->id,
                    'ctr_code' => $u->ctr_code,
                    'name' => $u->name,
                    'avatar_initials' => $u->avatar_initials ?: strtoupper(substr($u->name, 0, 2)),
                    'unit_name' => $u->unit?->name ?? 'LOG TRF',
                    'role_name' => $u->jobRole?->name ?? 'Colaborador',
                    'xp_total' => (int) $u->xp_total,
                    'level' => (int) $u->level,
                    'rank_title' => (string) $u->rank_title,
                    'streak_days' => (int) $u->streak_days,
                ];
            })->all();
        });

        $entries = collect($entriesArray);
        $userEntry = $entries->firstWhere('user_id', $user->id);

        return [
            'scope' => $scope,
            'user_position' => $userEntry['position'] ?? ($entries->count() + 1),
            'total_competitors' => $entries->count(),
            'entries' => $entries->take(20)->values()->all(),
        ];
    }

    public function invalidateRankingCaches(User $user): void
    {
        Cache::forget('ranking:general');
        if ($user->unit_id !== null) {
            Cache::forget("ranking:unit:{$user->unit_id}");
        }
        if ($user->job_role_id !== null) {
            Cache::forget("ranking:role:{$user->job_role_id}");
        }
    }
}

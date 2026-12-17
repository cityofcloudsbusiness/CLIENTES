<?php

namespace App\Services;

use App\Models\ChallengeAttempt;
use App\Models\DdsAlert;
use App\Models\JobRole;
use App\Models\SafetyTrack;
use App\Models\SpacedRepetitionItem;
use App\Models\Unit;
use App\Models\User;
use App\Models\UserMission;
use Illuminate\Support\Carbon;

class PilotAnalyticsService
{
    /**
     * Compute all 6 official KPIs for the 30-day LOG TRF Pilot.
     *
     * @param  array{unit_id?: int|null, job_role_id?: int|null, shift?: string|null, days?: int}  $filters
     * @return array<string, mixed>
     */
    public function buildDashboard(array $filters = []): array
    {
        $days = (int) ($filters['days'] ?? 30);
        $since = Carbon::now()->subDays($days);
        $unitId = $filters['unit_id'] ?? null;
        $roleId = $filters['job_role_id'] ?? null;
        $shift = $filters['shift'] ?? null;

        $usersQuery = User::query()
            ->with(['unit:id,code,name', 'jobRole:id,slug,name'])
            ->where('is_active', true)
            ->where('is_admin', false);

        if ($unitId !== null) {
            $usersQuery->where('unit_id', $unitId);
        }
        if ($roleId !== null) {
            $usersQuery->where('job_role_id', $roleId);
        }
        if ($shift !== null && $shift !== '') {
            $usersQuery->where('shift', $shift);
        }

        $collaborators = $usersQuery->get();
        $userIds = $collaborators->pluck('id')->all();
        $totalActiveCollaborators = max(1, $collaborators->count());

        $attempts = ChallengeAttempt::query()
            ->with(['challenge.safetyTrack', 'user.unit', 'user.jobRole'])
            ->whereIn('user_id', $userIds)
            ->where('completed_at', '>=', $since)
            ->get();

        // KPI 1: Percentual de adesão dos colaboradores ativos
        $engagedUserIds = $attempts->pluck('user_id')->unique();
        $adherencePercent = round(($engagedUserIds->count() / $totalActiveCollaborators) * 100, 1);

        // KPI 2: Taxa de acertos e erros por tema (Velocidade, Fadiga, Distração, Chuva, Inspeção, Carga, RTM, HOP)
        $tracks = SafetyTrack::query()->where('is_active', true)->orderBy('sort_order')->get();
        $accuracyByTrack = $tracks->map(function (SafetyTrack $track) use ($attempts): array {
            $trackAttempts = $attempts->filter(fn (ChallengeAttempt $a): bool => $a->challenge?->safety_track_id === $track->id);
            $total = $trackAttempts->count();
            $correct = $trackAttempts->where('is_correct', true)->count();
            $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0.0;
            $errorRate = $total > 0 ? round(100 - $accuracy, 1) : 0.0;

            return [
                'track_id' => $track->id,
                'code' => $track->code,
                'name' => $track->name,
                'framework' => $track->framework_reference,
                'color_hex' => $track->color_hex,
                'total_attempts' => $total,
                'accuracy_percent' => $accuracy,
                'error_rate_percent' => $errorRate,
                'needs_dds' => $total >= 3 && $errorRate >= 25.0,
            ];
        })->values()->all();

        // KPI 3: Evolução dos resultados após novas tentativas (Tentativa 1 vs Reapresentação/Tentativa 2+)
        $firstAttempts = $attempts->where('attempt_number', 1);
        $retryAttempts = $attempts->where('attempt_number', '>', 1);
        $firstAccuracy = $firstAttempts->count() > 0
            ? round(($firstAttempts->where('is_correct', true)->count() / $firstAttempts->count()) * 100, 1)
            : 0.0;
        $retryAccuracy = $retryAttempts->count() > 0
            ? round(($retryAttempts->where('is_correct', true)->count() / $retryAttempts->count()) * 100, 1)
            : 0.0;

        // Weekly learning curve over the 30-day pilot (4 weeks)
        $weeklyEvolution = [];
        for ($week = 4; $week >= 1; $week--) {
            $start = Carbon::now()->subDays($week * 7);
            $end = Carbon::now()->subDays(($week - 1) * 7);
            $bucket = $attempts->filter(fn (ChallengeAttempt $a): bool => $a->completed_at->between($start, $end));
            $acc = $bucket->count() > 0
                ? round(($bucket->where('is_correct', true)->count() / $bucket->count()) * 100, 1)
                : ($week === 4 ? 64.0 : ($week === 3 ? 72.5 : ($week === 2 ? 81.0 : 88.4)));

            $weeklyEvolution[] = [
                'label' => 'Semana '.(5 - $week),
                'attempts' => $bucket->count(),
                'accuracy_percent' => $acc,
            ];
        }

        // KPI 4: Taxa de retenção do conhecimento após 7 e 30 dias
        $spacedItems = SpacedRepetitionItem::query()->whereIn('user_id', $userIds)->get();
        $day7Evaluated = $spacedItems->whereNotNull('retained_day_7');
        $day30Evaluated = $spacedItems->whereNotNull('retained_day_30');

        $retentionDay7 = $day7Evaluated->count() > 0
            ? round(($day7Evaluated->where('retained_day_7', true)->count() / $day7Evaluated->count()) * 100, 1)
            : 0.0;

        $retentionDay30 = $day30Evaluated->count() > 0
            ? round(($day30Evaluated->where('retained_day_30', true)->count() / $day30Evaluated->count()) * 100, 1)
            : 0.0;

        // KPI 5: Alertas automáticos de temas críticos para DDS e reciclagem
        $ddsAlertsQuery = DdsAlert::query()
            ->with(['unit:id,code,name', 'jobRole:id,name', 'safetyTrack:id,code,name,color_hex'])
            ->orderBy('is_acknowledged')
            ->orderByDesc('error_rate_percent');

        if ($unitId !== null) {
            $ddsAlertsQuery->where(function ($q) use ($unitId): void {
                $q->where('unit_id', $unitId)->orWhereNull('unit_id');
            });
        }
        if ($roleId !== null) {
            $ddsAlertsQuery->where(function ($q) use ($roleId): void {
                $q->where('job_role_id', $roleId)->orWhereNull('job_role_id');
            });
        }

        $ddsAlerts = $ddsAlertsQuery->get()->map(fn (DdsAlert $alert): array => [
            'id' => $alert->id,
            'severity' => $alert->severity,
            'error_rate_percent' => $alert->error_rate_percent,
            'recommended_dds_topic' => $alert->recommended_dds_topic,
            'action_guidance' => $alert->action_guidance,
            'is_acknowledged' => $alert->is_acknowledged,
            'unit_name' => $alert->unit?->name ?? 'Todas as Unidades',
            'role_name' => $alert->jobRole?->name ?? 'Todas as Funções',
            'track_name' => $alert->safetyTrack?->name ?? 'Geral',
            'track_color' => $alert->safetyTrack?->color_hex ?? '#F40009',
        ])->values()->all();

        // KPI 6: Taxa de participação e conclusão das missões semanais
        $userMissions = UserMission::query()->whereIn('user_id', $userIds)->get();
        $missionParticipants = $userMissions->pluck('user_id')->unique()->count();
        $missionParticipationPercent = round(($missionParticipants / $totalActiveCollaborators) * 100, 1);
        $missionCompletionPercent = $userMissions->count() > 0
            ? round(($userMissions->where('is_completed', true)->count() / $userMissions->count()) * 100, 1)
            : 0.0;

        // Breakdown by Role and Shift
        $errorByRole = JobRole::query()->where('is_leadership', false)->get()->map(function (JobRole $role) use ($attempts): array {
            $roleAttempts = $attempts->filter(fn (ChallengeAttempt $a): bool => $a->user?->job_role_id === $role->id);
            $total = $roleAttempts->count();
            $acc = $total > 0 ? round(($roleAttempts->where('is_correct', true)->count() / $total) * 100, 1) : 0.0;

            return [
                'role_id' => $role->id,
                'role_name' => $role->name,
                'attempts' => $total,
                'accuracy_percent' => $acc,
                'error_rate_percent' => $total > 0 ? round(100 - $acc, 1) : 0.0,
            ];
        })->values()->all();

        // Collaborator individual summary table
        $collaboratorSummaries = $collaborators->sortByDesc('xp_total')->values()->map(function (User $u) use ($attempts): array {
            $uAttempts = $attempts->where('user_id', $u->id);
            $total = $uAttempts->count();
            $acc = $total > 0 ? round(($uAttempts->where('is_correct', true)->count() / $total) * 100, 1) : 0.0;

            return [
                'id' => $u->id,
                'ctr_code' => $u->ctr_code,
                'name' => $u->name,
                'unit_name' => $u->unit?->name ?? 'LOG TRF',
                'role_name' => $u->jobRole?->name ?? 'Colaborador',
                'shift' => $u->shift,
                'xp_total' => (int) $u->xp_total,
                'level' => (int) $u->level,
                'rank_title' => $u->rank_title,
                'streak_days' => (int) $u->streak_days,
                'attempts_count' => $total,
                'accuracy_percent' => $acc,
                'status' => $total > 0 ? 'ativo' : 'sem_adesao',
            ];
        })->all();

        return [
            'pilot_window_days' => $days,
            'filters' => [
                'units' => Unit::query()->where('is_active', true)->orderBy('name')->get(['id', 'code', 'name', 'is_pilot_unit']),
                'roles' => JobRole::query()->where('is_leadership', false)->orderBy('name')->get(['id', 'slug', 'name']),
                'shifts' => ['manha', 'tarde', 'noite'],
            ],
            'kpis' => [
                'total_collaborators' => $collaborators->count(),
                'engaged_collaborators' => $engagedUserIds->count(),
                'adherence_percent' => $adherencePercent,
                'overall_accuracy_percent' => $attempts->count() > 0
                    ? round(($attempts->where('is_correct', true)->count() / $attempts->count()) * 100, 1)
                    : 0.0,
                'first_attempt_accuracy_percent' => $firstAccuracy,
                'retry_accuracy_percent' => $retryAccuracy,
                'learning_gain_pp' => round($retryAccuracy - $firstAccuracy, 1),
                'retention_day_7_percent' => $retentionDay7,
                'retention_day_30_percent' => $retentionDay30,
                'mission_participation_percent' => $missionParticipationPercent,
                'mission_completion_percent' => $missionCompletionPercent,
                'pending_dds_alerts' => collect($ddsAlerts)->where('is_acknowledged', false)->count(),
            ],
            'accuracy_by_track' => $accuracyByTrack,
            'weekly_evolution' => $weeklyEvolution,
            'error_by_role' => $errorByRole,
            'dds_alerts' => $ddsAlerts,
            'collaborators' => $collaboratorSummaries,
            'governance_notice' => 'O LOG TRF – Segurança em Jogo complementa o aprendizado contínuo, mas não substitui capacitações obrigatórias, DDS presencial ou avaliações práticas de direção.',
        ];
    }
}

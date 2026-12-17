<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ChallengeAttempt;
use App\Models\DdsAlert;
use App\Models\User;
use App\Services\PilotAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadershipController extends Controller
{
    public function __construct(
        private PilotAnalyticsService $analytics,
    ) {}

    public function dashboard(Request $request): JsonResponse
    {
        if (! $request->user()?->isManager()) {
            return response()->json(['message' => 'Acesso restrito a Gestores aprovados.'], 403);
        }

        $filters = [
            'unit_id' => $request->filled('unit_id') ? (int) $request->query('unit_id') : null,
            'job_role_id' => $request->filled('job_role_id') ? (int) $request->query('job_role_id') : null,
            'shift' => $request->filled('shift') ? (string) $request->query('shift') : null,
            'days' => $request->filled('days') ? max(7, min(90, (int) $request->query('days'))) : 30,
        ];

        return response()->json($this->analytics->buildDashboard($filters));
    }

    public function acknowledgeAlert(Request $request, DdsAlert $alert): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->isManager()) {
            return response()->json(['message' => 'Acesso restrito a Gestores aprovados.'], 403);
        }

        $alert->is_acknowledged = true;
        $alert->acknowledged_by = $user->id;
        $alert->acknowledged_at = now();
        $alert->save();

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'dds_alert_acknowledged',
            'auditable_type' => DdsAlert::class,
            'auditable_id' => $alert->id,
            'metadata' => ['topic' => $alert->recommended_dds_topic],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json(['alert' => $alert]);
    }

    public function collaboratorHistory(Request $request, User $user): JsonResponse
    {
        if (! $request->user()?->isManager()) {
            return response()->json(['message' => 'Acesso restrito a Gestores aprovados.'], 403);
        }

        $user->load(['unit', 'jobRole', 'badges']);

        $attempts = ChallengeAttempt::query()
            ->with(['challenge.safetyTrack', 'selectedOption'])
            ->where('user_id', $user->id)
            ->orderByDesc('completed_at')
            ->limit(40)
            ->get()
            ->map(fn (ChallengeAttempt $a): array => [
                'id' => $a->id,
                'challenge_code' => $a->challenge?->code,
                'challenge_title' => $a->challenge?->title,
                'track_name' => $a->challenge?->safetyTrack?->name,
                'modality' => $a->challenge?->modality,
                'attempt_number' => $a->attempt_number,
                'is_correct' => $a->is_correct,
                'accuracy_score' => $a->accuracy_score,
                'xp_earned' => $a->xp_earned,
                'review_stage' => $a->review_stage,
                'completed_at' => $a->completed_at->toIso8601String(),
            ]);

        return response()->json([
            'collaborator' => [
                'id' => $user->id,
                'ctr_code' => $user->ctr_code,
                'name' => $user->name,
                'unit' => $user->unit?->name,
                'job_role' => $user->jobRole?->name,
                'shift' => $user->shift,
                'xp_total' => $user->xp_total,
                'level' => $user->level,
                'rank_title' => $user->rank_title,
                'streak_days' => $user->streak_days,
                'badges_count' => $user->badges->count(),
            ],
            'attempts' => $attempts,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->isManager(), 403, 'Acesso restrito a Gestores aprovados.');

        $dashboard = $this->analytics->buildDashboard([
            'unit_id' => $request->filled('unit_id') ? (int) $request->query('unit_id') : null,
            'job_role_id' => $request->filled('job_role_id') ? (int) $request->query('job_role_id') : null,
            'shift' => $request->filled('shift') ? (string) $request->query('shift') : null,
            'days' => 30,
        ]);

        $filename = 'LOG-TRF-Relatorio-Piloto-30-Dias-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($dashboard): void {
            $out = fopen('php://output', 'wb');
            if ($out === false) {
                return;
            }

            // UTF-8 BOM for clean Excel opening in Portuguese
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['CTR', 'Colaborador', 'Unidade', 'Função', 'Turno', 'XP Total', 'Nível', 'Patente', 'Ofensiva (Dias)', 'Tentativas (30d)', 'Taxa Acerto (%)', 'Status'], ';');

            foreach ($dashboard['collaborators'] as $row) {
                fputcsv($out, [
                    $row['ctr_code'],
                    $row['name'],
                    $row['unit_name'],
                    $row['role_name'],
                    $row['shift'],
                    $row['xp_total'],
                    $row['level'],
                    $row['rank_title'],
                    $row['streak_days'],
                    $row['attempts_count'],
                    $row['accuracy_percent'],
                    $row['status'],
                ], ';');
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

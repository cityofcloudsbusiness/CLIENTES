<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Campaign;
use App\Models\Challenge;
use App\Models\ChallengeAttempt;
use App\Models\ChallengeOption;
use App\Models\GameModule;
use App\Models\Mission;
use App\Models\SafetyTrack;
use App\Models\User;
use App\Models\UserMission;
use App\Models\UserStageProgress;
use App\Services\GamificationService;
use App\Services\SpacedRepetitionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function __construct(
        private GamificationService $gamification,
        private SpacedRepetitionService $spacedRepetition,
    ) {}

    public function home(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->load(['unit', 'jobRole', 'badges']);

        $dailyChallenge = Challenge::query()
            ->with(['safetyTrack', 'options'])
            ->where('status', 'validated')
            ->where('modality', 'daily_scenario')
            ->orderByDesc('is_daily_featured')
            ->orderBy('id')
            ->first();

        $completedToday = $dailyChallenge !== null && ChallengeAttempt::query()
            ->where('user_id', $user->id)
            ->where('challenge_id', $dailyChallenge->id)
            ->whereDate('completed_at', now()->toDateString())
            ->exists();

        $scenarios = Challenge::query()
            ->with(['safetyTrack', 'options'])
            ->where('status', 'validated')
            ->where('modality', 'daily_scenario')
            ->orderByDesc('is_daily_featured')
            ->orderBy('id')
            ->get();

        $findRiskChallenges = Challenge::query()
            ->with(['safetyTrack', 'hotspots'])
            ->where('status', 'validated')
            ->where('modality', 'find_the_risk')
            ->orderBy('id')
            ->get();

        $memoryQueue = $this->spacedRepetition->getQueueForUser($user);
        $rankingUnit = $this->gamification->getRanking($user, 'unit');

        $missions = Mission::query()
            ->with('campaign')
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function (Mission $mission) use ($user): array {
                $um = UserMission::query()
                    ->where('user_id', $user->id)
                    ->where('mission_id', $mission->id)
                    ->first();

                $progress = $um?->progress_count ?? 0;

                return [
                    'id' => $mission->id,
                    'code' => $mission->code,
                    'title' => $mission->title,
                    'description' => $mission->description,
                    'mission_type' => $mission->mission_type,
                    'target_count' => $mission->target_count,
                    'progress_count' => $progress,
                    'progress_percent' => (int) min(100, round(($progress / max(1, $mission->target_count)) * 100)),
                    'xp_reward' => $mission->xp_reward,
                    'is_completed' => (bool) ($um?->is_completed ?? false),
                    'campaign_name' => $mission->campaign?->name,
                ];
            })->values()->all();

        $modulesPayload = $this->buildModulesPayloadForUser($user);
        $requestedModuleId = $request->filled('module_id') ? (int) $request->query('module_id') : null;

        $activeModule = null;
        if ($requestedModuleId !== null) {
            $activeModule = collect($modulesPayload)->firstWhere('id', $requestedModuleId);
        }
        if ($activeModule === null) {
            // Default to the highest unlocked module that isn't completed yet (or the last unlocked module)
            $activeModule = collect($modulesPayload)
                ->first(fn (array $m): bool => $m['unlocked'] && ! $m['is_completed'])
                ?? collect($modulesPayload)->last(fn (array $m): bool => $m['unlocked'])
                ?? ($modulesPayload[0] ?? null);
        }

        $roadStages = $activeModule['stages'] ?? [];
        $sustainabilityZone = $this->buildSustainabilityZoneForUser($user);

        return response()->json([
            'daily_challenge' => $dailyChallenge,
            'daily_completed_today' => $completedToday,
            'modules' => $modulesPayload,
            'active_module' => $activeModule,
            'road_stages' => $roadStages,
            'sustainability_zone' => $sustainabilityZone,
            'scenarios' => $scenarios,
            'find_risk_challenges' => $findRiskChallenges,
            'memory_summary' => [
                'due_count' => $memoryQueue['due_count'],
                'upcoming_count' => $memoryQueue['upcoming_count'],
                'mastered_count' => $memoryQueue['mastered_count'],
            ],
            'active_missions' => $missions,
            'ranking_preview' => [
                'user_position' => $rankingUnit['user_position'],
                'total_competitors' => $rankingUnit['total_competitors'],
                'top_entries' => array_slice($rankingUnit['entries'], 0, 5),
            ],
            'tracks' => SafetyTrack::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function completeStage(Request $request, int $stageNumber): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'game_module_id' => ['nullable', 'integer', 'exists:game_modules,id'],
            'score_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'correct_count' => ['required', 'integer', 'min:0'],
            'total_count' => ['required', 'integer', 'min:1'],
        ]);

        $isSustainabilityStage = $stageNumber === 8 && empty($validated['game_module_id']);
        $module = null;

        if (! $isSustainabilityStage) {
            $module = ! empty($validated['game_module_id'])
                ? GameModule::query()->findOrFail((int) $validated['game_module_id'])
                : GameModule::query()->where('is_active', true)->orderBy('order_index')->first();

            if ($module === null || $stageNumber < 1) {
                return response()->json(['message' => 'Fase inválida.'], 422);
            }

            // Enforce module unlock: Module N > 1 requires previous module's levels to be passed
            $allModules = $this->buildModulesPayloadForUser($user);
            $moduleState = collect($allModules)->firstWhere('id', $module->id);
            if ($moduleState === null || ! $moduleState['unlocked']) {
                return response()->json([
                    'message' => 'Conclua o módulo anterior antes de iniciar este módulo.',
                ], 403);
            }

            // Enforce progressive stage unlock within the module
            if ($stageNumber > 1) {
                $prevPassed = UserStageProgress::query()
                    ->where('user_id', $user->id)
                    ->where('game_module_id', $module->id)
                    ->where('stage_number', $stageNumber - 1)
                    ->where('is_passed', true)
                    ->exists();

                if (! $prevPassed) {
                    return response()->json([
                        'message' => 'Você precisa concluir o Nível '.($stageNumber - 1).' com pontuação suficiente antes de avançar.',
                    ], 403);
                }
            }
        }

        $score = round((float) $validated['score_percent'], 1);
        $stageChallenges = $isSustainabilityStage
            ? Challenge::query()->where('stage_number', 8)->whereNull('game_module_id')->get()
            : Challenge::query()->where('game_module_id', $module->id)->where('stage_number', $stageNumber)->get();

        $isRiskStage = $stageChallenges->contains(fn (Challenge $c): bool => $c->modality === 'find_the_risk');
        $minPass = $isRiskStage ? 80.0 : ($isSustainabilityStage ? 75.0 : 66.0);
        $passed = $score >= $minPass;

        $stars = 0;
        if ($passed) {
            $stars = $score >= 99.0 ? 3 : ($score >= 80.0 ? 2 : 1);
        }

        $existing = UserStageProgress::query()->firstOrNew([
            'user_id' => $user->id,
            'game_module_id' => $isSustainabilityStage ? null : $module->id,
            'stage_number' => $stageNumber,
        ]);

        $wasAlreadyPassed = (bool) $existing->is_passed;
        $existing->attempts_count = (int) $existing->attempts_count + 1;
        $existing->best_score_percent = max((float) $existing->best_score_percent, $score);
        $existing->stars = max((int) $existing->stars, $stars);

        if ($passed) {
            $existing->is_passed = true;
            $existing->passed_at = $existing->passed_at ?? now();
        }
        $existing->save();

        $stageBonusXp = 0;
        if ($passed && ! $wasAlreadyPassed) {
            $stageBonusXp = 40;
            $user->increment('xp_total', $stageBonusXp);
            $user->refresh();
            $progress = $user->levelProgress();
            $user->level = $progress['level'];
            $user->rank_title = $progress['rank_title'];
            $user->save();
            $this->gamification->invalidateRankingCaches($user);
        }

        $user->refresh();
        $updatedModules = $this->buildModulesPayloadForUser($user);
        $currentModPayload = $module !== null ? collect($updatedModules)->firstWhere('id', $module->id) : ($updatedModules[0] ?? null);

        $unlockedNextStage = null;
        $unlockedNextModule = null;

        if ($passed && ! $isSustainabilityStage && $currentModPayload !== null) {
            $totalLevelsInModule = count($currentModPayload['stages']);
            if ($stageNumber < $totalLevelsInModule) {
                $unlockedNextStage = $stageNumber + 1;
            } else {
                // Completed the last level of this module -> unlock next module!
                $nextMod = collect($updatedModules)->first(
                    fn (array $m): bool => $m['order_index'] > $currentModPayload['order_index'] && $m['unlocked']
                );
                if ($nextMod !== null) {
                    $unlockedNextModule = [
                        'id' => $nextMod['id'],
                        'order_index' => $nextMod['order_index'],
                        'name' => $nextMod['name'],
                        'short_name' => $nextMod['short_name'],
                        'emoji' => $nextMod['emoji'],
                    ];
                }
            }
        }

        return response()->json([
            'stage_number' => $stageNumber,
            'game_module_id' => $module?->id,
            'is_passed' => $passed,
            'stars' => $stars,
            'score_percent' => $score,
            'min_pass_percent' => $minPass,
            'stage_bonus_xp' => $stageBonusXp,
            'unlocked_next_stage' => $unlockedNextStage,
            'unlocked_next_module' => $unlockedNextModule,
            'is_sustainability_stage' => $isSustainabilityStage,
            'modules' => $updatedModules,
            'active_module' => $currentModPayload,
            'road_stages' => $currentModPayload['stages'] ?? [],
            'sustainability_zone' => $this->buildSustainabilityZoneForUser($user),
            'user_hud' => [
                'xp_total' => (int) $user->xp_total,
                'level' => (int) $user->level,
                'rank_title' => $user->rank_title,
                'streak_days' => (int) $user->streak_days,
                'level_progress' => $user->levelProgress(),
            ],
        ]);
    }

    /**
     * Build all active GameModules (10+ dynamic modules) with their stages & lock/unlock progression.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildModulesPayloadForUser(User $user): array
    {
        $modules = GameModule::query()
            ->where('is_active', true)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();

        $allChallenges = Challenge::query()
            ->with(['safetyTrack', 'options', 'hotspots'])
            ->where('status', 'validated')
            ->whereNotNull('game_module_id')
            ->whereNotNull('stage_number')
            ->orderBy('stage_number')
            ->orderBy('stage_order')
            ->orderBy('id')
            ->get()
            ->groupBy('game_module_id');

        $progressRecords = UserStageProgress::query()
            ->where('user_id', $user->id)
            ->whereNotNull('game_module_id')
            ->get()
            ->groupBy('game_module_id');

        $levelEmojis = ['🌧️', '🚗', '⛰️', '🛠️', '📦', '🌙', '🛡️', '⚡', '🎯', '🏆'];

        $result = [];
        $previousModuleCompleted = true; // Module 1 is always unlocked!

        foreach ($modules as $modIdx => $module) {
            $modChallenges = $allChallenges->get($module->id, collect());
            $groupedByStage = $modChallenges->groupBy('stage_number')->sortKeys();
            $modProgress = $progressRecords->get($module->id, collect())->keyBy('stage_number');

            $moduleUnlocked = $modIdx === 0 || $previousModuleCompleted;
            $stages = [];
            $prevStagePassed = true;
            $passedLevelsCount = 0;

            foreach ($groupedByStage as $stageNum => $stageChallenges) {
                $stageNum = (int) $stageNum;
                /** @var UserStageProgress|null $prog */
                $prog = $modProgress->get($stageNum);
                $isPassed = (bool) ($prog?->is_passed ?? false);
                if ($isPassed) {
                    $passedLevelsCount++;
                }

                $first = $stageChallenges->first();
                $isRisk = $stageChallenges->contains(fn (Challenge $c): bool => $c->modality === 'find_the_risk');
                $stageUnlocked = $moduleUnlocked && ($stageNum === 1 || $prevStagePassed);

                $stages[] = [
                    'stage_number' => $stageNum,
                    'game_module_id' => $module->id,
                    'module_order_index' => $module->order_index,
                    'module_name' => $module->short_name,
                    'short_label' => $first?->discipline_label ?: "Nível {$stageNum}",
                    'title' => $first?->title ?: "Disciplina {$stageNum}",
                    'subtitle' => $first?->scenario_context ?: $module->discipline_focus,
                    'emoji' => $isRisk ? '🔍' : ($module->emoji ?: $levelEmojis[($stageNum - 1) % count($levelEmojis)]),
                    'color' => $module->accent_hex ?: '#F40009',
                    'framework' => $first?->rtm_hop_reference ?: $module->discipline_focus,
                    'modality' => $isRisk ? 'find_the_risk' : 'quiz',
                    'min_pass_percent' => $isRisk ? 80 : 66,
                    'questions_count' => $stageChallenges->count(),
                    'total_xp_possible' => (int) $stageChallenges->sum('xp_reward') + 40,
                    'unlocked' => $stageUnlocked,
                    'is_passed' => $isPassed,
                    'stars' => (int) ($prog?->stars ?? 0),
                    'best_score_percent' => (float) ($prog?->best_score_percent ?? 0),
                    'attempts_count' => (int) ($prog?->attempts_count ?? 0),
                    'challenges' => $stageChallenges->values()->all(),
                ];

                $prevStagePassed = $isPassed;
            }

            $totalLevels = count($stages);
            $isCompleted = $totalLevels > 0 && $passedLevelsCount >= $totalLevels;

            $result[] = [
                'id' => $module->id,
                'code' => $module->code,
                'order_index' => $module->order_index,
                'name' => $module->name,
                'short_name' => $module->short_name,
                'discipline_focus' => $module->discipline_focus,
                'description' => $module->description,
                'emoji' => $module->emoji,
                'scenery_type' => $module->scenery_type,
                'bg_top_hex' => $module->bg_top_hex,
                'bg_bottom_hex' => $module->bg_bottom_hex,
                'road_hex' => $module->road_hex,
                'accent_hex' => $module->accent_hex,
                'unlocked' => $moduleUnlocked,
                'is_completed' => $isCompleted,
                'passed_levels_count' => $passedLevelsCount,
                'total_levels_count' => $totalLevels,
                'stages' => $stages,
            ];

            $previousModuleCompleted = $isCompleted;
        }

        return $result;
    }

    /**
     * Build the always-unlocked Coca-Cola Sustainability Eco-Zone + ESG impact telemetry.
     *
     * @return array<string, mixed>
     */
    private function buildSustainabilityZoneForUser(User $user): array
    {
        $ecoChallenges = Challenge::query()
            ->with(['safetyTrack', 'options'])
            ->where('status', 'validated')
            ->where('stage_number', 8)
            ->whereNull('game_module_id')
            ->orderBy('stage_order')
            ->get();

        $ecoChallengeIds = $ecoChallenges->pluck('id')->all();

        $userEcoCorrect = ChallengeAttempt::query()
            ->where('user_id', $user->id)
            ->whereIn('challenge_id', $ecoChallengeIds)
            ->where('is_correct', true)
            ->count();

        $companyEcoCorrect = ChallengeAttempt::query()
            ->whereIn('challenge_id', $ecoChallengeIds)
            ->where('is_correct', true)
            ->count();

        $prog = UserStageProgress::query()
            ->where('user_id', $user->id)
            ->whereNull('game_module_id')
            ->where('stage_number', 8)
            ->first();

        $userEcoPoints = $userEcoCorrect * 120 + ($prog?->is_passed ? 200 : 0);
        $companyEcoPoints = 1450 + ($companyEcoCorrect * 120);
        $co2SavedKg = round(42.5 + ($userEcoCorrect * 14.5) + ($companyEcoCorrect * 4.2), 1);
        $cansRecycledEquiv = 320 + ($userEcoCorrect * 45) + ($companyEcoCorrect * 18);
        $economyTier = $userEcoPoints >= 500 ? 'Ouro Verde ESG' : ($userEcoPoints >= 200 ? 'Prata Sustentável' : 'Semente Verde');

        return [
            'stage_number' => 8,
            'game_module_id' => null,
            'short_label' => 'Sustentabilidade',
            'title' => 'Campo da Sustentabilidade · Eco-Logística Coca-Cola',
            'subtitle' => 'Reciclagem de latinhas, lixo zero na rota, caminhões elétricos e economia sustentável ESG.',
            'emoji' => '🌿',
            'color' => '#10B981',
            'framework' => 'ESG Coca-Cola · Um Mundo Sem Resíduos & Frota Elétrica',
            'modality' => 'quiz',
            'min_pass_percent' => 75,
            'questions_count' => $ecoChallenges->count(),
            'total_xp_possible' => (int) $ecoChallenges->sum('xp_reward') + 40,
            'unlocked' => true,
            'is_sustainability_zone' => true,
            'is_passed' => (bool) ($prog?->is_passed ?? false),
            'stars' => (int) ($prog?->stars ?? 0),
            'best_score_percent' => (float) ($prog?->best_score_percent ?? 0),
            'challenges' => $ecoChallenges->values()->all(),
            'eco_ecosystem' => [
                'user_eco_points' => $userEcoPoints,
                'company_eco_points' => $companyEcoPoints,
                'co2_saved_kg' => $co2SavedKg,
                'cans_recycled_equiv' => $cansRecycledEquiv,
                'economy_tier' => $economyTier,
                'economy_progress_percent' => (int) min(100, round(($userEcoPoints / 680) * 100)),
            ],
        ];
    }

    public function challenges(Request $request): JsonResponse
    {
        $modality = $request->query('modality');
        $trackId = $request->query('safety_track_id');

        $query = Challenge::query()
            ->with(['safetyTrack', 'options', 'hotspots'])
            ->where('status', 'validated')
            ->orderByDesc('is_daily_featured')
            ->orderBy('id');

        if (is_string($modality) && $modality !== '') {
            $query->where('modality', $modality);
        }

        if ($trackId !== null && $trackId !== '') {
            $query->where('safety_track_id', (int) $trackId);
        }

        return response()->json([
            'challenges' => $query->get(),
        ]);
    }

    public function showChallenge(Challenge $challenge): JsonResponse
    {
        $challenge->load(['safetyTrack', 'options', 'hotspots']);

        return response()->json([
            'challenge' => $challenge,
        ]);
    }

    public function submitAttempt(Request $request, Challenge $challenge): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'selected_option_id' => ['nullable', 'integer', 'exists:challenge_options,id'],
            'found_hotspot_ids' => ['nullable', 'array'],
            'found_hotspot_ids.*' => ['integer'],
            'hesitation_seconds' => ['nullable', 'integer', 'min:0', 'max:1800'],
            'is_spaced_review' => ['nullable', 'boolean'],
            'review_stage' => ['nullable', 'string', 'in:initial,day_1,day_7,day_30'],
            'client_attempt_uuid' => ['nullable', 'uuid'],
            'synced_from_offline' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['client_attempt_uuid'])) {
            $existingAttempt = ChallengeAttempt::query()
                ->where('client_attempt_uuid', $validated['client_attempt_uuid'])
                ->first();

            if ($existingAttempt !== null) {
                return response()->json([
                    'idempotent' => true,
                    'attempt' => $existingAttempt,
                    'user_xp_total' => $user->xp_total,
                    'level_progress' => $user->levelProgress(),
                ]);
            }
        }

        $challenge->load(['safetyTrack', 'options', 'hotspots']);
        $attemptNumber = ChallengeAttempt::query()
            ->where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->count() + 1;

        $isCorrect = false;
        $accuracyScore = 0.0;
        $selectedOption = null;
        $foundHotspots = [];

        if ($challenge->modality === 'find_the_risk') {
            $validHotspotIds = $challenge->hotspots->pluck('id')->all();
            $submittedIds = array_values(array_unique(array_map('intval', $validated['found_hotspot_ids'] ?? [])));
            $matchedIds = array_values(array_intersect($validHotspotIds, $submittedIds));
            $totalHotspots = max(1, count($validHotspotIds));
            $accuracyScore = round((count($matchedIds) / $totalHotspots) * 100, 2);
            $isCorrect = $accuracyScore >= 80.0;
            $foundHotspots = $matchedIds;
        } else {
            $selectedOption = ChallengeOption::query()
                ->where('challenge_id', $challenge->id)
                ->findOrFail((int) $validated['selected_option_id']);
            $isCorrect = (bool) $selectedOption->is_correct;
            $accuracyScore = $isCorrect ? 100.0 : 0.0;
        }

        $isSpacedReview = (bool) ($validated['is_spaced_review'] ?? false);
        $hesitationSeconds = (int) ($validated['hesitation_seconds'] ?? 20);
        $xpEarned = $this->gamification->calculateXp($challenge, $isCorrect, $accuracyScore, $isSpacedReview);

        $attempt = ChallengeAttempt::query()->create([
            'client_attempt_uuid' => $validated['client_attempt_uuid'] ?? null,
            'user_id' => $user->id,
            'challenge_id' => $challenge->id,
            'selected_option_id' => $selectedOption?->id,
            'found_hotspot_ids' => $challenge->modality === 'find_the_risk' ? $foundHotspots : null,
            'attempt_number' => $attemptNumber,
            'is_correct' => $isCorrect,
            'accuracy_score' => $accuracyScore,
            'hesitation_seconds' => $hesitationSeconds,
            'xp_earned' => $xpEarned,
            'is_spaced_review' => $isSpacedReview,
            'review_stage' => $validated['review_stage'] ?? 'initial',
            'synced_from_offline' => (bool) ($validated['synced_from_offline'] ?? false),
            'completed_at' => now(),
        ]);

        $rewards = $this->gamification->rewardAttempt($user, $challenge, $attempt);
        $spacedUpdate = $this->spacedRepetition->recordOutcome(
            $user,
            $challenge,
            $isCorrect,
            $hesitationSeconds,
            $isSpacedReview,
        );

        $user->refresh();
        $correctOption = $challenge->options->firstWhere('is_correct', true);

        return response()->json([
            'attempt' => $attempt,
            'is_correct' => $isCorrect,
            'accuracy_score' => $accuracyScore,
            'selected_option' => $selectedOption,
            'correct_option' => $correctOption,
            'technical_explanation' => $challenge->technical_explanation,
            'rtm_hop_reference' => $challenge->rtm_hop_reference,
            'hop_learning_note' => $challenge->hop_learning_note,
            'rewards' => $rewards,
            'spaced_repetition' => $spacedUpdate,
            'user_hud' => [
                'xp_total' => (int) $user->xp_total,
                'level' => (int) $user->level,
                'rank_title' => $user->rank_title,
                'streak_days' => (int) $user->streak_days,
                'level_progress' => $user->levelProgress(),
            ],
        ]);
    }

    public function syncOfflineBatch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'max:50'],
            'items.*.challenge_id' => ['required', 'integer', 'exists:challenges,id'],
            'items.*.client_attempt_uuid' => ['required', 'uuid'],
            'items.*.selected_option_id' => ['nullable', 'integer'],
            'items.*.found_hotspot_ids' => ['nullable', 'array'],
            'items.*.hesitation_seconds' => ['nullable', 'integer'],
            'items.*.is_spaced_review' => ['nullable', 'boolean'],
            'items.*.review_stage' => ['nullable', 'string'],
        ]);

        $syncedCount = 0;

        foreach ($validated['items'] as $item) {
            $challenge = Challenge::query()->find($item['challenge_id']);
            if ($challenge === null) {
                continue;
            }

            $subRequest = Request::create(
                "/api/v1/game/challenges/{$challenge->id}/attempt",
                'POST',
                array_merge($item, ['synced_from_offline' => true]),
            );
            $subRequest->setUserResolver(fn () => $request->user());
            $this->submitAttempt($subRequest, $challenge);
            $syncedCount++;
        }

        return response()->json([
            'synced_count' => $syncedCount,
            'message' => "{$syncedCount} tentativa(s) sincronizada(s) com sucesso.",
        ]);
    }

    public function memoryQueue(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->spacedRepetition->getQueueForUser($user));
    }

    public function missionsAndRanking(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->load(['unit', 'jobRole', 'badges']);

        $scope = in_array($request->query('scope'), ['unit', 'role', 'general'], true)
            ? (string) $request->query('scope')
            : 'unit';

        $campaigns = Campaign::query()
            ->with('unit:id,code,name')
            ->where('is_active', true)
            ->orderByDesc('starts_at')
            ->get();

        $missions = Mission::query()
            ->with('campaign:id,name,theme')
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function (Mission $mission) use ($user): array {
                $um = UserMission::query()
                    ->where('user_id', $user->id)
                    ->where('mission_id', $mission->id)
                    ->first();

                $progress = $um?->progress_count ?? 0;

                return [
                    'id' => $mission->id,
                    'code' => $mission->code,
                    'title' => $mission->title,
                    'description' => $mission->description,
                    'mission_type' => $mission->mission_type,
                    'target_count' => $mission->target_count,
                    'progress_count' => $progress,
                    'progress_percent' => (int) min(100, round(($progress / max(1, $mission->target_count)) * 100)),
                    'xp_reward' => $mission->xp_reward,
                    'badge_code' => $mission->badge_code,
                    'is_completed' => (bool) ($um?->is_completed ?? false),
                    'campaign_name' => $mission->campaign?->name,
                    'ends_at' => $mission->ends_at->toDateString(),
                ];
            })->values()->all();

        $earnedIds = $user->badges->pluck('id')->all();
        $allBadges = Badge::query()->orderBy('id')->get()->map(fn (Badge $badge): array => [
            'id' => $badge->id,
            'code' => $badge->code,
            'name' => $badge->name,
            'description' => $badge->description,
            'icon' => $badge->icon,
            'color_hex' => $badge->color_hex,
            'tier' => $badge->tier,
            'xp_bonus' => $badge->xp_bonus,
            'earned' => in_array($badge->id, $earnedIds, true),
        ])->values()->all();

        return response()->json([
            'campaigns' => $campaigns,
            'missions' => $missions,
            'badges' => $allBadges,
            'ranking' => $this->gamification->getRanking($user, $scope),
            'hop_fair_play_rule' => 'Regra HOP: A pontuação valoriza precisão, análise de risco e constância diária — nunca pressa ou atalhos inseguros.',
        ]);
    }
}

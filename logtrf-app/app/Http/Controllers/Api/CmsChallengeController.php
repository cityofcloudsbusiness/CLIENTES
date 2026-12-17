<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Challenge;
use App\Models\ChallengeOption;
use App\Models\GameModule;
use App\Models\Mission;
use App\Models\RiskHotspot;
use App\Models\SafetyTrack;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsChallengeController extends Controller
{
    private function guardManager(Request $request): ?JsonResponse
    {
        if (! $request->user()?->isManager()) {
            return response()->json(['message' => 'Acesso restrito a Gestores aprovados.'], 403);
        }

        return null;
    }

    public function index(Request $request): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        $modules = GameModule::query()
            ->withCount('challenges')
            ->orderBy('order_index')
            ->get()
            ->map(function (GameModule $m): array {
                $maxStage = (int) Challenge::query()
                    ->where('game_module_id', $m->id)
                    ->max('stage_number');

                return array_merge($m->toArray(), [
                    'levels_count' => $maxStage,
                ]);
            });

        $challenges = Challenge::query()
            ->with(['safetyTrack', 'gameModule:id,code,order_index,name,short_name,emoji', 'options', 'hotspots', 'validator:id,ctr_code,name'])
            ->orderBy('game_module_id')
            ->orderBy('stage_number')
            ->orderBy('stage_order')
            ->orderByDesc('updated_at')
            ->get();

        $tracks = SafetyTrack::query()->orderBy('sort_order')->get();
        $campaigns = Campaign::query()->with(['unit:id,code,name', 'missions'])->orderByDesc('created_at')->get();

        return response()->json([
            'modules' => $modules,
            'challenges' => $challenges,
            'tracks' => $tracks,
            'campaigns' => $campaigns,
        ]);
    }

    public function storeModule(Request $request): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:4', 'max:120'],
            'short_name' => ['required', 'string', 'min:2', 'max:40'],
            'discipline_focus' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string'],
            'emoji' => ['nullable', 'string', 'max:12'],
            'scenery_type' => ['required', 'string', 'in:rain_highway,urban_avenue,mountain_serra,logistics_yard,dock_warehouse,night_stars,metro_city,commercial_plaza,coke_base,eco_park'],
            'bg_top_hex' => ['required', 'string', 'max:9'],
            'bg_bottom_hex' => ['required', 'string', 'max:9'],
            'road_hex' => ['required', 'string', 'max:9'],
            'accent_hex' => ['required', 'string', 'max:9'],
        ]);

        $nextOrder = ((int) GameModule::query()->max('order_index')) + 1;
        $code = sprintf('MOD-%02d', $nextOrder);

        $module = GameModule::query()->create([
            'code' => $code,
            'order_index' => $nextOrder,
            'name' => $validated['name'],
            'short_name' => $validated['short_name'],
            'discipline_focus' => $validated['discipline_focus'],
            'description' => $validated['description'] ?? '',
            'emoji' => $validated['emoji'] ?: '🚚',
            'scenery_type' => $validated['scenery_type'],
            'bg_top_hex' => $validated['bg_top_hex'],
            'bg_bottom_hex' => $validated['bg_bottom_hex'],
            'road_hex' => $validated['road_hex'],
            'accent_hex' => $validated['accent_hex'],
            'is_active' => true,
        ]);

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'cms_module_created',
            'auditable_type' => GameModule::class,
            'auditable_id' => $module->id,
            'metadata' => ['code' => $module->code, 'name' => $module->name],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json(['module' => $module], 201);
    }

    public function store(Request $request): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'safety_track_id' => ['required', 'integer', 'exists:safety_tracks,id'],
            'game_module_id' => ['nullable', 'integer', 'exists:game_modules,id'],
            'stage_number' => ['nullable', 'integer', 'min:1', 'max:30'],
            'discipline_label' => ['nullable', 'string', 'max:60'],
            'modality' => ['required', 'string', 'in:daily_scenario,find_the_risk'],
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'scenario_context' => ['required', 'string', 'min:10'],
            'question_prompt' => ['required', 'string', 'min:10'],
            'media_url' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['required', 'string', 'in:basico,intermediario,avancado'],
            'xp_reward' => ['required', 'integer', 'min:20', 'max:250'],
            'rtm_hop_reference' => ['required', 'string', 'max:180'],
            'technical_explanation' => ['required', 'string', 'min:10'],
            'hop_learning_note' => ['nullable', 'string'],
            'is_daily_featured' => ['nullable', 'boolean'],
            'target_role_ids' => ['nullable', 'array'],
            'options' => ['nullable', 'array'],
            'options.*.option_key' => ['required_with:options', 'string', 'max:4'],
            'options.*.label' => ['required_with:options', 'string'],
            'options.*.is_correct' => ['required_with:options', 'boolean'],
            'options.*.risk_level' => ['required_with:options', 'string', 'in:safe,caution,critical'],
            'options.*.consequence_title' => ['required_with:options', 'string', 'max:160'],
            'options.*.consequence_narrative' => ['required_with:options', 'string'],
            'hotspots' => ['nullable', 'array'],
            'hotspots.*.label' => ['required_with:hotspots', 'string', 'max:120'],
            'hotspots.*.risk_category' => ['required_with:hotspots', 'string', 'max:40'],
            'hotspots.*.severity' => ['required_with:hotspots', 'string', 'in:media,alta,critica'],
            'hotspots.*.x_percent' => ['required_with:hotspots', 'numeric', 'min:0', 'max:100'],
            'hotspots.*.y_percent' => ['required_with:hotspots', 'numeric', 'min:0', 'max:100'],
            'hotspots.*.feedback_message' => ['required_with:hotspots', 'string'],
            'hotspots.*.rtm_hop_rule' => ['required_with:hotspots', 'string', 'max:160'],
        ]);

        $track = SafetyTrack::query()->findOrFail($validated['safety_track_id']);
        $code = strtoupper($track->code).'-'.strtoupper(Str::random(4));

        if (! empty($validated['is_daily_featured'])) {
            Challenge::query()->where('is_daily_featured', true)->update(['is_daily_featured' => false]);
        }

        $moduleId = $validated['game_module_id'] ?? null;
        $stageNumber = $validated['stage_number'] ?? null;
        if ($moduleId !== null && $stageNumber === null) {
            $stageNumber = ((int) Challenge::query()->where('game_module_id', $moduleId)->max('stage_number')) + 1;
        }

        $stageOrder = ($moduleId !== null && $stageNumber !== null)
            ? ((int) Challenge::query()->where('game_module_id', $moduleId)->where('stage_number', $stageNumber)->max('stage_order')) + 1
            : 1;

        $challenge = Challenge::query()->create([
            'safety_track_id' => $validated['safety_track_id'],
            'game_module_id' => $moduleId,
            'code' => $code,
            'version' => 1,
            'modality' => $validated['modality'],
            'stage_number' => $stageNumber,
            'stage_order' => $stageOrder,
            'discipline_label' => $validated['discipline_label'] ?? null,
            'title' => $validated['title'],
            'scenario_context' => $validated['scenario_context'],
            'question_prompt' => $validated['question_prompt'],
            'media_type' => 'svg_scene',
            'media_url' => ! empty($validated['media_url']) ? $validated['media_url'] : ($validated['modality'] === 'find_the_risk' ? 'dock_risk_inspection' : 'bitrem_rain'),
            'difficulty' => $validated['difficulty'],
            'xp_reward' => $validated['xp_reward'],
            'estimated_seconds' => 60,
            'rtm_hop_reference' => $validated['rtm_hop_reference'],
            'technical_explanation' => $validated['technical_explanation'],
            'hop_learning_note' => $validated['hop_learning_note'] ?? null,
            'target_role_ids' => $validated['target_role_ids'] ?? null,
            'is_daily_featured' => (bool) ($validated['is_daily_featured'] ?? false),
            'featured_date' => ! empty($validated['is_daily_featured']) ? now()->toDateString() : null,
            'status' => 'validated',
            'validated_by' => $user->id,
            'validated_at' => now(),
            'created_by' => $user->id,
        ]);

        foreach (($validated['options'] ?? []) as $index => $opt) {
            ChallengeOption::query()->create([
                'challenge_id' => $challenge->id,
                'option_key' => strtoupper($opt['option_key']),
                'label' => $opt['label'],
                'is_correct' => (bool) $opt['is_correct'],
                'risk_level' => $opt['risk_level'],
                'consequence_title' => $opt['consequence_title'],
                'consequence_narrative' => $opt['consequence_narrative'],
                'consequence_animation' => $opt['is_correct'] ? 'safe_rain_braking' : 'aquaplaning_skid',
                'sort_order' => $index + 1,
            ]);
        }

        foreach (($validated['hotspots'] ?? []) as $spot) {
            RiskHotspot::query()->create([
                'challenge_id' => $challenge->id,
                'label' => $spot['label'],
                'risk_category' => $spot['risk_category'],
                'severity' => $spot['severity'],
                'x_percent' => $spot['x_percent'],
                'y_percent' => $spot['y_percent'],
                'radius_percent' => 8.5,
                'feedback_message' => $spot['feedback_message'],
                'rtm_hop_rule' => $spot['rtm_hop_rule'],
                'xp_bonus' => 20,
            ]);
        }

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'cms_challenge_created',
            'auditable_type' => Challenge::class,
            'auditable_id' => $challenge->id,
            'metadata' => ['code' => $challenge->code, 'title' => $challenge->title, 'module_id' => $moduleId, 'stage_number' => $stageNumber],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        $challenge->load(['safetyTrack', 'gameModule', 'options', 'hotspots']);

        return response()->json(['challenge' => $challenge], 201);
    }

    public function update(Request $request, Challenge $challenge): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'discipline_label' => ['nullable', 'string', 'max:60'],
            'scenario_context' => ['required', 'string', 'min:5'],
            'question_prompt' => ['required', 'string', 'min:5'],
            'rtm_hop_reference' => ['required', 'string', 'max:180'],
            'technical_explanation' => ['required', 'string', 'min:5'],
            'xp_reward' => ['required', 'integer', 'min:20', 'max:250'],
            'options' => ['nullable', 'array'],
            'options.*.id' => ['nullable', 'integer'],
            'options.*.option_key' => ['required_with:options', 'string', 'max:4'],
            'options.*.label' => ['required_with:options', 'string'],
            'options.*.is_correct' => ['required_with:options', 'boolean'],
        ]);

        $challenge->update([
            'title' => $validated['title'],
            'discipline_label' => $validated['discipline_label'] ?? $challenge->discipline_label,
            'scenario_context' => $validated['scenario_context'],
            'question_prompt' => $validated['question_prompt'],
            'rtm_hop_reference' => $validated['rtm_hop_reference'],
            'technical_explanation' => $validated['technical_explanation'],
            'xp_reward' => $validated['xp_reward'],
            'version' => $challenge->version + 1,
        ]);

        foreach (($validated['options'] ?? []) as $idx => $opt) {
            ChallengeOption::query()->updateOrCreate(
                ['challenge_id' => $challenge->id, 'option_key' => strtoupper($opt['option_key'])],
                [
                    'label' => $opt['label'],
                    'is_correct' => (bool) $opt['is_correct'],
                    'risk_level' => $opt['is_correct'] ? 'safe' : 'critical',
                    'consequence_title' => $opt['is_correct'] ? 'Decisão Segura RTM' : 'Atenção ao Risco',
                    'consequence_narrative' => $challenge->technical_explanation,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'cms_challenge_updated',
            'auditable_type' => Challenge::class,
            'auditable_id' => $challenge->id,
            'metadata' => ['code' => $challenge->code, 'version' => $challenge->version],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'challenge' => $challenge->fresh(['safetyTrack', 'gameModule', 'options', 'hotspots']),
        ]);
    }

    public function toggleFeatured(Request $request, Challenge $challenge): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        /** @var User $user */
        $user = $request->user();

        Challenge::query()->where('is_daily_featured', true)->update(['is_daily_featured' => false]);

        $challenge->is_daily_featured = true;
        $challenge->featured_date = now()->toDateString();
        $challenge->version = $challenge->version + 1;
        $challenge->save();

        return response()->json(['challenge' => $challenge->fresh(['safetyTrack', 'options', 'hotspots'])]);
    }

    public function storeCampaign(Request $request): JsonResponse
    {
        if (($denied = $this->guardManager($request)) !== null) {
            return $denied;
        }

        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:4', 'max:120'],
            'theme' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'mission_title' => ['nullable', 'string', 'max:140'],
            'mission_target_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'mission_xp_reward' => ['nullable', 'integer', 'min:50', 'max:500'],
        ]);

        $campaign = Campaign::query()->create([
            'slug' => Str::slug($validated['name']).'-'.strtolower(Str::random(4)),
            'name' => $validated['name'],
            'theme' => $validated['theme'],
            'description' => $validated['description'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => true,
        ]);

        if (! empty($validated['mission_title'])) {
            Mission::query()->create([
                'campaign_id' => $campaign->id,
                'code' => 'MIS-'.strtoupper(Str::random(5)),
                'title' => $validated['mission_title'],
                'description' => $validated['description'] ?: 'Missão oficial da campanha '.$validated['name'],
                'mission_type' => 'daily_challenges',
                'target_count' => $validated['mission_target_count'] ?? 3,
                'xp_reward' => $validated['mission_xp_reward'] ?? 150,
                'starts_at' => $validated['starts_at'],
                'ends_at' => $validated['ends_at'],
                'is_active' => true,
            ]);
        }

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'cms_campaign_created',
            'auditable_type' => Campaign::class,
            'auditable_id' => $campaign->id,
            'metadata' => ['name' => $campaign->name],
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json(['campaign' => $campaign->load(['unit', 'missions'])], 201);
    }
}

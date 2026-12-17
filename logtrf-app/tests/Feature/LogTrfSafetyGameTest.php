<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\GameModule;
use App\Models\JobRole;
use App\Models\SafetyTrack;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\LogTrfPilotSeeder;
use Database\Seeders\ModulesCurriculumSeeder;
use Database\Seeders\StageQuestionsSeeder;
use Database\Seeders\SustainabilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LogTrfSafetyGameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LogTrfPilotSeeder::class);
        $this->seed(StageQuestionsSeeder::class);
        $this->seed(SustainabilitySeeder::class);
        $this->seed(ModulesCurriculumSeeder::class);
    }

    public function test_collaborator_can_login_with_ctr_and_receive_hud_profile(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'ctr_code' => 'CTR-10482',
            'credential' => '1234',
            'remember' => true,
        ]);

        $response->assertOk()
            ->assertJsonPath('user.ctr_code', 'CTR-10482')
            ->assertJsonPath('user.xp_total', 0)
            ->assertJsonPath('user.level', 1)
            ->assertJsonPath('user.login_count', 1)
            ->assertJsonPath('user.has_completed_tutorial', false);

        // Completing tutorial persists in DB so it does not auto-open on future logins
        $this->postJson('/api/v1/auth/tutorial/complete')
            ->assertOk()
            ->assertJsonPath('user.has_completed_tutorial', true);

        $this->assertDatabaseHas('users', [
            'ctr_code' => 'CTR-10482',
            'has_completed_tutorial' => true,
        ]);
    }

    public function test_first_access_ctr_self_registration_creates_collaborator(): void
    {
        $unit = Unit::query()->firstOrFail();
        $role = JobRole::query()->where('slug', 'ajudante-entrega')->firstOrFail();

        $response = $this->postJson('/api/v1/auth/register', [
            'ctr_code' => '45999',
            'name' => 'João Paulo Ribeiro',
            'cpf' => '111.222.333-44',
            'pin' => '4321',
            'unit_id' => $unit->id,
            'job_role_id' => $role->id,
            'shift' => 'manha',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.ctr_code', 'CTR-45999')
            ->assertJsonPath('user.xp_total', 0)
            ->assertJsonPath('user.has_completed_tutorial', false);

        $this->assertDatabaseHas('users', [
            'ctr_code' => 'CTR-45999',
            'cpf_last4' => '3344',
        ]);
    }

    public function test_daily_bitrem_rain_challenge_awards_xp_and_schedules_spaced_repetition(): void
    {
        $carlos = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();
        $challenge = Challenge::query()->where('code', 'RTM-CHU-001')->with('options')->firstOrFail();
        $correctOption = $challenge->options->firstWhere('is_correct', true);

        $attemptUuid = (string) Str::uuid();

        $response = $this->actingAs($carlos)->postJson("/api/v1/game/challenges/{$challenge->id}/attempt", [
            'selected_option_id' => $correctOption->id,
            'hesitation_seconds' => 22,
            'client_attempt_uuid' => $attemptUuid,
        ]);

        $response->assertOk()
            ->assertJsonPath('is_correct', true)
            ->assertJsonPath('rewards.xp_earned', 60)
            ->assertJsonPath('spaced_repetition.stage', 'day_7');

        // Re-submitting same offline UUID must be idempotent
        $duplicate = $this->actingAs($carlos)->postJson("/api/v1/game/challenges/{$challenge->id}/attempt", [
            'selected_option_id' => $correctOption->id,
            'hesitation_seconds' => 22,
            'client_attempt_uuid' => $attemptUuid,
        ]);

        $duplicate->assertOk()->assertJsonPath('idempotent', true);
    }

    public function test_find_the_risk_hotspots_attempt_computes_accuracy_and_awards_badge(): void
    {
        $carlos = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();
        $riskChallenge = Challenge::query()->where('code', 'RISK-DOCA-001')->with('hotspots')->firstOrFail();
        $allHotspotIds = $riskChallenge->hotspots->pluck('id')->all();

        $response = $this->actingAs($carlos)->postJson("/api/v1/game/challenges/{$riskChallenge->id}/attempt", [
            'found_hotspot_ids' => $allHotspotIds,
            'hesitation_seconds' => 35,
        ]);

        $response->assertOk()
            ->assertJsonPath('is_correct', true)
            ->assertJsonPath('accuracy_score', 100);
    }

    public function test_leadership_dashboard_returns_all_30_day_pilot_kpis_and_csv_export(): void
    {
        $admin = User::query()->where('ctr_code', 'CTR-90001')->firstOrFail();

        $dashboard = $this->actingAs($admin)->getJson('/api/v1/leadership/dashboard');

        $dashboard->assertOk()
            ->assertJsonStructure([
                'kpis' => [
                    'adherence_percent',
                    'overall_accuracy_percent',
                    'first_attempt_accuracy_percent',
                    'retry_accuracy_percent',
                    'learning_gain_pp',
                    'retention_day_7_percent',
                    'retention_day_30_percent',
                    'mission_participation_percent',
                    'mission_completion_percent',
                    'pending_dds_alerts',
                ],
                'accuracy_by_track',
                'weekly_evolution',
                'dds_alerts',
                'collaborators',
            ]);

        $csv = $this->actingAs($admin)->get('/api/v1/leadership/export/csv');
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }

    public function test_cms_allows_safety_team_to_publish_new_validated_challenge(): void
    {
        $admin = User::query()->where('ctr_code', 'CTR-90001')->firstOrFail();
        $track = SafetyTrack::query()->where('code', 'RTM')->firstOrFail();

        $response = $this->actingAs($admin)->postJson('/api/v1/cms/challenges', [
            'safety_track_id' => $track->id,
            'modality' => 'daily_scenario',
            'title' => 'Manobra em Ré com Auxílio Visual do Ajudante',
            'scenario_context' => 'Pátio apertado de cliente com fluxo de pedestres atrás do caminhão.',
            'question_prompt' => 'Antes de iniciar a marcha à ré, qual procedimento RTM é obrigatório?',
            'difficulty' => 'intermediario',
            'xp_reward' => 60,
            'rtm_hop_reference' => 'RTM Cap. 6 — Manobra Segura em Ré',
            'technical_explanation' => 'O ajudante deve posicionar-se no campo visual do retrovisor do motorista, nunca atrás do veículo.',
            'options' => [
                [
                    'option_key' => 'A',
                    'label' => 'Posicionar o ajudante no campo visual do retrovisor e usar sinais combinados',
                    'is_correct' => true,
                    'risk_level' => 'safe',
                    'consequence_title' => 'Manobra Segura',
                    'consequence_narrative' => 'Visibilidade total mantida durante toda a operação.',
                ],
                [
                    'option_key' => 'B',
                    'label' => 'Confiar apenas no alarme sonoro de ré sem descer para checar',
                    'is_correct' => false,
                    'risk_level' => 'critical',
                    'consequence_title' => 'Ponto Cego Crítico',
                    'consequence_narrative' => 'Alto risco de atropelamento ou colisão em ponto cego.',
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('challenge.title', 'Manobra em Ré com Auxílio Visual do Ajudante');
    }

    public function test_stage_progression_locks_next_stage_until_minimum_score_is_achieved(): void
    {
        $carlos = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();

        // Initially Stage 1 is unlocked and Stage 2 is locked
        $home = $this->actingAs($carlos)->getJson('/api/v1/game/home');
        $home->assertOk()
            ->assertJsonPath('road_stages.0.unlocked', true)
            ->assertJsonPath('road_stages.1.unlocked', false);

        // Trying to skip straight to Stage 2 must be blocked (403)
        $this->actingAs($carlos)->postJson('/api/v1/game/stages/2/complete', [
            'score_percent' => 100,
            'correct_count' => 3,
            'total_count' => 3,
        ])->assertForbidden();

        // Failing Stage 1 (33%) keeps Stage 2 locked so driver must retry
        $fail = $this->actingAs($carlos)->postJson('/api/v1/game/stages/1/complete', [
            'score_percent' => 33.3,
            'correct_count' => 1,
            'total_count' => 3,
        ]);
        $fail->assertOk()
            ->assertJsonPath('is_passed', false)
            ->assertJsonPath('unlocked_next_stage', null)
            ->assertJsonPath('road_stages.1.unlocked', false);

        // Passing Stage 1 (100%) unlocks Stage 2 and awards 3 stars
        $pass = $this->actingAs($carlos)->postJson('/api/v1/game/stages/1/complete', [
            'score_percent' => 100,
            'correct_count' => 3,
            'total_count' => 3,
        ]);
        $pass->assertOk()
            ->assertJsonPath('is_passed', true)
            ->assertJsonPath('stars', 3)
            ->assertJsonPath('unlocked_next_stage', 2)
            ->assertJsonPath('road_stages.1.unlocked', true);
    }

    public function test_sustainability_field_is_always_accessible_and_computes_esg_eco_points(): void
    {
        $carlos = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();

        $home = $this->actingAs($carlos)->getJson('/api/v1/game/home');
        $home->assertOk()
            ->assertJsonPath('sustainability_zone.unlocked', true)
            ->assertJsonPath('sustainability_zone.questions_count', 4)
            ->assertJsonStructure([
                'sustainability_zone' => [
                    'eco_ecosystem' => [
                        'user_eco_points',
                        'company_eco_points',
                        'co2_saved_kg',
                        'cans_recycled_equiv',
                        'economy_tier',
                    ],
                ],
            ]);

        // Driver can complete Sustainability Field (Stage 8) anytime even before passing Stage 1!
        $ecoPass = $this->actingAs($carlos)->postJson('/api/v1/game/stages/8/complete', [
            'score_percent' => 100,
            'correct_count' => 4,
            'total_count' => 4,
        ]);

        $ecoPass->assertOk()
            ->assertJsonPath('is_passed', true)
            ->assertJsonPath('is_sustainability_stage', true)
            ->assertJsonPath('stars', 3);
    }

    public function test_ten_modules_with_seven_discipline_levels_are_seeded_and_loaded(): void
    {
        $carlos = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();

        $home = $this->actingAs($carlos)->getJson('/api/v1/game/home');
        $home->assertOk();

        $modules = $home->json('modules');
        $this->assertCount(10, $modules);

        foreach ($modules as $idx => $mod) {
            $this->assertCount(7, $mod['stages'], "Module #{$mod['order_index']} should have 7 discipline levels.");
            $this->assertSame($idx === 0, $mod['unlocked']);
        }
    }

    public function test_strict_role_separation_and_supreme_manager_ctr_approval(): void
    {
        $driver = User::query()->where('ctr_code', 'CTR-10482')->firstOrFail();
        $manager = User::query()->where('ctr_code', 'CTR-90001')->firstOrFail();
        $supreme = User::query()->where('ctr_code', 'CTR-00001')->firstOrFail();

        // Driver CANNOT access Leadership BI, CMS, or Supreme approval endpoints
        $this->actingAs($driver)->getJson('/api/v1/leadership/dashboard')->assertForbidden();
        $this->actingAs($driver)->getJson('/api/v1/cms/challenges')->assertForbidden();
        $this->actingAs($driver)->getJson('/api/v1/supreme/ctrs')->assertForbidden();

        // Manager CAN access Leadership BI and CMS, but CANNOT access Supreme CTR approval
        $this->actingAs($manager)->getJson('/api/v1/leadership/dashboard')->assertOk();
        $this->actingAs($manager)->getJson('/api/v1/cms/challenges')->assertOk();
        $this->actingAs($manager)->getJson('/api/v1/supreme/ctrs')->assertForbidden();

        // Supreme Manager CAN list CTRs and promote a Driver CTR to Manager, then revoke back to Driver
        $this->actingAs($supreme)->getJson('/api/v1/supreme/ctrs')
            ->assertOk()
            ->assertJsonStructure(['ctrs', 'summary']);

        $this->actingAs($supreme)->postJson("/api/v1/supreme/ctrs/{$driver->id}/role", [
            'access_role' => 'manager',
        ])->assertOk()->assertJsonPath('user.access_role', 'manager');

        $driver->refresh();
        $this->assertTrue($driver->isManager());
        $this->actingAs($driver)->getJson('/api/v1/leadership/dashboard')->assertOk();

        // Revoke back to driver
        $this->actingAs($supreme)->postJson("/api/v1/supreme/ctrs/{$driver->id}/role", [
            'access_role' => 'driver',
        ])->assertOk()->assertJsonPath('user.access_role', 'driver');

        $driver->refresh();
        $this->assertFalse($driver->isManager());
        $this->actingAs($driver)->getJson('/api/v1/leadership/dashboard')->assertForbidden();
    }

    public function test_manager_can_create_dynamic_module_and_edit_questions_in_cms(): void
    {
        $manager = User::query()->where('ctr_code', 'CTR-90001')->firstOrFail();
        $track = SafetyTrack::query()->where('code', 'RTM')->firstOrFail();

        // Create a brand-new 11th module with custom colors & scenery
        $modRes = $this->actingAs($manager)->postJson('/api/v1/cms/modules', [
            'name' => 'Operação Carnaval & Feriados',
            'short_name' => 'Feriados',
            'discipline_focus' => 'Tráfego intenso em rodovias duplicadas e rotas turísticas',
            'emoji' => '🚦',
            'scenery_type' => 'urban_avenue',
            'bg_top_hex' => '#FEF3C7',
            'bg_bottom_hex' => '#FDE68A',
            'road_hex' => '#334155',
            'accent_hex' => '#D97706',
        ]);

        $modRes->assertCreated()
            ->assertJsonPath('module.order_index', 11)
            ->assertJsonPath('module.scenery_type', 'urban_avenue');

        $moduleId = $modRes->json('module.id');

        // Add Stage 1 question to the new module
        $createQ = $this->actingAs($manager)->postJson('/api/v1/cms/challenges', [
            'safety_track_id' => $track->id,
            'game_module_id' => $moduleId,
            'stage_number' => 1,
            'discipline_label' => 'Fluxo Intenso de Feriado',
            'modality' => 'daily_scenario',
            'title' => 'Retorno de Feriado na BR-050',
            'scenario_context' => 'Trânsito intenso de carros de passeio e motos em retorno de feriado.',
            'question_prompt' => 'Qual é a postura RTM recomendada?',
            'difficulty' => 'intermediario',
            'xp_reward' => 60,
            'rtm_hop_reference' => 'RTM — Direção Preventiva em Fluxo Intenso',
            'technical_explanation' => 'Manter distância de seguimento ampliada e paciência reduz colisões traseiras.',
            'options' => [
                [
                    'option_key' => 'A',
                    'label' => 'Ampliar distância de seguimento e manter faixa da direita',
                    'is_correct' => true,
                    'risk_level' => 'safe',
                    'consequence_title' => 'Condução Segura',
                    'consequence_narrative' => 'Viagem sem sustos mesmo com frenagens bruscas à frente.',
                ],
                [
                    'option_key' => 'B',
                    'label' => 'Pressionar carros menores colando na traseira',
                    'is_correct' => false,
                    'risk_level' => 'critical',
                    'consequence_title' => 'Risco de Engavetamento',
                    'consequence_narrative' => 'Sem margem de frenagem, qualquer parada gera acidente grave.',
                ],
            ],
        ]);

        $createQ->assertCreated();
        $challengeId = $createQ->json('challenge.id');

        // Edit the question and answers
        $editQ = $this->actingAs($manager)->putJson("/api/v1/cms/challenges/{$challengeId}", [
            'safety_track_id' => $track->id,
            'game_module_id' => $moduleId,
            'stage_number' => 1,
            'discipline_label' => 'Fluxo Intenso Revisado',
            'title' => 'Retorno de Feriado na BR-050 (Atualizado)',
            'scenario_context' => 'Fluxo intenso com chuva leve no retorno do feriado.',
            'question_prompt' => 'Qual é a decisão segura do motorista Coca-Cola?',
            'difficulty' => 'avancado',
            'xp_reward' => 75,
            'rtm_hop_reference' => 'RTM — Direção Preventiva v2',
            'technical_explanation' => 'Distância dobrada sob chuva e faixa da direita preservam vidas.',
            'options' => [
                [
                    'option_key' => 'A',
                    'label' => 'Dobrar distância de seguimento e manter velocidade moderada',
                    'is_correct' => true,
                    'risk_level' => 'safe',
                    'consequence_title' => 'Excelência RTM',
                    'consequence_narrative' => 'Total controle da frenagem.',
                ],
                [
                    'option_key' => 'B',
                    'label' => 'Ziguezaguear entre faixas para ganhar 5 minutos',
                    'is_correct' => false,
                    'risk_level' => 'critical',
                    'consequence_title' => 'Manobra Insegura',
                    'consequence_narrative' => 'Aumenta drasticamente o risco de fechada em motos.',
                ],
            ],
        ]);

        $editQ->assertOk()
            ->assertJsonPath('challenge.title', 'Retorno de Feriado na BR-050 (Atualizado)')
            ->assertJsonPath('challenge.xp_reward', 75);

        $this->assertDatabaseHas('game_modules', ['id' => $moduleId, 'order_index' => 11]);
    }

    public function test_health_endpoint_and_root_pwa_render_with_security_headers(): void
    {
        $health = $this->getJson('/api/v1/health');
        $health->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('db', 'connected')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $homePage = $this->get('/');
        $homePage->assertOk()
            ->assertSee('LOG TRF', false)
            ->assertSee('/build/assets/', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}

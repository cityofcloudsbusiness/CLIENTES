<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Campaign;
use App\Models\Challenge;
use App\Models\ChallengeAttempt;
use App\Models\ChallengeOption;
use App\Models\DdsAlert;
use App\Models\JobRole;
use App\Models\Mission;
use App\Models\RiskHotspot;
use App\Models\SafetyTrack;
use App\Models\SpacedRepetitionItem;
use App\Models\Unit;
use App\Models\User;
use App\Models\UserMission;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LogTrfPilotSeeder extends Seeder
{
    public function run(): void
    {
        $units = $this->seedUnits();
        $roles = $this->seedJobRoles();
        $tracks = $this->seedSafetyTracks();
        $badges = $this->seedBadges();
        $users = $this->seedCollaborators($units, $roles, $badges);
        $challenges = $this->seedChallenges($tracks, $roles, $users['admin']);
        $missions = $this->seedCampaignsAndMissions($units['log_trf'], $roles);

        $this->seedPilotHistoryAndSpacedRepetition($users, $challenges, $missions, $tracks, $units, $roles);
    }

    /**
     * @return array<string, Unit>
     */
    private function seedUnits(): array
    {
        $definitions = [
            'log_trf' => ['code' => 'LOG-TRF', 'name' => 'LOG TRF – Uberlândia Refrescos', 'city' => 'Uberlândia', 'state' => 'MG', 'area_type' => 'hub_logistico', 'is_pilot_unit' => true],
            'cdd_udi' => ['code' => 'CDD-UDI', 'name' => 'CDD Uberlândia – Distribuição', 'city' => 'Uberlândia', 'state' => 'MG', 'area_type' => 'cdd', 'is_pilot_unit' => true],
            'cdd_ara' => ['code' => 'CDD-ARA', 'name' => 'CDD Araguari', 'city' => 'Araguari', 'state' => 'MG', 'area_type' => 'cdd', 'is_pilot_unit' => false],
            'cdd_pat' => ['code' => 'CDD-PAT', 'name' => 'CDD Patos de Minas', 'city' => 'Patos de Minas', 'state' => 'MG', 'area_type' => 'cdd', 'is_pilot_unit' => false],
            'cdd_itu' => ['code' => 'CDD-ITU', 'name' => 'CDD Ituiutaba', 'city' => 'Ituiutaba', 'state' => 'MG', 'area_type' => 'cdd', 'is_pilot_unit' => false],
        ];

        $result = [];
        foreach ($definitions as $key => $data) {
            $result[$key] = Unit::query()->updateOrCreate(['code' => $data['code']], $data);
        }

        return $result;
    }

    /**
     * @return array<string, JobRole>
     */
    private function seedJobRoles(): array
    {
        $definitions = [
            'motorista_bitrem' => ['slug' => 'motorista-bitrem', 'name' => 'Motorista (Bitrem / Rodoviário)', 'category' => 'transporte', 'icon' => 'truck', 'description' => 'Transferência rodoviária de alta capacidade (Bitrem/Carreta).', 'is_leadership' => false],
            'motorista_urbano' => ['slug' => 'motorista-urbano', 'name' => 'Motorista (Caminhão Urbano / Entrega)', 'category' => 'entrega', 'icon' => 'navigation', 'description' => 'Distribuição urbana e atendimento aos pontos de venda.', 'is_leadership' => false],
            'ajudante_entrega' => ['slug' => 'ajudante-entrega', 'name' => 'Ajudante de Entrega', 'category' => 'entrega', 'icon' => 'package', 'description' => 'Movimentação segura de carga, manobras auxiliadas e descarga.', 'is_leadership' => false],
            'operador_estoque' => ['slug' => 'operador-estoque', 'name' => 'Operador de Estoque / Empilhadeira', 'category' => 'armazem', 'icon' => 'boxes', 'description' => 'Armazenagem, conferência, paletização e operação de empilhadeira.', 'is_leadership' => false],
            'lideranca' => ['slug' => 'lideranca', 'name' => 'Liderança / Segurança & RH', 'category' => 'gestao', 'icon' => 'shield-check', 'description' => 'Gestores de Logística, SESMT, Segurança do Trabalho e RH.', 'is_leadership' => true],
        ];

        $result = [];
        foreach ($definitions as $key => $data) {
            $result[$key] = JobRole::query()->updateOrCreate(['slug' => $data['slug']], $data);
        }

        return $result;
    }

    /**
     * @return array<string, SafetyTrack>
     */
    private function seedSafetyTracks(): array
    {
        $definitions = [
            'chuva' => ['code' => 'CHU', 'slug' => 'chuva', 'name' => 'Chuva e Pista Molhada', 'framework_reference' => 'RTM — Condução em Condições Adversas', 'description' => 'Controle de velocidade operacional, distância de seguimento e prevenção de aquaplanagem.', 'color_hex' => '#0284C7', 'icon' => 'cloud-rain', 'sort_order' => 1],
            'velocidade' => ['code' => 'VEL', 'slug' => 'velocidade', 'name' => 'Controle de Velocidade', 'framework_reference' => 'RTM — Limites Operacionais & Telemetria', 'description' => 'Gestão de velocidade em rodovias, serras, curvas e perímetro urbano.', 'color_hex' => '#F40009', 'icon' => 'gauge', 'sort_order' => 2],
            'fadiga' => ['code' => 'FAD', 'slug' => 'fadiga', 'name' => 'Gestão de Fadiga', 'framework_reference' => 'RTM — Política de Fadiga e Descanso', 'description' => 'Reconhecimento precoce de sonolência, pausas obrigatórias e parada segura.', 'color_hex' => '#D97706', 'icon' => 'moon', 'sort_order' => 3],
            'distracao' => ['code' => 'DIS', 'slug' => 'distracao', 'name' => 'Zero Distração', 'framework_reference' => 'Direção Defensiva — 7 Dúvidas que Geram Acidentes', 'description' => 'Eliminação do uso de celular ao volante e foco total na direção.', 'color_hex' => '#7C3AED', 'icon' => 'eye-off', 'sort_order' => 4],
            'inspecao' => ['code' => 'INS', 'slug' => 'inspecao', 'name' => 'Inspeção Veicular', 'framework_reference' => 'RTM — Checklist Pré-Viagem', 'description' => 'Verificação crítica de pneus, freios, luzes, amarração e itens obrigatórios.', 'color_hex' => '#059669', 'icon' => 'clipboard-check', 'sort_order' => 5],
            'carga' => ['code' => 'CAR', 'slug' => 'acondicionamento-cargas', 'name' => 'Acondicionamento de Cargas', 'framework_reference' => '5 Regras de Ouro — Carga Segura', 'description' => 'Réguas de retenção, filme stretch, estabilidade de paletes e centro de gravidade.', 'color_hex' => '#EA580C', 'icon' => 'package-check', 'sort_order' => 6],
            'rtm' => ['code' => 'RTM', 'slug' => 'rtm', 'name' => 'Diretrizes RTM', 'framework_reference' => 'Road Transport Management (RTM)', 'description' => 'Regras globais de gestão de transporte rodoviário e manobras seguras.', 'color_hex' => '#B91C1C', 'icon' => 'route', 'sort_order' => 7],
            'hop' => ['code' => 'HOP', 'slug' => 'hop', 'name' => 'Cultura HOP', 'framework_reference' => 'Human and Organizational Performance (HOP)', 'description' => 'Erros são normais; aprendizado contínuo, barreiras fortes e resposta justa.', 'color_hex' => '#0F766E', 'icon' => 'users', 'sort_order' => 8],
        ];

        $result = [];
        foreach ($definitions as $key => $data) {
            $result[$key] = SafetyTrack::query()->updateOrCreate(['code' => $data['code']], $data);
        }

        return $result;
    }

    /**
     * @return array<string, Badge>
     */
    private function seedBadges(): array
    {
        $definitions = [
            'guardiao_chuva' => ['code' => 'GUARDIAO_CHUVA', 'name' => 'Guardião da Chuva', 'description' => 'Tomou decisões seguras em cenários críticos de pista molhada.', 'icon' => 'cloud-rain', 'color_hex' => '#0284C7', 'tier' => 'ouro', 'xp_bonus' => 60],
            'cacador_riscos' => ['code' => 'CACADOR_RISCOS', 'name' => 'Olho Clínico', 'description' => 'Identificou 100% dos riscos ocultos no pátio e na doca.', 'icon' => 'scan-eye', 'color_hex' => '#F40009', 'tier' => 'ouro', 'xp_bonus' => 75],
            'embaixador_hop' => ['code' => 'EMBAIXADOR_HOP', 'name' => 'Embaixador HOP', 'description' => 'Aplicou os princípios de aprendizado e barreiras de segurança.', 'icon' => 'heart-handshake', 'color_hex' => '#0F766E', 'tier' => 'platina', 'xp_bonus' => 100],
            'checklist_zero' => ['code' => 'CHECKLIST_ZERO', 'name' => 'Checklist Zero Falhas', 'description' => 'Concluiu desafios de inspeção veicular sem nenhum erro.', 'icon' => 'shield-check', 'color_hex' => '#059669', 'tier' => 'prata', 'xp_bonus' => 50],
            'ofensiva_5' => ['code' => 'OFENSIVA_5', 'name' => 'Constância Segura', 'description' => 'Manteve 5 dias seguidos praticando microlearning de segurança.', 'icon' => 'flame', 'color_hex' => '#EA580C', 'tier' => 'prata', 'xp_bonus' => 50],
        ];

        $result = [];
        foreach ($definitions as $key => $data) {
            $result[$key] = Badge::query()->updateOrCreate(['code' => $data['code']], $data);
        }

        return $result;
    }

    /**
     * @param  array<string, Unit>  $units
     * @param  array<string, JobRole>  $roles
     * @param  array<string, Badge>  $badges
     * @return array<string, User>
     */
    private function seedCollaborators(array $units, array $roles, array $badges): array
    {
        $pinHash = Hash::make('1234');
        $adminPinHash = Hash::make('9000');

        $carlos = User::query()->updateOrCreate(
            ['ctr_code' => 'CTR-10482'],
            [
                'name' => 'Carlos Eduardo Silva',
                'email' => 'carlos.silva@uberlandiarefrescos.com.br',
                'cpf_last4' => '8842',
                'cpf_hash' => Hash::make('12345678842'),
                'password' => $pinHash,
                'pin_hash' => $pinHash,
                'unit_id' => $units['log_trf']->id,
                'job_role_id' => $roles['motorista_bitrem']->id,
                'shift' => 'manha',
                'xp_total' => 0,
                'level' => 1,
                'rank_title' => 'Recruta da Prevenção',
                'streak_days' => 0,
                'longest_streak' => 0,
                'last_activity_date' => null,
                'is_admin' => false,
                'is_active' => true,
                'login_count' => 0,
                'has_completed_tutorial' => false,
                'avatar_initials' => 'CS',
            ]
        );

        $carlos->badges()->syncWithoutDetaching([
            $badges['guardiao_chuva']->id => ['awarded_at' => now()->subDays(5)],
            $badges['checklist_zero']->id => ['awarded_at' => now()->subDays(3)],
            $badges['ofensiva_5']->id => ['awarded_at' => now()->subDay()],
        ]);

        $admin = User::query()->updateOrCreate(
            ['ctr_code' => 'CTR-90001'],
            [
                'name' => 'Marina Oliveira (Segurança)',
                'email' => 'marina.oliveira@uberlandiarefrescos.com.br',
                'cpf_last4' => '9001',
                'cpf_hash' => Hash::make('98765439001'),
                'password' => $adminPinHash,
                'pin_hash' => $adminPinHash,
                'unit_id' => $units['log_trf']->id,
                'job_role_id' => $roles['lideranca']->id,
                'shift' => 'administrativo',
                'xp_total' => 1320,
                'level' => 5,
                'rank_title' => 'Especialista RTM',
                'streak_days' => 14,
                'longest_streak' => 14,
                'last_activity_date' => now()->toDateString(),
                'is_admin' => true,
                'is_active' => true,
                'avatar_initials' => 'MO',
            ]
        );

        $cohortDefinitions = [
            ['CTR-10485', 'Marcos Antônio Ferreira', 'log_trf', 'motorista_bitrem', 'manha', 980, 4, 'Guardião da Segurança', 9, 'MF'],
            ['CTR-10491', 'Rogério Mendes Costa', 'log_trf', 'motorista_bitrem', 'noite', 760, 4, 'Guardião da Segurança', 5, 'RC'],
            ['CTR-10502', 'Juliano Batista Lima', 'log_trf', 'motorista_urbano', 'manha', 910, 4, 'Guardião da Segurança', 8, 'JL'],
            ['CTR-10514', 'Rafael Souza Nogueira', 'log_trf', 'motorista_urbano', 'tarde', 640, 3, 'Condutor Consciente', 4, 'RN'],
            ['CTR-10528', 'Lucas Henrique Almeida', 'log_trf', 'ajudante_entrega', 'manha', 790, 4, 'Guardião da Segurança', 7, 'LA'],
            ['CTR-10533', 'Thiago Pereira Santos', 'log_trf', 'ajudante_entrega', 'tarde', 520, 3, 'Condutor Consciente', 3, 'TS'],
            ['CTR-10547', 'Fernanda Rocha Dias', 'log_trf', 'operador_estoque', 'manha', 1120, 5, 'Especialista RTM', 12, 'FD'],
            ['CTR-10559', 'Diego Carvalho Martins', 'log_trf', 'operador_estoque', 'noite', 690, 3, 'Condutor Consciente', 5, 'DM'],
            ['CTR-20104', 'André Luiz Barbosa', 'cdd_udi', 'motorista_urbano', 'manha', 880, 4, 'Guardião da Segurança', 6, 'AB'],
            ['CTR-20118', 'Bruno César Rezende', 'cdd_udi', 'ajudante_entrega', 'manha', 610, 3, 'Condutor Consciente', 4, 'BR'],
            ['CTR-20129', 'Patrícia Gomes Vieira', 'cdd_udi', 'operador_estoque', 'tarde', 940, 4, 'Guardião da Segurança', 9, 'PV'],
            ['CTR-30201', 'Edson Ribeiro Borges', 'cdd_ara', 'motorista_bitrem', 'noite', 720, 3, 'Condutor Consciente', 4, 'EB'],
            ['CTR-30215', 'Welington Moraes Prado', 'cdd_pat', 'motorista_urbano', 'manha', 480, 3, 'Condutor Consciente', 2, 'WP'],
            ['CTR-30244', 'Gustavo Teixeira Cunha', 'log_trf', 'motorista_bitrem', 'noite', 180, 1, 'Recruta da Prevenção', 0, 'GC'],
        ];

        $users = ['carlos' => $carlos, 'admin' => $admin];

        foreach ($cohortDefinitions as $idx => [$ctr, $name, $unitKey, $roleKey, $shift, $xp, $lvl, $rank, $streak, $initials]) {
            $users['pilot_'.$idx] = User::query()->updateOrCreate(
                ['ctr_code' => $ctr],
                [
                    'name' => $name,
                    'email' => strtolower(str_replace('-', '', $ctr)).'@uberlandiarefrescos.com.br',
                    'cpf_last4' => (string) (3000 + $idx * 17),
                    'password' => $pinHash,
                    'pin_hash' => $pinHash,
                    'unit_id' => $units[$unitKey]->id,
                    'job_role_id' => $roles[$roleKey]->id,
                    'shift' => $shift,
                    'xp_total' => $xp,
                    'level' => $lvl,
                    'rank_title' => $rank,
                    'streak_days' => $streak,
                    'longest_streak' => max($streak, 4),
                    'last_activity_date' => $streak > 0 ? now()->toDateString() : now()->subDays(9)->toDateString(),
                    'is_admin' => false,
                    'is_active' => true,
                    'avatar_initials' => $initials,
                ]
            );
        }

        return $users;
    }

    /**
     * @param  array<string, SafetyTrack>  $tracks
     * @param  array<string, JobRole>  $roles
     * @return array<string, Challenge>
     */
    private function seedChallenges(array $tracks, array $roles, User $validator): array
    {
        $bitremRain = Challenge::query()->updateOrCreate(
            ['code' => 'RTM-CHU-001'],
            [
                'safety_track_id' => $tracks['chuva']->id,
                'version' => 2,
                'modality' => 'daily_scenario',
                'title' => 'Bitrem sob Chuva Forte na Rodovia',
                'scenario_context' => 'Trecho BR-050 sentido Uberlândia–Araguari. Visibilidade reduzida, acúmulo de lâmina d’água nas faixas de rolamento e composição Bitrem carregada (57t PBTC).',
                'question_prompt' => 'Você está conduzindo um Bitrem e começa uma chuva forte durante o trajeto. Qual deve ser sua decisão?',
                'media_type' => 'svg_scene',
                'media_url' => 'bitrem_rain',
                'difficulty' => 'intermediario',
                'xp_reward' => 60,
                'estimated_seconds' => 45,
                'rtm_hop_reference' => 'RTM Cap. 4.2 — Condução sob Chuva Intensa & Limite Operacional (Máx. 60 km/h em chuva forte)',
                'technical_explanation' => 'Em chuva intensa, a aderência dos pneus cai drasticamente e a distância de frenagem de um Bitrem pode dobrar. A regra RTM exige redução imediata para o limite operacional de chuva, farol baixo aceso, aumento da distância de seguimento (mínimo 6 segundos) e, se a visibilidade ficar comprometida, parada em local seguro fora do acostamento.',
                'hop_learning_note' => 'Princípio HOP: A operação prioriza a chegada segura sobre o horário. Nunca mantenha velocidade de pista seca para "compensar atraso" — a barreira de velocidade reduzida absorve imprevistos na via.',
                'target_role_ids' => null,
                'is_daily_featured' => true,
                'featured_date' => now()->toDateString(),
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(10),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertOptions($bitremRain, [
            [
                'option_key' => 'A',
                'label' => 'Manter a velocidade, pois o veículo está dentro do limite da rodovia',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Risco Crítico de Aquaplanagem e "L" (Jackknife)',
                'consequence_narrative' => 'O limite da placa vale apenas para pista seca e boa visibilidade. A 80 km/h sob chuva forte, os eixos do Bitrem perdem contato com o asfalto e uma frenagem brusca pode provocar o efeito "L" na pista.',
                'consequence_animation' => 'aquaplaning_skid',
                'sort_order' => 1,
            ],
            [
                'option_key' => 'B',
                'label' => 'Reduzir a velocidade, respeitando o limite operacional para chuva',
                'is_correct' => true,
                'risk_level' => 'safe',
                'consequence_title' => 'Decisão Segura! Controle Total e Margem de Frenagem',
                'consequence_narrative' => 'Ao reduzir gradualmente a velocidade para o limite operacional de chuva (≤ 60 km/h) e ampliar a distância de seguimento, você mantém a tração dos pneus, evita aquaplanagem e protege sua vida e a de terceiros.',
                'consequence_animation' => 'safe_rain_braking',
                'sort_order' => 2,
            ],
            [
                'option_key' => 'C',
                'label' => 'Aumentar a distância apenas quando encontrar outro veículo à frente',
                'is_correct' => false,
                'risk_level' => 'caution',
                'consequence_title' => 'Tempo de Reação Insuficiente em Visibilidade Reduzida',
                'consequence_narrative' => 'Na chuva forte, veículos lentos ou parados surgem abruptamente na cortina d’água (spray). Esperar avistar outro veículo para ajustar velocidade e distância reduz drasticamente sua margem de defesa.',
                'consequence_animation' => 'late_distance_risk',
                'sort_order' => 3,
            ],
        ]);

        $fatigueScenario = Challenge::query()->updateOrCreate(
            ['code' => 'RTM-FAD-002'],
            [
                'safety_track_id' => $tracks['fadiga']->id,
                'version' => 1,
                'modality' => 'daily_scenario',
                'title' => 'Sinais Precoces de Fadiga na Transferência Noturna',
                'scenario_context' => 'São 03h40 da madrugada na transferência de carga. Você bocejou repetidamente, sentiu os olhos pesados e percebeu que não lembra dos últimos 2 km percorridos.',
                'question_prompt' => 'Diante desses sinais claros de fadiga, qual conduta está alinhada ao RTM e à cultura HOP?',
                'media_type' => 'svg_scene',
                'media_url' => 'night_highway_fatigue',
                'difficulty' => 'intermediario',
                'xp_reward' => 55,
                'estimated_seconds' => 45,
                'rtm_hop_reference' => 'RTM Política de Fadiga — Direito de Parada Segura (Stop Work Authority)',
                'technical_explanation' => 'O "apagão de memória de trajeto" indica microssono iminente. Café, som alto ou janela aberta não eliminam o débito de sono. O procedimento exige estacionar imediatamente em posto/área segura iluminada, acionar o CCO/liderança e realizar o descanso restaurador.',
                'hop_learning_note' => 'Cultura HOP: Reportar fadiga nunca é punido. A organização valoriza o colaborador que aciona a parada segura antes que um erro humano vire um acidente grave.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(12),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertOptions($fatigueScenario, [
            [
                'option_key' => 'A',
                'label' => 'Abrir o vidro, aumentar o volume do rádio e acelerar para chegar logo ao CDD',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Risco Iminente de Microssono e Saída de Pista',
                'consequence_narrative' => 'Estímulos externos mascaram o sono por apenas 2 a 5 minutos. Um microssono de 3 segundos a 80 km/h faz o caminhão percorrer 66 metros completamente desgovernado.',
                'consequence_animation' => 'fatigue_drift',
                'sort_order' => 1,
            ],
            [
                'option_key' => 'B',
                'label' => 'Parar em ponto seguro autorizado, avisar o CCO/liderança e cumprir pausa de descanso',
                'is_correct' => true,
                'risk_level' => 'safe',
                'consequence_title' => 'Barreira de Segurança Acionada com Excelência!',
                'consequence_narrative' => 'Você exerceu o Direito de Recusa/Parada Segura. Uma pausa restauradora em local homologado elimina o risco de microssono e protege a operação.',
                'consequence_animation' => 'safe_stop_rest',
                'sort_order' => 2,
            ],
            [
                'option_key' => 'C',
                'label' => 'Parar no acostamento da rodovia com pisca-alerta ligado para cochilar 15 minutos',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Alto Risco de Colisão Traseira no Acostamento',
                'consequence_narrative' => 'O acostamento é exclusivamente para emergências mecânicas. Veículos parados no acostamento à noite apresentam altíssimo índice de colisão traseira fatal.',
                'consequence_animation' => 'shoulder_hazard',
                'sort_order' => 3,
            ],
        ]);

        $distractionScenario = Challenge::query()->updateOrCreate(
            ['code' => 'DIS-CEL-003'],
            [
                'safety_track_id' => $tracks['distracao']->id,
                'version' => 1,
                'modality' => 'daily_scenario',
                'title' => 'Mensagem Urgente de Entrega em Rota Urbana',
                'scenario_context' => 'Você dirige o caminhão de entrega urbana em avenida movimentada. O celular corporativo vibra com uma mensagem do cliente sobre alteração de horário de recebimento.',
                'question_prompt' => 'Conforme as 5 Regras de Ouro e as 7 Dúvidas que Geram Acidentes, como proceder?',
                'media_type' => 'svg_scene',
                'media_url' => 'urban_delivery_focus',
                'difficulty' => 'basico',
                'xp_reward' => 50,
                'estimated_seconds' => 40,
                'rtm_hop_reference' => '5 Regras de Ouro #2 — Uso Zero de Celular ao Volante (inclusive viva-voz/semáforo)',
                'technical_explanation' => 'Ler uma mensagem por apenas 5 segundos a 50 km/h equivale a dirigir quase 70 metros de olhos vendados. O contato telefônico ou leitura de mensagens só é permitido com o veículo devidamente estacionado em local seguro e motor desligado.',
                'hop_learning_note' => 'Dica prática: Ative o modo "Não Perturbe ao Dirigir" antes de dar partida. O ajudante também não deve distrair o motorista durante manobras e cruzamentos.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(14),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertOptions($distractionScenario, [
            [
                'option_key' => 'A',
                'label' => 'Ler rapidamente quando parar no próximo semáforo vermelho',
                'is_correct' => false,
                'risk_level' => 'caution',
                'consequence_title' => 'Perda de Consciência Situacional no Cruzamento',
                'consequence_narrative' => 'Mesmo parado no semáforo, o veículo está em fluxo de trânsito. A distração cognitiva persiste por até 27 segundos após olhar a tela, aumentando o risco de atropelamento de motociclistas e pedestres na arrancada.',
                'consequence_animation' => 'distraction_alert',
                'sort_order' => 1,
            ],
            [
                'option_key' => 'B',
                'label' => 'Ignorar o aparelho durante a condução e verificar somente após estacionar em local seguro',
                'is_correct' => true,
                'risk_level' => 'safe',
                'consequence_title' => 'Atenção Plena 100% Preservada!',
                'consequence_narrative' => 'Você manteve mãos no volante, olhos na via e mente na direção. Nenhuma mensagem de entrega vale uma vida.',
                'consequence_animation' => 'safe_urban_drive',
                'sort_order' => 2,
            ],
            [
                'option_key' => 'C',
                'label' => 'Ouvir o áudio no viva-voz enquanto reduz para 30 km/h',
                'is_correct' => false,
                'risk_level' => 'caution',
                'consequence_title' => 'Distração Cognitiva Comprovada pelo RTM',
                'consequence_narrative' => 'O RTM proíbe inclusive viva-voz e fones durante a condução: a sobrecarga cognitiva da conversa reduz em até 40% a percepção de riscos periféricos.',
                'consequence_animation' => 'distraction_alert',
                'sort_order' => 3,
            ],
        ]);

        $speedSlopeScenario = Challenge::query()->updateOrCreate(
            ['code' => 'RTM-VEL-004'],
            [
                'safety_track_id' => $tracks['velocidade']->id,
                'version' => 1,
                'modality' => 'daily_scenario',
                'title' => 'Declive Acentuado com Carga Completa',
                'scenario_context' => 'Aproximação de trecho de serra (declive de 6% por 4 km) com caminhão carregado de bebidas (alto peso bruto e centro de gravidade elevado).',
                'question_prompt' => 'Qual é a técnica defensiva correta antes de iniciar a descida?',
                'media_type' => 'svg_scene',
                'media_url' => 'highway_slope_braking',
                'difficulty' => 'intermediario',
                'xp_reward' => 55,
                'estimated_seconds' => 45,
                'rtm_hop_reference' => 'RTM Cap. 5.1 — Controle de Velocidade em Declives & Uso do Freio Motor',
                'technical_explanation' => 'Sempre selecione uma marcha reduzida ANTES de iniciar o declive e utilize o freio motor/retarder como principal retentor de velocidade. Acionar o pedal de freio continuamente superaquece lonas e tambores (efeito fading), causando perda total de frenagem.',
                'hop_learning_note' => 'A telemetria identifica excesso de frenagem contínua como oportunidade de coaching técnico preventivo.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(9),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertOptions($speedSlopeScenario, [
            [
                'option_key' => 'A',
                'label' => 'Reduzir a marcha antes da descida e controlar a velocidade com freio motor/retarder',
                'is_correct' => true,
                'risk_level' => 'safe',
                'consequence_title' => 'Descida Controlada e Sistema de Freios Preservado!',
                'consequence_narrative' => 'O conjunto desce em rotação segura, mantendo os freios de serviço frios e disponíveis para qualquer emergência inesperada.',
                'consequence_animation' => 'safe_rain_braking',
                'sort_order' => 1,
            ],
            [
                'option_key' => 'B',
                'label' => 'Manter marcha alta e controlar a velocidade mantendo o pé constante no freio de serviço',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Superaquecimento (Fading) e Perda Total dos Freios',
                'consequence_narrative' => 'O atrito contínuo eleva a temperatura das lonas acima de 400°C, vitrificando o material e fazendo o veículo perder capacidade de frenagem no meio da serra.',
                'consequence_animation' => 'aquaplaning_skid',
                'sort_order' => 2,
            ],
            [
                'option_key' => 'C',
                'label' => 'Usar ponto morto no início para economizar combustível e engatar no meio da descida',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Infração Gravíssima e Perda de Controle do Conjunto',
                'consequence_narrative' => 'A "banguela" elimina a retenção do motor, sobrecarrega os freios e pode impedir o reengate da marcha quando a velocidade dispara.',
                'consequence_animation' => 'aquaplaning_skid',
                'sort_order' => 3,
            ],
        ]);

        $hopScenario = Challenge::query()->updateOrCreate(
            ['code' => 'HOP-BAR-005'],
            [
                'safety_track_id' => $tracks['hop']->id,
                'version' => 1,
                'modality' => 'daily_scenario',
                'title' => 'Pressão de Entrega e Doca com Piso Molhado',
                'scenario_context' => 'O cliente está com fila na doca e pede pressa na descarga de 4 paletes de garrafas de vidro. Você nota óleo e água derramados na rampa de acesso sem sinalização.',
                'question_prompt' => 'Aplicando os princípios HOP e as 5 Regras de Ouro, qual é a atitude esperada?',
                'media_type' => 'svg_scene',
                'media_url' => 'dock_hop_decision',
                'difficulty' => 'intermediario',
                'xp_reward' => 60,
                'estimated_seconds' => 45,
                'rtm_hop_reference' => 'HOP — O Contexto Molda o Comportamento & Barreiras Salvam Vidas',
                'technical_explanation' => 'No HOP, reconhecemos que a pressão de tempo cria armadilhas de erro. Interromper a descarga, isolar/limpar a rampa e comunicar o supervisor fortalece a barreira física e evita quedas graves com carga de vidro.',
                'hop_learning_note' => 'Liderança e operação compartilham a responsabilidade: relatar a condição insegura da doca do cliente permite ação corretiva permanente para toda a equipe.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(7),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertOptions($hopScenario, [
            [
                'option_key' => 'A',
                'label' => 'Acelerar a descarga andando devagar pela borda da rampa para não atrasar a rota',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Risco de Queda Grave e Corte com Embalagens',
                'consequence_narrative' => 'Improvisar sob pressão de prazo remove a barreira de proteção. Um escorregão com paleteira carregada pode causar esmagamento ou lesão grave.',
                'consequence_animation' => 'load_shift_hazard',
                'sort_order' => 1,
            ],
            [
                'option_key' => 'B',
                'label' => 'Pausar a descarga, solicitar limpeza/sinalização da rampa e registrar a condição para a liderança',
                'is_correct' => true,
                'risk_level' => 'safe',
                'consequence_title' => 'Cultura HOP na Prática! Barreira Restaurada',
                'consequence_narrative' => 'Você neutralizou o risco antes do acidente e gerou aprendizado organizacional para corrigir a doca para as próximas entregas.',
                'consequence_animation' => 'safe_stop_rest',
                'sort_order' => 2,
            ],
            [
                'option_key' => 'C',
                'label' => 'Pedir ao ajudante para descarregar sozinho enquanto você aguarda na cabine',
                'is_correct' => false,
                'risk_level' => 'critical',
                'consequence_title' => 'Transferência Inaceitável de Risco para o Colega',
                'consequence_narrative' => 'Segurança é valor inegociável para toda a equipe. Nunca exponha um colega a uma condição insegura já identificada.',
                'consequence_animation' => 'load_shift_hazard',
                'sort_order' => 3,
            ],
        ]);

        $findRiskDock = Challenge::query()->updateOrCreate(
            ['code' => 'RISK-DOCA-001'],
            [
                'safety_track_id' => $tracks['carga']->id,
                'version' => 1,
                'modality' => 'find_the_risk',
                'title' => 'Inspeção de Pátio, Doca e Caminhão de Entrega',
                'scenario_context' => 'Antes da liberação do caminhão na doca do LOG TRF, faça a varredura visual completa da cena operacional.',
                'question_prompt' => 'Toque diretamente nos 5 pontos de risco críticos escondidos na operação de carregamento e veículo.',
                'media_type' => 'svg_scene',
                'media_url' => 'dock_risk_inspection',
                'difficulty' => 'intermediario',
                'xp_reward' => 100,
                'estimated_seconds' => 90,
                'rtm_hop_reference' => 'RTM Inspeção Veicular & 5 Regras de Ouro — Acondicionamento de Cargas e EPIs',
                'technical_explanation' => 'A percepção visual ativa antes da saída evita 80% das ocorrências em rota e pátio: verifique sempre réguas de retenção travadas, paletes cintados/stretchados, pneus acima do TWI, amarração e uso integral de EPIs.',
                'hop_learning_note' => 'Prática diária: Fazer a volta 360° no caminhão com olhar crítico transforma checagem mecânica em hábito protetor.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(11),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertHotspots($findRiskDock, [
            [
                'label' => 'Régua de retenção solta',
                'risk_category' => 'carga',
                'severity' => 'critica',
                'x_percent' => 37.0,
                'y_percent' => 42.0,
                'radius_percent' => 9.0,
                'feedback_message' => 'A régua de retenção do compartimento lateral está destravada! Em curvas ou frenagens, caixas podem cair na pista ou sobre o ajudante ao abrir a baia.',
                'rtm_hop_rule' => 'RTM Acondicionamento de Cargas — Trava Dupla de Baias',
                'xp_bonus' => 20,
            ],
            [
                'label' => 'Palete mal acondicionado sem stretch',
                'risk_category' => 'carga',
                'severity' => 'alta',
                'x_percent' => 76.0,
                'y_percent' => 54.0,
                'radius_percent' => 9.5,
                'feedback_message' => 'Palete inclinado e sem filme stretch completo na doca! Risco de tombamento durante a movimentação com empilhadeira ou transporte.',
                'rtm_hop_rule' => 'Procedimento de Armazenagem & Estabilidade de Paletes',
                'xp_bonus' => 20,
            ],
            [
                'label' => 'Pneu traseiro com desgaste crítico (TWI)',
                'risk_category' => 'veiculo',
                'severity' => 'critica',
                'x_percent' => 29.0,
                'y_percent' => 76.0,
                'radius_percent' => 9.0,
                'feedback_message' => 'Sulco abaixo do limite legal (1,6 mm / TWI)! Veículo deve ser bloqueado no checklist pré-viagem para troca imediata antes de rodar.',
                'rtm_hop_rule' => 'RTM Inspeção Pré-Viagem — Itens de Bloqueio Obrigatório',
                'xp_bonus' => 20,
            ],
            [
                'label' => 'Colaborador sem colete refletivo na doca',
                'risk_category' => 'epi',
                'severity' => 'alta',
                'x_percent' => 61.0,
                'y_percent' => 67.0,
                'radius_percent' => 8.5,
                'feedback_message' => 'Área de tráfego de empilhadeiras e caminhões exige colete de alta visibilidade, botina com biqueira e faixa de pedestres respeitada!',
                'rtm_hop_rule' => '5 Regras de Ouro #4 — Separação Pedestre x Veículo & EPI',
                'xp_bonus' => 20,
            ],
            [
                'label' => 'Celular no painel / distração na cabine',
                'risk_category' => 'comportamento',
                'severity' => 'critica',
                'x_percent' => 15.0,
                'y_percent' => 45.0,
                'radius_percent' => 8.5,
                'feedback_message' => 'Celular posicionado fora de suporte e ativo no campo de visão da cabine! Elimine gatilhos de distração antes de iniciar a rota.',
                'rtm_hop_rule' => '5 Regras de Ouro #2 — Zero Distração ao Volante',
                'xp_bonus' => 20,
            ],
        ]);

        $findRiskInspection = Challenge::query()->updateOrCreate(
            ['code' => 'RISK-INS-002'],
            [
                'safety_track_id' => $tracks['inspecao']->id,
                'version' => 1,
                'modality' => 'find_the_risk',
                'title' => 'Checklist 360° do Bitrem antes da Viagem',
                'scenario_context' => 'Bitrem estacionado no pátio de expedição LOG TRF aguardando liberação para rota rodoviária com previsão de chuva.',
                'question_prompt' => 'Encontre os 4 desvios de inspeção veicular e amarração antes de autorizar a partida.',
                'media_type' => 'svg_scene',
                'media_url' => 'bitrem_inspection_yard',
                'difficulty' => 'avancado',
                'xp_reward' => 90,
                'estimated_seconds' => 80,
                'rtm_hop_reference' => 'RTM Cap. 3 — Inspeção 360° & Bloqueio de Veículo Inseguro',
                'technical_explanation' => 'Quinta roda, cintas de amarração, lanternas traseiras e calços de roda são barreiras críticas. Qualquer item vermelho no checklist impede a saída até a manutenção corretiva.',
                'hop_learning_note' => 'Nenhum motorista deve sentir receio em bloquear um veículo fora de padrão — a liderança apoia 100% a parada preventiva.',
                'is_daily_featured' => false,
                'status' => 'validated',
                'validated_by' => $validator->id,
                'validated_at' => now()->subDays(6),
                'created_by' => $validator->id,
            ]
        );

        $this->upsertHotspots($findRiskInspection, [
            [
                'label' => 'Cinta de amarração frouxa / desfiada',
                'risk_category' => 'carga',
                'severity' => 'critica',
                'x_percent' => 54.0,
                'y_percent' => 47.0,
                'radius_percent' => 9.0,
                'feedback_message' => 'Cinta com desgaste severo e sem tensionamento adequado compromete a estabilidade da carga em curvas e frenagens.',
                'rtm_hop_rule' => 'RTM Amarração de Cargas — Substituição Imediata de Cintas Danificadas',
                'xp_bonus' => 25,
            ],
            [
                'label' => 'Ausência de calço de roda na doca',
                'risk_category' => 'veiculo',
                'severity' => 'critica',
                'x_percent' => 42.0,
                'y_percent' => 78.0,
                'radius_percent' => 9.0,
                'feedback_message' => 'Sem calços posicionados nos eixos, o caminhão pode deslocar-se involuntariamente durante entrada da empilhadeira!',
                'rtm_hop_rule' => '5 Regras de Ouro #1 — Calçamento Obrigatório em Docas',
                'xp_bonus' => 25,
            ],
            [
                'label' => 'Lanterna de freio traseira inoperante',
                'risk_category' => 'veiculo',
                'severity' => 'alta',
                'x_percent' => 86.0,
                'y_percent' => 58.0,
                'radius_percent' => 8.5,
                'feedback_message' => 'Iluminação traseira defeituosa sob chuva forte torna o Bitrem quase invisível para quem vem atrás.',
                'rtm_hop_rule' => 'RTM Checklist Pré-Viagem — Sinalização e Visibilidade',
                'xp_bonus' => 20,
            ],
            [
                'label' => 'Engate da quinta roda sem trava visual conferida',
                'risk_category' => 'veiculo',
                'severity' => 'critica',
                'x_percent' => 27.0,
                'y_percent' => 64.0,
                'radius_percent' => 8.5,
                'feedback_message' => 'Sempre faça inspeção visual do pino-rei e teste de tração antes de liberar o conjunto articulado.',
                'rtm_hop_rule' => 'RTM Operação de Bitrem — Conferência de Acoplamento',
                'xp_bonus' => 20,
            ],
        ]);

        return [
            'bitrem_rain' => $bitremRain,
            'fatigue' => $fatigueScenario,
            'distraction' => $distractionScenario,
            'speed_slope' => $speedSlopeScenario,
            'hop_dock' => $hopScenario,
            'find_risk_dock' => $findRiskDock,
            'find_risk_inspection' => $findRiskInspection,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $options
     */
    private function upsertOptions(Challenge $challenge, array $options): void
    {
        foreach ($options as $option) {
            ChallengeOption::query()->updateOrCreate(
                ['challenge_id' => $challenge->id, 'option_key' => $option['option_key']],
                $option
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $hotspots
     */
    private function upsertHotspots(Challenge $challenge, array $hotspots): void
    {
        foreach ($hotspots as $hotspot) {
            RiskHotspot::query()->updateOrCreate(
                ['challenge_id' => $challenge->id, 'label' => $hotspot['label']],
                $hotspot
            );
        }
    }

    /**
     * @param  array<string, JobRole>  $roles
     * @return array<string, Mission>
     */
    private function seedCampaignsAndMissions(Unit $pilotUnit, array $roles): array
    {
        $campaign = Campaign::query()->updateOrCreate(
            ['slug' => 'piloto-30-dias-operacao-chuva'],
            [
                'name' => 'Piloto 30 Dias – Operação Chuva & Direção Defensiva',
                'theme' => 'Operação Chuva & Cultura HOP',
                'description' => 'Campanha oficial LOG TRF / Uberlândia Refrescos focada em percepção de risco, direção em pista molhada e retenção de conhecimento RTM.',
                'unit_id' => $pilotUnit->id,
                'starts_at' => now()->subDays(15)->toDateString(),
                'ends_at' => now()->addDays(15)->toDateString(),
                'is_active' => true,
            ]
        );

        $missionDefs = [
            'operacao_chuva' => [
                'campaign_id' => $campaign->id,
                'code' => 'MIS-CHUVA-01',
                'title' => 'Operação Chuva Segura',
                'description' => 'Conclua 3 simulações de decisão segura em cenários reais de rota e clima adverso.',
                'mission_type' => 'daily_challenges',
                'target_count' => 3,
                'xp_reward' => 150,
                'badge_code' => 'GUARDIAO_CHUVA',
                'starts_at' => now()->startOfWeek()->toDateString(),
                'ends_at' => now()->endOfWeek()->toDateString(),
                'is_active' => true,
            ],
            'olho_clinico' => [
                'campaign_id' => $campaign->id,
                'code' => 'MIS-RISCO-02',
                'title' => 'Checklist Zero Falhas',
                'description' => 'Complete 2 cenários de "Encontre o Risco" identificando desvios de pátio, carga e veículo.',
                'mission_type' => 'find_risks',
                'target_count' => 2,
                'xp_reward' => 180,
                'badge_code' => 'CACADOR_RISCOS',
                'starts_at' => now()->startOfWeek()->toDateString(),
                'ends_at' => now()->endOfWeek()->toDateString(),
                'is_active' => true,
            ],
            'memoria_blindada' => [
                'campaign_id' => $campaign->id,
                'code' => 'MIS-MEM-03',
                'title' => 'Memória de Segurança Ativa',
                'description' => 'Revise 3 itens pendentes da sua trilha de repetição espaçada (1, 7 e 30 dias).',
                'mission_type' => 'memory_reviews',
                'target_count' => 3,
                'xp_reward' => 140,
                'badge_code' => 'EMBAIXADOR_HOP',
                'starts_at' => now()->startOfWeek()->toDateString(),
                'ends_at' => now()->endOfWeek()->toDateString(),
                'is_active' => true,
            ],
            'constancia_semanal' => [
                'campaign_id' => $campaign->id,
                'code' => 'MIS-STR-04',
                'title' => 'Semana da Direção Defensiva',
                'description' => 'Mantenha 5 dias consecutivos de microlearning (3 a 5 min/dia) sem pressa e com precisão.',
                'mission_type' => 'streak_days',
                'target_count' => 5,
                'xp_reward' => 120,
                'badge_code' => 'OFENSIVA_5',
                'starts_at' => now()->startOfWeek()->toDateString(),
                'ends_at' => now()->endOfWeek()->toDateString(),
                'is_active' => true,
            ],
        ];

        $missions = [];
        foreach ($missionDefs as $key => $data) {
            $missions[$key] = Mission::query()->updateOrCreate(['code' => $data['code']], $data);
        }

        return $missions;
    }

    /**
     * @param  array<string, User>  $users
     * @param  array<string, Challenge>  $challenges
     * @param  array<string, Mission>  $missions
     * @param  array<string, SafetyTrack>  $tracks
     * @param  array<string, Unit>  $units
     * @param  array<string, JobRole>  $roles
     */
    private function seedPilotHistoryAndSpacedRepetition(
        array $users,
        array $challenges,
        array $missions,
        array $tracks,
        array $units,
        array $roles,
    ): void {
        if (ChallengeAttempt::query()->exists()) {
            return;
        }

        $carlos = $users['carlos'];
        $challengeList = array_values($challenges);

        // Carlos missions progress
        UserMission::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'mission_id' => $missions['operacao_chuva']->id],
            ['progress_count' => 2, 'is_completed' => false]
        );
        UserMission::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'mission_id' => $missions['olho_clinico']->id],
            ['progress_count' => 1, 'is_completed' => false]
        );
        UserMission::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'mission_id' => $missions['memoria_blindada']->id],
            ['progress_count' => 1, 'is_completed' => false]
        );
        UserMission::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'mission_id' => $missions['constancia_semanal']->id],
            ['progress_count' => 5, 'is_completed' => true, 'completed_at' => now()->subDay()]
        );

        // Carlos spaced repetition due items so Modalidade 3 is immediately interactive!
        SpacedRepetitionItem::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'challenge_id' => $challenges['fatigue']->id],
            [
                'stage' => 'day_1',
                'ease_factor' => 2.10,
                'consecutive_correct' => 0,
                'error_count' => 1,
                'hesitation_flagged' => true,
                'next_review_at' => now()->subHours(4),
                'last_reviewed_at' => now()->subDays(2),
                'retained_day_7' => null,
                'retained_day_30' => null,
            ]
        );

        SpacedRepetitionItem::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'challenge_id' => $challenges['speed_slope']->id],
            [
                'stage' => 'day_7',
                'ease_factor' => 2.40,
                'consecutive_correct' => 1,
                'error_count' => 1,
                'hesitation_flagged' => false,
                'next_review_at' => now()->subHours(2),
                'last_reviewed_at' => now()->subDays(7),
                'retained_day_7' => true,
                'retained_day_30' => null,
            ]
        );

        SpacedRepetitionItem::query()->updateOrCreate(
            ['user_id' => $carlos->id, 'challenge_id' => $challenges['hop_dock']->id],
            [
                'stage' => 'day_30',
                'ease_factor' => 2.65,
                'consecutive_correct' => 2,
                'error_count' => 0,
                'hesitation_flagged' => false,
                'next_review_at' => now()->subMinutes(30),
                'last_reviewed_at' => now()->subDays(29),
                'retained_day_7' => true,
                'retained_day_30' => true,
            ]
        );

        // Realistic 30-day pilot cohort attempts so every KPI in Modalidade 5 is dynamically computed from real DB rows!
        $pilotUsers = collect($users)->reject(fn (User $u): bool => $u->ctr_code === 'CTR-30244')->values();

        foreach ($pilotUsers as $uIndex => $user) {
            foreach ($challengeList as $cIndex => $challenge) {
                if ($user->id === $carlos->id && $challenge->code === 'RTM-CHU-001') {
                    // Keep today's Bitrem in Rain challenge fresh for Carlos to play live!
                    continue;
                }

                $correctOption = $challenge->options()->where('is_correct', true)->first();
                $wrongOption = $challenge->options()->where('is_correct', false)->first();

                // Realistic higher error rates on Chuva, Fadiga & Carga on attempt #1, improving sharply on attempt #2!
                $isHardTopic = in_array($challenge->code, ['RTM-CHU-001', 'RTM-FAD-002', 'RISK-DOCA-001'], true);
                $firstAttemptCorrect = $isHardTopic
                    ? (($uIndex + $cIndex) % 3 !== 0)
                    : (($uIndex + $cIndex) % 5 !== 0);

                $firstDate = Carbon::now()->subDays(max(2, 26 - ($uIndex % 14) - $cIndex));

                ChallengeAttempt::query()->create([
                    'user_id' => $user->id,
                    'challenge_id' => $challenge->id,
                    'selected_option_id' => $challenge->modality === 'find_the_risk'
                        ? null
                        : ($firstAttemptCorrect ? $correctOption?->id : $wrongOption?->id),
                    'found_hotspot_ids' => $challenge->modality === 'find_the_risk'
                        ? $challenge->hotspots()->pluck('id')->take($firstAttemptCorrect ? 5 : 3)->values()->all()
                        : null,
                    'attempt_number' => 1,
                    'is_correct' => $firstAttemptCorrect,
                    'accuracy_score' => $firstAttemptCorrect ? 100.0 : 40.0,
                    'hesitation_seconds' => $firstAttemptCorrect ? 24 : 58,
                    'xp_earned' => $firstAttemptCorrect ? $challenge->xp_reward : 15,
                    'is_spaced_review' => false,
                    'review_stage' => 'initial',
                    'completed_at' => $firstDate,
                ]);

                // If attempt #1 failed, simulate learning evolution on attempt #2 (+7d retention check)
                if (! $firstAttemptCorrect) {
                    $retryCorrect = (($uIndex + $cIndex) % 7 !== 0);

                    ChallengeAttempt::query()->create([
                        'user_id' => $user->id,
                        'challenge_id' => $challenge->id,
                        'selected_option_id' => $challenge->modality === 'find_the_risk'
                            ? null
                            : ($retryCorrect ? $correctOption?->id : $wrongOption?->id),
                        'found_hotspot_ids' => $challenge->modality === 'find_the_risk'
                            ? $challenge->hotspots()->pluck('id')->values()->all()
                            : null,
                        'attempt_number' => 2,
                        'is_correct' => $retryCorrect,
                        'accuracy_score' => $retryCorrect ? 100.0 : 50.0,
                        'hesitation_seconds' => 29,
                        'xp_earned' => $retryCorrect ? (int) round($challenge->xp_reward * 0.7) : 10,
                        'is_spaced_review' => true,
                        'review_stage' => 'day_7',
                        'completed_at' => $firstDate->copy()->addDays(7),
                    ]);

                    if ($user->id !== $carlos->id) {
                        SpacedRepetitionItem::query()->updateOrCreate(
                            ['user_id' => $user->id, 'challenge_id' => $challenge->id],
                            [
                                'stage' => $retryCorrect ? 'day_30' : 'day_1',
                                'ease_factor' => $retryCorrect ? 2.50 : 1.90,
                                'consecutive_correct' => $retryCorrect ? 2 : 0,
                                'error_count' => 1,
                                'hesitation_flagged' => ! $retryCorrect,
                                'next_review_at' => now()->addDays($retryCorrect ? 12 : 1),
                                'last_reviewed_at' => $firstDate->copy()->addDays(7),
                                'retained_day_7' => $retryCorrect,
                                'retained_day_30' => $retryCorrect && ($uIndex % 4 !== 0),
                            ]
                        );
                    }
                } elseif ($user->id !== $carlos->id && $cIndex % 2 === 0) {
                    SpacedRepetitionItem::query()->updateOrCreate(
                        ['user_id' => $user->id, 'challenge_id' => $challenge->id],
                        [
                            'stage' => 'mastered',
                            'ease_factor' => 2.75,
                            'consecutive_correct' => 3,
                            'error_count' => 0,
                            'hesitation_flagged' => false,
                            'next_review_at' => now()->addDays(30),
                            'last_reviewed_at' => now()->subDays(2),
                            'retained_day_7' => true,
                            'retained_day_30' => ($uIndex % 6 !== 0),
                        ]
                    );
                }
            }

            if ($user->id !== $carlos->id) {
                UserMission::query()->updateOrCreate(
                    ['user_id' => $user->id, 'mission_id' => $missions['operacao_chuva']->id],
                    [
                        'progress_count' => $uIndex % 3 === 0 ? 3 : 2,
                        'is_completed' => $uIndex % 3 === 0,
                        'completed_at' => $uIndex % 3 === 0 ? now()->subDays(2) : null,
                    ]
                );
                UserMission::query()->updateOrCreate(
                    ['user_id' => $user->id, 'mission_id' => $missions['olho_clinico']->id],
                    [
                        'progress_count' => $uIndex % 2 === 0 ? 2 : 1,
                        'is_completed' => $uIndex % 2 === 0,
                        'completed_at' => $uIndex % 2 === 0 ? now()->subDay() : null,
                    ]
                );
            }
        }

        // Seed automatic DDS alerts for Leadership Panel
        DdsAlert::query()->updateOrCreate(
            [
                'unit_id' => $units['log_trf']->id,
                'safety_track_id' => $tracks['chuva']->id,
                'recommended_dds_topic' => 'DDS Prioritário: Limite Operacional do Bitrem em Chuva Forte (60 km/h) e Distância de 6s',
            ],
            [
                'job_role_id' => $roles['motorista_bitrem']->id,
                'severity' => 'critica',
                'error_rate_percent' => 34.80,
                'action_guidance' => 'Realizar DDS prático de 10 minutos no turno da manhã e noite com simulação de distância de frenagem em pista molhada. Reforçar que o jogo complementa e não substitui reciclagem prática.',
                'is_acknowledged' => false,
            ]
        );

        DdsAlert::query()->updateOrCreate(
            [
                'unit_id' => $units['log_trf']->id,
                'safety_track_id' => $tracks['fadiga']->id,
                'recommended_dds_topic' => 'DDS Turno Noite: Direito de Parada Segura (HOP) ao 1º Sinal de Fadiga',
            ],
            [
                'job_role_id' => $roles['motorista_bitrem']->id,
                'severity' => 'alta',
                'error_rate_percent' => 31.20,
                'action_guidance' => 'Alinhar com motoristas rodoviários os pontos homologados de parada na BR-050 e reforçar protocolo sem punição junto ao CCO.',
                'is_acknowledged' => false,
            ]
        );

        DdsAlert::query()->updateOrCreate(
            [
                'unit_id' => $units['cdd_udi']->id,
                'safety_track_id' => $tracks['carga']->id,
                'recommended_dds_topic' => 'DDS Pátio & Doca: Trava de Réguas de Retenção e Estabilidade de Paletes com Stretch',
            ],
            [
                'job_role_id' => $roles['ajudante_entrega']->id,
                'severity' => 'alta',
                'error_rate_percent' => 28.50,
                'action_guidance' => 'Demonstrar inspeção visual rápida das travas das baias e calços de doca antes do carregamento.',
                'is_acknowledged' => false,
            ]
        );
    }
}

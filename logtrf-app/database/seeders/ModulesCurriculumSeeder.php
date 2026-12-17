<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\ChallengeOption;
use App\Models\GameModule;
use App\Models\JobRole;
use App\Models\SafetyTrack;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModulesCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRoleHierarchy();

        $tracks = SafetyTrack::query()->get()->keyBy('code');
        $validator = User::query()->where('ctr_code', 'CTR-0002')->first();

        $modulesData = $this->modulesBlueprint();

        foreach ($modulesData as $modDef) {
            $module = GameModule::query()->updateOrCreate(
                ['code' => $modDef['code']],
                [
                    'order_index' => $modDef['order_index'],
                    'name' => $modDef['name'],
                    'short_name' => $modDef['short_name'],
                    'discipline_focus' => $modDef['discipline_focus'],
                    'description' => $modDef['description'],
                    'emoji' => $modDef['emoji'],
                    'scenery_type' => $modDef['scenery_type'],
                    'bg_top_hex' => $modDef['bg_top_hex'],
                    'bg_bottom_hex' => $modDef['bg_bottom_hex'],
                    'road_hex' => $modDef['road_hex'],
                    'accent_hex' => $modDef['accent_hex'],
                    'is_active' => true,
                ]
            );

            foreach ($modDef['levels'] as $levelIndex => $lvl) {
                $stageNumber = $levelIndex + 1;

                // Link existing flagship challenge when specified, or create the tailored discipline challenge
                if (! empty($lvl['existing_code'])) {
                    Challenge::query()
                        ->where('code', $lvl['existing_code'])
                        ->update([
                            'game_module_id' => $module->id,
                            'stage_number' => $stageNumber,
                            'stage_order' => 1,
                            'discipline_label' => $lvl['discipline'],
                        ]);

                    continue;
                }

                $track = $tracks[$lvl['track']] ?? $tracks->first();
                $code = sprintf('M%02d-L%02d', $modDef['order_index'], $stageNumber);

                $challenge = Challenge::query()->updateOrCreate(
                    ['code' => $code],
                    [
                        'safety_track_id' => $track->id,
                        'game_module_id' => $module->id,
                        'version' => 1,
                        'modality' => 'daily_scenario',
                        'stage_number' => $stageNumber,
                        'stage_order' => 1,
                        'discipline_label' => $lvl['discipline'],
                        'title' => $lvl['title'],
                        'scenario_context' => $lvl['context'],
                        'question_prompt' => $lvl['question'],
                        'media_type' => 'svg_scene',
                        'media_url' => $lvl['scene'] ?? 'bitrem_rain',
                        'difficulty' => $stageNumber >= 6 ? 'avancado' : ($stageNumber >= 3 ? 'intermediario' : 'basico'),
                        'xp_reward' => 45 + ($stageNumber * 5),
                        'estimated_seconds' => 45,
                        'rtm_hop_reference' => $lvl['reference'],
                        'technical_explanation' => $lvl['explanation'],
                        'hop_learning_note' => $lvl['hop_note'],
                        'is_daily_featured' => false,
                        'status' => 'validated',
                        'validated_by' => $validator?->id,
                        'validated_at' => now(),
                        'created_by' => $validator?->id,
                    ]
                );

                foreach ($lvl['options'] as $optIdx => [$key, $label, $isCorrect, $riskLevel, $cTitle, $cNarrative]) {
                    ChallengeOption::query()->updateOrCreate(
                        ['challenge_id' => $challenge->id, 'option_key' => $key],
                        [
                            'label' => $label,
                            'is_correct' => $isCorrect,
                            'risk_level' => $riskLevel,
                            'consequence_title' => $cTitle,
                            'consequence_narrative' => $cNarrative,
                            'consequence_animation' => $isCorrect ? 'safe_rain_braking' : 'aquaplaning_skid',
                            'sort_order' => $optIdx + 1,
                        ]
                    );
                }
            }
        }
    }

    private function seedRoleHierarchy(): void
    {
        $pilotUnit = Unit::query()->where('code', 'LOG-TRF')->first() ?? Unit::query()->first();
        $driverRole = JobRole::query()->where('slug', 'motorista-bitrem')->first() ?? JobRole::query()->first();
        $leadershipRole = JobRole::query()->where('slug', 'lideranca')->first() ?? JobRole::query()->first();

        $defaultPin = Hash::make('2412');

        // 1. Gestor Supremo padrão (CTR-0003 · PIN 2412) — aprova quem pode ser Gestor!
        $supreme = User::query()->updateOrCreate(
            ['ctr_code' => 'CTR-0003'],
            [
                'name' => 'Gestor Supremo LOG TRF',
                'email' => 'supremo.0003@uberlandiarefrescos.com.br',
                'cpf_last4' => '0003',
                'password' => $defaultPin,
                'pin_hash' => $defaultPin,
                'unit_id' => $pilotUnit?->id,
                'job_role_id' => $leadershipRole?->id,
                'shift' => 'administrativo',
                'xp_total' => 0,
                'level' => 1,
                'rank_title' => 'Gestor Supremo LOG TRF',
                'streak_days' => 0,
                'longest_streak' => 0,
                'is_admin' => true,
                'access_role' => 'supreme_manager',
                'is_active' => true,
                'has_completed_tutorial' => true,
                'avatar_initials' => 'GS',
            ]
        );

        // 2. Gestor padrão (CTR-0002 · PIN 2412) aprovado pelo Gestor Supremo
        User::query()->updateOrCreate(
            ['ctr_code' => 'CTR-0002'],
            [
                'name' => 'Gestor Padrão LOG TRF',
                'email' => 'gestor.0002@uberlandiarefrescos.com.br',
                'cpf_last4' => '0002',
                'password' => $defaultPin,
                'pin_hash' => $defaultPin,
                'unit_id' => $pilotUnit?->id,
                'job_role_id' => $leadershipRole?->id,
                'shift' => 'administrativo',
                'is_admin' => true,
                'access_role' => 'manager',
                'approved_by_user_id' => $supreme->id,
                'approved_at' => now(),
                'is_active' => true,
                'has_completed_tutorial' => true,
                'avatar_initials' => 'GP',
            ]
        );

        // 3. Motorista padrão (CTR-0001 · PIN 2412) — acesso exclusivo ao jogo
        User::query()->updateOrCreate(
            ['ctr_code' => 'CTR-0001'],
            [
                'name' => 'Motorista Padrão LOG TRF',
                'email' => 'motorista.0001@uberlandiarefrescos.com.br',
                'cpf_last4' => '0001',
                'password' => $defaultPin,
                'pin_hash' => $defaultPin,
                'unit_id' => $pilotUnit?->id,
                'job_role_id' => $driverRole?->id,
                'shift' => 'manha',
                'is_admin' => false,
                'access_role' => 'driver',
                'is_active' => true,
                'avatar_initials' => 'MP',
            ]
        );

        // 4. Desativa eventuais CTRs de demonstração antigas caso o banco não tenha sido recriado do zero
        User::query()
            ->whereIn('ctr_code', ['CTR-00001', 'CTR-90001'])
            ->update([
                'access_role' => 'driver',
                'is_admin' => false,
                'is_active' => false,
            ]);

        // 5. Todos os demais são estritamente Motoristas/Operação ('driver') até aprovação pelo Supremo
        User::query()
            ->whereNotIn('ctr_code', ['CTR-0002', 'CTR-0003'])
            ->where('access_role', '!=', 'manager')
            ->update([
                'access_role' => 'driver',
                'is_admin' => false,
            ]);
    }

    /**
     * 10 Distinct Modules × 7 Discipline Levels each = 70 Practical Safety & Trucker-Convention Levels.
     *
     * @return array<int, array<string, mixed>>
     */
    private function modulesBlueprint(): array
    {
        return [
            // MÓDULO 1 — CHUVA, NEBLINA E PISTA MOLHADA
            [
                'code' => 'MOD-01',
                'order_index' => 1,
                'name' => 'Módulo 1 · Chuva, Neblina e Pista Molhada',
                'short_name' => 'Chuva & Clima',
                'discipline_focus' => 'Condução em pista molhada, aquaplanagem, distância de 6s e neblina',
                'description' => 'Domine o controle do caminhão e Bitrem em condições climáticas adversas segundo o RTM.',
                'emoji' => '🌧️',
                'scenery_type' => 'rain_highway',
                'bg_top_hex' => '#D8F1FE',
                'bg_bottom_hex' => '#A7F3D0',
                'road_hex' => '#1E293B',
                'accent_hex' => '#0284C7',
                'levels' => [
                    ['discipline' => 'Limite na Chuva', 'existing_code' => 'RTM-CHU-001'],
                    ['discipline' => 'Regra dos 6s', 'existing_code' => 'RTM-CHU-002'],
                    ['discipline' => 'Temporal Severo', 'existing_code' => 'RTM-CHU-003'],
                    [
                        'discipline' => 'Aquaplanagem',
                        'track' => 'CHU',
                        'scene' => 'bitrem_rain',
                        'title' => 'Sensação de Volante Leve em Poça d’Água',
                        'context' => 'Ao passar por um acúmulo de água na rodovia com o Bitrem, você sente o volante ficar repentinamente leve (início de aquaplanagem).',
                        'question' => 'Qual é a manobra defensiva correta nesse exato segundo?',
                        'reference' => 'RTM & Direção Defensiva — Controle de Aquaplanagem em Veículos Pesados',
                        'explanation' => 'Nunca pise bruscamente no freio nem esterce o volante durante aquaplanagem. Tire o pé do acelerador suavemente e mantenha o volante firme na linha reta até os pneus recuperarem o contato com o asfalto.',
                        'hop_note' => 'Antecipar poças reduzindo antes evita o efeito L (jackknife) e mantém a composição sob domínio.',
                        'options' => [
                            ['A', 'Pisar forte no freio e virar o volante para o acostamento', false, 'critical', 'Efeito L (Jackknife) Iminente', 'Frenagem brusca com pneus flutuando trava as rodas e faz o semirreboque atravessar a pista.'],
                            ['B', 'Tirar o pé do acelerador suavemente, segurar o volante firme em linha reta e não frear bruscamente', true, 'safe', 'Aderência Recuperada com Segurança!', 'Desacelerar sem travar as rodas permite que os sulcos dos pneus drenem a água e retomem tração.'],
                            ['C', 'Acelerar mais forte para atravessar a poça rapidamente', false, 'critical', 'Perda Total de Controle', 'Aumentar velocidade eleva ainda mais a camada de água sob os pneus.'],
                        ],
                    ],
                    [
                        'discipline' => 'Neblina Densa',
                        'track' => 'CHU',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Banco de Neblina na Madrugada',
                        'context' => 'Ao cruzar um trecho de baixada próximo a rios na BR-050, um banco de neblina espesso reduz a visão para menos de 30 metros.',
                        'question' => 'Qual combinação de luzes e condução segue as normas de estrada para neblina?',
                        'reference' => 'CTB & RTM — Condução sob Neblina ou Cerração Densa',
                        'explanation' => 'Use sempre farol baixo e farol de neblina (nunca farol alto, que cria uma parede branca refletida). Jamais ligue pisca-alerta em movimento e use as faixas pintadas no solo como referência visual.',
                        'hop_note' => 'Se a neblina zerar a visão, busque um posto ou recuo seguro fora da pista — nunca pare na faixa de rolamento.',
                        'options' => [
                            ['A', 'Ligar o farol alto e o pisca-alerta rodando devagar', false, 'critical', 'Parede Branca e Confusão Visual', 'O farol alto reflete na neblina cegando você, e o pisca-alerta faz quem vem atrás achar que você está parado.'],
                            ['B', 'Reduzir a velocidade, manter farol baixo/neblina acesos e guiar-se pelas faixas da pista', true, 'safe', 'Visibilidade Otimizada na Cerração!', 'Farol baixo ilumina o asfalto sem ofuscar e mantém sua posição clara para outros veículos.'],
                            ['C', 'Desligar os faróis para enxergar as lanternas dos carros à frente', false, 'critical', 'Caminhão Invisível na Rodovia', 'Rodar sem luzes na neblina provoca colisões frontais e traseiras gravíssimas.'],
                        ],
                    ],
                    [
                        'discipline' => 'Spray de Carretas',
                        'track' => 'CHU',
                        'scene' => 'bitrem_rain',
                        'title' => 'Cortina d’Água (Spray) ao Cruzar Veículos Pesados',
                        'context' => 'Sob chuva, outro caminhão pesado se aproxima em sentido contrário lançando uma grande cortina de água sobre seu para-brisa.',
                        'question' => 'Qual preparação preventiva o caminhoneiro experiente faz segundos antes do cruzamento?',
                        'reference' => 'Convenção de Estrada & Direção Defensiva — Cortina d’Água',
                        'explanation' => 'Antes do impacto do spray, aumente a velocidade do limpador de para-brisa, firme as duas mãos no volante, mantenha-se bem alinhado à direita da faixa e evite frear no susto.',
                        'hop_note' => 'Antecipar a perda momentânea de 2 segundos de visão evita desvios involuntários para a contramão.',
                        'options' => [
                            ['A', 'Acionar o limpador no máximo antes do cruzamento, segurar firme o volante e manter trajetória estável', true, 'safe', 'Antecipação de Profissional!', 'Você neutraliza o efeito surpresa do spray e mantém o Bitrem 100% na sua faixa.'],
                            ['B', 'Puxar o caminhão para o acostamento toda vez que cruzar outra carreta', false, 'caution', 'Desnível de Acostamento Perigoso', 'Sair para o acostamento molhado pode puxar o conjunto para a valeta.'],
                            ['C', 'Frear forte no exato momento em que a água bate no vidro', false, 'critical', 'Risco de Colisão Traseira e Derrapagem', 'Frenagens de susto em piso molhado causam perda de estabilidade.'],
                        ],
                    ],
                    [
                        'discipline' => 'Primeira Chuva',
                        'track' => 'CHU',
                        'scene' => 'bitrem_rain',
                        'title' => 'Os Primeiros 15 Minutos de Chuva (Asfalto Ensaboado)',
                        'context' => 'Após semanas de tempo seco em Uberlândia, começa uma garoa fina sobre o asfalto quente da avenida.',
                        'question' => 'Por que os primeiros minutos de garoa costumam ser MAIS escorregadios que uma chuva prolongada?',
                        'reference' => 'Física da Direção Defensiva — Mistura de Óleo, Poeira e Água',
                        'explanation' => 'A primeira água mistura-se com óleo, fuligem e borracha acumulados no asfalto seco, formando uma película semelhante a sabão antes que a chuva forte lave a pista.',
                        'hop_note' => 'Garoa inicial engana: reduza a velocidade e antecipe frenagens já nas primeiras gotas!',
                        'options' => [
                            ['A', 'Garoa fina não altera a aderência, só chuva forte exige redução', false, 'critical', 'Falsa Confiança em Piso Ensaboado', 'Muitos sinistros acontecem justamente na garoa leve por excesso de confiança.'],
                            ['B', 'A água inicial mistura-se ao óleo e poeira do asfalto criando uma película altamente escorregadia', true, 'safe', 'Percepção Técnica Impecável!', 'Reduzir logo nas primeiras gotas evita derrapagens em curvas, rotatórias e frenagens urbanas.'],
                            ['C', 'Apenas pneus novos escorregam na garoa inicial', false, 'caution', 'Conceito Incorreto', 'Todos os veículos perdem aderência sobre a película de óleo e água.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 2 — RESPEITO AOS VEÍCULOS MENORES E CONVIVÊNCIA URBANA
            [
                'code' => 'MOD-02',
                'order_index' => 2,
                'name' => 'Módulo 2 · Respeito aos Veículos Menores e Convivência',
                'short_name' => 'Veículos Menores',
                'discipline_focus' => 'O maior protege o menor: carros pequenos, motos, ciclistas e pedestres',
                'description' => 'Normas de ouro de gentileza, preferência defensiva e proteção aos usuários mais vulneráveis da via.',
                'emoji' => '🚗',
                'scenery_type' => 'urban_avenue',
                'bg_top_hex' => '#E0E7FF',
                'bg_bottom_hex' => '#CBD5E1',
                'road_hex' => '#334155',
                'accent_hex' => '#4F46E5',
                'levels' => [
                    [
                        'discipline' => 'Maior Protege Menor',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Prioridade Defensiva para Carros Menores em Fusão de Faixa',
                        'context' => 'Em uma avenida movimentada, um carro popular tenta entrar na sua faixa em um estreitamento de pista, mesmo sem estar claramente na preferência.',
                        'question' => 'Qual atitude reflete a norma de ouro Coca-Cola e a ética do caminhoneiro profissional?',
                        'reference' => 'CTB Art. 29 §2º & Cultura Coca-Cola — O Veículo Maior Sempre Protege o Menor',
                        'explanation' => 'Mesmo quando a lei lhe daria preferência, na direção defensiva você cede o direito para salvar vidas. Um toque leve de um caminhão de 15 toneladas pode ser fatal para um carro pequeno.',
                        'hop_note' => 'Cortesia no trânsito reduz estresse, evita fechadas e fortalece o respeito pela marca Coca-Cola nas ruas.',
                        'options' => [
                            ['A', 'Acelerar para fechar o espaço e mostrar que a preferência é do caminhão', false, 'critical', 'Disputa Perigosa de Espaço', 'Forçar passagem contra um veículo menor cria risco imediato de esmagamento lateral.'],
                            ['B', 'Reduzir suavemente, ceder o espaço e permitir a entrada segura do carro menor', true, 'safe', 'Condutor Profissional e Gentil!', 'Você aplicou a regra de ouro: abrir mão da preferência evita sinistros e protege vidas.'],
                            ['C', 'Manter velocidade e buzinar continuamente até o carro desistir', false, 'caution', 'Aumento de Tensão e Risco de Susto', 'Assustar o outro motorista pode levá-lo a uma manobra brusca na frente do caminhão.'],
                        ],
                    ],
                    [
                        'discipline' => 'Efeito Vácuo Motos',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Distância Lateral e Deslocamento de Ar em Motociclistas',
                        'context' => 'Você se aproxima de uma motocicleta rodando próxima à direita na rodovia ou anel viário.',
                        'question' => 'Por que passar rente a motos e carros leves em velocidade elevada é um risco crítico?',
                        'reference' => 'Física Rodoviária & Convenção de Estrada — Efeito Vácuo (Turbulência Lateral)',
                        'explanation' => 'Um caminhão em velocidade gera forte deslocamento de ar e sucção lateral (vácuo) capaz de desequilibrar motociclistas e puxar carros pequenos para baixo da carreta. Sempre dê ampla folga lateral ou mude totalmente de faixa.',
                        'hop_note' => 'Respeitar a folga lateral transforma você em um verdadeiro guardião de quem anda sobre duas rodas.',
                        'options' => [
                            ['A', 'Mudar completamente de faixa (ou reduzir e dar ampla distância lateral) para evitar o efeito vácuo na moto', true, 'safe', 'Proteção Total ao Motociclista!', 'Dar espaço lateral elimina a turbulência aerodinâmica e protege o motociclista de quedas.'],
                            ['B', 'Passar a 40 cm da moto mantendo 80 km/h porque ela ocupa pouco espaço', false, 'critical', 'Risco Grave de Sucção e Queda', 'A rajada de ar lateral pode jogar o motociclista para o acostamento ou sob as rodas traseiras.'],
                            ['C', 'Dar um toque forte na buzina a ar bem ao lado da moto', false, 'critical', 'Susto em Duas Rodas Causa Queda', 'Buzina a ar próxima assusta e faz o motociclista perder o equilíbrio.'],
                        ],
                    ],
                    [
                        'discipline' => 'Ciclistas 1,5m',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Ultrapassagem de Ciclistas no Perímetro Urbano',
                        'context' => 'Em rua estreita de bairro durante entregas, um ciclista pedala à frente no bordo direito da pista.',
                        'question' => 'Como proceder com máxima segurança antes de ultrapassar o ciclista?',
                        'reference' => 'CTB Art. 201 & 5 Regras de Ouro — Distância Mínima de 1,5m e Redução de Velocidade',
                        'explanation' => 'É obrigatório reduzir a velocidade e guardar distância lateral mínima de 1,5 metro ao ultrapassar bicicletas. Se a rua for estreita e vier carro no sentido contrário, aguarde atrás com paciência até haver espaço seguro.',
                        'hop_note' => '15 segundos de paciência atrás de uma bicicleta preservam uma vida inteira.',
                        'options' => [
                            ['A', 'Aguardar espaço seguro, reduzir a velocidade e ultrapassar mantendo no mínimo 1,5 metro de folga', true, 'safe', 'Convivência Exemplar na Cidade!', 'Você garantiu a proteção do ciclista contra desequilíbrios por buracos ou vento.'],
                            ['B', 'Passar tirando fino devagar para o ciclista encostar no meio-fio', false, 'critical', 'Risco de Atropelamento', 'Qualquer buraco ou tampa de bueiro pode fazer o ciclista desviar para o lado do caminhão.'],
                            ['C', 'Acelerar na contramão mesmo sem visão da esquina à frente', false, 'critical', 'Risco de Colisão Frontal', 'Nunca invada contramão sem visibilidade completa.'],
                        ],
                    ],
                    [
                        'discipline' => 'Conversão Aberta',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Cuidado com Motos na Direita ao Fazer Curva Fechada',
                        'context' => 'Você precisa virar à direita em uma esquina urbana e precisa abrir um pouco o caminhão à esquerda para o eixo traseiro não subir na calçada.',
                        'question' => 'Qual risco oculto exige checagem dupla nos retrovisores antes de fechar a curva?',
                        'reference' => 'RTM Urbano — "Esmagamento em Curva à Direita" (Ponto Cego Lateral)',
                        'explanation' => 'Ao abrir à esquerda para virar à direita, motociclistas e ciclistas frequentemente tentam passar pelo espaço que se abriu à direita e ficam exatamente no ponto cego quando o baú fecha a curva.',
                        'hop_note' => 'Seta ligada com muita antecedência + checagem do retrovisor auxiliar convexo salvam vidas em esquinas.',
                        'options' => [
                            ['A', 'Sinalizar bem antes, conferir espelhos plano e convexo à direita e avançar bem devagar', true, 'safe', 'Esquina Segura Sem Ponto Cego!', 'Checar o lado direito passo a passo impede que motos ou pedestres fiquem presos no arraste do caminhão.'],
                            ['B', 'Virar rápido antes que alguma moto tente entrar pela direita', false, 'critical', 'Alto Risco de Colisão Lateral', 'Acelerar a conversão elimina o tempo de reação de quem já está no ponto cego.'],
                            ['C', 'Confiar apenas que a seta acesa impede motos de passarem pela direita', false, 'caution', 'Barreira Insuficiente', 'Nunca pressuponha que o outro viu sua seta; confirme visualmente nos espelhos.'],
                        ],
                    ],
                    ['discipline' => '7 Dúvidas', 'existing_code' => 'DIS-CEL-004'],
                    [
                        'discipline' => 'Faixa de Pedestres',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Parada em Faixa de Pedestres em Avenida de Duas Faixas',
                        'context' => 'O carro da faixa ao lado para repentinamente antes de uma faixa de pedestres sem semáforo.',
                        'question' => 'Qual atitude defensiva imediata você deve tomar?',
                        'reference' => 'Direção Defensiva — Regra da "Cortina de Visão" em Faixas de Pedestres',
                        'explanation' => 'Quando um veículo para antes da faixa ao seu lado, ele pode estar escondendo uma criança ou idoso atravessando. Reduza e pare antes da faixa — nunca ultrapasse um veículo parado junto à faixa.',
                        'hop_note' => 'Antecipar o que você ainda não vê atrás do carro ao lado é a essência da direção defensiva.',
                        'options' => [
                            ['A', 'Aproveitar que sua faixa está livre e passar em velocidade normal', false, 'critical', 'Risco Altíssimo de Atropelamento', 'O pedestre só aparecerá a 2 metros do para-choque, sem tempo físico de frenagem.'],
                            ['B', 'Reduzir imediatamente e parar antes da faixa até confirmar que não há pedestres atravessando', true, 'safe', 'Vida Protegida na Faixa!', 'Parar preventivamente elimina o risco da cortina visual causada pelo carro vizinho.'],
                            ['C', 'Buzinar e passar a 40 km/h para avisar possíveis pedestres', false, 'critical', 'Buzina Não Para o Caminhão', 'O pedestre pode se assustar e congelar no meio da faixa.'],
                        ],
                    ],
                    [
                        'discipline' => 'Áreas Escolares',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Horário de Saída Escolar na Rota de Entregas',
                        'context' => 'Sua rota passa em frente a uma escola às 11h30 com grande fluxo de crianças, pais e vans estacionadas em fila dupla.',
                        'question' => 'Qual postura operacional garante zero incidentes nessa travessia?',
                        'reference' => 'RTM Urbano — Zonas Escolares e Velocidade Reduzida (≤ 30 km/h)',
                        'explanation' => 'Crianças têm comportamento imprevisível e baixa estatura (facilmente ocultas na frente alta do caminhão). Reduza para ≤ 30 km/h, pé próximo ao freio, atenção total aos espaços entre carros estacionados.',
                        'hop_note' => 'Em frente a escolas e hospitais, toda atenção é pouca — velocidade baixa é a melhor barreira.',
                        'options' => [
                            ['A', 'Reduzir abaixo de 30 km/h, manter o pé pronto sobre o freio e observar vãos entre carros parados', true, 'safe', 'Trânsito Humanizado e Seguro!', 'Velocidade baixa e foco máximo garantem parada instantânea diante de qualquer imprevisto.'],
                            ['B', 'Manter 50 km/h pois o limite geral da avenida permite', false, 'critical', 'Velocidade Incompatível com Zona Escolar', 'A 50 km/h, a distância de parada de um caminhão carregado é longa demais para crianças correndo.'],
                            ['C', 'Conferir a nota fiscal da próxima entrega enquanto passa devagar', false, 'critical', 'Distração Crítica em Zona Vulnerável', 'Olhos 100% na rua — jamais desvie atenção em áreas escolares.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 3 — SERRAS, DECLIVES, ACLIVES E CONVENÇÕES DE ULTRAPASSAGEM
            [
                'code' => 'MOD-03',
                'order_index' => 3,
                'name' => 'Módulo 3 · Serras, Declives e Ultrapassagens Seguras',
                'short_name' => 'Serras & Declives',
                'discipline_focus' => 'Freio motor, fading, ultrapassagem em declives/aclives e caixa de brita',
                'description' => 'Técnicas essenciais de física veicular pesada e normas práticas de estrada que vão além da placa.',
                'emoji' => '⛰️',
                'scenery_type' => 'mountain_serra',
                'bg_top_hex' => '#FEF3C7',
                'bg_bottom_hex' => '#FDE68A',
                'road_hex' => '#292524',
                'accent_hex' => '#D97706',
                'levels' => [
                    ['discipline' => 'Freio Motor Serra', 'existing_code' => 'RTM-VEL-004'],
                    [
                        'discipline' => 'Ultrapassar Declive',
                        'track' => 'VEL',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Faixa Tracejada em Declive — Ultrapassar ou Segurar?',
                        'context' => 'A pintura da pista permite ultrapassagem (faixa tracejada), mas você está em um declive longo com Bitrem carregado atrás de um veículo mais lento.',
                        'question' => 'Qual norma prática de caminhoneiros experientes e do RTM vale mesmo quando a faixa permite?',
                        'reference' => 'Norma Prática de Estrada & RTM — Ultrapassagem em Declives com Carga Pesada',
                        'explanation' => 'Mesmo com faixa tracejada, ultrapassar em declive com caminhão carregado exige embalar o conjunto, elevando drasticamente a energia cinética e sobrecarregando freios na curva seguinte ou se surgir veículo no sentido oposto. Segure a posição até um trecho plano e seguro.',
                        'hop_note' => 'A lei autoriza o mínimo, mas a segurança profissional avalia peso, inclinação, freio e margem de erro!',
                        'options' => [
                            ['A', 'Embalar na descida para ultrapassar logo aproveitando a faixa tracejada', false, 'critical', 'Embalo Perigoso e Sobrecarga de Freios', 'Ganhar velocidade no declive aumenta o risco de superaquecimento dos freios e impede abortar a manobra.'],
                            ['B', 'Avaliar a inclinação e o peso da carga: evitar ultrapassar em declive mesmo com faixa tracejada, aguardando trecho plano e seguro', true, 'safe', 'Sabedoria de Estrada & RTM!', 'Você colocou a física do caminhão acima da pressa, preservando freios e controle total.'],
                            ['C', 'Colar na traseira do veículo da frente para forçá-lo a acelerar na descida', false, 'critical', 'Risco de Engavetamento em Declive', 'Sem distância de seguimento na descida, qualquer redução do veículo à frente causa colisão.'],
                        ],
                    ],
                    [
                        'discipline' => 'Mesma Marcha',
                        'track' => 'VEL',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Regra de Ouro das Serras: "Desça na Mesma Marcha que Subiu"',
                        'context' => 'Você inicia uma descida de serra longa e íngreme (ex: Serra do Espinhaço / trecho sinuoso) com carga completa de bebidas.',
                        'question' => 'Como o caminhoneiro experiente deve usar o pedal de freio em conjunto com o freio motor?',
                        'reference' => 'Convenção Clássica de Caminhoneiros — Marcha Reduzida + Frenagem Intermitente',
                        'explanation' => 'Engate marcha reduzida ANTES da descida para o freio motor segurar o peso. Se precisar complementar com o freio de serviço, faça toques curtos e firmes (intermitentes) para baixar ~10 km/h e solte o pedal, permitindo que lonas/tambores resfriem.',
                        'hop_note' => 'Pé descansando continuamente no pedal "frita" as lonas e causa perda súbita de freio (fading).',
                        'options' => [
                            ['A', 'Usar marcha reduzida + freio motor e, se necessário, toques curtos e firmes no freio deixando resfriar', true, 'safe', 'Técnica de Serra 10/10!', 'Frenagem intermitente preserva a temperatura das lonas e mantém o sistema pronto para emergências.'],
                            ['B', 'Manter pressão leve e constante no pedal de freio do início ao fim da serra', false, 'critical', 'Superaquecimento Garantido (Fading)', 'Atrito contínuo vitrifica as lonas e zera a capacidade de frenagem no meio da descida.'],
                            ['C', 'Trocar para marcha reduzida somente quando o caminhão já passar de 90 km/h', false, 'critical', 'Impossibilidade de Engate (Arranhar Caixa)', 'Em alta velocidade na descida, a marcha reduzida pode não engatar, deixando o caminhão solto.'],
                        ],
                    ],
                    [
                        'discipline' => 'Sinalização Seta',
                        'track' => 'RTM',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Convenção da Seta na Rodovia — Posso Confiar Cegamente?',
                        'context' => 'Um caminhão à sua frente em pista simples aciona a seta para a direita indicando que a pista estaria livre para você ultrapassar.',
                        'question' => 'Como um condutor profissional interpreta e age diante dessa convenção da estrada?',
                        'reference' => 'Convenções de Caminhoneiros & Direção Defensiva — Verificação Própria Obrigatória',
                        'explanation' => 'A seta à direita é uma cortesia tradicional indicando "pista livre", enquanto à esquerda indica "não venha/perigo". Porém, o motorista da frente pode não ter visto uma moto ou entrada lateral — a confirmação visual é SEMPRE 100% responsabilidade de quem ultrapassa!',
                        'hop_note' => 'Agradeça a gentileza, mas nunca inicie uma ultrapassagem sem ver com seus próprios olhos a pista livre.',
                        'options' => [
                            ['A', 'Jogar imediatamente para a contramão confiando totalmente na seta do colega da frente', false, 'critical', 'Risco de Colisão Frontal por Erro de Terceiro', 'O colega pode estar apenas sinalizando entrada em um retorno à direita ou não viu um carro baixo vindo.'],
                            ['B', 'Entender como sinal de cortesia, mas só iniciar a ultrapassagem após confirmar visualmente a pista livre e segura', true, 'safe', 'Cortesia com Responsabilidade Total!', 'Você respeita a cultura da estrada sem abrir mão da verificação visual obrigatória.'],
                            ['C', 'Ultrapassar pelo acostamento direito para não invadir a contramão', false, 'critical', 'Infração Gravíssima e Perigo de Atropelamento', 'Acostamento jamais é faixa de ultrapassagem.'],
                        ],
                    ],
                    ['discipline' => 'Centro Gravidade', 'existing_code' => 'RTM-VEL-005'],
                    [
                        'discipline' => 'Área de Escape',
                        'track' => 'VEL',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Falha Crítica de Freios e Uso da Caixa de Brita (Área de Escape)',
                        'context' => 'Em uma descida de serra, o painel acusa perda súbita de pressão pneumática dos freios e há uma Área de Escape (caixa de brita) sinalizada a 500 metros.',
                        'question' => 'Qual decisão salva vidas diante de uma falha irreversível de frenagem?',
                        'reference' => 'Procedimento de Emergência em Serras — Uso Imediato da Área de Escape',
                        'explanation' => 'Não hesite por medo de danificar o caminhão ou atrasar a carga: a Área de Escape (caixa de cinasita/brita) foi projetada para absorver a energia do caminhão sem tombar e salvar sua vida e a de dezenas de pessoas adiante.',
                        'hop_note' => 'Na Coca-Cola / Uberlândia Refrescos, sua vida vale infinitamente mais do que qualquer carga ou veículo.',
                        'options' => [
                            ['A', 'Entrar imediatamente alinhado na Área de Escape com pisca-alerta ligado para parar o conjunto com segurança', true, 'safe', 'Decisão que Salva Vidas!', 'A caixa de brita desacelera o Bitrem de forma controlada e evita tragédias no pé da serra.'],
                            ['B', 'Evitar a caixa de brita para não danificar o para-choque e tentar ir até o final da serra buzinando', false, 'critical', 'Risco Catastrófico de Engavetamento', 'Sem pressão de freio, a velocidade só aumenta até o impacto inevitável.'],
                            ['C', 'Desligar a chave de ignição em movimento para tentar frear o motor', false, 'critical', 'Trava de Direção e Perda de Assistência', 'Desligar a ignição trava a direção hidráulica e elimina o freio motor.'],
                        ],
                    ],
                    [
                        'discipline' => 'Aclives & Faixa Lenta',
                        'track' => 'VEL',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Subida Pesada em Terceira Faixa e "Ultrapassagem Tartaruga"',
                        'context' => 'Em uma subida longa com terceira faixa, outro caminhão pesado sobe a 40 km/h e seu caminhão consegue subir no máximo a 43 km/h.',
                        'question' => 'Qual é a decisão mais segura e produtiva para o fluxo da rodovia?',
                        'reference' => 'Boas Práticas Rodoviárias & RTM — Evitar Bloqueio de Faixa em Aclives',
                        'explanation' => 'Iniciar uma "ultrapassagem tartaruga" com apenas 3 km/h de diferença bloqueia a faixa da esquerda por quilômetros, gera filas perigosas e provoca manobras desesperadas de carros menores pelo acostamento. Mantenha-se à direita com boa distância até o topo.',
                        'hop_note' => 'Pensar no fluxo coletivo da rodovia reduz impaciência e sinistros ao seu redor.',
                        'options' => [
                            ['A', 'Permanecer na faixa da direita com distância segura até o fim do aclive, evitando travar a faixa rápida', true, 'safe', 'Visão Sistêmica de Rodovia!', 'Você mantém o trânsito fluindo seguro e evita que carros menores façam loucuras atrás do seu conjunto.'],
                            ['B', 'Puxar para a esquerda e levar 3 minutos lado a lado até passar o outro caminhão', false, 'caution', 'Bloqueio de Fluxo e Risco de Colisão', 'Travar a rodovia no aclive gera engavetamentos na fila atrás dos caminhões.'],
                            ['C', 'Acelerar colado a 2 metros da traseira do caminhão lento para aproveitar o vácuo', false, 'critical', 'Zero Margem de Frenagem', 'Se o caminhão à frente perder marcha ou engasgar, a colisão é instantânea.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 4 — INSPEÇÃO 360° E MANUTENÇÃO PREVENTIVA (RTM)
            [
                'code' => 'MOD-04',
                'order_index' => 4,
                'name' => 'Módulo 4 · Inspeção 360° e Checklist Pré-Viagem',
                'short_name' => 'Inspeção 360°',
                'discipline_focus' => 'Pneus TWI, freios pneumáticos, quinta roda, luzes e bloqueio preventivo',
                'description' => 'Transforme a volta 360° em uma barreira real contra falhas mecânicas em rota.',
                'emoji' => '🛠️',
                'scenery_type' => 'logistics_yard',
                'bg_top_hex' => '#E2E8F0',
                'bg_bottom_hex' => '#94A3B8',
                'road_hex' => '#1E293B',
                'accent_hex' => '#059669',
                'levels' => [
                    ['discipline' => 'Checklist 360°', 'existing_code' => 'RISK-INS-002'],
                    [
                        'discipline' => 'Pneus & TWI',
                        'track' => 'INS',
                        'scene' => 'bitrem_rain',
                        'title' => 'Sulco Mínimo (TWI) e Verificação de Bolhas nos Pneus',
                        'context' => 'Na inspeção matinal antes de sair do CDD, você nota um pneu dianteiro com desgaste irregular tocando o indicador TWI (1,6 mm) e uma pequena bolha lateral.',
                        'question' => 'Qual ação RTM é obrigatória diante desse achado?',
                        'reference' => 'RTM Inspeção Pré-Viagem — Pneus como Item Vermelho de Bloqueio',
                        'explanation' => 'Pneu dianteiro com bolha ou abaixo do TWI tem alto risco de estouro súbito (com perda imediata de direção) e aquaplanagem. É item de bloqueio imediato para manutenção antes da saída.',
                        'hop_note' => 'Bloquear um veículo fora de padrão antes da viagem é atitude elogiada pela liderança de segurança.',
                        'options' => [
                            ['A', 'Bloquear o veículo no checklist e acionar a manutenção para substituição antes de sair', true, 'safe', 'Barreira Preventiva Acionada!', 'Você evitou um estouro de pneu dianteiro na rodovia protegendo sua vida e a operação.'],
                            ['B', 'Rodar hoje devagar e avisar a oficina apenas no fim da semana', false, 'critical', 'Risco Iminente de Estouro Direcional', 'Bolha lateral rompe subitamente sob aquecimento em rodovia.'],
                            ['C', 'Apenas calibrar com menos ar para diminuir a pressão na bolha', false, 'critical', 'Agrava Superaquecimento', 'Pneu murcho dobra a temperatura da carcaça e acelera o estouro.'],
                        ],
                    ],
                    [
                        'discipline' => 'Freio Pneumático',
                        'track' => 'INS',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Teste de Pressão de Ar e Drenagem dos Balões de Freio',
                        'context' => 'Ao dar partida no caminhão pela manhã, você ouve um chiado contínuo de vazamento de ar próximo à cuíca traseira e o manômetro demora a atingir a faixa verde.',
                        'question' => 'O que esse sinal indica no sistema de freios pneumáticos?',
                        'reference' => 'RTM Manutenção Preventiva — Integridade do Circuito Pneumático',
                        'explanation' => 'Vazamento de ar compromete a recarga dos reservatórios e pode acionar subitamente o freio de emergência em movimento ou deixar o veículo sem eficiência de frenagem. Nunca saia com vazamento audível de ar.',
                        'hop_note' => 'Ouvir o caminhão antes de arrancar detecta falhas que ainda não acenderam no painel.',
                        'options' => [
                            ['A', 'Não movimentar o veículo para rota e acionar manutenção para reparar o vazamento pneumático', true, 'safe', 'Sistema de Freios 100% Verificado!', 'Aguardar a pressão nominal sem vazamentos garante resposta imediata em qualquer frenagem.'],
                            ['B', 'Acelerar bastante na saída para o compressor compensar o vazamento', false, 'critical', 'Falha Crítica em Trânsito', 'Em descidas com uso frequente do freio, a pressão cairá a zero rapidamente.'],
                            ['C', 'Ignorar se o pedal ainda parecer firme no pátio', false, 'critical', 'Falsa Sensação de Segurança', 'No pátio em baixa velocidade a falha se esconde, mas aparece na primeira frenagem forte.'],
                        ],
                    ],
                    [
                        'discipline' => 'Quinta Roda',
                        'track' => 'INS',
                        'scene' => 'bitrem_rain',
                        'title' => 'Teste de Tração e Conferência Visual da Quinta Roda',
                        'context' => 'Você acabou de engatar o cavalo mecânico no semirreboque carregado no pátio do LOG TRF.',
                        'question' => 'Qual procedimento garante que o pino-rei está realmente travado antes de ir para a rodovia?',
                        'reference' => 'RTM Operação de Bitrem — Dupla Checagem de Acoplamento',
                        'explanation' => 'Sempre desça da cabine para verificar visualmente se a alavanca/trava da quinta roda fechou totalmente (sem folga entre prato e mesa) e realize o teste leve de tração com o freio do reboque acionado.',
                        'hop_note' => 'O desengate de carreta em via pública é sempre evitável com 30 segundos de inspeção visual + teste de tração.',
                        'options' => [
                            ['A', 'Conferir visualmente a trava da quinta roda/pino-rei + mangueiras e fazer o teste leve de tração', true, 'safe', 'Acoplamento 100% Seguro!', 'Dupla verificação elimina completamente o risco de desengate acidental na estrada.'],
                            ['B', 'Apenas ouvir o estalo do engate de dentro da cabine e já seguir viagem', false, 'critical', 'Risco de Falso Engate', 'Gelo de graxa ou pino mal alinhado pode produzir som de engate sem travar a mandíbula.'],
                            ['C', 'Fazer o teste dando uma arrancada forte na saída do portão', false, 'critical', 'Manobra Destrutiva e Perigosa', 'Arrancada forte pode derrubar a carreta já na saída da portaria.'],
                        ],
                    ],
                    [
                        'discipline' => 'Iluminação & Faixas',
                        'track' => 'INS',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Lanternas Traseiras e Faixas Refletivas Limpas',
                        'context' => 'Após rodar sob chuva e barro, as lanternas traseiras e faixas refletivas do baú estão cobertas de lama antes do trecho noturno.',
                        'question' => 'Por que limpar lanternas e faixas refletivas é uma barreira vital de segurança?',
                        'reference' => 'Resolução CONTRAN & RTM — Ser Visto à Noite e sob Chuva',
                        'explanation' => 'Faixas refletivas limpas permitem que um carro vindo atrás identifique o contorno do caminhão a mais de 200 metros de distância à noite, prevenindo colisões traseiras fatais.',
                        'hop_note' => 'Ver e ser visto são os dois pilares da condução noturna segura.',
                        'options' => [
                            ['A', 'Limpar lanternas e faixas refletivas e checar luzes de freio/seta antes de seguir o trecho noturno', true, 'safe', 'Visibilidade Máxima Garantida!', 'Você torna o caminhão claramente visível a longa distância para quem vem atrás.'],
                            ['B', 'Deixar para lavar só quando voltar para a matriz na sexta-feira', false, 'critical', 'Caminhão Quase Invisível à Noite', 'Lama sobre refletores reduz drasticamente a distância de percepção dos outros motoristas.'],
                            ['C', 'Ligar a luz interna da cabine para compensar', false, 'caution', 'Atrapalha sua Própria Visão', 'Luz interna acesa cria reflexo no para-brisa e prejudica a visão noturna.'],
                        ],
                    ],
                    [
                        'discipline' => 'Retrovisores & Vidro',
                        'track' => 'INS',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Ajuste de Retrovisores e Palhetas Antes de Dar Partida',
                        'context' => 'Você assumiu um caminhão reserva hoje que era dirigido ontem por um motorista de estatura diferente.',
                        'question' => 'O que deve ser ajustado ANTES de movimentar o veículo no pátio?',
                        'reference' => 'RTM Ergonomia & Visibilidade — Ajuste Prévio de Banco, Cinto e Espelhos',
                        'explanation' => 'Ajuste banco, volante, encosto de cabeça, cinto de 3 pontos e TODOS os retrovisores (principais, convexos e de rampa) com o caminhão parado. Nunca ajuste retrovisores com o caminhão em movimento.',
                        'hop_note' => '1 minuto de ajuste ergonômico antes de sair reduz fadiga muscular e elimina pontos cegos.',
                        'options' => [
                            ['A', 'Ajustar banco, cinto e todos os retrovisores com o caminhão parado antes de engatar a marcha', true, 'safe', 'Posto de Comando Configurado!', 'Ergonomia correta e retrovisores alinhados dão controle total já na saída do pátio.'],
                            ['B', 'Ir ajustando os espelhos aos poucos nos primeiros quilômetros da avenida', false, 'critical', 'Distração e Ponto Cego Logo na Saída', 'Mexer nos espelhos rodando desvia olhos e mãos da direção.'],
                            ['C', 'Manter o ajuste anterior para não mexer na regulagem do colega', false, 'caution', 'Ângulos Cegos Aumentados', 'Cada estatura exige seu próprio ângulo de visão nos espelhos.'],
                        ],
                    ],
                    [
                        'discipline' => 'Fluídos & Painel',
                        'track' => 'INS',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Luz Vermelha no Painel Durante a Viagem',
                        'context' => 'Durante a transferência rodoviária, acende a luz vermelha de baixa pressão de óleo ou superaquecimento do motor no painel.',
                        'question' => 'Qual é a conduta correta perante alertas vermelhos do painel?',
                        'reference' => 'RTM Manutenção & Segurança — Regra do Semáforo do Painel (Vermelho = Parar)',
                        'explanation' => 'Luz amarela indica atenção/manutenção programada; luz VERMELHA indica risco imediato de pane grave, travamento de motor ou incêndio. Reduza, pare em local seguro fora da pista e acione o CCO.',
                        'hop_note' => 'Parar na hora evita acidentes por travamento súbito e economiza reparos altíssimos.',
                        'options' => [
                            ['A', 'Reduzir com segurança, estacionar em local seguro fora da faixa, desligar o motor e comunicar o CCO', true, 'safe', 'Pane Grave Prevenida!', 'Você protegeu sua segurança e evitou dano catastrófico ao conjunto.'],
                            ['B', 'Seguir acelerando até o próximo posto a 40 km para não atrasar a entrega', false, 'critical', 'Risco de Travamento e Princípio de Incêndio', 'Rodar sem pressão de óleo funde o motor e pode travar as rodas de tração.'],
                            ['C', 'Desligar e ligar a chave em movimento para tentar apagar a luz', false, 'critical', 'Manobra Extremamente Perigosa', 'Nunca desligue a chave com o caminhão andando.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 5 — AMARRAÇÃO, CARGA SEGURA E DOCA (5 REGRAS DE OURO)
            [
                'code' => 'MOD-05',
                'order_index' => 5,
                'name' => 'Módulo 5 · Carga Segura, Amarração e Doca',
                'short_name' => 'Carga & Doca',
                'discipline_focus' => 'Réguas soltas, paletes/stretch, cintas CONTRAN 552, calços e EPI',
                'description' => 'Garanta estabilidade da carga de bebidas da doca até o cliente sem tombamentos ou quedas.',
                'emoji' => '📦',
                'scenery_type' => 'dock_warehouse',
                'bg_top_hex' => '#FFEDD5',
                'bg_bottom_hex' => '#FED7AA',
                'road_hex' => '#374151',
                'accent_hex' => '#EA580C',
                'levels' => [
                    ['discipline' => 'Riscos na Doca', 'existing_code' => 'RISK-DOCA-001'],
                    [
                        'discipline' => 'Réguas de Retenção',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Trava Dupla das Réguas das Baias Laterais',
                        'context' => 'Após descarregar metade dos packs em um supermercado, você fecha a porta lateral do caminhão de entrega.',
                        'question' => 'Antes de fechar a porta da baia e seguir para o próximo cliente, o que é obrigatório conferir?',
                        'reference' => '5 Regras de Ouro — Travamento de Réguas e Contenção de Carga Parcial',
                        'explanation' => 'Com a carga parcialmente vazia, as caixas restantes ganham espaço para deslizar nas curvas. Sempre trave firmemente as réguas de retenção e baixe as travas antes de fechar a porta da baia.',
                        'hop_note' => 'Régua solta causa queda de caixas pesadas sobre o ajudante na abertura da próxima entrega.',
                        'options' => [
                            ['A', 'Conferir se as réguas de retenção estão travadas nos dois lados segurando os packs restantes', true, 'safe', 'Carga Contida e Equipe Protegida!', 'Nenhuma caixa vai deslizar ou cair quando o colega abrir a porta no próximo cliente.'],
                            ['B', 'Apenas baixar a porta lateral pois ela já segura qualquer caixa que escorregar', false, 'critical', 'Risco de Queda na Abertura da Baia', 'A porta pode travar ou despejar caixas de vidro diretamente sobre quem a abrir.'],
                            ['C', 'Empilhar os packs soltos até o teto sem régua para ganhar espaço', false, 'critical', 'Instabilidade Total da Carga', 'Caixas sem contenção deslocam o centro de gravidade em curvas.'],
                        ],
                    ],
                    [
                        'discipline' => 'Cintas CONTRAN 552',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Substituição de Cordas por Cintas Têxteis / Catracas',
                        'context' => 'Ao conferir a amarração de paletes na carroceria, você percebe uma cinta têxtil com corte profundo nas fibras.',
                        'question' => 'Segundo a Resolução CONTRAN 552 e o RTM, como proceder?',
                        'reference' => 'CONTRAN 552 & RTM — Integridade de Cintas de Amarração (Proibido Cordas)',
                        'explanation' => 'A Resolução 552 exige cintas têxteis, correntes ou cabos de aço certificados em perfeito estado (cordas são proibidas para amarração de carga). Cinta cortada ou desfiada perde resistência e deve ser substituída imediatamente.',
                        'hop_note' => 'Nunca faça "nó" em cinta danificada: o nó reduz drasticamente a resistência de ruptura.',
                        'options' => [
                            ['A', 'Dar um nó firme na parte cortada da cinta para aproveitar até o fim do mês', false, 'critical', 'Ruptura Súbita em Frenagem', 'Nó em cinta danificada rompe sob tensão e libera o palete inteiro.'],
                            ['B', 'Descartar/segregar a cinta danificada e substituí-la por uma cinta íntegra e tensionada na catraca', true, 'safe', 'Amarração Certificada CONTRAN 552!', 'Carga 100% firme mesmo em frenagens de emergência.'],
                            ['C', 'Substituir por uma corda comum de nylon guardada na cabine', false, 'critical', 'Proibido por Lei e Inseguro', 'Cordas esticam e não retêm cargas pesadas de bebidas.'],
                        ],
                    ],
                    [
                        'discipline' => 'Calço de Roda',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Calçamento Obrigatório na Doca de Carregamento',
                        'context' => 'Você encostou o caminhão na doca para entrada da empilhadeira e puxou o freio estacionário (maneco).',
                        'question' => 'Por que ainda é obrigatório posicionar os calços nas rodas antes de liberar o carregamento?',
                        'reference' => '5 Regras de Ouro #1 — Dupla Barreira Contra Movimentação Involuntária',
                        'explanation' => 'O impacto repetido da empilhadeira entrando no baú pode fazer o caminhão "caminhar" para frente mesmo com freio puxado, criando vão mortal entre o baú e a doca. O calço é a segunda barreira física obrigatória.',
                        'hop_note' => 'No HOP, nunca dependemos de uma única barreira: freio estacionário + calço de roda + chave entregue na doca!',
                        'options' => [
                            ['A', 'Puxar freio estacionário, posicionar os calços nos pneus e seguir protocolo de liberação da doca', true, 'safe', 'Dupla Barreira Física Garantida!', 'A empilhadeira trabalha com segurança absoluta sem risco de queda entre o baú e a doca.'],
                            ['B', 'Dispensar o calço porque o piso da doca parece plano', false, 'critical', 'Risco de Queda de Empilhadeira', 'A força de frenagem da empilhadeira dentro do baú empurra o caminhão mesmo em piso plano.'],
                            ['C', 'Deixar o caminhão engatado com o motor ligado para segurar melhor', false, 'critical', 'Violação Grave de Segurança em Doca', 'Motor deve estar sempre desligado durante carregamento/descarga.'],
                        ],
                    ],
                    [
                        'discipline' => 'Pedestre x Empilhadeira',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Separação Pedestre x Empilhadeira no Pátio',
                        'context' => 'Você precisa ir da doca até a sala de expedição atravessando o pátio onde há duas empilhadeiras movimentando paletes.',
                        'question' => 'Qual é a regra inegociável de circulação segura no pátio do CDD?',
                        'reference' => '5 Regras de Ouro #4 — Faixa de Pedestres, EPI Refletivo e Contato Visual',
                        'explanation' => 'Caminhe EXCLUSIVAMENTE pela faixa de pedestres sinalizada, usando colete refletivo e botina com biqueira, e jamais atravesse na frente ou atrás de uma empilhadeira sem contato visual confirmado com o operador.',
                        'hop_note' => 'Empilhadeiras pesam mais de 4 toneladas e têm ponto cego traseiro: sempre respeite o raio de 3 metros.',
                        'options' => [
                            ['A', 'Usar colete refletivo, seguir 100% pela faixa de pedestres e só cruzar após contato visual com o operador', true, 'safe', 'Pátio Zero Atropelamentos!', 'Respeitar a segregação física protege você e facilita o trabalho do operador de empilhadeira.'],
                            ['B', 'Cortar caminho correndo atrás da empilhadeira para ganhar tempo', false, 'critical', 'Ponto Cego Fatal de Empilhadeira', 'Empilhadeiras manobram frequentemente em ré e o operador não vê quem corre atrás.'],
                            ['C', 'Ir olhando o celular enquanto anda fora da faixa pintada', false, 'critical', 'Dupla Exposição ao Risco', 'Celular + fora da faixa é uma das combinações mais perigosas em armazéns.'],
                        ],
                    ],
                    [
                        'discipline' => 'Estabilidade Palete',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Distribuição de Peso e Filme Stretch nos Paletes',
                        'context' => 'Você recebe um palete montado de forma torta com caixas pesadas de vidro no topo e poucas voltas de filme stretch.',
                        'question' => 'Qual deve ser sua conduta antes de carregar esse palete no caminhão?',
                        'reference' => 'Procedimento de Armazenagem & Carga Segura — Peso na Base e Stretch Firme',
                        'explanation' => 'Cargas mais pesadas devem ficar sempre na base do palete, com amarração cruzada e filme stretch tensionado prendendo a carga ao estrado de madeira. Recuse e solicite o retrabalho do palete fora de padrão.',
                        'hop_note' => 'Corrigir um palete torto em 3 minutos na doca evita tombamento na estrada ou acidente no cliente.',
                        'options' => [
                            ['A', 'Solicitar remontagem com itens pesados na base e reforço de filme stretch antes do embarque', true, 'safe', 'Palete Estável e Carga Íntegra!', 'Estabilidade garantida da expedição até a gôndola do cliente.'],
                            ['B', 'Carregar mesmo assim e dirigir devagar para ver se aguenta', false, 'critical', 'Risco de Tombamento e Avaria Grave', 'Na primeira curva ou frenagem, o palete desequilibra e derruba as demais pilhas.'],
                            ['C', 'Tirar o filme stretch restante para ficar mais fácil descarregar depois', false, 'critical', 'Carga Completamente Solta', 'Sem stretch, as camadas deslizam imediatamente ao movimentar o caminhão.'],
                        ],
                    ],
                    [
                        'discipline' => 'Ergonomia Descarga',
                        'track' => 'CAR',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Movimentação Manual Segura de Caixas na Entrega',
                        'context' => 'Durante a descarga no cliente, você e o ajudante precisam movimentar caixas de garrafas retornáveis até o carrinho de mão.',
                        'question' => 'Qual postura ergonômica protege sua coluna de lesões?',
                        'reference' => 'NR-17 & Saúde Ocupacional Coca-Cola — Postura Segura ao Ergonomia',
                        'explanation' => 'Flexione os joelhos mantendo a coluna ereta, aproxime a caixa ao máximo do corpo, use luvas de proteção e evite girar o tronco segurando peso — gire os pés primeiro e use sempre o carrinho/paleteira.',
                        'hop_note' => 'Cuidar da coluna hoje garante saúde, qualidade de vida e bem-estar fora do trabalho também.',
                        'options' => [
                            ['A', 'Dobrar os joelhos com coluna reta, manter peso junto ao corpo, usar luvas e priorizar o carrinho', true, 'safe', 'Coluna Protegida na Operação!', 'Usar a força das pernas e os equipamentos de apoio elimina sobrecarga lombar.'],
                            ['B', 'Curvar as costas com pernas esticadas e girar rápido o tronco para agilizar', false, 'critical', 'Alto Risco de Hérnia e Lombalgia', 'Torção de tronco com peso multiplica em até 5x a carga sobre os discos da coluna.'],
                            ['C', 'Carregar 3 caixas de uma vez sem carrinho para fazer menos viagens', false, 'caution', 'Sobrecarga Física e Queda', 'Excesso de peso obstrui a visão dos degraus e causa entorses.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 6 — GESTÃO DE FADIGA, JORNADA E SAÚDE
            [
                'code' => 'MOD-06',
                'order_index' => 6,
                'name' => 'Módulo 6 · Fadiga, Jornada e Saúde na Estrada',
                'short_name' => 'Fadiga & Saúde',
                'discipline_focus' => 'Microssono, Lei do Motorista 13.103, parada segura e Fit for Duty',
                'description' => 'Reconheça os limites do corpo humano e use as barreiras da Política de Fadiga RTM.',
                'emoji' => '🌙',
                'scenery_type' => 'night_stars',
                'bg_top_hex' => '#1E1B4B',
                'bg_bottom_hex' => '#312E81',
                'road_hex' => '#0F172A',
                'accent_hex' => '#F59E0B',
                'levels' => [
                    ['discipline' => 'Sinais Microssono', 'existing_code' => 'RTM-FAD-002'],
                    ['discipline' => 'Mitos do Café', 'existing_code' => 'RTM-FAD-003'],
                    ['discipline' => 'Fit for Duty', 'existing_code' => 'RTM-FAD-004'],
                    [
                        'discipline' => 'Lei 13.103 Pausas',
                        'track' => 'FAD',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Pausa Obrigatória de Direção Contínua (Lei do Motorista)',
                        'context' => 'Você já conduziu por cerca de 5 horas seguidas em viagem rodoviária de transferência.',
                        'question' => 'O que determinam a Lei 13.103 e o RTM sobre pausas de descanso na direção?',
                        'reference' => 'Lei 13.103/2015 & RTM — Descanso Obrigatório de 30 min a cada 5h30 (ou pausas fracionadas)',
                        'explanation' => 'A lei proíbe dirigir mais de 5h30 ininterruptas, exigindo descanso mínimo de 30 minutos a cada 6h de condução (e o RTM recomenda pausas ativas ainda mais frequentes em trechos noturnos) além de 11h de interjornada.',
                        'hop_note' => 'Respeitar os intervalos programados mantém seu cérebro alerta e sua reação afiada do início ao fim da viagem.',
                        'options' => [
                            ['A', 'Realizar a pausa obrigatória de descanso em local seguro antes de atingir o limite de 5h30 de direção', true, 'safe', 'Jornada Legal e Segura Cumprida!', 'Pausar para alongar, hidratar e descansar recarrega a atenção e previne fadiga acumulada.'],
                            ['B', 'Tocar 8 horas direto quando a pista estiver tranquila para chegar mais cedo', false, 'critical', 'Infração Legal e Queda Severa de Reflexos', 'Após 5h30 sem pausa, o tempo de reação cai drasticamente aumentando risco de saída de pista.'],
                            ['C', 'Fazer a pausa apenas dentro do caminhão parado na fila do pedágio', false, 'caution', 'Descanso Inadequado', 'Descanso precisa ocorrer em ponto seguro fora do fluxo da via.'],
                        ],
                    ],
                    [
                        'discipline' => 'Horário Crítico 2h-5h',
                        'track' => 'FAD',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Relógio Biológico na Madrugada (02h às 05h)',
                        'context' => 'Você está escalado para uma transferência que cruza o período entre 02h e 05h da manhã.',
                        'question' => 'Por que esse intervalo exige atenção redobrada ao planejamento do sono?',
                        'reference' => 'Cronobiologia & Política de Fadiga RTM — Vale Circadiano',
                        'explanation' => 'Entre 02h e 05h da madrugada (e entre 14h e 16h), o relógio biológico humano produz naturalmente mais melatonina, gerando o maior pico de sonolência. Dormir em ambiente escuro antes do turno e fazer pausas curtas é essencial.',
                        'hop_note' => 'Conhecer o vale circadiano ajuda você a antecipar paradas antes do sono bater forte.',
                        'options' => [
                            ['A', 'É o vale natural do relógio biológico com maior propensão ao sono; exige descanso prévio real e paradas preventivas', true, 'safe', 'Planejamento Circadiano Inteligente!', 'Preparar o sono antes do turno e respeitar sinais precoces protege a viagem noturna.'],
                            ['B', 'Basta jantar uma refeição bem pesada e gordurosa antes de sair para ficar acordado', false, 'critical', 'Digestão Pesada Aumenta a Sonolência', 'Refeições gordurosas desviam energia para a digestão e aceleram o sono na madrugada.'],
                            ['C', 'O corpo se acostuma em 1 dia e não sente mais sono de madrugada', false, 'caution', 'Mito Fisiológico', 'O organismo sempre precisa de sono reparador adequado.'],
                        ],
                    ],
                    [
                        'discipline' => 'Hidratação & Saúde',
                        'track' => 'FAD',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Desidratação e Fadiga Silenciosa na Cabine',
                        'context' => 'Em um dia quente de 35°C no Triângulo Mineiro, você passa 4 horas sem beber água para evitar paradas.',
                        'question' => 'Como a desidratação afeta sua direção?',
                        'reference' => 'Saúde do Motorista — Impacto da Hidratação na Atenção',
                        'explanation' => 'Apenas 2% de desidratação já provoca dor de cabeça, irritabilidade, queda de concentração e lentidão nos reflexos semelhante à fadiga moderada. Mantenha água potável acessível e faça pausas breves.',
                        'hop_note' => 'Corpo hidratado = mente focada e tomada de decisão mais rápida.',
                        'options' => [
                            ['A', 'Reduz concentração, lentifica reflexos e acelera a fadiga; manter hidratação regular é essencial', true, 'safe', 'Cuidado Integral com o Motorista!', 'Beber água regularmente mantém seu foco nítido durante toda a rota.'],
                            ['B', 'Não interfere em nada na direção se o ar-condicionado estiver ligado', false, 'caution', 'Ar-Condicionado Também Desidrata', 'O ar seco da cabine aumenta a perda de líquidos sem você perceber.'],
                            ['C', 'Substituir toda água do dia por vários cafés expressos resolve melhor', false, 'caution', 'Excesso de Cafeína Desidrata e Causa Ansiedade', 'Água pura é insubstituível para a hidratação.'],
                        ],
                    ],
                    [
                        'discipline' => 'Álcool & Remédios',
                        'track' => 'FAD',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Tolerância Zero e Cuidado com Medicamentos que Dão Sono',
                        'context' => 'Você está resfriado e comprou um antigripal comum na farmácia antes do turno.',
                        'question' => 'Qual cuidado é indispensável antes de tomar qualquer medicamento e assumir o volante?',
                        'reference' => '5 Regras de Ouro #5 — Tolerância Zero Álcool/Drogas & Atenção a Medicamentos',
                        'explanation' => 'Muitos antigripais, antialérgicos e relaxantes musculares contêm substâncias sedativas que causam sonolência forte e perda de reflexos. Sempre verifique a bula/médico do trabalho antes de dirigir.',
                        'hop_note' => 'Se o medicamento causa sonolência, informe imediatamente o SESMT ou sua liderança antes de sair.',
                        'options' => [
                            ['A', 'Verificar bula/orientação médica se o remédio causa sonolência e avisar a liderança se houver risco', true, 'safe', 'Aptidão 100% Segura!', 'Checar efeitos colaterais evita sonolência inesperada na estrada.'],
                            ['B', 'Tomar normalmente porque antigripal vende sem receita e não afeta motoristas experientes', false, 'critical', 'Efeito Sedativo Severo', 'Anti-histamínicos comuns podem causar sono súbito mesmo em motoristas experientes.'],
                            ['C', 'Dobrar a dose para sarar mais rápido antes da viagem', false, 'critical', 'Risco Grave de Intoxicação e Apagão', 'Jamais ultrapasse dosagens nem dirija sob efeito sedativo.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 7 — ZERO DISTRAÇÃO E FOCO TOTAL
            [
                'code' => 'MOD-07',
                'order_index' => 7,
                'name' => 'Módulo 7 · Zero Distração e Foco Total',
                'short_name' => 'Zero Distração',
                'discipline_focus' => 'Zero celular, cinto 3 pontos, GPS parado e foco mental',
                'description' => 'Elimine os 3 tipos de distração (visual, manual e cognitiva) na direção urbana e rodoviária.',
                'emoji' => '📵',
                'scenery_type' => 'metro_city',
                'bg_top_hex' => '#F3E8FF',
                'bg_bottom_hex' => '#DDD6FE',
                'road_hex' => '#312E81',
                'accent_hex' => '#7C3AED',
                'levels' => [
                    ['discipline' => 'Zero Celular', 'existing_code' => 'DIS-CEL-003'],
                    ['discipline' => 'GPS Parado', 'existing_code' => 'DIS-CEL-005'],
                    ['discipline' => 'Telemetria & Prazo', 'existing_code' => 'RTM-VEL-006'],
                    [
                        'discipline' => 'Cinto 3 Pontos',
                        'track' => 'DIS',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Uso do Cinto em Deslocamentos Curtos entre Clientes',
                        'context' => 'O próximo ponto de entrega fica a apenas 2 quarteirões de distância na mesma rua.',
                        'question' => 'Qual é a regra sobre o uso do cinto de segurança para motorista e ajudante?',
                        'reference' => '5 Regras de Ouro #3 — Cinto de Segurança 100% do Tempo (Motorista e Passageiros)',
                        'explanation' => 'A maioria das colisões urbanas ocorre a poucos quilômetros do destino. O cinto de 3 pontos é obrigatório para TODOS os ocupantes da cabine antes mesmo de soltar o freio de estacionamento, inclusive em pátios e trajetos curtos.',
                        'hop_note' => 'Criar o hábito automático "entrou na cabine -> clicou o cinto" salva vidas em impactos até a 30 km/h.',
                        'options' => [
                            ['A', 'Usar o cinto sempre, tanto motorista quanto ajudante, mesmo em trechos de 100 metros ou dentro do pátio', true, 'safe', 'Regra de Ouro 100% Cumprida!', 'O cinto impede ejeção da cabine e reduz drasticamente a gravidade de qualquer impacto.'],
                            ['B', 'Dispensar o cinto quando o próximo cliente fica a menos de 500 metros', false, 'critical', 'Risco Grave de Impacto no Para-brisa', 'Uma freada brusca a 40 km/h já projeta o corpo com força extrema contra o volante e vidro.'],
                            ['C', 'Apenas o motorista usa cinto; o ajudante pode ir sem para descer mais rápido', false, 'critical', 'Exposição Fatal do Colega', 'Todos na cabine têm o mesmo direito à proteção do cinto.'],
                        ],
                    ],
                    [
                        'discipline' => 'Papel do Ajudante',
                        'track' => 'DIS',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Comunicação Segura com o Ajudante em Cruzamentos',
                        'context' => 'Você está fazendo uma manobra delicada em cruzamento movimentado e o ajudante tenta mostrar uma nota fiscal no celular dele para você conferir.',
                        'question' => 'Qual combinado de equipe preserva o foco total do motorista?',
                        'reference' => 'Cultura de Cabine Segura — Proteção da Atenção do Condutor',
                        'explanation' => 'Enquanto o caminhão está em movimento, o motorista é 100% dedicado à direção. O ajudante atua como copiloto de segurança (ajudando na observação de riscos e aguardando o caminhão estacionar para tratar notas/mensagens).',
                        'hop_note' => 'Motorista e ajudante trabalham como uma dupla de prevenção!',
                        'options' => [
                            ['A', 'Combinar que notas, recados e telas só são mostrados ao motorista após estacionar em local seguro', true, 'safe', 'Dupla Sincronizada em Segurança!', 'O ajudante fortalece a atenção do motorista em vez de competir pelo foco visual.'],
                            ['B', 'Dar uma olhada rápida na nota enquanto faz a curva para adiantar a entrega', false, 'critical', 'Desvio Visual em Momento Crítico', 'Em cruzamentos, 1 segundo sem olhar a frente basta para atingir um pedestre ou moto.'],
                            ['C', 'Pedir para o ajudante segurar o volante enquanto você lê a nota', false, 'critical', 'Conduta Inaceitável e Extremamente Perigosa', 'Jamais tire as mãos do volante ou transfira o controle em movimento.'],
                        ],
                    ],
                    [
                        'discipline' => 'Objetos Soltos',
                        'track' => 'DIS',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Garrafa ou Prancheta Solta no Assoalho da Cabine',
                        'context' => 'Ao sair do cliente, uma garrafa plástica cai do banco e rola para o assoalho próximo aos pedais.',
                        'question' => 'Por que objetos soltos na cabine representam risco grave e como agir?',
                        'reference' => '5S de Cabine & RTM — Zero Objetos Soltos Próximos aos Pedais',
                        'explanation' => 'Uma garrafa ou objeto solto pode rolar exatamente para baixo do pedal do freio no momento de uma emergência, impedindo a frenagem! Jamais se abaixe dirigindo para pegar — estacione com segurança e guarde tudo nos porta-objetos.',
                        'hop_note' => 'Cabine organizada antes de sair = zero sustos nos pedais.',
                        'options' => [
                            ['A', 'Estacionar em local seguro antes de recolher e manter sempre a cabine livre de objetos soltos', true, 'safe', 'Cabine 5S e Pedais 100% Livres!', 'Você evita tanto o travamento do pedal quanto a distração de se abaixar em movimento.'],
                            ['B', 'Abaixar o tronco rapidamente com uma mão no volante para puxar a garrafa enquanto anda', false, 'critical', 'Perda Total de Visão da Pista', 'Abaixar-se dirigindo faz você rodar dezenas de metros completamente às cegas.'],
                            ['C', 'Deixar a garrafa rolando no assoalho e tentar empurrá-la com o pé esquerdo', false, 'critical', 'Risco de Travamento do Pedal de Freio', 'Tentar pescar objetos com o pé pode empurrá-lo direto sob o pedal do freio.'],
                        ],
                    ],
                    [
                        'discipline' => 'Rodovia Monótona',
                        'track' => 'DIS',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Hipnose Rodoviária em Retas Longas e Monótonas',
                        'context' => 'Você percorre um trecho reto de 80 km na rodovia com pouco movimento e percebe sua visão ficando "fixa" apenas no centro da pista.',
                        'question' => 'Qual técnica ativa mantém o cérebro alerta contra a hipnose da estrada?',
                        'reference' => 'Direção Defensiva — Varredura Visual Dinâmica (Olhos em Movimento)',
                        'explanation' => 'Aplique a varredura visual ativa a cada 5–8 segundos: olhe longe no horizonte, verifique os retrovisores esquerdo e direito, cheque o painel rapidamente e observe acostamentos. E pare no próximo ponto seguro se sentir cansaço.',
                        'hop_note' => 'Manter os olhos escaneando o ambiente mantém o cérebro engajado e antecipa perigos a 300 metros.',
                        'options' => [
                            ['A', 'Praticar varredura visual ativa (horizonte, retrovisores, painel, acostamento) e programar pausa se houver cansaço', true, 'safe', 'Atenção Plena Ativada!', 'Varredura contínua quebra a monotonia e detecta riscos muito antes de se aproximarem.'],
                            ['B', 'Assistir vídeos no suporte do painel para manter o cérebro distraído', false, 'critical', 'Distração Visual Gravíssima e Proibida', 'Telas com vídeo ao alcance do motorista são proibidas por lei e pelo RTM.'],
                            ['C', 'Acelerar acima do limite para gerar adrenalina na reta', false, 'critical', 'Excesso de Velocidade Mortal', 'Adrenalina por velocidade reduz a visão periférica e amplia a gravidade de qualquer erro.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 8 — MANOBRAS, PONTOS CEGOS E PÁTIOS DE CLIENTES
            [
                'code' => 'MOD-08',
                'order_index' => 8,
                'name' => 'Módulo 8 · Manobras, Pontos Cegos e Pátios',
                'short_name' => 'Manobras & Pátio',
                'discipline_focus' => 'Manobra em ré, 4 pontos cegos, 3 pontos de apoio e estacionamento seguro',
                'description' => 'Domine manobras em espaços apertados com zero colisões e proteção total da equipe.',
                'emoji' => '🧭',
                'scenery_type' => 'commercial_plaza',
                'bg_top_hex' => '#CFFAFE',
                'bg_bottom_hex' => '#99F6E4',
                'road_hex' => '#164E63',
                'accent_hex' => '#0891B2',
                'levels' => [
                    ['discipline' => 'Manobra em Ré', 'existing_code' => 'HOP-BAR-006'],
                    [
                        'discipline' => '4 Pontos Cegos',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Mapeamento dos 4 Pontos Cegos do Caminhão',
                        'context' => 'Antes de arrancar de uma parada em área comercial movimentada, você precisa garantir que não há ninguém oculto ao redor do veículo.',
                        'question' => 'Quais são os 4 pontos cegos críticos de um caminhão?',
                        'reference' => 'RTM & Guia do Motorista Pesado — Zonas Invisíveis (Frente, Traseira e Laterais)',
                        'explanation' => 'Os 4 pontos cegos críticos são: (1) imediatamente à frente do para-choque (altura da cabine esconde crianças/carros baixos), (2) toda a traseira do baú, (3) lado direito amplo (mais crítico!) e (4) lateral esquerda abaixo da janela.',
                        'hop_note' => 'Antes de sair de vagas apertadas, dê uma volta visual rápida (360°) ao redor do caminhão.',
                        'options' => [
                            ['A', 'Frente imediata do para-choque, traseira completa, flanco direito amplo e lateral esquerda baixa', true, 'safe', 'Domínio Completo dos Pontos Cegos!', 'Saber exatamente onde os espelhos não enxergam impede atropelamentos em arrancadas e manobras.'],
                            ['B', 'Apenas a parte traseira do baú, pois os retrovisores eliminam todo o resto', false, 'critical', 'Falsa Confiança nos Espelhos', 'O lado direito e a frente imediata abaixo do capô são grandes zonas invisíveis.'],
                            ['C', 'Somente o lado esquerdo perto da porta do motorista', false, 'caution', 'Avaliação Incompleta', 'O lado direito é estatisticamente o ponto cego mais perigoso do caminhão.'],
                        ],
                    ],
                    [
                        'discipline' => 'Evitar Ré',
                        'track' => 'RTM',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Regra "Estacione para Sair de Frente" (Pull-Through)',
                        'context' => 'Ao chegar a um pátio espaçoso de cliente, há uma vaga onde você pode entrar de ré agora (com visão ampla) ou entrar de frente e depois ter que sair de ré direto na rua movimentada.',
                        'question' => 'Qual escolha segue a recomendação RTM de redução de risco em manobras?',
                        'reference' => 'RTM Manobras — Sempre Planeje a Saída de Frente para a Via',
                        'explanation' => 'Sempre evite dar ré para sair em vias movimentadas. Quando possível, estacione já posicionado para sair de frente (ou faça a ré controlada na chegada com ajuda do colega e visão total do pátio).',
                        'hop_note' => 'A melhor marcha à ré é aquela que você consegue evitar com bom planejamento na chegada.',
                        'options' => [
                            ['A', 'Posicionar o caminhão na chegada (com auxílio visual) para sair de frente com visão total da rua', true, 'safe', 'Planejamento Inteligente de Manobra!', 'Sair de frente elimina a ré às cegas no fluxo de trânsito da avenida.'],
                            ['B', 'Entrar de frente de qualquer jeito e depois dar ré na avenida ligando o pisca-alerta', false, 'critical', 'Saída de Ré às Cegas no Trânsito', 'Sair de ré para a via pública é uma das maiores causas de colisões de entrega.'],
                            ['C', 'Estacionar sobre a calçada bloqueando a passagem de pedestres', false, 'critical', 'Expõe Pedestres à Pista de Carros', 'Obrigar pedestres a andar na rua cria alto risco de atropelamento.'],
                        ],
                    ],
                    [
                        'discipline' => '3 Pontos de Apoio',
                        'track' => 'RTM',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Subida e Descida Segura da Cabine (Regra dos 3 Pontos)',
                        'context' => 'Em um dia de chuva com degraus úmidos, você termina a entrega e vai descer da cabine do caminhão.',
                        'question' => 'Qual técnica previne quedas e entorses graves ao subir ou descer do caminhão?',
                        'reference' => 'Segurança Ocupacional Logística — 3 Pontos de Apoio (2 Mãos + 1 Pé ou 2 Pés + 1 Mão)',
                        'explanation' => 'Sempre desça DE FRENTE para a cabine (como em uma escada), mantendo 3 pontos de apoio simultâneos nas alças e degraus, com as mãos livres (sem prancheta/celular) — NUNCA pule do degrau para o chão.',
                        'hop_note' => 'Pular da cabine é uma das principais causas de lesão de tornozelo e joelho em operações de entrega.',
                        'options' => [
                            ['A', 'Descer de frente para a cabine mantendo 3 pontos de apoio nas alças e degraus, com mãos livres', true, 'safe', 'Zero Quedas na Cabine!', 'Apoio firme de 3 pontos protege tornozelos, joelhos e coluna mesmo sob chuva.'],
                            ['B', 'Saltar direto do segundo degrau para o asfalto para ganhar agilidade', false, 'critical', 'Alto Risco de Entorse e Fratura', 'O impacto repetitivo do salto machuca articulações e provoca quedas em piso molhado.'],
                            ['C', 'Descer de costas segurando a prancheta e o celular em uma das mãos', false, 'critical', 'Perda de Equilíbrio nos Degraus', 'Sem mãos livres nas alças, qualquer escorregão vira queda de costas.'],
                        ],
                    ],
                    [
                        'discipline' => 'Fios e Marquises',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Atenção à Altura do Baú: Fios Baixos, Galhos e Marquises',
                        'context' => 'Ao entrar em uma rua comercial antiga para entrega, você percebe fiação baixa e uma marquise projetada próxima à guia da calçada.',
                        'question' => 'O que o motorista atento verifica além do espaço lateral?',
                        'reference' => 'RTM Urbano — Controle de Gabarito de Altura (Visão 3D do Veículo)',
                        'explanation' => 'Caminhões de bebidas têm altura elevada (muitas vezes > 3,6m). Antes de encostar no meio-fio ou passar sob pontes/marquises/fios, cheque sempre o gabarito superior e, se houver dúvida, pare em local seguro e use o carrinho.',
                        'hop_note' => 'Arrancar fios de energia gera risco gravíssimo de eletrocussão para você e pedestres.',
                        'options' => [
                            ['A', 'Verificar altura livre de fios, galhos e marquises; na dúvida, não avançar e estacionar em ponto seguro', true, 'safe', 'Visão 3D de Altura Impecável!', 'Você evitou colisão superior e risco elétrico na rede da rua.'],
                            ['B', 'Encostar bem rente à calçada olhando só o pneu no meio-fio', false, 'critical', 'Colisão com Marquise ou Fiação', 'O topo do baú inclina em direção à calçada devido ao caimento da rua.'],
                            ['C', 'Passar devagar arrastando os fios por cima do teto do baú', false, 'critical', 'Risco Mortal de Choque Elétrico', 'Fios podem ser de alta tensão ou derrubar postes sobre o caminhão.'],
                        ],
                    ],
                    [
                        'discipline' => 'Estacionar Rampa',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Estacionamento Seguro em Rua com Ladeira (Aclive/Declive)',
                        'context' => 'Você precisa estacionar o caminhão em uma rua com inclinação acentuada para fazer uma entrega.',
                        'question' => 'Qual sequência trava o veículo contra qualquer deslocamento na ladeira?',
                        'reference' => 'Direção Defensiva Pesada — Rodas Viradas + Maneco + Marcha + Calço',
                        'explanation' => 'Acione firmemente o freio estacionário, desligue o motor, engate marcha adequada (1ª em subida, ré em descida), vire as rodas dianteiras em direção ao meio-fio (em descida) para servir de batente e posicione os calços.',
                        'hop_note' => 'Múltiplas barreiras físicas garantem que o caminhão jamais desça sozinho.',
                        'options' => [
                            ['A', 'Acionar freio estacionário, engatar marcha contrária ao declive, virar rodas para o meio-fio e usar calço', true, 'safe', 'Travamento Completo em Ladeira!', 'Quatro barreiras simultâneas eliminam qualquer chance de deslocamento involuntário.'],
                            ['B', 'Deixar apenas no freio estacionário com motor ligado para o ajudante descer rápido', false, 'critical', 'Risco de Caminhão Desgovernado', 'Nunca deixe caminhão carregado parado com motor ligado em ladeira.'],
                            ['C', 'Deixar em ponto morto confiando apenas no freio de mão', false, 'caution', 'Barreira Única Insuficiente', 'Sem marcha nem calço, qualquer falha no freio solta o veículo.'],
                        ],
                    ],
                    [
                        'discipline' => 'Sinalização Parada',
                        'track' => 'RTM',
                        'scene' => 'urban_delivery_focus',
                        'title' => 'Isolamento da Área de Descarga com Cones',
                        'context' => 'Você estaciona em frente a um mercado movimentado para descarregar pela lateral direita do caminhão.',
                        'question' => 'Qual medida protege a equipe durante o vaivém de caixas ao redor do caminhão?',
                        'reference' => 'Procedimento de Entrega Segura — Cones de Sinalização e Colete Refletivo',
                        'explanation' => 'Posicione os cones delimitando o perímetro ao redor do caminhão/descarga, ligue o pisca-alerta enquanto parado, use colete refletivo e priorize sempre a descarga pelo lado da calçada (nunca pelo lado do fluxo de carros).',
                        'hop_note' => 'Cones criam uma zona visual clara que faz carros e motos reduzirem ao passar pela sua equipe.',
                        'options' => [
                            ['A', 'Sinalizar com cones, usar colete refletivo e descarregar pelo lado protegido da calçada', true, 'safe', 'Zona de Entrega Blindada!', 'Sua equipe trabalha visível e protegida do fluxo de veículos da rua.'],
                            ['B', 'Descarregar pelo lado da rua sem cones porque a entrega leva só 5 minutos', false, 'critical', 'Exposição Direta ao Trânsito', 'Cinco minutos de costas para o fluxo sem sinalização bastam para um atropelamento.'],
                            ['C', 'Colocar uma caixa de bebidas no meio da rua para substituir os cones', false, 'caution', 'Improviso Perigoso', 'Caixas não possuem refletivos e podem causar acidentes com motos.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 9 — CULTURA HOP, 5 REGRAS E EMERGÊNCIAS
            [
                'code' => 'MOD-09',
                'order_index' => 9,
                'name' => 'Módulo 9 · Cultura HOP e Gestão de Emergências',
                'short_name' => 'HOP & Emergências',
                'discipline_focus' => 'Cultura justa, Direito de Recusa, quase acidentes, pane e incêndio',
                'description' => 'Aplique o pensamento HOP para fortalecer barreiras e aja com calma em emergências reais.',
                'emoji' => '🛡️',
                'scenery_type' => 'coke_base',
                'bg_top_hex' => '#FEE2E2',
                'bg_bottom_hex' => '#FECACA',
                'road_hex' => '#18181B',
                'accent_hex' => '#F40009',
                'levels' => [
                    ['discipline' => 'Doca Molhada HOP', 'existing_code' => 'HOP-BAR-005'],
                    ['discipline' => 'Quase Acidentes', 'existing_code' => 'HOP-BAR-007'],
                    [
                        'discipline' => 'Direito de Recusa',
                        'track' => 'HOP',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Stop Work Authority (Direito de Parar uma Tarefa Insegura)',
                        'context' => 'Um cliente exige que você suba com carrinho carregado por uma escada quebrada e sem corrimão no depósito dele.',
                        'question' => 'Qual é o seu direito e dever segundo as normas de Segurança da Uberlândia Refrescos?',
                        'reference' => 'HOP & 5 Regras de Ouro — Direito de Recusa (Nenhuma Entrega Vale uma Lesão)',
                        'explanation' => 'Todo colaborador tem total autonomia e respaldo da liderança para PARAR qualquer atividade que ofereça risco grave à integridade física. Comunique o supervisor para buscar uma alternativa segura com o cliente.',
                        'hop_note' => 'Segurança é valor inegociável: parar para proteger sua vida é sempre a decisão certa.',
                        'options' => [
                            ['A', 'Exercer o Direito de Recusa com respeito, não subir a escada quebrada e acionar o supervisor para solução segura', true, 'safe', 'Direito de Recusa Exercido com Excelência!', 'A empresa respalda 100% sua decisão de não se expor a risco grave.'],
                            ['B', 'Subir assim mesmo segurando na parede para não receber reclamação do cliente', false, 'critical', 'Exposição a Queda Grave', 'Nenhuma entrega ou meta comercial justifica arriscar uma lesão séria.'],
                            ['C', 'Pedir para o ajudante mais novo subir porque ele tem mais agilidade', false, 'critical', 'Inaceitável Transferir Risco', 'Se não é seguro para você, não é seguro para nenhum colega.'],
                        ],
                    ],
                    [
                        'discipline' => 'Pane na Rodovia',
                        'track' => 'HOP',
                        'scene' => 'night_highway_fatigue',
                        'title' => 'Sinalização Correta em Caso de Pane Mecânica na Rodovia',
                        'context' => 'Seu caminhão sofre pane elétrica súbita em uma rodovia de 80 km/h e você consegue encostar no acostamento.',
                        'question' => 'Qual sequência imediata protege você e evita colisões traseiras?',
                        'reference' => 'Protocolo de Emergência Rodoviária — Triângulo a ≥ 80 Passos + Aguardar Fora do Veículo',
                        'explanation' => 'Ligue o pisca-alerta, vista o colete refletivo ANTES de descer, posicione o triângulo a uma distância segura (no mínimo 1 metro/passo por km/h da via — 80 passos em via de 80 km/h, dobrando em chuva/curva!), acione o CCO e aguarde em local seguro fora da pista e atrás da mureta.',
                        'hop_note' => 'Nunca fique parado dentro ou atrás do caminhão no acostamento aguardando socorro.',
                        'options' => [
                            ['A', 'Ligar pisca-alerta, vestir colete, sinalizar com triângulo a distância segura (≥80 passos), avisar CCO e aguardar fora da pista', true, 'safe', 'Protocolo de Emergência Perfeito!', 'Sinalização antecipada dá tempo de reação aos outros motoristas e protege sua vida fora da pista.'],
                            ['B', 'Colocar o triângulo a 5 metros atrás do caminhão e ficar sentado na cabine esperando o mecânico', false, 'critical', 'Risco Altíssimo de Colisão Traseira', 'A 80 km/h um carro percorre 5 metros em 0,2 segundo — sem nenhuma chance de desviar.'],
                            ['C', 'Ficar de pé na faixa de rolamento acenando para os carros desviarem', false, 'critical', 'Risco Mortal de Atropelamento', 'Jamais permaneça sobre a pista de rolamento.'],
                        ],
                    ],
                    [
                        'discipline' => 'Princípio Incêndio',
                        'track' => 'HOP',
                        'scene' => 'highway_slope_braking',
                        'title' => 'Fumaça nos Freios ou Motor — Uso Seguro do Extintor',
                        'context' => 'Ao parar em um posto de apoio após trecho de serra, você percebe fumaça densa saindo de um dos cubos de roda traseiros.',
                        'question' => 'Qual é a ação correta e segura no combate inicial?',
                        'reference' => 'Brigada & Emergência Rodoviária — Extintor ABC / Distância Segura e Isolamento',
                        'explanation' => 'Afaste o caminhão de bombas de combustível se seguro, desligue o motor/chave geral, acione ajuda e ataque apenas princípio de incêndio pequeno com o extintor ABC apontando para a BASE das chamas (a favor do vento). Se houver fogo intenso perto de pneus quentes, afaste-se imediatamente (risco de explosão do pneu!).',
                        'hop_note' => 'Sua integridade física vem primeiro: nunca arrisque sua vida tentando salvar o veículo se o fogo já tomou proporção.',
                        'options' => [
                            ['A', 'Desligar motor/chave geral, acionar emergência e usar extintor na base apenas se for princípio seguro; se aumentar, evacuar longe', true, 'safe', 'Atuação Calma e Segura!', 'Você protege sua vida contra explosão de pneu superaquecido e age corretamente no início.'],
                            ['B', 'Jogar um balde de água fria direto no cubo/freio pegando fogo', false, 'critical', 'Choque Térmico e Explosão de Vapor', 'Água em óleo/combustível espalha o fogo e gera vapor escaldante.'],
                            ['C', 'Voltar a dirigir rápido para o vento apagar a fumaça', false, 'critical', 'O Vento Alimenta o Oxigênio do Fogo', 'Dirigir com princípio de incêndio espalha chamas por todo o chassi.'],
                        ],
                    ],
                    [
                        'discipline' => 'Apoio em Sinistro',
                        'track' => 'HOP',
                        'scene' => 'bitrem_rain',
                        'title' => 'Conduta Correta ao Presenciar ou Envolver-se em Ocorrência',
                        'context' => 'Você se depara com um sinistro de trânsito logo à frente na rodovia envolvendo um carro de passeio.',
                        'question' => 'Qual é a ordem correta de ações de primeiros auxílios sem agravar o risco?',
                        'reference' => 'Protocolo PAS (Prevenir/Sinalizar, Acionar Socorro, Socorrer com Segurança)',
                        'explanation' => 'Primeiro sinalize e proteja o local para evitar novos engavetamentos, acione imediatamente SAMU (192) / Bombeiros (193) / PRF (191) e CCO, e NUNCA remova vítimas presas ou tire capacete de motociclistas (risco de lesão medular).',
                        'hop_note' => 'Sinalizar bem e chamar socorro especializado rapidamente salva muito mais vidas do que improvisar resgates.',
                        'options' => [
                            ['A', 'Sinalizar o local em segurança, acionar 191/192/193 e CCO, acalmar vítimas sem movimentá-las', true, 'safe', 'Protocolo PAS Aplicado Corretamente!', 'Você evita acidentes secundários e preserva a coluna das vítimas até a chegada da equipe médica.'],
                            ['B', 'Puxar imediatamente os ocupantes para fora do carro mesmo sem risco de incêndio', false, 'critical', 'Risco de Agravar Lesão na Coluna', 'Movimentação inadequada pode causar sequelas irreversíveis.'],
                            ['C', 'Parar seu caminhão no meio da faixa sem sinalizar para filmar a cena', false, 'critical', 'Provoca Engavetamento Secundário', 'Nunca bloqueie a via sem sinalização nem filme acidentes.'],
                        ],
                    ],
                    [
                        'discipline' => 'Cuidado Ativo',
                        'track' => 'HOP',
                        'scene' => 'dock_hop_decision',
                        'title' => 'Cuidado Ativo: Alertar um Colega Antes do Erro',
                        'context' => 'No pátio do CDD, você percebe que um colega motorista vai arrancar com a escada lateral ainda abaixada e sem o cinto colocado.',
                        'question' => 'Qual postura representa a verdadeira cultura de segurança do LOG TRF?',
                        'reference' => 'Cultura Interdependente & HOP — Eu Cuido de Mim e Cuido do Meu Colega',
                        'explanation' => 'Na cultura interdependente de segurança, alertamos o colega com respeito, empatia e prontidão antes que o desvio cause um acidente. Quem recebe o alerta agradece porque sabe que o colega cuidou da sua volta segura para casa.',
                        'hop_note' => 'Segurança de verdade é um time onde ninguém fecha os olhos para um risco que pode machucar o amigo.',
                        'options' => [
                            ['A', 'Sinalizar imediatamente com respeito e empatia para o colega parar, recolher a escada e colocar o cinto', true, 'safe', 'Cuidado Ativo Exemplar!', 'Um alerta amigável de 5 segundos evitou um dano material e protegeu a vida do parceiro.'],
                            ['B', 'Não falar nada para não parecer chato com o colega', false, 'critical', 'Omissão Diante de Risco Visível', 'Silêncio diante de condição insegura deixa o colega exposto ao acidente.'],
                            ['C', 'Deixar ele sair para aprender levando bronca depois', false, 'critical', 'Anticultura de Segurança', 'Nosso objetivo é sempre prevenir antes, nunca esperar o erro acontecer.'],
                        ],
                    ],
                ],
            ],

            // MÓDULO 10 — ECO-LOGÍSTICA, CAMINHÕES ELÉTRICOS E MESTRE COCA-COLA
            [
                'code' => 'MOD-10',
                'order_index' => 10,
                'name' => 'Módulo 10 · Eco-Logística ESG & Mestre Coca-Cola',
                'short_name' => 'ESG & Elétricos',
                'discipline_focus' => 'Latinhas, lixo zero, caminhões elétricos VW e-Delivery, biometano e economia ESG',
                'description' => 'Domine a logística sustentável da Coca-Cola: quanto mais verde a operação, mais pontos e economia!',
                'emoji' => '🌿',
                'scenery_type' => 'eco_park',
                'bg_top_hex' => '#D1FAE5',
                'bg_bottom_hex' => '#6EE7B7',
                'road_hex' => '#064E3B',
                'accent_hex' => '#10B981',
                'levels' => [
                    [
                        'discipline' => 'Reciclagem Latinha',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Economia Circular: Latinhas 100% Recicláveis Coca-Cola',
                        'context' => 'A Coca-Cola possui a meta global "Um Mundo Sem Resíduos" para coletar e reciclar o equivalente a cada embalagem vendida.',
                        'question' => 'Qual é o ganho real de energia ao reciclar latinhas de alumínio na coleta seletiva?',
                        'reference' => 'ESG Coca-Cola — Economia Circular de Alumínio & PET',
                        'explanation' => 'Reciclar alumínio economiza até 95% de energia elétrica comparado à mineração primária, gera renda para cooperativas de catadores e reduz drasticamente o carbono da operação.',
                        'hop_note' => 'Separar embalagens no CDD e incentivar clientes fortalece o ecossistema ESG da marca!',
                        'options' => [
                            ['A', 'Economiza até 95% de energia, volta às lojas em até 60 dias e reduz emissões de CO₂', true, 'safe', 'Guardião da Economia Circular!', 'Cada embalagem reciclada multiplica os Eco-Pontos e a sustentabilidade da Coca-Cola.'],
                            ['B', 'Economiza apenas 5% de energia, mas ajuda na limpeza visual', false, 'caution', 'Impacto Muito Maior do que Parece', 'A economia real de energia na reciclagem do alumínio chega a 95%!'],
                            ['C', 'Latinhas não podem ser recicladas mais de duas vezes', false, 'caution', 'Mito Ambiental', 'O alumínio é infinitamente reciclável sem perder qualidade.'],
                        ],
                    ],
                    [
                        'discipline' => 'Lixo Zero na Rua',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Destino Correto do Lixo Gerado Durante a Rota',
                        'context' => 'Você encerra seu lanche dentro da cabine durante uma entrega urbana.',
                        'question' => 'Onde descartar corretamente embalagens e resíduos da cabine?',
                        'reference' => 'Conduta Ambiental em Rota — Lixo Zero nas Vias',
                        'explanation' => 'Use sempre a lixeira/sacola interna da cabine e descarte nos coletores seletivos do CDD ou em lixeiras apropriadas. Nunca descarte lixo em ruas ou rodovias.',
                        'hop_note' => 'Quem dirige com a marca Coca-Cola é embaixador do cuidado com a cidade e a natureza.',
                        'options' => [
                            ['A', 'Guardar na sacola da cabine e descartar na coleta seletiva do CDD ou lixeira adequada', true, 'safe', 'Cidade Limpa e Natureza Preservada!', 'Zero lixo nas ruas protege bueiros, rios e animais.'],
                            ['B', 'Deixar no meio-fio perto do cliente para o gari recolher depois', false, 'critical', 'Descarte Inadequado na Via', 'A chuva leva o lixo direto para bueiros e córregos.'],
                            ['C', 'Jogar pela janela em trecho de rodovia com mato', false, 'critical', 'Infração Ambiental e de Trânsito', 'Polui o meio ambiente e coloca outros veículos em risco.'],
                        ],
                    ],
                    [
                        'discipline' => 'Frota Elétrica',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Por que a Coca-Cola Investe em Caminhões Elétricos (e-Delivery)?',
                        'context' => 'A operação da Coca-Cola no Brasil já opera caminhões 100% elétricos em rotas urbanas e micro-hubs.',
                        'question' => 'Quais vantagens ambientais e econômicas essa frota elétrica entrega?',
                        'reference' => 'ESG Logística Coca-Cola — Descarbonização & Caminhões Elétricos',
                        'explanation' => 'Os caminhões elétricos têm zero emissão local de CO₂, operam em silêncio nas cidades, têm menor custo de manutenção preventiva e recuperam energia nas descidas pela frenagem regenerativa.',
                        'hop_note' => 'Mais sustentabilidade = mais eficiência operacional, menos emissões e mais pontuação ESG!',
                        'options' => [
                            ['A', 'Zero emissão local de CO₂, menos ruído urbano, frenagem regenerativa e economia de manutenção', true, 'safe', 'Embaixador da Frota Limpa!', 'Tecnologia elétrica alia cuidado ambiental com economia real na distribuição.'],
                            ['B', 'Não geram economia nem reduzem emissões nas entregas urbanas', false, 'caution', 'Visão Equivocada', 'Cada caminhão elétrico evita dezenas de toneladas de CO₂ por ano nas cidades.'],
                            ['C', 'Servem apenas para rodar em rodovias acima de 110 km/h', false, 'caution', 'Aplicação Incorreta', 'Seu maior brilho é justamente na distribuição urbana e rotas planejadas.'],
                        ],
                    ],
                    [
                        'discipline' => 'Silêncio Elétrico',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Segurança Extra com Pedestres em Caminhões Silenciosos',
                        'context' => 'Você dirige um caminhão elétrico extremamente silencioso dentro do pátio do CDD ou em rua comercial movimentada.',
                        'question' => 'Qual cuidado de direção defensiva é redobrado ao conduzir um caminhão elétrico?',
                        'reference' => 'RTM Frota Elétrica — Consciência sobre Baixo Ruído com Pedestres e Ciclistas',
                        'explanation' => 'Como o motor elétrico quase não faz barulho em baixas velocidades, pedestres distraídos e ciclistas muitas vezes NÃO ouvem o caminhão se aproximando. Redobre o contato visual, mantenha velocidade bem baixa e use o aviso sonoro suave quando necessário.',
                        'hop_note' => 'Silêncio é ótimo para o meio ambiente, mas exige olhos ainda mais atentos em pedestres!',
                        'options' => [
                            ['A', 'Redobrar atenção a pedestres e ciclistas pois eles não ouvem o motor chegando, garantindo contato visual', true, 'safe', 'Direção Segura na Era Elétrica!', 'Você alia inovação sustentável com proteção máxima às pessoas.'],
                            ['B', 'Acelerar mais forte nas esquinas para o pneu fazer barulho e avisar quem está perto', false, 'critical', 'Manobra Perigosa em Via Urbana', 'Velocidade alta tira o tempo de reação de todos.'],
                            ['C', 'Ignorar pedestres na beira da calçada porque o caminhão tem freio regenerativo', false, 'critical', 'Falsa Segurança Tecnológica', 'Tecnologia auxilia, mas o olhar defensivo do motorista é insubstituível.'],
                        ],
                    ],
                    [
                        'discipline' => 'Frenagem Regenerativa',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Frenagem Regenerativa e Autonomia da Bateria',
                        'context' => 'Conduzindo um caminhão elétrico em descidas urbanas e aproximações de semáforo, você deseja maximizar a autonomia da bateria.',
                        'question' => 'Como a condução suave potencializa a frenagem regenerativa?',
                        'reference' => 'Eco-Driving Elétrico — Aproveitamento Máximo de Energia Cinética',
                        'explanation' => 'Antecipar paradas tirando o pé do acelerador suavemente permite que o motor elétrico trabalhe como gerador, recarregando a bateria e poupando as pastilhas de freio mecânico.',
                        'hop_note' => 'Dirigir antecipando o trânsito aumenta a autonomia elétrica e reduz desgaste de freios.',
                        'options' => [
                            ['A', 'Antecipar paradas e desacelerar suavemente para converter energia do movimento de volta para a bateria', true, 'safe', 'Mestre da Eficiência Energética!', 'Mais autonomia por carga, menos desgaste de freios e maior economia para a frota.'],
                            ['B', 'Frear bruscamente apenas em cima do semáforo vermelho', false, 'caution', 'Desperdício de Energia em Calor', 'Frenagem brusca usa o freio mecânico e desperdiça energia regenerável.'],
                            ['C', 'Arrancar sempre com pedal no fundo para aquecer a bateria', false, 'critical', 'Alto Consumo e Risco Urbano', 'Arrancadas bruscas drenam a bateria rapidamente.'],
                        ],
                    ],
                    [
                        'discipline' => 'Eco-Driving Diesel',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Eco-Driving, Biometano e Redução de Marcha Lenta',
                        'context' => 'Em caminhões a diesel moderno ou biometano, você aguarda 25 minutos na fila de descarregamento de um grande atacadista.',
                        'question' => 'Qual hábito simples gera economia imediata e menos CO₂ nessa espera?',
                        'reference' => 'ESG Frota Coca-Cola — Zero Marcha Lenta Prolongada & Calibragem de Pneus',
                        'explanation' => 'Desligar o motor em paradas superiores a 3 minutos, manter pneus calibrados (pneu murcho aumenta arrasto e consumo!) e trocar marchas na faixa verde de rotação economizam até 12% de combustível e evitam toneladas de CO₂.',
                        'hop_note' => 'Cada gota economizada reduz emissões e gera recursos para investimentos em segurança e bem-estar.',
                        'options' => [
                            ['A', 'Desligar o motor em esperas longas, manter pneus calibrados e dirigir na faixa verde de rotação', true, 'safe', 'Eco-Driver Nota 10!', 'Menos combustível queimado, menos CO₂ e mais Eco-Pontos na operação.'],
                            ['B', 'Manter o motor ligado acelerando de vez em quando durante os 25 minutos de fila', false, 'caution', 'Desperdício Direto de Combustível', 'Marcha lenta prolongada gera poluição local sem rodar 1 metro.'],
                            ['C', 'Rodar com pneus abaixo da calibragem para deixar o caminhão mais macio', false, 'critical', 'Alto Consumo e Risco de Estouro', 'Pneu murcho aumenta consumo de diesel e superaquece a borracha.'],
                        ],
                    ],
                    [
                        'discipline' => 'Mestre LOG TRF',
                        'track' => 'SUS',
                        'scene' => 'eco_sustainability_scene',
                        'title' => 'Desafio Final · Mestre Segurança & Sustentabilidade Coca-Cola',
                        'context' => 'Você completou todos os 10 módulos da trilha LOG TRF: clima, veículos menores, serras, inspeção, carga, fadiga, foco, manobras, cultura HOP e sustentabilidade!',
                        'question' => 'Qual é o segredo que une Segurança no Trânsito e Sustentabilidade no dia a dia do motorista profissional?',
                        'reference' => 'Compromisso Mestre LOG TRF — Uberlândia Refrescos / Coca-Cola',
                        'explanation' => 'Direção defensiva e condução sustentável são duas faces da mesma moeda: dirigir com calma, antecipação, respeito aos menores, veículo inspecionado e cuidado ambiental protege vidas, gera economia e constrói um futuro mais limpo!',
                        'hop_note' => 'Parabéns, Mestre LOG TRF! Voltar seguro para sua família todos os dias é a nossa maior vitória.',
                        'options' => [
                            ['A', 'Antecipação, respeito às pessoas, cumprimento das barreiras RTM/HOP e cuidado ambiental em cada quilômetro', true, 'safe', '🏆 PARABÉNS, MESTRE LOG TRF!', 'Você dominou todas as 70 disciplinas dos 10 módulos! Segurança e sustentabilidade caminham juntas na sua rota!'],
                            ['B', 'Decorar as respostas apenas para o teste e voltar a correr na rotina', false, 'critical', 'Segurança é Hábito Diário', 'O jogo existe para transformar conhecimento em proteção real nas ruas e rodovias.'],
                            ['C', 'Preocupar-se apenas com sustentabilidade e esquecer o checklist de segurança', false, 'caution', 'Pilares Inseparáveis', 'Segurança da vida e cuidado ambiental caminham sempre lado a lado.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}

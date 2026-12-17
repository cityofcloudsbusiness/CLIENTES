<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Campaign;
use App\Models\Challenge;
use App\Models\ChallengeOption;
use App\Models\Mission;
use App\Models\SafetyTrack;
use App\Models\User;
use Illuminate\Database\Seeder;

class SustainabilitySeeder extends Seeder
{
    public function run(): void
    {
        $validator = User::query()->where('ctr_code', 'CTR-90001')->first();

        $ecoTrack = SafetyTrack::query()->updateOrCreate(
            ['code' => 'SUS'],
            [
                'slug' => 'sustentabilidade-esg',
                'name' => 'Sustentabilidade & Eco-Logística',
                'framework_reference' => 'ESG Coca-Cola — Um Mundo Sem Resíduos & Frota Limpa',
                'description' => 'Reciclagem de latinhas/PET, descarte correto na rota, caminhões elétricos e economia sustentável.',
                'color_hex' => '#10B981',
                'icon' => 'leaf',
                'sort_order' => 9,
                'is_active' => true,
            ]
        );

        Badge::query()->updateOrCreate(
            ['code' => 'GUARDIAO_VERDE'],
            [
                'name' => 'Guardião Verde Coca-Cola',
                'description' => 'Completou a Eco-Rota no Campo da Sustentabilidade gerando Eco-Pontos e economia ambiental.',
                'icon' => 'leaf',
                'color_hex' => '#10B981',
                'tier' => 'platina',
                'xp_bonus' => 100,
            ]
        );

        $campaign = Campaign::query()->where('is_active', true)->first();
        Mission::query()->updateOrCreate(
            ['code' => 'MIS-ECO-05'],
            [
                'campaign_id' => $campaign?->id,
                'title' => 'Eco-Motorista Coca-Cola (ESG)',
                'description' => 'Arraste o caminhãozinho até o Campo da Sustentabilidade e conclua os desafios verdes da semana.',
                'mission_type' => 'sustainability',
                'target_count' => 4,
                'xp_reward' => 180,
                'badge_code' => 'GUARDIAO_VERDE',
                'starts_at' => now()->startOfWeek()->toDateString(),
                'ends_at' => now()->endOfWeek()->toDateString(),
                'is_active' => true,
            ]
        );

        $questions = [
            [
                'code' => 'SUS-LAT-001',
                'stage_order' => 1,
                'title' => 'Uso e Reciclagem da Latinha (Economia Circular)',
                'scenario_context' => 'Durante a pausa no CDD ou após uma entrega, você consome uma bebida em latinha de alumínio ou garrafa PET da Coca-Cola.',
                'question_prompt' => 'Por que o descarte correto da latinha na coleta seletiva gera tanto impacto sustentável e economia para a empresa?',
                'media_url' => 'eco_sustainability_scene',
                'xp_reward' => 55,
                'rtm_hop_reference' => 'ESG Coca-Cola — Programa Um Mundo Sem Resíduos (Economia Circular)',
                'technical_explanation' => 'O alumínio é 100% e infinitamente reciclável: reciclar uma latinha economiza até 95% da energia elétrica usada para produzir alumínio novo, reduz emissões de CO₂ e gera economia real na cadeia produtiva da Coca-Cola.',
                'hop_learning_note' => 'Cada latinha que volta para o ciclo fortalece a meta ESG da empresa: mais sustentabilidade = mais Eco-Pontos e menos desperdício na natureza!',
                'options' => [
                    ['A', 'Jogar no lixo comum, pois a latinha se decompõe rapidamente na natureza', false, 'critical', 'Desperdício de Recurso e Poluição', 'Uma latinha de alumínio pode levar mais de 200 anos para se decompor no aterro, desperdiçando energia e matéria-prima reciclável.', 'load_shift_hazard'],
                    ['B', 'Descartar na lixeira de recicláveis (metal/coleta seletiva) para retornar à economia circular', true, 'safe', 'Economia Circular na Prática! (+Eco-Pontos)', 'Excelente! A latinha reciclada volta às prateleiras em até 60 dias, economizando 95% de energia e reduzindo drasticamente a pegada de carbono.', 'safe_stop_rest'],
                    ['C', 'Deixar a latinha amassada no chão da doca para a equipe de limpeza recolher depois', false, 'caution', 'Risco de Acidente e Falta de Zelo Ambiental', 'Além de gerar risco de queda na doca, descartar fora do coletor correto dificulta a triagem reciclável.', 'load_shift_hazard'],
                ],
            ],
            [
                'code' => 'SUS-LIX-002',
                'stage_order' => 2,
                'title' => 'Onde Colocar o Lixo Durante a Rota na Rua',
                'scenario_context' => 'Você está em rota urbana de entregas com o caminhão da Uberlândia Refrescos e terminou seu lanche/garrafa de água na cabine.',
                'question_prompt' => 'Qual é a conduta sustentável correta com o lixo gerado dentro do caminhão durante a rota?',
                'media_url' => 'eco_sustainability_scene',
                'xp_reward' => 50,
                'rtm_hop_reference' => 'Conduta Ambiental em Rota — Lixo Zero nas Vias Públicas',
                'technical_explanation' => 'Nunca jogue resíduos pela janela do caminhão. Mantenha uma sacola/lixeira interna na cabine e faça o descarte correto nos coletores seletivos do CDD ou em pontos de coleta apropriados ao finalizar a parada.',
                'hop_learning_note' => 'Resíduos jogados na rua entopem bueiros, poluem rios e ainda causam infrações de trânsito. Motorista sustentável protege a cidade e a reputação da marca!',
                'options' => [
                    ['A', 'Guardar na lixeira/sacola interna da cabine e descartar na coleta seletiva do CDD ou lixeira adequada', true, 'safe', 'Rota Limpa e Natureza Protegida! (+Eco-Pontos)', 'Perfeito! Você evita poluição urbana, protege os córregos contra alagamentos e dá exemplo de cidadania dirigindo com a marca Coca-Cola.', 'safe_urban_drive'],
                    ['B', 'Jogar rapidamente em um terreno baldio próximo ao cliente onde ninguém está vendo', false, 'critical', 'Crime Ambiental e Impacto Direto na Comunidade', 'O descarte irregular contamina o solo, atrai vetores e prejudica toda a comunidade atendida pela operação.', 'distraction_alert'],
                    ['C', 'Lançar papel ou plástico pela janela na rodovia pois o vento leva para fora da pista', false, 'critical', 'Infração de Trânsito e Risco para Outros Condutores', 'Além de poluir o meio ambiente, objetos lançados pela janela podem atingir motociclistas e para-brisas atrás do caminhão.', 'aquaplaning_skid'],
                ],
            ],
            [
                'code' => 'SUS-ELE-003',
                'stage_order' => 3,
                'title' => 'Caminhões Elétricos Coca-Cola e Frota Limpa',
                'scenario_context' => 'A Coca-Cola / Uberlândia Refrescos vem investindo em caminhões elétricos e tecnologias limpas para entregas urbanas.',
                'question_prompt' => 'Por que a adoção de caminhões elétricos pela Coca-Cola beneficia o meio ambiente, a operação e o motorista?',
                'media_url' => 'eco_sustainability_scene',
                'xp_reward' => 60,
                'rtm_hop_reference' => 'ESG Logística — Descarbonização, Caminhões Elétricos & Eficiência Energética',
                'technical_explanation' => 'Caminhões elétricos operam com zero emissão local de gases poluentes (CO₂/NOx), reduzem drasticamente o ruído nas entregas urbanas, aproveitam frenagem regenerativa (que recarrega a bateria ao desacelerar) e geram forte economia de manutenção e energia para a empresa.',
                'hop_learning_note' => 'Atenção extra de segurança: por serem muito silenciosos, caminhões elétricos exigem cuidado redobrado com pedestres e ciclistas em pátios e ruas!',
                'options' => [
                    ['A', 'Servem apenas para estética moderna, sem gerar economia nem ganho ambiental real', false, 'caution', 'Mito sobre Frota Elétrica', 'Na verdade, um único caminhão elétrico de entrega deixa de emitir dezenas de toneladas de CO₂ por ano e reduz custos operacionais.', 'late_distance_risk'],
                    ['B', 'Eliminam emissões locais de CO₂, reduzem ruído urbano, usam frenagem regenerativa e geram economia sustentável', true, 'safe', 'Frota Limpa Compreendida! (+Eco-Pontos)', 'Exato! Quanto mais sustentável e eficiente a frota, maior a pontuação ESG da empresa, menor a emissão de carbono e maior a economia gerada!', 'safe_rain_braking'],
                    ['C', 'Podem rodar em qualquer velocidade nas entregas porque não gastam diesel', false, 'critical', 'Segurança e Autonomia Comprometidas', 'Acelerar acima dos limites desperdiça bateria rapidamente e viola as regras de segurança RTM.', 'aquaplaning_skid'],
                ],
            ],
            [
                'code' => 'SUS-ECO-004',
                'stage_order' => 4,
                'title' => 'Condução Ecológica: Mais Sustentabilidade, Mais Economia',
                'scenario_context' => 'Independentemente de dirigir um caminhão a diesel moderno ou elétrico, a forma de conduzir impacta diretamente o consumo e as emissões.',
                'question_prompt' => 'Qual hábito diário do motorista multiplica a economia de combustível/energia e os Eco-Pontos da operação?',
                'media_url' => 'eco_sustainability_scene',
                'xp_reward' => 60,
                'rtm_hop_reference' => 'Eco-Driving RTM & ESG — Eficiência Energética e Zero Desperdício',
                'technical_explanation' => 'Manter pneus calibrados no checklist, evitar arrancadas e freadas bruscas, usar a inércia/frenagem regenerativa e desligar o motor em paradas prolongadas economiza até 12% de combustível/energia e reduz emissões de carbono.',
                'hop_learning_note' => 'Direção defensiva e direção sustentável andam juntas: conduzir suave protege vidas, preserva o caminhão e economiza recursos naturais!',
                'options' => [
                    ['A', 'Manter o motor ligado em marcha lenta por 30 minutos durante toda a descarga no cliente', false, 'caution', 'Desperdício de Combustível e Emissão Desnecessária', 'Marcha lenta prolongada queima combustível sem produtividade e lança poluentes diretamente na doca.', 'load_shift_hazard'],
                    ['B', 'Dirigir suavemente, manter pneus calibrados, usar frenagem progressiva/regenerativa e desligar o motor em paradas longas', true, 'safe', 'Mestre da Eco-Condução! (+Eco-Pontos)', 'Sensacional! Essa prática gera economia direta para a operação, menos emissões para a natureza e mais pontos no placar sustentável da empresa!', 'safe_rain_braking'],
                    ['C', 'Acelerar forte entre um semáforo e outro para terminar a rota mais cedo', false, 'critical', 'Alto Consumo e Risco de Acidente', 'Arrancadas bruscas elevam consumo, desgastam pneus/freios e aumentam o risco de colisão urbana.', 'aquaplaning_skid'],
                ],
            ],
        ];

        foreach ($questions as $item) {
            $challenge = Challenge::query()->updateOrCreate(
                ['code' => $item['code']],
                [
                    'safety_track_id' => $ecoTrack->id,
                    'version' => 1,
                    'modality' => 'daily_scenario',
                    'stage_number' => 8,
                    'stage_order' => $item['stage_order'],
                    'title' => $item['title'],
                    'scenario_context' => $item['scenario_context'],
                    'question_prompt' => $item['question_prompt'],
                    'media_type' => 'svg_scene',
                    'media_url' => $item['media_url'],
                    'difficulty' => 'basico',
                    'xp_reward' => $item['xp_reward'],
                    'estimated_seconds' => 45,
                    'rtm_hop_reference' => $item['rtm_hop_reference'],
                    'technical_explanation' => $item['technical_explanation'],
                    'hop_learning_note' => $item['hop_learning_note'],
                    'is_daily_featured' => false,
                    'status' => 'validated',
                    'validated_by' => $validator?->id,
                    'validated_at' => now(),
                    'created_by' => $validator?->id,
                ]
            );

            foreach ($item['options'] as $idx => [$key, $label, $isCorrect, $riskLevel, $cTitle, $cNarrative, $cAnim]) {
                ChallengeOption::query()->updateOrCreate(
                    ['challenge_id' => $challenge->id, 'option_key' => $key],
                    [
                        'label' => $label,
                        'is_correct' => $isCorrect,
                        'risk_level' => $riskLevel,
                        'consequence_title' => $cTitle,
                        'consequence_narrative' => $cNarrative,
                        'consequence_animation' => $cAnim,
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }
    }
}

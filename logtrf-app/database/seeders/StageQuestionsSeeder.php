<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\ChallengeOption;
use App\Models\SafetyTrack;
use App\Models\User;
use Illuminate\Database\Seeder;

class StageQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $validator = User::query()->where('ctr_code', 'CTR-90001')->first();
        $tracks = SafetyTrack::query()->get()->keyBy('code');

        // Map existing core challenges to their stages (1..7)
        $existingStageMap = [
            'RTM-CHU-001' => [1, 1],
            'DIS-CEL-003' => [2, 1],
            'RISK-DOCA-001' => [3, 1],
            'RTM-FAD-002' => [4, 1],
            'RTM-VEL-004' => [5, 1],
            'RISK-INS-002' => [6, 1],
            'HOP-BAR-005' => [7, 1],
        ];

        foreach ($existingStageMap as $code => [$stageNumber, $stageOrder]) {
            Challenge::query()
                ->where('code', $code)
                ->update(['stage_number' => $stageNumber, 'stage_order' => $stageOrder]);
        }

        // Additional official RTM / HOP / 5 Regras de Ouro / 7 Dúvidas questions per stage
        $additionalChallenges = [
            // FASE 1: Chuva e Pista Molhada (Perguntas 2 e 3)
            [
                'code' => 'RTM-CHU-002',
                'track' => 'CHU',
                'stage_number' => 1,
                'stage_order' => 2,
                'title' => 'Distância de Seguimento sob Chuva Intensa',
                'scenario_context' => 'Você reduziu a velocidade do Bitrem na chuva forte, mas o spray de água do caminhão à frente reduz sua visibilidade da pista.',
                'question_prompt' => 'Qual é a regra defensiva do RTM para distância de seguimento em pista molhada?',
                'media_url' => 'bitrem_rain',
                'xp_reward' => 45,
                'rtm_hop_reference' => 'RTM Cap. 4.2 — Regra dos 6 Segundos em Pista Molhada',
                'technical_explanation' => 'Em piso molhado, a distância de frenagem de veículos pesados praticamente dobra. Ampliar o espaço para no mínimo 6 segundos garante tempo de reação e fuga da cortina de spray.',
                'hop_learning_note' => 'Espaço é a principal barreira física na rodovia: quanto maior a distância, maior a margem de erro absorvida.',
                'options' => [
                    ['A', 'Manter 2 segundos, igual em pista seca, para não perder o comboio', false, 'critical', 'Distância Insuficiente para Frenagem', 'A 60 km/h em pista molhada, 2 segundos não permitem parar um Bitrem carregado antes de uma colisão traseira.', 'aquaplaning_skid'],
                    ['B', 'Dobrar a distância de seguimento (mínimo 6 segundos) e manter farol baixo aceso', true, 'safe', 'Barreira de Distância Segura Aplicada!', 'Com 6 segundos ou mais de folga e farol baixo, você sai do spray denso e mantém frenagem progressiva e segura.', 'safe_rain_braking'],
                    ['C', 'Ligar o pisca-alerta em movimento e se aproximar para enxergar as lanternas do caminhão da frente', false, 'caution', 'Uso Indevido do Pisca-Alerta e Risco de Colisão', 'Pisca-alerta em movimento confunde outros condutores (indica veículo parado) e aproxima você da zona de impacto.', 'late_distance_risk'],
                ],
            ],
            [
                'code' => 'RTM-CHU-003',
                'track' => 'CHU',
                'stage_number' => 1,
                'stage_order' => 3,
                'title' => 'Tempestade com Visibilidade Quase Zero',
                'scenario_context' => 'A chuva vira temporal repentino com rajadas de vento e o limpador no máximo não consegue dar visibilidade da faixa.',
                'question_prompt' => 'Qual decisão protege você e terceiros quando a visibilidade cai drasticamente?',
                'media_url' => 'bitrem_rain',
                'xp_reward' => 50,
                'rtm_hop_reference' => 'RTM — Direito de Parada em Condições Climáticas Extremas',
                'technical_explanation' => 'Nunca estacione no acostamento com chuva forte (alto risco de colisão traseira por veículos desorientados). Reduza com segurança e aguarde a passagem do temporal em posto de apoio ou área segura fora da via.',
                'hop_learning_note' => 'A liderança apoia 100% a parada preventiva por clima severo. Comunique o CCO assim que estiver estacionado.',
                'options' => [
                    ['A', 'Parar imediatamente no acostamento mesmo sem recuo seguro', false, 'critical', 'Zona de Alto Risco de Abalroamento', 'Sob temporal, outros motoristas usam as luzes do acostamento como referência de faixa e podem colidir na traseira do veículo parado.', 'aquaplaning_skid'],
                    ['B', 'Reduzir progressivamente e buscar um ponto de apoio/posto seguro fora da pista até a visibilidade retornar', true, 'safe', 'Parada Preventiva Exemplar!', 'Aguardar em local seguro fora do fluxo da rodovia elimina o risco de engavetamento sob visibilidade zero.', 'safe_stop_rest'],
                    ['C', 'Ligar o farol alto para atravessar a chuva mais rápido', false, 'caution', 'Ofuscamento pela Cortina de Água', 'O farol alto reflete nas gotas de chuva e reduz ainda mais a sua própria visão da pista.', 'late_distance_risk'],
                ],
            ],

            // FASE 2: Zero Distração & 7 Dúvidas (Perguntas 2 e 3)
            [
                'code' => 'DIS-CEL-004',
                'track' => 'DIS',
                'stage_number' => 2,
                'stage_order' => 2,
                'title' => '7 Dúvidas que Geram Acidentes — "Dá Tempo de Passar?"',
                'scenario_context' => 'Você se aproxima de um cruzamento urbano movimentado com caminhão de entregas e o sinal acaba de ficar amarelo.',
                'question_prompt' => 'Diante da dúvida clássica "será que dá tempo de passar?", qual é a regra de ouro da Direção Defensiva?',
                'media_url' => 'urban_delivery_focus',
                'xp_reward' => 45,
                'rtm_hop_reference' => 'Direção Defensiva — As 7 Dúvidas que Geram Acidentes',
                'technical_explanation' => 'Sempre que surgir dúvida ("dá tempo?", "será que ele vai parar?", "será que cabe?"), a decisão segura é NUNCA arriscar. O amarelo indica atenção para parar com segurança, jamais para acelerar.',
                'hop_learning_note' => 'Na dúvida, reduza e pare com suavidade. Ganhar 30 segundos no semáforo nunca justifica um cruzamento em risco.',
                'options' => [
                    ['A', 'Acelerar para cruzar antes de fechar e evitar freada', false, 'critical', 'Risco Grave de Colisão Transversal', 'Motociclistas e pedestres costumam antecipar a saída no cruzamento. Avançar no amarelo é uma das maiores causas de sinistros urbanos.', 'distraction_alert'],
                    ['B', 'Na dúvida, reduzir com suavidade e parar antes da faixa de retenção', true, 'safe', 'Zero Dúvida, 100% Direção Defensiva!', 'Você aplicou a regra das 7 Dúvidas: eliminou a aposta e protegeu pedestres, motociclistas e sua equipe.', 'safe_urban_drive'],
                    ['C', 'Buzinar continuamente enquanto acelera pelo cruzamento', false, 'critical', 'Falsa Sensação de Prioridade', 'Buzina não substitui o freio e não garante que outros condutores consigam parar a tempo.', 'distraction_alert'],
                ],
            ],
            [
                'code' => 'DIS-CEL-005',
                'track' => 'DIS',
                'stage_number' => 2,
                'stage_order' => 3,
                'title' => 'Ajuste de GPS e Rádio em Movimento',
                'scenario_context' => 'Você precisa alterar o endereço da próxima entrega no coletor/GPS durante o deslocamento entre clientes.',
                'question_prompt' => 'Qual conduta garante atenção plena e conformidade com as 5 Regras de Ouro?',
                'media_url' => 'urban_delivery_focus',
                'xp_reward' => 45,
                'rtm_hop_reference' => '5 Regras de Ouro #2 — Zero Distração Visual, Manual e Cognitiva',
                'technical_explanation' => 'Digitar ou configurar rotas em movimento combina distração visual, manual e cognitiva. Programe sempre antes de sair ou estacione em local permitido (ou peça ao ajudante sem tirar o foco do motorista).',
                'hop_learning_note' => 'Preparar a rota antes de girar a chave transforma a direção em uma atividade muito mais calma e previsível.',
                'options' => [
                    ['A', 'Digitar rápido segurando o volante com uma mão em linha reta', false, 'critical', 'Três Tipos de Distração Simultâneos', 'Tirar olhos da via e mão do volante por 4 segundos já basta para atingir um veículo que freou à frente.', 'distraction_alert'],
                    ['B', 'Estacionar em local seguro antes de manusear o aparelho ou definir a rota antes da partida', true, 'safe', 'Foco Total Mantido na Direção!', 'Planejar a rota com o veículo parado elimina um dos maiores gatilhos de colisão traseira em entrega urbana.', 'safe_urban_drive'],
                    ['C', 'Colocar o coletor no colo para olhar para baixo apenas nos trechos retos', false, 'critical', 'Cegueira Situacional Total', 'Olhar para o colo retira completamente sua visão periférica da rua.', 'distraction_alert'],
                ],
            ],

            // FASE 4: Gestão de Fadiga (Perguntas 2 e 3)
            [
                'code' => 'RTM-FAD-003',
                'track' => 'FAD',
                'stage_number' => 4,
                'stage_order' => 2,
                'title' => 'Mitos sobre Combate ao Sono ao Volante',
                'scenario_context' => 'Durante uma conversa no pátio antes da viagem noturna, um colega diz que "café forte e energético resolvem qualquer cansaço na estrada".',
                'question_prompt' => 'De acordo com a Política de Fadiga RTM, qual afirmação é verdadeira?',
                'media_url' => 'night_highway_fatigue',
                'xp_reward' => 45,
                'rtm_hop_reference' => 'RTM — Fisiologia da Fadiga e Pausas Restauradoras',
                'technical_explanation' => 'Cafeína apenas mascara temporariamente a percepção de cansaço por curto período e pode causar rebote de sonolência. Apenas o sono e pausas reais restauram reflexos e atenção.',
                'hop_learning_note' => 'Dormir bem antes do turno e respeitar pausas obrigatórias é cuidado consigo mesmo e com sua família.',
                'options' => [
                    ['A', 'Energético elimina a necessidade de pausa de descanso na jornada', false, 'critical', 'Mito Perigoso — Efeito Rebote', 'Após o pico de cafeína, a queda de atenção pode provocar microssono repentino sem aviso.', 'fatigue_drift'],
                    ['B', 'Somente o descanso real (sono/pausa) elimina a fadiga; estimulantes apenas mascaram sintomas por minutos', true, 'safe', 'Conhecimento Correto sobre Fadiga!', 'Reconhecer limites biológicos é essencial para acionar a parada segura no momento certo.', 'safe_stop_rest'],
                    ['C', 'Ligar o ar-condicionado gelado no rosto garante direção segura por mais 2 horas', false, 'caution', 'Alívio Ilusório de Curta Duração', 'Frio ou música alta não restauram o tempo de reação do cérebro cansado.', 'fatigue_drift'],
                ],
            ],
            [
                'code' => 'RTM-FAD-004',
                'track' => 'FAD',
                'stage_number' => 4,
                'stage_order' => 3,
                'title' => 'Comunicação de Indisposição Antes de Iniciar Rota',
                'scenario_context' => 'Você passou a noite em claro cuidando de um familiar doente e acorda muito cansado para assumir o Bitrem às 06h.',
                'question_prompt' => 'Qual é a postura alinhada à cultura HOP e ao RTM antes de pegar a chave?',
                'media_url' => 'night_highway_fatigue',
                'xp_reward' => 50,
                'rtm_hop_reference' => 'HOP & RTM — Aptidão para o Trabalho (Fit for Duty)',
                'technical_explanation' => 'Dirigir privado de sono equivale em perda de reflexos a dirigir alcoolizado. Comunicar imediatamente a liderança antes de sair permite remanejamento seguro sem expor ninguém a risco fatal.',
                'hop_learning_note' => 'Na cultura HOP, avisar que não está apto hoje é ato de coragem e responsabilidade — jamais motivo de punição.',
                'options' => [
                    ['A', 'Assumir a viagem em silêncio para não atrapalhar a escala do dia', false, 'critical', 'Exposição Extrema a Acidente Grave', '18 horas acordado já reduz os reflexos de forma equivalente à embriaguez ao volante.', 'fatigue_drift'],
                    ['B', 'Comunicar transparentemente à liderança antes de sair que não está em condições seguras para dirigir', true, 'safe', 'Decisão Responsável — Fit for Duty!', 'Transparência antes da partida permite que a operação ajuste a escala com segurança total.', 'safe_stop_rest'],
                    ['C', 'Sair dirigindo devagar e ver até onde consegue aguentar na rodovia', false, 'critical', 'Risco Incontrolável em Rota', 'Iniciar a viagem já fatigado coloca você no risco antes mesmo de encontrar um ponto seguro de parada.', 'fatigue_drift'],
                ],
            ],

            // FASE 5: Controle de Velocidade (Perguntas 2 e 3)
            [
                'code' => 'RTM-VEL-005',
                'track' => 'VEL',
                'stage_number' => 5,
                'stage_order' => 2,
                'title' => 'Centro de Gravidade Alto em Curvas e Rotatórias',
                'scenario_context' => 'Caminhão carregado com paletes de bebidas aproximando-se de uma alça de acesso em curva fechada.',
                'question_prompt' => 'Por que o RTM exige redução antecipada ANTES da entrada da curva?',
                'media_url' => 'highway_slope_braking',
                'xp_reward' => 45,
                'rtm_hop_reference' => 'RTM — Estabilidade Lateral e Prevenção de Tombamento',
                'technical_explanation' => 'Cargas de bebidas possuem alto peso e centro de gravidade elevado. Entrar acima da velocidade segura ou frear bruscamente já dentro da curva gera força centrífuga capaz de tombar a composição.',
                'hop_learning_note' => 'Regra prática: reduza a velocidade na reta ANTES da curva e mantenha tração suave durante o contorno.',
                'options' => [
                    ['A', 'Frear bruscamente apenas no meio da curva se sentir a carroceria inclinar', false, 'critical', 'Risco Crítico de Tombamento Lateral', 'Frenagem brusca no meio da curva transfere peso de forma abrupta e potencializa o tombamento.', 'aquaplaning_skid'],
                    ['B', 'Reduzir a velocidade ANTES de entrar na curva, respeitando o centro de gravidade elevado da carga', true, 'safe', 'Contorno Estável e Zero Tombamento!', 'Entrar na curva na velocidade controlada mantém todos os pneus firmes e a carga perfeitamente estável.', 'safe_rain_braking'],
                    ['C', 'Manter a velocidade máxima da rodovia se o asfalto estiver seco', false, 'caution', 'Excesso de Força Centrífuga', 'Mesmo em asfalto seco, curvas e alças exigem velocidade muito inferior ao limite da reta.', 'late_distance_risk'],
                ],
            ],
            [
                'code' => 'RTM-VEL-006',
                'track' => 'VEL',
                'stage_number' => 5,
                'stage_order' => 3,
                'title' => 'Telemetria e Pressão de Horário na Entrega',
                'scenario_context' => 'O trânsito atrasou sua rota em 20 minutos e faltam 3 clientes antes do fechamento do recebimento.',
                'question_prompt' => 'Como agir diante do atraso sem violar as regras de velocidade do RTM?',
                'media_url' => 'highway_slope_braking',
                'xp_reward' => 50,
                'rtm_hop_reference' => 'RTM Telemetria & HOP — Segurança Acima do Prazo',
                'technical_explanation' => 'Acelerar acima do limite para "tirar atraso" economiza poucos minutos e multiplica exponencialmente o risco de colisão fatal. Comunique o time de distribuição (com veículo parado) para replanejamento.',
                'hop_learning_note' => 'Nenhum indicador de entrega vale ultrapassar limites de velocidade. A prioridade número 1 é voltar seguro para casa.',
                'options' => [
                    ['A', 'Rodar 15 km/h acima do limite nos trechos sem radar para compensar o atraso', false, 'critical', 'Violação Grave de Limite Operacional', 'Excesso de velocidade reduz o campo visual e eleva drasticamente a gravidade de qualquer impacto.', 'aquaplaning_skid'],
                    ['B', 'Manter estritamente o limite de velocidade e alinhar eventual reprogramação com a central em parada segura', true, 'safe', 'Prioridade Total à Vida!', 'Você manteve a condução defensiva sob pressão de tempo e acionou a operação de forma estruturada.', 'safe_rain_braking'],
                    ['C', 'Reduzir a distância para o carro da frente para forçar passagem mais rápido', false, 'critical', 'Direção Agressiva e Risco de Engavetamento', 'Pressionar outros veículos elimina qualquer margem de frenagem em emergência.', 'late_distance_risk'],
                ],
            ],

            // FASE 7: Cultura HOP & 5 Regras de Ouro (Perguntas 2 e 3)
            [
                'code' => 'HOP-BAR-006',
                'track' => 'HOP',
                'stage_number' => 7,
                'stage_order' => 2,
                'title' => 'Manobra em Ré com Auxílio do Ajudante',
                'scenario_context' => 'É necessário manobrar o caminhão de entrega em marcha à ré na entrada estreita de um supermercado com fluxo de clientes.',
                'question_prompt' => 'Qual é o posicionamento obrigatório do ajudante segundo as 5 Regras de Ouro e o RTM?',
                'media_url' => 'dock_hop_decision',
                'xp_reward' => 50,
                'rtm_hop_reference' => 'RTM Manobra Segura em Ré — Regra do Contato Visual Contínuo',
                'technical_explanation' => 'O ajudante deve ficar fora da trajetória do veículo, sempre visível pelo retrovisor esquerdo do motorista. Se o motorista perder o contato visual com o ajudante por 1 segundo, deve PARAR imediatamente.',
                'hop_learning_note' => 'Combinado claro antes da manobra salva vidas: sem contato visual no retrovisor = veículo parado!',
                'options' => [
                    ['A', 'O ajudante fica diretamente atrás do baú gritando instruções de distância', false, 'critical', 'Zona Mortal de Esmagamento e Ponto Cego', 'Ficar atrás do caminhão coloca o colega no ponto cego total do motorista com risco fatal de esmagamento.', 'load_shift_hazard'],
                    ['B', 'O ajudante posiciona-se lateralmente no campo visual do retrovisor; se sumir da vista, o motorista para imediatamente', true, 'safe', 'Manobra Segura com Contato Visual 100%!', 'Regra de ouro cumprida: zero ponto cego e controle compartilhado entre motorista e ajudante.', 'safe_stop_rest'],
                    ['C', 'O motorista manobra sozinho usando apenas o alarme sonoro de ré', false, 'caution', 'Barreira Insuficiente em Área com Pedestres', 'O alarme sonoro alerta, mas não elimina pontos cegos atrás do baú.', 'load_shift_hazard'],
                ],
            ],
            [
                'code' => 'HOP-BAR-007',
                'track' => 'HOP',
                'stage_number' => 7,
                'stage_order' => 3,
                'title' => 'Princípio Central da Cultura HOP na Operação',
                'scenario_context' => 'Durante o carregamento no CDD, você percebe um palete rachado que quase tombou ao ser erguido, mas ninguém se machucou (quase acidente).',
                'question_prompt' => 'Segundo o HOP (Desempenho Humano e Organizacional), qual deve ser a reação ideal?',
                'media_url' => 'dock_hop_decision',
                'xp_reward' => 55,
                'rtm_hop_reference' => 'HOP — Aprender Antes que o Acidente Aconteça (Reportar Quase Acidentes)',
                'technical_explanation' => 'No HOP, erros acontecem e quase acidentes são presentes de aprendizado valiosos! Reportar a falha no palete permite substituir o lote defeituoso e fortalecer a barreira antes que alguém se fira.',
                'hop_learning_note' => 'Segurança não é ausência de relatos, mas presença de barreiras fortes e diálogo aberto com a liderança.',
                'options' => [
                    ['A', 'Não comentar com ninguém já que ninguém se machucou e seguir o carregamento', false, 'caution', 'Oportunidade de Prevenção Perdida', 'Ocultar quase acidentes deixa a armadilha ativa para o próximo colega do turno seguinte.', 'load_shift_hazard'],
                    ['B', 'Segregar o palete danificado e relatar o quase acidente para corrigir a causa e proteger todo o time', true, 'safe', 'Embaixador da Cultura HOP!', 'Você transformou um sinal fraco em aprendizado coletivo e fortaleceu a barreira física do CDD.', 'safe_stop_rest'],
                    ['C', 'Culpar o operador anterior e empurrar o palete rachado para o fundo do caminhão', false, 'critical', 'Culpa Não Corrige o Risco e Agrava o Perigo', 'Colocar palete rachado no caminhão gera risco grave de queda de carga durante a rota ou descarga.', 'load_shift_hazard'],
                ],
            ],
        ];

        foreach ($additionalChallenges as $item) {
            $challenge = Challenge::query()->updateOrCreate(
                ['code' => $item['code']],
                [
                    'safety_track_id' => $tracks[$item['track']]->id,
                    'version' => 1,
                    'modality' => 'daily_scenario',
                    'stage_number' => $item['stage_number'],
                    'stage_order' => $item['stage_order'],
                    'title' => $item['title'],
                    'scenario_context' => $item['scenario_context'],
                    'question_prompt' => $item['question_prompt'],
                    'media_type' => 'svg_scene',
                    'media_url' => $item['media_url'],
                    'difficulty' => 'intermediario',
                    'xp_reward' => $item['xp_reward'],
                    'estimated_seconds' => 45,
                    'rtm_hop_reference' => $item['rtm_hop_reference'],
                    'technical_explanation' => $item['technical_explanation'],
                    'hop_learning_note' => $item['hop_learning_note'],
                    'is_daily_featured' => false,
                    'status' => 'validated',
                    'validated_by' => $validator?->id,
                    'validated_at' => now()->subDays(5),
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

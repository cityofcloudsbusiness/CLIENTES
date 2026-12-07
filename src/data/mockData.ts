import {
  DiagnosticSpotlightCard,
  ExamCatalogItem,
  ExamCategoryFilter,
  HeroStatItem,
  PetSpeciesFilter,
  ReviewItem,
  StructurePhotoItem,
  TurnaroundFilter,
} from '@/types';

export const LAB_CONFIG = {
  brandName: 'Animal Lab',
  brandSubtitle: 'Centro de Diagnóstico Veterinário',
  cityState: 'Araguari — MG',
  addressShort: 'Av. Minas Gerais, 2526 — Loja 06, Centro',
  addressFull: 'Av. Minas Gerais, 2526 — Loja 06, Centro, Araguari - MG, CEP 38440-042',
  phoneDisplay: '(34) 3246-3013',
  phoneHref: 'tel:+553432463013',
  whatsappNumber: '5534997983013',
  whatsappDisplay: '(34) 99798-3013',
  email: 'animal-lab@hotmail.com',
  instagramHandle: '@animal.lab.araguari',
  instagramUrl: 'https://www.instagram.com/animal.lab.araguari/',
  mapsUrl: 'https://maps.app.goo.gl/n2We6xPxC8psXbgbA',
  openingHours: 'Segunda a Sexta: 08h às 18h',
  weekendNote: 'Sábados e Domingos: Fechado',
  googleRating: '4.8',
  accreditedPlans: ['Petlove Saúde', 'Pet Life', 'CatLife'],
};

export const HERO_ROTATED_PHRASES: string[] = [
  'Exames laboratoriais e Raio-X digital com manejo calmo e sem estresse para o seu pet.',
  'Resultados precisos e laudos ágeis para tutores e médicos veterinários de Araguari.',
  'Credenciado Petlove Saúde, Pet Life e CatLife — atendimento de segunda a sexta, das 08h às 18h.',
];

export const HERO_STATS: HeroStatItem[] = [
  {
    value: '4.8★',
    label: 'Avaliação Google',
    sublabel: 'Confiança local',
  },
  {
    value: '+40',
    label: 'Tipos de Exames',
    sublabel: 'Lab & Imagem',
  },
  {
    value: 'Raio-X',
    label: 'Sala Própria',
    sublabel: 'Sem sedação desnecessária',
  },
  {
    value: 'Planos',
    label: 'Petlove & Pet Life',
    sublabel: 'Rede credenciada',
  },
];

export const DIAGNOSTIC_SPOTLIGHTS: DiagnosticSpotlightCard[] = [
  {
    id: 'spot-raiox',
    title: 'Radiologia Veterinária',
    subtitle:
      'Sala própria de Raio-X em Araguari com equipe paciente e treinada — priorizamos exames tranquilos, evitando sedação em pets dóceis.',
    tag: 'DIAGNÓSTICO POR IMAGEM',
    highlightMetric: 'Sala Exclusiva',
    image: '/images/sala-raiox.jpg',
    imageAlt: 'Sala equipada de Raio-X veterinário na Animal Lab em Araguari',
    accentColor: '#0B8DF5',
    whatsappPrompt:
      'Olá, Animal Lab! Gostaria de agendar um exame de Raio-X veterinário e saber orientações de preparo.',
  },
  {
    id: 'spot-lab',
    title: 'Análises Clínicas & Coleta',
    subtitle:
      'Hemograma completo, perfis bioquímicos renais e hepáticos, urinálise e parasitológicos com coleta dedicada, controle rigoroso de amostra e laudo confiável.',
    tag: 'LABORATÓRIO PRÓPRIO',
    highlightMetric: 'Sala de Coleta',
    image: '/images/sala-coleta.jpg',
    imageAlt: 'Sala de coleta e atendimento clínico equipada na Animal Lab em Araguari',
    accentColor: '#1D3E8A',
    whatsappPrompt:
      'Olá, Animal Lab! Preciso realizar exames laboratoriais de sangue para o meu pet. Como funciona o agendamento e jejum?',
  },
  {
    id: 'spot-planos',
    title: 'Ultrassonografia & Imagem',
    subtitle:
      'Sala própria de ultrassom com calha acolchoada para conforto do animal durante o exame abdominal ou gestacional, atendendo particular e planos Petlove e Pet Life.',
    tag: 'ULTRASSOM VETERINÁRIO',
    highlightMetric: 'Exame Indolor',
    image: '/images/sala-ultrassom.jpg',
    imageAlt: 'Sala própria de ultrassonografia veterinária da Animal Lab em Araguari',
    accentColor: '#B83B24',
    whatsappPrompt:
      'Olá, Animal Lab! Gostaria de agendar uma ultrassonografia veterinária e confirmar valores ou cobertura do plano pet.',
  },
];

export const STRUCTURE_GALLERY: StructurePhotoItem[] = [
  {
    id: 'str-fachada',
    title: 'Fachada na Av. Minas Gerais',
    tag: 'AV. MINAS GERAIS, 2526',
    caption:
      'Localização central em Araguari com entrada direta pela calçada, facilitando o desembarque de cães grandes, idosos ou gatos em caixa de transporte.',
    image: '/images/fachada.jpg',
    alt: 'Fachada oficial da Animal Lab Centro de Diagnóstico Veterinário em Araguari',
    spanClass: 'lg:col-span-7',
  },
  {
    id: 'str-raiox',
    title: 'Sala de Raio-X Veterinário',
    tag: 'RADIOLOGIA PRÓPRIA',
    caption:
      'Ambiente climatizado e equipado com aparelho radiográfico dedicado e mesa apropriada para posicionamento seguro e calmo do seu animal.',
    image: '/images/sala-raiox.jpg',
    alt: 'Sala de Radiologia e Raio-X da Animal Lab',
    spanClass: 'lg:col-span-5',
  },
  {
    id: 'str-ultrassom',
    title: 'Sala de Ultrassonografia',
    tag: 'IMAGEM EM TEMPO REAL',
    caption:
      'Equipamento de ultrassom próprio e calha acolchoada projetada para manter o pet confortável e relaxado durante toda a avaliação abdominal ou gestacional.',
    image: '/images/sala-ultrassom.jpg',
    alt: 'Sala de Ultrassonografia da Animal Lab com aparelho e mesa acolchoada',
    spanClass: 'lg:col-span-4',
  },
  {
    id: 'str-coleta',
    title: 'Sala de Coleta & Procedimentos',
    tag: 'BIOSSEGURANÇA',
    caption:
      'Mesa de inox higienizada, materiais organizados e divisória técnica em vidro para coletas de sangue, urina e raspados rápidos e seguros.',
    image: '/images/sala-coleta.jpg',
    alt: 'Sala de coleta e atendimento técnico da Animal Lab',
    spanClass: 'lg:col-span-4',
  },
  {
    id: 'str-recepcao',
    title: 'Recepção Climatizada e Organizada',
    tag: 'ACOLHIMENTO REAL',
    caption:
      'Espera limpa, bem iluminada e tranquila pensada para reduzir a ansiedade de cães e gatos antes da coleta ou exame de imagem.',
    image: '/images/recepcao.jpg',
    alt: 'Recepção interna da Animal Lab com cadeiras azuis e ambiente limpo',
    spanClass: 'lg:col-span-4',
  },
];

export const EXAM_CATEGORY_OPTIONS: ExamCategoryFilter[] = [
  'Todos',
  'Laboratorial & Sangue',
  'Raio-X & Imagem',
  'Check-up & Pré-Operatório',
  'Testes Rápidos & Patologia',
];

export const TURNAROUND_OPTIONS: TurnaroundFilter[] = [
  'Todos',
  'Resultado no Mesmo Dia',
  'Laudo Rápido (Imagem)',
  'Análise Especializada',
];

export const SPECIES_OPTIONS: PetSpeciesFilter[] = [
  'Todos',
  'Cães',
  'Gatos',
  'Cães & Gatos',
];

export const EXAM_CATALOG_ITEMS: ExamCatalogItem[] = [
  {
    id: 'ex-hemograma',
    code: 'LAB-01',
    title: 'Hemograma Completo Veterinário',
    subtitle: 'Avaliação detalhada de série vermelha, leucócitos e plaquetas',
    category: 'Laboratorial & Sangue',
    turnaround: 'Resultado no Mesmo Dia',
    species: 'Cães & Gatos',
    slaLabel: 'Laudo no mesmo dia',
    fastingNote: 'Jejum leve recomendado (4h a 6h)',
    badgeText: 'Mais Solicitado',
    acceptsPetPlan: true,
    image: '/images/sala-coleta.jpg',
    tags: ['Anemia', 'Infecções', 'Plaquetas', 'Check-up', 'Petlove / Pet Life'],
    shortMetrics: [
      { label: 'Coleta', value: '5 a 10 min' },
      { label: 'Laudo', value: 'Mesmo dia' },
      { label: 'Convênios', value: 'Aceito' },
    ],
    description:
      'Exame fundamental para detectar anemias, processos infecciosos, inflamações, doença do carrapato e acompanhar a saúde geral de cães e gatos em qualquer fase da vida.',
    preparation:
      'Recomenda-se jejum alimentar de 4 a 6 horas (água à vontade). Traga o pedido do seu médico veterinário, caso possua.',
    includedItems: [
      'Coleta delicada com manejo voltado para o bem-estar do pet',
      'Análise de eritrograma, leucograma e contagem plaquetária',
      'Envio digital do laudo para o tutor e para o veterinário solicitante',
    ],
  },
  {
    id: 'ex-raiox',
    code: 'IMG-01',
    title: 'Raio-X Digital Veterinário',
    subtitle: 'Radiografias torácicas, abdominais, ortopédicas e de coluna',
    category: 'Raio-X & Imagem',
    turnaround: 'Laudo Rápido (Imagem)',
    species: 'Cães & Gatos',
    slaLabel: 'Agendamento ágil',
    fastingNote: 'Sem sedação em pets dóceis',
    badgeText: 'Sala Própria',
    acceptsPetPlan: true,
    image: '/images/sala-raiox.jpg',
    tags: ['Fraturas', 'Tórax', 'Coluna', 'Manejo Calmo', 'Sem Sedação'],
    shortMetrics: [
      { label: 'Sala', value: 'Equipamento Próprio' },
      { label: 'Manejo', value: 'Paciente e Seguro' },
      { label: 'Imagem', value: 'Alta Nitidez' },
    ],
    description:
      'Indicado para investigar fraturas, dores articulares, alterações cardíacas ou pulmonares, ingestão de corpos estranhos e acompanhamento gestacional. Nossa equipe é reconhecida pela paciência para realizar o exame sem sedação sempre que o pet permite.',
    preparation:
      'Em exames de rotina normalmente não há jejum obrigatório; para radiografias abdominais específicas, confirmamos o preparo pelo WhatsApp ao agendar.',
    includedItems: [
      'Posicionamento cuidadoso acompanhado pela equipe técnica',
      'Imagens radiográficas em alta definição para avaliação clínica',
      'Entrega digital rápida para encaminhamento ao veterinário',
    ],
  },
  {
    id: 'ex-bioquimico',
    code: 'LAB-02',
    title: 'Perfil Bioquímico Renal & Hepático',
    subtitle: 'Ureia, Creatinina, ALT, FA, Proteínas Totais e Glicemia',
    category: 'Laboratorial & Sangue',
    turnaround: 'Resultado no Mesmo Dia',
    species: 'Cães & Gatos',
    slaLabel: 'Laudo no mesmo dia',
    fastingNote: 'Jejum alimentar de 8 horas',
    badgeText: 'Essencial Idosos',
    acceptsPetPlan: true,
    image: '/images/sala-coleta.jpg',
    tags: ['Função Renal', 'Função Hepática', 'Gatos Idosos', 'Cães Seniores'],
    shortMetrics: [
      { label: 'Jejum', value: '8 horas (água livre)' },
      { label: 'Laudo', value: 'Mesmo dia' },
      { label: 'Precisão', value: 'Controle Clínico' },
    ],
    description:
      'Avalia o funcionamento dos rins, fígado e metabolismo do animal. Indispensável em gatos acima de 7 anos, cães idosos, acompanhamento de medicações contínuas e suspeitas de doenças metabólicas.',
    preparation:
      'Jejum alimentar de 8 horas antes da coleta (manter água fresca disponível normalmente).',
    includedItems: [
      'Dosagem completa de marcadores renais (Ureia e Creatinina)',
      'Painel hepático completo (ALT/TGP, Fosfatase Alcalina, Albumina)',
      'Possibilidade de combinar na mesma coleta com o Hemograma',
    ],
  },
  {
    id: 'ex-ultrassom',
    code: 'IMG-02',
    title: 'Ultrassonografia Veterinária',
    subtitle: 'Avaliação abdominal completa e diagnóstico gestacional',
    category: 'Raio-X & Imagem',
    turnaround: 'Laudo Rápido (Imagem)',
    species: 'Cães & Gatos',
    slaLabel: 'Com hora marcada',
    fastingNote: 'Jejum de 6h a 8h + bexiga cheia',
    badgeText: 'Imagem Não Invasiva',
    acceptsPetPlan: true,
    image: '/images/sala-ultrassom.jpg',
    tags: ['Abdômen', 'Gestação', 'Rins e Bexiga', 'Indolor'],
    shortMetrics: [
      { label: 'Procedimento', value: '100% Indolor' },
      { label: 'Preparo', value: 'Jejum + Bexiga' },
      { label: 'Agendamento', value: 'Via WhatsApp' },
    ],
    description:
      'Exame seguro e não invasivo que permite visualizar órgãos internos em tempo real (fígado, rins, baço, bexiga, estômago e útero) para diagnósticos precisos e acompanhamento pré-natal.',
    preparation:
      'Jejum alimentar de 6 a 8 horas e evitar que o pet urine nas 2 horas anteriores ao exame. Confirmamos o protocolo exato na confirmação do horário.',
    includedItems: [
      'Exame realizado em sala tranquila com manejo acolhedor',
      'Avaliação detalhada de órgãos abdominais ou acompanhamento gestacional',
      'Laudo descritivo e imagens entregues em formato digital',
    ],
  },
  {
    id: 'ex-preop',
    code: 'CHK-01',
    title: 'Painel Pré-Operatório & Check-up Anual',
    subtitle: 'Combo de segurança para cirurgias, castrações e prevenção',
    category: 'Check-up & Pré-Operatório',
    turnaround: 'Resultado no Mesmo Dia',
    species: 'Cães & Gatos',
    slaLabel: 'Pronto para o cirurgião',
    fastingNote: 'Jejum alimentar de 8 horas',
    badgeText: 'Custo-Benefício',
    acceptsPetPlan: true,
    image: '/images/recepcao.jpg',
    tags: ['Castração', 'Cirurgia Segura', 'Check-up', 'Combo Completo'],
    shortMetrics: [
      { label: 'Coleta Única', value: 'Menos estresse' },
      { label: 'Laudo', value: 'Digital Ágil' },
      { label: 'Envio', value: 'Direto ao Vet' },
    ],
    description:
      'Reúne os exames de sangue essenciais solicitados antes de anestesias, limpezas de tártaro, castrações ou check-ups anuais, em uma única coleta rápida e com preço justo.',
    preparation:
      'Jejum alimentar de 8 horas, com água liberada. Envie a guia do veterinário pelo WhatsApp para montarmos o orçamento exato.',
    includedItems: [
      'Hemograma completo + perfil bioquímico renal e hepático',
      'Coleta única pensada para reduzir o desconforto do animal',
      'Integração rápida com a clínica ou cirurgião responsável em Araguari',
    ],
  },
  {
    id: 'ex-testes',
    code: 'PAT-01',
    title: 'Testes Rápidos, Urinálise & Dermatologia',
    subtitle: 'Leishmaniose, Erliquiose, FIV/FeLV, Cinomose, Urina e Raspado',
    category: 'Testes Rápidos & Patologia',
    turnaround: 'Análise Especializada',
    species: 'Cães & Gatos',
    slaLabel: 'Triagem precisa',
    fastingNote: 'Orientação conforme o exame',
    badgeText: 'Diagnóstico Direcionado',
    acceptsPetPlan: true,
    image: '/images/fachada-rua.jpg',
    tags: ['Leishmaniose', 'FIV / FeLV', 'Doença do Carrapato', 'Urinálise', 'Pele'],
    shortMetrics: [
      { label: 'Testes', value: 'Alta Sensibilidade' },
      { label: 'Espécies', value: 'Cães e Gatos' },
      { label: 'Suporte', value: 'Orientação Coleta' },
    ],
    description:
      'Bateria direcionada para doenças infecciosas de alta relevância na região (como Leishmaniose, Erliquiose, Cinomose, Parvovirose e FIV/FeLV felino), além de urinálise, coproparasitológico e exames dermatológicos.',
    preparation:
      'Varia conforme o material (sangue, urina, fezes ou pele). Nossa recepção orienta o passo a passo antes da vinda ao laboratório.',
    includedItems: [
      'Kits diagnósticos confiáveis e análise microscópica criteriosa',
      'Avaliação de urina, fezes e raspados cutâneos para alergias e fungos',
      'Laudo claro para iniciar o tratamento correto sem demora',
    ],
  },
];

export const AUTHORITY_PILLARS = [
  {
    title: 'Manejo Calmo e Sem Sedação Desnecessária',
    description:
      'Tratamos cada pet com paciência e respeito. Em exames como o Raio-X, nossa equipe se dedica ao posicionamento gentil para evitar sedações em animais dóceis.',
  },
  {
    title: 'Estrutura Limpa, Climatizada e Organizada',
    description:
      'Recepção confortável e sala própria de radiologia na Av. Minas Gerais, preparadas com biossegurança para acolher cães e gatos com tranquilidade.',
  },
  {
    title: 'Agilidade nos Laudos e Preço Justo',
    description:
      'Sabemos que quem aguarda um exame quer respostas rápidas. Entregamos resultados confiáveis com excelente custo-benefício e comunicação direta via WhatsApp.',
  },
  {
    title: 'Rede Credenciada de Planos Pet',
    description:
      'Atendimento particular acessível e credenciamento ativo em grandes planos de saúde veterinária como Petlove Saúde, Pet Life e CatLife.',
  },
];

export const GOOGLE_REVIEWS: ReviewItem[] = [
  {
    id: 'rev-1',
    author: 'Tutora Verificada • Google',
    petInfo: 'Exame de Raio-X em cão dócil',
    rating: 5,
    highlight: 'Raio-X feito com paciência e sem precisar sedar',
    quote:
      'Atendimento impecável! Consegui fazer o exame de Raio-X do meu cachorro sem precisar de sedação porque a equipe teve toda a paciência, carinho e competência para posicionar ele com calma.',
    serviceTag: 'Raio-X Veterinário',
  },
  {
    id: 'rev-2',
    author: 'Cliente Local • Araguari',
    petInfo: 'Exames laboratoriais',
    rating: 5,
    highlight: 'Ambiente super limpo, organizado e atendimento ágil',
    quote:
      'Local extremamente limpo, organizado e estruturado para receber os pets com segurança. Fomos muito bem atendidos desde a recepção e o resultado saiu com muita agilidade.',
    serviceTag: 'Análises Clínicas',
  },
  {
    id: 'rev-3',
    author: 'Tutora de Pet • Google',
    petInfo: 'Check-up e exames de rotina',
    rating: 5,
    highlight: 'Equipe atenciosa e preço justo',
    quote:
      'Profissionais super cuidadosos e gentis com os animais. Explicam tudo direitinho, têm preço justo e ainda aceitam plano de saúde pet. Recomendo demais em Araguari!',
    serviceTag: 'Atendimento & Convênios',
  },
];

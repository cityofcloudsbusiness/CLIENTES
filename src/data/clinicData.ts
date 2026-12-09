import {
  CatalogItem,
  GalleryPhoto,
  HeroMetric,
  ServiceCategory,
  PetTarget,
  SpotlightCard,
  TestimonialItem,
} from '@/types';

export const CLINIC_CONFIG = {
  siteUrl: 'https://siteteste3.cityofclouds.com.br',
  brandName: 'Clube do Cão',
  brandSubtitle: 'Clínica Veterinária e Pet Shop',
  cityState: 'Araguari — MG',
  addressShort: 'Rua Uberaba, 305 — Centro',
  addressFull: 'Rua Uberaba, 305 — Centro, Araguari - MG, CEP 38440-252',
  phoneDisplay: '(34) 3246-6087',
  phoneHref: 'tel:+553432466087',
  whatsappNumber: '5534988587525',
  whatsappDisplay: '(34) 98858-7525',
  secondaryPhoneDisplay: '(34) 98887-2812',
  secondaryPhoneHref: 'tel:+5534988872812',
  instagramHandle: '@clubedocaoclinicaveterinaria',
  instagramUrl: 'https://www.instagram.com/clubedocaoclinicaveterinaria/',
  facebookUrl: 'https://www.facebook.com/clubedocaoclinicaveterinariaa/',
  mapsQueryUrl:
    'https://www.google.com/maps/search/?api=1&query=Rua+Uberaba+305+Centro+Araguari+MG+38440-252',
  openingHoursWeek: 'Segunda a Sexta: 08h às 18h15',
  openingHoursSat: 'Sábado: 08h às 14h',
  openingHoursSummary: 'Seg–Sex 08h–18h15 • Sáb 08h–14h',
  weekendNote: 'Domingos e feriados: Fechado',
};

export const HERO_ROTATED_PHRASES: string[] = [
  'Atendimento clínico veterinário ético, exames, vacinas, banho e tosa e pet shop completo no Centro de Araguari.',
  'Rações Super Premium, acessórios, farmácia veterinária e cuidado acolhedor para cães e gatos em um só lugar.',
  'Consulte horários pelo WhatsApp (34) 98858-7525 ou visite nossa loja na Rua Uberaba, 305.',
];

export const HERO_METRICS: HeroMetric[] = [
  {
    value: 'Clínica',
    label: 'Consultas & Vacinas',
    sublabel: 'Diagnóstico ético',
  },
  {
    value: 'Estética',
    label: 'Banho & Tosa',
    sublabel: 'Manejo carinhoso',
  },
  {
    value: 'Pet Shop',
    label: 'Rações & Acessórios',
    sublabel: 'Premier, Golden e mais',
  },
  {
    value: 'Centro',
    label: 'Rua Uberaba, 305',
    sublabel: 'Seg a Sáb em Araguari',
  },
];

export const SERVICE_SPOTLIGHTS: SpotlightCard[] = [
  {
    id: 'spot-clinica',
    title: 'Clínica Veterinária & Vacinas',
    subtitle:
      'Consultas clínicas, avaliação preventiva, protocolos vacinais completos, exames laboratoriais e acompanhamento dedicado para cães e gatos.',
    tag: 'SAÚDE VETERINÁRIA',
    metric: 'Atendimento Ético',
    image: '/images/atendimento-veterinario.webp',
    imageWidth: 382,
    imageHeight: 510,
    imageAlt:
      'Atendimento veterinário acolhedor com Pastor Alemão na Clínica Clube do Cão em Araguari',
    accentColor: '#256EE8',
    whatsappPrompt:
      'Olá, Clube do Cão! Gostaria de agendar uma consulta veterinária ou vacinação para o meu pet.',
  },
  {
    id: 'spot-banho',
    title: 'Banho, Tosa & Bem-Estar',
    subtitle:
      'Higienização completa, tosa na tesoura ou máquina conforme a raça, hidratação dos pelos e cuidado gentil para deixar seu pet cheiroso e relaxado.',
    tag: 'ESTÉTICA ANIMAL',
    metric: 'Carinho em Cada Banho',
    image: '/images/schnauzers-recepcao.webp',
    imageWidth: 385,
    imageHeight: 510,
    imageAlt:
      'Dois cães Schnauzer recém-tosados e com bandanas nas cadeiras turquesa da Clube do Cão',
    accentColor: '#EC3B84',
    whatsappPrompt:
      'Olá, Clube do Cão! Gostaria de verificar horários disponíveis para banho e tosa.',
  },
  {
    id: 'spot-petshop',
    title: 'Pet Shop, Rações & Farmácia',
    subtitle:
      'Ampla linha de rações Super Premium e Premium (PremieR, Golden e mais), medicamentos veterinários, caminhas, caixas de transporte e acessórios.',
    tag: 'PET SHOP COMPLETO',
    metric: 'Nutrição & Acessórios',
    image: '/images/loja-petshop.webp',
    imageWidth: 680,
    imageHeight: 510,
    imageAlt:
      'Interior do Pet Shop Clube do Cão com caminhas, arranhadores, shampoos e farmácia veterinária',
    accentColor: '#1BA7C0',
    whatsappPrompt:
      'Olá, Clube do Cão! Gostaria de consultar preços e disponibilidade de rações ou produtos do pet shop.',
  },
];

export const CATALOG_CATEGORIES: ServiceCategory[] = [
  'Todos',
  'Clínica Veterinária',
  'Vacinação & Exames',
  'Banho & Tosa',
  'Rações & Pet Shop',
];

export const CATALOG_PET_TARGETS: PetTarget[] = [
  'Todos',
  'Cães',
  'Gatos',
  'Cães e Gatos',
];

export const CLINIC_CATALOG_ITEMS: CatalogItem[] = [
  {
    id: 'cat-consulta',
    code: 'VET-01',
    title: 'Consulta Clínica Veterinária',
    category: 'Clínica Veterinária',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Avaliação Completa',
    summary:
      'Exame físico minucioso, escuta atenta do tutor e conduta diagnóstica transparente para prevenção ou tratamento.',
    details:
      'Realizamos avaliação clínica geral de filhotes, adultos e idosos, orientando exames complementares quando necessários, prescrição segura e retorno acompanhado.',
    careNote: 'Traga a carteirinha de vacinação e exames anteriores, se houver.',
    includes: [
      'Avaliação clínica completa e ausculta',
      'Orientação nutricional e preventiva',
      'Prescrição médica veterinária individualizada',
    ],
  },
  {
    id: 'cat-vacinas',
    code: 'VAC-01',
    title: 'Protocolo de Vacinação Essencial',
    category: 'Vacinação & Exames',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Imunização Segura',
    summary:
      'Vacinas importadas com armazenamento controlado para proteção contra cinomose, parvovirose, raiva e doenças felinas.',
    details:
      'Antes de aplicar qualquer dose, o médico veterinário avalia a saúde geral do animal para garantir que o sistema imunológico responda com segurança e eficácia.',
    careNote: 'O pet precisa estar saudável, sem febre ou diarreia no dia da vacina.',
    includes: [
      'Polivalente canina (V8/V10) e felina (V3/V4/V5)',
      'Vacina Antirrábica anual',
      'Registro atualizado na carteirinha de vacinação',
    ],
  },
  {
    id: 'cat-exames',
    code: 'LAB-01',
    title: 'Hemograma & Exames Diagnósticos',
    category: 'Vacinação & Exames',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Check-up Clínico',
    summary:
      'Coleta cuidadosa para hemograma completo, avaliação renal/hepática e suporte diagnóstico rápido.',
    details:
      'Exames laboratoriais auxiliam na investigação precoce de infecções, anemias, doenças transmitidas por carrapatos e avaliação pré-operatória.',
    careNote: 'Confirme no WhatsApp se o exame solicitado pede jejum alimentar.',
    includes: [
      'Coleta tranquila com equipe treinada',
      'Avaliação para check-up anual ou pré-cirúrgico',
      'Interpretação clínica pelo veterinário',
    ],
  },
  {
    id: 'cat-banho-tosa',
    code: 'EST-01',
    title: 'Banho Terapêutico, Higiênico & Tosa',
    category: 'Banho & Tosa',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Estética & Higiene',
    summary:
      'Banho morno, produtos adequados à pele do pet, corte de unhas, limpeza de ouvidos e tosa personalizada por raça.',
    details:
      'Nosso espaço de estética prioriza o conforto do animal com secagem cuidadosa, escovação de subpelos e acabamento caprichado com gravatinha ou bandana.',
    careNote: 'Agende seu horário com antecedência para garantir atendimento ágil aos sábados.',
    includes: [
      'Banho com shampoos dermatológicos ou de brilho',
      'Tosa higiênica, na máquina ou na tesoura',
      'Corte de unhas e higienização auricular',
    ],
  },
  {
    id: 'cat-tosa-raca',
    code: 'EST-02',
    title: 'Tosa Específica de Raças & Hidratação',
    category: 'Banho & Tosa',
    petTarget: 'Cães',
    highlightTag: 'Padrão da Raça',
    summary:
      'Acabamento especial para Schnauzer, Shih-Tzu, Poodle, Lhasa Apso, Spitz Alemão e cães de pelagem longa.',
    details:
      'Mantemos a saúde dos fios evitando nós e ressecamento, utilizando máscaras hidratantes e técnicas suaves para preservar o bem-estar do cão.',
    careNote: 'Ideal realizar manutenção mensal para evitar nós próximos à pele.',
    includes: [
      'Desembolo cuidadoso sem machucar a pele',
      'Hidratação nutritiva dos pelos',
      'Modelagem respeitando o padrão da raça',
    ],
  },
  {
    id: 'cat-racoes',
    code: 'PET-01',
    title: 'Rações Super Premium & Terapêuticas',
    category: 'Rações & Pet Shop',
    petTarget: 'Cães e Gatos',
    highlightTag: 'PremieR & Golden',
    summary:
      'Linha completa de rações secas e úmidas para filhotes, adultos, idosos, raças pequenas, grandes e gatos castrados.',
    details:
      'Trabalhamos com marcas consagradas como PremieR Seleção Natural, PremieR Fórmula, Golden e linhas clínicas, com orientação para escolher a nutrição ideal.',
    careNote: 'Consulte estoque do pacote ideal (1kg, 3kg, 10,1kg, 15kg ou 20kg) pelo WhatsApp.',
    includes: [
      'PremieR Seleção Natural, Golden e linhas específicas',
      'Opções para cães de pequeno, médio e grande porte',
      'Rações para gatos castrados e controle urinário',
    ],
  },
  {
    id: 'cat-acessorios',
    code: 'PET-02',
    title: 'Caminhas, Casinhas & Caixas de Transporte',
    category: 'Rações & Pet Shop',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Conforto & Passeio',
    summary:
      'Caminhas acolchoadas, iglus, arranhadores para gatos, coleiras, guias, peitorais e caixas de transporte.',
    details:
      'Variedade de estampas, tamanhos e materiais resistentes para deixar o descanso em casa e os passeios muito mais seguros e confortáveis.',
    careNote: 'Traga as medidas ou traga o pet na loja para experimentar peitorais e caminhas.',
    includes: [
      'Caminhas confortáveis em vários tamanhos',
      'Casinhas plásticas e caixas de transporte ventiladas',
      'Coleiras, guias, comedouros e brinquedos',
    ],
  },
  {
    id: 'cat-farmacia',
    code: 'VET-02',
    title: 'Farmácia Veterinária & Antiparasitários',
    category: 'Clínica Veterinária',
    petTarget: 'Cães e Gatos',
    highlightTag: 'Proteção Contínua',
    summary:
      'Antipulgas, carrapaticidas (como Bravecto e linhas mastigáveis), vermífugos, shampoos medicamentosos e suplementos.',
    details:
      'Orientação segura conforme o peso e idade do seu pet para manter a proteção contra pulgas, carrapatos, vermes e dermatites sempre em dia.',
    careNote: 'Informe o peso aproximado do seu animal para indicarmos a dosagem exata.',
    includes: [
      'Antipulgas e carrapaticidas orais e tópicos',
      'Vermífugos de amplo espectro para cães e gatos',
      'Suplementos vitamínicos e produtos dermatológicos',
    ],
  },
];

export const STRUCTURE_GALLERY: GalleryPhoto[] = [
  {
    id: 'gal-fachada',
    title: 'Fachada no Centro de Araguari',
    tag: 'RUA UBERABA, 305',
    caption:
      'Fácil acesso e estacionamento na porta para receber você e seu pet com conforto na Rua Uberaba, 305 — Centro.',
    image: '/images/fachada.webp',
    imageWidth: 680,
    imageHeight: 383,
    alt: 'Fachada oficial da Clube do Cão Clínica Veterinária e Pet Shop em Araguari',
    spanClass: 'lg:col-span-7',
    objectPosition: 'object-center',
  },
  {
    id: 'gal-recepcao',
    title: 'Recepção Acolhedora & Pós-Banho',
    tag: 'CONFORTO & CARINHO',
    caption:
      'Ambiente climatizado onde nossos pacientes saem do banho e tosa felizes, relaxados e cheios de estilo.',
    image: '/images/schnauzers-recepcao.webp',
    imageWidth: 385,
    imageHeight: 510,
    alt: 'Dois Schnauzers nas cadeiras turquesa da recepção da Clube do Cão',
    spanClass: 'lg:col-span-5',
    objectPosition: 'object-top',
  },
  {
    id: 'gal-petshop',
    title: 'Caminhas, Arranhadores & Acessórios',
    tag: 'PET SHOP COMPLETO',
    caption:
      'Corredores organizados com caminhas de vários tamanhos, produtos de higiene, brinquedos e farmácia veterinária.',
    image: '/images/loja-petshop.webp',
    imageWidth: 680,
    imageHeight: 510,
    alt: 'Área interna do Pet Shop Clube do Cão com caminhas e prateleiras de produtos',
    spanClass: 'lg:col-span-5',
    objectPosition: 'object-center',
  },
  {
    id: 'gal-racoes',
    title: 'Estoque de Rações & Casinhas',
    tag: 'NUTRIÇÃO SUPER PREMIUM',
    caption:
      'Variedade de pacotes PremieR, Golden, casinhas de proteção e caixas de transporte sempre disponíveis na loja.',
    image: '/images/estoque-racoes-casinhas.webp',
    imageWidth: 366,
    imageHeight: 185,
    alt: 'Estoque de rações PremieR e Golden junto a casinhas e caixas de transporte na Clube do Cão',
    spanClass: 'lg:col-span-7',
    objectPosition: 'object-center',
  },
];

export const TRUST_PILLARS = [
  {
    title: 'Diagnóstico Ético e Transparente',
    description:
      'Atendimento médico veterinário pautado pela clareza com o tutor, explicando cada exame e conduta sem procedimentos desnecessários.',
  },
  {
    title: 'Manejo Gentil no Banho & Tosa',
    description:
      'Respeitamos o ritmo de cada cão ou gato para que o momento da higienização seja leve, seguro e sem traumas.',
  },
  {
    title: 'Nutrição & Farmácia em Um Só Lugar',
    description:
      'Da ração Super Premium recomendada pelo veterinário aos antiparasitários e caminhas, você resolve tudo na mesma visita.',
  },
  {
    title: 'Tradição no Centro de Araguari',
    description:
      'Localizada na Rua Uberaba, 305, com atendimento atencioso de segunda a sábado para cuidar de quem alegra sua família.',
  },
];

export const CLIENT_TESTIMONIALS: TestimonialItem[] = [
  {
    id: 'test-1',
    author: 'Tutores de Araguari',
    petInfo: 'Consultas & Diagnósticos',
    serviceUsed: 'Clínica Veterinária',
    quote:
      'Profissionalismo e ética em primeiro lugar. A equipe explica tudo com calma, acompanha os exames de perto e trata nossos bichinhos com muito respeito e preço justo.',
    highlight: true,
  },
  {
    id: 'test-2',
    author: 'Clientes do Banho & Tosa',
    petInfo: 'Cães de Porte Pequeno e Médio',
    serviceUsed: 'Estética Animal',
    quote:
      'Os cães voltam super cheirosos, com a tosa certinha e tranquilos. Dá para ver o carinho de quem cuida deles desde a recepção.',
    highlight: false,
  },
  {
    id: 'test-3',
    author: 'Clientes do Pet Shop',
    petInfo: 'Rações & Acessórios',
    serviceUsed: 'Pet Shop',
    quote:
      'Sempre encontro a ração que meu cachorro precisa, além de vermífugos, antipulgas e caminhas resistentes com atendimento rápido no Centro.',
    highlight: false,
  },
];

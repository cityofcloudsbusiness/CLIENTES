import {
  CatalogItem,
  ExclusiveWingItem,
  MetricItem,
  CareModalityFilter,
  SpecialtyAreaFilter,
  PetSpeciesFilter,
  ProductShowcaseItem,
  ProductCategoryFilter,
  TreatmentPosterCard,
} from '@/types';

export const CLINIC_CONFIG = {
  brandName: 'Dog Clin',
  brandFullName: 'Dog Clin Veterinária',
  brandSubtitle: 'Clínica Veterinária, Banho & Tosa e Pet Shop',
  city: 'Araguari - MG',
  yearsInMarket: '16 anos',
  crmvHospital: '16 Anos de Tradição • CRMV Ativo',
  technicalDirector: 'Equipe Veterinária Dog Clin',
  surgicalDirector: 'Clínica, Cirurgia, Banho & Tosa e Pet Shop',
  whatsappNumber: '5534988522312',
  whatsappDisplay: '(34) 98852-2312',
  phoneDisplay: '(34) 3242-2312',
  phoneRaw: '3432422312',
  hoursDisplay: '07:30 às 18:00',
  instagramHandle: '@dogclinaraguari',
  instagramUrl: 'https://www.instagram.com/dogclinaraguari/',
  address: 'Av. Cel. Teodolino Pereira de Araújo, 2405 — Araguari - MG',
  addressShort: 'Av. Cel. Teodolino Pereira de Araújo, 2405',
  addressReference: 'Próximo ao União 1',
  logoPath: '/images/dogclin-logo.png',
  facadePath: '/images/dogclin-fachada.jpg',
};

export const HERO_ROTATED_PHRASES: string[] = [
  'Clínica Veterinária, Cirurgias e Vacinação com 16 anos de confiança em Araguari.',
  'Banho & Tosa com Táxi PET: buscamos e levamos seu amigo com carinho e segurança.',
  'Pet Shop completo com Rações PremieR Super Premium, antipulgas, caminhas e farmácia.',
];

/**
 * 4 Cards Principais de Serviços Dog Clin (Grid de 4 colunas — diferente dos 3+1 do modelo anterior)
 */
export const TREATMENT_POSTER_CARDS: TreatmentPosterCard[] = [
  {
    id: 'poster-1',
    title: 'Clínica & Cirurgias',
    subtitle: 'Consultas completas, acompanhamento clínico e cirurgias seguras para cães e gatos.',
    tag: 'VETERINÁRIA',
    bgTone: '#F3F6FF',
    accentColor: '#1D3FD1',
    image:
      'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=700&q=85',
    whatsappPrompt:
      'Olá, Dog Clin! Gostaria de agendar uma consulta veterinária para o meu pet.',
  },
  {
    id: 'poster-2',
    title: 'Banho & Tosa + Táxi PET',
    subtitle: 'Banho higiênico, hidratação e tosa com busca e entrega no conforto da sua casa.',
    tag: 'TÁXI PET PRÓPRIO',
    bgTone: '#FFFBEB',
    accentColor: '#1A1D5C',
    image:
      'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=700&q=85',
    whatsappPrompt:
      'Olá, Dog Clin! Quero agendar Banho & Tosa (e verificar o Táxi PET) para meu pet.',
  },
  {
    id: 'poster-3',
    title: 'Vacinação & Filhotes',
    subtitle: 'Proteja quem você ama: vacinas importadas, carteirinha em dia e vermifugação.',
    tag: 'PROTEÇÃO',
    bgTone: '#F3F6FF',
    accentColor: '#1D3FD1',
    image:
      'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=700&q=85',
    whatsappPrompt:
      'Olá, Dog Clin! Gostaria de informações e valores sobre vacinação para meu pet.',
  },
  {
    id: 'poster-4',
    title: 'Prevenção de Carrapatos',
    subtitle: 'Pulgas, vermes e carrapatos causam doenças silenciosas. Prevenção mensal segura.',
    tag: 'PREVENÇÃO MENSAL',
    bgTone: '#FFFBEB',
    accentColor: '#1A1D5C',
    image:
      'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=700&q=85',
    whatsappPrompt:
      'Olá, Dog Clin! Quero orientação sobre prevenção mensal contra pulgas, vermes e carrapatos.',
  },
];

export const PRODUCT_CATEGORIES: ProductCategoryFilter[] = [
  'Todos',
  'Rações PremieR & Geral',
  'Antipulgas & Carrapatos',
  'Caminhas, Bebedouros & Acessórios',
  'Farmácia & Higiene Pet',
];

/**
 * Vitrine Pet Shop & Rações PremieR da Loja Física Dog Clin em Araguari
 */
export const PRODUCT_SHOWCASE_ITEMS: ProductShowcaseItem[] = [
  {
    id: 'prod-1',
    name: 'Rações PremieR Super Premium & Rações em Geral',
    brand: 'PremieR® Super Premium • Linha Completa',
    category: 'Rações PremieR & Geral',
    presentation: 'Filhotes, adultos, sênior, raças específicas e dietas clínicas (todos os tamanhos)',
    indication: 'Nutrição de alta qualidade para pelagem bonita, imunidade forte e digestão saudável.',
    priceTag: 'Pronta Entrega na Loja',
    badge: 'Destaque PremieR',
    bgTone: '#EBF0FF',
    image:
      'https://images.unsplash.com/photo-1589924691995-400dc9ecc119?auto=format&fit=crop&w=700&q=80',
    inStockStore: true,
  },
  {
    id: 'prod-2',
    name: 'Antipulgas, Carrapatos & Vermífugos de Proteção Mensal',
    brand: 'Simparic® / Bravecto® / NexGard® / Drontal®',
    category: 'Antipulgas & Carrapatos',
    presentation: 'Comprimidos mastigáveis palatáveis para cães e pipetas exclusivas para gatos',
    indication: 'Proteção eficaz contra pulgas, carrapatos e sarnas com dose recomendada pelo peso.',
    priceTag: 'Orientação Veterinária',
    badge: 'Mais Procurado',
    bgTone: '#FFF8D6',
    image:
      'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=700&q=80',
    inStockStore: true,
  },
  {
    id: 'prod-3',
    name: 'Caminhas Confortáveis, Bebedouros, Coleiras & Brinquedos',
    brand: 'Pet Shop Dog Clin • Variedade em Loja',
    category: 'Caminhas, Bebedouros & Acessórios',
    presentation: 'Caminhas em diversas estampas, bebedouros práticos, comedouros, guias e petiscos',
    indication: 'Conforto e bem-estar no dia a dia com curadoria especial de acessórios para cães e gatos.',
    priceTag: 'Novidades na Loja',
    badge: 'Pet Shop',
    bgTone: '#EBF0FF',
    image:
      'https://images.unsplash.com/photo-1591160690555-5debfba289f0?auto=format&fit=crop&w=700&q=80',
    inStockStore: true,
  },
  {
    id: 'prod-4',
    name: 'Farmácia Veterinária, Shampoos Terapêuticos & Suplementos',
    brand: 'Virbac® / Ourofino® / Agener® / Ibasa®',
    category: 'Farmácia & Higiene Pet',
    presentation: 'Medicamentos veterinários, otológicos, shampoos dermatológicos e vitaminas',
    indication: 'Saia da consulta já com o tratamento completo indicado pelo veterinário.',
    priceTag: 'Farmácia no Local',
    badge: 'Uso Veterinário',
    bgTone: '#FFF8D6',
    image:
      'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80',
    inStockStore: true,
  },
];

export const MODALITY_OPTIONS: CareModalityFilter[] = [
  'Todas',
  'Clínica & Vacinação',
  'Banho & Tosa + Táxi PET',
  'Cirurgia & Exames',
  'Prevenção & Parasitas',
];

export const SPECIALTY_OPTIONS: SpecialtyAreaFilter[] = [
  'Todas',
  'Clínica Geral & Vacinas',
  'Estética & Táxi PET',
  'Cirurgia & Castração',
  'Controle de Pulgas & Carrapatos',
  'Exames & Diagnóstico',
  'Cuidado Felino',
];

export const SPECIES_OPTIONS: PetSpeciesFilter[] = [
  'Todos',
  'Cães',
  'Gatos',
  'Cães & Gatos',
];

export const METRICS_DATA: MetricItem[] = [
  {
    id: 'm1',
    value: '16',
    unit: 'anos',
    label: 'Tradição em Araguari',
    description: 'Mais de uma década e meia cuidando da saúde e do bem-estar dos pets da cidade.',
    badge: 'Confiança Local',
    iconName: 'ShieldCheck',
  },
  {
    id: 'm2',
    value: 'Táxi',
    unit: 'PET',
    label: 'Banho & Tosa com Busca',
    description: 'Buscamos e levamos seu amigo com segurança para banho, hidratação e tosa.',
    badge: 'Comodidade',
    iconName: 'Clock',
  },
  {
    id: 'm3',
    value: 'Clínica',
    unit: '+ Loja',
    label: 'Tudo em Um Só Lugar',
    description: 'Consultório, vacinas, cirurgias, farmácia e linha completa PremieR Super Premium.',
    badge: 'Estrutura Completa',
    iconName: 'Stethoscope',
  },
  {
    id: 'm4',
    value: '07:30',
    unit: 'às 18h',
    label: 'Atendimento Ágil',
    description: 'Fale direto no WhatsApp (34) 98852-2312 ou no fixo (34) 3242-2312.',
    badge: 'Próximo ao União 1',
    iconName: 'HeartPulse',
  },
];

export const EXCLUSIVE_WINGS_DATA: ExclusiveWingItem[] = [
  {
    id: 'wing-1',
    name: 'Consultório Veterinário & Vacinação',
    wingCode: 'CLÍNICA DOG CLIN',
    status: 'Disponível Agora',
    slotsAvailable: 4,
    waitTime: '07:30 às 18:00',
    environmentSpec: 'Atendimento clínico atencioso, vacinas importadas refrigeradas e acompanhamento completo.',
    highlight: 'Tradição de 16 anos em Araguari',
  },
  {
    id: 'wing-2',
    name: 'Banho & Tosa Profissional + Táxi PET',
    wingCode: 'ESTÉTICA PET',
    status: 'Últimos Horários Hoje',
    slotsAvailable: 3,
    waitTime: 'Agendamento no WhatsApp',
    environmentSpec: 'Banho não é só para ficar cheiroso: cuidamos da pele, pelagem e higiene com carinho.',
    highlight: 'Consulte rotas do nosso Táxi PET',
  },
  {
    id: 'wing-3',
    name: 'Centro Cirúrgico & Exames Clínicos',
    wingCode: 'CIRURGIA SEGURA',
    status: 'Atendimento Diário',
    slotsAvailable: 2,
    waitTime: 'Com avaliação prévia',
    environmentSpec: 'Castração, remoção de nódulos, limpeza dentária e acompanhamento pós-operatório.',
    highlight: 'WhatsApp direto: (34) 98852-2312',
  },
];

export const CATALOG_ITEMS: CatalogItem[] = [
  {
    id: 'cat-1',
    title: 'Consulta Veterinária Completa & Avaliação de Rotina',
    subtitle: 'Eles não falam, mas o corpo avisa: avaliação cuidadosa para prevenção e diagnóstico precoce.',
    modality: 'Clínica & Vacinação',
    specialty: 'Clínica Geral & Vacinas',
    species: 'Cães & Gatos',
    durationOrSla: 'Atendimento 07:30 às 18:00',
    unitWing: 'Consultório Dog Clin',
    doctorLead: 'Equipe Veterinária Dog Clin',
    crmv: 'CRMV Ativo',
    priceLabel: 'Atendimento Humanizado',
    returnPolicy: 'Acompanhamento próximo da recuperação',
    badgeText: 'Mais Procurado',
    image:
      'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1000&q=85',
    tags: ['Clínica Geral', 'Check-up', 'Filhotes & Idosos', 'Receita na Hora'],
    shortMetrics: [
      { label: 'Tradição', value: '16 Anos' },
      { label: 'Horário', value: '07:30–18h' },
      { label: 'Pet Shop', value: 'No Local' },
    ],
    description:
      'Avaliação completa da saúde do seu pet: ausculta cardíaca e respiratória, inspeção de pele, ouvidos, dentes e mucosas, pesagem e orientação clara sobre alimentação, vacinas e tratamentos.',
    preparation:
      'Traga a carteirinha de vacinação e, se o pet estiver tomando algum remédio, anote o nome para mostrar ao veterinário.',
    includedItems: [
      'Exame físico completo e avaliação detalhada de sintomas',
      'Revisão do calendário de vacinas e vermifugação',
      'Orientação nutricional e indicação da ração ideal',
      'Farmácia completa no local para iniciar o tratamento na hora',
    ],
  },
  {
    id: 'cat-2',
    title: 'Banho & Tosa Profissional com Táxi PET',
    subtitle: 'Banho não é só pra ficar cheiroso: higiene saudável, hidratação e busca em casa.',
    modality: 'Banho & Tosa + Táxi PET',
    specialty: 'Estética & Táxi PET',
    species: 'Cães & Gatos',
    durationOrSla: 'Com Táxi PET em Araguari',
    unitWing: 'Centro de Estética Dog Clin',
    doctorLead: 'Equipe de Banho & Tosa',
    crmv: 'Supervisão Veterinária',
    priceLabel: 'Pacotes e Avulso',
    returnPolicy: 'Pelo curto (15–30d) • Pelo longo (7–15d)',
    badgeText: 'Com Táxi PET',
    image:
      'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1000&q=85',
    tags: ['Banho Terapêutico', 'Tosa Higiênica', 'Tosa na Tesoura', 'Táxi PET'],
    shortMetrics: [
      { label: 'Transporte', value: 'Táxi PET' },
      { label: 'Supervisão', value: 'Veterinária' },
      { label: 'Agende', value: 'WhatsApp' },
    ],
    description:
      'Nosso Banho & Tosa cuida da higiene, saúde da pele e desembolo dos pelos com produtos de linha profissional, toalhas higienizadas e todo o carinho — com opção de Táxi PET para buscar e entregar seu amigo.',
    preparation:
      'Agende seu horário pelo WhatsApp (34) 98852-2312 e informe se deseja utilizar o serviço de Táxi PET no seu endereço em Araguari.',
    includedItems: [
      'Banho com cosméticos profissionais adequados ao tipo de pelo',
      'Limpeza de ouvidos, corte de unhas e higiene delicada',
      'Opção de tosa higiênica, na máquina ou na tesoura',
      'Serviço opcional de Táxi PET (busca e entrega agendada)',
    ],
  },
  {
    id: 'cat-3',
    title: 'Vacinação Importada & Carteirinha de Filhotes',
    subtitle: 'Seu pet já tomou a vacina? Proteja quem você ama com vacinas éticas e seguras.',
    modality: 'Clínica & Vacinação',
    specialty: 'Clínica Geral & Vacinas',
    species: 'Cães & Gatos',
    durationOrSla: 'Aplicação rápida com exame',
    unitWing: 'Sala de Vacinação Dog Clin',
    doctorLead: 'Equipe Veterinária Dog Clin',
    crmv: 'CRMV Ativo',
    priceLabel: 'Vacinas Importadas',
    returnPolicy: 'Lembrete de reforço na carteirinha',
    badgeText: 'Essencial',
    image:
      'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1000&q=85',
    tags: ['V8 / V10 Importada', 'Antirrábica', 'Gripe & Giárdia', 'Vacina Felina'],
    shortMetrics: [
      { label: 'Origem', value: 'Importadas' },
      { label: 'Avaliação', value: 'Antes da Dose' },
      { label: 'Selo', value: 'Carteirinha' },
    ],
    description:
      'Antes de cada dose, avaliamos temperatura e estado geral do seu pet para garantir que a vacina faça efeito real. Trabalhamos com protocolos completos para filhotes e reforços anuais para adultos.',
    preparation:
      'O pet deve estar saudável e com a vermifugação em dia. Traga sempre a carteirinha anterior para registro.',
    includedItems: [
      'Avaliação clínica pré-vacinal feita pelo médico veterinário',
      'Vacinas importadas armazenadas em temperatura rigorosamente controlada',
      'Atualização e entrega de carteirinha oficial carimbada',
      'Orientação sobre a data exata do próximo reforço',
    ],
  },
  {
    id: 'cat-4',
    title: 'Cirurgia Veterinária, Castração & Pós-Operatório',
    subtitle: 'Procedimentos cirúrgicos seguros com avaliação prévia e atenção total à recuperação.',
    modality: 'Cirurgia & Exames',
    specialty: 'Cirurgia & Castração',
    species: 'Cães & Gatos',
    durationOrSla: 'Agendamento após avaliação',
    unitWing: 'Bloco Cirúrgico Dog Clin',
    doctorLead: 'Equipe Cirúrgica Dog Clin',
    crmv: 'CRMV Ativo',
    priceLabel: 'Revisão & Pontos Inclusos',
    returnPolicy: 'Suporte pós-operatório no WhatsApp',
    badgeText: 'Cirurgia Segura',
    image:
      'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1000&q=85',
    tags: ['Castração', 'Retirada de Nódulos', 'Limpeza de Tártaro', 'Suturas'],
    shortMetrics: [
      { label: 'Segurança', value: 'Pré-Op' },
      { label: 'Cuidado', value: 'Monitorado' },
      { label: 'Retorno', value: 'Incluso' },
    ],
    description:
      'Realizamos castrações eletivas e terapêuticas, remoção de tumores, cirurgias gerais e profilaxia dentária, sempre priorizando o controle da dor e o conforto no despertar do paciente.',
    preparation:
      'Seguimos protocolo de jejum alimentar e hídrico orientado individualmente após a avaliação pré-cirúrgica.',
    includedItems: [
      'Avaliação clínica pré-operatória e solicitação de exames quando indicados',
      'Controle rigoroso de analgesia e recuperação assistida',
      'Receituário claro com todos os medicamentos disponíveis na loja',
      'Revisão cirúrgica e retirada de pontos sem custo adicional',
    ],
  },
  {
    id: 'cat-5',
    title: 'Prevenção de Pulgas, Carrapatos, Vermes & Pele',
    subtitle: 'Carrapatos? Só no susto! Proteção mensal simples, eficaz e muito mais barata que tratar.',
    modality: 'Prevenção & Parasitas',
    specialty: 'Controle de Pulgas & Carrapatos',
    species: 'Cães & Gatos',
    durationOrSla: 'Protocolo mensal sob medida',
    unitWing: 'Consultório & Farmácia Pet',
    doctorLead: 'Equipe Veterinária Dog Clin',
    crmv: 'CRMV Ativo',
    priceLabel: 'Antiparasitários na Loja',
    returnPolicy: 'Controle contínuo o ano inteiro',
    badgeText: 'Prevenção Mensal',
    image:
      'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=1000&q=85',
    tags: ['Doença do Carrapato', 'Antipulgas', 'Alergias & Coceira', 'Otite'],
    shortMetrics: [
      { label: 'Frequência', value: 'Mensal' },
      { label: 'Proteção', value: 'Ano Todo' },
      { label: 'Estoque', value: 'Na Loja' },
    ],
    description:
      'Pulgas, vermes e carrapatos podem transmitir doenças silenciosas graves como a Erliquiose (doença do carrapato). Montamos o protocolo exato para o peso e rotina do seu pet, além de tratar coceiras e alergias.',
    preparation:
      'Informe o peso aproximado do pet ou passe na loja para pesá-lo gratuitamente na nossa recepção.',
    includedItems: [
      'Pesagem exata para definição da dose correta do antiparasitário',
      'Investigação de coceiras, queda de pelo e otites recorrentes',
      'Indicação de controle ambiental e shampoos terapêuticos',
    ],
  },
  {
    id: 'cat-6',
    title: 'Exames Laboratoriais & Cuidado Especial para Gatos',
    subtitle: 'Diagnóstico preciso e manejo tranquilo para cuidar da saúde de cães e felinos.',
    modality: 'Cirurgia & Exames',
    specialty: 'Cuidado Felino',
    species: 'Gatos',
    durationOrSla: 'Coleta cuidadosa no local',
    unitWing: 'Consultório & Coleta Dog Clin',
    doctorLead: 'Equipe Veterinária Dog Clin',
    crmv: 'CRMV Ativo',
    priceLabel: 'Atendimento Calmo',
    returnPolicy: 'Interpretação detalhada com o tutor',
    badgeText: 'Exames & Felinos',
    image:
      'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=1000&q=85',
    tags: ['Hemograma', 'Perfil Renal/Hepático', 'Vacina Felina', 'Manejo Calmo'],
    shortMetrics: [
      { label: 'Manejo', value: 'Delicado' },
      { label: 'Exames', value: 'Precisos' },
      { label: 'Retorno', value: 'WhatsApp' },
    ],
    description:
      'Realizamos coletas delicadas para hemograma, função renal, hepática e testes rápidos, além de atendimento calmo voltado às necessidades específicas de gatos filhotes, adultos e idosos.',
    preparation:
      'Para gatos, traga sempre na caixa de transporte coberta com um paninho para maior tranquilidade durante o trajeto.',
    includedItems: [
      'Coleta cuidadosa com mínimo estresse para o paciente',
      'Avaliação renal, urinária e vacinação específica para felinos',
      'Envio e explicação clara dos exames junto ao tutor',
    ],
  },
];

export const AUTHORITY_PILLARS = [
  {
    title: '16 Anos de História em Araguari',
    description:
      'Experiência comprovada cuidando de gerações de cães e gatos na Av. Cel. Teodolino Pereira de Araújo, próximo ao União 1.',
  },
  {
    title: 'Banho & Tosa com Táxi PET',
    description:
      'Comodidade total para sua rotina: buscamos seu pet em casa e devolvemos limpinho, cheiroso e feliz.',
  },
  {
    title: 'Revendedor PremieR Super Premium',
    description:
      'Linha completa de rações PremieR e marcas selecionadas, além de caminhas, bebedouros, antipulgas e farmácia.',
  },
  {
    title: 'Clínica + Cirurgia + Pet Shop',
    description:
      'Atendimento veterinário humano, vacinas, cirurgias e todos os produtos necessários em um único endereço.',
  },
];

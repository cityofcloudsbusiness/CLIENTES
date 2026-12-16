export type CategoryKey =
  | "todos"
  | "avulsos"
  | "headspa"
  | "pacotes"
  | "photon"
  | "combos"
  | "especiais";

export interface CatalogItem {
  cat: Exclude<CategoryKey, "todos">;
  catLabel: string;
  badge: string;
  name: string;
  price: string;
  priceNum: string | null;
  unit: string;
  desc: string;
  featured?: boolean;
  dark?: boolean;
}

export const SITE_URL = "https://marianaribas.cityofclouds.com.br";
export const WHATSAPP_NUMBER = "5534991030026";
export const WHATSAPP_DISPLAY = "(34) 99103-0026";
export const WHATSAPP_DEFAULT_URL = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(
  "Olá! Gostaria de agendar um horário no Espaço Mariana Ribas."
)}`;
export const INSTAGRAM_HANDLE = "@marianaribas.spa";
export const INSTAGRAM_URL = "https://www.instagram.com/marianaribas.spa/";
export const MAPS_URL = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
  "Rua Padre Lafaiete, 646, Centro, Araguari - MG, 38440-220"
)}`;

export const FILTER_TABS: { key: CategoryKey; label: string }[] = [
  { key: "todos", label: "Todos" },
  { key: "avulsos", label: "Serviços Avulsos" },
  { key: "headspa", label: "Head Spa" },
  { key: "pacotes", label: "Pacotes" },
  { key: "photon", label: "Photon Dome" },
  { key: "combos", label: "Combos" },
  { key: "especiais", label: "Spa Noiva & Personalizados" },
];

export const BRAND_TAGS = [
  "Head Spa",
  "Drenagem Linfática",
  "Liberação Miofascial",
  "Photon Dome",
  "Banho Gold",
  "Escalda Pés",
  "Spa Noiva",
];

export const PILLARS = [
  {
    num: "01",
    title: "Harmonia Completa",
    desc: "Oferecemos uma jornada de equilíbrio entre corpo, mente e espírito, unindo conforto sensorial e técnicas terapêuticas.",
  },
  {
    num: "02",
    title: "Cuidado Personalizado",
    desc: "Cada tratamento é adaptado às suas necessidades únicas para proporcionar alívio real e resultados duradouros.",
  },
  {
    num: "03",
    title: "Tranquilidade Renovadora",
    desc: "Um ambiente sereno e acolhedor no centro de Araguari para você se desconectar da rotina e recarregar as energias.",
  },
];

export const PHOTON_BENEFITS = [
  "Desintoxicação corporal e desinflamação",
  "Estímulo do metabolismo e queima calórica",
  "Melhora da circulação sanguínea",
  "Alívio de tensões e dores musculares",
  "Melhora na aparência e firmeza da pele",
  "Relaxamento corporal profundo",
];

export const CATALOG: CatalogItem[] = [
  // Serviços Avulsos
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Sessão avulsa",
    name: "Spa Facial",
    price: "R$ 120,00",
    priceNum: "120.00",
    unit: "/ sessão",
    desc: "Um ritual completo de limpeza profunda, hidratação intensa e revitalização para uma pele radiante e saudável.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Inclui ventosa",
    name: "Liberação Miofascial",
    price: "R$ 120,00",
    priceNum: "120.00",
    unit: "/ sessão",
    desc: "Alivia dores e tensões musculares, melhora a circulação, aumenta a flexibilidade e promove relaxamento profundo. Inclui aplicação de ventosa.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Sessão avulsa",
    name: "Drenagem Facial",
    price: "R$ 80,00",
    priceNum: "80.00",
    unit: "/ sessão",
    desc: "Técnica suave que estimula a circulação, reduz o inchaço e acentua os contornos do rosto para uma aparência mais descansada e definida.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Sessão avulsa",
    name: "Drenagem Linfática",
    price: "R$ 80,00",
    priceNum: "80.00",
    unit: "/ sessão",
    desc: "Técnica suave que estimula a circulação, reduz a retenção de líquidos e o inchaço, acentuando os contornos do corpo.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Sessão avulsa",
    name: "Massagem Relaxante",
    price: "R$ 100,00",
    priceNum: "100.00",
    unit: "/ sessão",
    desc: "Movimentos suaves e firmes para dissolver o estresse do dia a dia, aliviar dores musculares e proporcionar profundo relaxamento.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Sensorial",
    name: "Massagem com Velas Quentes",
    price: "R$ 120,00",
    priceNum: "120.00",
    unit: "/ sessão",
    desc: "Combina o calor suave das velas cosméticas com manobras de massagem, oferecendo relaxamento profundo e hidratação da pele.",
  },
  {
    cat: "avulsos",
    catLabel: "Serviço Avulso",
    badge: "Técnica oriental",
    name: "Quick Massage",
    price: "R$ 50,00",
    priceNum: "50.00",
    unit: "/ sessão",
    desc: "Combate dores nas costas e pescoço, reduz ansiedade e estresse, aumenta o foco e ajuda a evitar lesões por esforço repetitivo.",
  },
  {
    cat: "avulsos",
    catLabel: "Escalda Pés",
    badge: "Mimo avulso",
    name: "Escalda Pés Simples",
    price: "R$ 40,00",
    priceNum: "40.00",
    unit: "/ sessão",
    desc: "Imersão relaxante para aliviar o cansaço e suavizar a pele. Ideal para iniciar qualquer tratamento ou como um mimo avulso.",
  },
  {
    cat: "avulsos",
    catLabel: "Escalda Pés",
    badge: "Com massagem",
    name: "Escalda Pés com Velas",
    price: "R$ 50,00",
    priceNum: "50.00",
    unit: "/ sessão",
    desc: "Tratamento mais completo, unindo a imersão relaxante dos pés a uma massagem hidratante com velas quentes.",
  },
  {
    cat: "avulsos",
    catLabel: "Banho de Lua",
    badge: "Pele radiante",
    name: "Spa Banho Gold",
    price: "R$ 150,00",
    priceNum: "150.00",
    unit: "/ sessão",
    desc: "Muito além de clarear os pelos: esfolia, hidrata profundamente e promove renovação celular, deixando a pele aveludada e iluminada.",
  },

  // Head Spa
  {
    cat: "headspa",
    catLabel: "Head Spa",
    badge: "Nutrição capilar",
    name: "Head Spa Expresso Nutre",
    price: "R$ 150,00",
    priceNum: "150.00",
    unit: "/ protocolo",
    desc: "Momento de cuidado profundo que une relaxamento e nutrição capilar, aliviando tensões e revitalizando os fios da raiz às pontas.",
  },
  {
    cat: "headspa",
    catLabel: "Head Spa",
    badge: "Mais procurado",
    name: "Head Spa Essência",
    price: "R$ 200,00",
    priceNum: "200.00",
    unit: "/ protocolo",
    desc: "Experiência para renovar corpo e mente: inclui escalda pés relaxante, massagem terapêutica e hidratação capilar profunda.",
  },
  {
    cat: "headspa",
    catLabel: "Head Spa",
    badge: "Ritual completo",
    featured: true,
    name: "Head Spa Oásis",
    price: "R$ 250,00",
    priceNum: "250.00",
    unit: "/ protocolo",
    desc: "Ritual integrado e sofisticado do início ao fim: inclui escalda pés, massagem relaxante, spa facial e hidratação capilar.",
  },

  // Pacotes
  {
    cat: "pacotes",
    catLabel: "Pacote",
    badge: "R$ 65,00 / sessão",
    name: "Pacote 4 Sessões · Drenagem Linfática",
    price: "R$ 260,00",
    priceNum: "260.00",
    unit: "4 sessões",
    desc: "Aproveite 4 sessões de drenagem linfática por um valor especial, ideal para iniciar um cuidado contínuo.",
  },
  {
    cat: "pacotes",
    catLabel: "Pacote",
    badge: "R$ 60,00 / sessão",
    featured: true,
    name: "Pacote 8 Sessões · Drenagem Linfática",
    price: "R$ 480,00",
    priceNum: "480.00",
    unit: "8 sessões",
    desc: "O melhor custo-benefício para um cuidado prolongado, profundo e resultados consistentes.",
  },
  {
    cat: "pacotes",
    catLabel: "Pacote",
    badge: "R$ 75,00 / sessão",
    name: "Pacote 4 Sessões · Liberação Miofascial",
    price: "R$ 300,00",
    priceNum: "300.00",
    unit: "4 sessões",
    desc: "O melhor custo-benefício para alívio contínuo de tensões, dores musculares e estresse acumulado.",
  },

  // Photon Dome
  {
    cat: "photon",
    catLabel: "Photon Dome",
    badge: "Infravermelho longo",
    name: "Photon Dome · Sessão Avulsa",
    price: "R$ 80,00",
    priceNum: "80.00",
    unit: "/ sessão",
    desc: "Tecnologia de infravermelho longo para desintoxicação corporal, aceleração do metabolismo e relaxamento profundo.",
  },
  {
    cat: "photon",
    catLabel: "Photon Dome",
    badge: "R$ 70,00 / sessão",
    name: "Photon Dome · Pacote 4 Sessões",
    price: "R$ 280,00",
    priceNum: "280.00",
    unit: "4 sessões",
    desc: "Indicado para um ciclo inicial de desintoxicação, melhora da circulação e relaxamento corporal.",
  },
  {
    cat: "photon",
    catLabel: "Photon Dome",
    badge: "R$ 60,00 / sessão",
    name: "Photon Dome · Pacote 8 Sessões",
    price: "R$ 480,00",
    priceNum: "480.00",
    unit: "8 sessões",
    desc: "Para resultados mais consistentes e duradouros na desinflamação, metabolismo e bem-estar, com o melhor custo-benefício.",
  },

  // Combos Potencializadores
  {
    cat: "combos",
    catLabel: "Combo Potencializador",
    badge: "04 sessões",
    name: "Photon Dome + Roller",
    price: "R$ 380,00",
    priceNum: "380.00",
    unit: "4 sessões",
    desc: "Ação modeladora para contornos mais definidos, tratamento de gordura localizada e melhora da aparência da pele e celulite.",
  },
  {
    cat: "combos",
    catLabel: "Combo Potencializador",
    badge: "04 sessões",
    name: "Photon Dome + Massagem Manual",
    price: "R$ 500,00",
    priceNum: "500.00",
    unit: "4 sessões",
    desc: "Combinação perfeita para relaxamento profundo, alívio de tensões e eliminação de toxinas.",
  },
  {
    cat: "combos",
    catLabel: "Combo Potencializador",
    badge: "04 sessões",
    name: "Drenagem Corporal + Facial",
    price: "R$ 400,00",
    priceNum: "400.00",
    unit: "4 sessões",
    desc: "Redução de inchaço e retenção de líquidos, melhora de dores e cansaço, revitalização facial e hidratação profunda em uma única sessão.",
  },

  // Especiais
  {
    cat: "especiais",
    catLabel: "Exclusivo",
    badge: "Personalizado",
    dark: true,
    name: "Spa Noiva",
    price: "Sob Orçamento",
    priceNum: null,
    unit: "sob medida",
    desc: "Seu momento de relaxamento antes do SIM! Protocolos exclusivos — além do Head Spa — personalizados conforme o desejo de cada noiva.",
  },
  {
    cat: "especiais",
    catLabel: "Exclusivo",
    badge: "Vale-presente / Combo",
    dark: true,
    name: "Personalize seu Combo",
    price: "Sob Consulta",
    priceNum: null,
    unit: "sob medida",
    desc: "Monte sua combinação ideal de tratamentos para relaxar, renovar energias, cuidar da autoestima ou presentear alguém especial com voucher.",
  },
];

export const SERVICE_OPTION_GROUPS = [
  {
    label: "Head Spa",
    options: [
      "Head Spa Expresso Nutre — R$ 150,00",
      "Head Spa Essência — R$ 200,00",
      "Head Spa Oásis — R$ 250,00",
    ],
  },
  {
    label: "Serviços Avulsos",
    options: [
      "Spa Facial — R$ 120,00",
      "Liberação Miofascial — R$ 120,00",
      "Drenagem Facial — R$ 80,00",
      "Drenagem Linfática — R$ 80,00",
      "Massagem Relaxante — R$ 100,00",
      "Massagem com Velas Quentes — R$ 120,00",
      "Quick Massage — R$ 50,00",
      "Escalda Pés Simples — R$ 40,00",
      "Escalda Pés com Velas — R$ 50,00",
      "Spa Banho Gold — R$ 150,00",
    ],
  },
  {
    label: "Pacotes",
    options: [
      "Pacote 4 Sessões · Drenagem Linfática — R$ 260,00",
      "Pacote 8 Sessões · Drenagem Linfática — R$ 480,00",
      "Pacote 4 Sessões · Liberação Miofascial — R$ 300,00",
    ],
  },
  {
    label: "Photon Dome",
    options: [
      "Photon Dome · Sessão Avulsa — R$ 80,00",
      "Photon Dome · Pacote 4 Sessões — R$ 280,00",
      "Photon Dome · Pacote 8 Sessões — R$ 480,00",
    ],
  },
  {
    label: "Combos Potencializadores (4 sessões)",
    options: [
      "Photon Dome + Roller — R$ 380,00",
      "Photon Dome + Massagem Manual — R$ 500,00",
      "Drenagem Corporal + Facial — R$ 400,00",
    ],
  },
  {
    label: "Experiências Personalizadas",
    options: [
      "Spa Noiva — Sob Orçamento",
      "Personalize seu Combo — Sob Consulta",
    ],
  },
];

export const POLICIES = [
  {
    step: "01 · Reserva de Horário",
    title: "Sinal de 40%",
    desc: "A confirmação do agendamento ocorre mediante pagamento antecipado de 40% do valor total do procedimento, descontado integralmente no dia do atendimento.",
  },
  {
    step: "02 · Remarcações",
    title: "Mínimo 24h Antes",
    desc: "Solicitações de remarcação feitas com pelo menos 24 horas de antecedência mantêm a transferência integral do sinal para a nova data combinada.",
  },
  {
    step: "03 · Cancelamentos",
    title: "Falta ou Aviso Tardio",
    desc: "Cancelamentos ou remarcações com menos de 24 horas de antecedência, bem como ausência sem aviso prévio, resultam na perda do sinal de reserva.",
  },
  {
    step: "04 · Pontualidade",
    title: "Tolerância de 10 min",
    desc: "Trabalhamos com tolerância de até 10 minutos de atraso. Atrasos superiores podem reduzir o tempo da sessão para preservar a agenda das demais clientes.",
  },
];

export function getJsonLd() {
  return {
    "@context": "https://schema.org",
    "@type": "DaySpa",
    name: "Espaço Mariana Ribas — Saúde Corporal",
    description:
      "Espaço Mariana Ribas em Araguari - MG. Head Spa, Massagem Relaxante, Drenagem Linfática, Liberação Miofascial, Photon Dome, Banho Gold, Escalda Pés e Spa Noiva.",
    url: SITE_URL,
    image: `${SITE_URL}/images/opt/og-image.jpg`,
    logo: `${SITE_URL}/images/opt/logo.webp`,
    telephone: "+55-34-99103-0026",
    priceRange: "R$ 40 – R$ 500",
    paymentAccepted: "PIX, Dinheiro, Cartão de Crédito, Cartão de Débito",
    currenciesAccepted: "BRL",
    address: {
      "@type": "PostalAddress",
      streetAddress: "Rua Padre Lafaiete, 646 — Centro",
      addressLocality: "Araguari",
      addressRegion: "MG",
      postalCode: "38440-220",
      addressCountry: "BR",
    },
    sameAs: [INSTAGRAM_URL],
    hasOfferCatalog: {
      "@type": "OfferCatalog",
      name: "Serviços, Pacotes e Combos — Espaço Mariana Ribas",
      itemListElement: CATALOG.filter((i) => i.priceNum !== null).map((item) => ({
        "@type": "Offer",
        priceCurrency: "BRL",
        price: item.priceNum,
        itemOffered: {
          "@type": "Service",
          name: item.name,
          description: item.desc,
        },
      })),
    },
  };
}

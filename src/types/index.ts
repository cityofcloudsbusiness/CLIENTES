export type PetSpeciesFilter =
  | 'Todos'
  | 'Cães'
  | 'Gatos'
  | 'Cães & Gatos';

export type ExamCategoryFilter =
  | 'Todos'
  | 'Laboratorial & Sangue'
  | 'Raio-X & Imagem'
  | 'Check-up & Pré-Operatório'
  | 'Testes Rápidos & Patologia';

export type TurnaroundFilter =
  | 'Todos'
  | 'Resultado no Mesmo Dia'
  | 'Laudo Rápido (Imagem)'
  | 'Análise Especializada';

export interface DiagnosticSpotlightCard {
  id: string;
  title: string;
  subtitle: string;
  tag: string;
  highlightMetric: string;
  image: string;
  imageAlt: string;
  accentColor: string;
  whatsappPrompt: string;
}

export interface ExamCatalogItem {
  id: string;
  code: string;
  title: string;
  subtitle: string;
  category: Exclude<ExamCategoryFilter, 'Todos'>;
  turnaround: Exclude<TurnaroundFilter, 'Todos'>;
  species: Exclude<PetSpeciesFilter, 'Todos'>;
  slaLabel: string;
  fastingNote: string;
  badgeText: string;
  acceptsPetPlan: boolean;
  image: string;
  tags: string[];
  shortMetrics: {
    label: string;
    value: string;
  }[];
  description: string;
  preparation: string;
  includedItems: string[];
}

export interface ExamFilters {
  category: ExamCategoryFilter;
  turnaround: TurnaroundFilter;
  species: PetSpeciesFilter;
}

export interface StructurePhotoItem {
  id: string;
  title: string;
  tag: string;
  caption: string;
  image: string;
  alt: string;
  spanClass: string;
}

export interface HeroStatItem {
  value: string;
  label: string;
  sublabel?: string;
}

export interface ReviewItem {
  id: string;
  author: string;
  petInfo: string;
  rating: number;
  highlight: string;
  quote: string;
  serviceTag: string;
}

export interface BookingFormData {
  tutorName: string;
  whatsapp: string;
  petNameAndSpecies: string;
  examCategory: string;
  hasVetOrderOrPlan: string;
}

export interface ValidationErrors {
  tutorName?: string;
  whatsapp?: string;
  petNameAndSpecies?: string;
  examCategory?: string;
  hasVetOrderOrPlan?: string;
}

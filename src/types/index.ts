export type ServiceCategory =
  | 'Todos'
  | 'Clínica Veterinária'
  | 'Vacinação & Exames'
  | 'Banho & Tosa'
  | 'Rações & Pet Shop';

export type PetTarget = 'Todos' | 'Cães' | 'Gatos' | 'Cães e Gatos';

export interface CatalogItem {
  id: string;
  code: string;
  title: string;
  category: Exclude<ServiceCategory, 'Todos'>;
  petTarget: Exclude<PetTarget, 'Todos'>;
  highlightTag: string;
  summary: string;
  details: string;
  careNote: string;
  includes: string[];
}

export interface CatalogFiltersState {
  search: string;
  category: ServiceCategory;
  petTarget: PetTarget;
}

export interface SpotlightCard {
  id: string;
  title: string;
  subtitle: string;
  tag: string;
  metric: string;
  image: string;
  imageWidth: number;
  imageHeight: number;
  imageAlt: string;
  accentColor: string;
  whatsappPrompt: string;
}

export interface GalleryPhoto {
  id: string;
  title: string;
  tag: string;
  caption: string;
  image: string;
  imageWidth: number;
  imageHeight: number;
  alt: string;
  spanClass: string;
  objectPosition?: string;
}

export interface TestimonialItem {
  id: string;
  author: string;
  petInfo: string;
  serviceUsed: string;
  quote: string;
  highlight: boolean;
}

export interface HeroMetric {
  value: string;
  label: string;
  sublabel: string;
}

export interface ContactFormData {
  tutorName: string;
  whatsapp: string;
  petNameAndSpecies: string;
  serviceCategory: string;
  notes: string;
}

export type ValidationErrors = Partial<Record<keyof ContactFormData, string>>;

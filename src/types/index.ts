export type PetSpeciesFilter = 'Todos' | 'Cães' | 'Gatos' | 'Cães & Gatos';

export type CareModalityFilter =
  | 'Todas'
  | 'Clínica & Vacinação'
  | 'Banho & Tosa + Táxi PET'
  | 'Cirurgia & Exames'
  | 'Prevenção & Parasitas';

export type SpecialtyAreaFilter =
  | 'Todas'
  | 'Clínica Geral & Vacinas'
  | 'Estética & Táxi PET'
  | 'Cirurgia & Castração'
  | 'Controle de Pulgas & Carrapatos'
  | 'Exames & Diagnóstico'
  | 'Cuidado Felino';

export type ProductCategoryFilter =
  | 'Todos'
  | 'Rações PremieR & Geral'
  | 'Antipulgas & Carrapatos'
  | 'Caminhas, Bebedouros & Acessórios'
  | 'Farmácia & Higiene Pet';

export interface ProductShowcaseItem {
  id: string;
  name: string;
  brand: string;
  category: Exclude<ProductCategoryFilter, 'Todos'>;
  presentation: string;
  indication: string;
  priceTag: string;
  badge?: string;
  bgTone: string;
  image: string;
  inStockStore: boolean;
}

export interface TreatmentPosterCard {
  id: string;
  title: string;
  subtitle: string;
  tag: string;
  bgTone: string;
  accentColor: string;
  image: string;
  whatsappPrompt: string;
}

export interface CatalogItem {
  id: string;
  title: string;
  subtitle: string;
  modality: Exclude<CareModalityFilter, 'Todas'>;
  specialty: Exclude<SpecialtyAreaFilter, 'Todas'>;
  species: Exclude<PetSpeciesFilter, 'Todos'>;
  durationOrSla: string;
  unitWing: string;
  doctorLead: string;
  crmv: string;
  priceLabel: string;
  returnPolicy: string;
  badgeText: string;
  isUrgentAvailable?: boolean;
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

export interface CatalogFilters {
  modality: CareModalityFilter;
  specialty: SpecialtyAreaFilter;
  species: PetSpeciesFilter;
}

export interface ExclusiveWingItem {
  id: string;
  name: string;
  wingCode: string;
  status: 'Disponível Agora' | 'Últimos Horários Hoje' | 'Atendimento Diário';
  slotsAvailable: number;
  waitTime: string;
  environmentSpec: string;
  highlight: string;
}

export interface MetricItem {
  id: string;
  value: string;
  unit: string;
  label: string;
  description: string;
  badge: string;
  iconName: 'Stethoscope' | 'Clock' | 'ShieldCheck' | 'HeartPulse';
}

export interface BookingFormData {
  tutorName: string;
  whatsapp: string;
  petNameAndAge: string;
  speciesAndWeight: string;
  clinicalNeed: string;
}

export interface ValidationErrors {
  tutorName?: string;
  whatsapp?: string;
  petNameAndAge?: string;
  speciesAndWeight?: string;
  clinicalNeed?: string;
}

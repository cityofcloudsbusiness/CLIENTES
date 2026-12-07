import {
  BookingFormData,
  ValidationErrors,
  CatalogItem,
  ExclusiveWingItem,
  ProductShowcaseItem,
} from '@/types';
import { CLINIC_CONFIG } from '@/data/mockData';

export function validateBookingForm(data: BookingFormData): {
  isValid: boolean;
  errors: ValidationErrors;
} {
  const errors: ValidationErrors = {};

  if (!data.tutorName || data.tutorName.trim().length < 3) {
    errors.tutorName = 'Por favor, informe seu nome completo (mínimo 3 caracteres).';
  }

  const digitsOnly = data.whatsapp.replace(/\D/g, '');
  if (!digitsOnly || digitsOnly.length < 8 || digitsOnly.length > 13) {
    errors.whatsapp = 'Informe um WhatsApp ou telefone válido.';
  }

  if (!data.petNameAndAge || data.petNameAndAge.trim().length < 2) {
    errors.petNameAndAge = 'Informe o nome e a idade aproximada do seu pet.';
  }

  if (!data.speciesAndWeight || data.speciesAndWeight.trim().length < 2) {
    errors.speciesAndWeight = 'Selecione a espécie / porte do pet.';
  }

  if (!data.clinicalNeed || data.clinicalNeed.trim().length < 3) {
    errors.clinicalNeed = 'Selecione o serviço ou produto desejado.';
  }

  return {
    isValid: Object.keys(errors).length === 0,
    errors,
  };
}

export function buildGeneralWhatsAppUrl(customMessage?: string): string {
  const text =
    customMessage ||
    'Olá, Dog Clin Veterinária! Vim pelo site e gostaria de agendar atendimento ou consultar um produto da loja.';
  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildEmergencyWhatsAppUrl(): string {
  const text =
    'Olá, Dog Clin! Preciso de orientação / atendimento veterinário prioritário para o meu pet. Estou entrando em contato pelo site.';
  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildProductWhatsAppUrl(product: ProductShowcaseItem): string {
  const text = [
    `Olá, equipe Dog Clin! Vi na Vitrine do Pet Shop no site e gostaria de consultar disponibilidade e valor:`,
    ``,
    `• *Produto:* ${product.name}`,
    `• *Linha/Marca:* ${product.brand}`,
    `• *Categoria:* ${product.category}`,
    ``,
    `Tem disponível na loja hoje?`,
  ].join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildWingReservationWhatsAppUrl(wing: ExclusiveWingItem): string {
  const text = [
    `Olá, Recepção Dog Clin! Gostaria de verificar horários no setor:`,
    ``,
    `• *Setor:* ${wing.name}`,
    `• *Detalhe:* ${wing.highlight}`,
    ``,
    `Podem me informar os horários disponíveis?`,
  ].join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildCatalogItemWhatsAppUrl(item: CatalogItem, isVisitOrExam = false): string {
  const actionLabel = isVisitOrExam
    ? 'confirmar orientações e agendar horário'
    : 'receber informações e horários disponíveis';

  const text = [
    `Olá, equipe Dog Clin! Vi no site e gostaria de ${actionLabel}:`,
    ``,
    `• *Serviço:* ${item.title}`,
    `• *Área:* ${item.specialty} (${item.species})`,
    ``,
    `Aguardo retorno para agendarmos!`,
  ].join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildFormSubmissionWhatsAppUrl(data: BookingFormData): string {
  const text = [
    `Olá, Dog Clin Veterinária! Enviei meu pedido de agendamento pelo site:`,
    ``,
    `• *Tutor(a):* ${data.tutorName.trim()}`,
    `• *Telefone/WhatsApp:* ${data.whatsapp.trim()}`,
    `• *Pet (Nome/Idade):* ${data.petNameAndAge.trim()}`,
    `• *Espécie & Porte:* ${data.speciesAndWeight.trim()}`,
    `• *Serviço / Produto:* ${data.clinicalNeed.trim()}`,
    ``,
    `Gostaria de confirmar disponibilidade!`,
  ].join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

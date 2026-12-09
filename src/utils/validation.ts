import { CatalogItem, ContactFormData, ValidationErrors } from '@/types';
import { CLINIC_CONFIG } from '@/data/clinicData';

export function buildGeneralWhatsAppUrl(customMessage?: string): string {
  const text =
    customMessage ||
    'Olá, Clube do Cão! Vim pelo site e gostaria de informações sobre consultas, banho e tosa ou produtos do pet shop.';
  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildCatalogWhatsAppUrl(item: CatalogItem): string {
  const message = [
    `Olá, *Clube do Cão*! Gostaria de mais informações sobre:`,
    ``,
    `*Serviço/Item:* ${item.title} (${item.code})`,
    `*Categoria:* ${item.category}`,
    `*Indicação:* ${item.petTarget}`,
    ``,
    `Podem me informar disponibilidade, horários ou valores?`,
  ].join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
}

export function buildContactFormWhatsAppUrl(data: ContactFormData): string {
  const message = [
    `Olá, *Clube do Cão Araguari*! Gostaria de solicitar atendimento pelo site:`,
    ``,
    `*Tutor:* ${data.tutorName.trim()}`,
    `*WhatsApp:* ${data.whatsapp.trim()}`,
    `*Pet / Raça ou Espécie:* ${data.petNameAndSpecies.trim()}`,
    `*Assunto:* ${data.serviceCategory.trim()}`,
    data.notes.trim() ? `*Observações:* ${data.notes.trim()}` : '',
  ]
    .filter(Boolean)
    .join('\n');

  return `https://wa.me/${CLINIC_CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
}

export function formatWhatsAppPhone(value: string): string {
  const digits = value.replace(/\D/g, '').slice(0, 11);
  if (digits.length <= 2) return digits;
  if (digits.length <= 6) return `(${digits.slice(0, 2)}) ${digits.slice(2)}`;
  if (digits.length <= 10) {
    return `(${digits.slice(0, 2)}) ${digits.slice(2, 6)}-${digits.slice(6)}`;
  }
  return `(${digits.slice(0, 2)}) ${digits.slice(2, 7)}-${digits.slice(7)}`;
}

export function validateContactForm(data: ContactFormData): ValidationErrors {
  const errors: ValidationErrors = {};

  if (!data.tutorName.trim() || data.tutorName.trim().length < 3) {
    errors.tutorName = 'Informe seu nome completo.';
  }

  const phoneDigits = data.whatsapp.replace(/\D/g, '');
  if (phoneDigits.length < 10) {
    errors.whatsapp = 'Informe um WhatsApp válido com DDD (ex: 34 98858-7525).';
  }

  if (!data.petNameAndSpecies.trim() || data.petNameAndSpecies.trim().length < 2) {
    errors.petNameAndSpecies = 'Informe o nome e a espécie do pet (ex: Mel, Shih-Tzu).';
  }

  if (!data.serviceCategory.trim()) {
    errors.serviceCategory = 'Selecione o tipo de atendimento ou produto.';
  }

  return errors;
}

import { BookingFormData, ExamCatalogItem, ValidationErrors } from '@/types';
import { LAB_CONFIG } from '@/data/mockData';

export function buildGeneralWhatsAppUrl(customMessage?: string): string {
  const text =
    customMessage ||
    'Olá, Animal Lab! Vim pelo site e gostaria de informações sobre agendamento de exames veterinários em Araguari.';
  return `https://wa.me/${LAB_CONFIG.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

export function buildExamWhatsAppUrl(exam: ExamCatalogItem): string {
  const message = [
    `Olá, *Animal Lab*! Gostaria de agendar um exame veterinário:`,
    ``,
    `*Exame:* ${exam.title} (${exam.code})`,
    `*Categoria:* ${exam.category}`,
    `*Espécie:* ${exam.species}`,
    ``,
    `Podem me informar horários disponíveis, orientações de preparo e valores/cobertura de plano?`,
  ].join('\n');

  return `https://wa.me/${LAB_CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
}

export function buildBookingFormWhatsAppUrl(data: BookingFormData): string {
  const message = [
    `Olá, *Animal Lab Araguari*! Gostaria de solicitar um agendamento pelo site:`,
    ``,
    `*Nome:* ${data.tutorName.trim()}`,
    `*WhatsApp:* ${data.whatsapp.trim()}`,
    `*Pet / Espécie:* ${data.petNameAndSpecies.trim()}`,
    `*Exame Desejado:* ${data.examCategory.trim()}`,
    `*Pedido Médico / Plano Pet:* ${data.hasVetOrderOrPlan.trim()}`,
  ].join('\n');

  return `https://wa.me/${LAB_CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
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

export function validateBookingForm(data: BookingFormData): ValidationErrors {
  const errors: ValidationErrors = {};

  if (!data.tutorName.trim() || data.tutorName.trim().length < 3) {
    errors.tutorName = 'Informe seu nome completo (ou nome da clínica parceira).';
  }

  const phoneDigits = data.whatsapp.replace(/\D/g, '');
  if (phoneDigits.length < 10) {
    errors.whatsapp = 'Informe um WhatsApp válido com DDD (ex: 34 99798-3013).';
  }

  if (!data.petNameAndSpecies.trim() || data.petNameAndSpecies.trim().length < 2) {
    errors.petNameAndSpecies = 'Informe o nome e a espécie do pet (ex: Thor, cão).';
  }

  if (!data.examCategory.trim()) {
    errors.examCategory = 'Selecione ou informe o exame desejado.';
  }

  if (!data.hasVetOrderOrPlan.trim()) {
    errors.hasVetOrderOrPlan = 'Selecione se é particular ou plano pet / pedido médico.';
  }

  return errors;
}

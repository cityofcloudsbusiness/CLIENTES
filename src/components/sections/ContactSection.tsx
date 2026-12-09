'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
  AlertCircle,
  CheckCircle2,
  MapPin,
  Phone,
  Clock,
  MessageCircle,
  Send,
} from 'lucide-react';
import { ContactFormData, ValidationErrors } from '@/types';
import { CLINIC_CONFIG } from '@/data/clinicData';
import {
  buildContactFormWhatsAppUrl,
  formatWhatsAppPhone,
  validateContactForm,
} from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';

const INITIAL_FORM: ContactFormData = {
  tutorName: '',
  whatsapp: '',
  petNameAndSpecies: '',
  serviceCategory: '',
  notes: '',
};

export function ContactSection() {
  const [formData, setFormData] = useState<ContactFormData>(INITIAL_FORM);
  const [errors, setErrors] = useState<ValidationErrors>({});
  const [submittedUrl, setSubmittedUrl] = useState<string | null>(null);

  const handleChange = (field: keyof ContactFormData, value: string) => {
    const formatted = field === 'whatsapp' ? formatWhatsAppPhone(value) : value;
    setFormData((prev) => ({ ...prev, [field]: formatted }));
    if (errors[field]) {
      setErrors((prev) => ({ ...prev, [field]: undefined }));
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const validationErrors = validateContactForm(formData);
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      return;
    }

    const url = buildContactFormWhatsAppUrl(formData);
    setSubmittedUrl(url);
    window.open(url, '_blank', 'noopener,noreferrer');
  };

  return (
    <section id="contato" className="py-20 sm:py-24 bg-[#F4F7FC] border-t border-[#071742]/10">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
          {/* Coluna Esquerda: Canais Diretos */}
          <div className="lg:col-span-5 space-y-6">
            <Badge variant="royal">Atendimento &amp; Agendamento</Badge>
            <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#071742] leading-tight">
              Fale com a <span className="text-[#EC3B84]">Clube do Cão</span> em segundos.
            </h2>
            <p className="text-sm sm:text-base text-[#4A5875] leading-relaxed">
              Agende consultas veterinárias, vacinas, banho e tosa ou consulte o estoque de rações e
              medicamentos direto pelo nosso WhatsApp oficial.
            </p>

            <div className="space-y-4 pt-2">
              <div className="rounded-2xl bg-white border border-[#071742]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#EAF2FF] text-[#256EE8] flex items-center justify-center shrink-0">
                  <MapPin className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-bold text-[#071742] block">Endereço em Araguari</span>
                  <span className="text-[#4F5D78] block">{CLINIC_CONFIG.addressFull}</span>
                </div>
              </div>

              <div className="rounded-2xl bg-white border border-[#071742]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#FDEBF3] text-[#EC3B84] flex items-center justify-center shrink-0">
                  <Clock className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-bold text-[#071742] block">Horário de Atendimento</span>
                  <span className="text-[#4F5D78] block">{CLINIC_CONFIG.openingHoursWeek}</span>
                  <span className="text-[#4F5D78] block">{CLINIC_CONFIG.openingHoursSat}</span>
                  <span className="text-xs text-[#6B7A96]">{CLINIC_CONFIG.weekendNote}</span>
                </div>
              </div>

              <div className="rounded-2xl bg-white border border-[#071742]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#E6F9FC] text-[#0E7C90] flex items-center justify-center shrink-0">
                  <Phone className="w-5 h-5" />
                </div>
                <div className="text-sm space-y-0.5">
                  <span className="font-bold text-[#071742] block">Telefones e WhatsApp</span>
                  <span className="text-[#4F5D78] block">
                    Fixo:{' '}
                    <a href={CLINIC_CONFIG.phoneHref} className="font-bold text-[#071742] hover:text-[#256EE8]">
                      {CLINIC_CONFIG.phoneDisplay}
                    </a>
                  </span>
                  <span className="text-[#4F5D78] block">
                    WhatsApp / Cel:{' '}
                    <strong className="text-[#071742]">{CLINIC_CONFIG.whatsappDisplay}</strong> •{' '}
                    <a
                      href={CLINIC_CONFIG.secondaryPhoneHref}
                      className="font-bold text-[#071742] hover:text-[#256EE8]"
                    >
                      {CLINIC_CONFIG.secondaryPhoneDisplay}
                    </a>
                  </span>
                </div>
              </div>
            </div>
          </div>

          {/* Coluna Direita: Formulário Validado -> WhatsApp */}
          <motion.div
            initial={{ opacity: 0, y: 16 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            className="lg:col-span-7 rounded-3xl bg-white border border-[#256EE8]/15 shadow-xl shadow-[#081C4D]/6 p-6 sm:p-9"
          >
            {submittedUrl ? (
              <div className="py-8 text-center space-y-5">
                <div className="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                  <CheckCircle2 className="w-9 h-9" />
                </div>
                <div className="space-y-2">
                  <h3 className="font-display text-2xl font-extrabold text-[#071742]">
                    Mensagem Pronta no WhatsApp!
                  </h3>
                  <p className="text-sm text-[#4F5D78] max-w-md mx-auto">
                    Abrimos uma conversa com a <strong>Clube do Cão</strong> já com os dados do seu
                    pet preenchidos. Caso a aba não tenha aberto, clique abaixo.
                  </p>
                </div>
                <div className="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                  <Button variant="whatsapp" size="lg" href={submittedUrl} target="_blank">
                    <MessageCircle className="w-4 h-4" />
                    Abrir WhatsApp Agora
                  </Button>
                  <Button
                    variant="outlineDark"
                    onClick={() => {
                      setSubmittedUrl(null);
                      setFormData(INITIAL_FORM);
                    }}
                  >
                    Nova Solicitação
                  </Button>
                </div>
              </div>
            ) : (
              <form onSubmit={handleSubmit} noValidate className="space-y-5">
                <div className="space-y-1">
                  <h3 className="font-display text-xl sm:text-2xl font-extrabold text-[#071742]">
                    Solicitar Agendamento ou Orçamento
                  </h3>
                  <p className="text-xs sm:text-sm text-[#5A6B8C]">
                    Preencha os campos para enviar sua mensagem formatada direto para nossa equipe.
                  </p>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label
                      htmlFor="tutorName"
                      className="block text-xs font-bold text-[#071742] mb-1.5"
                    >
                      Seu Nome *
                    </label>
                    <input
                      id="tutorName"
                      type="text"
                      value={formData.tutorName}
                      onChange={(e) => handleChange('tutorName', e.target.value)}
                      placeholder="Ex: Maria Clara"
                      className="w-full px-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] focus:outline-none focus:border-[#256EE8] focus:bg-white"
                    />
                    {errors.tutorName && (
                      <p className="mt-1 text-xs text-[#EC3B84] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5" />
                        {errors.tutorName}
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="whatsapp"
                      className="block text-xs font-bold text-[#071742] mb-1.5"
                    >
                      Seu WhatsApp *
                    </label>
                    <input
                      id="whatsapp"
                      type="tel"
                      value={formData.whatsapp}
                      onChange={(e) => handleChange('whatsapp', e.target.value)}
                      placeholder="(34) 99999-9999"
                      className="w-full px-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] focus:outline-none focus:border-[#256EE8] focus:bg-white"
                    />
                    {errors.whatsapp && (
                      <p className="mt-1 text-xs text-[#EC3B84] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5" />
                        {errors.whatsapp}
                      </p>
                    )}
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label
                      htmlFor="petNameAndSpecies"
                      className="block text-xs font-bold text-[#071742] mb-1.5"
                    >
                      Nome e Espécie/Raça do Pet *
                    </label>
                    <input
                      id="petNameAndSpecies"
                      type="text"
                      value={formData.petNameAndSpecies}
                      onChange={(e) => handleChange('petNameAndSpecies', e.target.value)}
                      placeholder="Ex: Thor (Pastor Alemão)"
                      className="w-full px-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] focus:outline-none focus:border-[#256EE8] focus:bg-white"
                    />
                    {errors.petNameAndSpecies && (
                      <p className="mt-1 text-xs text-[#EC3B84] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5" />
                        {errors.petNameAndSpecies}
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="serviceCategory"
                      className="block text-xs font-bold text-[#071742] mb-1.5"
                    >
                      O que você precisa? *
                    </label>
                    <select
                      id="serviceCategory"
                      value={formData.serviceCategory}
                      onChange={(e) => handleChange('serviceCategory', e.target.value)}
                      className="w-full px-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] focus:outline-none focus:border-[#256EE8] focus:bg-white"
                    >
                      <option value="">Selecione...</option>
                      <option value="Consulta Veterinária">Consulta Veterinária</option>
                      <option value="Vacinação ou Exames">Vacinação ou Exames</option>
                      <option value="Banho e Tosa">Banho e Tosa</option>
                      <option value="Rações, Farmácia ou Pet Shop">
                        Rações, Farmácia ou Pet Shop
                      </option>
                    </select>
                    {errors.serviceCategory && (
                      <p className="mt-1 text-xs text-[#EC3B84] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5" />
                        {errors.serviceCategory}
                      </p>
                    )}
                  </div>
                </div>

                <div>
                  <label htmlFor="notes" className="block text-xs font-bold text-[#071742] mb-1.5">
                    Observações (opcional)
                  </label>
                  <textarea
                    id="notes"
                    rows={3}
                    value={formData.notes}
                    onChange={(e) => handleChange('notes', e.target.value)}
                    placeholder="Informe dia preferido, tipo de ração ou dúvidas..."
                    className="w-full px-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] focus:outline-none focus:border-[#256EE8] focus:bg-white resize-none"
                  />
                </div>

                <Button type="submit" variant="primary" size="lg" className="w-full">
                  <Send className="w-4 h-4" />
                  Enviar Solicitação via WhatsApp
                </Button>
              </form>
            )}
          </motion.div>
        </div>
      </div>
    </section>
  );
}

'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
  AlertCircle,
  CheckCircle2,
  MessageCircle,
  MapPin,
  Clock,
  PhoneCall,
  Send,
  Car,
} from 'lucide-react';
import { BookingFormData, ValidationErrors } from '@/types';
import { CLINIC_CONFIG } from '@/data/mockData';
import {
  validateBookingForm,
  buildFormSubmissionWhatsAppUrl,
  buildEmergencyWhatsAppUrl,
} from '@/utils/validation';
import { DogClinLogoBadge, PawWatermark } from '@/components/ui/DogClinBrand';

const INITIAL_FORM: BookingFormData = {
  tutorName: '',
  whatsapp: '',
  petNameAndAge: '',
  speciesAndWeight: 'Cão (Porte Pequeno / Médio)',
  clinicalNeed: 'Banho & Tosa (com ou sem Táxi PET)',
};

export function ContactSection() {
  const [formData, setFormData] = useState<BookingFormData>(INITIAL_FORM);
  const [errors, setErrors] = useState<ValidationErrors>({});
  const [isSubmitted, setIsSubmitted] = useState(false);

  const handleChange = (field: keyof BookingFormData, value: string) => {
    setFormData((prev) => ({ ...prev, [field]: value }));
    if (errors[field]) {
      setErrors((prev) => ({ ...prev, [field]: undefined }));
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const validation = validateBookingForm(formData);

    if (!validation.isValid) {
      setErrors(validation.errors);
      return;
    }

    setErrors({});
    setIsSubmitted(true);
    const waUrl = buildFormSubmissionWhatsAppUrl(formData);
    window.open(waUrl, '_blank', 'noopener,noreferrer');
  };

  return (
    <section
      id="agendamento"
      className="py-18 sm:py-22 bg-[#1A1D5C] text-white relative overflow-hidden border-t-4 border-[#FFD400]"
    >
      <PawWatermark className="absolute left-6 bottom-6 w-48 h-48 text-white/5 pointer-events-none" />

      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        {/* Layout Invertido: Formulário à ESQUERDA, Localização & Telefones à DIREITA */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          {/* Coluna Esquerda: Formulário Rápido */}
          <div className="lg:col-span-7 order-2 lg:order-1">
            <div className="rounded-3xl bg-white text-[#1A1D5C] p-6 sm:p-8 shadow-2xl border-2 border-[#FFD400]/35">
              {isSubmitted ? (
                <motion.div
                  initial={{ opacity: 0, scale: 0.96 }}
                  animate={{ opacity: 1, scale: 1 }}
                  className="py-6 text-center space-y-4"
                >
                  <div className="w-14 h-14 rounded-full bg-[#EBF0FF] text-[#1D3FD1] flex items-center justify-center mx-auto">
                    <CheckCircle2 className="w-8 h-8" />
                  </div>
                  <h3 className="font-display text-2xl font-extrabold text-[#1A1D5C]">
                    Pedido Enviado para o WhatsApp!
                  </h3>
                  <p className="text-xs sm:text-sm text-[#4C567A] max-w-md mx-auto">
                    Abrimos o WhatsApp da <strong>Dog Clin Veterinária</strong> com os dados de{' '}
                    <strong>{formData.petNameAndAge}</strong>.
                  </p>
                  <div className="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <a
                      href={buildFormSubmissionWhatsAppUrl(formData)}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="px-6 py-3 rounded-full bg-[#1D3FD1] text-white text-xs font-extrabold inline-flex items-center gap-2"
                    >
                      <MessageCircle className="w-4 h-4 text-[#FFD400]" />
                      <span>Reabrir WhatsApp</span>
                    </a>
                    <button
                      type="button"
                      onClick={() => {
                        setIsSubmitted(false);
                        setFormData(INITIAL_FORM);
                      }}
                      className="px-5 py-3 rounded-full bg-[#F3F6FF] text-[#1A1D5C] text-xs font-extrabold cursor-pointer"
                    >
                      Novo Agendamento
                    </button>
                  </div>
                </motion.div>
              ) : (
                <form onSubmit={handleSubmit} noValidate className="space-y-4">
                  <div className="border-b border-[#1D3FD1]/12 pb-3.5">
                    <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                      Atendimento Rápido em Araguari
                    </span>
                    <h3 className="font-display text-2xl font-extrabold text-[#1A1D5C] mt-0.5">
                      Agende Consulta, Banho ou Pedido na Loja
                    </h3>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label
                        htmlFor="tutorName"
                        className="block text-xs font-extrabold text-[#1A1D5C] mb-1"
                      >
                        Seu Nome *
                      </label>
                      <input
                        id="tutorName"
                        type="text"
                        value={formData.tutorName}
                        onChange={(e) => handleChange('tutorName', e.target.value)}
                        placeholder="Como podemos te chamar?"
                        className="w-full rounded-xl bg-[#F3F6FF] px-3.5 py-2.5 text-sm text-[#1A1D5C] border border-[#1D3FD1]/20 focus:outline-none focus:border-[#1D3FD1] focus:bg-white"
                      />
                      {errors.tutorName && (
                        <p className="mt-1 flex items-center gap-1 text-[11px] text-red-600 font-semibold">
                          <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                          <span>{errors.tutorName}</span>
                        </p>
                      )}
                    </div>

                    <div>
                      <label
                        htmlFor="whatsapp"
                        className="block text-xs font-extrabold text-[#1A1D5C] mb-1"
                      >
                        Seu WhatsApp / Telefone *
                      </label>
                      <input
                        id="whatsapp"
                        type="tel"
                        value={formData.whatsapp}
                        onChange={(e) => handleChange('whatsapp', e.target.value)}
                        placeholder="Ex: (34) 98852-0000"
                        className="w-full rounded-xl bg-[#F3F6FF] px-3.5 py-2.5 text-sm text-[#1A1D5C] border border-[#1D3FD1]/20 focus:outline-none focus:border-[#1D3FD1] focus:bg-white"
                      />
                      {errors.whatsapp && (
                        <p className="mt-1 flex items-center gap-1 text-[11px] text-red-600 font-semibold">
                          <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                          <span>{errors.whatsapp}</span>
                        </p>
                      )}
                    </div>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label
                        htmlFor="petNameAndAge"
                        className="block text-xs font-extrabold text-[#1A1D5C] mb-1"
                      >
                        Nome do Pet e Idade *
                      </label>
                      <input
                        id="petNameAndAge"
                        type="text"
                        value={formData.petNameAndAge}
                        onChange={(e) => handleChange('petNameAndAge', e.target.value)}
                        placeholder="Ex: Bob, 4 anos"
                        className="w-full rounded-xl bg-[#F3F6FF] px-3.5 py-2.5 text-sm text-[#1A1D5C] border border-[#1D3FD1]/20 focus:outline-none focus:border-[#1D3FD1] focus:bg-white"
                      />
                      {errors.petNameAndAge && (
                        <p className="mt-1 flex items-center gap-1 text-[11px] text-red-600 font-semibold">
                          <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                          <span>{errors.petNameAndAge}</span>
                        </p>
                      )}
                    </div>

                    <div>
                      <label
                        htmlFor="speciesAndWeight"
                        className="block text-xs font-extrabold text-[#1A1D5C] mb-1"
                      >
                        Espécie &amp; Porte
                      </label>
                      <select
                        id="speciesAndWeight"
                        value={formData.speciesAndWeight}
                        onChange={(e) => handleChange('speciesAndWeight', e.target.value)}
                        className="w-full rounded-xl bg-[#F3F6FF] px-3.5 py-2.5 text-sm text-[#1A1D5C] border border-[#1D3FD1]/20 focus:outline-none focus:border-[#1D3FD1] focus:bg-white"
                      >
                        <option value="Cão (Porte Pequeno / Médio)">
                          Cão (Porte Pequeno / Médio)
                        </option>
                        <option value="Cão (Porte Grande)">Cão (Porte Grande)</option>
                        <option value="Gato">Gato</option>
                        <option value="Filhote (Cão ou Gato)">Filhote (Cão ou Gato)</option>
                      </select>
                    </div>
                  </div>

                  <div>
                    <label
                      htmlFor="clinicalNeed"
                      className="block text-xs font-extrabold text-[#1A1D5C] mb-1"
                    >
                      Como podemos ajudar hoje?
                    </label>
                    <select
                      id="clinicalNeed"
                      value={formData.clinicalNeed}
                      onChange={(e) => handleChange('clinicalNeed', e.target.value)}
                      className="w-full rounded-xl bg-[#F3F6FF] px-3.5 py-2.5 text-sm text-[#1A1D5C] border border-[#1D3FD1]/20 focus:outline-none focus:border-[#1D3FD1] focus:bg-white"
                    >
                      <option value="Banho & Tosa (com ou sem Táxi PET)">
                        Banho &amp; Tosa (com ou sem Táxi PET)
                      </option>
                      <option value="Consulta Veterinária / Vacinação">
                        Consulta Veterinária / Vacinação
                      </option>
                      <option value="Ração PremieR / Antipulgas / Produtos do Pet Shop">
                        Ração PremieR / Antipulgas / Produtos do Pet Shop
                      </option>
                      <option value="Cirurgia / Castração / Exames">
                        Cirurgia / Castração / Exames
                      </option>
                      <option value="Prevenção de Carrapatos / Alergia / Coceira">
                        Prevenção de Carrapatos / Alergia / Coceira
                      </option>
                    </select>
                  </div>

                  <button
                    type="submit"
                    className="w-full py-3.5 px-6 rounded-full bg-[#FFD400] hover:bg-[#EBC300] text-[#1A1D5C] text-xs sm:text-sm font-extrabold uppercase tracking-wider inline-flex items-center justify-center gap-2 transition-colors cursor-pointer shadow-md"
                  >
                    <Send className="w-4 h-4" />
                    <span>Enviar para o WhatsApp da Dog Clin</span>
                  </button>
                </form>
              )}
            </div>
          </div>

          {/* Coluna Direita: Onde Estamos + Telefones + Horário */}
          <div className="lg:col-span-5 order-1 lg:order-2 space-y-6">
            <div className="flex items-center gap-3.5">
              <DogClinLogoBadge size="md" />
              <div>
                <span className="font-display text-3xl font-extrabold text-[#FFD400] block leading-none">
                  Dog Clin
                </span>
                <span className="text-sm font-bold text-white/90">
                  Veterinária • {CLINIC_CONFIG.city}
                </span>
              </div>
            </div>

            <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-white leading-tight">
              Fale direto com a nossa recepção em Araguari.
            </h2>

            <p className="text-sm text-white/80 leading-relaxed">
              Preencha o formulário ao lado ou chame diretamente pelo nosso WhatsApp{' '}
              <strong className="text-[#FFD400]">{CLINIC_CONFIG.whatsappDisplay}</strong> ou fixo{' '}
              <strong className="text-white">{CLINIC_CONFIG.phoneDisplay}</strong>.
            </p>

            <div className="rounded-3xl bg-[#1D3FD1]/55 backdrop-blur-sm p-5 sm:p-6 space-y-4 border border-white/15 shadow-xl">
              <div className="flex items-start gap-3">
                <MapPin className="w-5 h-5 text-[#FFD400] shrink-0 mt-0.5" />
                <div className="text-xs text-white/90">
                  <strong className="block text-white text-sm font-extrabold">
                    {CLINIC_CONFIG.address}
                  </strong>
                  <span className="text-[#FFD400] font-semibold">
                    {CLINIC_CONFIG.addressReference}
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-3 pt-3 border-t border-white/15">
                <Clock className="w-5 h-5 text-[#FFD400] shrink-0 mt-0.5" />
                <div className="text-xs text-white/90">
                  <strong className="block text-white font-extrabold">
                    Horário de Atendimento: {CLINIC_CONFIG.hoursDisplay}
                  </strong>
                  <span>Clínica, Cirurgia, Vacinação, Banho &amp; Tosa e Pet Shop.</span>
                </div>
              </div>

              <div className="flex items-start gap-3 pt-3 border-t border-white/15">
                <Car className="w-5 h-5 text-[#FFD400] shrink-0 mt-0.5" />
                <div className="text-xs text-white/90">
                  <strong className="block text-white font-extrabold">
                    Táxi PET em Araguari
                  </strong>
                  <span>Consulte disponibilidade de busca e entrega para o seu bairro.</span>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-white/15">
                <a
                  href={`tel:${CLINIC_CONFIG.phoneRaw}`}
                  className="inline-flex items-center gap-1.5 text-xs font-extrabold text-white hover:text-[#FFD400] transition-colors"
                >
                  <PhoneCall className="w-4 h-4 text-[#FFD400]" />
                  <span>Fixo: {CLINIC_CONFIG.phoneDisplay}</span>
                </a>
                <a
                  href={buildEmergencyWhatsAppUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#1A1D5C] bg-[#FFD400] hover:bg-[#EBC300] px-4 py-2 rounded-full transition-colors"
                >
                  <MessageCircle className="w-3.5 h-3.5" />
                  <span>Atendimento Prioritário</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

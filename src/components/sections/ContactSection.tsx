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
import { BookingFormData, ValidationErrors } from '@/types';
import { LAB_CONFIG } from '@/data/mockData';
import {
  buildBookingFormWhatsAppUrl,
  formatWhatsAppPhone,
  validateBookingForm,
} from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';

const INITIAL_FORM: BookingFormData = {
  tutorName: '',
  whatsapp: '',
  petNameAndSpecies: '',
  examCategory: '',
  hasVetOrderOrPlan: '',
};

export function ContactSection() {
  const [formData, setFormData] = useState<BookingFormData>(INITIAL_FORM);
  const [errors, setErrors] = useState<ValidationErrors>({});
  const [submittedUrl, setSubmittedUrl] = useState<string | null>(null);

  const handleChange = (field: keyof BookingFormData, value: string) => {
    const formatted = field === 'whatsapp' ? formatWhatsAppPhone(value) : value;
    setFormData((prev) => ({ ...prev, [field]: formatted }));
    if (errors[field]) {
      setErrors((prev) => ({ ...prev, [field]: undefined }));
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const validationErrors = validateBookingForm(formData);
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      return;
    }

    const url = buildBookingFormWhatsAppUrl(formData);
    setSubmittedUrl(url);
    window.open(url, '_blank', 'noopener,noreferrer');
  };

  return (
    <section id="contato" className="py-20 sm:py-24 bg-[#F4F7FC] border-t border-[#233876]/10">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
          {/* Coluna Esquerda: Informações Diretas de Atendimento */}
          <div className="lg:col-span-5 space-y-6">
            <Badge variant="sky">Agendamento Rápido &amp; Orçamento</Badge>
            <h2 className="text-3xl sm:text-4xl font-extrabold text-[#050E36] leading-tight">
              Agende o exame do seu pet em menos de{' '}
              <span className="font-serif italic text-[#233876]">1 minuto</span>.
            </h2>
            <p className="text-sm sm:text-base text-[#4F5D78] leading-relaxed">
              Preencha os dados ao lado e envie direto para o nosso WhatsApp oficial. Nossa
              recepção confirma o melhor horário, orienta o jejum necessário e verifica a cobertura
              do seu plano pet.
            </p>

            <div className="space-y-4 pt-2">
              <div className="rounded-2xl bg-white border border-[#233876]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#EAF4FF] text-[#0B8DF5] flex items-center justify-center shrink-0">
                  <MapPin className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-bold text-[#050E36] block">Endereço em Araguari</span>
                  <span className="text-[#4F5D78] block">{LAB_CONFIG.addressFull}</span>
                </div>
              </div>

              <div className="rounded-2xl bg-white border border-[#233876]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#EAF4FF] text-[#0B8DF5] flex items-center justify-center shrink-0">
                  <Clock className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-bold text-[#050E36] block">Horário de Funcionamento</span>
                  <span className="text-[#4F5D78] block">{LAB_CONFIG.openingHours}</span>
                  <span className="text-xs text-[#6B7A96]">{LAB_CONFIG.weekendNote}</span>
                </div>
              </div>

              <div className="rounded-2xl bg-white border border-[#233876]/10 p-4 flex items-start gap-3.5">
                <div className="w-10 h-10 rounded-xl bg-[#EAF4FF] text-[#0B8DF5] flex items-center justify-center shrink-0">
                  <Phone className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-bold text-[#050E36] block">Telefones de Contato</span>
                  <span className="text-[#4F5D78] block">
                    Fixo: <strong className="text-[#050E36]">{LAB_CONFIG.phoneDisplay}</strong> •
                    WhatsApp:{' '}
                    <strong className="text-[#050E36]">{LAB_CONFIG.whatsappDisplay}</strong>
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
            className="lg:col-span-7 rounded-3xl bg-white border border-[#233876]/12 shadow-xl shadow-[#050E36]/6 p-6 sm:p-9"
          >
            {submittedUrl ? (
              <div className="py-8 text-center space-y-5">
                <div className="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                  <CheckCircle2 className="w-9 h-9" />
                </div>
                <div className="space-y-2">
                  <h3 className="text-2xl font-extrabold text-[#050E36]">
                    Solicitação Encaminhada!
                  </h3>
                  <p className="text-sm text-[#4F5D78] max-w-md mx-auto">
                    Abrimos uma conversa no WhatsApp da <strong>Animal Lab</strong> com os dados do
                    exame já preenchidos. Se a janela não abriu automaticamente, clique no botão
                    abaixo.
                  </p>
                </div>
                <div className="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                  <Button
                    variant="whatsapp"
                    size="lg"
                    href={submittedUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    <MessageCircle className="w-5 h-5" />
                    Abrir WhatsApp Agora
                  </Button>
                  <Button
                    variant="outline"
                    size="lg"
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
                <div className="pb-2 border-b border-[#233876]/8">
                  <h3 className="text-xl font-bold text-[#050E36]">
                    Solicitar Horário ou Orçamento de Exame
                  </h3>
                  <p className="text-xs text-[#5C6982] mt-1">
                    Atendimento para tutores e encaminhamentos de médicos veterinários.
                  </p>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  {/* Nome */}
                  <div className="space-y-1.5">
                    <label
                      htmlFor="tutorName"
                      className="block text-xs font-bold text-[#050E36]"
                    >
                      Seu Nome Completo (ou Clínica) *
                    </label>
                    <input
                      id="tutorName"
                      type="text"
                      placeholder="Ex: Maria Clara Silva"
                      value={formData.tutorName}
                      onChange={(e) => handleChange('tutorName', e.target.value)}
                      className={`w-full rounded-lg border px-4 py-3 text-sm text-[#050E36] bg-[#F9FBFE] focus:outline-none transition-colors ${
                        errors.tutorName
                          ? 'border-[#C24124] focus:border-[#C24124]'
                          : 'border-[#233876]/15 focus:border-[#0B8DF5]'
                      }`}
                    />
                    {errors.tutorName && (
                      <p className="text-xs text-[#C24124] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        {errors.tutorName}
                      </p>
                    )}
                  </div>

                  {/* WhatsApp */}
                  <div className="space-y-1.5">
                    <label
                      htmlFor="whatsapp"
                      className="block text-xs font-bold text-[#050E36]"
                    >
                      WhatsApp com DDD *
                    </label>
                    <input
                      id="whatsapp"
                      type="tel"
                      placeholder="(34) 99999-9999"
                      value={formData.whatsapp}
                      onChange={(e) => handleChange('whatsapp', e.target.value)}
                      className={`w-full rounded-lg border px-4 py-3 text-sm text-[#050E36] bg-[#F9FBFE] focus:outline-none transition-colors ${
                        errors.whatsapp
                          ? 'border-[#C24124] focus:border-[#C24124]'
                          : 'border-[#233876]/15 focus:border-[#0B8DF5]'
                      }`}
                    />
                    {errors.whatsapp && (
                      <p className="text-xs text-[#C24124] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        {errors.whatsapp}
                      </p>
                    )}
                  </div>
                </div>

                {/* Pet e Espécie */}
                <div className="space-y-1.5">
                  <label
                    htmlFor="petNameAndSpecies"
                    className="block text-xs font-bold text-[#050E36]"
                  >
                    Nome e Espécie do Pet *
                  </label>
                  <input
                    id="petNameAndSpecies"
                    type="text"
                    placeholder="Ex: Thor (Cão, porte médio) ou Mia (Gata, 8 anos)"
                    value={formData.petNameAndSpecies}
                    onChange={(e) => handleChange('petNameAndSpecies', e.target.value)}
                    className={`w-full rounded-lg border px-4 py-3 text-sm text-[#050E36] bg-[#F9FBFE] focus:outline-none transition-colors ${
                      errors.petNameAndSpecies
                        ? 'border-[#C24124] focus:border-[#C24124]'
                        : 'border-[#233876]/15 focus:border-[#0B8DF5]'
                    }`}
                  />
                  {errors.petNameAndSpecies && (
                    <p className="text-xs text-[#C24124] flex items-center gap-1">
                      <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                      {errors.petNameAndSpecies}
                    </p>
                  )}
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  {/* Exame Desejado */}
                  <div className="space-y-1.5">
                    <label
                      htmlFor="examCategory"
                      className="block text-xs font-bold text-[#050E36]"
                    >
                      Exame Desejado *
                    </label>
                    <select
                      id="examCategory"
                      value={formData.examCategory}
                      onChange={(e) => handleChange('examCategory', e.target.value)}
                      className={`w-full rounded-lg border px-4 py-3 text-sm text-[#050E36] bg-[#F9FBFE] focus:outline-none transition-colors ${
                        errors.examCategory
                          ? 'border-[#C24124] focus:border-[#C24124]'
                          : 'border-[#233876]/15 focus:border-[#0B8DF5]'
                      }`}
                    >
                      <option value="">Selecione o exame...</option>
                      <option value="Hemograma e Exames de Sangue">
                        Hemograma e Exames de Sangue
                      </option>
                      <option value="Raio-X Digital Veterinário">
                        Raio-X Digital Veterinário
                      </option>
                      <option value="Ultrassonografia Veterinária">
                        Ultrassonografia Veterinária
                      </option>
                      <option value="Painel Pré-Operatório / Check-up">
                        Painel Pré-Operatório / Check-up
                      </option>
                      <option value="Testes Rápidos (Leishmaniose, FIV/FeLV, etc.)">
                        Testes Rápidos (Leishmaniose, FIV/FeLV, etc.)
                      </option>
                      <option value="Outro exame / Enviar foto do pedido médico">
                        Outro exame / Enviar foto do pedido médico
                      </option>
                    </select>
                    {errors.examCategory && (
                      <p className="text-xs text-[#C24124] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        {errors.examCategory}
                      </p>
                    )}
                  </div>

                  {/* Plano / Pedido Médico */}
                  <div className="space-y-1.5">
                    <label
                      htmlFor="hasVetOrderOrPlan"
                      className="block text-xs font-bold text-[#050E36]"
                    >
                      Modalidade / Plano Pet *
                    </label>
                    <select
                      id="hasVetOrderOrPlan"
                      value={formData.hasVetOrderOrPlan}
                      onChange={(e) => handleChange('hasVetOrderOrPlan', e.target.value)}
                      className={`w-full rounded-lg border px-4 py-3 text-sm text-[#050E36] bg-[#F9FBFE] focus:outline-none transition-colors ${
                        errors.hasVetOrderOrPlan
                          ? 'border-[#C24124] focus:border-[#C24124]'
                          : 'border-[#233876]/15 focus:border-[#0B8DF5]'
                      }`}
                    >
                      <option value="">Selecione uma opção...</option>
                      <option value="Particular — Já tenho pedido veterinário">
                        Particular — Já tenho pedido veterinário
                      </option>
                      <option value="Particular — Sem pedido / Quero orientação">
                        Particular — Sem pedido / Quero orientação
                      </option>
                      <option value="Plano Petlove Saúde">Plano Petlove Saúde</option>
                      <option value="Plano Pet Life / CatLife">Plano Pet Life / CatLife</option>
                      <option value="Encaminhamento de Clínica Parceira">
                        Encaminhamento de Clínica Parceira
                      </option>
                    </select>
                    {errors.hasVetOrderOrPlan && (
                      <p className="text-xs text-[#C24124] flex items-center gap-1">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        {errors.hasVetOrderOrPlan}
                      </p>
                    )}
                  </div>
                </div>

                <Button type="submit" variant="primary" size="lg" className="w-full py-4 text-base">
                  <Send className="w-4 h-4" />
                  Enviar Agendamento pelo WhatsApp
                </Button>

                <p className="text-[11px] text-center text-[#6B7A96]">
                  Atendimento direto pela recepção da Animal Lab em Araguari ({LAB_CONFIG.openingHours}).
                </p>
              </form>
            )}
          </motion.div>
        </div>
      </div>
    </section>
  );
}

'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ChevronRight, PhoneCall, MapPin, Car, Clock, CheckCircle2 } from 'lucide-react';
import { TREATMENT_POSTER_CARDS, CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { PawStampBadge, DogClinLogoBadge } from '@/components/ui/DogClinBrand';

export function TreatmentShowcaseSection() {
  return (
    <section
      id="destaques-servicos"
      className="py-16 sm:py-20 bg-[#FFFDF5] text-[#1A1D5C] relative overflow-hidden"
    >
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* ====================================================================
            PARTE 1: 4 CARDS PRINCIPAIS DE SERVIÇOS (Grid 4 colunas — visual distinto)
           ==================================================================== */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10">
          <div className="space-y-2">
            <span className="inline-block px-3 py-1 rounded-full bg-[#EBF0FF] text-[#1D3FD1] text-[11px] font-extrabold uppercase tracking-[0.14em]">
              Cuidado Completo para Cães e Gatos
            </span>
            <a
              href="#catalogo-clinico"
              className="group flex items-center gap-2 font-display text-2xl sm:text-4xl font-extrabold text-[#1A1D5C] tracking-tight"
            >
              <span>Nossos Principais Serviços</span>
              <ChevronRight className="w-7 h-7 text-[#1D3FD1] transition-transform group-hover:translate-x-1" />
            </a>
          </div>

          <div className="flex items-center gap-3">
            <PawStampBadge variant="yellow" size="sm" />
            <div className="text-xs leading-tight">
              <strong className="block text-[#1A1D5C] font-extrabold">
                Agendamento Fácil
              </strong>
              <span className="text-[#1D3FD1] font-bold">
                WhatsApp: {CLINIC_CONFIG.whatsappDisplay}
              </span>
            </div>
          </div>
        </div>

        {/* Grid de 4 Cards Verticais Arredondados */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-20">
          {TREATMENT_POSTER_CARDS.map((card, idx) => (
            <motion.a
              key={card.id}
              href={buildGeneralWhatsAppUrl(card.whatsappPrompt)}
              target="_blank"
              rel="noopener noreferrer"
              initial={{ opacity: 0, y: 16 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.4, delay: idx * 0.07 }}
              className="group rounded-3xl bg-white p-3.5 pb-5 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-[#1D3FD1]/10 border-2 border-[#1D3FD1]/10 hover:border-[#FFD400]"
            >
              <div>
                <div className="w-full aspect-[4/3.6] overflow-hidden rounded-2xl mb-4 relative bg-[#EBF0FF]">
                  <img
                    src={card.image}
                    alt={card.title}
                    loading="lazy"
                    className="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105"
                  />
                  <span
                    className={`absolute top-2.5 left-2.5 px-3 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase shadow-sm ${
                      idx % 2 === 0
                        ? 'bg-[#1D3FD1] text-white'
                        : 'bg-[#FFD400] text-[#1A1D5C]'
                    }`}
                  >
                    {card.tag}
                  </span>
                </div>

                <div className="px-1.5">
                  <h3 className="font-display text-lg font-extrabold text-[#1A1D5C] group-hover:text-[#1D3FD1] transition-colors">
                    {card.title}
                  </h3>
                  <p className="text-xs text-[#4C567A] mt-1.5 leading-relaxed">
                    {card.subtitle}
                  </p>
                </div>
              </div>

              <div className="px-1.5 pt-4 mt-4 border-t border-[#1D3FD1]/10 flex items-center justify-between">
                <span className="text-[11px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                  Agendar Agora
                </span>
                <span className="w-7 h-7 rounded-full bg-[#F3F6FF] group-hover:bg-[#FFD400] text-[#1D3FD1] group-hover:text-[#1A1D5C] flex items-center justify-center transition-colors font-bold text-xs">
                  &rarr;
                </span>
              </div>
            </motion.a>
          ))}
        </div>

        {/* ====================================================================
            PARTE 2: SOBRE A DOG CLIN + FACHADA REAL EM ARAGUARI + TÁXI PET
            (Layout Invertido: Foto/Fachada na ESQUERDA, História na DIREITA)
           ==================================================================== */}
        <div
          id="sobre-dogclin"
          className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center pt-12 border-t border-[#1D3FD1]/12"
        >
          {/* Coluna Esquerda: Fachada Real da Dog Clin em Araguari */}
          <motion.div
            initial={{ opacity: 0, x: -16 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.45 }}
            className="lg:col-span-6 space-y-4"
          >
            <div className="rounded-3xl overflow-hidden bg-white p-3 shadow-xl shadow-[#1A1D5C]/10 border-2 border-[#1D3FD1]/15">
              <div className="relative rounded-2xl overflow-hidden aspect-[16/10] bg-[#1D3FD1]">
                <img
                  src={CLINIC_CONFIG.facadePath}
                  alt="Fachada física da Dog Clin Veterinária em Araguari - MG"
                  className="w-full h-full object-cover object-center"
                />
                <div className="absolute top-3 left-3 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#1A1D5C]/90 text-[#FFD400] text-[11px] font-extrabold backdrop-blur-sm">
                  <MapPin className="w-3.5 h-3.5" />
                  <span>Unidade Física • Araguari - MG</span>
                </div>
              </div>

              {/* Faixa de Dados da Loja Física */}
              <div className="mt-3 rounded-2xl bg-[#1D3FD1] text-white p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-3">
                  <DogClinLogoBadge size="sm" />
                  <div>
                    <strong className="block text-sm font-extrabold text-[#FFD400]">
                      {CLINIC_CONFIG.addressShort}
                    </strong>
                    <span className="block text-xs text-white/90">
                      {CLINIC_CONFIG.addressReference} • {CLINIC_CONFIG.city}
                    </span>
                  </div>
                </div>

                <a
                  href={`tel:${CLINIC_CONFIG.phoneRaw}`}
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-[#FFD400] hover:bg-[#EBC300] text-[#1A1D5C] text-xs font-extrabold shrink-0 transition-colors"
                >
                  <PhoneCall className="w-3.5 h-3.5" />
                  <span>{CLINIC_CONFIG.phoneDisplay}</span>
                </a>
              </div>
            </div>
          </motion.div>

          {/* Coluna Direita: Tradição de 16 Anos + Destaque Táxi PET */}
          <motion.div
            initial={{ opacity: 0, x: 16 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.45 }}
            className="lg:col-span-6 space-y-5"
          >
            <div className="space-y-2">
              <span className="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.14em] text-[#1D3FD1]">
                <Clock className="w-4 h-4 text-[#1D3FD1]" />
                <span>16 Anos de História • {CLINIC_CONFIG.hoursDisplay}</span>
              </span>
              <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#1A1D5C] leading-[1.12]">
                Tradição veterinária, Banho &amp; Tosa e Pet Shop em um só lugar.
              </h2>
            </div>

            <div className="space-y-3 text-sm sm:text-[15px] text-[#4C567A] leading-relaxed">
              <p>
                Há <strong className="text-[#1A1D5C]">16 anos em Araguari</strong>, a{' '}
                <strong className="text-[#1D3FD1]">Dog Clin Veterinária</strong> une cuidado médico
                atencioso, estética animal segura e um Pet Shop completo para facilitar a vida dos
                tutores.
              </p>
              <p>
                Do acompanhamento de filhotes e vacinação até cirurgias, controle mensal de
                carrapatos e banhos terapêuticos — tratamos cada cão e gato como parte da família.
              </p>
            </div>

            {/* Lista Rápida de Diferenciais */}
            <ul className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-bold text-[#1A1D5C]">
              <li className="flex items-center gap-2 bg-white px-3.5 py-2.5 rounded-xl border border-[#1D3FD1]/12">
                <CheckCircle2 className="w-4 h-4 text-[#1D3FD1] shrink-0" />
                <span>Clínica e Cirurgia Veterinária</span>
              </li>
              <li className="flex items-center gap-2 bg-white px-3.5 py-2.5 rounded-xl border border-[#1D3FD1]/12">
                <CheckCircle2 className="w-4 h-4 text-[#1D3FD1] shrink-0" />
                <span>Banho &amp; Tosa Supervisionado</span>
              </li>
              <li className="flex items-center gap-2 bg-white px-3.5 py-2.5 rounded-xl border border-[#1D3FD1]/12">
                <CheckCircle2 className="w-4 h-4 text-[#1D3FD1] shrink-0" />
                <span>Rações PremieR Super Premium</span>
              </li>
              <li className="flex items-center gap-2 bg-white px-3.5 py-2.5 rounded-xl border border-[#1D3FD1]/12">
                <CheckCircle2 className="w-4 h-4 text-[#1D3FD1] shrink-0" />
                <span>Estacionamento Fácil na Porta</span>
              </li>
            </ul>

            {/* Card Destaque Amarelo Sol — Serviço de Táxi PET */}
            <div className="rounded-3xl bg-[#FFD400] text-[#1A1D5C] p-5 shadow-md border-2 border-[#1A1D5C]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div className="flex items-start gap-3.5">
                <div className="w-12 h-12 rounded-2xl bg-[#1A1D5C] text-[#FFD400] flex items-center justify-center shrink-0">
                  <Car className="w-6 h-6" />
                </div>
                <div>
                  <span className="block text-[11px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                    Comodidade em Araguari
                  </span>
                  <strong className="block font-display text-lg font-extrabold leading-tight">
                    Banho &amp; Tosa com Táxi PET
                  </strong>
                  <p className="text-xs font-medium text-[#1A1D5C]/85 mt-0.5">
                    Buscamos e levamos seu pet com todo cuidado. Agende pelo WhatsApp!
                  </p>
                </div>
              </div>

              <a
                href={buildGeneralWhatsAppUrl(
                  'Olá, Dog Clin! Gostaria de agendar Banho & Tosa com Táxi PET para o meu pet.'
                )}
                target="_blank"
                rel="noopener noreferrer"
                className="px-5 py-3 rounded-full bg-[#1A1D5C] hover:bg-[#1D3FD1] text-white text-xs font-extrabold uppercase tracking-wide text-center shrink-0 transition-colors"
              >
                Pedir Táxi PET
              </a>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  );
}

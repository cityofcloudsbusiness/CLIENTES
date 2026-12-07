'use client';

import React from 'react';
import { motion } from 'framer-motion';
import {
  Stethoscope,
  Sparkles,
  Syringe,
  ShoppingBag,
  Car,
  Award,
  MessageCircle,
  ArrowRight,
  Clock,
} from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { PawWatermark } from '@/components/ui/DogClinBrand';

const QUICK_PILLARS = [
  {
    icon: Stethoscope,
    title: 'Clínica & Cirurgia',
    desc: 'Consultas, exames e procedimentos seguros',
    href: '#catalogo-clinico',
  },
  {
    icon: Sparkles,
    title: 'Banho & Tosa',
    desc: 'Com serviço próprio de Táxi PET em Araguari',
    href: '#sobre-dogclin',
  },
  {
    icon: Syringe,
    title: 'Vacinação Segura',
    desc: 'Vacinas importadas e prevenção mensal',
    href: '#destaques-servicos',
  },
  {
    icon: ShoppingBag,
    title: 'Pet Shop & PremieR',
    desc: 'Rações Super Premium, caminhas e farmácia',
    href: '#vitrine-petshop',
  },
];

export function HeroSection() {
  return (
    <section className="relative overflow-hidden bg-gradient-to-br from-[#1D3FD1] via-[#1B33B0] to-[#1A1D5C] text-white">
      {/* Elementos Gráficos inspirados no visual vibrante do Instagram @dogclinaraguari */}
      <div
        className="pointer-events-none absolute -top-24 -right-24 w-[460px] h-[460px] rounded-full opacity-20"
        style={{
          background: 'radial-gradient(circle, #FFD400 0%, rgba(255,212,0,0) 70%)',
        }}
      />
      <div className="pointer-events-none absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-[#FFFDF5] to-transparent opacity-100" />
      <PawWatermark className="pointer-events-none absolute -left-8 bottom-24 w-48 h-48 text-white/6" />

      <div className="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-16 lg:pb-24">
        {/* Layout Split Editorial (Diferente do Hero Full-Bleed do modelo anterior) */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          {/* Coluna Esquerda: Mensagem Principal + CTAs */}
          <motion.div
            initial={{ opacity: 0, y: 18 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.5 }}
            className="lg:col-span-6 space-y-6"
          >
            {/* Badge de Tradição */}
            <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/12 border border-[#FFD400]/50 text-xs font-bold text-[#FFD400] backdrop-blur-sm">
              <Award className="w-4 h-4 shrink-0" />
              <span>16 anos cuidando dos pets de Araguari - MG</span>
            </div>

            {/* Título Display de Alto Contraste (Branco + Amarelo Sol) */}
            <h1 className="font-display text-4xl sm:text-5xl lg:text-[54px] font-extrabold leading-[1.06] tracking-tight text-white">
              Cuidado veterinário,{' '}
              <span className="text-[#FFD400]">Banho &amp; Tosa</span> e Pet Shop completo.
            </h1>

            <p className="text-sm sm:text-base text-white/85 leading-relaxed max-w-lg">
              Na <strong className="text-white">Dog Clin Veterinária</strong> você encontra
              consultas, cirurgias, vacinação, <strong className="text-[#FFD400]">Táxi PET</strong>{' '}
              para banho e tosa e toda a linha de rações{' '}
              <strong className="text-white">PremieR Super Premium</strong>.
            </p>

            {/* Botões Principais em Pílula */}
            <div className="flex flex-wrap items-center gap-3.5 pt-1">
              <a
                href={buildGeneralWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FFD400] hover:bg-[#EBC300] text-[#1A1D5C] text-xs sm:text-sm font-extrabold uppercase tracking-wide shadow-xl shadow-black/20 transition-all hover:-translate-y-0.5"
              >
                <MessageCircle className="w-4 h-4" />
                <span>Agendar no WhatsApp</span>
              </a>
              <a
                href="#vitrine-petshop"
                className="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/12 hover:bg-white/22 text-white border border-white/30 text-xs sm:text-sm font-bold transition-all"
              >
                <span>Ver Pet Shop &amp; Serviços</span>
                <ArrowRight className="w-4 h-4 text-[#FFD400]" />
              </a>
            </div>

            {/* Faixa Compacta de Confiança */}
            <div className="pt-2 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-white/85 font-semibold">
              <span className="inline-flex items-center gap-1.5">
                <Car className="w-4 h-4 text-[#FFD400]" />
                Táxi PET Próprio
              </span>
              <span className="inline-flex items-center gap-1.5">
                <Clock className="w-4 h-4 text-[#FFD400]" />
                {CLINIC_CONFIG.hoursDisplay}
              </span>
              <span className="inline-flex items-center gap-1.5">
                <ShoppingBag className="w-4 h-4 text-[#FFD400]" />
                Revendedor PremieR
              </span>
            </div>
          </motion.div>

          {/* Coluna Direita: Moldura Fotográfica Moderna + Selos Flutuantes */}
          <motion.div
            initial={{ opacity: 0, scale: 0.96 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.55, delay: 0.08 }}
            className="lg:col-span-6 relative"
          >
            <div className="relative mx-auto max-w-lg lg:max-w-none">
              {/* Retângulo Decorativo Amarelo deslocado atrás da foto */}
              <div className="absolute -inset-2.5 sm:-inset-3.5 rounded-[2rem] bg-[#FFD400] rotate-2 opacity-95" />

              {/* Foto Principal */}
              <div className="relative rounded-[1.85rem] overflow-hidden border-4 border-white shadow-2xl aspect-[4/3.2] bg-[#1A1D5C]">
                <img
                  src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=85"
                  alt="Cães saudáveis e felizes na Dog Clin Veterinária"
                  className="w-full h-full object-cover object-center"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-[#1A1D5C]/65 via-transparent to-transparent" />

                {/* Rodapé dentro da Foto */}
                <div className="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
                  <div className="bg-white/95 backdrop-blur-sm text-[#1A1D5C] px-4 py-2.5 rounded-2xl shadow-lg">
                    <span className="block text-[10px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                      Av. Cel. Teodolino, 2405
                    </span>
                    <span className="block text-xs font-extrabold">
                      Próximo ao União 1 • Araguari
                    </span>
                  </div>

                  <div className="hidden sm:flex items-center gap-2 bg-[#FFD400] text-[#1A1D5C] px-3.5 py-2.5 rounded-2xl shadow-lg font-extrabold text-xs">
                    <Car className="w-4 h-4 shrink-0" />
                    <span>Táxi PET Ativo</span>
                  </div>
                </div>
              </div>

              {/* Selo Flutuante Superior Esquerdo */}
              <div className="hidden sm:flex items-center gap-2.5 absolute -top-4 -left-4 bg-[#1A1D5C] text-white px-4 py-2.5 rounded-2xl border-2 border-[#FFD400] shadow-xl">
                <span className="w-9 h-9 rounded-full bg-[#FFD400] text-[#1A1D5C] font-display font-extrabold text-sm flex items-center justify-center shrink-0">
                  16+
                </span>
                <div className="leading-tight">
                  <span className="block text-xs font-extrabold text-[#FFD400]">
                    Anos de Tradição
                  </span>
                  <span className="block text-[11px] text-white/85">Clínica &amp; Pet Shop</span>
                </div>
              </div>
            </div>
          </motion.div>
        </div>

        {/* Barra de 4 Pilares sobreposta na base do Hero */}
        <div className="mt-12 lg:mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          {QUICK_PILLARS.map((pillar, idx) => {
            const Icon = pillar.icon;
            return (
              <motion.a
                key={pillar.title}
                href={pillar.href}
                initial={{ opacity: 0, y: 14 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.4, delay: 0.15 + idx * 0.06 }}
                className="group bg-white text-[#1A1D5C] rounded-2xl p-4 sm:p-5 shadow-xl shadow-[#1A1D5C]/10 border border-[#1D3FD1]/12 hover:border-[#FFD400] transition-all hover:-translate-y-1 flex items-start gap-3.5"
              >
                <div className="w-11 h-11 rounded-xl bg-[#F3F6FF] group-hover:bg-[#FFD400] text-[#1D3FD1] group-hover:text-[#1A1D5C] flex items-center justify-center shrink-0 transition-colors">
                  <Icon className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="font-display font-extrabold text-sm text-[#1A1D5C] leading-snug">
                    {pillar.title}
                  </h3>
                  <p className="text-xs text-[#4C567A] mt-0.5 leading-relaxed">{pillar.desc}</p>
                </div>
              </motion.a>
            );
          })}
        </div>
      </div>
    </section>
  );
}

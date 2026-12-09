'use client';

import React from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { ArrowRight, MapPin, Clock, Sparkles } from 'lucide-react';
import { CLINIC_CONFIG, HERO_METRICS, HERO_ROTATED_PHRASES } from '@/data/clinicData';
import { useRotatedText } from '@/hooks/useRotatedText';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { BoneDecorIcon, PawDecorIcon } from '@/components/ui/ClubeDoCaoBrand';

export function HeroSection() {
  const { currentText, currentIndex } = useRotatedText(HERO_ROTATED_PHRASES, 4600);

  return (
    <section
      id="inicio"
      className="relative w-full overflow-hidden bg-gradient-to-br from-[#071742] via-[#0B225B] to-[#081A4A] text-white"
    >
      {/* Formas orgânicas arredondadas nos cantos (referência da última imagem + cores da fachada) */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -top-12 -left-16 w-44 h-44 sm:w-56 sm:h-56 rounded-[44%_56%_62%_38%/46%_42%_58%_54%] bg-[#EC3B84] opacity-90"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute top-28 -left-6 w-20 h-10 rounded-full bg-[#071742]"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -top-10 right-12 w-36 h-20 rounded-full bg-[#EC3B84]/80 -rotate-12"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute top-24 -right-12 w-32 h-32 rounded-full bg-[#256EE8]/45"
      />

      <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 lg:pt-20 pb-14 lg:pb-20">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
          {/* Coluna Esquerda: Headline, Texto e 2 CTAs (Referência fiel) */}
          <motion.div
            initial={{ opacity: 0, y: 18 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.45 }}
            className="lg:col-span-6 relative z-20 space-y-6"
          >
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#256EE8]/25 border border-[#3B86F6]/45 text-[#9DCAFF] text-xs font-bold tracking-wide">
              <Sparkles className="w-3.5 h-3.5 text-[#FF4F96]" />
              <span>Clínica Veterinária &amp; Pet Shop • Araguari - MG</span>
            </div>

            <h1 className="font-display text-4xl sm:text-5xl lg:text-[3.55rem] xl:text-[4rem] font-extrabold leading-[1.06] tracking-tight">
              <span className="text-[#FF4F96] block">Amor &amp; Cuidado</span>
              <span className="text-white block">para o seu Pet</span>
            </h1>

            <div className="min-h-[3.5rem] flex items-center">
              <AnimatePresence mode="wait">
                <motion.p
                  key={currentIndex}
                  initial={{ opacity: 0, y: 6 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0, y: -6 }}
                  transition={{ duration: 0.3 }}
                  className="text-base sm:text-lg font-medium text-[#D8E7FF] leading-relaxed max-w-xl"
                >
                  {currentText}
                </motion.p>
              </AnimatePresence>
            </div>

            <p className="text-sm text-[#A6BEE6] leading-relaxed max-w-lg">
              Na <strong className="text-white">Clube do Cão</strong>, reunimos atendimento clínico
              ético, vacinação, exames, banho e tosa carinhoso e linha completa de rações PremieR e
              Golden no Centro de Araguari.
            </p>

            {/* Dois botões lado a lado (sólido + contorno como na referência) */}
            <div className="flex flex-wrap items-center gap-4 pt-1">
              <a
                href={buildGeneralWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-[#EC3B84] hover:bg-[#D62770] text-white font-bold text-sm sm:text-base shadow-xl shadow-[#EC3B84]/35 transition-all duration-200 hover:-translate-y-0.5"
              >
                Agendar no WhatsApp
                <ArrowRight className="w-4 h-4" />
              </a>

              <a
                href="#catalogo"
                className="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl border-[1.5px] border-white/75 hover:border-white hover:bg-white/10 text-white font-bold text-sm sm:text-base transition-all duration-200"
              >
                Serviços &amp; Pet Shop
              </a>
            </div>

            {/* Micro-informações na base (como os dois marcadores da última imagem) */}
            <div className="pt-2 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-[#BFD6FA]">
              <a
                href={CLINIC_CONFIG.mapsQueryUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 hover:text-white transition-colors"
              >
                <span className="w-4 h-4 rounded-full bg-[#256EE8] text-white flex items-center justify-center">
                  <MapPin className="w-2.5 h-2.5" />
                </span>
                {CLINIC_CONFIG.addressShort}
              </a>
              <span className="inline-flex items-center gap-2">
                <span className="w-4 h-4 rounded-full bg-[#EC3B84] text-white flex items-center justify-center">
                  <Clock className="w-2.5 h-2.5" />
                </span>
                {CLINIC_CONFIG.openingHoursSummary}
              </span>
            </div>

            {/* Ícone decorativo de ossinho branco abaixo à esquerda (referência) */}
            <BoneDecorIcon className="hidden sm:block w-9 h-5 text-white/85 -rotate-35 mt-2 ml-40" />
          </motion.div>

          {/* Coluna Direita: Foto Circular Real com Aro Duplo + Cápsulas Diagonais da Fachada */}
          <motion.div
            initial={{ opacity: 0, scale: 0.96 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.5, delay: 0.08 }}
            className="lg:col-span-6 relative flex items-center justify-center pt-4 lg:pt-0"
          >
            <div className="relative w-full max-w-[440px] sm:max-w-[500px] aspect-square flex items-center justify-center">
              {/* Cápsulas diagonais arredondadas atrás da foto (referência fiel + cores da fachada) */}
              <div
                aria-hidden="true"
                className="absolute -bottom-2 -left-4 w-64 sm:w-80 h-16 sm:h-20 rounded-full bg-gradient-to-r from-[#256EE8] to-[#22B8CF] -rotate-35 opacity-95 shadow-lg"
              />
              <div
                aria-hidden="true"
                className="absolute bottom-20 -left-8 w-52 sm:w-64 h-12 sm:h-14 rounded-full bg-[#EC3B84] -rotate-35 opacity-90"
              />
              <div
                aria-hidden="true"
                className="absolute bottom-8 left-16 w-48 sm:w-56 h-9 rounded-full bg-[#3B86F6] -rotate-35 opacity-80"
              />

              {/* Ícones decorativos brancos flutuantes (referência) */}
              <BoneDecorIcon className="absolute top-6 left-4 sm:left-8 w-8 h-4 text-white -rotate-35 z-20" />
              <PawDecorIcon className="absolute bottom-8 right-6 w-7 h-7 text-[#22B8CF] rotate-12 z-20" />

              {/* Aro branco fino deslocado externo (efeito duplo da última imagem) */}
              <div
                aria-hidden="true"
                className="absolute inset-3 sm:inset-4 rounded-full border-2 border-white/80 translate-x-2 -translate-y-1 pointer-events-none z-20"
              />

              {/* Círculo Principal com Foto Real da Fachada da Clínica */}
              <div className="relative z-10 w-[86%] h-[86%] rounded-full overflow-hidden border-[5px] border-white shadow-2xl shadow-[#040E2E]/60 bg-[#256EE8]">
                <img
                  src="/images/fachada.webp"
                  alt="Fachada da Clínica Veterinária e Pet Shop Clube do Cão na Rua Uberaba, 305 em Araguari"
                  width={680}
                  height={383}
                  loading="eager"
                  fetchPriority="high"
                  decoding="sync"
                  className="w-full h-full object-cover object-[42%_center]"
                />
              </div>

              {/* Selo circular secundário com foto real do Banho & Tosa */}
              <div className="absolute -bottom-1 right-2 sm:right-6 z-30 flex items-center gap-3 bg-white text-[#071742] p-2 pr-4 rounded-full shadow-xl border-2 border-[#256EE8]/25">
                <img
                  src="/images/schnauzer-pos-banho.webp"
                  alt="Schnauzer feliz pós-banho na Clube do Cão"
                  width={383}
                  height={510}
                  loading="eager"
                  className="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover object-top ring-2 ring-[#EC3B84]"
                />
                <div className="leading-tight">
                  <span className="block text-[10px] font-mono uppercase tracking-wider text-[#256EE8] font-bold">
                    Centro • Araguari
                  </span>
                  <span className="block text-xs sm:text-sm font-extrabold text-[#071742]">
                    Clínica &amp; Pet Shop
                  </span>
                </div>
              </div>
            </div>
          </motion.div>
        </div>
      </div>

      {/* Faixa inferior de pilares/métricas integrada ao rodapé do Hero */}
      <div className="relative z-20 bg-[#051238]/90 border-t border-white/10">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            {HERO_METRICS.map((metric, idx) => (
              <div
                key={metric.label}
                className="flex items-center gap-3.5 p-3 rounded-xl bg-white/4 border border-white/8"
              >
                <span
                  className={`w-2.5 h-10 rounded-full shrink-0 ${
                    idx % 2 === 0 ? 'bg-[#256EE8]' : 'bg-[#EC3B84]'
                  }`}
                />
                <div className="leading-tight">
                  <span className="font-display font-extrabold text-base sm:text-lg text-white block">
                    {metric.value}
                  </span>
                  <span className="text-xs font-semibold text-[#9DCAFF] block">
                    {metric.label}
                  </span>
                  <span className="text-[11px] text-white/60 block">{metric.sublabel}</span>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

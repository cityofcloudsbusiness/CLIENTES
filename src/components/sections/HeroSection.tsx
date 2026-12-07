'use client';

import React from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { ArrowRight, Play, ShieldCheck, Sparkles } from 'lucide-react';
import { HERO_ROTATED_PHRASES, HERO_STATS, LAB_CONFIG } from '@/data/mockData';
import { useRotatedText } from '@/hooks/useRotatedText';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { BluePawIcon, HeroOrbitDecor } from '@/components/ui/AnimalLabBrand';

export function HeroSection() {
  const { currentText, currentIndex } = useRotatedText(HERO_ROTATED_PHRASES, 4400);

  return (
    <section id="inicio" className="relative w-full overflow-x-clip bg-white">
      {/* GRID UNIFICADO 54% / 46% amplo — fundo branco puro e pilar azul contínuo */}
      <div className="relative max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10">
        <div className="grid grid-cols-1 lg:grid-cols-[1.08fr_0.92fr]">
          {/* LINHA 1 — ESQUERDA: Headline, descrição e CTAs */}
          <motion.div
            initial={{ opacity: 0, y: 18 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.5 }}
            className="order-1 lg:order-none lg:col-start-1 lg:row-start-1 pt-10 sm:pt-14 lg:pt-16 pb-10 lg:pb-14 lg:pr-10 z-20 space-y-6 flex flex-col justify-center"
          >
            {/* Etiqueta quadrada editorial — sem formato de pílula de IA */}
            <div className="self-start px-3.5 py-1.5 bg-white border border-[#050E36]/20 border-l-[3px] border-l-[#0B8DF5] text-[#050E36] text-[11px] font-bold uppercase tracking-[0.12em]">
              Centro de Diagnóstico Veterinário • {LAB_CONFIG.cityState}
            </div>

            {/* Headline principal com barra azul vibrante sob a palavra-chave + patinha */}
            <h1 className="text-4xl sm:text-5xl lg:text-[3.5rem] xl:text-[4rem] font-extrabold text-[#050E36] leading-[1.08] tracking-tight">
              Seu Pet faz parte
              <br />
              da sua{' '}
              <span className="relative inline-block">
                <span className="relative z-10 font-serif italic font-extrabold text-[#050E36]">
                  família
                </span>
                <span
                  aria-hidden="true"
                  className="absolute left-0 right-0 bottom-1 sm:bottom-1.5 h-3 sm:h-3.5 bg-[#0B8DF5]/90 -z-0 rounded-xs"
                />
              </span>{' '}
              <BluePawIcon className="inline-block w-10 h-10 sm:w-12 sm:h-12 xl:w-14 xl:h-14 -mt-2 ml-1 align-middle" />
            </h1>

            {/* Frase dinâmica rotativa */}
            <div className="min-h-[3.5rem] sm:min-h-[3.2rem] flex items-center">
              <AnimatePresence mode="wait">
                <motion.p
                  key={currentIndex}
                  initial={{ opacity: 0, y: 8 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0, y: -8 }}
                  transition={{ duration: 0.35 }}
                  className="text-base sm:text-lg text-[#45516B] leading-relaxed max-w-xl"
                >
                  {currentText}
                </motion.p>
              </AnimatePresence>
            </div>

            {/* Parágrafo editorial */}
            <p className="text-sm text-[#5C6982] leading-relaxed max-w-lg">
              Na <strong className="text-[#050E36]">Animal Lab</strong>, unimos exames laboratoriais
              de rotina, sala própria de{' '}
              <strong className="text-[#050E36]">Raio-X veterinário</strong> e atendimento
              humanizado na Av. Minas Gerais, para que o diagnóstico do seu melhor amigo seja
              rápido, seguro e tranquilo.
            </p>

            {/* Botões de ação */}
            <div className="flex flex-wrap items-center gap-4 sm:gap-6 pt-2">
              <a
                href={buildGeneralWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-md bg-[#0B8DF5] hover:bg-[#0574CF] text-white font-bold text-sm sm:text-base shadow-lg shadow-[#0B8DF5]/30 transition-all duration-200 hover:-translate-y-0.5"
              >
                Agendar Exame
                <ArrowRight className="w-4 h-4" />
              </a>

              <a
                href="#estrutura"
                className="inline-flex items-center gap-3 group text-[#050E36] hover:text-[#0B8DF5] font-semibold text-sm sm:text-base transition-colors"
              >
                <span className="w-11 h-11 rounded-full bg-[#0B8DF5] group-hover:bg-[#0574CF] text-white flex items-center justify-center shadow-md shadow-[#0B8DF5]/30 transition-transform duration-200 group-hover:scale-105">
                  <Play className="w-4 h-4 fill-current ml-0.5" />
                </span>
                <span>Conhecer Estrutura</span>
              </a>
            </div>

            {/* Micro selo de confiança */}
            <div className="pt-2 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#54627A]">
              <span className="inline-flex items-center gap-1.5">
                <ShieldCheck className="w-4 h-4 text-[#0B8DF5]" />
                Aceitamos Petlove, Pet Life e CatLife
              </span>
              <span className="inline-flex items-center gap-1.5">
                <Sparkles className="w-4 h-4 text-[#C24124]" />
                Nota 4.8★ no Google em Araguari
              </span>
            </div>
          </motion.div>

          {/* COLUNA DIREITA CONTÍNUA: círculo amplo ocupando toda a banda direita da tela */}
          <motion.div
            initial={{ opacity: 0, scale: 0.96 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.55, delay: 0.1 }}
            className="relative order-2 lg:order-none lg:col-start-2 lg:row-start-1 lg:row-span-2 flex flex-col items-center justify-end z-20 pt-2 lg:pt-4"
          >
            {/* Palco amplo ocupando toda a coluna direita (até 700px) — sem sobrar espaço vazio acima */}
            <div className="relative w-full max-w-[580px] lg:max-w-[660px] xl:max-w-[700px] flex flex-col items-center pb-10 sm:pb-12 lg:pb-14">
              {/* PILAR AZUL ÚNICO E SÓLIDO: largura exata (76% = inset-x-[12%]) tangente às bordas do círculo, descendo reto até bottom-0 */}
              <div
                aria-hidden="true"
                className="absolute bottom-0 inset-x-[12%] top-[48%] bg-[#0B8DF5] z-0"
              />

              {/* Palco quadrado 1:1 ocupando toda a largura direita com todos os ornamentos visíveis */}
              <div className="relative z-10 w-full aspect-square">
                {/* Ornamentos vetoriais (anéis concêntricos, esferas azuis, seta tracejada e coração) */}
                <HeroOrbitDecor className="absolute inset-0 w-full h-full z-10 pointer-events-none" />

                {/* Foto Circular Principal (76% de largura, alinhada exatamente ao pilar azul de 76%) */}
                <div className="absolute z-20 left-[12%] top-[14%] w-[76%] h-[76%] rounded-full overflow-hidden shadow-2xl shadow-[#050E36]/20 ring-[6px] ring-white bg-[#EAF1FB]">
                  <img
                    src="/images/hero-clinica-pet.jpg"
                    alt="Tutora abraçando seu cachorro em frente à fachada real da clínica Animal Lab em Araguari"
                    className="w-full h-full object-cover object-center"
                  />
                </div>

                {/* Duas esferas brancas flutuantes na base esquerda e direita do retrato */}
                <div
                  aria-hidden="true"
                  className="absolute z-30 bottom-[13%] left-[12%] w-14 h-14 sm:w-18 sm:h-18 lg:w-[78px] lg:h-[78px] rounded-full bg-white shadow-md"
                />
                <div
                  aria-hidden="true"
                  className="absolute z-30 bottom-[7%] right-[11%] w-16 h-16 sm:w-22 sm:h-22 lg:w-[94px] lg:h-[94px] rounded-full bg-white shadow-md"
                />
              </div>
            </div>
          </motion.div>

          {/* LINHA 2 — ESQUERDA: Faixa Azul-Marinho Profundo (#050E36) full-bleed travada na base */}
          <div className="relative order-3 lg:order-none lg:col-start-1 lg:row-start-2 py-9 sm:py-11 text-white z-10 flex items-center">
            {/* Fundo azul-marinho estendido de ponta a ponta da tela, atrás do pilar azul (z-20) */}
            <div
              aria-hidden="true"
              className="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[200vw] bg-[#050E36] -z-10 pointer-events-none"
            />

            <div className="w-full grid grid-cols-2 sm:grid-cols-4 gap-6 sm:gap-8 lg:pr-8">
              {HERO_STATS.map((stat) => (
                <div key={stat.label} className="space-y-1">
                  <div className="text-2xl sm:text-3xl xl:text-4xl font-extrabold text-[#0B8DF5] tracking-tight">
                    {stat.value}
                  </div>
                  <div className="text-xs sm:text-sm font-semibold text-white leading-tight">
                    {stat.label}
                  </div>
                  {stat.sublabel && (
                    <div className="text-[11px] text-white/60 leading-tight">{stat.sublabel}</div>
                  )}
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

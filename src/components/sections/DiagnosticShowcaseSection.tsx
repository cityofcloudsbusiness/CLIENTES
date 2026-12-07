'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ArrowUpRight, Microscope, ScanLine, HeartHandshake } from 'lucide-react';
import { DIAGNOSTIC_SPOTLIGHTS, LAB_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';
import { BluePawIcon } from '@/components/ui/AnimalLabBrand';

const cardIcons = [ScanLine, Microscope, HeartHandshake];

export function DiagnosticShowcaseSection() {
  return (
    <section id="diagnosticos" className="py-20 sm:py-24 bg-[#F4F7FC]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho Assimétrico Editorial (Anti-AI-Slop) */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-14">
          <div className="lg:col-span-7 space-y-4">
            <Badge variant="sky">Diagnóstico Veterinário de Alta Confiança</Badge>
            <h2 className="text-3xl sm:text-4xl lg:text-[2.7rem] font-extrabold text-[#050E36] leading-tight tracking-tight">
              Precisão de laboratório com o{' '}
              <span className="font-serif italic text-[#233876]">carinho</span> que seu animal
              merece.
            </h2>
          </div>

          <div className="lg:col-span-5 lg:pb-1">
            <p className="text-sm sm:text-base text-[#4B5873] leading-relaxed">
              Do hemograma de rotina à radiografia digital, cada etapa na{' '}
              <strong className="text-[#050E36]">Animal Lab</strong> é conduzida com biossegurança,
              calma e transparência — atendendo tutores diretamente ou mediante pedido do seu
              médico veterinário.
            </p>
          </div>
        </div>

        {/* Grade Assimétrica de 3 Blocos Fotográficos Reais (usando as imagens coletadas do local) */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {DIAGNOSTIC_SPOTLIGHTS.map((card, index) => {
            const Icon = cardIcons[index] || Microscope;
            const isPrimary = index === 0;

            return (
              <motion.article
                key={card.id}
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.2 }}
                transition={{ duration: 0.45, delay: index * 0.08 }}
                className={`group rounded-2xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 ${
                  isPrimary
                    ? 'lg:col-span-5 bg-[#050E36] text-white shadow-xl shadow-[#050E36]/15'
                    : index === 1
                    ? 'lg:col-span-4 bg-white text-[#050E36] border border-[#233876]/12 shadow-sm hover:shadow-xl'
                    : 'lg:col-span-3 bg-white text-[#050E36] border border-[#233876]/12 shadow-sm hover:shadow-xl'
                }`}
              >
                {/* Imagem Real do Local */}
                <div className="relative h-56 sm:h-60 overflow-hidden bg-[#EAF1FB]">
                  <img
                    src={card.image}
                    alt={card.imageAlt}
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <div
                    className={`absolute inset-0 ${
                      isPrimary
                        ? 'bg-gradient-to-t from-[#050E36] via-[#050E36]/20 to-transparent'
                        : 'bg-gradient-to-t from-[#050E36]/60 via-transparent to-transparent'
                    }`}
                  />
                  <div className="absolute top-4 left-4 flex items-center gap-2">
                    <span
                      className="px-2.5 py-1 rounded-none text-[10px] font-sans font-bold uppercase tracking-wider text-white shadow-sm"
                      style={{ backgroundColor: card.accentColor }}
                    >
                      {card.tag}
                    </span>
                  </div>
                  <div className="absolute bottom-3 left-4 right-4 flex items-center justify-between">
                    <span className="inline-flex items-center gap-1.5 text-xs font-mono font-semibold text-white/95 bg-[#050E36]/65 backdrop-blur-xs px-2.5 py-1 rounded-md">
                      <Icon className="w-3.5 h-3.5 text-[#0B8DF5]" />
                      {card.highlightMetric}
                    </span>
                  </div>
                </div>

                {/* Conteúdo */}
                <div className="p-6 flex-1 flex flex-col justify-between gap-5">
                  <div className="space-y-2.5">
                    <h3
                      className={`text-xl sm:text-2xl font-bold leading-snug ${
                        isPrimary ? 'text-white' : 'text-[#050E36]'
                      }`}
                    >
                      {card.title}
                    </h3>
                    <p
                      className={`text-sm leading-relaxed ${
                        isPrimary ? 'text-white/80' : 'text-[#4F5D78]'
                      }`}
                    >
                      {card.subtitle}
                    </p>
                  </div>

                  <a
                    href={buildGeneralWhatsAppUrl(card.whatsappPrompt)}
                    target="_blank"
                    rel="noopener noreferrer"
                    className={`inline-flex items-center justify-between px-4 py-3 rounded-lg text-xs sm:text-sm font-bold transition-colors ${
                      isPrimary
                        ? 'bg-[#0B8DF5] hover:bg-[#0574CF] text-white'
                        : 'bg-[#F4F7FC] hover:bg-[#0B8DF5] text-[#050E36] hover:text-white'
                    }`}
                  >
                    <span>Consultar disponibilidade</span>
                    <ArrowUpRight className="w-4 h-4 shrink-0" />
                  </a>
                </div>
              </motion.article>
            );
          })}
        </div>

        {/* Barra Pílula Editorial (assinatura visual da família Vet Dog / Dog Clin adaptada à Animal Lab) */}
        <motion.div
          initial={{ opacity: 0, y: 16 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.45 }}
          className="mt-10 rounded-2xl bg-white border border-[#0B8DF5]/20 p-5 sm:p-6 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-5"
        >
          <div className="flex items-center gap-4">
            <div className="w-12 h-12 rounded-xl bg-[#EAF4FF] flex items-center justify-center shrink-0">
              <BluePawIcon className="w-7 h-7" />
            </div>
            <div>
              <p className="font-bold text-[#050E36] text-sm sm:text-base">
                Médico Veterinário ou Clínica Parceira em Araguari?
              </p>
              <p className="text-xs sm:text-sm text-[#54627A]">
                Encaminhe seus pacientes com pedido médico e receba laudos laboratoriais e imagens
                com agilidade direto no WhatsApp.
              </p>
            </div>
          </div>

          <a
            href={buildGeneralWhatsAppUrl(
              'Olá, Animal Lab! Sou médico(a) veterinário(a) / clínica parceira e gostaria de encaminhar um paciente para exames.'
            )}
            target="_blank"
            rel="noopener noreferrer"
            className="shrink-0 px-5 py-3 rounded-lg bg-[#050E36] hover:bg-[#0B8DF5] text-white text-xs sm:text-sm font-bold transition-colors"
          >
            Canal para Veterinários • {LAB_CONFIG.phoneDisplay}
          </a>
        </motion.div>
      </div>
    </section>
  );
}

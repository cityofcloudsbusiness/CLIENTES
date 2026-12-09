'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ArrowUpRight, Stethoscope, Scissors, ShoppingBag } from 'lucide-react';
import { SERVICE_SPOTLIGHTS } from '@/data/clinicData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';

const cardIcons = [Stethoscope, Scissors, ShoppingBag];

export function ServicesShowcaseSection() {
  return (
    <section id="servicos" className="py-20 sm:py-24 bg-[#F4F7FC]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho editorial */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-14">
          <div className="lg:col-span-7 space-y-4">
            <Badge variant="royal">Nossas Especialidades em Araguari</Badge>
            <h2 className="font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-[#071742] leading-tight tracking-tight">
              Saúde veterinária, estética e nutrição em{' '}
              <span className="text-[#EC3B84]">perfeita harmonia</span>.
            </h2>
          </div>

          <div className="lg:col-span-5 lg:pb-1">
            <p className="text-sm sm:text-base text-[#4A5875] leading-relaxed">
              Do check-up preventivo e vacinas importadas ao banho e tosa carinhoso e rações Super
              Premium: cuidamos de cada detalhe para o bem-estar do seu melhor amigo.
            </p>
          </div>
        </div>

        {/* Grade assimétrica de 3 cards com fotos reais */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {SERVICE_SPOTLIGHTS.map((card, index) => {
            const Icon = cardIcons[index] || Stethoscope;
            const isPrimary = index === 0;

            return (
              <motion.article
                key={card.id}
                initial={{ opacity: 0, y: 18 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.2 }}
                transition={{ duration: 0.4, delay: index * 0.08 }}
                className={`group rounded-2xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 ${
                  isPrimary
                    ? 'lg:col-span-5 bg-[#081C4D] text-white shadow-xl shadow-[#081C4D]/15'
                    : index === 1
                    ? 'lg:col-span-4 bg-white text-[#071742] border border-[#256EE8]/15 shadow-sm hover:shadow-xl'
                    : 'lg:col-span-3 bg-white text-[#071742] border border-[#256EE8]/15 shadow-sm hover:shadow-xl'
                }`}
              >
                <div className="relative h-60 sm:h-64 overflow-hidden bg-[#EAF1FB]">
                  <img
                    src={card.image}
                    alt={card.imageAlt}
                    width={card.imageWidth}
                    height={card.imageHeight}
                    loading="lazy"
                    decoding="async"
                    className="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                  />
                  <div
                    className={`absolute inset-0 ${
                      isPrimary
                        ? 'bg-gradient-to-t from-[#081C4D] via-[#081C4D]/25 to-transparent'
                        : 'bg-gradient-to-t from-[#071742]/65 via-transparent to-transparent'
                    }`}
                  />
                  <div className="absolute top-4 left-4">
                    <span
                      className="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-white shadow-sm"
                      style={{ backgroundColor: card.accentColor }}
                    >
                      {card.tag}
                    </span>
                  </div>
                  <div className="absolute bottom-3 left-4 right-4">
                    <span className="inline-flex items-center gap-1.5 text-xs font-mono font-semibold text-white bg-[#071742]/70 backdrop-blur-xs px-3 py-1 rounded-lg">
                      <Icon className="w-3.5 h-3.5 text-[#FF4F96]" />
                      {card.metric}
                    </span>
                  </div>
                </div>

                <div className="p-6 flex-1 flex flex-col justify-between gap-5">
                  <div className="space-y-2.5">
                    <h3
                      className={`font-display text-xl sm:text-2xl font-bold leading-snug ${
                        isPrimary ? 'text-white' : 'text-[#071742]'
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
                    className={`inline-flex items-center justify-between px-4 py-3 rounded-xl text-xs sm:text-sm font-bold transition-colors ${
                      isPrimary
                        ? 'bg-[#EC3B84] hover:bg-[#D62770] text-white'
                        : 'bg-[#F4F7FC] hover:bg-[#256EE8] text-[#071742] hover:text-white'
                    }`}
                  >
                    <span>Consultar no WhatsApp</span>
                    <ArrowUpRight className="w-4 h-4 shrink-0" />
                  </a>
                </div>
              </motion.article>
            );
          })}
        </div>
      </div>
    </section>
  );
}

'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { MapPin, Clock, Phone, ExternalLink, CheckCircle2 } from 'lucide-react';
import { LAB_CONFIG, STRUCTURE_GALLERY } from '@/data/mockData';
import { Badge } from '@/components/ui/Badge';

export function StructureGallerySection() {
  return (
    <section id="estrutura" className="py-20 sm:py-24 bg-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho + Card de Endereço Real */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-12">
          <div className="lg:col-span-7 space-y-4">
            <Badge variant="ice">Fotos Reais do Nosso Espaço</Badge>
            <h2 className="text-3xl sm:text-4xl lg:text-[2.6rem] font-extrabold text-[#050E36] leading-tight tracking-tight">
              Conheça a estrutura da{' '}
              <span className="font-serif italic text-[#233876]">Animal Lab</span> em Araguari.
            </h2>
            <p className="text-sm sm:text-base text-[#4F5D78] leading-relaxed max-w-2xl">
              Um espaço planejado para oferecer tranquilidade, limpeza impecável e biossegurança
              desde a fachada na Avenida Minas Gerais até a sala própria de Raio-X veterinário.
            </p>
          </div>

          <div className="lg:col-span-5">
            <div className="rounded-2xl bg-[#F4F7FC] border border-[#233876]/12 p-5 space-y-3">
              <div className="flex items-start gap-3">
                <div className="w-10 h-10 rounded-xl bg-[#0B8DF5] text-white flex items-center justify-center shrink-0">
                  <MapPin className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-[#0B8DF5] font-bold block">
                    Localização Central
                  </span>
                  <p className="font-bold text-[#050E36]">{LAB_CONFIG.addressShort}</p>
                  <p className="text-xs text-[#54627A]">Araguari — MG • CEP 38440-042</p>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#233876]/10 text-xs">
                <span className="inline-flex items-center gap-1.5 font-medium text-[#233876]">
                  <Clock className="w-3.5 h-3.5 text-[#0B8DF5]" />
                  {LAB_CONFIG.openingHours}
                </span>
                <a
                  href={LAB_CONFIG.mapsUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1 font-bold text-[#0B8DF5] hover:text-[#0574CF] transition-colors"
                >
                  Ver no Google Maps
                  <ExternalLink className="w-3.5 h-3.5" />
                </a>
              </div>
            </div>
          </div>
        </div>

        {/* Bento Grid Assimétrico com as 4 Fotos Reais da Animal Lab */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
          {STRUCTURE_GALLERY.map((photo, index) => (
            <motion.figure
              key={photo.id}
              initial={{ opacity: 0, y: 18 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.2 }}
              transition={{ duration: 0.45, delay: index * 0.06 }}
              className={`group relative rounded-2xl overflow-hidden bg-[#050E36] border border-[#233876]/10 shadow-md ${photo.spanClass}`}
            >
              <div className="relative h-64 sm:h-72 lg:h-80 w-full overflow-hidden">
                <img
                  src={photo.image}
                  alt={photo.alt}
                  className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-[#050E36]/92 via-[#050E36]/30 to-transparent" />

                <div className="absolute top-4 left-4">
                  <span className="px-2.5 py-1 rounded-none bg-white/95 text-[#050E36] text-[10px] font-sans font-bold uppercase tracking-wider border-l-[3px] border-l-[#0B8DF5] shadow-xs">
                    {photo.tag}
                  </span>
                </div>

                <figcaption className="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white space-y-1.5">
                  <h3 className="text-lg sm:text-xl font-bold leading-snug">{photo.title}</h3>
                  <p className="text-xs sm:text-sm text-white/80 leading-relaxed max-w-xl">
                    {photo.caption}
                  </p>
                </figcaption>
              </div>
            </motion.figure>
          ))}
        </div>

        {/* Faixa de Convênios & Planos de Saúde Pet Credenciados */}
        <div className="mt-10 rounded-2xl bg-[#050E36] text-white p-6 sm:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
          <div className="space-y-2 max-w-2xl">
            <span className="font-mono text-[11px] uppercase tracking-widest text-[#0B8DF5] font-semibold">
              Rede Credenciada &amp; Atendimento Particular
            </span>
            <h3 className="text-xl sm:text-2xl font-bold">
              Atendemos planos de saúde pet com agilidade na liberação de guias.
            </h3>
            <p className="text-xs sm:text-sm text-white/75">
              Além de valores acessíveis no atendimento particular, somos credenciados nas
              principais redes de planos veterinários para facilitar os exames do seu pet.
            </p>
          </div>

          <div className="flex flex-wrap items-center gap-3 shrink-0">
            {LAB_CONFIG.accreditedPlans.map((plan) => (
              <span
                key={plan}
                className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 text-sm font-bold text-white"
              >
                <CheckCircle2 className="w-4 h-4 text-[#0B8DF5]" />
                {plan}
              </span>
            ))}
            <a
              href={LAB_CONFIG.phoneHref}
              className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B8DF5] hover:bg-[#0574CF] text-sm font-bold text-white transition-colors"
            >
              <Phone className="w-4 h-4" />
              {LAB_CONFIG.phoneDisplay}
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}

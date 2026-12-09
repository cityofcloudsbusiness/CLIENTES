'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { MapPin, Clock, ExternalLink, CheckCircle2 } from 'lucide-react';
import { CLINIC_CONFIG, STRUCTURE_GALLERY } from '@/data/clinicData';
import { Badge } from '@/components/ui/Badge';

const PET_SHOP_BRANDS = ['PremieR Seleção Natural', 'PremieR Fórmula', 'Golden', 'Farmácia Vet'];

export function StructureGallerySection() {
  return (
    <section id="estrutura" className="py-20 sm:py-24 bg-[#F4F7FC]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho + Card de Endereço Real */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-12">
          <div className="lg:col-span-7 space-y-4">
            <Badge variant="cyan">Fotos Reais da Nossa Estrutura</Badge>
            <h2 className="font-display text-3xl sm:text-4xl lg:text-[2.6rem] font-extrabold text-[#071742] leading-tight tracking-tight">
              Conheça a <span className="text-[#256EE8]">Clube do Cão</span> no Centro de Araguari.
            </h2>
            <p className="text-sm sm:text-base text-[#4A5875] leading-relaxed max-w-2xl">
              Ambiente amplo, organizado e acolhedor na Rua Uberaba, 305 — pensado para receber seu
              pet com tranquilidade desde a recepção até o consultório, banho e tosa e pet shop.
            </p>
          </div>

          <div className="lg:col-span-5">
            <div className="rounded-2xl bg-white border border-[#256EE8]/15 p-5 space-y-3 shadow-xs">
              <div className="flex items-start gap-3">
                <div className="w-10 h-10 rounded-xl bg-[#256EE8] text-white flex items-center justify-center shrink-0">
                  <MapPin className="w-5 h-5" />
                </div>
                <div className="text-sm">
                  <span className="font-mono text-[10px] uppercase tracking-wider text-[#EC3B84] font-bold block">
                    Localização Central
                  </span>
                  <p className="font-bold text-[#071742]">{CLINIC_CONFIG.addressShort}</p>
                  <p className="text-xs text-[#54627A]">Araguari — MG • CEP 38440-252</p>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#071742]/10 text-xs">
                <span className="inline-flex items-center gap-1.5 font-medium text-[#071742]">
                  <Clock className="w-3.5 h-3.5 text-[#256EE8]" />
                  {CLINIC_CONFIG.openingHoursSummary}
                </span>
                <a
                  href={CLINIC_CONFIG.mapsQueryUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1 font-bold text-[#256EE8] hover:text-[#EC3B84] transition-colors"
                >
                  Abrir no Maps
                  <ExternalLink className="w-3.5 h-3.5" />
                </a>
              </div>
            </div>
          </div>
        </div>

        {/* Bento Grid com as 4 Fotos Reais da Loja e Recepção */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
          {STRUCTURE_GALLERY.map((photo, index) => (
            <motion.figure
              key={photo.id}
              initial={{ opacity: 0, y: 18 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true, amount: 0.2 }}
              transition={{ duration: 0.4, delay: index * 0.06 }}
              className={`group relative rounded-2xl overflow-hidden bg-[#081C4D] border border-[#256EE8]/15 shadow-md ${photo.spanClass}`}
            >
              <div className="relative h-64 sm:h-72 lg:h-80 w-full overflow-hidden">
                <img
                  src={photo.image}
                  alt={photo.alt}
                  width={photo.imageWidth}
                  height={photo.imageHeight}
                  loading="lazy"
                  decoding="async"
                  className={`w-full h-full object-cover ${
                    photo.objectPosition || 'object-center'
                  } transition-transform duration-700 group-hover:scale-105`}
                />
                <div className="absolute inset-0 bg-gradient-to-t from-[#051238]/92 via-[#051238]/30 to-transparent" />

                <div className="absolute top-4 left-4">
                  <span className="px-3 py-1 rounded-full bg-white/95 text-[#071742] text-[10px] font-bold uppercase tracking-wider border-l-[3px] border-l-[#EC3B84] shadow-xs">
                    {photo.tag}
                  </span>
                </div>

                <figcaption className="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white space-y-1.5">
                  <h3 className="font-display text-lg sm:text-xl font-bold leading-snug">
                    {photo.title}
                  </h3>
                  <p className="text-xs sm:text-sm text-white/80 leading-relaxed max-w-xl">
                    {photo.caption}
                  </p>
                </figcaption>
              </div>
            </motion.figure>
          ))}
        </div>

        {/* Faixa Destaque do Pet Shop com foto real das rações PremieR */}
        <div className="mt-10 rounded-3xl bg-[#081C4D] text-white p-6 sm:p-8 flex flex-col lg:flex-row items-center justify-between gap-8 border border-[#256EE8]/30 shadow-xl">
          <div className="flex flex-col sm:flex-row items-center gap-6">
            <img
              src="/images/racoes-premier.webp"
              alt="Estoque de rações PremieR Seleção Natural e guias disponíveis na Clube do Cão"
              width={382}
              height={510}
              loading="lazy"
              decoding="async"
              className="w-28 h-36 sm:w-32 sm:h-40 rounded-2xl object-cover border-2 border-[#EC3B84] shrink-0 shadow-lg"
            />
            <div className="space-y-2 max-w-xl text-center sm:text-left">
              <span className="font-mono text-[11px] uppercase tracking-widest text-[#FF4F96] font-semibold">
                Nutrição &amp; Pet Shop em Araguari
              </span>
              <h3 className="font-display text-xl sm:text-2xl font-bold">
                Rações Super Premium, antiparasitários e acessórios selecionados.
              </h3>
              <p className="text-xs sm:text-sm text-white/75 leading-relaxed">
                Estoque sempre renovado para filhotes, adultos e idosos, com orientação veterinária
                para você escolher a fórmula certa para a saúde do seu pet.
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center justify-center lg:justify-end gap-2.5 shrink-0">
            {PET_SHOP_BRANDS.map((brand) => (
              <span
                key={brand}
                className="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 text-xs sm:text-sm font-bold text-white"
              >
                <CheckCircle2 className="w-4 h-4 text-[#22B8CF]" />
                {brand}
              </span>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

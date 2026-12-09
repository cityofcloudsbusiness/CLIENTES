'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ShieldCheck, Heart, Sparkles, MapPin, Quote, ExternalLink } from 'lucide-react';
import { CLIENT_TESTIMONIALS, CLINIC_CONFIG, TRUST_PILLARS } from '@/data/clinicData';
import { Badge } from '@/components/ui/Badge';
import { ClubeDoCaoLogoBadge } from '@/components/ui/ClubeDoCaoBrand';
import { FacebookIcon, InstagramIcon } from '@/components/ui/SocialIcons';

const pillarIcons = [ShieldCheck, Heart, Sparkles, MapPin];

export function ReviewsAndSocialSection() {
  return (
    <section id="sobre" className="py-20 sm:py-24 bg-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
        {/* Bloco 1: Foto Real + 4 Pilares de Confiança */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <motion.div
            initial={{ opacity: 0, x: -18 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.45 }}
            className="lg:col-span-5 relative"
          >
            <div className="relative rounded-3xl overflow-hidden shadow-2xl shadow-[#081C4D]/15 border-4 border-white bg-[#081C4D]">
              <img
                src="/images/fachada.webp"
                alt="Fachada da Clube do Cão Clínica Veterinária e Pet Shop em Araguari"
                width={680}
                height={383}
                loading="lazy"
                decoding="async"
                className="w-full h-[340px] sm:h-[400px] object-cover object-center"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-[#051238]/90 via-[#051238]/20 to-transparent" />
              <div className="absolute bottom-5 left-5 right-5 text-white flex items-center gap-3.5">
                <ClubeDoCaoLogoBadge className="w-14 h-14 ring-2 ring-white rounded-2xl shrink-0" />
                <div>
                  <span className="font-display font-extrabold text-lg block leading-tight">
                    {CLINIC_CONFIG.brandName}
                  </span>
                  <span className="text-xs text-[#9DCAFF]">
                    {CLINIC_CONFIG.addressShort} • {CLINIC_CONFIG.cityState}
                  </span>
                </div>
              </div>
            </div>
          </motion.div>

          <div className="lg:col-span-7 space-y-7">
            <div className="space-y-3">
              <Badge variant="royal">Por que Escolher a Clube do Cão</Badge>
              <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#071742] leading-tight">
                Ética veterinária com{' '}
                <span className="text-[#EC3B84]">carinho de verdade</span> em cada atendimento.
              </h2>
              <p className="text-sm sm:text-base text-[#4A5875] leading-relaxed">
                Unimos clínica veterinária responsável, estética animal cuidadosa e pet shop completo
                para acompanhar todas as fases da vida do seu cão ou gato.
              </p>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              {TRUST_PILLARS.map((pillar, idx) => {
                const Icon = pillarIcons[idx] || ShieldCheck;
                return (
                  <div
                    key={pillar.title}
                    className="rounded-2xl bg-[#F4F7FC] border border-[#071742]/10 p-5 space-y-2.5 hover:border-[#256EE8]/45 transition-colors"
                  >
                    <div className="w-10 h-10 rounded-xl bg-white text-[#256EE8] shadow-xs flex items-center justify-center">
                      <Icon className="w-5 h-5" />
                    </div>
                    <h3 className="font-display font-bold text-[#071742] text-base leading-snug">
                      {pillar.title}
                    </h3>
                    <p className="text-xs sm:text-sm text-[#4F5D78] leading-relaxed">
                      {pillar.description}
                    </p>
                  </div>
                );
              })}
            </div>
          </div>
        </div>

        {/* Bloco 2: Depoimentos e Redes Sociais Oficiais */}
        <div className="space-y-8">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div className="space-y-2">
              <Badge variant="magenta">Confiança dos Tutores de Araguari</Badge>
              <h3 className="font-display text-2xl sm:text-3xl font-extrabold text-[#071742]">
                O que mais valorizam na Clube do Cão
              </h3>
            </div>
            <a
              href={CLINIC_CONFIG.mapsQueryUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 text-sm font-bold text-[#256EE8] hover:text-[#EC3B84] transition-colors"
            >
              Ver localização no Google Maps
              <ExternalLink className="w-4 h-4" />
            </a>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {CLIENT_TESTIMONIALS.map((item) => (
              <div
                key={item.id}
                className={`rounded-2xl p-6 sm:p-7 flex flex-col justify-between gap-5 ${
                  item.highlight
                    ? 'lg:col-span-6 bg-[#081C4D] text-white shadow-xl'
                    : 'lg:col-span-3 bg-[#F4F7FC] text-[#071742] border border-[#071742]/10'
                }`}
              >
                <div className="space-y-4">
                  <div className="flex items-center justify-between gap-2">
                    <span
                      className={`text-[11px] font-mono font-bold uppercase tracking-wider px-2.5 py-1 rounded-md ${
                        item.highlight
                          ? 'bg-[#EC3B84] text-white'
                          : 'bg-white text-[#256EE8] border border-[#256EE8]/15'
                      }`}
                    >
                      {item.serviceUsed}
                    </span>
                    <Quote
                      className={`w-5 h-5 ${
                        item.highlight ? 'text-[#22B8CF]' : 'text-[#256EE8]/45'
                      }`}
                    />
                  </div>
                  <p
                    className={`text-sm sm:text-base leading-relaxed ${
                      item.highlight ? 'text-white/90' : 'text-[#3E4C69]'
                    }`}
                  >
                    &ldquo;{item.quote}&rdquo;
                  </p>
                </div>

                <div className="pt-3 border-t border-current/10">
                  <span className="block font-bold text-sm">{item.author}</span>
                  <span
                    className={`block text-xs ${
                      item.highlight ? 'text-[#9DCAFF]' : 'text-[#5A6B8C]'
                    }`}
                  >
                    {item.petInfo}
                  </span>
                </div>
              </div>
            ))}
          </div>

          {/* Card Oficial de Redes Sociais (Instagram & Facebook da Clínica) */}
          <div className="rounded-3xl bg-gradient-to-r from-[#256EE8] via-[#1C5CD1] to-[#081C4D] text-white p-6 sm:p-8 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-xl">
            <div className="space-y-2 text-center lg:text-left">
              <span className="font-mono text-xs uppercase tracking-widest text-[#FFD0E3] font-bold">
                Acompanhe nossas redes oficiais
              </span>
              <h3 className="font-display text-2xl sm:text-3xl font-extrabold">
                Dicas de saúde pet, novidades e fofuras do banho e tosa!
              </h3>
              <p className="text-sm text-white/85 max-w-2xl">
                Siga a Clube do Cão no Instagram e no Facebook para acompanhar avisos, campanhas de
                vacinação e fotos dos nossos pacientes.
              </p>
            </div>

            <div className="flex flex-wrap items-center justify-center gap-3 shrink-0">
              <a
                href={CLINIC_CONFIG.instagramUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2.5 px-5 py-3 rounded-xl bg-[#EC3B84] hover:bg-[#D62770] text-white font-bold text-sm shadow-lg transition-all hover:-translate-y-0.5"
              >
                <InstagramIcon className="w-5 h-5" />
                Instagram
              </a>
              <a
                href={CLINIC_CONFIG.facebookUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2.5 px-5 py-3 rounded-xl bg-white hover:bg-[#F4F7FC] text-[#081C4D] font-bold text-sm shadow-lg transition-all hover:-translate-y-0.5"
              >
                <FacebookIcon className="w-5 h-5 text-[#256EE8]" />
                Facebook
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

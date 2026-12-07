'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { Star, ShieldCheck, Heart, Clock, Award, ExternalLink } from 'lucide-react';
import { AUTHORITY_PILLARS, GOOGLE_REVIEWS, LAB_CONFIG } from '@/data/mockData';
import { Badge } from '@/components/ui/Badge';
import { InstagramIcon } from '@/components/ui/InstagramIcon';
import { AnimalLabLogoCircle } from '@/components/ui/AnimalLabBrand';

const pillarIcons = [Heart, ShieldCheck, Clock, Award];

export function AuthorityReviewsSection() {
  return (
    <section id="avaliacoes" className="py-20 sm:py-24 bg-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
        {/* BLOCO 1: Autoridade e os 4 Pilares da Animal Lab */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          {/* Esquerda: Composição visual com a logo recriada + foto real do espaço */}
          <motion.div
            initial={{ opacity: 0, x: -20 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.5 }}
            className="lg:col-span-5 relative"
          >
            <div className="relative rounded-3xl overflow-hidden shadow-2xl shadow-[#050E36]/12 border-4 border-white">
              <img
                src="/images/sala-raiox.jpg"
                alt="Equipamento de Raio-X veterinário da Animal Lab em Araguari"
                className="w-full h-[380px] sm:h-[430px] object-cover"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-[#050E36]/85 via-transparent to-transparent" />
              <div className="absolute bottom-5 left-5 right-5 text-white flex items-center gap-3.5">
                <AnimalLabLogoCircle className="w-14 h-14 ring-2 ring-white" />
                <div>
                  <span className="font-serif italic font-bold text-lg block leading-tight">
                    {LAB_CONFIG.brandName}
                  </span>
                  <span className="text-xs text-[#9CD3FF]">
                    Referência em Diagnóstico Veterinário em Araguari
                  </span>
                </div>
              </div>
            </div>

            {/* Crachá flutuante superior esquerdo: Nota 4.8 Google */}
            <div className="absolute -top-5 -left-3 sm:-left-5 bg-white rounded-2xl shadow-xl border border-[#233876]/10 px-4 py-3 flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl bg-[#050E36] text-[#0B8DF5] flex items-center justify-center font-extrabold text-sm">
                {LAB_CONFIG.googleRating}
              </div>
              <div className="leading-tight">
                <div className="flex items-center gap-0.5 text-amber-400">
                  {[...Array(5)].map((_, i) => (
                    <Star key={i} className="w-3.5 h-3.5 fill-current" />
                  ))}
                </div>
                <span className="text-[11px] font-bold text-[#050E36]">Avaliação no Google</span>
              </div>
            </div>
          </motion.div>

          {/* Direita: Copy + Grid 2x2 dos 4 Pilares */}
          <div className="lg:col-span-7 space-y-7">
            <div className="space-y-3">
              <Badge variant="sky">Por que Tutores e Veterinários Escolhem a Animal Lab</Badge>
              <h2 className="text-3xl sm:text-4xl font-extrabold text-[#050E36] leading-tight">
                Diagnóstico certeiro começa com{' '}
                <span className="font-serif italic text-[#233876]">respeito</span> ao seu pet.
              </h2>
              <p className="text-sm sm:text-base text-[#4F5D78] leading-relaxed">
                Cada exame realizado aqui orienta uma decisão médica importante. Por isso combinamos
                técnica laboratorial criteriosa com um atendimento gentil, calmo e transparente.
              </p>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              {AUTHORITY_PILLARS.map((pillar, idx) => {
                const Icon = pillarIcons[idx] || ShieldCheck;
                return (
                  <div
                    key={pillar.title}
                    className="rounded-2xl bg-[#F4F7FC] border border-[#233876]/10 p-5 space-y-2.5 hover:border-[#0B8DF5]/40 transition-colors"
                  >
                    <div className="w-10 h-10 rounded-xl bg-white text-[#0B8DF5] shadow-xs flex items-center justify-center">
                      <Icon className="w-5 h-5" />
                    </div>
                    <h3 className="font-bold text-[#050E36] text-base leading-snug">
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

        {/* BLOCO 2: Depoimentos em Destaque Assimétrico (1 Destaque Escuro + 2 Empilhados Claros) */}
        <div className="space-y-8">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div className="space-y-2">
              <Badge variant="drop">Prova Social Real • Araguari</Badge>
              <h3 className="text-2xl sm:text-3xl font-extrabold text-[#050E36]">
                O que os tutores destacam sobre a Animal Lab
              </h3>
            </div>
            <a
              href={LAB_CONFIG.mapsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 text-sm font-bold text-[#0B8DF5] hover:underline"
            >
              Ver avaliações no Google Maps
              <ExternalLink className="w-4 h-4" />
            </a>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {/* Depoimento Principal em Escala Editorial (Bloco Escuro #050E36) */}
            <motion.blockquote
              initial={{ opacity: 0, y: 18 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              className="lg:col-span-7 rounded-3xl bg-[#050E36] text-white p-8 sm:p-10 flex flex-col justify-between gap-6 relative overflow-hidden"
            >
              <div
                aria-hidden="true"
                className="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-[#0B8DF5]/15 pointer-events-none"
              />
              <div className="space-y-4 relative z-10">
                <div className="flex items-center justify-between gap-3">
                  <div className="flex items-center gap-1 text-amber-400">
                    {[...Array(5)].map((_, i) => (
                      <Star key={i} className="w-4 h-4 fill-current" />
                    ))}
                  </div>
                  <span className="px-2.5 py-1 rounded-none bg-white/10 border-l-2 border-l-[#0B8DF5] text-[#9CD3FF] text-[11px] font-sans font-bold uppercase tracking-wider">
                    {GOOGLE_REVIEWS[0].serviceTag}
                  </span>
                </div>
                <p className="font-serif italic text-xl sm:text-2xl lg:text-[1.65rem] leading-snug text-white">
                  &ldquo;{GOOGLE_REVIEWS[0].quote}&rdquo;
                </p>
              </div>

              <footer className="pt-4 border-t border-white/12 flex items-center justify-between gap-4 relative z-10">
                <div>
                  <div className="font-bold text-sm text-white">{GOOGLE_REVIEWS[0].author}</div>
                  <div className="text-xs text-white/65">{GOOGLE_REVIEWS[0].petInfo}</div>
                </div>
                <span className="text-xs font-mono text-[#0B8DF5] font-bold">4.8★ Google</span>
              </footer>
            </motion.blockquote>

            {/* Dois Depoimentos Secundários Empilhados */}
            <div className="lg:col-span-5 flex flex-col gap-6">
              {GOOGLE_REVIEWS.slice(1).map((review, index) => (
                <motion.blockquote
                  key={review.id}
                  initial={{ opacity: 0, y: 18 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: 0.08 * (index + 1) }}
                  className={`rounded-2xl p-6 flex-1 flex flex-col justify-between gap-4 border ${
                    index === 1
                      ? 'bg-[#0B8DF5] text-white border-transparent'
                      : 'bg-[#F4F7FC] text-[#050E36] border-[#233876]/12'
                  }`}
                >
                  <div className="space-y-2.5">
                    <div className="flex items-center justify-between gap-2">
                      <div
                        className={`flex items-center gap-0.5 ${
                          index === 1 ? 'text-white' : 'text-amber-400'
                        }`}
                      >
                        {[...Array(review.rating)].map((_, i) => (
                          <Star key={i} className="w-3.5 h-3.5 fill-current" />
                        ))}
                      </div>
                      <span
                        className={`text-[10px] font-mono font-bold uppercase ${
                          index === 1 ? 'text-white/90' : 'text-[#0B8DF5]'
                        }`}
                      >
                        {review.serviceTag}
                      </span>
                    </div>
                    <p
                      className={`text-sm leading-relaxed ${
                        index === 1 ? 'text-white/95' : 'text-[#3B4863]'
                      }`}
                    >
                      &ldquo;{review.quote}&rdquo;
                    </p>
                  </div>

                  <footer className="text-xs font-bold flex items-center justify-between">
                    <span>{review.author}</span>
                    <span className={index === 1 ? 'text-white/80 font-normal' : 'text-[#5C6982] font-normal'}>
                      {review.petInfo}
                    </span>
                  </footer>
                </motion.blockquote>
              ))}
            </div>
          </div>
        </div>

        {/* BLOCO 3: Card Horizontal de Prova Social do Instagram (@animal.lab.araguari) */}
        <motion.div
          initial={{ opacity: 0, y: 18 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="rounded-3xl bg-gradient-to-r from-[#050E36] via-[#0B194D] to-[#1D3E8A] text-white p-7 sm:p-10 shadow-xl overflow-hidden relative"
        >
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div className="lg:col-span-7 space-y-4">
              <div className="inline-flex items-center gap-2 px-3 py-1.5 rounded-none bg-white/10 border-l-[3px] border-l-[#0B8DF5] text-[#9CD3FF] text-xs font-sans font-bold uppercase tracking-wider">
                <InstagramIcon className="w-4 h-4" />
                {LAB_CONFIG.instagramHandle}
              </div>
              <h3 className="text-2xl sm:text-3xl font-extrabold leading-tight">
                Acompanhe nossa rotina, dicas de prevenção e bastidores no Instagram.
              </h3>
              <p className="text-sm text-white/80 leading-relaxed max-w-xl">
                Compartilhamos orientações de preparo para exames, cuidados preventivos para cães e
                gatos e novidades da nossa equipe em Araguari.
              </p>
              <div className="pt-1">
                <a
                  href={LAB_CONFIG.instagramUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-lg bg-[#0B8DF5] hover:bg-white hover:text-[#050E36] text-white font-bold text-sm transition-all duration-200 shadow-lg"
                >
                  <InstagramIcon className="w-4 h-4" />
                  Seguir {LAB_CONFIG.instagramHandle}
                  <ExternalLink className="w-4 h-4" />
                </a>
              </div>
            </div>

            {/* Preview visual estilo card de perfil com fotos reais */}
            <div className="lg:col-span-5">
              <div className="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4 space-y-3">
                <div className="flex items-center gap-3">
                  <AnimalLabLogoCircle className="w-12 h-12 ring-2 ring-[#0B8DF5]" />
                  <div>
                    <div className="font-bold text-sm text-white">
                      {LAB_CONFIG.instagramHandle}
                    </div>
                    <div className="text-xs text-white/70">
                      Centro de Diagnóstico Veterinário • Araguari/MG
                    </div>
                  </div>
                </div>
                <div className="grid grid-cols-3 gap-2">
                  <img
                    src="/images/fachada.jpg"
                    alt="Fachada Animal Lab"
                    className="h-20 w-full object-cover rounded-lg"
                  />
                  <img
                    src="/images/sala-ultrassom.jpg"
                    alt="Sala de Ultrassonografia"
                    className="h-20 w-full object-cover rounded-lg"
                  />
                  <img
                    src="/images/sala-raiox.jpg"
                    alt="Sala de Raio-X"
                    className="h-20 w-full object-cover rounded-lg"
                  />
                </div>
              </div>
            </div>
          </div>
        </motion.div>
      </div>
    </section>
  );
}

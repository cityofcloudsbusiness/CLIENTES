'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ArrowUpRight, CheckCircle2 } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/mockData';
import { InstagramIcon } from '@/components/ui/InstagramIcon';
import { Button } from '@/components/ui/Button';

const INSTA_PREVIEWS = [
  {
    id: 'p1',
    caption: 'Banho não é só pra ficar cheiroso: higiene e cuidado com a pele do seu pet!',
    tag: 'BANHO & TOSA',
    img: 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=600&q=80',
  },
  {
    id: 'p2',
    caption: 'Seu pet já tomou a vacina? Proteja quem você ama na Dog Clin!',
    tag: 'VACINAÇÃO',
    img: 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80',
  },
  {
    id: 'p3',
    caption: 'Novidades em caminhas, bebedouros, promoções e prevenção contra carrapatos.',
    tag: 'PET SHOP & DICAS',
    img: 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=600&q=80',
  },
];

export function InstagramGallerySection() {
  return (
    <section id="instagram-dogclin" className="py-16 sm:py-20 bg-[#FFFDF5]">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.5 }}
          className="rounded-[2rem] bg-gradient-to-br from-[#1D3FD1] via-[#1A2D9C] to-[#1A1D5C] text-white p-7 sm:p-11 border-2 border-[#FFD400]/50 shadow-2xl overflow-hidden relative"
        >
          {/* Halo amarelo sutil */}
          <div
            className="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full opacity-20"
            style={{
              background: 'radial-gradient(circle, #FFD400 0%, rgba(255,212,0,0) 70%)',
            }}
          />

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center relative z-10">
            {/* Coluna Esquerda */}
            <div className="lg:col-span-5 space-y-5">
              <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-[#FFD400]/45 text-xs font-extrabold text-[#FFD400]">
                <InstagramIcon size={14} className="text-[#FFD400]" />
                <span>+1.280 PUBLICAÇÕES • ARAGUARI</span>
              </div>

              <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                Acompanhe nosso dia a dia em{' '}
                <span className="text-[#FFD400]">{CLINIC_CONFIG.instagramHandle}</span>
              </h2>

              <p className="text-sm text-white/85 leading-relaxed">
                Compartilhamos dicas práticas de saúde, campanhas de vacinação, transformações do
                nosso Banho &amp; Tosa e promoções de rações, caminhas e bebedouros.
              </p>

              <ul className="space-y-2 text-xs sm:text-sm text-white/90 font-medium">
                <li className="flex items-center gap-2">
                  <CheckCircle2 className="w-4 h-4 text-[#FFD400] shrink-0" />
                  <span>Antes e depois dos pets no Banho &amp; Tosa</span>
                </li>
                <li className="flex items-center gap-2">
                  <CheckCircle2 className="w-4 h-4 text-[#FFD400] shrink-0" />
                  <span>Dicas de prevenção mensal de carrapatos e vacinas</span>
                </li>
              </ul>

              <div className="pt-1">
                <Button
                  variant="gold"
                  size="lg"
                  href={CLINIC_CONFIG.instagramUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <InstagramIcon size={18} />
                  <span>Seguir {CLINIC_CONFIG.instagramHandle}</span>
                  <ArrowUpRight className="w-4 h-4" />
                </Button>
              </div>
            </div>

            {/* Coluna Direita: Grid 3 Posts */}
            <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
              {INSTA_PREVIEWS.map((post) => (
                <a
                  key={post.id}
                  href={CLINIC_CONFIG.instagramUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="group relative rounded-2xl overflow-hidden aspect-[4/5] border-2 border-white/20 hover:border-[#FFD400] bg-[#11133E] transition-colors"
                >
                  <img
                    src={post.img}
                    alt={post.caption}
                    loading="lazy"
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-[#11133E]/95 via-[#11133E]/25 to-transparent flex flex-col justify-end p-4">
                    <span className="inline-block w-fit px-2.5 py-0.5 rounded-full bg-[#FFD400] text-[#1A1D5C] text-[10px] font-extrabold uppercase tracking-wider mb-1.5">
                      {post.tag}
                    </span>
                    <p className="text-xs text-white font-semibold leading-snug">{post.caption}</p>
                  </div>
                </a>
              ))}
            </div>
          </div>
        </motion.div>
      </div>
    </section>
  );
}

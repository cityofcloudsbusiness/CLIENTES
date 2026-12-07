'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import { ShoppingBag, MessageCircle, Check, Phone, Star } from 'lucide-react';
import {
  PRODUCT_CATEGORIES,
  PRODUCT_SHOWCASE_ITEMS,
  CLINIC_CONFIG,
} from '@/data/mockData';
import { ProductCategoryFilter } from '@/types';
import { buildProductWhatsAppUrl, buildGeneralWhatsAppUrl } from '@/utils/validation';

export function ProductShowcaseSection() {
  const [activeCategory, setActiveCategory] = useState<ProductCategoryFilter>('Todos');

  const visibleProducts =
    activeCategory === 'Todos'
      ? PRODUCT_SHOWCASE_ITEMS
      : PRODUCT_SHOWCASE_ITEMS.filter((p) => p.category === activeCategory);

  return (
    <section
      id="vitrine-petshop"
      className="py-18 sm:py-22 bg-[#F3F6FF] text-[#1A1D5C] border-y border-[#1D3FD1]/12"
    >
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho Centralizado com Destaque PremieR Super Premium */}
        <div className="text-center max-w-3xl mx-auto space-y-3 mb-10">
          <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#1D3FD1] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm">
            <Star className="w-3.5 h-3.5 text-[#FFD400] fill-[#FFD400]" />
            <span>Revendedor PremieR Super Premium &amp; Pet Shop</span>
          </div>

          <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#1A1D5C] leading-tight">
            Rações, Antipulgas, Caminhas &amp;{' '}
            <span className="text-[#1D3FD1]">Farmácia Pet</span>
          </h2>

          <p className="text-sm text-[#4C567A] leading-relaxed">
            Trabalhamos com a linha <strong className="text-[#1A1D5C]">PremieR Super Premium</strong>,
            rações em geral, antiparasitários, caminhas, bebedouros e medicamentos com orientação da
            nossa equipe veterinária.
          </p>
        </div>

        {/* Abas de Categoria em Pílulas Centralizadas */}
        <div className="flex flex-wrap items-center justify-center gap-2.5 mb-10">
          {PRODUCT_CATEGORIES.map((category) => {
            const isSelected = activeCategory === category;
            return (
              <button
                key={category}
                type="button"
                onClick={() => setActiveCategory(category)}
                className={`px-4 py-2.5 rounded-full text-xs font-extrabold tracking-wide transition-all cursor-pointer ${
                  isSelected
                    ? 'bg-[#1A1D5C] text-[#FFD400] shadow-md'
                    : 'bg-white text-[#1A1D5C] hover:bg-[#E4ECFF] border border-[#1D3FD1]/15'
                }`}
              >
                {category}
              </button>
            );
          })}
        </div>

        {/* Grid de Produtos */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {visibleProducts.map((product, idx) => (
            <motion.article
              key={product.id}
              initial={{ opacity: 0, y: 14 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.35, delay: idx * 0.06 }}
              className="rounded-3xl bg-white border-2 border-[#1D3FD1]/10 hover:border-[#1D3FD1]/35 overflow-hidden flex flex-col justify-between hover:shadow-xl hover:shadow-[#1D3FD1]/10 transition-all"
            >
              <div>
                {/* Moldura Superior Colorida */}
                <div
                  style={{ backgroundColor: product.bgTone }}
                  className="p-3.5 relative aspect-[4/3.3] overflow-hidden flex items-center justify-center"
                >
                  <img
                    src={product.image}
                    alt={product.name}
                    loading="lazy"
                    className="w-full h-full object-cover rounded-2xl shadow-sm"
                  />
                  {product.badge && (
                    <span className="absolute top-5 left-5 px-3 py-1 rounded-full bg-[#1A1D5C] text-[#FFD400] text-[10px] font-extrabold uppercase tracking-wider shadow">
                      {product.badge}
                    </span>
                  )}
                </div>

                {/* Informações */}
                <div className="p-5 space-y-2.5">
                  <span className="block text-[11px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                    {product.brand}
                  </span>
                  <h3 className="font-display text-base font-extrabold text-[#1A1D5C] leading-snug">
                    {product.name}
                  </h3>
                  <p className="text-xs text-[#4C567A] leading-relaxed">{product.indication}</p>
                  <p className="text-[11px] text-[#1A1D5C]/80 bg-[#F3F6FF] px-3 py-2 rounded-xl">
                    <strong>Na loja:</strong> {product.presentation}
                  </p>
                </div>
              </div>

              {/* Rodapé do Produto */}
              <div className="px-5 pb-5 pt-3 border-t border-[#1D3FD1]/10 space-y-3">
                <div className="flex items-center justify-between text-xs">
                  <span className="inline-flex items-center gap-1 font-extrabold text-[#1D3FD1]">
                    <Check className="w-3.5 h-3.5" />
                    {product.priceTag}
                  </span>
                  <span className="text-[11px] font-semibold text-[#4C567A]">Araguari</span>
                </div>

                <a
                  href={buildProductWhatsAppUrl(product)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full py-2.5 px-4 rounded-full bg-[#1D3FD1] hover:bg-[#1A1D5C] text-white text-xs font-extrabold flex items-center justify-center gap-2 transition-colors"
                >
                  <MessageCircle className="w-3.5 h-3.5 text-[#FFD400]" />
                  <span>Consultar no WhatsApp</span>
                </a>
              </div>
            </motion.article>
          ))}
        </div>

        {/* Faixa Inferior Vibrante em Amarelo Sol (Identidade Dog Clin) */}
        <div className="mt-12 rounded-3xl bg-[#FFD400] text-[#1A1D5C] p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl shadow-[#1A1D5C]/10 border-2 border-[#1A1D5C]/10">
          <div className="space-y-1 text-center md:text-left">
            <span className="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-[#1D3FD1]">
              <ShoppingBag className="w-4 h-4" />
              <span>Precisa repor a ração ou antipulgas hoje?</span>
            </span>
            <h3 className="font-display text-xl sm:text-2xl font-extrabold text-[#1A1D5C]">
              Chame no WhatsApp da Dog Clin e separamos seu pedido na hora!
            </h3>
          </div>
          <div className="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a
              href={buildGeneralWhatsAppUrl(
                'Olá, Dog Clin! Gostaria de consultar valores de ração PremieR / antipulgas / produtos do Pet Shop.'
              )}
              target="_blank"
              rel="noopener noreferrer"
              className="px-6 py-3 rounded-full bg-[#1A1D5C] hover:bg-[#1D3FD1] text-white text-xs font-extrabold uppercase tracking-wider transition-colors shadow-md"
            >
              Pedir no WhatsApp
            </a>
            <a
              href={`tel:${CLINIC_CONFIG.phoneRaw}`}
              className="px-5 py-3 rounded-full bg-white hover:bg-[#F3F6FF] text-[#1A1D5C] text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm"
            >
              <Phone className="w-3.5 h-3.5 text-[#1D3FD1]" />
              <span>{CLINIC_CONFIG.phoneDisplay}</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}

'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
  Search,
  RotateCcw,
  CheckCircle2,
  ArrowUpRight,
  Info,
  MessageCircle,
} from 'lucide-react';
import {
  CATALOG_CATEGORIES,
  CATALOG_PET_TARGETS,
} from '@/data/clinicData';
import {
  CatalogFiltersState,
  CatalogItem,
  PetTarget,
  ServiceCategory,
} from '@/types';
import { buildCatalogWhatsAppUrl } from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { Modal } from '@/components/ui/Modal';

interface InteractiveCatalogSectionProps {
  items: CatalogItem[];
  filters: CatalogFiltersState;
  hasActiveFilters: boolean;
  onSearchChange: (val: string) => void;
  onCategoryChange: (cat: ServiceCategory) => void;
  onPetTargetChange: (target: PetTarget) => void;
  onResetFilters: () => void;
}

export function InteractiveCatalogSection({
  items,
  filters,
  hasActiveFilters,
  onSearchChange,
  onCategoryChange,
  onPetTargetChange,
  onResetFilters,
}: InteractiveCatalogSectionProps) {
  const [selectedItem, setSelectedItem] = useState<CatalogItem | null>(null);

  return (
    <section id="catalogo" className="py-20 sm:py-24 bg-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho + Busca */}
        <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
          <div className="space-y-3 max-w-2xl">
            <Badge variant="magenta">Guia de Serviços &amp; Pet Shop</Badge>
            <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#071742] leading-tight">
              Encontre o cuidado ideal para o seu{' '}
              <span className="text-[#256EE8]">cão ou gato</span>.
            </h2>
            <p className="text-sm sm:text-base text-[#4A5875]">
              Filtre por categoria ou pesquise por vacinas, banho e tosa, exames ou rações para
              ver orientações e chamar direto no WhatsApp.
            </p>
          </div>

          <div className="w-full lg:w-80">
            <label htmlFor="catalog-search" className="sr-only">
              Pesquisar no catálogo
            </label>
            <div className="relative">
              <Search className="w-4 h-4 text-[#5A6B8C] absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                id="catalog-search"
                type="search"
                value={filters.search}
                onChange={(e) => onSearchChange(e.target.value)}
                placeholder="Ex: vacina, banho, PremieR..."
                className="w-full pl-10 pr-4 py-3 rounded-xl bg-[#F4F7FC] border border-[#071742]/15 text-sm text-[#071742] placeholder:text-[#6B7C9D] focus:outline-none focus:border-[#256EE8] focus:bg-white transition-colors"
              />
            </div>
          </div>
        </div>

        {/* Barra de Filtros */}
        <div className="rounded-2xl bg-[#F4F7FC] border border-[#071742]/10 p-4 sm:p-5 mb-10 space-y-4">
          <div className="flex flex-wrap items-center gap-2">
            {CATALOG_CATEGORIES.map((category) => {
              const active = filters.category === category;
              return (
                <button
                  key={category}
                  type="button"
                  onClick={() => onCategoryChange(category)}
                  className={`px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer ${
                    active
                      ? 'bg-[#256EE8] text-white shadow-md shadow-[#256EE8]/25'
                      : 'bg-white text-[#071742] hover:bg-[#EAF2FF] border border-[#071742]/10'
                  }`}
                >
                  {category}
                </button>
              );
            })}
          </div>

          <div className="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[#071742]/10">
            <div className="flex flex-wrap items-center gap-2">
              <span className="text-xs font-mono uppercase tracking-wider text-[#5A6B8C] mr-1">
                Espécie:
              </span>
              {CATALOG_PET_TARGETS.map((target) => {
                const active = filters.petTarget === target;
                return (
                  <button
                    key={target}
                    type="button"
                    onClick={() => onPetTargetChange(target)}
                    className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer ${
                      active
                        ? 'bg-[#EC3B84] text-white'
                        : 'bg-white text-[#3E4C69] hover:text-[#071742] border border-[#071742]/10'
                    }`}
                  >
                    {target}
                  </button>
                );
              })}
            </div>

            {hasActiveFilters && (
              <button
                type="button"
                onClick={onResetFilters}
                className="inline-flex items-center gap-1.5 text-xs font-bold text-[#EC3B84] hover:text-[#D62770] cursor-pointer"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                Limpar filtros
              </button>
            )}
          </div>
        </div>

        {/* Grid de Resultados */}
        {items.length === 0 ? (
          <div className="rounded-2xl border border-dashed border-[#256EE8]/30 bg-[#F4F7FC] py-14 px-6 text-center space-y-4">
            <p className="text-base font-bold text-[#071742]">
              Nenhum item encontrado para &ldquo;{filters.search}&rdquo;.
            </p>
            <p className="text-sm text-[#4F5D78] max-w-md mx-auto">
              Você pode limpar os filtros acima ou perguntar diretamente à nossa equipe no WhatsApp.
            </p>
            <Button variant="secondary" onClick={onResetFilters}>
              Mostrar todos os serviços e produtos
            </Button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            {items.map((item, idx) => (
              <motion.article
                key={item.id}
                initial={{ opacity: 0, y: 14 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.15 }}
                transition={{ duration: 0.3, delay: (idx % 4) * 0.05 }}
                className="group rounded-2xl bg-white border border-[#071742]/12 hover:border-[#256EE8]/50 p-5 flex flex-col justify-between gap-4 shadow-xs hover:shadow-lg transition-all duration-200"
              >
                <div className="space-y-3">
                  <div className="flex items-center justify-between gap-2">
                    <span className="font-mono text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-[#EAF2FF] text-[#1D5BC8]">
                      {item.code}
                    </span>
                    <span className="text-[11px] font-bold text-[#EC3B84]">
                      {item.petTarget}
                    </span>
                  </div>

                  <h3 className="font-display text-lg font-bold text-[#071742] leading-snug group-hover:text-[#256EE8] transition-colors">
                    {item.title}
                  </h3>

                  <p className="text-xs sm:text-sm text-[#4F5D78] leading-relaxed">
                    {item.summary}
                  </p>
                </div>

                <div className="pt-3 border-t border-[#071742]/8 flex items-center justify-between gap-2">
                  <button
                    type="button"
                    onClick={() => setSelectedItem(item)}
                    className="inline-flex items-center gap-1 text-xs font-bold text-[#071742] hover:text-[#256EE8] transition-colors cursor-pointer"
                  >
                    <Info className="w-3.5 h-3.5 text-[#256EE8]" />
                    Ver detalhes
                  </button>

                  <a
                    href={buildCatalogWhatsAppUrl(item)}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-1 text-xs font-bold text-[#EC3B84] hover:text-[#D62770] transition-colors"
                  >
                    Consultar
                    <ArrowUpRight className="w-3.5 h-3.5" />
                  </a>
                </div>
              </motion.article>
            ))}
          </div>
        )}
      </div>

      {/* Modal de Detalhes */}
      <Modal
        isOpen={Boolean(selectedItem)}
        onClose={() => setSelectedItem(null)}
        title={selectedItem?.title}
      >
        {selectedItem && (
          <div className="p-6 sm:p-8 space-y-5">
            <div className="space-y-2 pr-8">
              <div className="flex flex-wrap items-center gap-2">
                <Badge variant="royal">{selectedItem.category}</Badge>
                <Badge variant="magenta">{selectedItem.petTarget}</Badge>
              </div>
              <h3 className="font-display text-2xl sm:text-3xl font-extrabold text-[#071742]">
                {selectedItem.title}
              </h3>
            </div>

            <p className="text-sm sm:text-base text-[#4A5875] leading-relaxed">
              {selectedItem.details}
            </p>

            <div className="rounded-xl bg-[#F4F7FC] border border-[#071742]/10 p-4 space-y-2.5">
              <h4 className="font-mono text-xs font-bold uppercase tracking-wider text-[#256EE8]">
                O que está incluso / destaques
              </h4>
              <ul className="space-y-2">
                {selectedItem.includes.map((inc) => (
                  <li key={inc} className="flex items-start gap-2 text-sm text-[#071742]">
                    <CheckCircle2 className="w-4 h-4 text-[#22B8CF] shrink-0 mt-0.5" />
                    <span>{inc}</span>
                  </li>
                ))}
              </ul>
            </div>

            <div className="rounded-xl bg-[#FDEBF3]/70 border border-[#EC3B84]/25 p-4 text-xs sm:text-sm text-[#8F1648]">
              <strong>Orientação da equipe:</strong> {selectedItem.careNote}
            </div>

            <div className="pt-2 flex flex-wrap items-center justify-end gap-3">
              <Button variant="outlineDark" onClick={() => setSelectedItem(null)}>
                Fechar
              </Button>
              <Button
                variant="whatsapp"
                href={buildCatalogWhatsAppUrl(selectedItem)}
                target="_blank"
              >
                <MessageCircle className="w-4 h-4" />
                Agendar / Consultar no WhatsApp
              </Button>
            </div>
          </div>
        )}
      </Modal>
    </section>
  );
}

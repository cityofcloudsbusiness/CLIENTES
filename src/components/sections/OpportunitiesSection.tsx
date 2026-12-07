'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
  FileText,
  MessageCircle,
  CheckCircle2,
  RotateCcw,
  UserCheck,
  Clock,
  AlertCircle,
  SlidersHorizontal,
} from 'lucide-react';
import {
  CatalogItem,
  CatalogFilters,
  CareModalityFilter,
  SpecialtyAreaFilter,
  PetSpeciesFilter,
} from '@/types';
import { MODALITY_OPTIONS, SPECIALTY_OPTIONS, SPECIES_OPTIONS } from '@/data/mockData';
import { buildCatalogItemWhatsAppUrl } from '@/utils/validation';
import { Modal } from '@/components/ui/Modal';
import { SkeletonCard } from '@/components/ui/SkeletonCard';

interface OpportunitiesSectionProps {
  items: CatalogItem[];
  filters: CatalogFilters;
  isLoading: boolean;
  hasActiveFilters: boolean;
  onModalityChange: (modality: CareModalityFilter) => void;
  onSpecialtyChange: (specialty: SpecialtyAreaFilter) => void;
  onSpeciesChange: (species: PetSpeciesFilter) => void;
  onResetFilters: () => void;
}

export function OpportunitiesSection({
  items,
  filters,
  isLoading,
  hasActiveFilters,
  onModalityChange,
  onSpecialtyChange,
  onSpeciesChange,
  onResetFilters,
}: OpportunitiesSectionProps) {
  const [selectedItem, setSelectedItem] = useState<CatalogItem | null>(null);

  return (
    <section id="catalogo-clinico" className="py-18 sm:py-22 bg-white text-[#1A1D5C]">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho */}
        <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
          <div className="max-w-2xl space-y-2">
            <span className="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-[0.14em] text-[#1D3FD1]">
              <SlidersHorizontal className="w-3.5 h-3.5" />
              <span>Catálogo Completo Dog Clin Veterinária</span>
            </span>
            <h2 className="font-display text-3xl sm:text-4xl font-extrabold text-[#1A1D5C] leading-tight">
              Consultas, Vacinas, Banho &amp; Tosa e Cirurgias
            </h2>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            <span className="px-4 py-2 rounded-full bg-[#F3F6FF] text-xs font-extrabold text-[#1D3FD1] border border-[#1D3FD1]/15">
              {items.length} {items.length === 1 ? 'serviço encontrado' : 'serviços disponíveis'}
            </span>

            {hasActiveFilters && (
              <button
                type="button"
                onClick={onResetFilters}
                className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#FFD400] text-[#1A1D5C] text-xs font-extrabold cursor-pointer"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                <span>Limpar Filtros</span>
              </button>
            )}
          </div>
        </div>

        {/* Barra de Filtros Moderna em Fundo Azul Índigo */}
        <div className="rounded-3xl bg-[#1A1D5C] text-white p-5 sm:p-6 mb-10 shadow-lg space-y-4">
          {/* Pílulas Rápidas de Modalidade */}
          <div className="flex flex-wrap items-center gap-2">
            {MODALITY_OPTIONS.map((mod) => {
              const active = filters.modality === mod;
              return (
                <button
                  key={mod}
                  type="button"
                  onClick={() => onModalityChange(mod)}
                  className={`px-4 py-2 rounded-full text-xs font-extrabold transition-all cursor-pointer ${
                    active
                      ? 'bg-[#FFD400] text-[#1A1D5C] shadow'
                      : 'bg-white/10 text-white/90 hover:bg-white/20'
                  }`}
                >
                  {mod}
                </button>
              );
            })}
          </div>

          {/* Filtros Secundários (Especialidade + Espécie) */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-white/15">
            <div>
              <label
                htmlFor="cat-specialty"
                className="block text-[11px] font-extrabold uppercase tracking-wider text-[#FFD400] mb-1.5"
              >
                Filtrar por Área / Especialidade
              </label>
              <select
                id="cat-specialty"
                value={filters.specialty}
                onChange={(e) => onSpecialtyChange(e.target.value as SpecialtyAreaFilter)}
                className="w-full rounded-xl bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-[#1A1D5C] focus:outline-none focus:ring-2 focus:ring-[#FFD400]"
              >
                {SPECIALTY_OPTIONS.map((opt) => (
                  <option key={opt} value={opt}>
                    {opt}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label
                htmlFor="cat-species"
                className="block text-[11px] font-extrabold uppercase tracking-wider text-[#FFD400] mb-1.5"
              >
                Seu Pet
              </label>
              <div className="grid grid-cols-4 gap-1.5">
                {SPECIES_OPTIONS.map((sp) => {
                  const active = filters.species === sp;
                  return (
                    <button
                      key={sp}
                      type="button"
                      onClick={() => onSpeciesChange(sp)}
                      className={`py-2.5 px-2 rounded-xl text-[11px] sm:text-xs font-extrabold transition-all cursor-pointer truncate ${
                        active
                          ? 'bg-[#1D3FD1] text-white ring-2 ring-[#FFD400]'
                          : 'bg-white/10 text-white/85 hover:bg-white/20'
                      }`}
                    >
                      {sp}
                    </button>
                  );
                })}
              </div>
            </div>
          </div>
        </div>

        {/* Lista de Serviços */}
        {isLoading ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {Array.from({ length: 6 }).map((_, index) => (
              <SkeletonCard key={index} />
            ))}
          </div>
        ) : items.length === 0 ? (
          <div className="rounded-3xl bg-[#F3F6FF] border border-[#1D3FD1]/15 p-10 text-center max-w-lg mx-auto my-6 space-y-3">
            <AlertCircle className="w-8 h-8 text-[#1D3FD1] mx-auto" />
            <h3 className="font-display text-xl font-extrabold text-[#1A1D5C]">
              Nenhum serviço encontrado para essa combinação
            </h3>
            <p className="text-xs text-[#4C567A]">
              Clique abaixo para visualizar todos os atendimentos da Dog Clin Veterinária.
            </p>
            <button
              type="button"
              onClick={onResetFilters}
              className="px-6 py-2.5 rounded-full bg-[#1D3FD1] text-white text-xs font-extrabold cursor-pointer"
            >
              Ver Todos os Serviços
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {items.map((item, idx) => (
              <motion.article
                key={item.id}
                initial={{ opacity: 0, y: 16 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.35, delay: idx * 0.05 }}
                className="group rounded-3xl bg-white border-2 border-[#1D3FD1]/12 hover:border-[#1D3FD1]/35 overflow-hidden flex flex-col justify-between hover:shadow-xl hover:shadow-[#1D3FD1]/8 transition-all"
              >
                <div>
                  <div className="relative h-48 overflow-hidden bg-[#F3F6FF]">
                    <img
                      src={item.image}
                      alt={item.title}
                      loading="lazy"
                      className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <span className="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#1D3FD1] text-white text-[10px] font-extrabold uppercase tracking-wider">
                      {item.species}
                    </span>
                    <span className="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#FFD400] text-[#1A1D5C] text-[10px] font-extrabold uppercase tracking-wider shadow">
                      {item.badgeText}
                    </span>
                  </div>

                  <div className="p-5 space-y-3">
                    <span className="block text-[11px] font-extrabold uppercase tracking-wider text-[#1D3FD1]">
                      {item.specialty}
                    </span>
                    <h3 className="font-display text-lg font-extrabold text-[#1A1D5C] leading-snug">
                      {item.title}
                    </h3>
                    <p className="text-xs text-[#4C567A] leading-relaxed">{item.subtitle}</p>

                    <div className="flex flex-wrap gap-1.5 pt-1">
                      {item.tags.map((tag) => (
                        <span
                          key={tag}
                          className="px-2.5 py-1 rounded-full bg-[#F3F6FF] text-[11px] font-bold text-[#1A1D5C]"
                        >
                          {tag}
                        </span>
                      ))}
                    </div>
                  </div>
                </div>

                <div className="p-5 pt-3.5 border-t border-[#1D3FD1]/10 bg-[#FFFDF5] space-y-3">
                  <div className="flex items-center justify-between text-xs">
                    <strong className="text-[#1D3FD1]">{item.priceLabel}</strong>
                    <span className="text-[11px] font-semibold text-[#4C567A]">
                      {item.durationOrSla}
                    </span>
                  </div>

                  <div className="grid grid-cols-2 gap-2.5">
                    <button
                      type="button"
                      onClick={() => setSelectedItem(item)}
                      className="py-2.5 px-3 rounded-full bg-[#EBF0FF] hover:bg-[#DCE5FF] text-[#1A1D5C] text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                    >
                      <FileText className="w-3.5 h-3.5 text-[#1D3FD1]" />
                      <span>Detalhes</span>
                    </button>
                    <a
                      href={buildCatalogItemWhatsAppUrl(item)}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="py-2.5 px-3 rounded-full bg-[#1D3FD1] hover:bg-[#1A1D5C] text-white text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition-colors"
                    >
                      <MessageCircle className="w-3.5 h-3.5 text-[#FFD400]" />
                      <span>Agendar</span>
                    </a>
                  </div>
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
        subtitle={selectedItem ? `${selectedItem.specialty} • Dog Clin Veterinária` : undefined}
      >
        {selectedItem && (
          <div className="space-y-5">
            <div className="relative h-60 rounded-2xl overflow-hidden border border-[#1D3FD1]/15">
              <img
                src={selectedItem.image}
                alt={selectedItem.title}
                className="w-full h-full object-cover"
              />
              <div className="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 bg-[#1A1D5C]/95 text-white px-4 py-2.5 rounded-xl text-xs">
                <span className="inline-flex items-center gap-1.5">
                  <UserCheck className="w-4 h-4 text-[#FFD400]" />
                  <strong>{selectedItem.doctorLead}</strong>
                </span>
                <span className="inline-flex items-center gap-1 font-bold text-[#FFD400]">
                  <Clock className="w-3.5 h-3.5" />
                  {selectedItem.durationOrSla}
                </span>
              </div>
            </div>

            <div className="space-y-1.5">
              <h4 className="font-display text-lg font-extrabold text-[#1A1D5C]">
                Como funciona o atendimento
              </h4>
              <p className="text-sm text-[#4C567A] leading-relaxed">{selectedItem.description}</p>
            </div>

            <div className="space-y-2">
              <h4 className="font-display text-lg font-extrabold text-[#1A1D5C]">
                O que está incluso:
              </h4>
              <ul className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                {selectedItem.includedItems.map((inc) => (
                  <li
                    key={inc}
                    className="flex items-start gap-2 text-xs font-medium text-[#1A1D5C] bg-white p-3 rounded-xl border border-[#1D3FD1]/12"
                  >
                    <CheckCircle2 className="w-4 h-4 text-[#1D3FD1] shrink-0 mt-0.5" />
                    <span>{inc}</span>
                  </li>
                ))}
              </ul>
            </div>

            <div className="p-4 rounded-2xl bg-[#FFF8D6] border border-[#FFD400] text-xs text-[#1A1D5C]">
              <strong className="block text-[#1A1D5C] font-extrabold mb-0.5">
                Orientação Importante:
              </strong>
              {selectedItem.preparation}
            </div>

            <div className="pt-2 flex flex-col sm:flex-row items-center justify-end gap-3 border-t border-[#1D3FD1]/10">
              <button
                type="button"
                onClick={() => setSelectedItem(null)}
                className="px-5 py-2.5 rounded-full bg-[#EBF0FF] text-[#1A1D5C] text-xs font-extrabold cursor-pointer"
              >
                Fechar
              </button>
              <a
                href={buildCatalogItemWhatsAppUrl(selectedItem, true)}
                target="_blank"
                rel="noopener noreferrer"
                className="px-6 py-2.5 rounded-full bg-[#1D3FD1] hover:bg-[#1A1D5C] text-white text-xs font-extrabold inline-flex items-center gap-2"
              >
                <MessageCircle className="w-4 h-4 text-[#FFD400]" />
                <span>Agendar no WhatsApp</span>
              </a>
            </div>
          </div>
        )}
      </Modal>
    </section>
  );
}

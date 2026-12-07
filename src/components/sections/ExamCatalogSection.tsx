'use client';

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
  Filter,
  RotateCcw,
  Clock,
  CheckCircle2,
  AlertCircle,
  MessageCircle,
  ChevronRight,
  ShieldCheck,
} from 'lucide-react';
import {
  ExamCatalogItem,
  ExamCategoryFilter,
  ExamFilters,
  PetSpeciesFilter,
  TurnaroundFilter,
} from '@/types';
import {
  EXAM_CATEGORY_OPTIONS,
  SPECIES_OPTIONS,
  TURNAROUND_OPTIONS,
} from '@/data/mockData';
import { buildExamWhatsAppUrl } from '@/utils/validation';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { Modal } from '@/components/ui/Modal';
import { SkeletonCard } from '@/components/ui/SkeletonCard';

interface ExamCatalogSectionProps {
  items: ExamCatalogItem[];
  filters: ExamFilters;
  isLoading: boolean;
  hasActiveFilters: boolean;
  onCategoryChange: (cat: ExamCategoryFilter) => void;
  onTurnaroundChange: (turn: TurnaroundFilter) => void;
  onSpeciesChange: (spec: PetSpeciesFilter) => void;
  onResetFilters: () => void;
}

export function ExamCatalogSection({
  items,
  filters,
  isLoading,
  hasActiveFilters,
  onCategoryChange,
  onTurnaroundChange,
  onSpeciesChange,
  onResetFilters,
}: ExamCatalogSectionProps) {
  const [selectedExam, setSelectedExam] = useState<ExamCatalogItem | null>(null);

  return (
    <section id="guia-exames" className="py-20 sm:py-24 bg-[#F4F7FC] border-y border-[#233876]/8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho */}
        <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
          <div className="space-y-3 max-w-2xl">
            <Badge variant="sky">Guia Interativo de Exames &amp; Preparos</Badge>
            <h2 className="text-3xl sm:text-4xl font-extrabold text-[#050E36] leading-tight tracking-tight">
              Encontre o exame ideal e veja o{' '}
              <span className="font-serif italic text-[#233876]">preparo</span> antes de vir.
            </h2>
            <p className="text-sm sm:text-base text-[#4F5D78]">
              Filtre por tipo de diagnóstico, prazo de entrega ou espécie e clique em qualquer
              exame para consultar jejum, o que está incluso e agendar direto no WhatsApp.
            </p>
          </div>

          <div className="text-xs font-mono text-[#54627A] bg-white px-4 py-2.5 rounded-xl border border-[#233876]/10 self-start lg:self-auto">
            Exibindo <strong className="text-[#050E36]">{items.length}</strong> protocolo(s)
            diagnóstico(s)
          </div>
        </div>

        {/* Barra de Filtros em Tempo Real */}
        <div className="rounded-2xl bg-white border border-[#233876]/12 p-5 sm:p-6 shadow-sm mb-10 space-y-5">
          <div className="flex flex-wrap items-center justify-between gap-3">
            <div className="flex items-center gap-2 text-xs font-mono uppercase tracking-wider font-bold text-[#233876]">
              <Filter className="w-4 h-4 text-[#0B8DF5]" />
              Filtrar Exames da Animal Lab
            </div>

            {hasActiveFilters && (
              <button
                type="button"
                onClick={onResetFilters}
                className="inline-flex items-center gap-1.5 text-xs font-bold text-[#C24124] hover:underline cursor-pointer"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                Limpar filtros
              </button>
            )}
          </div>

          {/* Pills de Categoria */}
          <div className="flex flex-wrap gap-2">
            {EXAM_CATEGORY_OPTIONS.map((cat) => {
              const active = filters.category === cat;
              return (
                <button
                  key={cat}
                  type="button"
                  onClick={() => onCategoryChange(cat)}
                  className={`px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer ${
                    active
                      ? 'bg-[#050E36] text-white shadow-sm'
                      : 'bg-[#F4F7FC] text-[#354361] hover:bg-[#EAF1FB]'
                  }`}
                >
                  {cat}
                </button>
              );
            })}
          </div>

          {/* Seletores secundários: Prazo e Espécie */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-[#233876]/8">
            <label className="flex flex-col gap-1.5">
              <span className="text-[11px] font-mono uppercase tracking-wider text-[#54627A] font-semibold">
                Tipo de Laudo / Prazo
              </span>
              <select
                value={filters.turnaround}
                onChange={(e) => onTurnaroundChange(e.target.value as TurnaroundFilter)}
                className="w-full rounded-lg border border-[#233876]/15 bg-[#F9FBFE] px-3.5 py-2.5 text-sm font-medium text-[#050E36] focus:outline-none focus:border-[#0B8DF5]"
              >
                {TURNAROUND_OPTIONS.map((opt) => (
                  <option key={opt} value={opt}>
                    {opt}
                  </option>
                ))}
              </select>
            </label>

            <label className="flex flex-col gap-1.5">
              <span className="text-[11px] font-mono uppercase tracking-wider text-[#54627A] font-semibold">
                Espécie do Paciente
              </span>
              <select
                value={filters.species}
                onChange={(e) => onSpeciesChange(e.target.value as PetSpeciesFilter)}
                className="w-full rounded-lg border border-[#233876]/15 bg-[#F9FBFE] px-3.5 py-2.5 text-sm font-medium text-[#050E36] focus:outline-none focus:border-[#0B8DF5]"
              >
                {SPECIES_OPTIONS.map((opt) => (
                  <option key={opt} value={opt}>
                    {opt}
                  </option>
                ))}
              </select>
            </label>
          </div>
        </div>

        {/* Grade de Cards (com Skeleton Screen de transição suave — Zero CLS) */}
        {isLoading ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {[1, 2, 3].map((n) => (
              <SkeletonCard key={n} />
            ))}
          </div>
        ) : items.length === 0 ? (
          <div className="rounded-2xl bg-white border border-[#233876]/12 p-12 text-center space-y-4">
            <p className="text-lg font-bold text-[#050E36]">
              Nenhum exame encontrado com essa combinação de filtros.
            </p>
            <p className="text-sm text-[#54627A] max-w-md mx-auto">
              Realizamos mais de 40 exames laboratoriais e de imagem sob consulta. Limpe os filtros
              ou fale com nossa recepção pelo WhatsApp.
            </p>
            <Button variant="primary" onClick={onResetFilters}>
              Mostrar todos os exames
            </Button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {items.map((exam, idx) => (
              <motion.article
                key={exam.id}
                initial={{ opacity: 0, y: 16 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.15 }}
                transition={{ duration: 0.35, delay: idx * 0.04 }}
                className="group rounded-2xl bg-white border border-[#233876]/12 overflow-hidden shadow-sm hover:shadow-xl hover:border-[#0B8DF5]/40 transition-all duration-300 flex flex-col justify-between"
              >
                <div>
                  {/* Topo fotográfico */}
                  <div className="relative h-44 overflow-hidden bg-[#EAF1FB]">
                    <img
                      src={exam.image}
                      alt={exam.title}
                      className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-[#050E36]/75 via-[#050E36]/15 to-transparent" />
                    <div className="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                      <span className="px-2.5 py-1 rounded-none bg-[#0B8DF5] text-white text-[10px] font-sans font-bold uppercase tracking-wider">
                        {exam.badgeText}
                      </span>
                      <span className="px-2 py-0.5 rounded-none bg-[#050E36]/85 text-white/90 text-[10px] font-mono">
                        {exam.code}
                      </span>
                    </div>
                    <div className="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs">
                      <span className="font-mono font-medium bg-white/15 backdrop-blur-xs px-2.5 py-1 rounded-md">
                        {exam.category}
                      </span>
                      {exam.acceptsPetPlan && (
                        <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-[#9CD3FF]">
                          <ShieldCheck className="w-3.5 h-3.5" />
                          Plano Pet
                        </span>
                      )}
                    </div>
                  </div>

                  {/* Corpo do Card */}
                  <div className="p-6 space-y-4">
                    <div>
                      <h3 className="text-lg font-bold text-[#050E36] group-hover:text-[#0B8DF5] transition-colors leading-snug">
                        {exam.title}
                      </h3>
                      <p className="text-xs text-[#54627A] mt-1 leading-relaxed">
                        {exam.subtitle}
                      </p>
                    </div>

                    {/* Micro-métricas do exame */}
                    <div className="grid grid-cols-3 gap-2">
                      {exam.shortMetrics.map((m) => (
                        <div
                          key={m.label}
                          className="rounded-lg bg-[#F4F7FC] p-2.5 text-center border border-[#233876]/6"
                        >
                          <span className="block text-[10px] font-mono uppercase text-[#667591]">
                            {m.label}
                          </span>
                          <span className="block text-[11px] font-bold text-[#050E36] mt-0.5 leading-tight">
                            {m.value}
                          </span>
                        </div>
                      ))}
                    </div>

                    {/* Nota rápida de preparo */}
                    <div className="flex items-center gap-2 text-xs text-[#233876] bg-[#EAF4FF]/70 px-3 py-2 rounded-lg">
                      <Clock className="w-3.5 h-3.5 text-[#0B8DF5] shrink-0" />
                      <span className="truncate font-medium">{exam.fastingNote}</span>
                    </div>
                  </div>
                </div>

                {/* Ações do Card */}
                <div className="px-6 pb-6 pt-1 flex items-center gap-2.5">
                  <button
                    type="button"
                    onClick={() => setSelectedExam(exam)}
                    className="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg border border-[#050E36]/20 hover:border-[#0B8DF5] text-[#050E36] hover:text-[#0B8DF5] text-xs font-bold transition-colors cursor-pointer"
                  >
                    Ver Preparo
                    <ChevronRight className="w-3.5 h-3.5" />
                  </button>
                  <a
                    href={buildExamWhatsAppUrl(exam)}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B8DF5] hover:bg-[#0574CF] text-white text-xs font-bold transition-colors"
                  >
                    <MessageCircle className="w-3.5 h-3.5" />
                    Agendar
                  </a>
                </div>
              </motion.article>
            ))}
          </div>
        )}
      </div>

      {/* Modal Detalhado do Exame (com backdrop blur e bloqueio de scroll) */}
      <Modal
        isOpen={Boolean(selectedExam)}
        onClose={() => setSelectedExam(null)}
        title={selectedExam?.title}
      >
        {selectedExam && (
          <div>
            <div className="relative h-52 w-full overflow-hidden bg-[#050E36]">
              <img
                src={selectedExam.image}
                alt={selectedExam.title}
                className="w-full h-full object-cover opacity-85"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-[#050E36] via-[#050E36]/35 to-transparent" />
              <div className="absolute bottom-5 left-6 right-6 text-white space-y-1">
                <div className="flex items-center gap-2">
                  <span className="px-2.5 py-0.5 rounded-none bg-[#0B8DF5] text-[10px] font-sans font-bold uppercase tracking-wider">
                    {selectedExam.category}
                  </span>
                  <span className="text-xs font-mono text-white/80">{selectedExam.code}</span>
                </div>
                <h3 className="text-2xl font-extrabold leading-tight">{selectedExam.title}</h3>
              </div>
            </div>

            <div className="p-6 sm:p-8 space-y-6">
              <p className="text-sm sm:text-base text-[#3D4B66] leading-relaxed">
                {selectedExam.description}
              </p>

              {/* Bloco de Preparo */}
              <div className="rounded-xl bg-[#F4F7FC] border border-[#0B8DF5]/25 p-4 flex items-start gap-3">
                <AlertCircle className="w-5 h-5 text-[#0B8DF5] shrink-0 mt-0.5" />
                <div className="space-y-1">
                  <h4 className="text-xs font-mono uppercase tracking-wider font-bold text-[#050E36]">
                    Orientações de Preparo &amp; Jejum
                  </h4>
                  <p className="text-sm text-[#3D4B66] leading-relaxed">
                    {selectedExam.preparation}
                  </p>
                </div>
              </div>

              {/* O que inclui */}
              <div className="space-y-2.5">
                <h4 className="text-xs font-mono uppercase tracking-wider font-bold text-[#233876]">
                  O que está incluído no atendimento
                </h4>
                <ul className="space-y-2">
                  {selectedExam.includedItems.map((item) => (
                    <li
                      key={item}
                      className="flex items-start gap-2.5 text-sm text-[#354361]"
                    >
                      <CheckCircle2 className="w-4 h-4 text-[#0B8DF5] shrink-0 mt-0.5" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>

              {/* Tags */}
              <div className="flex flex-wrap gap-2">
                {selectedExam.tags.map((tag) => (
                  <span
                    key={tag}
                    className="px-3 py-1 rounded-full bg-[#F4F7FC] text-[#233876] text-xs font-medium border border-[#233876]/10"
                  >
                    #{tag}
                  </span>
                ))}
              </div>

              {/* CTA WhatsApp pré-preenchido */}
              <div className="pt-2 flex flex-col sm:flex-row gap-3">
                <Button
                  variant="whatsapp"
                  size="lg"
                  href={buildExamWhatsAppUrl(selectedExam)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex-1"
                >
                  <MessageCircle className="w-5 h-5" />
                  Agendar este exame pelo WhatsApp
                </Button>
                <Button variant="outline" size="lg" onClick={() => setSelectedExam(null)}>
                  Fechar
                </Button>
              </div>
            </div>
          </div>
        )}
      </Modal>
    </section>
  );
}

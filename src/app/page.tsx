'use client';

import React from 'react';
import { EXAM_CATALOG_ITEMS } from '@/data/mockData';
import { useCatalogFilters } from '@/hooks/useCatalogFilters';
import { Navbar } from '@/components/layout/Navbar';
import { Footer } from '@/components/layout/Footer';
import { HeroSection } from '@/components/sections/HeroSection';
import { DiagnosticShowcaseSection } from '@/components/sections/DiagnosticShowcaseSection';
import { StructureGallerySection } from '@/components/sections/StructureGallerySection';
import { ExamCatalogSection } from '@/components/sections/ExamCatalogSection';
import { AuthorityReviewsSection } from '@/components/sections/AuthorityReviewsSection';
import { ContactSection } from '@/components/sections/ContactSection';
import { FloatingWhatsApp } from '@/components/ui/FloatingWhatsApp';

export default function HomePage() {
  const {
    filters,
    isLoading,
    filteredItems,
    hasActiveFilters,
    updateCategory,
    updateTurnaround,
    updateSpecies,
    resetFilters,
  } = useCatalogFilters(EXAM_CATALOG_ITEMS);

  return (
    <div className="min-h-screen flex flex-col bg-white text-[#050E36]">
      <Navbar />

      <main className="flex-1">
        {/* 1. Hero fiel à referência (Imagem 1) com barra azul-marinho de métricas e composição circular */}
        <HeroSection />

        {/* 2. Especialidades Diagnósticas com fotos reais da sala de Raio-X, recepção e fachada */}
        <DiagnosticShowcaseSection />

        {/* 3. Galeria Bento da Estrutura Física em Araguari + Planos Credenciados */}
        <StructureGallerySection />

        {/* 4. Guia Interativo de Exames & Preparos com filtro em tempo real, skeleton e modal */}
        <ExamCatalogSection
          items={filteredItems}
          filters={filters}
          isLoading={isLoading}
          hasActiveFilters={hasActiveFilters}
          onCategoryChange={updateCategory}
          onTurnaroundChange={updateTurnaround}
          onSpeciesChange={updateSpecies}
          onResetFilters={resetFilters}
        />

        {/* 5. Autoridade, Avaliações 4.8★ do Google e Card do Instagram @animal.lab.araguari */}
        <AuthorityReviewsSection />

        {/* 6. Formulário de Agendamento & Orçamento com validação e disparo formatado para WhatsApp */}
        <ContactSection />
      </main>

      <Footer />
      <FloatingWhatsApp />
    </div>
  );
}

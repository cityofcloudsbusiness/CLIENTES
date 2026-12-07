'use client';

import React from 'react';
import { CATALOG_ITEMS } from '@/data/mockData';
import { useCatalogFilters } from '@/hooks/useCatalogFilters';
import { Navbar } from '@/components/layout/Navbar';
import { Footer } from '@/components/layout/Footer';
import { HeroSection } from '@/components/sections/HeroSection';
import { TreatmentShowcaseSection } from '@/components/sections/TreatmentShowcaseSection';
import { ProductShowcaseSection } from '@/components/sections/ProductShowcaseSection';
import { OpportunitiesSection } from '@/components/sections/OpportunitiesSection';
import { InstagramGallerySection } from '@/components/sections/InstagramGallerySection';
import { ContactSection } from '@/components/sections/ContactSection';
import { FloatingWhatsApp } from '@/components/ui/FloatingWhatsApp';

export default function HomePage() {
  const {
    filters,
    isLoading,
    filteredItems,
    hasActiveFilters,
    updateModality,
    updateSpecialty,
    updateSpecies,
    resetFilters,
  } = useCatalogFilters(CATALOG_ITEMS);

  return (
    <div className="min-h-screen flex flex-col bg-[#FFFDF5] text-[#1A1D5C]">
      <Navbar />

      <main className="flex-1">
        {/* 1. Hero Split Editorial Azul Royal & Amarelo + Barra de 4 Pilares */}
        <HeroSection />

        {/* 2. 4 Serviços Principais + Sobre a Dog Clin (16 anos, Fachada Real em Araguari & Táxi PET) */}
        <TreatmentShowcaseSection />

        {/* 3. Vitrine Pet Shop, Revendedor PremieR Super Premium, Antipulgas & Acessórios */}
        <ProductShowcaseSection />

        {/* 4. Catálogo Interativo com Filtros de Consultas, Vacinas, Banho & Tosa e Cirurgias */}
        <OpportunitiesSection
          items={filteredItems}
          filters={filters}
          isLoading={isLoading}
          hasActiveFilters={hasActiveFilters}
          onModalityChange={updateModality}
          onSpecialtyChange={updateSpecialty}
          onSpeciesChange={updateSpecies}
          onResetFilters={resetFilters}
        />

        {/* 5. Destaque Instagram @dogclinaraguari */}
        <InstagramGallerySection />

        {/* 6. Agendamento Rápido + Endereço & Telefones em Araguari */}
        <ContactSection />
      </main>

      <Footer />

      <FloatingWhatsApp />
    </div>
  );
}

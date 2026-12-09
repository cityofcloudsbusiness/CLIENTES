'use client';

import React from 'react';
import { MotionConfig } from 'framer-motion';
import { CLINIC_CATALOG_ITEMS } from '@/data/clinicData';
import { useCatalogFilters } from '@/hooks/useCatalogFilters';
import { Navbar } from '@/components/layout/Navbar';
import { Footer } from '@/components/layout/Footer';
import { HeroSection } from '@/components/sections/HeroSection';
import { ServicesShowcaseSection } from '@/components/sections/ServicesShowcaseSection';
import { InteractiveCatalogSection } from '@/components/sections/InteractiveCatalogSection';
import { StructureGallerySection } from '@/components/sections/StructureGallerySection';
import { ReviewsAndSocialSection } from '@/components/sections/ReviewsAndSocialSection';
import { ContactSection } from '@/components/sections/ContactSection';
import { FloatingWhatsApp } from '@/components/ui/FloatingWhatsApp';

export function HomeClientShell() {
  const {
    filters,
    filteredItems,
    hasActiveFilters,
    updateSearch,
    updateCategory,
    updatePetTarget,
    resetFilters,
  } = useCatalogFilters(CLINIC_CATALOG_ITEMS);

  const handleNavbarSearchSubmit = () => {
    const el = document.getElementById('catalogo');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <MotionConfig reducedMotion="user">
      <div className="min-h-screen flex flex-col bg-white text-[#071742]">
        <Navbar
          searchQuery={filters.search}
          onSearchChange={updateSearch}
          onSearchSubmit={handleNavbarSearchSubmit}
        />

        <main className="flex-1">
          <HeroSection />
          <ServicesShowcaseSection />
          <InteractiveCatalogSection
            items={filteredItems}
            filters={filters}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={updateSearch}
            onCategoryChange={updateCategory}
            onPetTargetChange={updatePetTarget}
            onResetFilters={resetFilters}
          />
          <StructureGallerySection />
          <ReviewsAndSocialSection />
          <ContactSection />
        </main>

        <Footer />
        <FloatingWhatsApp />
      </div>
    </MotionConfig>
  );
}

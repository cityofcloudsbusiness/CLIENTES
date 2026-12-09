'use client';

import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Menu, X, Phone, MapPin, Clock, Search, MessageCircle } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/clinicData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { ClubeDoCaoLogoBadge } from '@/components/ui/ClubeDoCaoBrand';

interface NavbarProps {
  searchQuery: string;
  onSearchChange: (value: string) => void;
  onSearchSubmit: () => void;
}

const NAV_LINKS = [
  { label: 'Início', href: '#inicio' },
  { label: 'Serviços', href: '#servicos' },
  { label: 'Catálogo', href: '#catalogo' },
  { label: 'Estrutura', href: '#estrutura' },
  { label: 'Contato', href: '#contato' },
];

export function Navbar({ searchQuery, onSearchChange, onSearchSubmit }: NavbarProps) {
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  useEffect(() => {
    const handleScroll = () => setIsScrolled(window.scrollY > 14);
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const handleFormSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSearchSubmit();
    setMobileMenuOpen(false);
  };

  return (
    <header className="sticky top-0 z-40 w-full">
      {/* Faixa superior utilitária */}
      <div className="bg-[#040E2E] text-white/90 text-[11px] sm:text-xs border-b border-white/10">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
          <div className="flex flex-wrap items-center gap-x-5 gap-y-1">
            <span className="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#78B9FF]">
              <Clock className="w-3.5 h-3.5 shrink-0 text-[#EC3B84]" />
              {CLINIC_CONFIG.openingHoursSummary}
            </span>
            <a
              href={CLINIC_CONFIG.mapsQueryUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="hidden md:inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors"
            >
              <MapPin className="w-3.5 h-3.5 text-[#22B8CF] shrink-0" />
              {CLINIC_CONFIG.addressShort} — {CLINIC_CONFIG.cityState}
            </a>
          </div>

          <div className="flex items-center gap-4">
            <a
              href={CLINIC_CONFIG.phoneHref}
              className="hidden sm:inline-flex items-center gap-1.5 font-mono text-white/85 hover:text-white transition-colors"
            >
              <Phone className="w-3.5 h-3.5 text-[#256EE8]" />
              {CLINIC_CONFIG.phoneDisplay}
            </a>
            <a
              href={buildGeneralWhatsAppUrl()}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 font-mono font-semibold text-white hover:text-[#FF78B0] transition-colors"
            >
              <MessageCircle className="w-3.5 h-3.5 text-[#34D399]" />
              {CLINIC_CONFIG.whatsappDisplay}
            </a>
          </div>
        </div>
      </div>

      {/* Navbar principal azul-marinho inspirada na referência + paleta da fachada */}
      <nav
        className={`w-full transition-all duration-300 bg-[#06153D]/95 backdrop-blur-md ${
          isScrolled
            ? 'shadow-xl shadow-[#040E2E]/30 border-b border-white/12 py-2.5'
            : 'border-b border-white/8 py-3.5'
        }`}
      >
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
          {/* Logo oficial da fachada + Wordmark */}
          <a href="#inicio" className="flex items-center gap-3 group shrink-0">
            <ClubeDoCaoLogoBadge className="w-11 h-11 sm:w-12 sm:h-12 transition-transform duration-300 group-hover:scale-105 shadow-md rounded-2xl" />
            <div className="flex flex-col leading-tight">
              <span className="font-display font-extrabold text-lg sm:text-xl tracking-tight text-white">
                CLUBE <span className="text-[#FF4F96]">DO CÃO</span>
              </span>
              <span className="text-[10px] sm:text-[11px] font-medium text-[#8EC2FF] tracking-wide">
                Clínica Veterinária e Pet Shop
              </span>
            </div>
          </a>

          {/* Links Centrais (Desktop) */}
          <div className="hidden lg:flex items-center gap-7">
            {NAV_LINKS.map((link, idx) => (
              <a
                key={link.href}
                href={link.href}
                className={`text-sm font-semibold transition-colors ${
                  idx === 0 ? 'text-[#FF4F96]' : 'text-white/85 hover:text-[#78B9FF]'
                }`}
              >
                {link.label}
              </a>
            ))}
          </div>

          {/* Barra de Busca Rápida (referência da última imagem) */}
          <form
            onSubmit={handleFormSubmit}
            className="hidden md:flex items-center rounded-lg border border-white/25 bg-white/6 focus-within:border-[#EC3B84] focus-within:bg-white/10 transition-all overflow-hidden"
            role="search"
          >
            <label htmlFor="navbar-search" className="sr-only">
              Buscar serviços, vacinas ou rações
            </label>
            <input
              id="navbar-search"
              type="search"
              value={searchQuery}
              onChange={(e) => onSearchChange(e.target.value)}
              placeholder="Buscar serviços ou rações..."
              className="w-44 xl:w-56 px-3.5 py-2 text-xs sm:text-sm text-white placeholder:text-white/55 bg-transparent focus:outline-none"
            />
            <button
              type="submit"
              aria-label="Pesquisar no catálogo"
              className="px-3 py-2.5 bg-white text-[#071742] hover:bg-[#EC3B84] hover:text-white transition-colors cursor-pointer"
            >
              <Search className="w-4 h-4" />
            </button>
          </form>

          {/* Botão Menu Mobile */}
          <button
            type="button"
            onClick={() => setMobileMenuOpen((prev) => !prev)}
            aria-label={mobileMenuOpen ? 'Fechar menu' : 'Abrir menu'}
            aria-expanded={mobileMenuOpen}
            className="lg:hidden p-2 rounded-lg text-white hover:bg-white/10 transition-colors cursor-pointer"
          >
            {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
          </button>
        </div>

        {/* Drawer Mobile */}
        <AnimatePresence>
          {mobileMenuOpen && (
            <motion.div
              initial={{ opacity: 0, height: 0 }}
              animate={{ opacity: 1, height: 'auto' }}
              exit={{ opacity: 0, height: 0 }}
              transition={{ duration: 0.22 }}
              className="lg:hidden overflow-hidden bg-[#06153D] border-t border-white/10"
            >
              <div className="px-4 py-5 flex flex-col gap-3">
                <form
                  onSubmit={handleFormSubmit}
                  className="flex md:hidden items-center rounded-lg border border-white/25 bg-white/8 overflow-hidden"
                >
                  <input
                    type="search"
                    value={searchQuery}
                    onChange={(e) => onSearchChange(e.target.value)}
                    placeholder="Buscar serviços ou rações..."
                    className="flex-1 px-3.5 py-2.5 text-sm text-white placeholder:text-white/55 bg-transparent focus:outline-none"
                  />
                  <button
                    type="submit"
                    aria-label="Pesquisar"
                    className="px-3.5 py-2.5 bg-white text-[#071742]"
                  >
                    <Search className="w-4 h-4" />
                  </button>
                </form>

                {NAV_LINKS.map((link) => (
                  <a
                    key={link.href}
                    href={link.href}
                    onClick={() => setMobileMenuOpen(false)}
                    className="py-2.5 px-3 rounded-lg font-semibold text-sm text-white/90 hover:bg-white/10 hover:text-[#FF4F96] transition-colors"
                  >
                    {link.label}
                  </a>
                ))}

                <div className="pt-3 mt-1 border-t border-white/10 flex flex-col gap-2.5">
                  <a
                    href={buildGeneralWhatsAppUrl()}
                    target="_blank"
                    rel="noopener noreferrer"
                    onClick={() => setMobileMenuOpen(false)}
                    className="w-full py-3 rounded-xl bg-[#EC3B84] hover:bg-[#D62770] text-white font-bold text-sm text-center shadow-lg"
                  >
                    Agendar pelo WhatsApp
                  </a>
                </div>
              </div>
            </motion.div>
          )}
        </AnimatePresence>
      </nav>
    </header>
  );
}

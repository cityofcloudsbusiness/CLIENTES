'use client';

import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Menu, X, Phone, MapPin, Clock, MessageCircle } from 'lucide-react';
import { LAB_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { AnimalLabLogoCircle } from '@/components/ui/AnimalLabBrand';

const NAV_LINKS = [
  { label: 'Início', href: '#inicio' },
  { label: 'Especialidades', href: '#diagnosticos' },
  { label: 'Estrutura', href: '#estrutura' },
  { label: 'Guia de Exames', href: '#guia-exames' },
  { label: 'Avaliações', href: '#avaliacoes' },
];

export function Navbar() {
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  useEffect(() => {
    const handleScroll = () => setIsScrolled(window.scrollY > 14);
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  return (
    <header className="sticky top-0 z-40 w-full">
      {/* Faixa superior utilitária discreta (horário, endereço e telefone real) */}
      <div className="bg-[#050E36] text-white/90 text-[11px] sm:text-xs border-b border-white/10">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
          <div className="flex flex-wrap items-center gap-x-5 gap-y-1">
            <span className="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#7CC4FF]">
              <Clock className="w-3.5 h-3.5 shrink-0" />
              {LAB_CONFIG.openingHours}
            </span>
            <a
              href={LAB_CONFIG.mapsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="hidden md:inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors"
            >
              <MapPin className="w-3.5 h-3.5 text-[#0B8DF5] shrink-0" />
              {LAB_CONFIG.addressShort} — {LAB_CONFIG.cityState}
            </a>
          </div>

          <div className="flex items-center gap-4">
            <span className="hidden sm:inline-flex items-center gap-1.5 text-[11px] text-white/75">
              <span className="w-2 h-2 rounded-full bg-[#0B8DF5]" />
              Credenciado Petlove &amp; Pet Life
            </span>
            <a
              href={LAB_CONFIG.phoneHref}
              className="inline-flex items-center gap-1.5 font-mono font-semibold text-white hover:text-[#7CC4FF] transition-colors"
            >
              <Phone className="w-3.5 h-3.5 text-[#0B8DF5]" />
              {LAB_CONFIG.phoneDisplay}
            </a>
          </div>
        </div>
      </div>

      {/* Navbar principal branca e limpa — fiel à referência visual (Imagem 1) */}
      <nav
        className={`w-full transition-all duration-300 bg-white/95 backdrop-blur-md ${
          isScrolled
            ? 'shadow-md border-b border-[#050E36]/10 py-2.5'
            : 'border-b border-[#050E36]/6 py-3.5'
        }`}
      >
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
          {/* Logo recriada em alta definição + Wordmark Animal Lab */}
          <a href="#inicio" className="flex items-center gap-3 group shrink-0">
            <AnimalLabLogoCircle className="w-12 h-12 sm:w-14 sm:h-14 transition-transform duration-300 group-hover:scale-105" />
            <div className="flex flex-col leading-tight">
              <span className="font-serif italic font-bold text-xl sm:text-2xl text-[#233876] tracking-tight">
                {LAB_CONFIG.brandName}
              </span>
              <span className="text-[10px] sm:text-[11px] font-medium text-[#54627A] tracking-wide">
                {LAB_CONFIG.brandSubtitle}
              </span>
            </div>
          </a>

          {/* Links Centrais (Desktop) */}
          <div className="hidden lg:flex items-center gap-8">
            {NAV_LINKS.map((link, idx) => (
              <a
                key={link.href}
                href={link.href}
                className={`text-sm font-medium transition-colors ${
                  idx === 0
                    ? 'text-[#0B8DF5] font-semibold'
                    : 'text-[#2D3852] hover:text-[#0B8DF5]'
                }`}
              >
                {link.label}
              </a>
            ))}
          </div>

          {/* CTA Outlined à Direita (Identidade visual da referência Imagem 1) */}
          <div className="hidden lg:flex items-center gap-3">
            <a
              href="#contato"
              className="px-5 py-2.5 rounded-md border-[1.5px] border-[#0B8DF5] text-[#050E36] hover:bg-[#0B8DF5] hover:text-white font-semibold text-sm transition-all duration-200"
            >
              Agendar Exame
            </a>
          </div>

          {/* Botão Menu Mobile */}
          <button
            type="button"
            onClick={() => setMobileMenuOpen((prev) => !prev)}
            aria-label={mobileMenuOpen ? 'Fechar menu' : 'Abrir menu'}
            aria-expanded={mobileMenuOpen}
            className="lg:hidden p-2 rounded-lg text-[#050E36] hover:bg-[#F4F7FC] transition-colors cursor-pointer"
          >
            {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
          </button>
        </div>

        {/* Drawer Mobile Animado */}
        <AnimatePresence>
          {mobileMenuOpen && (
            <motion.div
              initial={{ opacity: 0, height: 0 }}
              animate={{ opacity: 1, height: 'auto' }}
              exit={{ opacity: 0, height: 0 }}
              transition={{ duration: 0.22 }}
              className="lg:hidden overflow-hidden bg-white border-t border-[#050E36]/10"
            >
              <div className="px-4 py-5 flex flex-col gap-2">
                {NAV_LINKS.map((link) => (
                  <a
                    key={link.href}
                    href={link.href}
                    onClick={() => setMobileMenuOpen(false)}
                    className="py-2.5 px-3 rounded-lg font-semibold text-sm text-[#050E36] hover:bg-[#F4F7FC] hover:text-[#0B8DF5] transition-colors"
                  >
                    {link.label}
                  </a>
                ))}
                <div className="pt-3 mt-2 border-t border-[#050E36]/10 flex flex-col gap-2.5">
                  <a
                    href="#contato"
                    onClick={() => setMobileMenuOpen(false)}
                    className="py-3 rounded-md border border-[#0B8DF5] text-[#050E36] text-center font-bold text-sm"
                  >
                    Solicitar Agendamento
                  </a>
                  <a
                    href={buildGeneralWhatsAppUrl()}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="py-3 rounded-md bg-[#0B8DF5] text-white text-center font-bold text-sm inline-flex items-center justify-center gap-2"
                  >
                    <MessageCircle className="w-4 h-4" />
                    WhatsApp {LAB_CONFIG.whatsappDisplay}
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

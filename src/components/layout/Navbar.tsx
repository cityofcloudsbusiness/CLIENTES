'use client';

import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { Menu, X, Phone, MapPin, Clock, MessageCircle } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { DogClinLogoBadge } from '@/components/ui/DogClinBrand';
import { InstagramIcon } from '@/components/ui/InstagramIcon';

export function Navbar() {
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 18);
    };
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  return (
    <header className="sticky top-0 z-40">
      {/* Faixa Superior de Utilidade (Diferencial Estrutural Dog Clin) */}
      <div className="bg-[#1A1D5C] text-white/90 text-[11px] border-b border-white/10">
        <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
          <div className="flex flex-wrap items-center gap-x-5 gap-y-1">
            <span className="inline-flex items-center gap-1.5">
              <MapPin className="w-3.5 h-3.5 text-[#FFD400] shrink-0" />
              <span>
                {CLINIC_CONFIG.addressShort} — <strong>{CLINIC_CONFIG.city}</strong> ({CLINIC_CONFIG.addressReference})
              </span>
            </span>
            <span className="hidden md:inline-flex items-center gap-1.5 text-white/80">
              <Clock className="w-3.5 h-3.5 text-[#FFD400] shrink-0" />
              <span>Atendimento: {CLINIC_CONFIG.hoursDisplay}</span>
            </span>
          </div>

          <div className="hidden sm:flex items-center gap-4">
            <a
              href={`tel:${CLINIC_CONFIG.phoneRaw}`}
              className="inline-flex items-center gap-1.5 font-semibold hover:text-[#FFD400] transition-colors"
            >
              <Phone className="w-3 h-3 text-[#FFD400]" />
              <span>Fixo: {CLINIC_CONFIG.phoneDisplay}</span>
            </a>
            <a
              href={CLINIC_CONFIG.instagramUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 font-semibold hover:text-[#FFD400] transition-colors"
            >
              <InstagramIcon size={13} className="text-[#FFD400]" />
              <span>{CLINIC_CONFIG.instagramHandle}</span>
            </a>
          </div>
        </div>
      </div>

      {/* Barra Principal Branca Limpa */}
      <div
        className={`bg-white/95 backdrop-blur-md transition-all duration-300 ${
          isScrolled
            ? 'shadow-lg shadow-[#1A1D5C]/8 border-b border-[#1D3FD1]/15 py-2.5'
            : 'border-b border-[#1D3FD1]/10 py-3.5'
        }`}
      >
        <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between gap-4">
            {/* Marca Oficial Dog Clin */}
            <a href="#" className="flex items-center gap-3 group shrink-0">
              <DogClinLogoBadge
                size="md"
                className="transition-transform duration-300 group-hover:scale-105"
              />
              <div className="flex flex-col">
                <div className="flex items-center gap-1.5">
                  <span className="font-display text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#1A1D5C] leading-none">
                    Dog <span className="text-[#1D3FD1]">Clin</span>
                  </span>
                  <span className="w-2.5 h-2.5 rounded-full bg-[#FFD400] inline-block" />
                </div>
                <span className="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1D3FD1]/80 mt-0.5">
                  Veterinária &amp; Pet Shop
                </span>
              </div>
            </a>

            {/* Navegação Central em Linha Única */}
            <nav className="hidden lg:flex items-center gap-7 text-[13px] font-bold text-[#1A1D5C]">
              <a
                href="#destaques-servicos"
                className="hover:text-[#1D3FD1] transition-colors relative py-1"
              >
                Serviços
              </a>
              <a
                href="#sobre-dogclin"
                className="hover:text-[#1D3FD1] transition-colors relative py-1"
              >
                Banho &amp; Táxi PET
              </a>
              <a
                href="#vitrine-petshop"
                className="hover:text-[#1D3FD1] transition-colors relative py-1"
              >
                Pet Shop &amp; PremieR
              </a>
              <a
                href="#catalogo-clinico"
                className="hover:text-[#1D3FD1] transition-colors relative py-1"
              >
                Consultas &amp; Vacinas
              </a>
              <a
                href="#agendamento"
                className="hover:text-[#1D3FD1] transition-colors relative py-1"
              >
                Contato
              </a>
            </nav>

            {/* Botões de Ação em Pílula (Amarelo Sol + Azul Royal) */}
            <div className="hidden lg:flex items-center gap-2.5 shrink-0">
              <a
                href={`tel:${CLINIC_CONFIG.phoneRaw}`}
                className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F3F6FF] hover:bg-[#E4ECFF] text-[#1A1D5C] text-xs font-bold transition-colors border border-[#1D3FD1]/15"
              >
                <Phone className="w-3.5 h-3.5 text-[#1D3FD1]" />
                <span>3242-2312</span>
              </a>
              <a
                href={buildGeneralWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFD400] hover:bg-[#EBC300] text-[#1A1D5C] text-xs font-extrabold tracking-wide transition-all shadow-sm hover:shadow-md"
              >
                <MessageCircle className="w-4 h-4 text-[#1A1D5C]" />
                <span>Agendar no WhatsApp</span>
              </a>
            </div>

            {/* Ações Mobile */}
            <div className="flex lg:hidden items-center gap-2">
              <a
                href={buildGeneralWhatsAppUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="px-3.5 py-2 rounded-full bg-[#FFD400] text-[#1A1D5C] text-xs font-extrabold inline-flex items-center gap-1.5"
              >
                <MessageCircle className="w-3.5 h-3.5" />
                <span>WhatsApp</span>
              </a>
              <button
                type="button"
                onClick={() => setMobileMenuOpen((prev) => !prev)}
                aria-label="Abrir menu"
                className="p-2.5 rounded-full bg-[#1D3FD1] text-white"
              >
                {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Menu Mobile */}
      <AnimatePresence>
        {mobileMenuOpen && (
          <motion.div
            initial={{ opacity: 0, height: 0 }}
            animate={{ opacity: 1, height: 'auto' }}
            exit={{ opacity: 0, height: 0 }}
            className="lg:hidden overflow-hidden bg-white border-b border-[#1D3FD1]/15 shadow-xl"
          >
            <div className="px-5 py-5 flex flex-col gap-2.5">
              <a
                href="#destaques-servicos"
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 font-bold text-[#1A1D5C] border-b border-[#1D3FD1]/10"
              >
                Serviços em Destaque
              </a>
              <a
                href="#sobre-dogclin"
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 font-bold text-[#1A1D5C] border-b border-[#1D3FD1]/10"
              >
                16 Anos &amp; Banho &amp; Tosa com Táxi PET
              </a>
              <a
                href="#vitrine-petshop"
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 font-bold text-[#1A1D5C] border-b border-[#1D3FD1]/10"
              >
                Pet Shop &amp; Rações PremieR
              </a>
              <a
                href="#catalogo-clinico"
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 font-bold text-[#1A1D5C] border-b border-[#1D3FD1]/10"
              >
                Guia de Consultas, Vacinas &amp; Cirurgias
              </a>
              <a
                href="#agendamento"
                onClick={() => setMobileMenuOpen(false)}
                className="py-2.5 font-bold text-[#1A1D5C] border-b border-[#1D3FD1]/10"
              >
                Endereço &amp; Agendamento
              </a>

              <div className="pt-2 grid grid-cols-2 gap-2.5">
                <a
                  href={`tel:${CLINIC_CONFIG.phoneRaw}`}
                  className="py-3 rounded-full bg-[#F3F6FF] text-[#1A1D5C] text-center font-bold text-xs"
                >
                  Fixo: 3242-2312
                </a>
                <a
                  href={buildGeneralWhatsAppUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="py-3 rounded-full bg-[#1D3FD1] text-white text-center font-bold text-xs"
                >
                  WhatsApp: 98852-2312
                </a>
              </div>
            </div>
          </motion.div>
        )}
      </AnimatePresence>
    </header>
  );
}

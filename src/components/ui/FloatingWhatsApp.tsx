'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { MessageCircle } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/clinicData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';

export function FloatingWhatsApp() {
  return (
    <motion.a
      href={buildGeneralWhatsAppUrl()}
      target="_blank"
      rel="noopener noreferrer"
      initial={{ opacity: 0, y: 24 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ delay: 0.7, duration: 0.35 }}
      aria-label="Falar pelo WhatsApp da Clube do Cão"
      className="fixed bottom-5 right-5 z-40 group flex items-center gap-3 bg-[#1D8F4E] hover:bg-[#16733E] text-white pl-4 pr-5 py-3 rounded-full shadow-xl shadow-[#051238]/30 border border-white/20 transition-all duration-200 hover:-translate-y-0.5"
    >
      <span className="relative flex h-3 w-3">
        <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-200 opacity-75" />
        <span className="relative inline-flex rounded-full h-3 w-3 bg-emerald-300" />
      </span>
      <MessageCircle className="w-5 h-5 shrink-0" />
      <div className="hidden sm:flex flex-col leading-tight text-left">
        <span className="text-[10px] font-mono uppercase tracking-wider text-emerald-100">
          WhatsApp Atendimento
        </span>
        <span className="text-xs font-bold">{CLINIC_CONFIG.whatsappDisplay}</span>
      </div>
      <span className="sm:hidden text-xs font-bold">WhatsApp</span>
    </motion.a>
  );
}

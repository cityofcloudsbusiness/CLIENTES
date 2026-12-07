'use client';

import React from 'react';
import { MessageCircle } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';

export function FloatingWhatsApp() {
  return (
    <div className="fixed bottom-5 right-5 z-40">
      <a
        href={buildGeneralWhatsAppUrl()}
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chamar a Dog Clin Veterinária no WhatsApp"
        className="flex items-center gap-3 bg-[#1A1D5C] hover:bg-[#1D3FD1] text-white pl-2.5 pr-4 py-2 rounded-full shadow-2xl border-2 border-[#FFD400] transition-all duration-200 hover:-translate-y-0.5"
      >
        <span className="w-9 h-9 rounded-full bg-[#25D366] text-white flex items-center justify-center shrink-0 shadow-sm">
          <MessageCircle className="w-5 h-5 fill-current" />
        </span>
        <div className="flex flex-col leading-tight">
          <span className="text-xs font-extrabold text-[#FFD400]">Dog Clin • WhatsApp</span>
          <span className="text-[11px] font-semibold text-white">
            {CLINIC_CONFIG.whatsappDisplay}
          </span>
        </div>
      </a>
    </div>
  );
}

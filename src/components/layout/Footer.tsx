import React from 'react';
import { MapPin, Phone, MessageCircle, Clock } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { DogClinLogoBadge } from '@/components/ui/DogClinBrand';
import { InstagramIcon } from '@/components/ui/InstagramIcon';

export function Footer() {
  return (
    <footer className="bg-[#11133E] text-white border-t-4 border-[#FFD400]">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/15">
          {/* Coluna 1: Marca Oficial Dog Clin */}
          <div className="md:col-span-5 space-y-4">
            <div className="flex items-center gap-3.5">
              <DogClinLogoBadge size="md" />
              <div>
                <span className="font-display text-2xl font-extrabold text-[#FFD400] block leading-none">
                  {CLINIC_CONFIG.brandFullName}
                </span>
                <span className="text-xs font-semibold text-white/85 mt-1 block">
                  {CLINIC_CONFIG.yearsInMarket} cuidando dos pets de {CLINIC_CONFIG.city}
                </span>
              </div>
            </div>
            <p className="text-xs text-white/75 max-w-sm leading-relaxed">
              Clínica Veterinária, Cirurgias, Vacinação, Banho &amp; Tosa com Táxi PET e Pet Shop
              completo com linha PremieR Super Premium e rações em geral.
            </p>
            <a
              href={CLINIC_CONFIG.instagramUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-[#1D3FD1] text-xs font-bold text-white transition-colors"
            >
              <InstagramIcon size={15} className="text-[#FFD400]" />
              <span>Seguir {CLINIC_CONFIG.instagramHandle}</span>
            </a>
          </div>

          {/* Coluna 2: Navegação */}
          <div className="md:col-span-3 space-y-3 text-xs">
            <h4 className="font-extrabold uppercase tracking-wider text-[#FFD400]">Navegação</h4>
            <ul className="space-y-2.5 text-white/80">
              <li>
                <a href="#destaques-servicos" className="hover:text-[#FFD400] transition-colors">
                  Clínica, Vacinas &amp; Banho
                </a>
              </li>
              <li>
                <a href="#sobre-dogclin" className="hover:text-[#FFD400] transition-colors">
                  Nossa História &amp; Táxi PET
                </a>
              </li>
              <li>
                <a href="#vitrine-petshop" className="hover:text-[#FFD400] transition-colors">
                  Pet Shop &amp; Rações PremieR
                </a>
              </li>
              <li>
                <a href="#catalogo-clinico" className="hover:text-[#FFD400] transition-colors">
                  Catálogo de Serviços
                </a>
              </li>
              <li>
                <a href="#agendamento" className="hover:text-[#FFD400] transition-colors">
                  Agendamento &amp; Endereço
                </a>
              </li>
            </ul>
          </div>

          {/* Coluna 3: Contato & Endereço Real */}
          <div className="md:col-span-4 space-y-3 text-xs">
            <h4 className="font-extrabold uppercase tracking-wider text-[#FFD400]">
              Onde Estamos
            </h4>
            <ul className="space-y-3 text-white/85">
              <li className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-[#FFD400] shrink-0 mt-0.5" />
                <span>
                  <strong className="text-white block">{CLINIC_CONFIG.address}</strong>
                  <span className="text-white/70">{CLINIC_CONFIG.addressReference}</span>
                </span>
              </li>
              <li className="flex items-center gap-2.5">
                <Clock className="w-4 h-4 text-[#FFD400] shrink-0" />
                <span>Atendimento: {CLINIC_CONFIG.hoursDisplay}</span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[#FFD400] shrink-0" />
                <a
                  href={`tel:${CLINIC_CONFIG.phoneRaw}`}
                  className="font-bold text-white hover:text-[#FFD400] transition-colors"
                >
                  Fixo: {CLINIC_CONFIG.phoneDisplay}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <MessageCircle className="w-4 h-4 text-[#25D366] shrink-0" />
                <a
                  href={buildGeneralWhatsAppUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-bold text-white hover:text-[#FFD400] transition-colors"
                >
                  WhatsApp: {CLINIC_CONFIG.whatsappDisplay}
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-white/60">
          <p>
            &copy; {new Date().getFullYear()} {CLINIC_CONFIG.brandFullName} — {CLINIC_CONFIG.city}.
            Todos os direitos reservados.
          </p>
          <p>Clínica &amp; Cirurgia • Vacinação • Banho &amp; Tosa com Táxi PET • Pet Shop</p>
        </div>
      </div>
    </footer>
  );
}

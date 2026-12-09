import React from 'react';
import { MapPin, Phone, MessageCircle, Clock, ExternalLink } from 'lucide-react';
import { CLINIC_CONFIG } from '@/data/clinicData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { ClubeDoCaoLogoBadge } from '@/components/ui/ClubeDoCaoBrand';
import { FacebookIcon, InstagramIcon } from '@/components/ui/SocialIcons';

export function Footer() {
  return (
    <footer className="bg-[#051238] text-white border-t border-white/10">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/12">
          {/* Coluna 1: Identidade */}
          <div className="md:col-span-5 space-y-4">
            <div className="flex items-center gap-3.5">
              <ClubeDoCaoLogoBadge className="w-14 h-14 ring-2 ring-[#EC3B84]/60 rounded-2xl shrink-0" />
              <div>
                <span className="font-display font-extrabold text-2xl text-white block leading-none">
                  CLUBE <span className="text-[#FF4F96]">DO CÃO</span>
                </span>
                <span className="text-xs text-[#9DCAFF] font-medium block mt-1">
                  {CLINIC_CONFIG.brandSubtitle}
                </span>
              </div>
            </div>
            <p className="text-sm text-white/75 max-w-sm leading-relaxed">
              Clínica veterinária e pet shop no Centro de{' '}
              <strong className="text-white">Araguari — MG</strong>. Consultas, vacinação, exames,
              banho e tosa carinhoso e linha completa de rações e acessórios.
            </p>
            <div className="flex items-center gap-3 pt-1">
              <a
                href={CLINIC_CONFIG.instagramUrl}
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Instagram Clube do Cão"
                className="w-10 h-10 rounded-xl bg-white/10 hover:bg-[#EC3B84] flex items-center justify-center transition-colors"
              >
                <InstagramIcon className="w-5 h-5" />
              </a>
              <a
                href={CLINIC_CONFIG.facebookUrl}
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Facebook Clube do Cão"
                className="w-10 h-10 rounded-xl bg-white/10 hover:bg-[#256EE8] flex items-center justify-center transition-colors"
              >
                <FacebookIcon className="w-5 h-5" />
              </a>
            </div>
          </div>

          {/* Coluna 2: Navegação */}
          <div className="md:col-span-3 space-y-3 text-sm">
            <h4 className="font-mono text-xs font-bold uppercase tracking-widest text-[#FF4F96]">
              Navegação
            </h4>
            <ul className="space-y-2.5 text-white/80">
              <li>
                <a href="#inicio" className="hover:text-white transition-colors">
                  Início
                </a>
              </li>
              <li>
                <a href="#servicos" className="hover:text-white transition-colors">
                  Serviços &amp; Especialidades
                </a>
              </li>
              <li>
                <a href="#catalogo" className="hover:text-white transition-colors">
                  Guia de Serviços &amp; Pet Shop
                </a>
              </li>
              <li>
                <a href="#estrutura" className="hover:text-white transition-colors">
                  Nossa Estrutura
                </a>
              </li>
              <li>
                <a href="#sobre" className="hover:text-white transition-colors">
                  Sobre &amp; Redes Sociais
                </a>
              </li>
              <li>
                <a href="#contato" className="hover:text-white transition-colors">
                  Agendamento &amp; Contato
                </a>
              </li>
            </ul>
          </div>

          {/* Coluna 3: Canais Diretos */}
          <div className="md:col-span-4 space-y-3 text-sm">
            <h4 className="font-mono text-xs font-bold uppercase tracking-widest text-[#22B8CF]">
              Contato &amp; Localização
            </h4>
            <ul className="space-y-3 text-white/85">
              <li className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-[#EC3B84] shrink-0 mt-1" />
                <div>
                  <span className="block">{CLINIC_CONFIG.addressFull}</span>
                  <a
                    href={CLINIC_CONFIG.mapsQueryUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-1 text-xs text-[#9DCAFF] hover:underline mt-0.5"
                  >
                    Abrir no Google Maps
                    <ExternalLink className="w-3 h-3" />
                  </a>
                </div>
              </li>
              <li className="flex items-start gap-2.5">
                <Clock className="w-4 h-4 text-[#256EE8] shrink-0 mt-0.5" />
                <div>
                  <span className="block">{CLINIC_CONFIG.openingHoursWeek}</span>
                  <span className="block">{CLINIC_CONFIG.openingHoursSat}</span>
                </div>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[#256EE8] shrink-0" />
                <a
                  href={CLINIC_CONFIG.phoneHref}
                  className="font-semibold text-white hover:text-[#9DCAFF] transition-colors"
                >
                  Fixo: {CLINIC_CONFIG.phoneDisplay}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <MessageCircle className="w-4 h-4 text-emerald-400 shrink-0" />
                <a
                  href={buildGeneralWhatsAppUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-white hover:text-emerald-300 transition-colors"
                >
                  WhatsApp: {CLINIC_CONFIG.whatsappDisplay}
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
          <p>
            &copy; {new Date().getFullYear()} {CLINIC_CONFIG.brandName} —{' '}
            {CLINIC_CONFIG.brandSubtitle}. Todos os direitos reservados.
          </p>
          <p className="font-mono text-[11px]">Araguari — MG • Rua Uberaba, 305</p>
        </div>
      </div>
    </footer>
  );
}

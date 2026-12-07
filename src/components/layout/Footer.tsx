import React from 'react';
import { MapPin, Phone, MessageCircle, Clock, ExternalLink } from 'lucide-react';
import { LAB_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { AnimalLabLogoCircle } from '@/components/ui/AnimalLabBrand';
import { InstagramIcon } from '@/components/ui/InstagramIcon';

export function Footer() {
  return (
    <footer className="bg-[#050E36] text-white border-t border-white/10">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/12">
          {/* Coluna 1: Identidade Animal Lab */}
          <div className="md:col-span-5 space-y-4">
            <div className="flex items-center gap-3.5">
              <AnimalLabLogoCircle className="w-15 h-15 ring-2 ring-[#0B8DF5]/50" />
              <div>
                <span className="font-serif italic font-bold text-2xl text-white block leading-none">
                  {LAB_CONFIG.brandName}
                </span>
                <span className="text-xs text-[#7CC4FF] font-medium block mt-1">
                  {LAB_CONFIG.brandSubtitle}
                </span>
              </div>
            </div>
            <p className="text-sm text-white/75 max-w-sm leading-relaxed">
              Laboratório de análises clínicas e centro de diagnóstico por imagem veterinário em{' '}
              <strong className="text-white">Araguari — MG</strong>. Precisão técnica, manejo
              acolhedor e laudos ágeis para o cuidado de quem faz parte da sua família.
            </p>
            <div className="flex flex-wrap items-center gap-2 pt-1">
              {LAB_CONFIG.accreditedPlans.map((plan) => (
                <span
                  key={plan}
                  className="px-2.5 py-1 rounded-full text-[11px] font-mono bg-white/8 text-[#9CD3FF] border border-white/10"
                >
                  {plan}
                </span>
              ))}
            </div>
          </div>

          {/* Coluna 2: Navegação Rápida */}
          <div className="md:col-span-3 space-y-3 text-sm">
            <h4 className="font-mono text-xs font-bold uppercase tracking-widest text-[#0B8DF5]">
              Navegação
            </h4>
            <ul className="space-y-2.5 text-white/80">
              <li>
                <a href="#inicio" className="hover:text-white transition-colors">
                  Início
                </a>
              </li>
              <li>
                <a href="#diagnosticos" className="hover:text-white transition-colors">
                  Especialidades Diagnósticas
                </a>
              </li>
              <li>
                <a href="#estrutura" className="hover:text-white transition-colors">
                  Nossa Estrutura em Araguari
                </a>
              </li>
              <li>
                <a href="#guia-exames" className="hover:text-white transition-colors">
                  Guia de Exames &amp; Preparos
                </a>
              </li>
              <li>
                <a href="#avaliacoes" className="hover:text-white transition-colors">
                  Avaliações &amp; Instagram
                </a>
              </li>
              <li>
                <a href="#contato" className="hover:text-white transition-colors">
                  Agendar Exame
                </a>
              </li>
            </ul>
          </div>

          {/* Coluna 3: Canais Diretos e Localização */}
          <div className="md:col-span-4 space-y-3 text-sm">
            <h4 className="font-mono text-xs font-bold uppercase tracking-widest text-[#0B8DF5]">
              Contato &amp; Localização
            </h4>
            <ul className="space-y-3 text-white/85">
              <li className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-[#0B8DF5] shrink-0 mt-1" />
                <div>
                  <span className="block">{LAB_CONFIG.addressFull}</span>
                  <a
                    href={LAB_CONFIG.mapsUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-1 text-xs text-[#7CC4FF] hover:underline mt-0.5"
                  >
                    Abrir no Google Maps
                    <ExternalLink className="w-3 h-3" />
                  </a>
                </div>
              </li>
              <li className="flex items-start gap-2.5">
                <Clock className="w-4 h-4 text-[#0B8DF5] shrink-0 mt-0.5" />
                <div>
                  <span className="block">{LAB_CONFIG.openingHours}</span>
                  <span className="block text-xs text-white/60">{LAB_CONFIG.weekendNote}</span>
                </div>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[#0B8DF5] shrink-0" />
                <a
                  href={LAB_CONFIG.phoneHref}
                  className="font-semibold text-white hover:text-[#7CC4FF] transition-colors"
                >
                  Fixo: {LAB_CONFIG.phoneDisplay}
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
                  WhatsApp: {LAB_CONFIG.whatsappDisplay}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <InstagramIcon className="w-4 h-4 text-[#7CC4FF] shrink-0" />
                <a
                  href={LAB_CONFIG.instagramUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-white hover:text-[#7CC4FF] transition-colors"
                >
                  {LAB_CONFIG.instagramHandle}
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
          <p>
            &copy; {new Date().getFullYear()} {LAB_CONFIG.brandName} — {LAB_CONFIG.brandSubtitle}.
            Todos os direitos reservados.
          </p>
          <p className="font-mono text-[11px]">
            Araguari/MG • Análises Clínicas • Raio-X Veterinário • Diagnóstico por Imagem
          </p>
        </div>
      </div>
    </footer>
  );
}

'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { Award, ShieldCheck, Stethoscope, CheckCircle2, MessageCircle } from 'lucide-react';
import { AUTHORITY_PILLARS, CLINIC_CONFIG } from '@/data/mockData';
import { buildGeneralWhatsAppUrl } from '@/utils/validation';
import { Button } from '@/components/ui/Button';

export function AuthoritySection() {
  return (
    <section
      id="corpo-clinico"
      className="py-24 bg-[#EFECE6] text-[#1B2A4A] border-t border-[#1B2A4A]/10 overflow-hidden"
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
          {/* Coluna Esquerda: Foto Oficial com Moldura Deslocada em Gradiente + 2 Crachás Flutuantes */}
          <motion.div
            initial={{ opacity: 0, x: -24 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.55 }}
            className="lg:col-span-5 relative mx-auto max-w-md lg:max-w-none w-full"
          >
            {/* Moldura deslocada em gradiente Verde-Oliva para Azul-Marinho */}
            <div className="absolute -inset-3 rounded-3xl bg-gradient-to-tr from-[#3B5339] via-[#2C4438] to-[#1B2A4A] rotate-2 opacity-85" />

            <div className="relative rounded-2xl overflow-hidden border-2 border-[#F9F8F6] shadow-2xl aspect-[4/5] bg-[#1B2A4A]">
              <img
                src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=85"
                alt="Dra. Helena Vasconcelos — Diretora Clínica da VetDoc"
                loading="lazy"
                className="w-full h-full object-cover object-top"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-[#111B30]/90 via-transparent to-transparent flex items-end p-6">
                <div className="text-[#F9F8F6]">
                  <span className="font-mono text-[11px] uppercase tracking-widest text-[#D4A373] block">
                    DIRETORIA CLÍNICA &amp; CIRÚRGICA
                  </span>
                  <h3 className="font-serif text-2xl font-bold mt-0.5">
                    Dra. Helena Vasconcelos &amp; Dr. Arthur Mello
                  </h3>
                  <p className="text-xs text-[#F9F8F6]/80 mt-1">
                    FMVZ-USP • Residência em Clínica e Cirurgia de Pequenos Animais
                  </p>
                </div>
              </div>
            </div>

            {/* Crachá Flutuante 1 (Superior Esquerdo) */}
            <div className="absolute -top-5 -left-3 sm:-left-6 z-20 rounded-2xl bg-[#1B2A4A] text-[#F9F8F6] px-4 py-3 shadow-xl border border-white/15 flex items-center gap-3">
              <div className="w-9 h-9 rounded-xl bg-[#3B5339] flex items-center justify-center text-[#D4A373]">
                <Award className="w-5 h-5" />
              </div>
              <div>
                <span className="block text-xs font-bold leading-tight">
                  Certificação Fear Free®
                </span>
                <span className="text-[11px] text-[#D7E3D5]">Manejo sem medo ou força</span>
              </div>
            </div>

            {/* Crachá Flutuante 2 (Inferior Direito) */}
            <div className="absolute -bottom-5 -right-3 sm:-right-6 z-20 rounded-2xl bg-[#F9F8F6] text-[#1B2A4A] px-4 py-3 shadow-xl border border-[#1B2A4A]/15 flex items-center gap-3">
              <div className="w-9 h-9 rounded-xl bg-[#3B5339]/15 flex items-center justify-center text-[#3B5339]">
                <ShieldCheck className="w-5 h-5" />
              </div>
              <div>
                <span className="block text-xs font-bold leading-tight">
                  {CLINIC_CONFIG.crmvHospital}
                </span>
                <span className="text-[11px] text-[#1B2A4A]/70">
                  Portas abertas para visitação
                </span>
              </div>
            </div>
          </motion.div>

          {/* Coluna Direita: Copy de Autoridade + Grid 2x2 com os 4 Pilares */}
          <motion.div
            initial={{ opacity: 0, x: 24 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.55 }}
            className="lg:col-span-7 space-y-6"
          >
            <div className="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-[#3B5339] font-semibold">
              <Stethoscope className="w-4 h-4" />
              <span>03 / QUEM ASSINA O CUIDADO DO SEU ANIMAL</span>
            </div>

            <h2 className="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1B2A4A] leading-tight">
              Médicos com nome, sobrenome,{' '}
              <span className="italic font-normal text-[#3B5339]">
                CRMV ativo e escuta verdadeira.
              </span>
            </h2>

            <blockquote className="border-l-4 border-[#3B5339] pl-5 py-1 font-serif italic text-lg sm:text-xl text-[#1B2A4A]/90">
              &ldquo;Criamos a VetDoc porque não concordávamos com o modelo de clínicas frias onde o
              tutor entrega o pet na porta e não sabe quem está aplicando a anestesia ou como são
              os boxes de internação. Reduzir o medo do animal é parte essencial do rigor
              diagnóstico.&rdquo;
            </blockquote>

            <p className="text-sm sm:text-base text-[#1B2A4A]/80 leading-relaxed">
              Cada paciente tem um médico clínico de referência que acompanha sua curva de peso,
              exames preventivos e histórico ao longo dos anos, trabalhando lado a lado com nossa
              equipe de cardiologia, ortopedia, nefrologia, medicina felina e intensivismo 24h.
            </p>

            {/* Grid 2x2 com os 4 Pilares */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
              {AUTHORITY_PILLARS.map((pillar) => (
                <div
                  key={pillar.title}
                  className="rounded-2xl bg-[#F9F8F6] border border-[#1B2A4A]/12 p-5 space-y-2 shadow-sm"
                >
                  <div className="flex items-center gap-2 text-[#3B5339]">
                    <CheckCircle2 className="w-4 h-4 shrink-0" />
                    <h3 className="font-serif text-lg font-bold text-[#1B2A4A]">{pillar.title}</h3>
                  </div>
                  <p className="text-xs sm:text-sm text-[#1B2A4A]/75 leading-relaxed">
                    {pillar.description}
                  </p>
                </div>
              ))}
            </div>

            <div className="pt-3 flex flex-wrap items-center gap-4">
              <Button
                variant="gold"
                size="lg"
                href={buildGeneralWhatsAppUrl(
                  'Olá! Gostaria de agendar uma consulta com a equipe clínica da Dra. Helena / Dr. Arthur na VetDoc.'
                )}
                target="_blank"
                rel="noopener noreferrer"
              >
                <MessageCircle className="w-5 h-5" />
                <span>Agendar com nosso Corpo Clínico</span>
              </Button>
              <span className="text-xs text-[#1B2A4A]/70 font-medium">
                Estacionamento próprio no local • Rua Groenlândia, 840
              </span>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  );
}

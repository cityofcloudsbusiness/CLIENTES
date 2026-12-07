'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { ShieldAlert, Sparkles, HeartHandshake, MessageCircle, Clock, CheckCircle2 } from 'lucide-react';
import { EXCLUSIVE_WINGS_DATA } from '@/data/mockData';
import { buildWingReservationWhatsAppUrl, buildEmergencyWhatsAppUrl } from '@/utils/validation';
import { Button } from '@/components/ui/Button';

const EXCLUSIVE_BENEFITS = [
  {
    icon: ShieldAlert,
    title: 'Zero Cruzamento Cães & Gatos',
    description:
      'Entradas, salas de espera, consultórios e alas de internação fisicamente separados para eliminar o cortisol e o medo.',
  },
  {
    icon: Clock,
    title: 'Hora Marcada Sem Sala Cheia',
    description:
      'Limitamos o número de pacientes por faixa de horário para que seu pet seja recebido com calma e pontualidade.',
  },
  {
    icon: HeartHandshake,
    title: 'Estabilização Pronta Antes de Você Chegar',
    description:
      'Em emergências 24h, um clique no WhatsApp aciona nosso plantonista para aguardar seu carro na porta com maca e oxigênio.',
  },
];

export function TerritoryExpansionSection() {
  return (
    <section
      id="alas-exclusivas"
      className="relative py-24 bg-[#1B2A4A] text-[#F9F8F6] overflow-hidden"
    >
      {/* Luzes sutis */}
      <div className="absolute -top-32 right-10 w-96 h-96 rounded-full bg-[#3B5339]/30 blur-[120px] pointer-events-none" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Cabeçalho Assimétrico */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-14">
          <div className="lg:col-span-7 space-y-3">
            <span className="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-[#D7E3D5]">
              <Sparkles className="w-3.5 h-3.5 text-[#D4A373]" />
              01 / GESTÃO DE FLUXO &amp; PLANTÃO 24H EM TEMPO REAL
            </span>
            <h2 className="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-white">
              Hospital de baixa densidade:{' '}
              <span className="italic font-normal text-[#D4A373]">
                alas reservadas para zero estresse.
              </span>
            </h2>
          </div>
          <div className="lg:col-span-5">
            <p className="text-sm sm:text-base text-[#F9F8F6]/80 leading-relaxed">
              Animais com medo apresentam taquicardia e alteração de pressão arterial que prejudicam
              o diagnóstico. Por isso trabalhamos com vagas controladas por ala e acionamento
              antecipado de emergência.
            </p>
          </div>
        </div>

        {/* 3 Cards de Benefícios de Exclusividade */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
          {EXCLUSIVE_BENEFITS.map((benefit, index) => {
            const Icon = benefit.icon;
            return (
              <motion.div
                key={benefit.title}
                initial={{ opacity: 0, y: 18 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.4, delay: index * 0.1 }}
                className="rounded-2xl bg-[#111B30]/75 border border-white/12 p-6 space-y-3"
              >
                <div className="w-11 h-11 rounded-xl bg-[#3B5339] border border-white/20 flex items-center justify-center text-[#F9F8F6]">
                  <Icon className="w-5 h-5" />
                </div>
                <h3 className="font-serif text-xl font-bold text-white">{benefit.title}</h3>
                <p className="text-sm text-[#F9F8F6]/75 leading-relaxed">{benefit.description}</p>
              </motion.div>
            );
          })}
        </div>

        {/* Vitrine de Alas Exclusivas & Disponibilidade em Tempo Real */}
        <div className="space-y-4">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-white/15">
            <span className="font-mono text-xs uppercase tracking-wider text-[#D7E3D5]">
              Disponibilidade de Alas &amp; Boxes Hoje
            </span>
            <span className="text-xs text-[#F9F8F6]/70">
              Clique em &ldquo;Reservar Ala / Acionar Equipe&rdquo; para atendimento prioritário
            </span>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-2">
            {EXCLUSIVE_WINGS_DATA.map((wing, idx) => {
              const isEmergency = wing.status === 'Atendimento Diário';
              const isLastSlots = wing.status === 'Últimos Horários Hoje';

              return (
                <motion.div
                  key={wing.id}
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.45, delay: idx * 0.1 }}
                  className={`rounded-2xl p-6 flex flex-col justify-between border transition-all ${
                    isEmergency
                      ? 'bg-gradient-to-b from-[#231922] to-[#111B30] border-[#C2593F]/50 shadow-xl'
                      : 'bg-white/[0.06] backdrop-blur-xl border-white/15'
                  }`}
                >
                  <div>
                    <div className="flex items-center justify-between gap-2 mb-4">
                      <span className="font-mono text-[11px] uppercase tracking-widest text-[#D7E3D5] bg-white/10 px-2.5 py-1 rounded">
                        {wing.wingCode}
                      </span>
                      <span
                        className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ${
                          isEmergency
                            ? 'bg-[#C2593F] text-white'
                            : isLastSlots
                            ? 'bg-[#D4A373]/25 text-[#D4A373] border border-[#D4A373]/40'
                            : 'bg-[#3B5339] text-[#F9F8F6] border border-[#88B384]/40'
                        }`}
                      >
                        <span className="w-1.5 h-1.5 rounded-full bg-current animate-pulse" />
                        {wing.status}
                      </span>
                    </div>

                    <h3 className="font-serif text-xl font-bold text-white mb-2 leading-snug">
                      {wing.name}
                    </h3>

                    <p className="text-xs text-[#F9F8F6]/75 leading-relaxed mb-5">
                      {wing.environmentSpec}
                    </p>

                    <div className="space-y-2.5 py-4 border-y border-white/10 text-xs mb-6">
                      <div className="flex items-center justify-between">
                        <span className="text-white/65">Tempo de Espera:</span>
                        <strong className="text-white">{wing.waitTime}</strong>
                      </div>
                      <div className="flex items-center justify-between">
                        <span className="text-white/65">Horários / Boxes Livres Agora:</span>
                        <strong className="text-[#D4A373] font-mono">
                          {wing.slotsAvailable} disponíveis
                        </strong>
                      </div>
                      <div className="flex items-center gap-1.5 text-[#D7E3D5] pt-1">
                        <CheckCircle2 className="w-3.5 h-3.5 text-[#88B384] shrink-0" />
                        <span>{wing.highlight}</span>
                      </div>
                    </div>
                  </div>

                  <Button
                    variant={isEmergency ? 'urgent' : 'gold'}
                    fullWidth
                    href={
                      isEmergency
                        ? buildEmergencyWhatsAppUrl()
                        : buildWingReservationWhatsAppUrl(wing)
                    }
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    <MessageCircle className="w-4 h-4" />
                    <span>
                      {isEmergency ? 'Avisar Chegada no Plantão 24h' : 'Reservar Esta Ala Agora'}
                    </span>
                  </Button>
                </motion.div>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
}

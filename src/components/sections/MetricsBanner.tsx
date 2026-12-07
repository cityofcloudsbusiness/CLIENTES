'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { Clock, HeartPulse, ShieldCheck, Stethoscope } from 'lucide-react';
import { METRICS_DATA } from '@/data/mockData';
import { MetricItem } from '@/types';

const ICON_MAP: Record<MetricItem['iconName'], React.ComponentType<{ className?: string }>> = {
  Clock,
  HeartPulse,
  ShieldCheck,
  Stethoscope,
};

export function MetricsBanner() {
  return (
    <section className="relative bg-[#111B30] text-[#F9F8F6] py-16 border-y border-white/10 overflow-hidden">
      {/* Glows difusos acolhedores */}
      <div className="absolute top-0 left-1/4 w-80 h-80 rounded-full bg-[#3B5339]/25 blur-[100px] pointer-events-none" />
      <div className="absolute bottom-0 right-1/4 w-80 h-80 rounded-full bg-[#D4A373]/15 blur-[100px] pointer-events-none" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {METRICS_DATA.map((item, idx) => {
            const IconComponent = ICON_MAP[item.iconName];
            return (
              <motion.div
                key={item.id}
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.45, delay: idx * 0.08 }}
                className="rounded-2xl bg-white/[0.04] backdrop-blur-xl border border-white/12 p-6 flex flex-col justify-between hover:border-[#88B384]/40 transition-colors"
              >
                <div>
                  <div className="flex items-center justify-between gap-2 mb-4">
                    <div className="w-10 h-10 rounded-xl bg-[#3B5339]/60 border border-white/15 flex items-center justify-center text-[#D7E3D5]">
                      <IconComponent className="w-5 h-5" />
                    </div>
                    <span className="px-2.5 py-1 rounded-full bg-[#3B5339]/40 border border-[#88B384]/30 text-[11px] font-mono text-[#D7E3D5]">
                      {item.badge}
                    </span>
                  </div>

                  <div className="flex items-baseline gap-1.5 mb-2">
                    <span className="font-serif text-4xl font-bold text-[#D4A373]">
                      {item.value}
                    </span>
                    <span className="font-mono text-sm uppercase tracking-wider text-[#9BC497]">
                      {item.unit}
                    </span>
                  </div>

                  <h3 className="text-base font-bold text-white mb-1.5">{item.label}</h3>
                  <p className="text-xs text-[#F9F8F6]/70 leading-relaxed">{item.description}</p>
                </div>
              </motion.div>
            );
          })}
        </div>
      </div>
    </section>
  );
}

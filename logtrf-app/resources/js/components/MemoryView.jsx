import React from 'react';
import { motion } from 'framer-motion';
import {
    Play,
    CheckCircle2,
    AlertTriangle,
    Sparkles,
    Gift,
    Calendar,
    Clock,
} from 'lucide-react';
import { ScenarioScene } from './AnimatedScenes';

/**
 * Glowing Speedometer Arc Gauge inspired directly by Reference Image #2
 */
function SpeedGauge({ value, label, color, glowColor, showAlerts = false }) {
    const clamped = Math.min(100, Math.max(0, value > 0 ? Math.min(100, 28 + value * 22) : 6));
    const radius = 36;
    const circumference = Math.PI * radius; // semicircle
    const dashOffset = circumference - (clamped / 100) * circumference;

    return (
        <div className="relative flex flex-col items-center justify-center py-1">
            {showAlerts && value > 0 && (
                <>
                    <AlertTriangle className="absolute left-2 top-3 h-4 w-4 text-amber-400 fill-amber-400/20 animate-pulse" />
                    <Sparkles className="absolute right-2 top-4 h-4 w-4 text-amber-300" />
                </>
            )}
            <div className="relative h-20 w-28 flex items-end justify-center">
                <svg viewBox="0 0 100 62" className="h-full w-full overflow-visible">
                    <path
                        d="M 12 52 A 38 38 0 0 1 88 52"
                        fill="none"
                        stroke="rgba(255,255,255,0.12)"
                        strokeWidth="8"
                        strokeLinecap="round"
                    />
                    <path
                        d="M 12 52 A 38 38 0 0 1 88 52"
                        fill="none"
                        stroke={color}
                        strokeWidth="8"
                        strokeLinecap="round"
                        strokeDasharray={circumference}
                        strokeDashoffset={dashOffset}
                        style={{ filter: `drop-shadow(0 0 8px ${glowColor})` }}
                    />
                </svg>
                <span className="absolute bottom-1 text-3xl font-black text-white drop-shadow">
                    {value}
                </span>
            </div>
            <span className="mt-1 text-[11px] font-black uppercase tracking-wider text-slate-300">
                {label}
            </span>
        </div>
    );
}

const MISSION_STYLES = [
    {
        wrapper: 'from-[#D90B17] via-[#B4040E] to-[#7D020A] border-amber-300/80',
        badge: 'bg-black/40 text-amber-300',
        btnClass: 'btn-tactile-red text-white',
        btnText: 'BORA JOGAR! 🎮',
        icon: '🚨',
    },
    {
        wrapper: 'from-[#F59E0B] via-[#D97706] to-[#B45309] border-yellow-200/80',
        badge: 'bg-black/35 text-yellow-200',
        btnClass: 'btn-tactile-orange text-white',
        btnText: 'ACEITAR QUEST! 🚀',
        icon: '⛰️',
    },
    {
        wrapper: 'from-[#0EA5E9] via-[#0284C7] to-[#0369A1] border-sky-200/80',
        badge: 'bg-black/35 text-sky-100',
        btnClass: 'btn-tactile-gold text-[#1E1E1E]',
        btnText: 'INICIAR DESAFIO! 🏁',
        icon: '🌧️',
    },
];

export function MemoryView({ memoryData, onStartReview, onGoToMap }) {
    const dueItems = memoryData?.due_items || [];
    const upcomingItems = memoryData?.upcoming_items || [];

    return (
        <div className="space-y-5 pb-28">
            {/* TOP PANEL: REVISÃO DA ESTRADA (1d · 7d · 30d) WITH 3 GLOWING SPEEDOMETERS */}
            <section className="game-panel rounded-3xl p-4 sm:p-5">
                <div className="flex items-center justify-between gap-2 mb-3">
                    <h2 className="text-xs sm:text-sm font-black uppercase tracking-wider text-white flex items-center gap-2">
                        <span className="h-2.5 w-2.5 rounded-full bg-[#F40009] shadow-[0_0_8px_#F40009]" />
                        REVISÃO DA ESTRADA (1d · 7d · 30d)
                    </h2>
                    <span className="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold text-slate-300">
                        Repetição Espaçada
                    </span>
                </div>

                <div className="grid grid-cols-3 gap-2 sm:gap-4 rounded-2xl bg-[#0A1424]/70 p-3 border border-white/5">
                    <SpeedGauge
                        value={memoryData?.due_count ?? 0}
                        label="PARA HOJE"
                        color="#FF2E38"
                        glowColor="rgba(255,46,56,0.7)"
                        showAlerts
                    />
                    <SpeedGauge
                        value={memoryData?.upcoming_count ?? 0}
                        label="AGENDADOS"
                        color="#F59E0B"
                        glowColor="rgba(245,158,11,0.6)"
                    />
                    <SpeedGauge
                        value={memoryData?.mastered_count ?? 0}
                        label="RETIDOS"
                        color="#10B981"
                        glowColor="rgba(16,185,129,0.65)"
                    />
                </div>
            </section>

            {/* MISSÕES DE REVISÃO DISPONÍVEIS AGORA */}
            <section className="space-y-3.5">
                <div className="flex items-center justify-between px-1">
                    <h3 className="text-xs sm:text-sm font-black uppercase tracking-wider text-white flex items-center gap-1.5">
                        📍 MISSÕES DE REVISÃO DISPONÍVEIS AGORA:
                    </h3>
                    <span className="text-[11px] font-bold text-amber-300">
                        {dueItems.length} ativa(s)
                    </span>
                </div>

                {dueItems.length === 0 ? (
                    <div className="game-panel rounded-3xl p-8 text-center">
                        <CheckCircle2 className="mx-auto h-12 w-12 text-emerald-400" />
                        <h4 className="mt-3 text-lg font-black text-white">
                            Estrada 100% Revisada!
                        </h4>
                        <p className="mt-1 text-xs text-slate-300 max-w-sm mx-auto">
                            Todas as suas revisões de 1, 7 e 30 dias estão em dia. Volte ao Mapa para avançar de fase!
                        </p>
                        {onGoToMap && (
                            <button
                                type="button"
                                onClick={onGoToMap}
                                className="btn-tactile-gold mt-4 min-h-[46px] rounded-2xl px-6 text-xs font-black uppercase text-[#1E1E1E] cursor-pointer"
                            >
                                VOLTAR AO MAPA 🚚
                            </button>
                        )}
                    </div>
                ) : (
                    /* Responsive: 1 column on mobile, clean wide cards or 2-col on large desktop */
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        {dueItems.map((item, idx) => {
                            const style = MISSION_STYLES[idx % MISSION_STYLES.length];
                            const xp = item.challenge?.xp_reward ? item.challenge.xp_reward * 3 : 150;

                            return (
                                <motion.div
                                    key={item.id}
                                    initial={{ opacity: 0, y: 12 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    transition={{ delay: idx * 0.06 }}
                                    className={`relative overflow-hidden rounded-3xl border-2 bg-gradient-to-br p-3.5 sm:p-4 shadow-xl ${style.wrapper}`}
                                >
                                    {/* Decorative golden sparkle corner */}
                                    <Sparkles className="pointer-events-none absolute right-3 top-2.5 h-5 w-5 text-yellow-200/70" />

                                    <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                                        {/* Illustrated Scene Thumbnail (Left) */}
                                        <div className="w-full sm:w-36 shrink-0 overflow-hidden rounded-2xl border-2 border-white/60 shadow-md bg-[#111827]">
                                            <ScenarioScene
                                                sceneKey={item.challenge?.media_url || 'bitrem_rain'}
                                                compact
                                            />
                                        </div>

                                        {/* Mission Title, Tags, XP Coin & Tactile Button (Right) */}
                                        <div className="flex-1 min-w-0 flex flex-col justify-between gap-2.5">
                                            <div>
                                                <h4 className="text-sm sm:text-base font-black uppercase tracking-tight text-white drop-shadow-sm leading-tight">
                                                    {style.icon} MISSÃO {idx + 1}: {item.challenge?.title}
                                                </h4>
                                                <p className="mt-1 text-xs font-bold text-white/90">
                                                    {item.challenge?.safety_track?.name} · {item.stage_label}
                                                </p>

                                                {item.hesitation_flagged && (
                                                    <span className={`mt-1.5 inline-flex items-center gap-1 rounded-lg px-2 py-0.5 text-[10px] font-black uppercase ${style.badge}`}>
                                                        <AlertTriangle className="h-3 w-3" />
                                                        Reforço por Hesitação
                                                    </span>
                                                )}
                                            </div>

                                            <div className="flex flex-wrap items-center justify-between gap-2 pt-1">
                                                <div className="inline-flex items-center gap-1.5 rounded-xl bg-black/30 px-3 py-1.5 text-sm font-black text-amber-300 border border-amber-300/30">
                                                    +{xp} XP
                                                    <span className="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-[10px] text-[#1E1E1E]">
                                                        ★
                                                    </span>
                                                </div>

                                                <button
                                                    type="button"
                                                    onClick={() => onStartReview(item.challenge, item.stage)}
                                                    className={`min-h-[46px] rounded-xl px-4 text-xs font-black uppercase tracking-wide flex items-center justify-center gap-1.5 cursor-pointer ${style.btnClass}`}
                                                >
                                                    <Play className="h-3.5 w-3.5 fill-current" />
                                                    {style.btnText}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </motion.div>
                            );
                        })}
                    </div>
                )}
            </section>

            {/* BONUS BANNER (Exact cue from bottom of Reference Image #2!) */}
            {onGoToMap && (
                <button
                    type="button"
                    onClick={onGoToMap}
                    className="w-full rounded-2xl border-2 border-amber-400/70 bg-gradient-to-r from-[#253B5E] via-[#1C2F4C] to-[#253B5E] px-4 py-3 text-center shadow-lg hover:border-amber-300 transition flex items-center justify-center gap-2.5 cursor-pointer"
                >
                    <Gift className="h-5 w-5 text-amber-400 shrink-0" />
                    <span className="text-xs sm:text-sm font-black uppercase tracking-wide text-amber-300">
                        BÔNUS DO DIA: AVANCE NO MAPA DA ROTA PARA DOBRAR SEU XP!
                    </span>
                </button>
            )}

            {/* Upcoming Checkpoints */}
            {upcomingItems.length > 0 && (
                <section className="game-panel rounded-3xl p-4 space-y-2.5">
                    <h3 className="text-xs font-black uppercase tracking-wider text-slate-300 flex items-center gap-1.5">
                        <Calendar className="h-4 w-4 text-amber-400" />
                        Próximas Revisões Programadas (7 e 30 dias)
                    </h3>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        {upcomingItems.map((item) => (
                            <div
                                key={item.id}
                                className="flex items-center justify-between gap-2 rounded-2xl bg-[#0A1424]/75 px-3.5 py-2.5 text-xs border border-white/10"
                            >
                                <div className="min-w-0">
                                    <div className="font-bold text-white truncate">{item.challenge?.title}</div>
                                    <div className="text-[11px] text-amber-300">{item.stage_label}</div>
                                </div>
                                <span className="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400 shrink-0">
                                    <Clock className="h-3.5 w-3.5" />
                                    {new Date(item.next_review_at).toLocaleDateString('pt-BR')}
                                </span>
                            </div>
                        ))}
                    </div>
                </section>
            )}
        </div>
    );
}

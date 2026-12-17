import React from 'react';
import { motion } from 'framer-motion';
import {
    Flame,
    Fuel,
    Trophy,
    LogOut,
    RefreshCw,
    Sparkles,
    Shield,
    HelpCircle,
} from 'lucide-react';

export function PlayerHud({
    user,
    dueCount = 0,
    pendingOfflineCount = 0,
    onSyncOffline,
    onOpenTutorial,
    onLogout,
}) {
    const progress = user?.level_progress || {
        level: user?.level ?? 1,
        rank_title: user?.rank_title || 'Recruta da Prevenção',
        xp_total: user?.xp_total ?? 0,
        next_level_xp: 200,
        progress_percent: 0,
    };

    const roleShort = user?.job_role?.name || 'Motorista LOG TRF';
    const speechText =
        dueCount > 0
            ? `Bora rodar seguro, parceiro? ${dueCount} desafio(s) na rota hoje!`
            : 'Rota segura em dia! Continue avançando nas fases do mapa!';

    return (
        <header className="sticky top-0 z-30 bg-gradient-to-b from-[#172842] via-[#122138] to-[#0E1A2D] text-white shadow-xl border-b-2 border-[#F40009]">
            <div className="mx-auto max-w-6xl px-3.5 py-2.5">
                {/* TOP ROW: Character Portrait + XP Bar + Streak/Fuel + Crest Emblem */}
                <div className="flex items-center justify-between gap-3">
                    {/* Left: 3D Mascot Avatar + Name + Role + Gold XP Bar */}
                    <div className="flex items-center gap-3 min-w-0 flex-1">
                        <div className="relative h-14 w-14 sm:h-16 sm:w-16 shrink-0 rounded-2xl overflow-hidden bg-[#1D3252] ring-2 ring-amber-400/80 shadow-lg">
                            <img
                                src="/images/avatar-motorista.jpg"
                                alt={user.name}
                                className="h-full w-full object-cover"
                                onError={(e) => {
                                    e.currentTarget.style.display = 'none';
                                }}
                            />
                            <span className="absolute -bottom-0.5 -right-0.5 flex h-6 w-6 items-center justify-center rounded-tl-xl bg-gradient-to-br from-amber-300 to-amber-500 text-[11px] font-black text-[#1E1E1E] shadow">
                                {progress.level}
                            </span>
                        </div>

                        <div className="min-w-0 flex-1 max-w-xs">
                            <div className="flex items-center gap-2">
                                <span className="truncate text-sm sm:text-base font-black tracking-tight text-white">
                                    {user.name}
                                </span>
                            </div>

                            <div className="flex items-center gap-1.5 text-[11px] font-bold text-amber-300 truncate">
                                <Shield className="h-3.5 w-3.5 fill-amber-400/20 text-amber-400 shrink-0" />
                                <span className="truncate">
                                    {progress.rank_title} · {roleShort}
                                </span>
                            </div>

                            {/* Golden XP Progress Bar */}
                            <div className="mt-1.5 flex items-center gap-2">
                                <div className="relative h-4 flex-1 overflow-hidden rounded-full bg-[#091220] border border-amber-400/40 shadow-inner">
                                    <motion.div
                                        initial={{ width: 0 }}
                                        animate={{ width: `${progress.xp_total > 0 ? Math.max(8, progress.progress_percent) : 0}%` }}
                                        transition={{ type: 'spring', stiffness: 120, damping: 18 }}
                                        className="h-full rounded-full bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-200"
                                    />
                                    <span className="absolute inset-0 flex items-center justify-center text-[10px] font-black text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)]">
                                        {progress.xp_total} / {progress.next_level_xp} XP
                                    </span>
                                </div>
                                <span className="hidden sm:inline-flex items-center gap-0.5 rounded-full bg-gradient-to-r from-amber-400 to-yellow-300 px-2 py-0.5 text-[10px] font-black text-[#1E1E1E] shadow">
                                    <Sparkles className="h-3 w-3" />
                                    BÔNUS 2x
                                </span>
                            </div>
                        </div>
                    </div>

                    {/* Middle: Streak + Fuel/Energy (visible on md+ desktop & compact on mobile) */}
                    <div className="hidden md:flex items-center gap-4 border-x border-white/10 px-5">
                        <div className="flex items-center gap-2">
                            <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-500/20 border border-orange-400/30">
                                <Flame className="h-5 w-5 fill-orange-400 text-amber-300" />
                            </span>
                            <div>
                                <div className="text-xs font-black text-amber-300 leading-tight">
                                    {user.streak_days} DIAS DE OFENSIVA!
                                </div>
                                <div className="text-[10px] font-semibold text-slate-400">
                                    Constância segura
                                </div>
                            </div>
                        </div>

                        <div className="flex items-center gap-2">
                            <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-500/20 border border-sky-400/30">
                                <Fuel className="h-5 w-5 text-sky-300" />
                            </span>
                            <div>
                                <div className="text-xs font-black text-white leading-tight">
                                    ENERGIA: 5/5
                                </div>
                                <div className="text-[10px] font-semibold text-emerald-400">
                                    Tanque cheio
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Right: Official Crest Badge + Logout */}
                    <div className="flex items-center gap-2 shrink-0">
                        {pendingOfflineCount > 0 && (
                            <button
                                type="button"
                                onClick={onSyncOffline}
                                className="flex h-9 items-center gap-1 rounded-xl bg-amber-400 px-2.5 text-[11px] font-black text-[#1E1E1E] cursor-pointer"
                            >
                                <RefreshCw className="h-3.5 w-3.5" />
                                {pendingOfflineCount}
                            </button>
                        )}

                        <div className="hidden sm:flex items-center gap-2 rounded-2xl bg-[#0B1524] p-1 pr-2.5 border border-amber-400/30 shadow-inner">
                            <img
                                src="/images/badge-seguranca-em-jogo.jpg"
                                alt="Segurança em Jogo"
                                className="h-11 w-11 rounded-xl object-cover"
                                onError={(e) => {
                                    e.currentTarget.style.display = 'none';
                                }}
                            />
                            <div className="leading-tight">
                                <div className="text-[10px] font-black tracking-wider text-[#FF3B42]">
                                    LOG TRF
                                </div>
                                <div className="text-[11px] font-black text-white">
                                    SEGURANÇA
                                </div>
                                <div className="text-[9px] font-bold text-amber-300">
                                    EM JOGO ★
                                </div>
                            </div>
                        </div>

                        {onOpenTutorial && (
                            <button
                                type="button"
                                onClick={onOpenTutorial}
                                className="flex h-10 items-center gap-1.5 rounded-xl bg-amber-400/20 border border-amber-400/45 px-2.5 sm:px-3 text-xs font-black text-amber-300 hover:bg-amber-400 hover:text-[#1E1E1E] transition cursor-pointer"
                                title="Abrir tutorial guiado"
                            >
                                <HelpCircle className="h-4 w-4 shrink-0" />
                                <span className="hidden sm:inline">Tutorial</span>
                            </button>
                        )}

                        <button
                            type="button"
                            onClick={onLogout}
                            className="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-slate-200 hover:bg-[#F40009] hover:text-white transition cursor-pointer"
                            title="Sair / Trocar CTR"
                        >
                            <LogOut className="h-4 w-4" />
                        </button>
                    </div>
                </div>

                {/* SECOND ROW: Mascot Speech Bubble + Coins/Ranking Pill (Exact cue from Reference Image #2!) */}
                <div className="mt-2.5 flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-white/10">
                    <div className="flex items-center gap-2 min-w-0 flex-1">
                        <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F40009] ring-2 ring-white/70 text-sm shadow">
                            🚚
                        </div>
                        <div className="relative rounded-2xl rounded-tl-sm bg-white px-3.5 py-1.5 text-[11px] sm:text-xs font-extrabold text-[#1E1E1E] shadow-md truncate">
                            {speechText}
                        </div>
                    </div>

                    <div className="flex items-center gap-2 rounded-2xl bg-[#0A1424] px-3 py-1.5 border border-white/10 text-xs font-black shadow-inner shrink-0">
                        <span className="flex items-center gap-1 text-amber-300">
                            <span className="inline-flex h-4 w-4 items-center justify-center rounded-full bg-amber-400 text-[9px] text-[#1E1E1E]">
                                ★
                            </span>
                            {progress.xp_total}
                        </span>
                        <span className="text-white/20">|</span>
                        <span className="flex items-center gap-1 text-white">
                            <Trophy className="h-3.5 w-3.5 text-amber-400" />
                            #{user.unit_rank_position}
                            <span className="text-[10px] font-bold text-slate-400 hidden sm:inline">
                                {user.unit?.code || 'LOG TRF'}
                            </span>
                        </span>
                        <span className="md:hidden text-white/20">|</span>
                        <span className="md:hidden flex items-center gap-0.5 text-orange-400">
                            <Flame className="h-3.5 w-3.5 fill-orange-400" />
                            {user.streak_days}d
                        </span>
                    </div>
                </div>
            </div>
        </header>
    );
}

import React, { useState } from 'react';
import { motion } from 'framer-motion';
import {
    Trophy,
    Flame,
    Award,
    ShieldCheck,
    CheckCircle2,
    Target,
    Users,
    Building2,
    Globe,
} from 'lucide-react';

export function MissionsRankingView({ data, user, onChangeScope, scope }) {
    const [subTab, setSubTab] = useState('ranking'); // 'ranking' | 'missions' | 'badges'
    const missions = data?.missions || [];
    const badges = data?.badges || [];
    const ranking = data?.ranking || { entries: [], user_position: 1, total_competitors: 1 };
    const campaign = data?.campaigns?.[0];

    return (
        <div className="space-y-4 pb-28">
            {campaign && (
                <div className="rounded-3xl border-2 border-amber-300/60 bg-gradient-to-br from-[#E50914] via-[#B80008] to-[#7D0005] p-5 text-white shadow-xl">
                    <span className="inline-block rounded-full bg-black/30 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-amber-300">
                        Campanha Ativa · {campaign.theme}
                    </span>
                    <h2 className="mt-2 text-lg sm:text-xl font-black leading-snug">{campaign.name}</h2>
                    <p className="mt-1 text-xs text-red-100 leading-relaxed">{campaign.description}</p>
                </div>
            )}

            <div className="flex items-start gap-2.5 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-xs font-semibold text-emerald-200">
                <ShieldCheck className="h-4 w-4 text-emerald-400 shrink-0 mt-0.5" />
                <span>
                    {data?.hop_fair_play_rule ||
                        'Regra Crítica de Segurança (HOP): A pontuação nunca incentiva pressa; valoriza precisão, análise de risco e constância diária.'}
                </span>
            </div>

            <div className="grid grid-cols-3 gap-1.5 rounded-2xl bg-[#0A1424] p-1.5 border border-white/10">
                {[
                    { id: 'ranking', label: 'Ranking', icon: Trophy },
                    { id: 'missions', label: 'Missões', icon: Target },
                    { id: 'badges', label: 'Medalhas', icon: Award },
                ].map((tab) => {
                    const Icon = tab.icon;
                    return (
                        <button
                            key={tab.id}
                            type="button"
                            onClick={() => setSubTab(tab.id)}
                            className={`flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl text-xs font-black transition cursor-pointer ${
                                subTab === tab.id
                                    ? 'bg-gradient-to-b from-amber-400 to-amber-500 text-[#1E1E1E] shadow'
                                    : 'text-slate-300 hover:bg-white/10'
                            }`}
                        >
                            <Icon className="h-4 w-4" />
                            {tab.label}
                        </button>
                    );
                })}
            </div>

            {subTab === 'ranking' && (
                <section className="game-panel rounded-3xl p-4 sm:p-5 space-y-4">
                    <div className="flex items-center justify-between flex-wrap gap-2">
                        <div className="flex gap-1.5">
                            {[
                                { id: 'unit', label: 'Minha Unidade', icon: Building2 },
                                { id: 'role', label: 'Minha Função', icon: Users },
                                { id: 'general', label: 'Geral', icon: Globe },
                            ].map((s) => {
                                const Icon = s.icon;
                                return (
                                    <button
                                        key={s.id}
                                        type="button"
                                        onClick={() => onChangeScope(s.id)}
                                        className={`inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-extrabold transition cursor-pointer ${
                                            scope === s.id
                                                ? 'bg-[#F40009] text-white shadow'
                                                : 'bg-white/10 text-slate-300 hover:bg-white/20'
                                        }`}
                                    >
                                        <Icon className="h-3.5 w-3.5" />
                                        {s.label}
                                    </button>
                                );
                            })}
                        </div>
                        <span className="text-xs font-extrabold text-slate-300">
                            Sua posição: <strong className="text-amber-300">#{ranking.user_position}</strong> de {ranking.total_competitors}
                        </span>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        {ranking.entries.map((entry) => {
                            const isMe = entry.user_id === user.id;
                            const medalColors = {
                                1: 'bg-amber-400 text-zinc-950',
                                2: 'bg-slate-200 text-zinc-900',
                                3: 'bg-amber-700 text-white',
                            };

                            return (
                                <motion.div
                                    key={entry.user_id}
                                    initial={{ opacity: 0, y: 6 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    className={`flex items-center justify-between gap-3 rounded-2xl px-3.5 py-3 border ${
                                        isMe
                                            ? 'border-amber-400 bg-[#233B61] shadow-md'
                                            : 'border-white/10 bg-[#0B1628]/80'
                                    }`}
                                >
                                    <div className="flex items-center gap-3 min-w-0">
                                        <span
                                            className={`flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-xs font-black ${
                                                medalColors[entry.position] || 'bg-white/10 text-slate-200'
                                            }`}
                                        >
                                            {entry.position}º
                                        </span>
                                        <div className="min-w-0">
                                            <div className="text-sm font-black text-white truncate">
                                                {entry.name} {isMe && <span className="text-amber-300">(Você)</span>}
                                            </div>
                                            <div className="text-[11px] text-slate-400 truncate">
                                                {entry.role_name} · Nv.{entry.level}
                                            </div>
                                        </div>
                                    </div>
                                    <div className="text-right shrink-0">
                                        <div className="text-sm font-black text-amber-300">{entry.xp_total} XP</div>
                                        <div className="inline-flex items-center gap-0.5 text-[11px] font-bold text-orange-400">
                                            <Flame className="h-3 w-3 fill-orange-400" />
                                            {entry.streak_days}d
                                        </div>
                                    </div>
                                </motion.div>
                            );
                        })}
                    </div>
                </section>
            )}

            {subTab === 'missions' && (
                <section className="grid grid-cols-1 md:grid-cols-2 gap-3">
                    {missions.map((m) => (
                        <div
                            key={m.id}
                            className="game-panel rounded-3xl p-4 space-y-2.5"
                        >
                            <div className="flex items-start justify-between gap-2">
                                <div>
                                    <div className="flex items-center gap-1.5">
                                        {m.is_completed && (
                                            <CheckCircle2 className="h-4 w-4 text-emerald-400 shrink-0" />
                                        )}
                                        <h4 className="text-sm font-black text-white">{m.title}</h4>
                                    </div>
                                    <p className="mt-0.5 text-xs text-slate-300">{m.description}</p>
                                </div>
                                <span className="shrink-0 rounded-xl bg-amber-400/20 border border-amber-400/40 px-2.5 py-1 text-xs font-black text-amber-300">
                                    +{m.xp_reward} XP
                                </span>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="h-2.5 flex-1 overflow-hidden rounded-full bg-[#091220]">
                                    <div
                                        className={`h-full rounded-full ${
                                            m.is_completed ? 'bg-emerald-400' : 'bg-gradient-to-r from-[#F40009] to-amber-400'
                                        }`}
                                        style={{ width: `${m.progress_percent}%` }}
                                    />
                                </div>
                                <span className="text-xs font-black text-white">
                                    {m.progress_count}/{m.target_count}
                                </span>
                            </div>
                        </div>
                    ))}
                </section>
            )}

            {subTab === 'badges' && (
                <section className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    {badges.map((b) => (
                        <div
                            key={b.id}
                            className={`rounded-3xl p-4 border-2 text-center transition ${
                                b.earned
                                    ? 'game-panel border-amber-400/80'
                                    : 'bg-[#0A1424]/70 border-white/10 opacity-55 grayscale'
                            }`}
                        >
                            <div
                                className="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl text-white shadow-lg"
                                style={{ backgroundColor: b.color_hex || '#F40009' }}
                            >
                                <Award className="h-6 w-6" />
                            </div>
                            <h4 className="mt-2.5 text-xs font-black text-white">{b.name}</h4>
                            <p className="mt-1 text-[11px] text-slate-300 leading-snug">{b.description}</p>
                            <span className="mt-2 inline-block rounded-full bg-black/40 border border-amber-400/40 px-2.5 py-0.5 text-[10px] font-black text-amber-300">
                                {b.earned ? 'CONQUISTADA ★' : `+${b.xp_bonus} XP`}
                            </span>
                        </div>
                    ))}
                </section>
            )}
        </div>
    );
}

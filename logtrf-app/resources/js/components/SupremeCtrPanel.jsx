import React, { useEffect, useState } from 'react';
import { Crown, ShieldCheck, Truck, Search, CheckCircle2, UserCheck, UserMinus } from 'lucide-react';
import { api } from '../lib/api';

export function SupremeCtrPanel() {
    const [ctrs, setCtrs] = useState([]);
    const [summary, setSummary] = useState({ total: 0, supreme_count: 1, managers_count: 0, drivers_count: 0 });
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);
    const [updatingId, setUpdatingId] = useState(null);
    const [feedback, setFeedback] = useState('');

    const loadCtrs = async (q = search) => {
        setLoading(true);
        try {
            const res = await api.getSupremeCtrs(q);
            setCtrs(res.ctrs || []);
            setSummary(res.summary || summary);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadCtrs('');
    }, []);

    const changeRole = async (targetUser, newRole) => {
        setUpdatingId(targetUser.id);
        setFeedback('');
        try {
            const res = await api.updateSupremeCtrRole(targetUser.id, newRole);
            setFeedback(res.message);
            await loadCtrs(search);
        } finally {
            setUpdatingId(null);
        }
    };

    return (
        <div className="space-y-4">
            {/* Supreme Header */}
            <div className="rounded-3xl bg-gradient-to-r from-[#141416] via-[#261113] to-[#141416] p-5 text-white border-2 border-amber-400/60 shadow-lg">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-3 py-1 text-[10px] font-black uppercase text-[#141416]">
                            <Crown className="h-3.5 w-3.5" />
                            Governança Exclusiva · Gestor Supremo
                        </span>
                        <h3 className="mt-2 text-lg font-black">
                            Aprovação de CTRs para Perfil de Gestor
                        </h3>
                        <p className="text-xs text-zinc-300">
                            Defina exatamente quais CTRs têm acesso às estatísticas e ao configurador do jogo. Todos os demais acessam somente o jogo.
                        </p>
                    </div>

                    <div className="grid grid-cols-3 gap-2 text-center">
                        <div className="rounded-2xl bg-white/10 px-3 py-2">
                            <div className="text-lg font-black text-amber-300">{summary.supreme_count}</div>
                            <div className="text-[10px] font-bold text-zinc-300">Supremo</div>
                        </div>
                        <div className="rounded-2xl bg-white/10 px-3 py-2">
                            <div className="text-lg font-black text-[#FF4D54]">{summary.managers_count}</div>
                            <div className="text-[10px] font-bold text-zinc-300">Gestores</div>
                        </div>
                        <div className="rounded-2xl bg-white/10 px-3 py-2">
                            <div className="text-lg font-black text-emerald-400">{summary.drivers_count}</div>
                            <div className="text-[10px] font-bold text-zinc-300">Motoristas</div>
                        </div>
                    </div>
                </div>
            </div>

            {feedback && (
                <div className="flex items-center gap-2 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-extrabold text-emerald-900">
                    <CheckCircle2 className="h-4 w-4 text-emerald-600 shrink-0" />
                    {feedback}
                </div>
            )}

            {/* Search Bar */}
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    loadCtrs(search);
                }}
                className="flex gap-2"
            >
                <div className="relative flex-1">
                    <Search className="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" />
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Buscar por número de CTR (ex: CTR-10485) ou nome do colaborador..."
                        className="w-full min-h-[46px] rounded-2xl border border-zinc-300 bg-white pl-10 pr-4 text-xs font-bold text-zinc-900 outline-none focus:border-[#F40009]"
                    />
                </div>
                <button
                    type="submit"
                    className="min-h-[46px] rounded-2xl bg-[#141416] px-5 text-xs font-black text-white hover:bg-[#F40009] transition cursor-pointer"
                >
                    Buscar CTR
                </button>
            </form>

            {/* CTR List Table */}
            <div className="rounded-3xl bg-white p-4 sm:p-5 shadow-sm border border-zinc-200/80 space-y-2.5">
                {loading ? (
                    <div className="py-8 text-center text-xs font-semibold text-zinc-500">
                        Carregando base de CTRs...
                    </div>
                ) : (
                    ctrs.map((item) => {
                        const isSupreme = item.access_role === 'supreme_manager';
                        const isManager = item.access_role === 'manager';

                        return (
                            <div
                                key={item.id}
                                className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/70 px-4 py-3"
                            >
                                <div className="flex items-center gap-3 min-w-0">
                                    <span
                                        className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white ${
                                            isSupreme
                                                ? 'bg-amber-500'
                                                : isManager
                                                    ? 'bg-[#F40009]'
                                                    : 'bg-zinc-800'
                                        }`}
                                    >
                                        {isSupreme ? (
                                            <Crown className="h-5 w-5" />
                                        ) : isManager ? (
                                            <ShieldCheck className="h-5 w-5" />
                                        ) : (
                                            <Truck className="h-5 w-5" />
                                        )}
                                    </span>
                                    <div className="min-w-0">
                                        <div className="flex flex-wrap items-center gap-1.5">
                                            <span className="rounded bg-zinc-900 px-1.5 py-0.5 text-[10px] font-black text-white">
                                                {item.ctr_code}
                                            </span>
                                            <span className="text-sm font-black text-zinc-900 truncate">
                                                {item.name}
                                            </span>
                                            <span
                                                className={`rounded-full px-2 py-0.5 text-[10px] font-black uppercase ${
                                                    isSupreme
                                                        ? 'bg-amber-100 text-amber-800'
                                                        : isManager
                                                            ? 'bg-red-100 text-[#F40009]'
                                                            : 'bg-emerald-100 text-emerald-800'
                                                }`}
                                            >
                                                {isSupreme
                                                    ? 'Gestor Supremo'
                                                    : isManager
                                                        ? 'Gestor Aprovado'
                                                        : 'Caminhoneiro'}
                                            </span>
                                        </div>
                                        <div className="text-[11px] text-zinc-500">
                                            {item.role_name} · {item.unit_name}
                                        </div>
                                    </div>
                                </div>

                                {!isSupreme && (
                                    <div className="shrink-0">
                                        {isManager ? (
                                            <button
                                                type="button"
                                                disabled={updatingId === item.id}
                                                onClick={() => changeRole(item, 'driver')}
                                                className="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-zinc-300 bg-white px-3.5 text-xs font-extrabold text-zinc-700 hover:border-red-400 hover:text-red-700 transition cursor-pointer"
                                            >
                                                <UserMinus className="h-4 w-4" />
                                                Reverter p/ Caminhoneiro
                                            </button>
                                        ) : (
                                            <button
                                                type="button"
                                                disabled={updatingId === item.id}
                                                onClick={() => changeRole(item, 'manager')}
                                                className="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-[#F40009] px-4 text-xs font-black text-white hover:bg-[#C40007] transition shadow-sm cursor-pointer"
                                            >
                                                <UserCheck className="h-4 w-4" />
                                                Aprovar CTR como Gestor
                                            </button>
                                        )}
                                    </div>
                                )}
                            </div>
                        );
                    })
                )}
            </div>
        </div>
    );
}

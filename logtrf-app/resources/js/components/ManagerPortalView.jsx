import React, { useEffect, useState } from 'react';
import { motion } from 'framer-motion';
import {
    BarChart3,
    Sliders,
    Crown,
    LogOut,
    ShieldCheck,
    Search,
    UserCheck,
    UserMinus,
    CheckCircle2,
} from 'lucide-react';
import { api } from '../lib/api';
import { LeadershipDashboardView } from './LeadershipDashboardView';
import { CmsAdminPanel } from './CmsAdminPanel';

export function ManagerPortalView({ user, onLogout }) {
    const isSupreme = Boolean(user?.is_supreme_manager);
    const [tab, setTab] = useState('cms'); // 'cms' | 'bi' | 'supreme'
    const [units, setUnits] = useState([]);

    useEffect(() => {
        api.getOnboardingMeta()
            .then((meta) => setUnits(meta.units || []))
            .catch(() => undefined);
    }, []);

    return (
        <div className="min-h-screen bg-[#F4F5F7] text-[#141416]">
            {/* Clean Corporate Coca-Cola Manager Header (No Game UI here!) */}
            <header className="sticky top-0 z-30 bg-white border-b border-zinc-200 shadow-sm">
                <div className="h-1.5 w-full bg-[#F40009]" />
                <div className="mx-auto max-w-6xl px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div className="flex items-center gap-3">
                        <span className="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#141416] text-white shadow">
                            {isSupreme ? (
                                <Crown className="h-6 w-6 text-amber-400" />
                            ) : (
                                <ShieldCheck className="h-6 w-6 text-[#F40009]" />
                            )}
                        </span>
                        <div>
                            <div className="flex items-center gap-2">
                                <span className="text-sm sm:text-base font-black text-[#141416]">
                                    Portal do Gestor · LOG TRF
                                </span>
                                <span
                                    className={`rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ${
                                        isSupreme
                                            ? 'bg-amber-100 text-amber-900 border border-amber-300'
                                            : 'bg-red-50 text-[#F40009] border border-red-200'
                                    }`}
                                >
                                    {isSupreme ? '👑 Gestor Supremo' : '🛡️ Gestor Aprovado'}
                                </span>
                            </div>
                            <p className="text-xs text-zinc-500">
                                {user.name} · <strong>{user.ctr_code}</strong> · Uberlândia Refrescos / Coca-Cola
                            </p>
                        </div>
                    </div>

                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            onClick={onLogout}
                            className="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 text-xs font-extrabold text-zinc-700 hover:border-[#F40009] hover:text-[#F40009] transition cursor-pointer"
                        >
                            <LogOut className="h-4 w-4" />
                            Sair / Trocar CTR
                        </button>
                    </div>
                </div>

                {/* Manager Navigation Tabs */}
                <div className="mx-auto max-w-6xl px-4 sm:px-6 flex items-center gap-2 overflow-x-auto pb-2.5">
                    <button
                        type="button"
                        onClick={() => setTab('cms')}
                        className={`shrink-0 inline-flex min-h-[42px] items-center gap-2 rounded-xl px-4 text-xs font-black transition cursor-pointer ${
                            tab === 'cms'
                                ? 'bg-[#F40009] text-white shadow-sm'
                                : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'
                        }`}
                    >
                        <Sliders className="h-4 w-4" />
                        Configurador do Jogo (Módulos, Fases &amp; Perguntas)
                    </button>

                    <button
                        type="button"
                        onClick={() => setTab('bi')}
                        className={`shrink-0 inline-flex min-h-[42px] items-center gap-2 rounded-xl px-4 text-xs font-black transition cursor-pointer ${
                            tab === 'bi'
                                ? 'bg-[#141416] text-white shadow-sm'
                                : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'
                        }`}
                    >
                        <BarChart3 className="h-4 w-4" />
                        Estatísticas &amp; BI Piloto (30 Dias)
                    </button>

                    {isSupreme && (
                        <button
                            type="button"
                            onClick={() => setTab('supreme')}
                            className={`shrink-0 inline-flex min-h-[42px] items-center gap-2 rounded-xl px-4 text-xs font-black transition cursor-pointer ${
                                tab === 'supreme'
                                    ? 'bg-amber-400 text-[#141416] shadow-sm'
                                    : 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100'
                            }`}
                        >
                            <Crown className="h-4 w-4" />
                            Aprovar CTRs de Gestores
                        </button>
                    )}
                </div>
            </header>

            <main className="mx-auto max-w-6xl px-4 sm:px-6 py-6">
                {tab === 'cms' && <CmsAdminPanel units={units} />}
                {tab === 'bi' && <LeadershipDashboardView hideHeaderSwitcher />}
                {tab === 'supreme' && isSupreme && <SupremeCtrGovernancePanel />}
            </main>
        </div>
    );
}

function SupremeCtrGovernancePanel() {
    const [search, setSearch] = useState('');
    const [data, setData] = useState({ ctrs: [], summary: { total: 0, managers_count: 0, drivers_count: 0 } });
    const [loading, setLoading] = useState(true);
    const [busyId, setBusyId] = useState(null);
    const [feedback, setFeedback] = useState('');

    const loadCtrs = async (term = search) => {
        setLoading(true);
        try {
            const res = await api.getSupremeCtrs(term);
            setData(res);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadCtrs('');
    }, []);

    const toggleManagerRole = async (row, nextRole) => {
        setBusyId(row.id);
        setFeedback('');
        try {
            const res = await api.updateSupremeCtrRole(row.id, nextRole);
            setFeedback(res.message);
            await loadCtrs(search);
        } finally {
            setBusyId(null);
        }
    };

    return (
        <div className="space-y-5">
            <div className="rounded-3xl bg-[#141416] p-5 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span className="inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-3 py-1 text-[10px] font-black uppercase text-[#141416]">
                        <Crown className="h-3.5 w-3.5" />
                        Governança Exclusiva · Gestor Supremo
                    </span>
                    <h2 className="mt-2 text-xl font-black">Aprovação de CTRs de Gestores</h2>
                    <p className="text-xs text-zinc-400 mt-0.5">
                        Transforme qualquer CTR cadastrada em Gestor (acesso às estatísticas e configuração do jogo) ou retorne para Caminhoneiro.
                    </p>
                </div>

                <div className="grid grid-cols-3 gap-2 text-center shrink-0">
                    <div className="rounded-2xl bg-white/10 px-3.5 py-2">
                        <div className="text-lg font-black text-amber-400">{data.summary?.managers_count ?? 0}</div>
                        <div className="text-[10px] font-bold text-zinc-300">Gestores</div>
                    </div>
                    <div className="rounded-2xl bg-white/10 px-3.5 py-2">
                        <div className="text-lg font-black text-emerald-400">{data.summary?.drivers_count ?? 0}</div>
                        <div className="text-[10px] font-bold text-zinc-300">Motoristas</div>
                    </div>
                    <div className="rounded-2xl bg-white/10 px-3.5 py-2">
                        <div className="text-lg font-black text-white">{data.summary?.total ?? 0}</div>
                        <div className="text-[10px] font-bold text-zinc-300">Total CTRs</div>
                    </div>
                </div>
            </div>

            {feedback && (
                <motion.div
                    initial={{ opacity: 0, y: -6 }}
                    animate={{ opacity: 1, y: 0 }}
                    className="flex items-center gap-2 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-extrabold text-emerald-800"
                >
                    <CheckCircle2 className="h-4 w-4 shrink-0" />
                    {feedback}
                </motion.div>
            )}

            <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200 space-y-4">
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
                            placeholder="Buscar por CTR (ex: CTR-10485) ou nome do colaborador..."
                            className="w-full min-h-[46px] rounded-xl border border-zinc-300 bg-zinc-50 pl-10 pr-4 text-xs font-bold outline-none focus:border-[#F40009] focus:bg-white"
                        />
                    </div>
                    <button
                        type="submit"
                        className="min-h-[46px] rounded-xl bg-[#141416] px-5 text-xs font-black text-white hover:bg-[#F40009] transition cursor-pointer"
                    >
                        Buscar
                    </button>
                </form>

                {loading ? (
                    <div className="py-8 text-center text-xs text-zinc-500">Carregando CTRs...</div>
                ) : (
                    <div className="divide-y divide-zinc-100">
                        {(data.ctrs || []).map((row) => (
                            <div
                                key={row.id}
                                className="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                            >
                                <div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <span className="rounded-lg bg-zinc-900 px-2 py-0.5 text-[11px] font-black text-white">
                                            {row.ctr_code}
                                        </span>
                                        <span className="text-sm font-black text-zinc-900">{row.name}</span>
                                        <span
                                            className={`rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ${
                                                row.access_role === 'supreme_manager'
                                                    ? 'bg-amber-100 text-amber-900'
                                                    : row.access_role === 'manager'
                                                        ? 'bg-red-100 text-[#F40009]'
                                                        : 'bg-zinc-100 text-zinc-600'
                                            }`}
                                        >
                                            {row.access_role === 'supreme_manager'
                                                ? '👑 Gestor Supremo'
                                                : row.access_role === 'manager'
                                                    ? '🛡️ Gestor'
                                                    : '🚚 Caminhoneiro'}
                                        </span>
                                    </div>
                                    <div className="mt-0.5 text-xs text-zinc-500">
                                        {row.role_name} · {row.unit_name}
                                    </div>
                                </div>

                                {row.access_role === 'supreme_manager' ? (
                                    <span className="text-[11px] font-bold text-amber-700">
                                        Conta Suprema Protegida
                                    </span>
                                ) : row.access_role === 'manager' ? (
                                    <button
                                        type="button"
                                        disabled={busyId === row.id}
                                        onClick={() => toggleManagerRole(row, 'driver')}
                                        className="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-zinc-300 bg-white px-3.5 text-xs font-extrabold text-zinc-700 hover:border-red-500 hover:text-red-600 cursor-pointer disabled:opacity-50"
                                    >
                                        <UserMinus className="h-4 w-4" />
                                        Voltar p/ Caminhoneiro
                                    </button>
                                ) : (
                                    <button
                                        type="button"
                                        disabled={busyId === row.id}
                                        onClick={() => toggleManagerRole(row, 'manager')}
                                        className="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-emerald-600 px-4 text-xs font-black text-white hover:bg-emerald-700 shadow-sm cursor-pointer disabled:opacity-50"
                                    >
                                        <UserCheck className="h-4 w-4" />
                                        Aprovar como Gestor
                                    </button>
                                )}
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}

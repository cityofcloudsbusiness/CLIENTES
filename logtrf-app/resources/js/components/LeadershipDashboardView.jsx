import React, { useEffect, useState } from 'react';
import { motion } from 'framer-motion';
import {
    BarChart3,
    Download,
    AlertTriangle,
    CheckCircle2,
    TrendingUp,
    Users,
    BrainCircuit,
    Target,
    ShieldAlert,
    FileSpreadsheet,
    Sliders,
    Eye,
    X,
} from 'lucide-react';
import { api } from '../lib/api';
import { CmsAdminPanel } from './CmsAdminPanel';

export function LeadershipDashboardView({ hideHeaderSwitcher = false }) {
    const [section, setSection] = useState('bi'); // 'bi' | 'cms'
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [filters, setFilters] = useState({ unit_id: '', job_role_id: '', shift: '', days: '30' });
    const [selectedCtr, setSelectedCtr] = useState(null);
    const [ctrHistory, setCtrHistory] = useState(null);

    const loadDashboard = async (nextFilters = filters) => {
        setLoading(true);
        try {
            const res = await api.getLeadershipDashboard(nextFilters);
            setData(res);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadDashboard();
    }, []);

    const handleFilterChange = (field, value) => {
        const next = { ...filters, [field]: value };
        setFilters(next);
        loadDashboard(next);
    };

    const handleAcknowledgeAlert = async (alertId) => {
        await api.acknowledgeDdsAlert(alertId);
        loadDashboard();
    };

    const openCtrHistory = async (collab) => {
        setSelectedCtr(collab);
        setCtrHistory(null);
        const res = await api.getCollaboratorHistory(collab.id);
        setCtrHistory(res);
    };

    const exportCsvUrl = `/api/v1/leadership/export/csv?${new URLSearchParams(
        Object.fromEntries(Object.entries(filters).filter(([, v]) => v !== ''))
    ).toString()}`;

    const kpis = data?.kpis;

    return (
        <div className="space-y-5 pb-24">
            {/* Leadership Header + BI / CMS Switcher */}
            {!hideHeaderSwitcher && (
            <div className="rounded-3xl bg-[#141416] p-5 text-white shadow-lg border border-white/10">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-[#F40009] px-3 py-1 text-[10px] font-black uppercase tracking-wider">
                            <BarChart3 className="h-3.5 w-3.5" />
                            Modalidade 5 · BI Piloto 30 Dias &amp; CMS Segurança
                        </span>
                        <h2 className="mt-2 text-xl font-black">Painel da Liderança – LOG TRF</h2>
                        <p className="text-xs text-zinc-400">
                            Uberlândia Refrescos / Coca-Cola · Monitoramento RTM, HOP, Retenção e DDS
                        </p>
                    </div>

                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            onClick={() => setSection('bi')}
                            className={`min-h-[42px] rounded-xl px-4 text-xs font-black transition cursor-pointer ${
                                section === 'bi'
                                    ? 'bg-[#F40009] text-white'
                                    : 'bg-white/10 text-zinc-300 hover:bg-white/20'
                            }`}
                        >
                            Indicadores BI
                        </button>
                        <button
                            type="button"
                            onClick={() => setSection('cms')}
                            className={`min-h-[42px] rounded-xl px-4 text-xs font-black flex items-center gap-1.5 transition cursor-pointer ${
                                section === 'cms'
                                    ? 'bg-[#F40009] text-white'
                                    : 'bg-white/10 text-zinc-300 hover:bg-white/20'
                            }`}
                        >
                            <Sliders className="h-3.5 w-3.5" />
                            CMS Conteúdos
                        </button>
                    </div>
                </div>
            </div>
            )}

            {section === 'cms' ? (
                <CmsAdminPanel units={data?.filters?.units || []} />
            ) : (
                <>
                    {/* Filters & Export Bar */}
                    <div className="rounded-3xl bg-white p-4 shadow-sm border border-zinc-200/70 flex flex-wrap items-center gap-2.5">
                        <select
                            value={filters.unit_id}
                            onChange={(e) => handleFilterChange('unit_id', e.target.value)}
                            className="min-h-[42px] rounded-xl border border-zinc-200 bg-zinc-50 px-3 text-xs font-bold text-zinc-800"
                        >
                            <option value="">Todas as Unidades / CDDs</option>
                            {(data?.filters?.units || []).map((u) => (
                                <option key={u.id} value={u.id}>
                                    {u.name}
                                </option>
                            ))}
                        </select>

                        <select
                            value={filters.job_role_id}
                            onChange={(e) => handleFilterChange('job_role_id', e.target.value)}
                            className="min-h-[42px] rounded-xl border border-zinc-200 bg-zinc-50 px-3 text-xs font-bold text-zinc-800"
                        >
                            <option value="">Todas as Funções</option>
                            {(data?.filters?.roles || []).map((r) => (
                                <option key={r.id} value={r.id}>
                                    {r.name}
                                </option>
                            ))}
                        </select>

                        <select
                            value={filters.shift}
                            onChange={(e) => handleFilterChange('shift', e.target.value)}
                            className="min-h-[42px] rounded-xl border border-zinc-200 bg-zinc-50 px-3 text-xs font-bold text-zinc-800"
                        >
                            <option value="">Todos os Turnos</option>
                            <option value="manha">Turno Manhã</option>
                            <option value="tarde">Turno Tarde</option>
                            <option value="noite">Turno Noite</option>
                        </select>

                        <a
                            href={exportCsvUrl}
                            className="ml-auto inline-flex min-h-[42px] items-center gap-1.5 rounded-xl bg-emerald-600 px-4 text-xs font-black text-white hover:bg-emerald-700 transition"
                        >
                            <FileSpreadsheet className="h-4 w-4" />
                            Exportar Excel/CSV
                        </a>
                    </div>

                    {loading || !kpis ? (
                        <div className="rounded-3xl bg-white p-8 text-center text-sm font-semibold text-zinc-500">
                            Calculando indicadores do Piloto de 30 dias...
                        </div>
                    ) : (
                        <>
                            {/* 6 MANDATORY PILOT KPI CARDS */}
                            <div className="grid grid-cols-2 lg:grid-cols-3 gap-3">
                                <KpiCard
                                    icon={Users}
                                    accent="text-[#F40009] bg-red-50"
                                    label="1. Adesão Ativa (30d)"
                                    value={`${kpis.adherence_percent}%`}
                                    sub={`${kpis.engaged_collaborators} de ${kpis.total_collaborators} colaboradores ativos`}
                                />
                                <KpiCard
                                    icon={TrendingUp}
                                    accent="text-emerald-600 bg-emerald-50"
                                    label="3. Evolução após Reaplicação"
                                    value={`+${kpis.learning_gain_pp} pp`}
                                    sub={`1ª tent.: ${kpis.first_attempt_accuracy_percent}% → Reaplic.: ${kpis.retry_accuracy_percent}%`}
                                />
                                <KpiCard
                                    icon={BrainCircuit}
                                    accent="text-blue-600 bg-blue-50"
                                    label="4. Retenção 7d / 30d"
                                    value={`${kpis.retention_day_7_percent}% / ${kpis.retention_day_30_percent}%`}
                                    sub="Comprovada por repetição espaçada"
                                />
                                <KpiCard
                                    icon={Target}
                                    accent="text-amber-600 bg-amber-50"
                                    label="6. Missões Semanais"
                                    value={`${kpis.mission_participation_percent}%`}
                                    sub={`Conclusão efetiva: ${kpis.mission_completion_percent}%`}
                                />
                                <KpiCard
                                    icon={CheckCircle2}
                                    accent="text-emerald-700 bg-emerald-50"
                                    label="2. Acerto Geral RTM/HOP"
                                    value={`${kpis.overall_accuracy_percent}%`}
                                    sub="Média ponderada de todos os temas"
                                />
                                <KpiCard
                                    icon={ShieldAlert}
                                    accent="text-red-700 bg-red-50"
                                    label="5. Alertas Críticos DDS"
                                    value={String(kpis.pending_dds_alerts)}
                                    sub="Temas priorizados para DDS presencial"
                                />
                            </div>

                            {/* KPI 2 & 3 CHARTS: ACCURACY BY TRACK + WEEKLY EVOLUTION */}
                            <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                {/* Taxa de Acerto e Erro por Tema */}
                                <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/70 space-y-3.5">
                                    <div>
                                        <h3 className="text-sm font-black uppercase tracking-wider text-zinc-800">
                                            Taxa de Acerto &amp; Erro por Tema (KPI 2)
                                        </h3>
                                        <p className="text-xs text-zinc-500">
                                            Temas com erro ≥ 25% geram alerta automático para reforço no DDS.
                                        </p>
                                    </div>
                                    <div className="space-y-3">
                                        {(data.accuracy_by_track || []).map((t) => (
                                            <div key={t.track_id} className="space-y-1">
                                                <div className="flex items-center justify-between text-xs">
                                                    <span className="font-bold text-zinc-800 flex items-center gap-1.5">
                                                        {t.name}
                                                        {t.needs_dds && (
                                                            <span className="rounded bg-red-100 px-1.5 py-0.5 text-[10px] font-black text-red-700">
                                                                DDS
                                                            </span>
                                                        )}
                                                    </span>
                                                    <span className="font-black text-zinc-700">
                                                        {t.accuracy_percent}% acerto ·{' '}
                                                        <span className="text-red-600">{t.error_rate_percent}% erro</span>
                                                    </span>
                                                </div>
                                                <div className="h-2.5 w-full overflow-hidden rounded-full bg-red-100">
                                                    <motion.div
                                                        initial={{ width: 0 }}
                                                        animate={{ width: `${t.accuracy_percent}%` }}
                                                        transition={{ duration: 0.6 }}
                                                        className="h-full rounded-full"
                                                        style={{ backgroundColor: t.needs_dds ? '#F40009' : '#059669' }}
                                                    />
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                {/* Curva de Evolução Semanal + Erro por Função */}
                                <div className="space-y-4">
                                    <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/70">
                                        <h3 className="text-sm font-black uppercase tracking-wider text-zinc-800 mb-3">
                                            Curva de Evolução da Aprendizagem (30 Dias)
                                        </h3>
                                        <div className="grid grid-cols-4 gap-3 items-end h-36 pt-4">
                                            {(data.weekly_evolution || []).map((wk) => (
                                                <div key={wk.label} className="flex flex-col items-center gap-1.5 h-full justify-end">
                                                    <span className="text-xs font-black text-zinc-900">
                                                        {wk.accuracy_percent}%
                                                    </span>
                                                    <motion.div
                                                        initial={{ height: 0 }}
                                                        animate={{ height: `${Math.max(18, wk.accuracy_percent)}%` }}
                                                        transition={{ duration: 0.6 }}
                                                        className="w-full max-w-[54px] rounded-t-xl bg-gradient-to-t from-[#1E1E1E] to-[#F40009]"
                                                    />
                                                    <span className="text-[11px] font-bold text-zinc-500">{wk.label}</span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>

                                    <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/70">
                                        <h3 className="text-sm font-black uppercase tracking-wider text-zinc-800 mb-3">
                                            Desempenho por Função Operacional
                                        </h3>
                                        <div className="space-y-2">
                                            {(data.error_by_role || []).map((r) => (
                                                <div
                                                    key={r.role_id}
                                                    className="flex items-center justify-between rounded-xl bg-zinc-50 px-3 py-2 text-xs"
                                                >
                                                    <span className="font-bold text-zinc-800">{r.role_name}</span>
                                                    <span className="font-black text-zinc-900">
                                                        {r.accuracy_percent}% acerto ({r.attempts} resp.)
                                                    </span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* KPI 5: ALERTAS AUTOMÁTICOS PARA DDS & RECICLAGEM */}
                            <section className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/70 space-y-3">
                                <div className="flex items-center justify-between flex-wrap gap-2">
                                    <div>
                                        <h3 className="text-sm font-black uppercase tracking-wider text-zinc-800 flex items-center gap-1.5">
                                            <AlertTriangle className="h-4 w-4 text-[#F40009]" />
                                            Alertas Automáticos de Pauta para DDS &amp; Treinamento Prático
                                        </h3>
                                        <p className="text-xs text-zinc-500 mt-0.5">{data.governance_notice}</p>
                                    </div>
                                </div>

                                <div className="space-y-2.5">
                                    {(data.dds_alerts || []).map((alert) => (
                                        <div
                                            key={alert.id}
                                            className={`rounded-2xl border-2 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 ${
                                                alert.is_acknowledged
                                                    ? 'border-zinc-200 bg-zinc-50 opacity-70'
                                                    : 'border-red-200 bg-red-50/60'
                                            }`}
                                        >
                                            <div className="space-y-1">
                                                <div className="flex flex-wrap items-center gap-2 text-[11px] font-black">
                                                    <span className="rounded-md bg-[#F40009] px-2 py-0.5 text-white">
                                                        ERRO {alert.error_rate_percent}%
                                                    </span>
                                                    <span className="text-zinc-700">{alert.unit_name}</span>
                                                    <span className="text-zinc-400">·</span>
                                                    <span className="text-zinc-700">{alert.role_name}</span>
                                                </div>
                                                <h4 className="text-sm font-black text-zinc-900">
                                                    {alert.recommended_dds_topic}
                                                </h4>
                                                <p className="text-xs text-zinc-600">{alert.action_guidance}</p>
                                            </div>
                                            {alert.is_acknowledged ? (
                                                <span className="shrink-0 inline-flex items-center gap-1 rounded-xl bg-emerald-100 px-3 py-2 text-xs font-black text-emerald-800">
                                                    <CheckCircle2 className="h-4 w-4" />
                                                    DDS Aplicado
                                                </span>
                                            ) : (
                                                <button
                                                    type="button"
                                                    onClick={() => handleAcknowledgeAlert(alert.id)}
                                                    className="shrink-0 min-h-[42px] rounded-xl bg-[#1E1E1E] px-4 text-xs font-black text-white hover:bg-black cursor-pointer"
                                                >
                                                    Marcar DDS Realizado
                                                </button>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </section>

                            {/* HISTÓRICO INDIVIDUAL POR CTR */}
                            <section className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/70 space-y-3">
                                <div className="flex items-center justify-between">
                                    <h3 className="text-sm font-black uppercase tracking-wider text-zinc-800">
                                        Histórico Individual por CTR (Auditoria Segurança &amp; RH)
                                    </h3>
                                    <span className="text-xs font-bold text-zinc-400">
                                        {(data.collaborators || []).length} colaboradores
                                    </span>
                                </div>

                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead>
                                            <tr className="border-b border-zinc-200 text-[11px] uppercase text-zinc-400">
                                                <th className="py-2 pr-3">CTR / Colaborador</th>
                                                <th className="py-2 pr-3">Unidade / Função</th>
                                                <th className="py-2 pr-3">XP / Nível</th>
                                                <th className="py-2 pr-3">Acerto 30d</th>
                                                <th className="py-2 text-right">Detalhe</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-zinc-100">
                                            {(data.collaborators || []).map((c) => (
                                                <tr key={c.id} className="hover:bg-zinc-50">
                                                    <td className="py-2.5 pr-3">
                                                        <div className="font-black text-zinc-900">{c.name}</div>
                                                        <div className="text-[11px] text-zinc-500">
                                                            {c.ctr_code} · Turno {c.shift}
                                                        </div>
                                                    </td>
                                                    <td className="py-2.5 pr-3">
                                                        <div className="font-semibold text-zinc-800">{c.role_name}</div>
                                                        <div className="text-[11px] text-zinc-500">{c.unit_name}</div>
                                                    </td>
                                                    <td className="py-2.5 pr-3 font-black text-zinc-900">
                                                        {c.xp_total} XP · Nv.{c.level}
                                                    </td>
                                                    <td className="py-2.5 pr-3">
                                                        <span
                                                            className={`inline-block rounded-lg px-2 py-0.5 font-black ${
                                                                c.status === 'sem_adesao'
                                                                    ? 'bg-zinc-200 text-zinc-600'
                                                                    : c.accuracy_percent >= 75
                                                                        ? 'bg-emerald-100 text-emerald-800'
                                                                        : 'bg-amber-100 text-amber-800'
                                                            }`}
                                                        >
                                                            {c.status === 'sem_adesao'
                                                                ? 'Sem adesão'
                                                                : `${c.accuracy_percent}% (${c.attempts_count})`}
                                                        </span>
                                                    </td>
                                                    <td className="py-2.5 text-right">
                                                        <button
                                                            type="button"
                                                            onClick={() => openCtrHistory(c)}
                                                            className="inline-flex items-center gap-1 rounded-lg bg-zinc-900 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-[#F40009] cursor-pointer"
                                                        >
                                                            <Eye className="h-3.5 w-3.5" />
                                                            Histórico
                                                        </button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                        </>
                    )}
                </>
            )}

            {/* Collaborator Individual History Modal */}
            {selectedCtr && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
                    <div className="w-full max-w-lg max-h-[85vh] overflow-y-auto rounded-3xl bg-white p-5 shadow-2xl space-y-4">
                        <div className="flex items-center justify-between border-b border-zinc-100 pb-3">
                            <div>
                                <div className="text-xs font-black text-[#F40009]">{selectedCtr.ctr_code}</div>
                                <h4 className="text-base font-black text-zinc-900">{selectedCtr.name}</h4>
                                <p className="text-xs text-zinc-500">
                                    {selectedCtr.role_name} · {selectedCtr.unit_name}
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setSelectedCtr(null)}
                                className="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 cursor-pointer"
                            >
                                <X className="h-4 w-4" />
                            </button>
                        </div>

                        {!ctrHistory ? (
                            <div className="py-8 text-center text-xs text-zinc-500">Carregando histórico...</div>
                        ) : (
                            <div className="space-y-2">
                                {(ctrHistory.attempts || []).map((a) => (
                                    <div
                                        key={a.id}
                                        className="flex items-center justify-between gap-2 rounded-2xl bg-zinc-50 px-3.5 py-2.5 text-xs border border-zinc-200/60"
                                    >
                                        <div className="min-w-0">
                                            <div className="font-bold text-zinc-900 truncate">
                                                {a.challenge_title}
                                            </div>
                                            <div className="text-[11px] text-zinc-500">
                                                {a.track_name} · Tentativa #{a.attempt_number} ({a.review_stage})
                                            </div>
                                        </div>
                                        <span
                                            className={`shrink-0 rounded-lg px-2 py-1 text-[11px] font-black ${
                                                a.is_correct
                                                    ? 'bg-emerald-100 text-emerald-800'
                                                    : 'bg-red-100 text-red-700'
                                            }`}
                                        >
                                            {a.is_correct ? 'Acertou' : 'Reforço'} · +{a.xp_earned} XP
                                        </span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            )}
        </div>
    );
}

function KpiCard({ icon: Icon, accent, label, value, sub }) {
    return (
        <div className="rounded-3xl bg-white p-4 shadow-sm border border-zinc-200/70">
            <div className="flex items-center justify-between gap-2">
                <span className="text-[11px] font-extrabold uppercase tracking-wider text-zinc-500">
                    {label}
                </span>
                <span className={`flex h-9 w-9 items-center justify-center rounded-xl ${accent}`}>
                    <Icon className="h-4 w-4" />
                </span>
            </div>
            <div className="mt-2 text-2xl font-black text-zinc-900">{value}</div>
            <div className="mt-0.5 text-[11px] font-medium text-zinc-500">{sub}</div>
        </div>
    );
}

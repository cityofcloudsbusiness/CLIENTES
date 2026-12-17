import React, { useEffect, useState } from 'react';
import { Plus, CheckCircle2, Crosshair, Megaphone, Layers, Pencil, X } from 'lucide-react';
import { api } from '../lib/api';
import { RiskInspectionSvg } from './AnimatedScenes';

const SCENERY_PRESETS = [
    { value: 'rain_highway', label: 'Rodovia sob Chuva (Azul)', bgTop: '#D8F1FE', bgBot: '#A7F3D0', road: '#1E293B', accent: '#0284C7' },
    { value: 'urban_avenue', label: 'Avenida Urbana (Índigo)', bgTop: '#E0E7FF', bgBot: '#CBD5E1', road: '#334155', accent: '#4F46E5' },
    { value: 'mountain_serra', label: 'Serra & Montanhas (Dourado)', bgTop: '#FEF3C7', bgBot: '#FDE68A', road: '#292524', accent: '#D97706' },
    { value: 'dock_warehouse', label: 'Doca & Armazém (Laranja)', bgTop: '#FFEDD5', bgBot: '#FED7AA', road: '#374151', accent: '#EA580C' },
    { value: 'night_stars', label: 'Rodovia Noturna Estrelada', bgTop: '#1E1B4B', bgBot: '#312E81', road: '#0F172A', accent: '#F59E0B' },
    { value: 'metro_city', label: 'Metrópole (Roxo)', bgTop: '#F3E8FF', bgBot: '#DDD6FE', road: '#312E81', accent: '#7C3AED' },
    { value: 'coke_base', label: 'Base Coca-Cola (Rubi)', bgTop: '#FEE2E2', bgBot: '#FECACA', road: '#18181B', accent: '#F40009' },
    { value: 'eco_park', label: 'Eco-Parque Solar (Esmeralda)', bgTop: '#D1FAE5', bgBot: '#6EE7B7', road: '#064E3B', accent: '#10B981' },
];

export function CmsAdminPanel({ units = [] }) {
    const [cmsData, setCmsData] = useState({ modules: [], challenges: [], tracks: [], campaigns: [] });
    const [activeForm, setActiveForm] = useState(null); // null | 'module' | 'challenge' | 'campaign'
    const [editingChallenge, setEditingChallenge] = useState(null);
    const [filterModuleId, setFilterModuleId] = useState('');
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState('');

    const [moduleForm, setModuleForm] = useState({
        name: '',
        short_name: '',
        discipline_focus: '',
        description: '',
        emoji: '🚛',
        scenery_type: 'mountain_serra',
        bg_top_hex: '#FEF3C7',
        bg_bottom_hex: '#FDE68A',
        road_hex: '#292524',
        accent_hex: '#D97706',
    });

    const [form, setForm] = useState({
        safety_track_id: '',
        game_module_id: '',
        stage_number: '',
        discipline_label: '',
        modality: 'daily_scenario',
        title: '',
        scenario_context: '',
        question_prompt: '',
        difficulty: 'intermediario',
        xp_reward: 60,
        rtm_hop_reference: 'RTM — Diretriz Oficial de Segurança',
        technical_explanation: '',
        hop_learning_note: '',
        options: [
            { option_key: 'A', label: '', is_correct: false, risk_level: 'critical', consequence_title: 'Ação de Risco', consequence_narrative: 'Exposição desnecessária na operação.' },
            { option_key: 'B', label: '', is_correct: true, risk_level: 'safe', consequence_title: 'Decisão Segura RTM', consequence_narrative: 'Barreira de proteção mantida com excelência.' },
            { option_key: 'C', label: '', is_correct: false, risk_level: 'caution', consequence_title: 'Margem Reduzida', consequence_narrative: 'Ação incompleta diante do risco.' },
        ],
        hotspots: [],
    });

    const [campaignForm, setCampaignForm] = useState({
        name: '',
        theme: 'Operação Chuva',
        description: '',
        unit_id: '',
        starts_at: new Date().toISOString().slice(0, 10),
        ends_at: new Date(Date.now() + 7 * 86400000).toISOString().slice(0, 10),
        mission_title: '',
        mission_target_count: 3,
        mission_xp_reward: 150,
    });

    const loadCms = async () => {
        const res = await api.getCmsData();
        setCmsData(res);
        setForm((prev) => ({
            ...prev,
            safety_track_id: prev.safety_track_id || (res.tracks?.[0]?.id ? String(res.tracks[0].id) : ''),
            game_module_id: prev.game_module_id || (res.modules?.[0]?.id ? String(res.modules[0].id) : ''),
        }));
    };

    useEffect(() => {
        loadCms();
    }, []);

    const applySceneryPreset = (sceneryValue) => {
        const preset = SCENERY_PRESETS.find((p) => p.value === sceneryValue);
        if (!preset) {
            return;
        }
        setModuleForm((prev) => ({
            ...prev,
            scenery_type: preset.value,
            bg_top_hex: preset.bgTop,
            bg_bottom_hex: preset.bgBot,
            road_hex: preset.road,
            accent_hex: preset.accent,
        }));
    };

    const submitModule = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback('');
        try {
            const res = await api.createCmsModule(moduleForm);
            setFeedback(`Novo Módulo "${res.module.name}" criado! Já aparece no mapa 2D com seu cenário e cores!`);
            setActiveForm(null);
            setModuleForm({
                ...moduleForm,
                name: '',
                short_name: '',
                discipline_focus: '',
                description: '',
            });
            await loadCms();
        } finally {
            setSaving(false);
        }
    };

    const submitChallenge = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback('');
        try {
            await api.createCmsChallenge({
                ...form,
                safety_track_id: Number(form.safety_track_id),
                game_module_id: form.game_module_id ? Number(form.game_module_id) : null,
                stage_number: form.stage_number ? Number(form.stage_number) : null,
                xp_reward: Number(form.xp_reward),
                options: form.modality === 'daily_scenario' ? form.options : [],
                hotspots: form.modality === 'find_the_risk' ? form.hotspots : [],
            });
            setFeedback('Nova fase/pergunta publicada no mapa e já disponível para os motoristas!');
            setActiveForm(null);
            await loadCms();
        } finally {
            setSaving(false);
        }
    };

    const submitEditChallenge = async (e) => {
        e.preventDefault();
        if (!editingChallenge) {
            return;
        }
        setSaving(true);
        try {
            await api.updateCmsChallenge(editingChallenge.id, {
                title: editingChallenge.title,
                discipline_label: editingChallenge.discipline_label,
                scenario_context: editingChallenge.scenario_context,
                question_prompt: editingChallenge.question_prompt,
                rtm_hop_reference: editingChallenge.rtm_hop_reference,
                technical_explanation: editingChallenge.technical_explanation,
                xp_reward: Number(editingChallenge.xp_reward),
                options: (editingChallenge.options || []).map((o) => ({
                    id: o.id,
                    option_key: o.option_key,
                    label: o.label,
                    is_correct: Boolean(o.is_correct),
                })),
            });
            setFeedback(`Pergunta ${editingChallenge.code} atualizada com sucesso!`);
            setEditingChallenge(null);
            await loadCms();
        } finally {
            setSaving(false);
        }
    };

    const submitCampaign = async (e) => {
        e.preventDefault();
        setSaving(true);
        try {
            await api.createCmsCampaign({
                ...campaignForm,
                unit_id: campaignForm.unit_id ? Number(campaignForm.unit_id) : null,
            });
            setFeedback('Nova Campanha & Missão da Semana publicada!');
            setActiveForm(null);
            await loadCms();
        } finally {
            setSaving(false);
        }
    };

    const handleMapHotspotClick = (e) => {
        const rect = e.currentTarget.getBoundingClientRect();
        const x = Number((((e.clientX - rect.left) / rect.width) * 100).toFixed(1));
        const y = Number((((e.clientY - rect.top) / rect.height) * 100).toFixed(1));
        setForm((prev) => ({
            ...prev,
            hotspots: [
                ...prev.hotspots,
                {
                    label: `Novo Risco #${prev.hotspots.length + 1}`,
                    risk_category: 'carga',
                    severity: 'alta',
                    x_percent: x,
                    y_percent: y,
                    feedback_message: 'Desvio operacional detectado na inspeção visual.',
                    rtm_hop_rule: 'RTM / 5 Regras de Ouro',
                },
            ],
        }));
    };

    const filteredChallenges = filterModuleId
        ? cmsData.challenges.filter((c) => String(c.game_module_id) === String(filterModuleId))
        : cmsData.challenges;

    return (
        <div className="space-y-4">
            {/* CMS Action Toolbar */}
            <div className="rounded-3xl bg-white p-4 sm:p-5 shadow-sm border border-zinc-200/80 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 className="text-sm sm:text-base font-black text-zinc-900">
                        Configurador Completo do Jogo (Módulos, Fases, Perguntas e Respostas)
                    </h3>
                    <p className="text-xs text-zinc-500">
                        {cmsData.modules.length} módulos ativos · {cmsData.challenges.length} perguntas/fases configuradas. Qualquer módulo ou fase criada aqui atualiza o mapinha 2D automaticamente!
                    </p>
                </div>
                <div className="flex flex-wrap gap-2">
                    <button
                        type="button"
                        onClick={() => setActiveForm(activeForm === 'module' ? null : 'module')}
                        className="min-h-[42px] rounded-xl bg-amber-500 px-3.5 text-xs font-black text-[#141416] flex items-center gap-1.5 hover:bg-amber-400 cursor-pointer"
                    >
                        <Layers className="h-4 w-4" />
                        + Novo Módulo (Mapa)
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveForm(activeForm === 'challenge' ? null : 'challenge')}
                        className="min-h-[42px] rounded-xl bg-[#F40009] px-3.5 text-xs font-black text-white flex items-center gap-1.5 hover:bg-[#C40007] cursor-pointer"
                    >
                        <Plus className="h-4 w-4" />
                        + Nova Fase / Pergunta
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveForm(activeForm === 'campaign' ? null : 'campaign')}
                        className="min-h-[42px] rounded-xl bg-zinc-900 px-3.5 text-xs font-black text-white flex items-center gap-1.5 cursor-pointer"
                    >
                        <Megaphone className="h-4 w-4" />
                        + Missão da Semana
                    </button>
                </div>
            </div>

            {feedback && (
                <div className="flex items-center gap-2 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-extrabold text-emerald-800">
                    <CheckCircle2 className="h-4 w-4 shrink-0" />
                    {feedback}
                </div>
            )}

            {/* FORM 1: CREATE NEW MODULE (WITH MAP COLORS & SCENERY!) */}
            {activeForm === 'module' && (
                <form
                    onSubmit={submitModule}
                    className="rounded-3xl bg-white p-5 shadow-md border-2 border-amber-500 space-y-3.5"
                >
                    <h4 className="text-sm font-black text-zinc-900">
                        Criar Novo Módulo (Cria automaticamente um Novo Mapinha com Cenário e Cores!)
                    </h4>
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input
                            required
                            placeholder="Nome completo (ex: Módulo 11 · Direção em Estradas de Terra)"
                            value={moduleForm.name}
                            onChange={(e) => setModuleForm({ ...moduleForm, name: e.target.value })}
                            className="sm:col-span-2 min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        />
                        <input
                            required
                            placeholder="Nome curto no botão (ex: Zona Rural)"
                            value={moduleForm.short_name}
                            onChange={(e) => setModuleForm({ ...moduleForm, short_name: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        />
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input
                            required
                            placeholder="Disciplina principal do módulo"
                            value={moduleForm.discipline_focus}
                            onChange={(e) => setModuleForm({ ...moduleForm, discipline_focus: e.target.value })}
                            className="sm:col-span-2 min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                        />
                        <input
                            placeholder="Emoji (ex: 🚜)"
                            value={moduleForm.emoji}
                            onChange={(e) => setModuleForm({ ...moduleForm, emoji: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        />
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                        <select
                            value={moduleForm.scenery_type}
                            onChange={(e) => applySceneryPreset(e.target.value)}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        >
                            {SCENERY_PRESETS.map((p) => (
                                <option key={p.value} value={p.value}>
                                    Cenário 2D: {p.label}
                                </option>
                            ))}
                        </select>
                        <div className="flex items-center gap-2 text-[11px] font-bold text-zinc-600">
                            <span>Cores do Mapa:</span>
                            <input
                                type="color"
                                value={moduleForm.bg_top_hex}
                                onChange={(e) => setModuleForm({ ...moduleForm, bg_top_hex: e.target.value })}
                                className="h-8 w-8 rounded cursor-pointer"
                                title="Cor superior"
                            />
                            <input
                                type="color"
                                value={moduleForm.bg_bottom_hex}
                                onChange={(e) => setModuleForm({ ...moduleForm, bg_bottom_hex: e.target.value })}
                                className="h-8 w-8 rounded cursor-pointer"
                                title="Cor inferior"
                            />
                            <input
                                type="color"
                                value={moduleForm.accent_hex}
                                onChange={(e) => setModuleForm({ ...moduleForm, accent_hex: e.target.value })}
                                className="h-8 w-8 rounded cursor-pointer"
                                title="Cor destaque"
                            />
                        </div>
                    </div>
                    <button
                        type="submit"
                        disabled={saving}
                        className="btn-tactile-red min-h-[46px] rounded-xl px-6 text-xs font-black text-white cursor-pointer"
                    >
                        {saving ? 'Criando Módulo...' : 'CRIAR MÓDULO NO JOGO'}
                    </button>
                </form>
            )}

            {/* FORM 2: CREATE NEW STAGE / QUESTION & ANSWERS */}
            {activeForm === 'challenge' && (
                <form
                    onSubmit={submitChallenge}
                    className="rounded-3xl bg-white p-5 shadow-md border-2 border-[#F40009] space-y-3.5"
                >
                    <h4 className="text-sm font-black text-zinc-900">
                        Adicionar Nova Fase / Pergunta e Respostas a um Módulo
                    </h4>

                    <div className="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                        <select
                            value={form.game_module_id}
                            onChange={(e) => setForm({ ...form, game_module_id: e.target.value })}
                            className="sm:col-span-2 min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        >
                            {cmsData.modules.map((m) => (
                                <option key={m.id} value={m.id}>
                                    Módulo {m.order_index} · {m.short_name} ({m.levels_count} fases)
                                </option>
                            ))}
                        </select>

                        <input
                            type="number"
                            min="1"
                            max="30"
                            value={form.stage_number}
                            onChange={(e) => setForm({ ...form, stage_number: e.target.value })}
                            placeholder="Nº da Fase (vazio = próxima fase!)"
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        />

                        <input
                            value={form.discipline_label}
                            onChange={(e) => setForm({ ...form, discipline_label: e.target.value })}
                            placeholder="Disciplina no Mapa (ex: Freios)"
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        />
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <select
                            required
                            value={form.safety_track_id}
                            onChange={(e) => setForm({ ...form, safety_track_id: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        >
                            {cmsData.tracks.map((t) => (
                                <option key={t.id} value={t.id}>
                                    Tema: {t.name}
                                </option>
                            ))}
                        </select>
                        <select
                            value={form.modality}
                            onChange={(e) => setForm({ ...form, modality: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                        >
                            <option value="daily_scenario">Pergunta / Simulação (A, B, C)</option>
                            <option value="find_the_risk">Encontre o Risco (Hotspots)</option>
                        </select>
                        <input
                            type="number"
                            min="20"
                            max="250"
                            value={form.xp_reward}
                            onChange={(e) => setForm({ ...form, xp_reward: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                            placeholder="XP da Pergunta"
                        />
                    </div>

                    <input
                        required
                        value={form.title}
                        onChange={(e) => setForm({ ...form, title: e.target.value })}
                        placeholder="Título do Desafio"
                        className="w-full min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                    />
                    <textarea
                        required
                        rows={2}
                        value={form.scenario_context}
                        onChange={(e) => setForm({ ...form, scenario_context: e.target.value })}
                        placeholder="Contexto real da estrada / operação..."
                        className="w-full rounded-xl border border-zinc-300 p-3 text-xs text-zinc-900"
                    />
                    <input
                        required
                        value={form.question_prompt}
                        onChange={(e) => setForm({ ...form, question_prompt: e.target.value })}
                        placeholder="Pergunta exibida ao caminhoneiro..."
                        className="w-full min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-bold text-zinc-900"
                    />

                    {form.modality === 'daily_scenario' ? (
                        <div className="space-y-2">
                            <div className="text-[11px] font-black uppercase text-zinc-500">
                                Alternativas de Resposta (marque a bolinha da correta)
                            </div>
                            {form.options.map((opt, idx) => (
                                <div key={opt.option_key} className="flex items-center gap-2">
                                    <input
                                        type="radio"
                                        name="new_correct_opt"
                                        checked={opt.is_correct}
                                        onChange={() =>
                                            setForm({
                                                ...form,
                                                options: form.options.map((o, i) => ({
                                                    ...o,
                                                    is_correct: i === idx,
                                                    risk_level: i === idx ? 'safe' : 'critical',
                                                })),
                                            })
                                        }
                                        className="h-4 w-4 accent-emerald-600"
                                    />
                                    <span className="font-black text-xs text-zinc-800 w-5">{opt.option_key})</span>
                                    <input
                                        required
                                        value={opt.label}
                                        onChange={(e) => {
                                            const next = [...form.options];
                                            next[idx] = { ...next[idx], label: e.target.value };
                                            setForm({ ...form, options: next });
                                        }}
                                        placeholder={`Texto da alternativa ${opt.option_key}`}
                                        className="flex-1 min-h-[40px] rounded-xl border border-zinc-300 px-3 text-xs text-zinc-900"
                                    />
                                </div>
                            ))}
                        </div>
                    ) : (
                        <div className="space-y-2">
                            <div className="flex items-center gap-1.5 text-xs font-black text-[#F40009]">
                                <Crosshair className="h-4 w-4" />
                                Clique na imagem operacional para marcar os pontos de risco
                            </div>
                            <div
                                onClick={handleMapHotspotClick}
                                className="relative aspect-[16/9] w-full overflow-hidden rounded-2xl border-2 border-dashed border-[#F40009] cursor-crosshair"
                            >
                                <RiskInspectionSvg sceneKey="dock_risk_inspection" />
                                {form.hotspots.map((h, i) => (
                                    <span
                                        key={i}
                                        style={{ left: `${h.x_percent}%`, top: `${h.y_percent}%` }}
                                        className="absolute -translate-x-1/2 -translate-y-1/2 flex h-7 w-7 items-center justify-center rounded-full bg-[#F40009] text-white text-[10px] font-black ring-2 ring-white"
                                    >
                                        {i + 1}
                                    </span>
                                ))}
                            </div>
                        </div>
                    )}

                    <input
                        required
                        value={form.rtm_hop_reference}
                        onChange={(e) => setForm({ ...form, rtm_hop_reference: e.target.value })}
                        placeholder="Referência RTM / Norma de Estrada"
                        className="w-full min-h-[42px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                    />
                    <textarea
                        required
                        rows={2}
                        value={form.technical_explanation}
                        onChange={(e) => setForm({ ...form, technical_explanation: e.target.value })}
                        placeholder="Explicação técnica exibida após a resposta..."
                        className="w-full rounded-xl border border-zinc-300 p-3 text-xs text-zinc-900"
                    />

                    <button
                        type="submit"
                        disabled={saving}
                        className="btn-tactile-red min-h-[48px] rounded-2xl px-6 text-xs font-black text-white cursor-pointer"
                    >
                        {saving ? 'Publicando...' : 'SALVAR E PUBLICAR NO MAPA'}
                    </button>
                </form>
            )}

            {/* FORM 3: NEW WEEKLY MISSION / CAMPAIGN */}
            {activeForm === 'campaign' && (
                <form
                    onSubmit={submitCampaign}
                    className="rounded-3xl bg-white p-5 shadow-md border-2 border-zinc-900 space-y-3"
                >
                    <h4 className="text-sm font-black text-zinc-900">Nova Campanha &amp; Missão da Semana</h4>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input
                            required
                            placeholder="Nome da Campanha"
                            value={campaignForm.name}
                            onChange={(e) => setCampaignForm({ ...campaignForm, name: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                        />
                        <select
                            value={campaignForm.unit_id}
                            onChange={(e) => setCampaignForm({ ...campaignForm, unit_id: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                        >
                            <option value="">Todas as Unidades</option>
                            {units.map((u) => (
                                <option key={u.id} value={u.id}>
                                    {u.name}
                                </option>
                            ))}
                        </select>
                        <input
                            required
                            placeholder="Título da Missão Semanal"
                            value={campaignForm.mission_title}
                            onChange={(e) => setCampaignForm({ ...campaignForm, mission_title: e.target.value })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                        />
                        <input
                            type="number"
                            min="50"
                            max="500"
                            value={campaignForm.mission_xp_reward}
                            onChange={(e) => setCampaignForm({ ...campaignForm, mission_xp_reward: Number(e.target.value) })}
                            className="min-h-[44px] rounded-xl border border-zinc-300 px-3 text-xs font-semibold text-zinc-900"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={saving}
                        className="btn-tactile-red min-h-[44px] rounded-xl px-5 text-xs font-black text-white cursor-pointer"
                    >
                        {saving ? 'Publicando...' : 'PUBLICAR MISSÃO'}
                    </button>
                </form>
            )}

            {/* MODULES GRID OVERVIEW */}
            <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/80 space-y-3">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <h4 className="text-xs font-black uppercase tracking-wider text-zinc-500">
                        Módulos Configurados ({cmsData.modules.length}) — Clique para filtrar perguntas
                    </h4>
                    {filterModuleId && (
                        <button
                            type="button"
                            onClick={() => setFilterModuleId('')}
                            className="text-xs font-extrabold text-[#F40009] hover:underline cursor-pointer"
                        >
                            Mostrar todos
                        </button>
                    )}
                </div>

                <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                    {cmsData.modules.map((m) => {
                        const selected = String(filterModuleId) === String(m.id);
                        return (
                            <button
                                key={m.id}
                                type="button"
                                onClick={() => setFilterModuleId(selected ? '' : String(m.id))}
                                className={`rounded-2xl p-3 text-left border-2 transition cursor-pointer ${
                                    selected
                                        ? 'border-[#F40009] bg-red-50/50 shadow-sm'
                                        : 'border-zinc-200 bg-zinc-50 hover:border-zinc-400'
                                }`}
                            >
                                <div className="flex items-center justify-between">
                                    <span className="text-lg">{m.emoji}</span>
                                    <span
                                        className="h-3 w-3 rounded-full"
                                        style={{ backgroundColor: m.accent_hex }}
                                    />
                                </div>
                                <div className="mt-1 text-[10px] font-black uppercase text-zinc-400">
                                    Módulo {m.order_index} · {m.levels_count} níveis
                                </div>
                                <div className="text-xs font-black text-zinc-900 truncate">{m.short_name}</div>
                            </button>
                        );
                    })}
                </div>
            </div>

            {/* QUESTIONS & ANSWERS LIST WITH INLINE EDIT */}
            <div className="rounded-3xl bg-white p-5 shadow-sm border border-zinc-200/80 space-y-3">
                <h4 className="text-xs font-black uppercase tracking-wider text-zinc-500">
                    Banco de Perguntas e Respostas ({filteredChallenges.length})
                </h4>

                <div className="space-y-2 max-h-[460px] overflow-y-auto pr-1">
                    {filteredChallenges.map((ch) => (
                        <div
                            key={ch.id}
                            className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-2xl bg-zinc-50 px-4 py-3 border border-zinc-200/70"
                        >
                            <div className="min-w-0">
                                <div className="flex flex-wrap items-center gap-1.5 text-[10px] font-black">
                                    <span className="rounded bg-zinc-900 px-1.5 py-0.5 text-white">
                                        {ch.code} · v{ch.version}
                                    </span>
                                    {ch.game_module && (
                                        <span className="rounded bg-red-100 px-1.5 py-0.5 text-[#F40009]">
                                            Mód.{ch.game_module.order_index} · Nv.{ch.stage_number} ({ch.discipline_label || ch.game_module.short_name})
                                        </span>
                                    )}
                                    <span className="rounded bg-zinc-200 px-1.5 py-0.5 text-zinc-700">
                                        +{ch.xp_reward} XP
                                    </span>
                                </div>
                                <div className="mt-1 text-sm font-black text-zinc-900">{ch.title}</div>
                                <div className="text-[11px] text-zinc-500 truncate">{ch.question_prompt}</div>
                            </div>

                            <button
                                type="button"
                                onClick={() => setEditingChallenge(JSON.parse(JSON.stringify(ch)))}
                                className="shrink-0 inline-flex items-center gap-1 rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-bold text-zinc-800 hover:border-[#F40009] hover:text-[#F40009] cursor-pointer"
                            >
                                <Pencil className="h-3.5 w-3.5" />
                                Editar Pergunta/Respostas
                            </button>
                        </div>
                    ))}
                </div>
            </div>

            {/* EDIT QUESTION & ANSWERS MODAL */}
            {editingChallenge && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
                    <form
                        onSubmit={submitEditChallenge}
                        className="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl bg-white p-5 shadow-2xl space-y-3.5 text-zinc-900"
                    >
                        <div className="flex items-center justify-between border-b border-zinc-100 pb-3">
                            <div>
                                <span className="text-[10px] font-black uppercase text-[#F40009]">
                                    Editar {editingChallenge.code}
                                </span>
                                <h4 className="text-base font-black">Editar Pergunta &amp; Respostas</h4>
                            </div>
                            <button
                                type="button"
                                onClick={() => setEditingChallenge(null)}
                                className="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 cursor-pointer"
                            >
                                <X className="h-4 w-4" />
                            </button>
                        </div>

                        <input
                            required
                            value={editingChallenge.title}
                            onChange={(e) => setEditingChallenge({ ...editingChallenge, title: e.target.value })}
                            className="w-full min-h-[42px] rounded-xl border border-zinc-300 px-3 text-xs font-bold"
                            placeholder="Título"
                        />
                        <input
                            value={editingChallenge.discipline_label || ''}
                            onChange={(e) => setEditingChallenge({ ...editingChallenge, discipline_label: e.target.value })}
                            className="w-full min-h-[42px] rounded-xl border border-zinc-300 px-3 text-xs font-bold"
                            placeholder="Nome da Disciplina no Mapa"
                        />
                        <textarea
                            required
                            rows={2}
                            value={editingChallenge.question_prompt}
                            onChange={(e) => setEditingChallenge({ ...editingChallenge, question_prompt: e.target.value })}
                            className="w-full rounded-xl border border-zinc-300 p-3 text-xs font-semibold"
                        />

                        {(editingChallenge.options || []).length > 0 && (
                            <div className="space-y-2">
                                <div className="text-[11px] font-black uppercase text-zinc-500">
                                    Respostas (selecione a correta)
                                </div>
                                {editingChallenge.options.map((opt, idx) => (
                                    <div key={opt.option_key} className="flex items-center gap-2">
                                        <input
                                            type="radio"
                                            name="edit_correct_opt"
                                            checked={Boolean(opt.is_correct)}
                                            onChange={() =>
                                                setEditingChallenge({
                                                    ...editingChallenge,
                                                    options: editingChallenge.options.map((o, i) => ({
                                                        ...o,
                                                        is_correct: i === idx,
                                                    })),
                                                })
                                            }
                                            className="h-4 w-4 accent-emerald-600"
                                        />
                                        <span className="text-xs font-black w-5">{opt.option_key})</span>
                                        <input
                                            required
                                            value={opt.label}
                                            onChange={(e) => {
                                                const next = [...editingChallenge.options];
                                                next[idx] = { ...next[idx], label: e.target.value };
                                                setEditingChallenge({ ...editingChallenge, options: next });
                                            }}
                                            className="flex-1 min-h-[38px] rounded-xl border border-zinc-300 px-3 text-xs"
                                        />
                                    </div>
                                ))}
                            </div>
                        )}

                        <textarea
                            required
                            rows={2}
                            value={editingChallenge.technical_explanation}
                            onChange={(e) =>
                                setEditingChallenge({ ...editingChallenge, technical_explanation: e.target.value })
                            }
                            className="w-full rounded-xl border border-zinc-300 p-3 text-xs"
                            placeholder="Explicação técnica RTM/HOP"
                        />

                        <button
                            type="submit"
                            disabled={saving}
                            className="btn-tactile-red w-full min-h-[48px] rounded-2xl text-xs font-black text-white cursor-pointer"
                        >
                            {saving ? 'Salvando...' : 'SALVAR ALTERAÇÕES'}
                        </button>
                    </form>
                </div>
            )}
        </div>
    );
}

import React, { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    ShieldCheck,
    KeyRound,
    UserPlus,
    LogIn,
    Building2,
    Briefcase,
    Clock,
    CheckCircle2,
    Sparkles,
    AlertCircle,
    Leaf,
    HelpCircle,
    ArrowRight,
    Truck,
} from 'lucide-react';
import { api } from '../lib/api';

const REGISTER_GUIDE_STEPS = [
    {
        num: '1',
        title: 'Digite seu CTR e Nome',
        desc: 'Informe sua matrícula (CTR) e seu nome completo. Só os 4 últimos números do CPF já bastam.',
    },
    {
        num: '2',
        title: 'Selecione Unidade e Função',
        desc: 'Escolha o seu CDD/Unidade e se você é Motorista, Ajudante, Operador ou Liderança.',
    },
    {
        num: '3',
        title: 'Crie seu PIN de 4 números',
        desc: 'Escolha uma senha curta de 4 dígitos para entrar sempre rápido — em 30 segundos você já está jogando!',
    },
];

export function AuthScreen({ onAuthenticated }) {
    const [mode, setMode] = useState('login'); // 'login' | 'register'
    const [showGuide, setShowGuide] = useState(false);
    const [guideStep, setGuideStep] = useState(0);
    const [meta, setMeta] = useState({ units: [], roles: [], shifts: [], demo_accounts: [] });
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    // Login state
    const [ctrCode, setCtrCode] = useState('CTR-10482');
    const [credential, setCredential] = useState('1234');
    const [remember, setRemember] = useState(true);

    // Registration state
    const [regForm, setRegForm] = useState({
        ctr_code: '',
        name: '',
        cpf: '',
        pin: '',
        unit_id: '',
        job_role_id: '',
        shift: 'manha',
    });

    useEffect(() => {
        api.getOnboardingMeta()
            .then((data) => {
                setMeta(data);
                setRegForm((prev) => ({
                    ...prev,
                    unit_id: data.units?.[0]?.id ? String(data.units[0].id) : '',
                    job_role_id: data.roles?.[0]?.id ? String(data.roles[0].id) : '',
                }));
            })
            .catch(() => undefined);
    }, []);

    const handleLogin = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        try {
            const res = await api.login({
                ctr_code: ctrCode,
                credential,
                remember,
            });
            onAuthenticated(res.user);
        } catch (err) {
            setError(err.message || 'Não foi possível entrar. Verifique seu CTR e PIN/CPF.');
        } finally {
            setLoading(false);
        }
    };

    const handleRegister = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);
        try {
            const res = await api.register({
                ...regForm,
                unit_id: Number(regForm.unit_id),
                job_role_id: Number(regForm.job_role_id),
                remember,
            });
            onAuthenticated(res.user);
        } catch (err) {
            setError(err.message || 'Verifique os campos obrigatórios para ativar seu CTR.');
        } finally {
            setLoading(false);
        }
    };

    const quickLogin = async (demoCtr, demoPin) => {
        setCtrCode(demoCtr);
        setCredential(demoPin);
        setError('');
        setLoading(true);
        try {
            const res = await api.login({ ctr_code: demoCtr, credential: demoPin, remember: true });
            onAuthenticated(res.user);
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const openRegisterWithGuide = () => {
        setMode('register');
        setShowGuide(true);
        setGuideStep(0);
        setError('');
    };

    return (
        <div className="min-h-screen bg-[#F7F7F8] text-[#141416] flex flex-col">
            {/* SLIM COCA-COLA TOPBAR (inspired by reference image #1) */}
            <header className="w-full bg-white border-b border-zinc-200/80 sticky top-0 z-20">
                <div className="mx-auto max-w-6xl px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
                    <div className="flex items-center gap-2.5">
                        <span className="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#F40009] text-white shadow-sm">
                            <ShieldCheck className="h-5 w-5" />
                        </span>
                        <div className="leading-tight">
                            <div className="text-sm font-black tracking-tight text-[#141416]">
                                LOG TRF <span className="text-[#F40009]">SEGURANÇA</span>
                            </div>
                            <div className="text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                                Uberlândia Refrescos · Coca-Cola
                            </div>
                        </div>
                    </div>

                    <div className="flex items-center gap-1.5 sm:gap-2">
                        <button
                            type="button"
                            onClick={() => {
                                setMode('login');
                                setShowGuide(false);
                                setError('');
                            }}
                            className={`rounded-full px-3.5 py-1.5 text-xs font-bold transition cursor-pointer ${
                                mode === 'login'
                                    ? 'bg-[#F40009] text-white shadow-sm'
                                    : 'text-zinc-600 hover:bg-zinc-100'
                            }`}
                        >
                            Entrar
                        </button>
                        <button
                            type="button"
                            onClick={openRegisterWithGuide}
                            className={`rounded-full px-3.5 py-1.5 text-xs font-bold transition cursor-pointer border ${
                                mode === 'register'
                                    ? 'border-[#F40009] bg-red-50 text-[#F40009]'
                                    : 'border-zinc-200 text-zinc-700 hover:border-zinc-400'
                            }`}
                        >
                            Primeiro Acesso
                        </button>
                        <button
                            type="button"
                            onClick={() => setShowGuide((g) => !g)}
                            className="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 text-xs font-extrabold text-emerald-700 hover:bg-emerald-100 transition cursor-pointer"
                        >
                            <HelpCircle className="h-3.5 w-3.5" />
                            Como cadastrar?
                        </button>
                    </div>
                </div>
            </header>

            {/* MAIN SPLIT-SCREEN HERO + SLIM WHITE FORM */}
            <main className="flex-1 flex items-center justify-center px-4 py-6 sm:py-10">
                <motion.div
                    initial={{ opacity: 0, y: 14 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.35 }}
                    className="w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-[0_24px_70px_-20px_rgba(20,20,22,0.16)] border border-zinc-200/80 grid grid-cols-1 lg:grid-cols-12"
                >
                    {/* LEFT ILLUSTRATED COCA-COLA PANEL (exact visual rhythm of Reference Image #1!) */}
                    <div className="lg:col-span-6 relative overflow-hidden bg-gradient-to-br from-[#F40009] via-[#E50914] to-[#C40007] p-7 sm:p-10 text-white flex flex-col justify-between min-h-[290px] lg:min-h-[580px]">
                        {/* Decorative Soft White Clouds & Eco Leaves (like Reference #1) */}
                        <svg
                            viewBox="0 0 420 420"
                            className="pointer-events-none absolute inset-0 h-full w-full opacity-20"
                            preserveAspectRatio="xMidYMid slice"
                        >
                            <g fill="#FFFFFF">
                                <circle cx="72" cy="84" r="34" />
                                <circle cx="104" cy="74" r="42" />
                                <circle cx="142" cy="88" r="28" />
                                <circle cx="330" cy="340" r="38" />
                                <circle cx="368" cy="332" r="44" />
                            </g>
                            <path
                                d="M40 365 Q95 315 160 355 T310 340"
                                fill="none"
                                stroke="#FFFFFF"
                                strokeWidth="3"
                                strokeDasharray="8 8"
                            />
                        </svg>

                        {/* Top Brand Pill */}
                        <div className="relative z-10 flex items-center justify-between gap-2">
                            <span className="inline-flex items-center gap-1.5 rounded-full bg-white/18 px-3.5 py-1.5 text-[11px] font-black uppercase tracking-wider backdrop-blur-sm">
                                <Truck className="h-3.5 w-3.5" />
                                Segurança em Jogo
                            </span>
                            <span className="inline-flex items-center gap-1 rounded-full bg-emerald-400/95 px-3 py-1 text-[10px] font-black uppercase text-[#0F1C2E] shadow-sm">
                                <Leaf className="h-3 w-3" />
                                ESG &amp; Frota Limpa
                            </span>
                        </div>

                        {/* Center Protagonist: Our Friendly 3D Truck Driver Mascot in Clean White Ring */}
                        <div className="relative z-10 my-6 flex flex-col items-center text-center">
                            <motion.div
                                animate={{ y: [0, -7, 0] }}
                                transition={{ duration: 3, repeat: Infinity, ease: 'easeInOut' }}
                                className="relative"
                            >
                                <div className="h-40 w-40 sm:h-52 sm:w-52 rounded-full bg-white p-2 shadow-2xl ring-8 ring-white/20">
                                    <img
                                        src="/images/avatar-motorista.jpg"
                                        alt="Motorista Guardião Coca-Cola"
                                        className="h-full w-full rounded-full object-cover"
                                    />
                                </div>
                                {/* Eco Leaf Floating Badge */}
                                <span className="absolute -left-2 bottom-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-lg ring-4 ring-white">
                                    <Leaf className="h-6 w-6" />
                                </span>
                                {/* Safety Shield Floating Badge */}
                                <span className="absolute -right-2 top-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#141416] text-amber-400 shadow-lg ring-4 ring-white">
                                    <ShieldCheck className="h-6 w-6" />
                                </span>
                            </motion.div>

                            <h2 className="mt-5 text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                                Aprender, Decidir <br />
                                <span className="text-red-100">e Proteger na Rota</span>
                            </h2>
                            <p className="mt-2 max-w-xs text-xs sm:text-sm font-medium text-red-50/90 leading-relaxed">
                                Missões semanais de direção segura, percepção de riscos e sustentabilidade ambiental em 3 minutos por dia.
                            </p>
                        </div>

                        {/* Bottom Value Pillars */}
                        <div className="relative z-10 grid grid-cols-3 gap-2 pt-2 text-center">
                            <div className="rounded-2xl bg-black/18 px-2 py-2 backdrop-blur-sm">
                                <div className="text-xs font-black">RTM &amp; HOP</div>
                                <div className="text-[10px] text-red-100">Trânsito Seguro</div>
                            </div>
                            <div className="rounded-2xl bg-black/18 px-2 py-2 backdrop-blur-sm">
                                <div className="text-xs font-black">Eco-Pontos</div>
                                <div className="text-[10px] text-red-100">Sustentabilidade</div>
                            </div>
                            <div className="rounded-2xl bg-black/18 px-2 py-2 backdrop-blur-sm">
                                <div className="text-xs font-black">3–5 min</div>
                                <div className="text-[10px] text-red-100">Celular e PC</div>
                            </div>
                        </div>
                    </div>

                    {/* RIGHT SLIM WHITE FORM PANEL (Clean, High-Clarity Color Psychology) */}
                    <div className="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-center bg-white">
                        {/* Marketing Headline (Two-Tone Clean Typography like Reference #1) */}
                        <div className="mb-5">
                            <h1 className="text-2xl sm:text-3xl font-black tracking-tight text-[#141416] leading-tight">
                                <span className="text-[#F40009]">
                                    {mode === 'login' ? 'Dirigir seguro' : 'Comece agora'}
                                </span>{' '}
                                {mode === 'login' ? 'é cuidar da vida.' : 'em 3 passos simples.'}
                            </h1>
                            <p className="mt-1.5 text-xs sm:text-sm text-zinc-500">
                                {mode === 'login'
                                    ? 'Entre com seu CTR e PIN para continuar sua jornada no mapa.'
                                    : 'Cadastre seu CTR uma única vez e libere suas missões semanais.'}
                            </p>
                        </div>

                        {/* INTERACTIVE STEP-BY-STEP REGISTRATION TUTORIAL HELPER */}
                        <div className="mb-4">
                            <button
                                type="button"
                                onClick={() => setShowGuide((g) => !g)}
                                className="w-full flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50/70 px-4 py-2.5 text-left hover:bg-emerald-50 transition cursor-pointer"
                            >
                                <span className="flex items-center gap-2 text-xs font-extrabold text-emerald-800">
                                    <HelpCircle className="h-4 w-4 text-emerald-600 shrink-0" />
                                    {showGuide
                                        ? 'Ocultar guia passo a passo'
                                        : 'Precisa de ajuda? Veja o tutorial rápido para cadastrar'}
                                </span>
                                <span className="text-[11px] font-black text-emerald-700">
                                    {showGuide ? 'Fechar' : 'Abrir'}
                                </span>
                            </button>

                            <AnimatePresence>
                                {showGuide && (
                                    <motion.div
                                        initial={{ opacity: 0, height: 0 }}
                                        animate={{ opacity: 1, height: 'auto' }}
                                        exit={{ opacity: 0, height: 0 }}
                                        className="overflow-hidden"
                                    >
                                        <div className="mt-2.5 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 space-y-3">
                                            <div className="flex items-center gap-3">
                                                <img
                                                    src="/images/avatar-motorista.jpg"
                                                    alt="Guia de Cadastro"
                                                    className="h-11 w-11 rounded-full object-cover ring-2 ring-[#F40009] shrink-0"
                                                />
                                                <div className="text-xs">
                                                    <div className="font-black text-[#141416]">
                                                        Passo {REGISTER_GUIDE_STEPS[guideStep].num} de 3 ·{' '}
                                                        <span className="text-[#F40009]">
                                                            {REGISTER_GUIDE_STEPS[guideStep].title}
                                                        </span>
                                                    </div>
                                                    <p className="text-zinc-600 mt-0.5 leading-snug">
                                                        {REGISTER_GUIDE_STEPS[guideStep].desc}
                                                    </p>
                                                </div>
                                            </div>

                                            <div className="flex items-center justify-between pt-1">
                                                <div className="flex gap-1.5">
                                                    {REGISTER_GUIDE_STEPS.map((st, idx) => (
                                                        <button
                                                            key={st.num}
                                                            type="button"
                                                            onClick={() => setGuideStep(idx)}
                                                            className={`h-2 rounded-full transition-all cursor-pointer ${
                                                                idx === guideStep
                                                                    ? 'w-6 bg-[#F40009]'
                                                                    : 'w-2 bg-zinc-300'
                                                            }`}
                                                        />
                                                    ))}
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        if (guideStep < REGISTER_GUIDE_STEPS.length - 1) {
                                                            setGuideStep((s) => s + 1);
                                                        } else {
                                                            setMode('register');
                                                            setShowGuide(false);
                                                        }
                                                    }}
                                                    className="inline-flex items-center gap-1 rounded-xl bg-[#141416] px-3 py-1.5 text-[11px] font-black text-white hover:bg-[#F40009] transition cursor-pointer"
                                                >
                                                    {guideStep < 2 ? 'Próximo passo' : 'Ir para Cadastro'}
                                                    <ArrowRight className="h-3.5 w-3.5" />
                                                </button>
                                            </div>
                                        </div>
                                    </motion.div>
                                )}
                            </AnimatePresence>
                        </div>

                        {/* Slim Segmented Switch */}
                        <div className="grid grid-cols-2 gap-1.5 rounded-2xl bg-zinc-100 p-1 mb-5">
                            <button
                                type="button"
                                onClick={() => {
                                    setMode('login');
                                    setError('');
                                }}
                                className={`flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                                    mode === 'login'
                                        ? 'bg-white text-[#141416] shadow-sm'
                                        : 'text-zinc-500 hover:text-zinc-800'
                                }`}
                            >
                                <LogIn className="h-4 w-4 text-[#F40009]" />
                                Já tenho CTR
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    setMode('register');
                                    setError('');
                                }}
                                className={`flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl text-xs font-extrabold transition cursor-pointer ${
                                    mode === 'register'
                                        ? 'bg-white text-[#141416] shadow-sm'
                                        : 'text-zinc-500 hover:text-zinc-800'
                                }`}
                            >
                                <UserPlus className="h-4 w-4 text-emerald-600" />
                                Primeiro Acesso
                            </button>
                        </div>

                        {error && (
                            <motion.div
                                initial={{ opacity: 0, y: -4 }}
                                animate={{ opacity: 1, y: 0 }}
                                className="mb-4 flex items-start gap-2 rounded-2xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700"
                            >
                                <AlertCircle className="h-4 w-4 shrink-0 mt-0.5" />
                                <span>{error}</span>
                            </motion.div>
                        )}

                        <AnimatePresence mode="wait">
                            {mode === 'login' ? (
                                <motion.form
                                    key="login"
                                    initial={{ opacity: 0, x: -8 }}
                                    animate={{ opacity: 1, x: 0 }}
                                    exit={{ opacity: 0, x: 8 }}
                                    transition={{ duration: 0.16 }}
                                    onSubmit={handleLogin}
                                    className="space-y-3.5"
                                >
                                    <div>
                                        <label className="block text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-1">
                                            CTR / Matrícula
                                        </label>
                                        <input
                                            type="text"
                                            required
                                            value={ctrCode}
                                            onChange={(e) => setCtrCode(e.target.value)}
                                            placeholder="Ex: CTR-10482"
                                            className="w-full min-h-[48px] rounded-xl border border-zinc-300 bg-white px-4 text-sm font-bold text-zinc-900 outline-none focus:border-[#F40009] focus:ring-4 focus:ring-red-500/10 transition"
                                        />
                                    </div>

                                    <div>
                                        <label className="block text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-1">
                                            PIN (4 dígitos) ou 4 finais do CPF
                                        </label>
                                        <div className="relative">
                                            <KeyRound className="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" />
                                            <input
                                                type="password"
                                                inputMode="numeric"
                                                required
                                                value={credential}
                                                onChange={(e) => setCredential(e.target.value)}
                                                placeholder="••••"
                                                className="w-full min-h-[48px] rounded-xl border border-zinc-300 bg-white pl-10 pr-4 text-sm font-bold tracking-widest text-zinc-900 outline-none focus:border-[#F40009] focus:ring-4 focus:ring-red-500/10 transition"
                                            />
                                        </div>
                                    </div>

                                    <label className="flex items-center justify-between text-xs text-zinc-600 cursor-pointer py-1">
                                        <span className="font-medium">Manter conectado neste aparelho</span>
                                        <input
                                            type="checkbox"
                                            checked={remember}
                                            onChange={(e) => setRemember(e.target.checked)}
                                            className="h-4 w-4 accent-[#F40009] rounded"
                                        />
                                    </label>

                                    <button
                                        type="submit"
                                        disabled={loading}
                                        className="btn-tactile-red w-full min-h-[52px] rounded-xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 disabled:opacity-60 cursor-pointer"
                                    >
                                        {loading ? 'Entrando...' : 'ENTRAR NO JOGO'}
                                        <ArrowRight className="h-4 w-4" />
                                    </button>

                                    {/* Clean Quick Demo Buttons — 3 Distinct CTR Roles */}
                                    <div className="pt-4 mt-2 border-t border-zinc-100">
                                        <p className="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400 mb-2 flex items-center gap-1">
                                            <Sparkles className="h-3.5 w-3.5 text-[#F40009]" />
                                            Acesso Rápido por CTR (Motorista · Gestor · Gestor Supremo)
                                        </p>
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                            <button
                                                type="button"
                                                disabled={loading}
                                                onClick={() => quickLogin('CTR-10482', '1234')}
                                                className="min-h-[48px] flex items-center justify-between rounded-xl border border-zinc-200 bg-zinc-50/80 px-3 py-2 text-left hover:border-[#F40009] hover:bg-red-50/40 transition cursor-pointer"
                                            >
                                                <div className="min-w-0">
                                                    <div className="text-[11px] font-black text-zinc-900 truncate">
                                                        🚚 Motorista
                                                    </div>
                                                    <div className="text-[10px] text-zinc-500">CTR-10482</div>
                                                </div>
                                                <span className="rounded-lg bg-[#F40009] px-1.5 py-0.5 text-[9px] font-black text-white">
                                                    JOGO
                                                </span>
                                            </button>

                                            <button
                                                type="button"
                                                disabled={loading}
                                                onClick={() => quickLogin('CTR-90001', '9000')}
                                                className="min-h-[48px] flex items-center justify-between rounded-xl border border-zinc-200 bg-zinc-50/80 px-3 py-2 text-left hover:border-zinc-900 hover:bg-zinc-100 transition cursor-pointer"
                                            >
                                                <div className="min-w-0">
                                                    <div className="text-[11px] font-black text-zinc-900 truncate">
                                                        🛡️ Gestor
                                                    </div>
                                                    <div className="text-[10px] text-zinc-500">CTR-90001</div>
                                                </div>
                                                <span className="rounded-lg bg-[#141416] px-1.5 py-0.5 text-[9px] font-black text-white">
                                                    BI/CMS
                                                </span>
                                            </button>

                                            <button
                                                type="button"
                                                disabled={loading}
                                                onClick={() => quickLogin('CTR-00001', '0000')}
                                                className="min-h-[48px] flex items-center justify-between rounded-xl border border-amber-300 bg-amber-50/70 px-3 py-2 text-left hover:border-amber-500 hover:bg-amber-100/70 transition cursor-pointer"
                                            >
                                                <div className="min-w-0">
                                                    <div className="text-[11px] font-black text-amber-950 truncate">
                                                        👑 Supremo
                                                    </div>
                                                    <div className="text-[10px] text-amber-800">CTR-00001</div>
                                                </div>
                                                <span className="rounded-lg bg-amber-400 px-1.5 py-0.5 text-[9px] font-black text-[#141416]">
                                                    CTRs
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </motion.form>
                            ) : (
                                <motion.form
                                    key="register"
                                    initial={{ opacity: 0, x: 8 }}
                                    animate={{ opacity: 1, x: 0 }}
                                    exit={{ opacity: 0, x: -8 }}
                                    transition={{ duration: 0.16 }}
                                    onSubmit={handleRegister}
                                    className="space-y-3"
                                >
                                    <div className="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label className="block text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                1. CTR / Matrícula
                                            </label>
                                            <input
                                                type="text"
                                                required
                                                value={regForm.ctr_code}
                                                onChange={(e) => setRegForm({ ...regForm, ctr_code: e.target.value })}
                                                placeholder="Ex: 45012"
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-sm font-bold outline-none focus:border-[#F40009]"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                CPF (ou 4 finais)
                                            </label>
                                            <input
                                                type="text"
                                                required
                                                value={regForm.cpf}
                                                onChange={(e) => setRegForm({ ...regForm, cpf: e.target.value })}
                                                placeholder="Ex: 8842"
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-sm font-bold outline-none focus:border-[#F40009]"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label className="block text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                            Nome Completo
                                        </label>
                                        <input
                                            type="text"
                                            required
                                            value={regForm.name}
                                            onChange={(e) => setRegForm({ ...regForm, name: e.target.value })}
                                            placeholder="Como gosta de ser chamado na rota"
                                            className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-sm font-bold outline-none focus:border-[#F40009]"
                                        />
                                    </div>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        <div>
                                            <label className="flex items-center gap-1 text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                <Building2 className="h-3 w-3" />
                                                2. Unidade / CDD
                                            </label>
                                            <select
                                                required
                                                value={regForm.unit_id}
                                                onChange={(e) => setRegForm({ ...regForm, unit_id: e.target.value })}
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-xs font-bold outline-none focus:border-[#F40009]"
                                            >
                                                {meta.units.map((u) => (
                                                    <option key={u.id} value={u.id}>
                                                        {u.name}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>

                                        <div>
                                            <label className="flex items-center gap-1 text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                <Briefcase className="h-3 w-3" />
                                                Função
                                            </label>
                                            <select
                                                required
                                                value={regForm.job_role_id}
                                                onChange={(e) => setRegForm({ ...regForm, job_role_id: e.target.value })}
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-xs font-bold outline-none focus:border-[#F40009]"
                                            >
                                                {meta.roles.map((r) => (
                                                    <option key={r.id} value={r.id}>
                                                        {r.name}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                    </div>

                                    <div className="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label className="flex items-center gap-1 text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                <Clock className="h-3 w-3" />
                                                Turno
                                            </label>
                                            <select
                                                value={regForm.shift}
                                                onChange={(e) => setRegForm({ ...regForm, shift: e.target.value })}
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-xs font-bold outline-none focus:border-[#F40009]"
                                            >
                                                {meta.shifts.map((s) => (
                                                    <option key={s.value} value={s.value}>
                                                        {s.label}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-[10px] font-bold uppercase text-zinc-500 mb-1">
                                                3. Criar PIN (4 dígitos)
                                            </label>
                                            <input
                                                type="password"
                                                inputMode="numeric"
                                                required
                                                minLength={4}
                                                value={regForm.pin}
                                                onChange={(e) => setRegForm({ ...regForm, pin: e.target.value })}
                                                placeholder="Ex: 4321"
                                                className="w-full min-h-[44px] rounded-xl border border-zinc-300 bg-white px-3 text-sm font-bold tracking-widest outline-none focus:border-[#F40009]"
                                            />
                                        </div>
                                    </div>

                                    <button
                                        type="submit"
                                        disabled={loading}
                                        className="btn-tactile-red w-full min-h-[50px] rounded-xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <CheckCircle2 className="h-5 w-5" />
                                        {loading ? 'Criando acesso...' : 'CRIAR MEU ACESSO E COMEÇAR'}
                                    </button>
                                </motion.form>
                            )}
                        </AnimatePresence>
                    </div>
                </motion.div>
            </main>

            {/* SLIM CHARCOAL CORPORATE FOOTER (exact bottom bar cue from Reference Image #1) */}
            <footer className="w-full bg-[#141416] text-zinc-400 py-3 px-4">
                <div className="mx-auto max-w-6xl flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold">
                    <span>
                        <strong className="text-white">LOG TRF · Uberlândia Refrescos</strong> — Coca-Cola Brasil
                    </span>
                    <span className="flex items-center gap-3">
                        <span className="text-emerald-400">🌿 Um Mundo Sem Resíduos · ESG</span>
                        <span className="hidden sm:inline">PWA Mobile &amp; Web</span>
                    </span>
                </div>
            </footer>
        </div>
    );
}

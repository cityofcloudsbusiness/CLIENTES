import React, { useEffect, useRef, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    ScanEye,
    CheckCircle2,
    AlertTriangle,
    Sparkles,
    ShieldCheck,
    RotateCcw,
} from 'lucide-react';
import { RiskInspectionSvg } from './AnimatedScenes';
import { api } from '../lib/api';
import { generateAttemptUuid } from '../lib/offlineQueue';

export function FindTheRiskView({ challenges = [], onCompleted }) {
    const [activeIdx, setActiveIdx] = useState(0);
    const [foundIds, setFoundIds] = useState([]);
    const [lastFeedback, setLastFeedback] = useState(null);
    const [missRipple, setMissRipple] = useState(null);
    const [submissionResult, setSubmissionResult] = useState(null);
    const [submitting, setSubmitting] = useState(false);
    const startedAtRef = useRef(Date.now());

    const activeChallenge = challenges[activeIdx] || null;
    const hotspots = activeChallenge?.hotspots || [];

    useEffect(() => {
        setFoundIds([]);
        setLastFeedback(null);
        setSubmissionResult(null);
        startedAtRef.current = Date.now();
    }, [activeChallenge?.id]);

    if (!activeChallenge) {
        return (
            <div className="rounded-3xl bg-white p-8 text-center text-sm text-zinc-500 shadow-sm">
                Carregando cenários de "Encontre o Risco"...
            </div>
        );
    }

    const handleCanvasClick = (e) => {
        if (submissionResult) {
            return;
        }
        const rect = e.currentTarget.getBoundingClientRect();
        const clickX = ((e.clientX - rect.left) / rect.width) * 100;
        const clickY = ((e.clientY - rect.top) / rect.height) * 100;

        // Find closest unfound hotspot within touch radius (ergonomic tolerance)
        const hit = hotspots.find((h) => {
            if (foundIds.includes(h.id)) {
                return false;
            }
            const dx = h.x_percent - clickX;
            const dy = h.y_percent - clickY;
            const distance = Math.sqrt(dx * dx + dy * dy);
            return distance <= Math.max(10.5, h.radius_percent + 2);
        });

        if (hit) {
            const nextFound = [...foundIds, hit.id];
            setFoundIds(nextFound);
            setLastFeedback(hit);
            setMissRipple(null);

            if (nextFound.length === hotspots.length) {
                finishInspection(nextFound);
            }
        } else {
            setMissRipple({ x: clickX, y: clickY, id: Date.now() });
        }
    };

    const finishInspection = async (idsToSubmit = foundIds) => {
        if (submitting || submissionResult) {
            return;
        }
        setSubmitting(true);
        const hesitationSeconds = Math.max(5, Math.round((Date.now() - startedAtRef.current) / 1000));
        try {
            const res = await api.submitAttempt(activeChallenge.id, {
                found_hotspot_ids: idsToSubmit,
                hesitation_seconds: hesitationSeconds,
                client_attempt_uuid: generateAttemptUuid(),
            });
            setSubmissionResult(res);
            onCompleted?.(res);
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="space-y-4 pb-24">
            {/* Scene Selector Pills */}
            <div className="flex items-center gap-2 overflow-x-auto pb-1">
                {challenges.map((ch, idx) => (
                    <button
                        key={ch.id}
                        type="button"
                        onClick={() => setActiveIdx(idx)}
                        className={`shrink-0 min-h-[42px] rounded-2xl px-4 text-xs font-extrabold transition cursor-pointer ${
                            idx === activeIdx
                                ? 'bg-[#F40009] text-white shadow-sm'
                                : 'bg-white text-zinc-700 border border-zinc-200 hover:border-zinc-400'
                        }`}
                    >
                        Cena {idx + 1}: {ch.title}
                    </button>
                ))}
            </div>

            {/* Interactive Inspection Card */}
            <div className="rounded-3xl bg-white p-4 sm:p-5 shadow-md border border-zinc-200/80 space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span className="inline-flex items-center gap-1.5 text-[11px] font-black uppercase tracking-wider text-[#F40009]">
                            <ScanEye className="h-4 w-4" />
                            Modalidade 2 · Percepção Visual Interativa
                        </span>
                        <h2 className="text-lg font-black text-zinc-900">{activeChallenge.title}</h2>
                    </div>

                    <div className="rounded-2xl bg-[#1E1E1E] px-3.5 py-2 text-xs font-black text-white">
                        {foundIds.length} / {hotspots.length} Riscos Encontrados
                    </div>
                </div>

                <p className="text-xs text-zinc-600">{activeChallenge.question_prompt}</p>

                {/* Touch Interactive Visual Canvas */}
                <div
                    onClick={handleCanvasClick}
                    className="relative aspect-[16/9] w-full overflow-hidden rounded-2xl border-2 border-zinc-800 bg-zinc-900 cursor-crosshair select-none touch-manipulation"
                >
                    <RiskInspectionSvg sceneKey={activeChallenge.media_url || 'dock_risk_inspection'} />

                    {/* Subtle Radar Hints (pulsing dots) & Found Markers */}
                    {hotspots.map((h) => {
                        const isFound = foundIds.includes(h.id);
                        return (
                            <div
                                key={h.id}
                                style={{ left: `${h.x_percent}%`, top: `${h.y_percent}%` }}
                                className="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2"
                            >
                                {isFound ? (
                                    <motion.div
                                        initial={{ scale: 0.4, opacity: 0 }}
                                        animate={{ scale: 1, opacity: 1 }}
                                        className="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg ring-4 ring-emerald-300/60"
                                    >
                                        <CheckCircle2 className="h-6 w-6" />
                                    </motion.div>
                                ) : (
                                    <div className="relative flex h-9 w-9 items-center justify-center">
                                        <span className="animate-pulse-ring absolute inset-0 rounded-full border-2 border-amber-400/70" />
                                        <span className="h-2.5 w-2.5 rounded-full bg-amber-400/80 shadow" />
                                    </div>
                                )}
                            </div>
                        );
                    })}

                    {/* Tap Miss Ripple */}
                    {missRipple && (
                        <motion.div
                            key={missRipple.id}
                            initial={{ scale: 0.4, opacity: 0.9 }}
                            animate={{ scale: 1.6, opacity: 0 }}
                            transition={{ duration: 0.45 }}
                            style={{ left: `${missRipple.x}%`, top: `${missRipple.y}%` }}
                            className="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 h-10 w-10 rounded-full border-2 border-white/80"
                        />
                    )}
                </div>

                {/* Live Feedback for Last Discovered Hazard */}
                <AnimatePresence mode="wait">
                    {lastFeedback && (
                        <motion.div
                            key={lastFeedback.id}
                            initial={{ opacity: 0, y: 8 }}
                            animate={{ opacity: 1, y: 0 }}
                            exit={{ opacity: 0 }}
                            className="rounded-2xl border-2 border-emerald-300 bg-emerald-50 p-4"
                        >
                            <div className="flex items-center justify-between gap-2">
                                <div className="flex items-center gap-2">
                                    <AlertTriangle className="h-5 w-5 text-emerald-700 shrink-0" />
                                    <span className="text-sm font-black text-emerald-950">
                                        Risco Detectado: {lastFeedback.label}
                                    </span>
                                </div>
                                <span className="rounded-lg bg-emerald-600 px-2 py-0.5 text-[11px] font-black text-white">
                                    +{lastFeedback.xp_bonus} XP
                                </span>
                            </div>
                            <p className="mt-1.5 text-xs font-medium text-emerald-900 leading-relaxed">
                                {lastFeedback.feedback_message}
                            </p>
                            <p className="mt-1.5 text-[11px] font-extrabold text-emerald-700">
                                Diretriz: {lastFeedback.rtm_hop_rule}
                            </p>
                        </motion.div>
                    )}
                </AnimatePresence>

                {/* Checklist of Discovered Risks */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    {hotspots.map((h, i) => {
                        const isFound = foundIds.includes(h.id);
                        return (
                            <div
                                key={h.id}
                                className={`flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-bold border ${
                                    isFound
                                        ? 'border-emerald-200 bg-emerald-50/70 text-emerald-900'
                                        : 'border-zinc-200 bg-zinc-50 text-zinc-400'
                                }`}
                            >
                                <CheckCircle2
                                    className={`h-4 w-4 shrink-0 ${
                                        isFound ? 'text-emerald-600' : 'text-zinc-300'
                                    }`}
                                />
                                <span>{isFound ? h.label : `Risco oculto #${i + 1} — toque na imagem`}</span>
                            </div>
                        );
                    })}
                </div>

                {/* Partial Finish or Completion Card */}
                {!submissionResult ? (
                    foundIds.length > 0 && foundIds.length < hotspots.length && (
                        <button
                            type="button"
                            disabled={submitting}
                            onClick={() => finishInspection(foundIds)}
                            className="btn-tactile-dark w-full min-h-[48px] rounded-2xl text-xs font-black uppercase tracking-wider text-white cursor-pointer"
                        >
                            {submitting ? 'Registrando...' : `FINALIZAR INSPEÇÃO (${foundIds.length}/${hotspots.length})`}
                        </button>
                    )
                ) : (
                    <motion.div
                        initial={{ opacity: 0, scale: 0.96 }}
                        animate={{ opacity: 1, scale: 1 }}
                        className="rounded-2xl bg-[#1E1E1E] p-4 text-white space-y-2.5"
                    >
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2">
                                <ShieldCheck className="h-6 w-6 text-emerald-400" />
                                <span className="text-sm font-black">
                                    Inspeção Concluída ({Math.round(submissionResult.accuracy_score)}%)
                                </span>
                            </div>
                            <span className="rounded-xl bg-[#F40009] px-3 py-1 text-xs font-black flex items-center gap-1">
                                <Sparkles className="h-3.5 w-3.5" />
                                +{submissionResult.rewards?.xp_earned} XP
                            </span>
                        </div>
                        <p className="text-xs text-zinc-300 leading-relaxed">
                            {activeChallenge.technical_explanation}
                        </p>
                        <button
                            type="button"
                            onClick={() => {
                                setFoundIds([]);
                                setLastFeedback(null);
                                setSubmissionResult(null);
                            }}
                            className="inline-flex items-center gap-1.5 rounded-xl bg-white/10 px-3.5 py-2 text-xs font-bold text-white hover:bg-white/20 cursor-pointer"
                        >
                            <RotateCcw className="h-3.5 w-3.5" />
                            Praticar novamente
                        </button>
                    </motion.div>
                )}
            </div>
        </div>
    );
}

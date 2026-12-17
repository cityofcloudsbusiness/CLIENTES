import React, { useEffect, useRef, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    X,
    Play,
    Star,
    CheckCircle2,
    AlertTriangle,
    RotateCcw,
    ArrowRight,
    Sparkles,
    LockOpen,
    BookOpen,
    Trophy,
    ScanEye,
} from 'lucide-react';
import { ScenarioScene, RiskInspectionSvg } from './AnimatedScenes';
import { api } from '../lib/api';
import { generateAttemptUuid } from '../lib/offlineQueue';

/**
 * Clean, Super Mario-inspired Stage Experience:
 * Step 1: Cute "START" Card
 * Step 2: Interactive Multi-Question Quiz (or Find-the-Risk interactive canvas)
 * Step 3: Stage Result — Pass & Unlock Next Stage OR Retry ("Refazer Fase")
 */
export function StagePlayModal({ stage, onClose, onStageFinished }) {
    const [phase, setPhase] = useState('start'); // 'start' | 'playing' | 'result'
    const [qIndex, setQIndex] = useState(0);
    const [selectedOption, setSelectedOption] = useState(null);
    const [questionFeedback, setQuestionFeedback] = useState(null);
    const [correctCount, setCorrectCount] = useState(0);
    const [earnedXp, setEarnedXp] = useState(0);
    const [submitting, setSubmitting] = useState(false);
    const [stageOutcome, setStageOutcome] = useState(null);

    // Find-the-Risk state (for stages 3 and 6)
    const [foundHotspots, setFoundHotspots] = useState([]);
    const [lastHotspot, setLastHotspot] = useState(null);
    const [missRipple, setMissRipple] = useState(null);

    const startedAtRef = useRef(Date.now());

    useEffect(() => {
        setPhase('start');
        setQIndex(0);
        setSelectedOption(null);
        setQuestionFeedback(null);
        setCorrectCount(0);
        setEarnedXp(0);
        setStageOutcome(null);
        setFoundHotspots([]);
        setLastHotspot(null);
        startedAtRef.current = Date.now();
    }, [stage?.stage_number]);

    if (!stage) {
        return null;
    }

    const challenges = stage.challenges || [];
    const currentChallenge = challenges[qIndex] || null;
    const isRiskStage = stage.modality === 'find_the_risk';

    const startStage = () => {
        setPhase('playing');
        setQIndex(0);
        setSelectedOption(null);
        setQuestionFeedback(null);
        setCorrectCount(0);
        setEarnedXp(0);
        setStageOutcome(null);
        setFoundHotspots([]);
        setLastHotspot(null);
        startedAtRef.current = Date.now();
    };

    const handleConfirmOption = async () => {
        if (!selectedOption || !currentChallenge || submitting) {
            return;
        }
        setSubmitting(true);
        const hesitationSeconds = Math.max(2, Math.round((Date.now() - startedAtRef.current) / 1000));
        try {
            const res = await api.submitAttempt(currentChallenge.id, {
                selected_option_id: selectedOption.id,
                hesitation_seconds: hesitationSeconds,
                client_attempt_uuid: generateAttemptUuid(),
            });
            setQuestionFeedback(res);
            if (res.is_correct) {
                setCorrectCount((c) => c + 1);
            }
            setEarnedXp((x) => x + (res.rewards?.xp_earned || 0));
        } finally {
            setSubmitting(false);
        }
    };

    const handleNextQuestion = async () => {
        if (qIndex + 1 < challenges.length) {
            setQIndex((i) => i + 1);
            setSelectedOption(null);
            setQuestionFeedback(null);
            startedAtRef.current = Date.now();
            return;
        }

        // All questions answered -> evaluate stage pass/fail on the backend!
        setSubmitting(true);
        try {
            const total = Math.max(1, challenges.length);
            const scorePercent = (correctCount / total) * 100;
            const outcome = await api.completeStage(stage.stage_number, {
                score_percent: scorePercent,
                correct_count: correctCount,
                total_count: total,
            });
            setStageOutcome(outcome);
            setPhase('result');
            onStageFinished?.(outcome);
        } finally {
            setSubmitting(false);
        }
    };

    // Find-the-Risk touch handler
    const handleRiskCanvasClick = (e) => {
        if (!currentChallenge || submitting) {
            return;
        }
        const hotspots = currentChallenge.hotspots || [];
        const rect = e.currentTarget.getBoundingClientRect();
        const clickX = ((e.clientX - rect.left) / rect.width) * 100;
        const clickY = ((e.clientY - rect.top) / rect.height) * 100;

        const hit = hotspots.find((h) => {
            if (foundHotspots.includes(h.id)) {
                return false;
            }
            const dx = h.x_percent - clickX;
            const dy = h.y_percent - clickY;
            return Math.sqrt(dx * dx + dy * dy) <= Math.max(10.5, (h.radius_percent || 8.5) + 2);
        });

        if (hit) {
            const next = [...foundHotspots, hit.id];
            setFoundHotspots(next);
            setLastHotspot(hit);
            setMissRipple(null);
            if (next.length === hotspots.length) {
                finishRiskStage(next);
            }
        } else {
            setMissRipple({ x: clickX, y: clickY, id: Date.now() });
        }
    };

    const finishRiskStage = async (idsToSubmit = foundHotspots) => {
        if (!currentChallenge || submitting) {
            return;
        }
        setSubmitting(true);
        const hotspots = currentChallenge.hotspots || [];
        const hesitationSeconds = Math.max(4, Math.round((Date.now() - startedAtRef.current) / 1000));
        try {
            const attemptRes = await api.submitAttempt(currentChallenge.id, {
                found_hotspot_ids: idsToSubmit,
                hesitation_seconds: hesitationSeconds,
                client_attempt_uuid: generateAttemptUuid(),
            });
            setEarnedXp(attemptRes.rewards?.xp_earned || 0);
            setCorrectCount(idsToSubmit.length);

            const scorePercent = (idsToSubmit.length / Math.max(1, hotspots.length)) * 100;
            const outcome = await api.completeStage(stage.stage_number, {
                score_percent: scorePercent,
                correct_count: idsToSubmit.length,
                total_count: Math.max(1, hotspots.length),
            });
            setStageOutcome(outcome);
            setPhase('result');
            onStageFinished?.(outcome);
        } finally {
            setSubmitting(false);
        }
    };

    const minCorrectNeeded = isRiskStage
        ? Math.ceil(((currentChallenge?.hotspots?.length || 4) * stage.min_pass_percent) / 100)
        : Math.ceil((challenges.length * stage.min_pass_percent) / 100);

    return (
        <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/75 backdrop-blur-sm p-0 sm:p-4">
            <motion.div
                initial={{ opacity: 0, y: 36, scale: 0.96 }}
                animate={{ opacity: 1, y: 0, scale: 1 }}
                exit={{ opacity: 0, y: 36, scale: 0.96 }}
                transition={{ duration: 0.22, ease: [0.22, 1, 0.36, 1] }}
                className="w-full max-w-lg max-h-[93vh] overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-white shadow-2xl"
            >
                <AnimatePresence mode="wait">
                    {/* ========================================== */}
                    {/* STEP 1: CUTE SUPER MARIO-STYLE START CARD  */}
                    {/* ========================================== */}
                    {phase === 'start' && (
                        <motion.div
                            key="start"
                            initial={{ opacity: 0, scale: 0.96 }}
                            animate={{ opacity: 1, scale: 1 }}
                            exit={{ opacity: 0, scale: 0.96 }}
                            className="overflow-hidden"
                        >
                            {/* Vibrant Top Header */}
                            <div
                                className="relative px-6 pt-6 pb-8 text-center text-white"
                                style={{
                                    background: `linear-gradient(135deg, ${stage.color} 0%, #1E1E1E 135%)`,
                                }}
                            >
                                <button
                                    type="button"
                                    onClick={onClose}
                                    className="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-black/25 text-white hover:bg-black/40 cursor-pointer"
                                >
                                    <X className="h-5 w-5" />
                                </button>

                                <span className="inline-block rounded-full bg-black/25 px-3.5 py-1 text-[11px] font-black uppercase tracking-widest">
                                    FASE {stage.stage_number} DE 7
                                </span>

                                <motion.div
                                    initial={{ scale: 0.7, rotate: -6 }}
                                    animate={{ scale: 1, rotate: 0 }}
                                    transition={{ type: 'spring', stiffness: 220, damping: 14 }}
                                    className="mx-auto mt-4 flex h-24 w-24 items-center justify-center rounded-3xl bg-white/95 text-5xl shadow-xl ring-4 ring-white/30"
                                >
                                    {stage.emoji}
                                </motion.div>

                                <h2 className="mt-4 text-2xl font-black tracking-tight leading-tight">
                                    {stage.title}
                                </h2>
                                <p className="mt-1.5 text-xs font-medium text-white/85 max-w-sm mx-auto">
                                    {stage.subtitle}
                                </p>

                                {/* Earned Stars Preview */}
                                <div className="mt-3 flex items-center justify-center gap-1.5">
                                    {[1, 2, 3].map((s) => (
                                        <Star
                                            key={s}
                                            className={`h-6 w-6 ${
                                                s <= stage.stars
                                                    ? 'fill-amber-300 text-amber-300 drop-shadow'
                                                    : 'text-white/35'
                                            }`}
                                        />
                                    ))}
                                </div>
                            </div>

                            {/* Clean Start Details & Big START Button */}
                            <div className="p-6 space-y-5">
                                <div className="grid grid-cols-3 gap-2.5 text-center">
                                    <div className="rounded-2xl bg-zinc-50 p-3 border border-zinc-200/70">
                                        <div className="text-lg font-black text-zinc-900">
                                            {isRiskStage
                                                ? `${currentChallenge?.hotspots?.length || 4}`
                                                : `${challenges.length}`}
                                        </div>
                                        <div className="text-[10px] font-bold uppercase text-zinc-500">
                                            {isRiskStage ? 'Riscos' : 'Perguntas'}
                                        </div>
                                    </div>
                                    <div className="rounded-2xl bg-zinc-50 p-3 border border-zinc-200/70">
                                        <div className="text-lg font-black text-emerald-600">
                                            {minCorrectNeeded}/{isRiskStage ? currentChallenge?.hotspots?.length || 4 : challenges.length}
                                        </div>
                                        <div className="text-[10px] font-bold uppercase text-zinc-500">
                                            Meta p/ Passar
                                        </div>
                                    </div>
                                    <div className="rounded-2xl bg-amber-50 p-3 border border-amber-200/70">
                                        <div className="text-lg font-black text-amber-700">
                                            +{stage.total_xp_possible}
                                        </div>
                                        <div className="text-[10px] font-bold uppercase text-amber-700/80">
                                            XP Máximo
                                        </div>
                                    </div>
                                </div>

                                <div className="rounded-2xl bg-zinc-900 px-4 py-3 text-center text-[11px] font-bold text-zinc-200">
                                    Tema Oficial: <span className="text-amber-400">{stage.framework}</span>
                                </div>

                                <button
                                    type="button"
                                    onClick={startStage}
                                    className="btn-tactile-red w-full min-h-[60px] rounded-2xl text-lg font-black tracking-widest uppercase text-white flex items-center justify-center gap-2.5 cursor-pointer"
                                >
                                    <Play className="h-6 w-6 fill-white" />
                                    START
                                </button>
                            </div>
                        </motion.div>
                    )}

                    {/* ========================================== */}
                    {/* STEP 2: PLAYING (MULTI-QUESTION OR RISKS)  */}
                    {/* ========================================== */}
                    {phase === 'playing' && currentChallenge && (
                        <motion.div
                            key={`play-${qIndex}`}
                            initial={{ opacity: 0, x: 18 }}
                            animate={{ opacity: 1, x: 0 }}
                            exit={{ opacity: 0, x: -18 }}
                            className="p-5 space-y-4"
                        >
                            {/* Compact Top Progress Header */}
                            <div className="flex items-center justify-between gap-3">
                                <div className="flex-1">
                                    <div className="flex items-center justify-between text-[11px] font-black mb-1">
                                        <span className="text-[#F40009] uppercase">
                                            Fase {stage.stage_number} ·{' '}
                                            {isRiskStage
                                                ? `${foundHotspots.length}/${currentChallenge.hotspots?.length || 0} Riscos`
                                                : `Pergunta ${qIndex + 1} de ${challenges.length}`}
                                        </span>
                                        <span className="text-emerald-600">
                                            {isRiskStage ? 'Toque nos desvios' : `${correctCount} acerto(s)`}
                                        </span>
                                    </div>
                                    <div className="h-2.5 w-full overflow-hidden rounded-full bg-zinc-200">
                                        <div
                                            className="h-full rounded-full bg-[#F40009] transition-all duration-300"
                                            style={{
                                                width: isRiskStage
                                                    ? `${Math.round((foundHotspots.length / Math.max(1, currentChallenge.hotspots?.length || 1)) * 100)}%`
                                                    : `${Math.round(((qIndex + (questionFeedback ? 1 : 0.25)) / Math.max(1, challenges.length)) * 100)}%`,
                                            }}
                                        />
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={onClose}
                                    className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 hover:bg-zinc-200 cursor-pointer"
                                >
                                    <X className="h-5 w-5" />
                                </button>
                            </div>

                            {/* FIND-THE-RISK MODE (Stages 3 & 6) */}
                            {isRiskStage ? (
                                <div className="space-y-3.5">
                                    <div className="rounded-2xl bg-zinc-50 px-3.5 py-2.5 text-xs font-bold text-zinc-800 border border-zinc-200/70 flex items-center gap-2">
                                        <ScanEye className="h-4 w-4 text-[#F40009] shrink-0" />
                                        <span>{currentChallenge.question_prompt}</span>
                                    </div>

                                    <div
                                        onClick={handleRiskCanvasClick}
                                        className="relative aspect-[16/9] w-full overflow-hidden rounded-2xl border-2 border-zinc-800 bg-zinc-900 cursor-crosshair select-none touch-manipulation"
                                    >
                                        <RiskInspectionSvg sceneKey={currentChallenge.media_url || 'dock_risk_inspection'} />

                                        {(currentChallenge.hotspots || []).map((h) => {
                                            const isFound = foundHotspots.includes(h.id);
                                            return (
                                                <div
                                                    key={h.id}
                                                    style={{ left: `${h.x_percent}%`, top: `${h.y_percent}%` }}
                                                    className="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2"
                                                >
                                                    {isFound ? (
                                                        <motion.div
                                                            initial={{ scale: 0.4 }}
                                                            animate={{ scale: 1 }}
                                                            className="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg ring-4 ring-emerald-300/60"
                                                        >
                                                            <CheckCircle2 className="h-5 w-5" />
                                                        </motion.div>
                                                    ) : (
                                                        <div className="relative flex h-8 w-8 items-center justify-center">
                                                            <span className="animate-pulse-ring absolute inset-0 rounded-full border-2 border-amber-400/70" />
                                                            <span className="h-2.5 w-2.5 rounded-full bg-amber-400" />
                                                        </div>
                                                    )}
                                                </div>
                                            );
                                        })}

                                        {missRipple && (
                                            <motion.div
                                                key={missRipple.id}
                                                initial={{ scale: 0.4, opacity: 0.9 }}
                                                animate={{ scale: 1.5, opacity: 0 }}
                                                transition={{ duration: 0.4 }}
                                                style={{ left: `${missRipple.x}%`, top: `${missRipple.y}%` }}
                                                className="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 h-9 w-9 rounded-full border-2 border-white/80"
                                            />
                                        )}
                                    </div>

                                    {lastHotspot && (
                                        <motion.div
                                            key={lastHotspot.id}
                                            initial={{ opacity: 0, y: 6 }}
                                            animate={{ opacity: 1, y: 0 }}
                                            className="rounded-2xl border-2 border-emerald-300 bg-emerald-50 p-3.5 text-xs"
                                        >
                                            <div className="font-black text-emerald-900">
                                                ✓ Risco detectado: {lastHotspot.label}
                                            </div>
                                            <p className="mt-1 text-emerald-800 leading-relaxed">
                                                {lastHotspot.feedback_message}
                                            </p>
                                        </motion.div>
                                    )}

                                    {foundHotspots.length > 0 && foundHotspots.length < (currentChallenge.hotspots?.length || 0) && (
                                        <button
                                            type="button"
                                            disabled={submitting}
                                            onClick={() => finishRiskStage(foundHotspots)}
                                            className="btn-tactile-dark w-full min-h-[48px] rounded-2xl text-xs font-black uppercase text-white cursor-pointer"
                                        >
                                            {submitting
                                                ? 'Avaliando...'
                                                : `ENCERRAR INSPEÇÃO (${foundHotspots.length}/${currentChallenge.hotspots?.length})`}
                                        </button>
                                    )}
                                </div>
                            ) : (
                                /* MULTI-QUESTION SIMULATION MODE (Stages 1, 2, 4, 5, 7) */
                                <>
                                    <ScenarioScene
                                        sceneKey={currentChallenge.media_url || 'bitrem_rain'}
                                        outcome={
                                            questionFeedback
                                                ? questionFeedback.selected_option?.consequence_animation ||
                                                  (questionFeedback.is_correct ? 'safe_rain_braking' : 'aquaplaning_skid')
                                                : null
                                        }
                                        compact
                                    />

                                    <div className="rounded-2xl bg-zinc-50 p-3.5 border border-zinc-200/70">
                                        <p className="text-[11px] font-medium text-zinc-500 leading-snug">
                                            {currentChallenge.scenario_context}
                                        </p>
                                        <h3 className="mt-1.5 text-base font-black text-zinc-900 leading-snug">
                                            {currentChallenge.question_prompt}
                                        </h3>
                                    </div>

                                    <div className="space-y-2">
                                        {(currentChallenge.options || []).map((opt) => {
                                            const isSelected = selectedOption?.id === opt.id;
                                            const showFeedback = Boolean(questionFeedback);

                                            let cls = 'border-zinc-200 bg-white hover:border-zinc-400';
                                            if (!showFeedback && isSelected) {
                                                cls = 'border-[#F40009] bg-red-50/60 ring-2 ring-[#F40009]/20';
                                            } else if (showFeedback && opt.is_correct) {
                                                cls = 'border-emerald-500 bg-emerald-50';
                                            } else if (showFeedback && isSelected && !opt.is_correct) {
                                                cls = 'border-red-500 bg-red-50';
                                            } else if (showFeedback) {
                                                cls = 'border-zinc-200 bg-zinc-50 opacity-60';
                                            }

                                            return (
                                                <button
                                                    key={opt.id}
                                                    type="button"
                                                    disabled={showFeedback}
                                                    onClick={() => setSelectedOption(opt)}
                                                    className={`w-full min-h-[54px] flex items-start gap-3 rounded-2xl border-2 p-3 text-left transition cursor-pointer disabled:cursor-default ${cls}`}
                                                >
                                                    <span
                                                        className={`flex h-7 w-7 shrink-0 items-center justify-center rounded-xl text-xs font-black ${
                                                            showFeedback && opt.is_correct
                                                                ? 'bg-emerald-600 text-white'
                                                                : showFeedback && isSelected && !opt.is_correct
                                                                    ? 'bg-red-600 text-white'
                                                                    : isSelected
                                                                        ? 'bg-[#F40009] text-white'
                                                                        : 'bg-zinc-100 text-zinc-700'
                                                        }`}
                                                    >
                                                        {opt.option_key}
                                                    </span>
                                                    <span className="text-xs sm:text-sm font-bold text-zinc-900 leading-snug pt-0.5">
                                                        {opt.label}
                                                    </span>
                                                </button>
                                            );
                                        })}
                                    </div>

                                    {!questionFeedback ? (
                                        <button
                                            type="button"
                                            disabled={!selectedOption || submitting}
                                            onClick={handleConfirmOption}
                                            className="btn-tactile-red w-full min-h-[52px] rounded-2xl text-sm font-black uppercase tracking-wider text-white disabled:opacity-45 cursor-pointer"
                                        >
                                            {submitting ? 'Validando...' : 'CONFIRMAR RESPOSTA'}
                                        </button>
                                    ) : (
                                        <motion.div
                                            initial={{ opacity: 0, y: 10 }}
                                            animate={{ opacity: 1, y: 0 }}
                                            className="space-y-3"
                                        >
                                            <div
                                                className={`rounded-2xl p-3.5 border-2 ${
                                                    questionFeedback.is_correct
                                                        ? 'border-emerald-300 bg-emerald-50 text-emerald-950'
                                                        : 'border-red-300 bg-red-50 text-red-950'
                                                }`}
                                            >
                                                <div className="flex items-center justify-between gap-2">
                                                    <span className="flex items-center gap-1.5 text-xs font-black">
                                                        {questionFeedback.is_correct ? (
                                                            <CheckCircle2 className="h-5 w-5 text-emerald-600 shrink-0" />
                                                        ) : (
                                                            <AlertTriangle className="h-5 w-5 text-red-600 shrink-0" />
                                                        )}
                                                        {questionFeedback.selected_option?.consequence_title}
                                                    </span>
                                                    <span className="shrink-0 rounded-lg bg-[#1E1E1E] px-2 py-0.5 text-[11px] font-black text-amber-400">
                                                        +{questionFeedback.rewards?.xp_earned || 15} XP
                                                    </span>
                                                </div>
                                                <p className="mt-1.5 text-xs leading-relaxed">
                                                    {questionFeedback.selected_option?.consequence_narrative}
                                                </p>
                                                <div className="mt-2 pt-2 border-t border-black/10 text-[11px] font-bold flex items-start gap-1.5">
                                                    <BookOpen className="h-3.5 w-3.5 shrink-0 mt-0.5" />
                                                    <span>{questionFeedback.rtm_hop_reference}</span>
                                                </div>
                                            </div>

                                            <button
                                                type="button"
                                                disabled={submitting}
                                                onClick={handleNextQuestion}
                                                className="btn-tactile-dark w-full min-h-[52px] rounded-2xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 cursor-pointer"
                                            >
                                                {qIndex + 1 < challenges.length ? (
                                                    <>
                                                        PRÓXIMA PERGUNTA ({qIndex + 2}/{challenges.length})
                                                        <ArrowRight className="h-4 w-4" />
                                                    </>
                                                ) : (
                                                    <>
                                                        VER RESULTADO DA FASE
                                                        <Trophy className="h-4 w-4 text-amber-400" />
                                                    </>
                                                )}
                                            </button>
                                        </motion.div>
                                    )}
                                </>
                            )}
                        </motion.div>
                    )}

                    {/* ========================================== */}
                    {/* STEP 3: STAGE RESULT (PASS OR RETRY!)      */}
                    {/* ========================================== */}
                    {phase === 'result' && stageOutcome && (
                        <motion.div
                            key="result"
                            initial={{ opacity: 0, scale: 0.94 }}
                            animate={{ opacity: 1, scale: 1 }}
                            className="p-6 text-center space-y-5"
                        >
                            {stageOutcome.is_passed ? (
                                <>
                                    <motion.div
                                        initial={{ scale: 0.5 }}
                                        animate={{ scale: 1 }}
                                        transition={{ type: 'spring', stiffness: 200, damping: 12 }}
                                        className="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-600 shadow-inner"
                                    >
                                        <Trophy className="h-11 w-11" />
                                    </motion.div>

                                    <div className="flex items-center justify-center gap-2">
                                        {[1, 2, 3].map((s) => (
                                            <motion.div
                                                key={s}
                                                initial={{ scale: 0, rotate: -20 }}
                                                animate={{ scale: 1, rotate: 0 }}
                                                transition={{ delay: s * 0.12 }}
                                            >
                                                <Star
                                                    className={`h-9 w-9 ${
                                                        s <= stageOutcome.stars
                                                            ? 'fill-amber-400 text-amber-400 drop-shadow'
                                                            : 'text-zinc-200'
                                                    }`}
                                                />
                                            </motion.div>
                                        ))}
                                    </div>

                                    <div>
                                        <span className="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-800">
                                            FASE {stage.stage_number} CONCLUÍDA!
                                        </span>
                                        <h2 className="mt-2 text-2xl font-black text-zinc-900">
                                            {Math.round(stageOutcome.score_percent)}% de Acerto!
                                        </h2>
                                        <p className="mt-1 text-xs text-zinc-500">
                                            Você somou{' '}
                                            <strong className="text-zinc-900">
                                                +{earnedXp + (stageOutcome.stage_bonus_xp || 0)} XP
                                            </strong>{' '}
                                            nesta etapa e evoluiu sua pontuação de segurança!
                                        </p>
                                    </div>

                                    {stageOutcome.unlocked_next_stage && (
                                        <div className="rounded-2xl bg-amber-50 border-2 border-amber-300 px-4 py-3 text-xs font-black text-amber-900 flex items-center justify-center gap-2">
                                            <LockOpen className="h-5 w-5 text-amber-600" />
                                            FASE {stageOutcome.unlocked_next_stage} DESBLOQUEADA NO MAPA!
                                        </div>
                                    )}

                                    <button
                                        type="button"
                                        onClick={onClose}
                                        className="btn-tactile-red w-full min-h-[56px] rounded-2xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <Sparkles className="h-5 w-5" />
                                        {stageOutcome.unlocked_next_stage
                                            ? `DIRIGIR PARA A FASE ${stageOutcome.unlocked_next_stage}`
                                            : 'VOLTAR AO MAPA'}
                                    </button>
                                </>
                            ) : (
                                <>
                                    <div className="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-amber-100 text-amber-600">
                                        <RotateCcw className="h-10 w-10" />
                                    </div>

                                    <div>
                                        <span className="inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-black text-red-700">
                                            FASE AINDA NÃO LIBERADA
                                        </span>
                                        <h2 className="mt-2 text-2xl font-black text-zinc-900">
                                            Quase lá! ({Math.round(stageOutcome.score_percent)}%)
                                        </h2>
                                        <p className="mt-1.5 text-xs text-zinc-600 leading-relaxed max-w-xs mx-auto">
                                            Para liberar a próxima fase do mapa, você precisa atingir pelo menos{' '}
                                            <strong>{Math.round(stageOutcome.min_pass_percent)}%</strong> de acerto nesta etapa. Refaça agora para consolidar a regra segura!
                                        </p>
                                    </div>

                                    <div className="space-y-2.5">
                                        <button
                                            type="button"
                                            onClick={startStage}
                                            className="btn-tactile-red w-full min-h-[54px] rounded-2xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 cursor-pointer"
                                        >
                                            <RotateCcw className="h-5 w-5" />
                                            REFAZER FASE {stage.stage_number}
                                        </button>
                                        <button
                                            type="button"
                                            onClick={onClose}
                                            className="w-full min-h-[44px] rounded-2xl bg-zinc-100 text-xs font-bold text-zinc-600 hover:bg-zinc-200 cursor-pointer"
                                        >
                                            Voltar ao Mapa
                                        </button>
                                    </div>
                                </>
                            )}
                        </motion.div>
                    )}
                </AnimatePresence>
            </motion.div>
        </div>
    );
}

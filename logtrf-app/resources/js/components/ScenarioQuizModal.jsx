import React, { useEffect, useRef, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    X,
    CheckCircle2,
    AlertTriangle,
    ShieldCheck,
    BookOpen,
    Sparkles,
    CalendarClock,
    Award,
    WifiOff,
} from 'lucide-react';
import { ScenarioScene } from './AnimatedScenes';
import { api } from '../lib/api';
import { enqueueOfflineAttempt, generateAttemptUuid } from '../lib/offlineQueue';
import { soundEngine } from '../lib/soundEngine';

export function ScenarioQuizModal({
    challenge,
    isSpacedReview = false,
    reviewStage = 'initial',
    onClose,
    onCompleted,
}) {
    const [selectedOption, setSelectedOption] = useState(null);
    const [submitting, setSubmitting] = useState(false);
    const [result, setResult] = useState(null);
    const [offlineSaved, setOfflineSaved] = useState(false);
    const startedAtRef = useRef(Date.now());

    useEffect(() => {
        startedAtRef.current = Date.now();
        setSelectedOption(null);
        setResult(null);
        setOfflineSaved(false);
    }, [challenge?.id]);

    if (!challenge) {
        return null;
    }

    const handleConfirm = async () => {
        if (!selectedOption || submitting) {
            return;
        }
        setSubmitting(true);

        const hesitationSeconds = Math.max(1, Math.round((Date.now() - startedAtRef.current) / 1000));
        const payload = {
            selected_option_id: selectedOption.id,
            hesitation_seconds: hesitationSeconds,
            is_spaced_review: isSpacedReview,
            review_stage: reviewStage,
            client_attempt_uuid: generateAttemptUuid(),
        };

        try {
            const response = await api.submitAttempt(challenge.id, payload);
            if (response.is_correct) {
                soundEngine.playCorrect();
            } else {
                soundEngine.playWrong();
            }
            setResult(response);
            onCompleted?.(response);
        } catch {
            // Offline-first fallback: save attempt to queue & provide instant local RTM/HOP feedback!
            enqueueOfflineAttempt({
                challenge_id: challenge.id,
                ...payload,
            });
            setOfflineSaved(true);
            const correctOpt = challenge.options.find((o) => o.is_correct);
            setResult({
                is_correct: selectedOption.is_correct,
                selected_option: selectedOption,
                correct_option: correctOpt,
                technical_explanation: challenge.technical_explanation,
                rtm_hop_reference: challenge.rtm_hop_reference,
                hop_learning_note: challenge.hop_learning_note,
                rewards: {
                    xp_earned: selectedOption.is_correct ? challenge.xp_reward : 15,
                    leveled_up: false,
                    unlocked_badges: [],
                    completed_missions: [],
                },
                spaced_repetition: {
                    reason: 'Salvo offline! Será sincronizado automaticamente assim que o sinal 4G/3G retornar.',
                },
            });
            onCompleted?.(null, true);
        } finally {
            setSubmitting(false);
        }
    };

    const sceneOutcome = result
        ? result.selected_option?.consequence_animation || (result.is_correct ? 'safe_rain_braking' : 'aquaplaning_skid')
        : null;

    return (
        <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/75 backdrop-blur-sm p-0 sm:p-4">
            <motion.div
                initial={{ opacity: 0, y: 40, scale: 0.98 }}
                animate={{ opacity: 1, y: 0, scale: 1 }}
                exit={{ opacity: 0, y: 40 }}
                transition={{ duration: 0.25, ease: [0.22, 1, 0.36, 1] }}
                className="w-full max-w-xl max-h-[94vh] overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-white shadow-2xl"
            >
                {/* Modal Top Bar */}
                <div className="sticky top-0 z-10 flex items-center justify-between border-b border-zinc-100 bg-white/95 px-5 py-3.5 backdrop-blur-md">
                    <div>
                        <span className="text-[11px] font-black uppercase tracking-wider text-[#F40009]">
                            {isSpacedReview ? 'Memória de Segurança · Revisão' : challenge.safety_track?.name}
                        </span>
                        <h3 className="text-sm font-black text-zinc-900">{challenge.title}</h3>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 hover:bg-zinc-200 cursor-pointer"
                    >
                        <X className="h-5 w-5" />
                    </button>
                </div>

                <div className="p-5 space-y-4">
                    {/* Interactive Animated Scenario Illustration */}
                    <ScenarioScene
                        sceneKey={challenge.media_url || 'bitrem_rain'}
                        outcome={sceneOutcome}
                    />

                    {/* Scenario Context & Prompt */}
                    <div className="rounded-2xl bg-zinc-50 p-4 border border-zinc-200/70">
                        <p className="text-xs font-medium text-zinc-500 leading-relaxed">
                            {challenge.scenario_context}
                        </p>
                        <p className="mt-2 text-base font-black text-zinc-900 leading-snug">
                            {challenge.question_prompt}
                        </p>
                    </div>

                    {/* Options (before or after submission) */}
                    <div className="space-y-2.5">
                        {(challenge.options || []).map((opt) => {
                            const isSelected = selectedOption?.id === opt.id;
                            const showResult = Boolean(result);

                            let cardClasses = 'border-zinc-200 bg-white hover:border-zinc-400';
                            if (!showResult && isSelected) {
                                cardClasses = 'border-[#F40009] bg-red-50/50 ring-2 ring-[#F40009]/20';
                            } else if (showResult && opt.is_correct) {
                                cardClasses = 'border-emerald-500 bg-emerald-50';
                            } else if (showResult && isSelected && !opt.is_correct) {
                                cardClasses = 'border-red-500 bg-red-50';
                            } else if (showResult) {
                                cardClasses = 'border-zinc-200 bg-zinc-50 opacity-65';
                            }

                            return (
                                <motion.button
                                    key={opt.id}
                                    whileTap={!showResult ? { scale: 0.985 } : undefined}
                                    type="button"
                                    disabled={showResult}
                                    onClick={() => {
                                        soundEngine.playClick();
                                        setSelectedOption(opt);
                                    }}
                                    className={`w-full min-h-[58px] flex items-start gap-3 rounded-2xl border-2 p-3.5 text-left transition cursor-pointer disabled:cursor-default ${cardClasses}`}
                                >
                                    <span
                                        className={`flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-xs font-black ${
                                            showResult && opt.is_correct
                                                ? 'bg-emerald-600 text-white'
                                                : showResult && isSelected && !opt.is_correct
                                                    ? 'bg-red-600 text-white'
                                                    : isSelected
                                                        ? 'bg-[#F40009] text-white'
                                                        : 'bg-zinc-100 text-zinc-700'
                                        }`}
                                    >
                                        {opt.option_key}
                                    </span>
                                    <span className="text-sm font-bold text-zinc-900 leading-snug pt-0.5">
                                        {opt.label}
                                    </span>
                                </motion.button>
                            );
                        })}
                    </div>

                    {/* Confirm Action Button */}
                    {!result && (
                        <button
                            type="button"
                            disabled={!selectedOption || submitting}
                            onClick={handleConfirm}
                            className="btn-tactile-red w-full min-h-[54px] rounded-2xl text-sm font-black uppercase tracking-wider text-white disabled:opacity-45 cursor-pointer"
                        >
                            {submitting ? 'Avaliando decisão...' : 'CONFIRMAR DECISÃO SEGURA'}
                        </button>
                    )}

                    {/* Animated Consequence & RTM/HOP Feedback Card */}
                    <AnimatePresence>
                        {result && (
                            <motion.div
                                initial={{ opacity: 0, y: 16 }}
                                animate={{ opacity: 1, y: 0 }}
                                className="space-y-3 pt-1"
                            >
                                {/* Immediate Outcome Banner */}
                                <div
                                    className={`rounded-2xl p-4 border-2 ${
                                        result.is_correct
                                            ? 'border-emerald-300 bg-emerald-50 text-emerald-950'
                                            : 'border-red-300 bg-red-50 text-red-950'
                                    }`}
                                >
                                    <div className="flex items-start justify-between gap-2">
                                        <div className="flex items-center gap-2">
                                            {result.is_correct ? (
                                                <CheckCircle2 className="h-6 w-6 text-emerald-600 shrink-0" />
                                            ) : (
                                                <AlertTriangle className="h-6 w-6 text-red-600 shrink-0" />
                                            )}
                                            <h4 className="text-sm font-black">
                                                {result.selected_option?.consequence_title}
                                            </h4>
                                        </div>
                                        <motion.span
                                            initial={{ scale: 0.6 }}
                                            animate={{ scale: 1 }}
                                            className="shrink-0 rounded-xl bg-[#1E1E1E] px-2.5 py-1 text-xs font-black text-amber-400 flex items-center gap-1"
                                        >
                                            <Sparkles className="h-3.5 w-3.5" />
                                            +{result.rewards?.xp_earned || 15} XP
                                        </motion.span>
                                    </div>
                                    <p className="mt-2 text-xs leading-relaxed font-medium">
                                        {result.selected_option?.consequence_narrative}
                                    </p>
                                </div>

                                {/* Level-Up or Badge Celebration */}
                                {(result.rewards?.leveled_up || (result.rewards?.unlocked_badges || []).length > 0) && (
                                    <motion.div
                                        initial={{ scale: 0.92, opacity: 0 }}
                                        animate={{ scale: 1, opacity: 1 }}
                                        className="rounded-2xl bg-gradient-to-r from-[#1E1E1E] to-[#301012] p-4 text-white flex items-center gap-3"
                                    >
                                        <Award className="h-8 w-8 text-amber-400 shrink-0" />
                                        <div className="text-xs">
                                            {result.rewards?.leveled_up && (
                                                <div className="font-black text-amber-300 text-sm">
                                                    SUBIU DE NÍVEL! Nível {result.rewards.new_level} – {result.rewards.rank_title}
                                                </div>
                                            )}
                                            {(result.rewards?.unlocked_badges || []).map((b) => (
                                                <div key={b.code} className="font-bold text-white">
                                                    Medalha conquistada: {b.name} (+{b.xp_bonus} XP)
                                                </div>
                                            ))}
                                        </div>
                                    </motion.div>
                                )}

                                {/* Technical RTM / HOP Justification */}
                                <div className="rounded-2xl bg-zinc-900 p-4 text-white space-y-2">
                                    <div className="flex items-center gap-1.5 text-[11px] font-black uppercase tracking-wider text-amber-400">
                                        <BookOpen className="h-3.5 w-3.5" />
                                        {result.rtm_hop_reference}
                                    </div>
                                    <p className="text-xs text-zinc-200 leading-relaxed">
                                        {result.technical_explanation}
                                    </p>
                                    {result.hop_learning_note && (
                                        <div className="rounded-xl bg-white/10 p-3 text-[11px] text-emerald-200 flex items-start gap-2">
                                            <ShieldCheck className="h-4 w-4 shrink-0 text-emerald-400 mt-0.5" />
                                            <span>{result.hop_learning_note}</span>
                                        </div>
                                    )}
                                </div>

                                {/* Spaced Repetition Schedule Note */}
                                <div className="flex items-center gap-2 rounded-2xl bg-blue-50 border border-blue-200 px-3.5 py-2.5 text-xs font-semibold text-blue-900">
                                    {offlineSaved ? (
                                        <WifiOff className="h-4 w-4 text-amber-600 shrink-0" />
                                    ) : (
                                        <CalendarClock className="h-4 w-4 text-blue-600 shrink-0" />
                                    )}
                                    <span>{result.spaced_repetition?.reason}</span>
                                </div>

                                <button
                                    type="button"
                                    onClick={onClose}
                                    className="btn-tactile-dark w-full min-h-[52px] rounded-2xl text-sm font-black uppercase tracking-wider text-white cursor-pointer"
                                >
                                    CONTINUAR JORNADA
                                </button>
                            </motion.div>
                        )}
                    </AnimatePresence>
                </div>
            </motion.div>
        </div>
    );
}

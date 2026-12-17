import React, { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    ArrowLeft,
    Play,
    CheckCircle2,
    RotateCcw,
    Star,
    Sparkles,
    AlertTriangle,
    Trophy,
    Truck,
    ScanEye,
    Lock,
} from 'lucide-react';
import { ScenarioScene } from './AnimatedScenes';
import { ScenarioQuizModal } from './ScenarioQuizModal';
import { FindTheRiskModal } from './FindTheRiskModal';
import { api } from '../lib/api';
import { soundEngine } from '../lib/soundEngine';

const QUEST_CARD_STYLES = [
    {
        wrapper: 'from-[#D90B17] via-[#B4040E] to-[#7D020A] border-amber-300/85',
        btnClass: 'btn-tactile-red text-white',
        btnLabel: 'JOGAR QUEST 1 🎮',
        icon: '1️⃣',
    },
    {
        wrapper: 'from-[#F59E0B] via-[#D97706] to-[#B45309] border-yellow-200/85',
        btnClass: 'btn-tactile-orange text-white',
        btnLabel: 'JOGAR QUEST 2 🚀',
        icon: '2️⃣',
    },
    {
        wrapper: 'from-[#0EA5E9] via-[#0284C7] to-[#0369A1] border-sky-200/85',
        btnClass: 'btn-tactile-gold text-[#1E1E1E]',
        btnLabel: 'JOGAR QUEST 3 🏁',
        icon: '3️⃣',
    },
];

export function StageQuestsView({
    stage,
    autoStartDirect = false,
    onBackToMap,
    onAttemptRecorded,
    onStagePassedAndReturnToMap,
}) {
    const challenges = stage?.challenges || [];
    const isRiskStage = stage?.modality === 'find_the_risk';

    // Strict sequential order: Quest 1 must be completed before Quest 2, Quest 2 before Quest 3!
    const [resultsByChallenge, setResultsByChallenge] = useState({});
    const [activeQuizChallenge, setActiveQuizChallenge] = useState(null);
    const [activeRiskChallenge, setActiveRiskChallenge] = useState(null);
    const [evaluatingStage, setEvaluatingStage] = useState(false);
    const [guardModal, setGuardModal] = useState(null);

    const openChallengeModal = (ch) => {
        if (!ch) {
            return;
        }
        if (ch.modality === 'find_the_risk') {
            setActiveRiskChallenge(ch);
        } else {
            setActiveQuizChallenge(ch);
        }
    };

    useEffect(() => {
        setResultsByChallenge({});
        setGuardModal(null);
        setActiveQuizChallenge(null);
        setActiveRiskChallenge(null);

        // If user clicked directly on the little truck on the map, jump STRAIGHT into Quest #1!
        if (autoStartDirect && challenges.length > 0) {
            openChallengeModal(challenges[0]);
        }
    }, [stage?.stage_number, autoStartDirect]);

    if (!stage) {
        return null;
    }

    const totalQuests = Math.max(1, challenges.length);
    const completedEntries = Object.values(resultsByChallenge);
    const completedCount = completedEntries.length;
    const correctCount = completedEntries.filter((r) => r.is_correct).length;
    const minCorrectNeeded = isRiskStage
        ? 1
        : Math.ceil((totalQuests * (stage.min_pass_percent || 66)) / 100);

    // Strict order check: Quest idx is unlocked ONLY if all previous quests (0..idx-1) have been attempted
    const isQuestUnlocked = (idx) => {
        if (idx === 0) {
            return true;
        }
        for (let i = 0; i < idx; i++) {
            if (!resultsByChallenge[challenges[i].id]) {
                return false;
            }
        }
        return true;
    };

    const nextPendingChallenge = challenges.find((c) => !resultsByChallenge[c.id]) || null;

    const evaluateIfAllDone = async (nextMap) => {
        const allDone = challenges.every((c) => Boolean(nextMap[c.id]));
        if (!allDone) {
            return;
        }

        setEvaluatingStage(true);
        try {
            const entries = challenges.map((c) => nextMap[c.id]);
            const passedCount = entries.filter((e) => e.is_correct).length;
            const scorePercent = isRiskStage
                ? entries[0]?.accuracy_score || 0
                : (passedCount / Math.max(1, challenges.length)) * 100;

            const outcome = await api.completeStage(stage.stage_number, {
                game_module_id: stage.is_sustainability_zone ? null : stage.game_module_id,
                score_percent: scorePercent,
                correct_count: isRiskStage ? (entries[0]?.is_correct ? 1 : 0) : passedCount,
                total_count: Math.max(1, challenges.length),
            });

            if (outcome.is_passed) {
                soundEngine.playFanfare();
            } else {
                soundEngine.playWrong();
            }

            const totalXp =
                entries.reduce((sum, e) => sum + (e.xp || 0), 0) + (outcome.stage_bonus_xp || 0);

            setGuardModal({
                passed: Boolean(outcome.is_passed),
                outcome,
                totalXpEarned: totalXp,
            });
        } finally {
            setEvaluatingStage(false);
        }
    };

    const handleQuestCompleted = (challenge, result, wasOffline = false) => {
        onAttemptRecorded?.(result, wasOffline);

        const isCorrect = result ? Boolean(result.is_correct) : true;
        const accuracyScore = result?.accuracy_score ?? (isCorrect ? 100 : 0);
        const xp = result?.rewards?.xp_earned || challenge.xp_reward || 40;

        setResultsByChallenge((prev) => {
            const next = {
                ...prev,
                [challenge.id]: {
                    completed: true,
                    is_correct: isCorrect,
                    accuracy_score: accuracyScore,
                    xp,
                },
            };
            window.setTimeout(() => evaluateIfAllDone(next), 180);
            return next;
        });
    };

    const handleQuizModalClosed = () => {
        const closedId = activeQuizChallenge?.id;
        setActiveQuizChallenge(null);

        // If user entered directly by clicking the truck and just finished Quest N, auto-advance cleanly to Quest N+1!
        if (autoStartDirect && closedId && resultsByChallenge[closedId]) {
            const closedIdx = challenges.findIndex((c) => c.id === closedId);
            const nextCh = challenges[closedIdx + 1];
            if (nextCh && !resultsByChallenge[nextCh.id]) {
                window.setTimeout(() => openChallengeModal(nextCh), 200);
            }
        }
    };

    return (
        <div className="space-y-5 pb-28">
            {/* Top Stage Header */}
            <div className="game-panel rounded-3xl p-4 sm:p-5 space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <button
                        type="button"
                        onClick={onBackToMap}
                        className="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-white/10 px-3.5 text-xs font-black text-white hover:bg-white/20 transition cursor-pointer"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Voltar ao Mapa
                    </button>

                    <span
                        className="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-[11px] font-black uppercase text-white shadow"
                        style={{ backgroundColor: stage.color || '#F40009' }}
                    >
                        {stage.emoji}{' '}
                        {stage.is_sustainability_zone ? 'ECO-ZONA SUSTENTABILIDADE ESG' : `LEVEL ${stage.stage_number} DE 7`}
                    </span>
                </div>

                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 className="text-xl sm:text-2xl font-black text-white tracking-tight">
                            {stage.title}
                        </h1>
                        <p className="mt-1 text-xs text-slate-300">{stage.subtitle}</p>
                        <p className="mt-1 text-[11px] font-bold text-amber-300">
                            Siga a ordem: Quest 1 → Quest {totalQuests} · Meta:{' '}
                            {isRiskStage ? `${stage.min_pass_percent}% dos riscos` : `${minCorrectNeeded}/${totalQuests} acertos`}
                        </p>
                    </div>

                    <div className="flex items-center gap-2 shrink-0">
                        {nextPendingChallenge && (
                            <button
                                type="button"
                                onClick={() => openChallengeModal(nextPendingChallenge)}
                                className="btn-tactile-red min-h-[48px] rounded-2xl px-4 text-xs font-black uppercase text-white flex items-center gap-1.5 cursor-pointer"
                            >
                                <Play className="h-4 w-4 fill-white" />
                                PRÓXIMA QUEST
                            </button>
                        )}
                        <div className="rounded-2xl bg-[#0A1424]/85 px-3.5 py-2 text-center border border-white/10">
                            <div className="text-lg font-black text-white">
                                {completedCount}/{totalQuests}
                            </div>
                            <div className="text-[10px] font-bold uppercase text-slate-400">Ordem</div>
                        </div>
                        <div className="rounded-2xl bg-[#0A1424]/85 px-3.5 py-2 text-center border border-emerald-400/25">
                            <div className="text-lg font-black text-emerald-400">{correctCount}</div>
                            <div className="text-[10px] font-bold uppercase text-slate-400">Acertos</div>
                        </div>
                    </div>
                </div>

                <div className="h-3 w-full overflow-hidden rounded-full bg-[#091220] border border-white/10">
                    <motion.div
                        initial={{ width: 0 }}
                        animate={{ width: `${Math.max(4, Math.round((completedCount / totalQuests) * 100))}%` }}
                        transition={{ type: 'spring', stiffness: 120, damping: 18 }}
                        className="h-full rounded-full bg-gradient-to-r from-[#F40009] via-amber-400 to-emerald-400"
                    />
                </div>
            </div>

            {/* ORDERED SEQUENTIAL QUEST CARDS */}
            <section className="space-y-3.5">
                <div className="flex items-center justify-between px-1">
                    <h2 className="text-xs sm:text-sm font-black uppercase tracking-wider text-white">
                        🎯 ORDEM DAS QUESTS DO LEVEL {stage.stage_number} (SEQUENCIAL):
                    </h2>
                    {evaluatingStage && (
                        <span className="text-xs font-black text-amber-300 animate-pulse">
                            Verificando passagem de fase...
                        </span>
                    )}
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    {challenges.map((ch, idx) => {
                        const style = QUEST_CARD_STYLES[idx % QUEST_CARD_STYLES.length];
                        const res = resultsByChallenge[ch.id];
                        const isCorrect = res?.is_correct === true;
                        const isFailed = res && !res.is_correct;
                        const unlocked = isQuestUnlocked(idx);

                        return (
                            <motion.div
                                key={ch.id}
                                initial={{ opacity: 0, y: 12 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={{ delay: idx * 0.06 }}
                                className={`relative overflow-hidden rounded-3xl border-2 bg-gradient-to-br p-4 shadow-xl transition ${
                                    !unlocked
                                        ? 'from-[#162235] to-[#0D1626] border-white/10 opacity-65'
                                        : isCorrect
                                            ? 'from-emerald-700 via-emerald-800 to-emerald-950 border-emerald-300/80'
                                            : style.wrapper
                                }`}
                            >
                                {unlocked && (
                                    <Sparkles className="pointer-events-none absolute right-3 top-2.5 h-5 w-5 text-yellow-200/70" />
                                )}

                                <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                                    <div className="relative w-full sm:w-36 shrink-0 overflow-hidden rounded-2xl border-2 border-white/50 shadow-md bg-[#111827]">
                                        <ScenarioScene sceneKey={ch.media_url || 'bitrem_rain'} compact />
                                        {!unlocked && (
                                            <div className="absolute inset-0 flex items-center justify-center bg-black/60 backdrop-blur-[1px]">
                                                <Lock className="h-8 w-8 text-amber-400" />
                                            </div>
                                        )}
                                    </div>

                                    <div className="flex-1 min-w-0 flex flex-col justify-between gap-2.5">
                                        <div>
                                            <div className="flex flex-wrap items-center gap-1.5 mb-1">
                                                <span className="rounded-lg bg-black/40 px-2 py-0.5 text-[10px] font-black uppercase text-amber-300">
                                                    PASSO {idx + 1} DE {totalQuests}
                                                </span>
                                                {!unlocked && (
                                                    <span className="inline-flex items-center gap-1 rounded-lg bg-slate-800 px-2 py-0.5 text-[10px] font-black text-slate-300">
                                                        <Lock className="h-3 w-3" />
                                                        BLOQUEADA · FAÇA O PASSO {idx}
                                                    </span>
                                                )}
                                                {isCorrect && (
                                                    <span className="inline-flex items-center gap-1 rounded-lg bg-emerald-400 px-2 py-0.5 text-[10px] font-black text-[#141416]">
                                                        <CheckCircle2 className="h-3 w-3" />
                                                        CONCLUÍDA!
                                                    </span>
                                                )}
                                                {isFailed && (
                                                    <span className="inline-flex items-center gap-1 rounded-lg bg-red-950/80 px-2 py-0.5 text-[10px] font-black text-amber-300">
                                                        <AlertTriangle className="h-3 w-3" />
                                                        REFAÇA PARA PONTUAR
                                                    </span>
                                                )}
                                            </div>

                                            <h3 className="text-sm sm:text-base font-black uppercase tracking-tight text-white drop-shadow-sm leading-tight">
                                                {style.icon} {ch.title}
                                            </h3>
                                            <p className="mt-1 text-xs font-semibold text-white/90 line-clamp-2">
                                                {unlocked
                                                    ? ch.question_prompt
                                                    : `Conclua o Passo ${idx} primeiro para liberar esta pergunta na sequência.`}
                                            </p>
                                        </div>

                                        <div className="flex flex-wrap items-center justify-between gap-2 pt-1">
                                            <div className="inline-flex items-center gap-1.5 rounded-xl bg-black/30 px-3 py-1.5 text-sm font-black text-amber-300 border border-amber-300/30">
                                                +{ch.xp_reward} XP
                                                <span className="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-[10px] text-[#1E1E1E]">
                                                    ★
                                                </span>
                                            </div>

                                            <button
                                                type="button"
                                                disabled={!unlocked}
                                                onClick={() => openChallengeModal(ch)}
                                                className={`min-h-[46px] rounded-xl px-4 text-xs font-black uppercase tracking-wide flex items-center justify-center gap-1.5 ${
                                                    !unlocked
                                                        ? 'bg-white/10 text-slate-400 cursor-not-allowed'
                                                        : isCorrect
                                                            ? 'bg-black/35 text-emerald-200 border border-emerald-300/40 hover:bg-black/50 cursor-pointer'
                                                            : `${style.btnClass} cursor-pointer`
                                                }`}
                                            >
                                                {!unlocked ? (
                                                    <>
                                                        <Lock className="h-3.5 w-3.5" />
                                                        AGUARDE PASSO {idx}
                                                    </>
                                                ) : isFailed ? (
                                                    <>
                                                        <RotateCcw className="h-3.5 w-3.5" />
                                                        REFAZER QUEST
                                                    </>
                                                ) : isCorrect ? (
                                                    <>
                                                        <CheckCircle2 className="h-4 w-4" />
                                                        REVISAR
                                                    </>
                                                ) : ch.modality === 'find_the_risk' ? (
                                                    <>
                                                        <ScanEye className="h-4 w-4" />
                                                        ENCONTRAR RISCOS
                                                    </>
                                                ) : (
                                                    <>
                                                        <Play className="h-3.5 w-3.5 fill-current" />
                                                        {style.btnLabel}
                                                    </>
                                                )}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </motion.div>
                        );
                    })}
                </div>
            </section>

            {/* INDIVIDUAL QUEST QUIZ MODAL */}
            <AnimatePresence>
                {activeQuizChallenge && (
                    <ScenarioQuizModal
                        challenge={activeQuizChallenge}
                        onClose={handleQuizModalClosed}
                        onCompleted={(res, wasOffline) =>
                            handleQuestCompleted(activeQuizChallenge, res, wasOffline)
                        }
                    />
                )}
            </AnimatePresence>

            {/* FIND THE RISK QUEST MODAL */}
            <AnimatePresence>
                {activeRiskChallenge && (
                    <FindTheRiskModal
                        challenge={activeRiskChallenge}
                        onClose={() => setActiveRiskChallenge(null)}
                        onCompleted={(res) => {
                            handleQuestCompleted(activeRiskChallenge, res, false);
                            setActiveRiskChallenge(null);
                        }}
                    />
                )}
            </AnimatePresence>

            {/* GUARDINHA 3D CELEBRATION / RETRY POPUP */}
            <AnimatePresence>
                {guardModal && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-md p-4">
                        <motion.div
                            initial={{ opacity: 0, scale: 0.82, y: 24 }}
                            animate={{ opacity: 1, scale: 1, y: 0 }}
                            exit={{ opacity: 0, scale: 0.85 }}
                            transition={{ type: 'spring', stiffness: 210, damping: 18 }}
                            className="w-full max-w-md overflow-hidden rounded-3xl border-2 border-amber-400 bg-gradient-to-b from-[#1A2F50] via-[#13233C] to-[#0D192B] p-6 text-center text-white shadow-[0_24px_60px_rgba(0,0,0,0.75)]"
                        >
                            <div className="relative mx-auto w-32 h-32">
                                <motion.div
                                    animate={{ y: [0, -6, 0] }}
                                    transition={{ duration: 1.8, repeat: Infinity, ease: 'easeInOut' }}
                                    className="h-32 w-32 overflow-hidden rounded-full border-4 border-amber-400 shadow-[0_0_30px_rgba(250,204,21,0.45)] bg-[#16253B]"
                                >
                                    <img
                                        src="/images/avatar-motorista.jpg"
                                        alt="Guardião da Segurança"
                                        className="h-full w-full object-cover"
                                    />
                                </motion.div>
                                {guardModal.passed && (
                                    <span className="absolute -right-2 -top-1 flex h-10 w-10 items-center justify-center rounded-full bg-[#F40009] text-white shadow-lg ring-2 ring-amber-300">
                                        <Trophy className="h-5 w-5 text-amber-300" />
                                    </span>
                                )}
                            </div>

                            <motion.div
                                initial={{ scale: 0.9, opacity: 0 }}
                                animate={{ scale: 1, opacity: 1 }}
                                transition={{ delay: 0.12 }}
                                className="relative mt-4 rounded-2xl bg-white px-5 py-3.5 text-[#141416] shadow-xl"
                            >
                                <div className="absolute -top-2 left-1/2 h-4 w-4 -translate-x-1/2 rotate-45 bg-white" />
                                <p className="relative text-base sm:text-lg font-black leading-snug">
                                    {guardModal.passed
                                        ? stage.is_sustainability_zone
                                            ? '"Opa! Eco-Rota concluída com sucesso! 🌿"'
                                            : '"Opa, você passou para outra fase!"'
                                        : '"Quase lá, parceiro! Vamos refazer para bater a meta!"'}
                                </p>
                                <p className="mt-1 text-xs font-bold text-zinc-600">
                                    {guardModal.passed
                                        ? stage.is_sustainability_zone
                                            ? `Você gerou Eco-Pontos ESG, economizou energia e protegeu a natureza com ${Math.round(guardModal.outcome.score_percent)}% de precisão!`
                                            : guardModal.outcome.unlocked_next_module
                                                ? `Módulo concluído com ${Math.round(guardModal.outcome.score_percent)}%! Você liberou o Módulo ${guardModal.outcome.unlocked_next_module.order_index} (${guardModal.outcome.unlocked_next_module.short_name}) com novo mapa e cenário!`
                                                : guardModal.outcome.unlocked_next_stage
                                                    ? `Mandou bem demais (${Math.round(guardModal.outcome.score_percent)}%)! Seu caminhãozinho já vai rodar até o Level ${guardModal.outcome.unlocked_next_stage}!`
                                                    : `Parabéns! Você zerou todos os níveis com ${Math.round(guardModal.outcome.score_percent)}% de precisão!`
                                        : `Você fez ${Math.round(guardModal.outcome.score_percent)}%, mas precisa de pelo menos ${Math.round(guardModal.outcome.min_pass_percent)}% para concluir.`}
                                </p>
                            </motion.div>

                            {guardModal.passed ? (
                                <div className="mt-5 space-y-4">
                                    <div className="flex items-center justify-center gap-2">
                                        {[1, 2, 3].map((s) => (
                                            <motion.div
                                                key={s}
                                                initial={{ scale: 0, rotate: -25 }}
                                                animate={{ scale: 1, rotate: 0 }}
                                                transition={{ delay: 0.15 + s * 0.12 }}
                                            >
                                                <Star
                                                    className={`h-10 w-10 ${
                                                        s <= (guardModal.outcome.stars || 1)
                                                            ? 'fill-amber-400 text-amber-400 drop-shadow-[0_0_10px_rgba(250,204,21,0.7)]'
                                                            : 'text-white/20'
                                                    }`}
                                                />
                                            </motion.div>
                                        ))}
                                    </div>

                                    <div className="inline-flex items-center gap-1.5 rounded-full bg-amber-400/20 border border-amber-400/40 px-4 py-1.5 text-sm font-black text-amber-300">
                                        <Sparkles className="h-4 w-4" />
                                        +{guardModal.totalXpEarned} XP CONQUISTADOS!
                                    </div>

                                    <button
                                        type="button"
                                        onClick={() => onStagePassedAndReturnToMap(guardModal.outcome)}
                                        className="btn-tactile-red w-full min-h-[56px] rounded-2xl text-sm font-black uppercase tracking-wider text-white flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <Truck className="h-5 w-5" />
                                        {guardModal.outcome.unlocked_next_module
                                            ? `IR PARA O ${guardModal.outcome.unlocked_next_module.short_name.toUpperCase()}! 🚀`
                                            : guardModal.outcome.unlocked_next_stage
                                                ? `AVANÇAR CAMINHÃOZINHO P/ NÍVEL ${guardModal.outcome.unlocked_next_stage}!`
                                                : 'VOLTAR AO MAPA DA ROTA!'}
                                    </button>
                                </div>
                            ) : (
                                <div className="mt-5 space-y-2.5">
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setGuardModal(null);
                                            setResultsByChallenge((prev) =>
                                                Object.fromEntries(
                                                    Object.entries(prev).filter(([, v]) => v.is_correct)
                                                )
                                            );
                                        }}
                                        className="btn-tactile-gold w-full min-h-[52px] rounded-2xl text-sm font-black uppercase tracking-wider text-[#1E1E1E] flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <RotateCcw className="h-5 w-5" />
                                        REFAZER QUESTS FALTANTES
                                    </button>
                                    <button
                                        type="button"
                                        onClick={onBackToMap}
                                        className="w-full min-h-[42px] rounded-xl bg-white/10 text-xs font-bold text-slate-300 hover:bg-white/20 cursor-pointer"
                                    >
                                        Voltar ao Mapa
                                    </button>
                                </div>
                            )}
                        </motion.div>
                    </div>
                )}
            </AnimatePresence>
        </div>
    );
}

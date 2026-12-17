import React, { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { X, ArrowRight, Play, Sparkles, Bot, RotateCcw } from 'lucide-react';

const TUTORIAL_STEPS = [
    {
        id: 'hud',
        badge: 'PASSO 1 DE 4 · SUA PONTUAÇÃO',
        title: 'Sua pontuação começa no ZERO!',
        message:
            'Olá, parceiro! Eu sou seu guia do LOG TRF. Aqui em cima fica o seu placar (0 XP), nível e ofensiva. A cada acerto nas perguntas, sua pontuação sobe ao vivo!',
        // Position of the walking character on the screen
        positionClass: 'top-24 sm:top-28 left-1/2 -translate-x-1/2',
        pointerDirection: 'up',
    },
    {
        id: 'truck',
        badge: 'PASSO 2 DE 4 · CAMINHÃOZINHO + PLAY',
        title: 'Arraste o caminhãozinho e clique em PLAY!',
        message:
            'Use o dedo ou mouse para levar o caminhãozinho até o level desejado na estrada — depois é só clicar no botão grandão "PLAY · JOGAR AGORA" logo abaixo do mapa para cair direto nas perguntas!',
        positionClass: 'top-[48%] left-1/2 -translate-x-1/2 -translate-y-1/2',
        pointerDirection: 'down',
    },
    {
        id: 'locks',
        badge: 'PASSO 3 DE 4 · ORDEM E DESBLOQUEIO',
        title: 'Complete na ordem para destravar fases!',
        message:
            'As perguntas e as fases seguem uma ordem certinha. Conclua as quests do Level 1 com a pontuação mínima para destravar o Level 2 e ver o caminhãozinho avançar!',
        positionClass: 'top-[36%] left-1/2 -translate-x-1/2 -translate-y-1/2',
        pointerDirection: 'right',
    },
    {
        id: 'nav',
        badge: 'PASSO 4 DE 4 · MENU E BOTÃO TUTORIAL',
        title: 'Revisão, Ranking e Tutorial sempre à mão!',
        message:
            'Na barra inferior você acessa a Revisão (1d/7d/30d), o Ranking da equipe e a Gestão. E se quiser me chamar de novo depois, é só clicar no botão "Tutorial" lá em cima!',
        positionClass: 'bottom-24 left-1/2 -translate-x-1/2',
        pointerDirection: 'down',
    },
];

export function InteractiveTutorialOverlay({ isOpen, onCompleteAndClose }) {
    const [stepIdx, setStepIdx] = useState(0);
    const [confirmingExit, setConfirmingExit] = useState(false);

    if (!isOpen) {
        return null;
    }

    const step = TUTORIAL_STEPS[stepIdx] || TUTORIAL_STEPS[0];
    const isLast = stepIdx === TUTORIAL_STEPS.length - 1;

    const handleNext = () => {
        if (isLast) {
            setStepIdx(0);
            setConfirmingExit(false);
            onCompleteAndClose();
        } else {
            setStepIdx((i) => i + 1);
        }
    };

    const requestExit = () => {
        setConfirmingExit(true);
    };

    const confirmPlayNow = () => {
        setStepIdx(0);
        setConfirmingExit(false);
        onCompleteAndClose();
    };

    return (
        <div
            onClick={requestExit}
            className="fixed inset-0 z-50 bg-[#07101E]/75 backdrop-blur-[3px] overflow-hidden"
        >
            {/* Walking Robo-Guide Character + Speech Card */}
            <motion.div
                layout
                key={step.id}
                initial={{ opacity: 0, scale: 0.9, y: 14 }}
                animate={{ opacity: 1, scale: 1, y: 0 }}
                transition={{ type: 'spring', stiffness: 180, damping: 20 }}
                onClick={(e) => e.stopPropagation()}
                className={`fixed z-50 w-[92vw] max-w-md ${step.positionClass}`}
            >
                <div className="flex items-start gap-3">
                    {/* Animated Walking Character / Robo-Guide */}
                    <motion.div
                        animate={{ y: [0, -8, 0], rotate: [-2, 2, -2] }}
                        transition={{ duration: 2.1, repeat: Infinity, ease: 'easeInOut' }}
                        className="relative shrink-0"
                    >
                        {/* Glowing antenna / robo badge */}
                        <div className="mx-auto mb-1 flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-[#1E1E1E] shadow-[0_0_12px_rgba(250,204,21,0.85)]">
                            <Bot className="h-3.5 w-3.5" />
                        </div>
                        <div className="h-20 w-20 sm:h-24 sm:w-24 overflow-hidden rounded-full border-4 border-amber-400 bg-[#16253B] shadow-[0_12px_28px_rgba(0,0,0,0.65)]">
                            <img
                                src="/images/avatar-motorista.jpg"
                                alt="Robozinho Guia LOG TRF"
                                className="h-full w-full object-cover"
                            />
                        </div>
                        {/* Hover jet glow under the guide */}
                        <motion.div
                            animate={{ scaleX: [0.85, 1.15, 0.85], opacity: [0.45, 0.85, 0.45] }}
                            transition={{ duration: 1.4, repeat: Infinity }}
                            className="mx-auto mt-1.5 h-2 w-12 rounded-full bg-sky-400/70 blur-[2px]"
                        />
                    </motion.div>

                    {/* Speech Bubble Card */}
                    <div className="relative flex-1 rounded-3xl border-2 border-amber-400 bg-[#102037] p-4 text-white shadow-2xl">
                        {/* Close X Button */}
                        <button
                            type="button"
                            onClick={requestExit}
                            className="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-slate-300 hover:bg-[#F40009] hover:text-white transition cursor-pointer"
                            title="Sair do tutorial"
                        >
                            <X className="h-4 w-4" />
                        </button>

                        <AnimatePresence mode="wait">
                            {confirmingExit ? (
                                <motion.div
                                    key="confirm-exit"
                                    initial={{ opacity: 0, scale: 0.95 }}
                                    animate={{ opacity: 1, scale: 1 }}
                                    exit={{ opacity: 0 }}
                                    className="space-y-3 pr-6"
                                >
                                    <span className="inline-block rounded-full bg-amber-400/20 px-2.5 py-0.5 text-[10px] font-black uppercase text-amber-300">
                                        PULAR TUTORIAL?
                                    </span>
                                    <h3 className="text-sm sm:text-base font-black text-white leading-snug">
                                        Quer sair do tutorial e ir jogar direto?
                                    </h3>
                                    <p className="text-xs text-slate-300">
                                        Você pode chamar o guia novamente a qualquer momento clicando no botão <strong>Tutorial</strong> no topo!
                                    </p>
                                    <div className="flex flex-col sm:flex-row gap-2 pt-1">
                                        <button
                                            type="button"
                                            onClick={confirmPlayNow}
                                            className="btn-tactile-red flex-1 min-h-[42px] rounded-xl px-3 text-xs font-black uppercase text-white flex items-center justify-center gap-1.5 cursor-pointer"
                                        >
                                            <Play className="h-3.5 w-3.5 fill-white" />
                                            Jogar Direto!
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setConfirmingExit(false)}
                                            className="flex-1 min-h-[42px] rounded-xl bg-white/10 px-3 text-xs font-bold text-slate-200 hover:bg-white/20 flex items-center justify-center gap-1 cursor-pointer"
                                        >
                                            <RotateCcw className="h-3.5 w-3.5" />
                                            Continuar
                                        </button>
                                    </div>
                                </motion.div>
                            ) : (
                                <motion.div
                                    key={`step-${step.id}`}
                                    initial={{ opacity: 0, x: 8 }}
                                    animate={{ opacity: 1, x: 0 }}
                                    exit={{ opacity: 0, x: -8 }}
                                    className="space-y-2.5 pr-6"
                                >
                                    <span className="inline-flex items-center gap-1 rounded-full bg-amber-400/20 px-2.5 py-0.5 text-[10px] font-black uppercase text-amber-300">
                                        <Sparkles className="h-3 w-3" />
                                        {step.badge}
                                    </span>
                                    <h3 className="text-sm sm:text-base font-black text-white leading-snug">
                                        {step.title}
                                    </h3>
                                    <p className="text-xs text-slate-200 leading-relaxed">
                                        {step.message}
                                    </p>

                                    {/* Step Dots + Next Button */}
                                    <div className="flex items-center justify-between gap-2 pt-2">
                                        <div className="flex items-center gap-1.5">
                                            {TUTORIAL_STEPS.map((s, idx) => (
                                                <span
                                                    key={s.id}
                                                    className={`h-2 rounded-full transition-all ${
                                                        idx === stepIdx ? 'w-5 bg-amber-400' : 'w-2 bg-white/25'
                                                    }`}
                                                />
                                            ))}
                                        </div>

                                        <button
                                            type="button"
                                            onClick={handleNext}
                                            className="btn-tactile-gold min-h-[40px] rounded-xl px-4 text-xs font-black uppercase text-[#1E1E1E] flex items-center gap-1.5 cursor-pointer"
                                        >
                                            {isLast ? (
                                                <>
                                                    <Play className="h-3.5 w-3.5 fill-current" />
                                                    BORA JOGAR!
                                                </>
                                            ) : (
                                                <>
                                                    PRÓXIMO
                                                    <ArrowRight className="h-3.5 w-3.5" />
                                                </>
                                            )}
                                        </button>
                                    </div>
                                </motion.div>
                            )}
                        </AnimatePresence>
                    </div>
                </div>
            </motion.div>
        </div>
    );
}

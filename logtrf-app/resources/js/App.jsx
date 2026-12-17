import React, { Suspense, lazy, useCallback, useEffect, useState } from 'react';
import { AnimatePresence, motion } from 'framer-motion';
import { Truck, Gamepad2, Trophy } from 'lucide-react';
import { api } from './lib/api';
import { clearOfflineQueue, getOfflineQueue } from './lib/offlineQueue';
import { soundEngine } from './lib/soundEngine';
import { AuthScreen } from './components/AuthScreen';
import { PlayerHud } from './components/PlayerHud';
import { HomeView } from './components/HomeView';

const StageQuestsView = lazy(() =>
    import('./components/StageQuestsView').then((m) => ({ default: m.StageQuestsView }))
);
const ScenarioQuizModal = lazy(() =>
    import('./components/ScenarioQuizModal').then((m) => ({ default: m.ScenarioQuizModal }))
);
const InteractiveTutorialOverlay = lazy(() =>
    import('./components/InteractiveTutorialOverlay').then((m) => ({
        default: m.InteractiveTutorialOverlay,
    }))
);
const MemoryView = lazy(() =>
    import('./components/MemoryView').then((m) => ({ default: m.MemoryView }))
);
const MissionsRankingView = lazy(() =>
    import('./components/MissionsRankingView').then((m) => ({ default: m.MissionsRankingView }))
);
const ManagerPortalView = lazy(() =>
    import('./components/ManagerPortalView').then((m) => ({ default: m.ManagerPortalView }))
);

function ChunkFallback({ dark = true }) {
    return (
        <div
            className={`min-h-[260px] flex flex-col items-center justify-center gap-2.5 ${
                dark ? 'text-amber-300' : 'text-zinc-600'
            }`}
        >
            <div className="h-9 w-9 rounded-2xl bg-[#F40009] animate-pulse shadow-md" />
            <span className="text-[11px] font-black uppercase tracking-widest">Carregando...</span>
        </div>
    );
}

export function App() {
    const [booting, setBooting] = useState(true);
    const [user, setUser] = useState(null);
    const [activeTab, setActiveTab] = useState('home'); // Driver-only tabs: 'home' | 'memory' | 'missions'
    const [homeData, setHomeData] = useState(null);
    const [selectedModuleId, setSelectedModuleId] = useState(null);
    const [memoryData, setMemoryData] = useState(null);
    const [missionsData, setMissionsData] = useState(null);
    const [rankingScope, setRankingScope] = useState('unit');
    const [activeStageIndex, setActiveStageIndex] = useState(0);

    const [selectedStageSession, setSelectedStageSession] = useState(null);
    const [driveTransition, setDriveTransition] = useState(null);
    const [showTutorial, setShowTutorial] = useState(false);

    const [activeReviewQuiz, setActiveReviewQuiz] = useState(null);
    const [pendingOfflineCount, setPendingOfflineCount] = useState(() => getOfflineQueue().length);

    const computeCurrentUnlockedIndex = (stages = []) => {
        let idx = 0;
        for (let i = 0; i < stages.length; i++) {
            if (stages[i].unlocked) {
                idx = i;
            }
        }
        return idx;
    };

    const refreshPlayerAndHome = useCallback(async (moduleId = selectedModuleId) => {
        const [meRes, homeRes] = await Promise.all([api.getMe(), api.getHome(moduleId)]);
        if (meRes.user) {
            setUser(meRes.user);
        }
        setHomeData(homeRes);
        if (homeRes?.active_module?.id) {
            setSelectedModuleId(homeRes.active_module.id);
        }
        return homeRes;
    }, [selectedModuleId]);

    const syncOfflineNow = useCallback(async () => {
        const queue = getOfflineQueue();
        if (queue.length === 0) {
            setPendingOfflineCount(0);
            return;
        }
        try {
            await api.syncOfflineBatch(queue);
            clearOfflineQueue();
            setPendingOfflineCount(0);
            await refreshPlayerAndHome();
        } catch {
            // Retry on reconnect
        }
    }, [refreshPlayerAndHome]);

    useEffect(() => {
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => undefined);
        }
        const onOnline = () => syncOfflineNow();
        window.addEventListener('online', onOnline);
        return () => window.removeEventListener('online', onOnline);
    }, [syncOfflineNow]);

    useEffect(() => {
        api.getMe()
            .then(async (res) => {
                if (res.user) {
                    setUser(res.user);
                    // Only load game home for Drivers (Managers go directly to ManagerPortalView!)
                    if (!res.user.is_manager) {
                        const homeRes = await api.getHome();
                        setHomeData(homeRes);
                        setSelectedModuleId(homeRes.active_module?.id || null);
                        setActiveStageIndex(computeCurrentUnlockedIndex(homeRes.road_stages || []));
                        if (!res.user.has_completed_tutorial) {
                            setShowTutorial(true);
                        }
                    }
                }
            })
            .catch(() => undefined)
            .finally(() => setBooting(false));
    }, []);

    useEffect(() => {
        if (!user || user.is_manager) {
            return;
        }
        if (activeTab === 'memory') {
            api.getMemoryQueue().then(setMemoryData).catch(() => undefined);
        } else if (activeTab === 'missions') {
            api.getMissionsRanking(rankingScope).then(setMissionsData).catch(() => undefined);
        }
    }, [activeTab, user, rankingScope]);

    const handleAuthenticated = async (loggedUser) => {
        setUser(loggedUser);
        setSelectedStageSession(null);
        setDriveTransition(null);
        setActiveTab('home');

        if (!loggedUser.is_manager) {
            const homeRes = await api.getHome();
            setHomeData(homeRes);
            setSelectedModuleId(homeRes.active_module?.id || null);
            setActiveStageIndex(computeCurrentUnlockedIndex(homeRes.road_stages || []));
            if (!loggedUser.has_completed_tutorial) {
                setShowTutorial(true);
            }
        }
    };

    const handleSwitchModule = async (moduleId) => {
        setSelectedModuleId(moduleId);
        setDriveTransition(null);
        const homeRes = await api.getHome(moduleId);
        setHomeData(homeRes);
        setActiveStageIndex(computeCurrentUnlockedIndex(homeRes.road_stages || []));
    };

    const handleCompleteTutorial = async () => {
        setShowTutorial(false);
        try {
            const res = await api.completeTutorial();
            if (res.user) {
                setUser(res.user);
            }
        } catch {
            // Keep closed
        }
    };

    const handleLogout = async () => {
        soundEngine.stopMusic();
        await api.logout().catch(() => undefined);
        setUser(null);
        setHomeData(null);
        setSelectedModuleId(null);
        setSelectedStageSession(null);
        setDriveTransition(null);
        setShowTutorial(false);
        setActiveTab('home');
    };

    const handleAttemptRecorded = async (result, wasOffline = false) => {
        if (wasOffline) {
            setPendingOfflineCount(getOfflineQueue().length);
            return;
        }
        if (result?.user_hud) {
            setUser((prev) =>
                prev
                    ? {
                          ...prev,
                          xp_total: result.user_hud.xp_total,
                          level: result.user_hud.level,
                          rank_title: result.user_hud.rank_title,
                          streak_days: result.user_hud.streak_days,
                          level_progress: result.user_hud.level_progress,
                      }
                    : prev
            );
        }
        await refreshPlayerAndHome(selectedModuleId);
    };

    const handleStagePassedAndReturnToMap = async (outcome) => {
        if (outcome?.user_hud) {
            setUser((prev) =>
                prev
                    ? {
                          ...prev,
                          xp_total: outcome.user_hud.xp_total,
                          level: outcome.user_hud.level,
                          rank_title: outcome.user_hud.rank_title,
                          streak_days: outcome.user_hud.streak_days,
                          level_progress: outcome.user_hud.level_progress,
                      }
                    : prev
            );
        }

        if (outcome?.is_sustainability_stage) {
            await refreshPlayerAndHome(selectedModuleId);
            setSelectedStageSession(null);
            setActiveTab('home');
            setDriveTransition(null);
            return;
        }

        // If driver just completed the last level of the module -> automatically switch map to the NEXT MODULE!
        if (outcome?.unlocked_next_module?.id) {
            const nextModId = outcome.unlocked_next_module.id;
            setSelectedModuleId(nextModId);
            const nextHome = await refreshPlayerAndHome(nextModId);
            setSelectedStageSession(null);
            setActiveTab('home');
            setActiveStageIndex(0);
            setDriveTransition(null);
            soundEngine.playFanfare();
            return;
        }

        await refreshPlayerAndHome(selectedModuleId);

        const completedIdx = Math.max(0, (outcome?.stage_number || 1) - 1);
        const nextIdx = outcome?.unlocked_next_stage
            ? outcome.unlocked_next_stage - 1
            : completedIdx;

        setSelectedStageSession(null);
        setActiveTab('home');
        setActiveStageIndex(nextIdx);
        setDriveTransition({
            fromIndex: completedIdx,
            toIndex: nextIdx,
            key: Date.now(),
        });
    };

    const handleReviewCompleted = async (result, wasOffline = false) => {
        if (wasOffline) {
            setPendingOfflineCount(getOfflineQueue().length);
            return;
        }
        await refreshPlayerAndHome(selectedModuleId);
        api.getMemoryQueue().then(setMemoryData).catch(() => undefined);
    };

    if (booting) {
        return (
            <div className="min-h-screen bg-[#0D192B] flex flex-col items-center justify-center text-white gap-3">
                <div className="h-14 w-14 rounded-2xl bg-[#F40009] animate-pulse shadow-lg shadow-red-600/40" />
                <div className="text-xs font-black uppercase tracking-widest text-amber-300">
                    Carregando Segurança em Jogo...
                </div>
            </div>
        );
    }

    if (!user) {
        return <AuthScreen onAuthenticated={handleAuthenticated} />;
    }

    // STRICT ROLE SEPARATION: Managers & Supreme Managers NEVER see the driver game page!
    if (user.is_manager || user.is_supreme_manager) {
        return (
            <Suspense fallback={<div className="min-h-screen bg-[#F4F5F7] flex items-center justify-center"><ChunkFallback dark={false} /></div>}>
                <ManagerPortalView user={user} onLogout={handleLogout} />
            </Suspense>
        );
    }

    // DRIVER EXPERIENCE ONLY: Zero managerial statistics, only driver's own basic game evolution!
    const dueCount = homeData?.memory_summary?.due_count || 0;

    const navItems = [
        { id: 'home', label: 'Mapa', icon: Truck },
        { id: 'memory', label: 'Revisão', icon: Gamepad2, badge: dueCount },
        { id: 'missions', label: 'Ranking', icon: Trophy },
    ];

    return (
        <div className="min-h-screen bg-gradient-to-b from-[#0D192B] via-[#102037] to-[#0A1424] text-slate-100">
            <PlayerHud
                user={user}
                dueCount={dueCount}
                pendingOfflineCount={pendingOfflineCount}
                onSyncOffline={syncOfflineNow}
                onOpenTutorial={() => {
                    soundEngine.playClick();
                    setSelectedStageSession(null);
                    setActiveTab('home');
                    setShowTutorial(true);
                }}
                onLogout={handleLogout}
            />

            <main className="mx-auto max-w-6xl px-3.5 sm:px-5 pt-4">
                <AnimatePresence mode="wait">
                    <motion.div
                        key={selectedStageSession ? `stage-quests-${selectedStageSession.stage.game_module_id}-${selectedStageSession.stage.stage_number}` : activeTab}
                        initial={{ opacity: 0, y: 6 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -4 }}
                        transition={{ duration: 0.16 }}
                    >
                        <Suspense fallback={<ChunkFallback dark />}>
                        {activeTab === 'home' && selectedStageSession ? (
                            <StageQuestsView
                                stage={selectedStageSession.stage}
                                autoStartDirect={selectedStageSession.autoStartDirect}
                                onBackToMap={() => {
                                    soundEngine.playClick();
                                    setSelectedStageSession(null);
                                    setDriveTransition(null);
                                }}
                                onAttemptRecorded={handleAttemptRecorded}
                                onStagePassedAndReturnToMap={handleStagePassedAndReturnToMap}
                            />
                        ) : activeTab === 'home' ? (
                            <HomeView
                                homeData={homeData}
                                activeStageIndex={activeStageIndex}
                                driveTransition={driveTransition}
                                onSwitchModule={handleSwitchModule}
                                onSelectStage={(idx) => {
                                    setDriveTransition(null);
                                    setActiveStageIndex(idx);
                                }}
                                onOpenStageStart={(stage) => {
                                    setDriveTransition(null);
                                    setSelectedStageSession({ stage, autoStartDirect: false });
                                }}
                                onDirectPlayFromTruck={(stage) => {
                                    setDriveTransition(null);
                                    setSelectedStageSession({ stage, autoStartDirect: true });
                                }}
                            />
                        ) : null}

                        {activeTab === 'memory' && (
                            <MemoryView
                                memoryData={memoryData}
                                onStartReview={(challenge, stage) => {
                                    soundEngine.playClick();
                                    setActiveReviewQuiz({ challenge, isSpacedReview: true, reviewStage: stage });
                                }}
                                onGoToMap={() => {
                                    soundEngine.playClick();
                                    setSelectedStageSession(null);
                                    setActiveTab('home');
                                }}
                            />
                        )}

                        {activeTab === 'missions' && (
                            <MissionsRankingView
                                data={missionsData}
                                user={user}
                                scope={rankingScope}
                                onChangeScope={(s) => {
                                    soundEngine.playClick();
                                    setRankingScope(s);
                                }}
                            />
                        )}
                        </Suspense>
                    </motion.div>
                </AnimatePresence>
            </main>

            {/* Driver-Only 3-Item Bottom Navigation Bar (NO Leadership/Management Tab!) */}
            <nav className="fixed bottom-0 inset-x-0 z-30 border-t border-white/15 bg-[#0C1728]/95 backdrop-blur-md shadow-[0_-8px_24px_rgba(0,0,0,0.5)]">
                <div className="mx-auto flex max-w-md items-center justify-around px-2 py-1.5">
                    {navItems.map((item) => {
                        const Icon = item.icon;
                        const active = activeTab === item.id;
                        return (
                            <button
                                key={item.id}
                                type="button"
                                onClick={() => {
                                    soundEngine.playClick();
                                    setSelectedStageSession(null);
                                    setDriveTransition(null);
                                    setActiveTab(item.id);
                                }}
                                className={`relative flex min-h-[54px] min-w-[84px] flex-col items-center justify-center gap-0.5 rounded-2xl px-4 transition cursor-pointer ${
                                    active
                                        ? 'bg-gradient-to-b from-[#233A5E] to-[#162742] text-amber-300 ring-1 ring-amber-400/40 shadow-inner'
                                        : 'text-slate-400 hover:text-white'
                                }`}
                            >
                                <Icon className={`h-5 w-5 ${active ? 'stroke-[2.5]' : 'stroke-[2]'}`} />
                                <span className="text-[11px] font-black">{item.label}</span>
                                {item.badge > 0 && (
                                    <span className="absolute right-4 top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#F40009] px-1 text-[9px] font-black text-white shadow">
                                        {item.badge}
                                    </span>
                                )}
                            </button>
                        );
                    })}
                </div>
            </nav>

            <Suspense fallback={null}>
                {showTutorial && (
                    <InteractiveTutorialOverlay
                        isOpen={showTutorial}
                        onCompleteAndClose={handleCompleteTutorial}
                    />
                )}
            </Suspense>

            <Suspense fallback={null}>
                <AnimatePresence>
                    {activeReviewQuiz && (
                        <ScenarioQuizModal
                            challenge={activeReviewQuiz.challenge}
                            isSpacedReview={activeReviewQuiz.isSpacedReview}
                            reviewStage={activeReviewQuiz.reviewStage}
                            onClose={() => setActiveReviewQuiz(null)}
                            onCompleted={handleReviewCompleted}
                        />
                    )}
                </AnimatePresence>
            </Suspense>
        </div>
    );
}

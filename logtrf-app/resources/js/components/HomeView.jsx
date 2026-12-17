import React from 'react';
import { MarioRoadMapGame } from './MarioRoadMapGame';

export function HomeView({
    homeData,
    activeStageIndex,
    driveTransition,
    onSwitchModule,
    onSelectStage,
    onOpenStageStart,
    onDirectPlayFromTruck,
}) {
    const modules = homeData?.modules || [];
    const activeModule = homeData?.active_module || null;
    const stages = homeData?.road_stages || [];
    const sustainabilityZone = homeData?.sustainability_zone || null;
    const weeklyMissions = homeData?.active_missions || [];

    const totalLevels = modules.reduce((acc, m) => acc + (m.total_levels_count || 0), 0);
    const passedLevels = modules.reduce((acc, m) => acc + (m.passed_levels_count || 0), 0);

    return (
        <MarioRoadMapGame
            modules={modules}
            activeModule={activeModule}
            stages={stages}
            sustainabilityZone={sustainabilityZone}
            weeklyMissions={weeklyMissions}
            driverEvolution={{ total_levels: totalLevels, passed_levels: passedLevels }}
            activeStageIndex={activeStageIndex}
            driveTransition={driveTransition}
            onSelectModule={onSwitchModule}
            onSelectStage={onSelectStage}
            onOpenStageStart={onOpenStageStart}
            onDirectPlayFromTruck={onDirectPlayFromTruck}
        />
    );
}

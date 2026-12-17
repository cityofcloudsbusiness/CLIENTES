import React, { useEffect, useMemo, useRef, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    Play,
    Sparkles,
    Hand,
    CheckCircle2,
    Lock,
    Volume2,
    VolumeX,
    Music,
    Leaf,
    Target,
    Zap,
    Recycle,
} from 'lucide-react';
import { soundEngine } from '../lib/soundEngine';

const ECO_ZONE_POS = { x: 0.82, y: 0.89 };

/**
 * Dynamically generate a winding Super Mario-style S-curve layout for ANY number of stages in a module (e.g., 5, 7, 10+)!
 */
function buildDynamicRouteNodes(count) {
    const safeCount = Math.max(1, count);
    const nodes = [];
    for (let i = 0; i < safeCount; i++) {
        const t = safeCount === 1 ? 0.5 : i / (safeCount - 1);
        const y = 0.86 - t * 0.74; // Bottom (0.86) to Top (0.12)
        // Alternate zig-zag curves nicely inside [0.24 .. 0.74]
        const x =
            i === safeCount - 1 && safeCount > 2
                ? 0.48
                : i % 2 === 0
                    ? 0.25 + (i % 4 === 2 ? 0.04 : 0)
                    : 0.72 + (i % 4 === 3 ? 0.02 : 0);
        nodes.push({ x, y });
    }
    return nodes;
}

function sampleSpline(points, samplesPerSeg = 36) {
    if (points.length <= 1) {
        return points;
    }
    const result = [];
    for (let i = 0; i < points.length - 1; i++) {
        const p0 = points[Math.max(0, i - 1)];
        const p1 = points[i];
        const p2 = points[i + 1];
        const p3 = points[Math.min(points.length - 1, i + 2)];

        for (let s = 0; s < samplesPerSeg; s++) {
            const t = s / samplesPerSeg;
            const t2 = t * t;
            const t3 = t2 * t;
            const x =
                0.5 *
                (2 * p1.x +
                    (-p0.x + p2.x) * t +
                    (2 * p0.x - 5 * p1.x + 4 * p2.x - p3.x) * t2 +
                    (-p0.x + 3 * p1.x - 3 * p2.x + p3.x) * t3);
            const y =
                0.5 *
                (2 * p1.y +
                    (-p0.y + p2.y) * t +
                    (2 * p0.y - 5 * p1.y + 4 * p2.y - p3.y) * t2 +
                    (-p0.y + 3 * p1.y - 3 * p2.y + p3.y) * t3);
            result.push({ x, y });
        }
    }
    const last = points[points.length - 1];
    result.push({ x: last.x, y: last.y });
    return result;
}

function getPointOnSpline(spline, progress) {
    if (spline.length === 0) {
        return { x: 0.5, y: 0.5 };
    }
    if (spline.length === 1) {
        return spline[0];
    }
    const clamped = Math.max(0, Math.min(1, progress));
    const exactIdx = clamped * (spline.length - 1);
    const idx = Math.min(spline.length - 2, Math.floor(exactIdx));
    const frac = exactIdx - idx;
    const a = spline[idx];
    const b = spline[idx + 1];
    return {
        x: a.x + (b.x - a.x) * frac,
        y: a.y + (b.y - a.y) * frac,
    };
}

export function MarioRoadMapGame({
    modules = [],
    activeModule = null,
    stages = [],
    sustainabilityZone = null,
    weeklyMissions = [],
    activeStageIndex = 0,
    driveTransition = null,
    onSelectModule,
    onSelectStage,
    onOpenStageStart,
    onDirectPlayFromTruck,
}) {
    const canvasRef = useRef(null);
    const containerRef = useRef(null);

    const [selectedIdx, setSelectedIdx] = useState(activeStageIndex);
    const [inEcoZone, setInEcoZone] = useState(false);
    const [lockedStageToast, setLockedStageToast] = useState(null);
    const [lockedModuleToast, setLockedModuleToast] = useState('');
    const [isDraggingTruck, setIsDraggingTruck] = useState(false);
    const [soundOn, setSoundOn] = useState(() => soundEngine.isSfxEnabled());
    const [musicOn, setMusicOn] = useState(() => soundEngine.isMusicEnabled());
    const [hasInteracted, setHasInteracted] = useState(false);
    const [arrivingBanner, setArrivingBanner] = useState('');

    const nodeCount = Math.max(1, stages.length);
    const routeNodes = useMemo(() => buildDynamicRouteNodes(nodeCount), [nodeCount]);
    const spline = useMemo(() => sampleSpline(routeNodes, 38), [routeNodes]);

    let highestUnlockedIdx = 0;
    for (let i = 0; i < stages.length; i++) {
        if (stages[i]?.unlocked) {
            highestUnlockedIdx = i;
        }
    }
    const maxUnlockedProgress = nodeCount > 1 ? highestUnlockedIdx / (nodeCount - 1) : 0;

    const initialProg = driveTransition
        ? driveTransition.fromIndex / Math.max(1, nodeCount - 1)
        : Math.min(activeStageIndex, nodeCount - 1) / Math.max(1, nodeCount - 1);

    const initialPoint = getPointOnSpline(spline, initialProg);

    const animRef = useRef({
        progress: initialProg,
        targetProgress: initialProg,
        truckNormX: initialPoint.x,
        truckNormY: initialPoint.y,
        targetNormX: initialPoint.x,
        targetNormY: initialPoint.y,
        inEco: false,
        driveSpeed: 0.14,
        isDragging: false,
        facingLeft: false,
        particles: [],
        time: 0,
        lastSmokeTime: 0,
        celebrateOnArriveIdx: null,
    });

    // Reset truck smoothly whenever activeModule changes!
    useEffect(() => {
        const clamped = Math.max(0, Math.min(highestUnlockedIdx, activeStageIndex));
        const prog = nodeCount > 1 ? clamped / (nodeCount - 1) : 0;
        const pt = getPointOnSpline(spline, prog);
        setSelectedIdx(clamped);
        setInEcoZone(false);
        animRef.current.inEco = false;
        animRef.current.progress = prog;
        animRef.current.targetProgress = prog;
        animRef.current.truckNormX = pt.x;
        animRef.current.truckNormY = pt.y;
    }, [activeModule?.id]);

    // Auto-drive celebration animation between stages
    useEffect(() => {
        if (driveTransition && driveTransition.toIndex !== driveTransition.fromIndex) {
            const fromProg = driveTransition.fromIndex / Math.max(1, nodeCount - 1);
            const toProg = driveTransition.toIndex / Math.max(1, nodeCount - 1);
            const fromPt = getPointOnSpline(spline, fromProg);

            animRef.current.inEco = false;
            setInEcoZone(false);
            animRef.current.progress = fromProg;
            animRef.current.targetProgress = fromProg;
            animRef.current.truckNormX = fromPt.x;
            animRef.current.truckNormY = fromPt.y;
            animRef.current.driveSpeed = 0.045;
            animRef.current.celebrateOnArriveIdx = driveTransition.toIndex;
            setSelectedIdx(driveTransition.toIndex);
            setArrivingBanner(`🚚 Avançando para o Nível ${driveTransition.toIndex + 1}!`);

            const timer = window.setTimeout(() => {
                animRef.current.targetProgress = toProg;
                soundEngine.playFanfare();
            }, 350);

            return () => window.clearTimeout(timer);
        }

        if (!animRef.current.inEco) {
            const clamped = Math.max(0, Math.min(highestUnlockedIdx, activeStageIndex));
            setSelectedIdx(clamped);
            animRef.current.driveSpeed = 0.14;
            animRef.current.targetProgress = nodeCount > 1 ? clamped / (nodeCount - 1) : 0;
        }
    }, [driveTransition?.key, activeStageIndex, highestUnlockedIdx, nodeCount]);

    const toggleSfx = () => {
        const next = !soundOn;
        setSoundOn(next);
        soundEngine.setSfxEnabled(next);
        if (next) {
            soundEngine.playClick();
        }
    };

    const toggleMusic = () => {
        const playing = soundEngine.toggleMusic();
        setMusicOn(playing);
        if (playing) {
            soundEngine.playBottleFizz();
        }
    };

    const driveToEcoZone = () => {
        setHasInteracted(true);
        setLockedStageToast(null);
        setInEcoZone(true);
        animRef.current.inEco = true;
        animRef.current.targetNormX = ECO_ZONE_POS.x;
        animRef.current.targetNormY = ECO_ZONE_POS.y;
        soundEngine.playBottleFizz();

        const rect = containerRef.current?.getBoundingClientRect();
        if (rect) {
            const cx = ECO_ZONE_POS.x * rect.width;
            const cy = ECO_ZONE_POS.y * rect.height;
            for (let k = 0; k < 16; k++) {
                const ang = (Math.PI * 2 * k) / 16;
                animRef.current.particles.push({
                    x: cx,
                    y: cy,
                    vx: Math.cos(ang) * 1.9,
                    vy: Math.sin(ang) * 1.9,
                    life: 1,
                    decay: 0.024,
                    size: 4.5,
                    type: 'spark',
                    color: k % 2 === 0 ? '#10B981' : '#FACC15',
                });
            }
        }
    };

    const driveToRoadStage = (idx) => {
        setHasInteracted(true);
        setLockedStageToast(null);
        setInEcoZone(false);
        animRef.current.inEco = false;
        setSelectedIdx(idx);
        onSelectStage?.(idx);
        animRef.current.targetProgress = nodeCount > 1 ? idx / (nodeCount - 1) : 0;
        soundEngine.playLevelDot();
    };

    // 60fps HTML5 Canvas 2D Game Loop with Dynamic Scenery & Module Color Palette!
    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas) {
            return;
        }
        const ctx = canvas.getContext('2d');
        let rafId = 0;

        const scenery = activeModule?.scenery_type || 'rain_highway';
        const bgTop = activeModule?.bg_top_hex || '#D8F1FE';
        const bgBottom = activeModule?.bg_bottom_hex || '#A7F3D0';
        const roadHex = activeModule?.road_hex || '#1E293B';
        const accentHex = activeModule?.accent_hex || '#F40009';
        const isNight = scenery === 'night_stars';

        const resize = () => {
            const rect = containerRef.current?.getBoundingClientRect();
            if (!rect) {
                return;
            }
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(rect.width * dpr);
            canvas.height = Math.round(rect.height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };

        resize();
        window.addEventListener('resize', resize);

        const spawnParticle = (x, y, isEco) => {
            animRef.current.particles.push({
                x,
                y,
                vx: (Math.random() - 0.5) * 0.7,
                vy: -0.45 - Math.random() * 0.65,
                life: 1,
                decay: 0.025,
                size: isEco ? 4.5 : 4 + Math.random() * 4,
                type: isEco ? 'spark' : 'smoke',
                color: isEco ? '#34D399' : 'rgba(255,255,255,0.78)',
            });
        };

        const drawModuleScenery = (W, H, time) => {
            // Dynamic Module Color Background
            const bgGrad = ctx.createLinearGradient(0, 0, 0, H);
            bgGrad.addColorStop(0, bgTop);
            bgGrad.addColorStop(1, bgBottom);
            ctx.fillStyle = bgGrad;
            ctx.fillRect(0, 0, W, H);

            if (isNight) {
                // Starry Night Sky + Crescent Moon (Module 6: Fadiga Noturna!)
                ctx.fillStyle = '#FDE047';
                ctx.beginPath();
                ctx.arc(W * 0.85, 42, 16, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = bgTop;
                ctx.beginPath();
                ctx.arc(W * 0.85 + 6, 38, 13, 0, Math.PI * 2);
                ctx.fill();

                for (let s = 0; s < 18; s++) {
                    const sx = ((s * 67) % 92) * 0.01 * W + 12;
                    const sy = ((s * 43) % 80) * 0.01 * H + 14;
                    const alpha = 0.35 + 0.55 * Math.abs(Math.sin(time * 2 + s));
                    ctx.fillStyle = `rgba(254, 240, 138, ${alpha})`;
                    ctx.beginPath();
                    ctx.arc(sx, sy, s % 3 === 0 ? 2 : 1.3, 0, Math.PI * 2);
                    ctx.fill();
                }
            } else {
                // Soft Drifting Clouds
                ctx.fillStyle = 'rgba(255, 255, 255, 0.72)';
                const cloudOffset = ((time * 9) % (W + 120)) - 60;
                ctx.beginPath();
                ctx.arc(cloudOffset, 28, 15, 0, Math.PI * 2);
                ctx.arc(cloudOffset + 15, 24, 19, 0, Math.PI * 2);
                ctx.arc(cloudOffset + 32, 28, 14, 0, Math.PI * 2);
                ctx.fill();
            }

            // Scenery-Specific Props (changes visibly on EVERY module!)
            if (scenery === 'mountain_serra') {
                // Serra Mountain Peaks
                const peaks = [
                    [W * 0.12, H * 0.30, 56],
                    [W * 0.88, H * 0.24, 62],
                    [W * 0.90, H * 0.55, 48],
                ];
                peaks.forEach(([px, py, size]) => {
                    ctx.fillStyle = 'rgba(180, 83, 9, 0.28)';
                    ctx.beginPath();
                    ctx.moveTo(px - size, py + size * 0.7);
                    ctx.lineTo(px, py - size * 0.5);
                    ctx.lineTo(px + size, py + size * 0.7);
                    ctx.closePath();
                    ctx.fill();
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.65)';
                    ctx.beginPath();
                    ctx.moveTo(px - size * 0.28, py - size * 0.15);
                    ctx.lineTo(px, py - size * 0.5);
                    ctx.lineTo(px + size * 0.28, py - size * 0.15);
                    ctx.closePath();
                    ctx.fill();
                });
            } else if (scenery === 'urban_avenue' || scenery === 'metro_city' || scenery === 'commercial_plaza') {
                // Stylized City Buildings
                const buildings = [
                    [W * 0.06, H * 0.18, 28, 44],
                    [W * 0.86, H * 0.16, 32, 50],
                    [W * 0.89, H * 0.44, 26, 38],
                    [W * 0.05, H * 0.52, 26, 40],
                ];
                buildings.forEach(([bx, by, bw, bh]) => {
                    ctx.fillStyle = 'rgba(30, 41, 59, 0.24)';
                    ctx.beginPath();
                    ctx.roundRect(bx, by, bw, bh, 4);
                    ctx.fill();
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.6)';
                    ctx.fillRect(bx + 5, by + 7, 6, 6);
                    ctx.fillRect(bx + 15, by + 7, 6, 6);
                    ctx.fillRect(bx + 5, by + 18, 6, 6);
                    ctx.fillRect(bx + 15, by + 18, 6, 6);
                });
            } else if (scenery === 'eco_park') {
                // Spinning Eco Wind Turbines (Module 10!)
                [
                    [W * 0.12, H * 0.24],
                    [W * 0.89, H * 0.20],
                    [W * 0.90, H * 0.52],
                ].forEach(([tx, ty]) => {
                    ctx.strokeStyle = '#047857';
                    ctx.lineWidth = 3;
                    ctx.beginPath();
                    ctx.moveTo(tx, ty + 26);
                    ctx.lineTo(tx, ty);
                    ctx.stroke();

                    ctx.save();
                    ctx.translate(tx, ty);
                    ctx.rotate(time * 2.2);
                    ctx.strokeStyle = '#FFFFFF';
                    ctx.lineWidth = 2.5;
                    for (let b = 0; b < 3; b++) {
                        ctx.rotate((Math.PI * 2) / 3);
                        ctx.beginPath();
                        ctx.moveTo(0, 0);
                        ctx.lineTo(0, -14);
                        ctx.stroke();
                    }
                    ctx.restore();
                });
            } else {
                // Trees / Logistics Props
                [
                    [W * 0.10, H * 0.22, 0.9],
                    [W * 0.88, H * 0.17, 1.0],
                    [W * 0.91, H * 0.42, 0.85],
                    [W * 0.10, H * 0.50, 0.95],
                ].forEach(([tx, ty, sc]) => {
                    ctx.save();
                    ctx.translate(tx, ty);
                    ctx.scale(sc, sc);
                    ctx.fillStyle = 'rgba(15, 23, 42, 0.14)';
                    ctx.beginPath();
                    ctx.ellipse(0, 12, 12, 5, 0, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.fillStyle = '#8B5A2B';
                    ctx.fillRect(-3, 0, 6, 12);
                    ctx.fillStyle = isNight ? '#065F46' : '#10B981';
                    ctx.beginPath();
                    ctx.arc(0, -6, 12, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                });
            }

            // Animated Raindrops overlay for Module 1 (Rain Highway!)
            if (scenery === 'rain_highway') {
                ctx.strokeStyle = 'rgba(2, 132, 199, 0.35)';
                ctx.lineWidth = 1.5;
                for (let r = 0; r < 22; r++) {
                    const rx = ((r * 47 + time * 30) % (W + 40)) - 20;
                    const ry = ((r * 73 + time * 210) % (H + 30)) - 15;
                    ctx.beginPath();
                    ctx.moveTo(rx, ry);
                    ctx.lineTo(rx - 5, ry + 13);
                    ctx.stroke();
                }
            }
        };

        const drawCddLandmark = (x, y) => {
            ctx.save();
            ctx.translate(x, y);
            ctx.fillStyle = 'rgba(15, 23, 42, 0.18)';
            ctx.beginPath();
            ctx.ellipse(0, 18, 32, 8, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#CBD5E1';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.roundRect(-26, -11, 52, 26, 6);
            ctx.fill();
            ctx.stroke();
            ctx.fillStyle = '#F40009';
            ctx.beginPath();
            ctx.roundRect(-28, -17, 56, 11, 5);
            ctx.fill();
            ctx.fillStyle = '#334155';
            ctx.fillRect(-16, 2, 10, 13);
            ctx.fillRect(6, 2, 10, 13);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = '800 7px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('LOG TRF', 0, -9.5);
            ctx.restore();
        };

        const drawEcoSustainabilityField = (cx, cy, time, isSelected) => {
            ctx.save();
            ctx.translate(cx, cy);
            const glow = 0.35 + 0.25 * Math.sin(time * 3.5);
            ctx.fillStyle = `rgba(16, 185, 129, ${isSelected ? 0.4 : glow * 0.45})`;
            ctx.beginPath();
            ctx.ellipse(0, 2, 62, 32, 0, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = '#059669';
            ctx.strokeStyle = isSelected ? '#FACC15' : '#A7F3D0';
            ctx.lineWidth = isSelected ? 3.5 : 2.5;
            ctx.beginPath();
            ctx.ellipse(0, 2, 52, 26, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.stroke();

            ctx.fillStyle = '#10B981';
            ctx.beginPath();
            ctx.ellipse(0, 0, 42, 19, 0, 0, Math.PI * 2);
            ctx.fill();

            ctx.font = '700 14px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('🌿♻️⚡', 0, -1);

            ctx.fillStyle = '#064E3B';
            ctx.beginPath();
            ctx.roundRect(-56, -40, 112, 18, 9);
            ctx.fill();
            ctx.strokeStyle = '#34D399';
            ctx.lineWidth = 1.4;
            ctx.stroke();
            ctx.fillStyle = '#ECFDF5';
            ctx.font = '900 8.5px Inter, sans-serif';
            ctx.fillText('CAMPO SUSTENTÁVEL', 0, -31);

            ctx.fillStyle = '#FACC15';
            ctx.beginPath();
            ctx.roundRect(-22, 17, 44, 13, 6.5);
            ctx.fill();
            ctx.fillStyle = '#141416';
            ctx.font = '900 8px Inter, sans-serif';
            ctx.fillText('LIVRE ★', 0, 23.5);

            ctx.restore();
        };

        const drawToyTruck = (x, y, bounce, isMoving, facingLeft, time, isElectricGlow) => {
            ctx.save();
            ctx.translate(x, y + bounce);

            ctx.fillStyle = 'rgba(15, 23, 42, 0.3)';
            ctx.beginPath();
            ctx.ellipse(0, 17, 24, 9, 0, 0, Math.PI * 2);
            ctx.fill();

            if (animRef.current.isDragging || isElectricGlow) {
                ctx.strokeStyle = isElectricGlow ? 'rgba(16, 185, 129, 0.85)' : 'rgba(244, 0, 9, 0.6)';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.ellipse(0, 14, 30, 14, 0, 0, Math.PI * 2);
                ctx.stroke();
            }

            if (facingLeft) {
                ctx.scale(-1, 1);
            }

            // Headlight beam on night module!
            if (isNight) {
                const beam = ctx.createLinearGradient(18, 0, 72, 0);
                beam.addColorStop(0, 'rgba(254, 240, 138, 0.55)');
                beam.addColorStop(1, 'rgba(254, 240, 138, 0)');
                ctx.fillStyle = beam;
                ctx.beginPath();
                ctx.moveTo(18, -2);
                ctx.lineTo(74, -18);
                ctx.lineTo(74, 18);
                ctx.lineTo(18, 8);
                ctx.closePath();
                ctx.fill();
            }

            ctx.fillStyle = '#18181B';
            ctx.beginPath();
            ctx.roundRect(-18, 8, 9, 9, 3);
            ctx.roundRect(9, 8, 9, 9, 3);
            ctx.fill();

            ctx.fillStyle = isElectricGlow ? '#059669' : '#B91C1C';
            ctx.beginPath();
            ctx.roundRect(-24, -14, 24, 23, 4);
            ctx.fill();
            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(-21, -2);
            ctx.quadraticCurveTo(-12, -8, -3, -2);
            ctx.stroke();

            ctx.fillStyle = '#F40009';
            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 1.6;
            ctx.beginPath();
            ctx.roundRect(-6, -18, 28, 28, 6);
            ctx.fill();
            ctx.stroke();

            ctx.fillStyle = '#F8FAFC';
            ctx.beginPath();
            ctx.roundRect(-5, -20, 26, 8, 4);
            ctx.fill();

            ctx.fillStyle = '#38BDF8';
            ctx.beginPath();
            ctx.roundRect(-2, -13, 21, 12, 3);
            ctx.fill();
            ctx.fillStyle = 'rgba(255, 255, 255, 0.45)';
            ctx.beginPath();
            ctx.moveTo(1, -12);
            ctx.lineTo(8, -12);
            ctx.lineTo(3, -2);
            ctx.lineTo(-1, -2);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#E2E8F0';
            ctx.beginPath();
            ctx.roundRect(-8, 6, 32, 5, 2.5);
            ctx.fill();
            ctx.fillStyle = '#94A3B8';
            ctx.fillRect(3, 1, 10, 1.8);
            ctx.fillRect(3, 3.8, 10, 1.8);

            ctx.fillStyle = '#FACC15';
            ctx.beginPath();
            ctx.arc(-1, 3, 2.8, 0, Math.PI * 2);
            ctx.arc(17, 3, 2.8, 0, Math.PI * 2);
            ctx.fill();

            const pulse = 0.55 + 0.45 * Math.sin(time * (isMoving ? 14 : 6));
            ctx.fillStyle = isElectricGlow
                ? `rgba(52, 211, 153, ${0.45 * pulse})`
                : `rgba(250, 204, 21, ${0.35 * pulse})`;
            ctx.beginPath();
            ctx.arc(8, -23, 8 + 3 * pulse, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = isElectricGlow ? '#34D399' : '#FACC15';
            ctx.beginPath();
            ctx.roundRect(5, -26, 6, 6, 2);
            ctx.fill();

            ctx.restore();
        };

        const render = (ts) => {
            const rect = containerRef.current?.getBoundingClientRect();
            if (!rect) {
                rafId = requestAnimationFrame(render);
                return;
            }
            const W = rect.width;
            const H = rect.height;
            const state = animRef.current;
            state.time = ts * 0.001;

            const prevX = state.truckNormX;
            const prevY = state.truckNormY;

            if (!state.isDragging) {
                if (state.inEco) {
                    state.truckNormX += (state.targetNormX - state.truckNormX) * 0.14;
                    state.truckNormY += (state.targetNormY - state.truckNormY) * 0.14;
                } else {
                    const diff = state.targetProgress - state.progress;
                    if (Math.abs(diff) > 0.0018) {
                        state.progress += diff * (state.driveSpeed || 0.14);
                    } else {
                        state.progress = state.targetProgress;
                        if (
                            state.celebrateOnArriveIdx !== null &&
                            Math.abs(state.progress - state.celebrateOnArriveIdx / Math.max(1, nodeCount - 1)) < 0.01
                        ) {
                            const arrivedIdx = state.celebrateOnArriveIdx;
                            state.celebrateOnArriveIdx = null;
                            state.driveSpeed = 0.14;
                            const destNode = routeNodes[arrivedIdx];
                            if (destNode) {
                                const cx = destNode.x * W;
                                const cy = destNode.y * H;
                                for (let k = 0; k < 24; k++) {
                                    const ang = (Math.PI * 2 * k) / 24;
                                    const spd = 1.4 + Math.random() * 2.6;
                                    state.particles.push({
                                        x: cx,
                                        y: cy,
                                        vx: Math.cos(ang) * spd,
                                        vy: Math.sin(ang) * spd,
                                        life: 1,
                                        decay: 0.018,
                                        size: 4 + Math.random() * 3,
                                        type: 'spark',
                                        color: k % 3 === 0 ? '#FACC15' : k % 3 === 1 ? accentHex : '#34D399',
                                    });
                                }
                            }
                            window.setTimeout(() => setArrivingBanner(''), 1800);
                        }
                    }
                    const pt = getPointOnSpline(spline, state.progress);
                    state.truckNormX += (pt.x - state.truckNormX) * 0.28;
                    state.truckNormY += (pt.y - state.truckNormY) * 0.28;
                }
            }

            const moveDelta = Math.hypot(state.truckNormX - prevX, state.truckNormY - prevY);
            const isMoving = moveDelta > 0.0008 || state.isDragging;
            if (Math.abs(state.truckNormX - prevX) > 0.0004) {
                state.facingLeft = state.truckNormX < prevX;
            }

            // 1. Dynamic Module Scenery & Palette
            drawModuleScenery(W, H, state.time);
            drawCddLandmark(W * 0.11, H * 0.91);

            // 2. Eco-Lane Connector
            if (routeNodes[0]) {
                ctx.save();
                ctx.setLineDash([7, 7]);
                ctx.beginPath();
                ctx.moveTo(routeNodes[0].x * W, routeNodes[0].y * H);
                ctx.quadraticCurveTo(W * 0.52, H * 0.94, ECO_ZONE_POS.x * W, ECO_ZONE_POS.y * H);
                ctx.strokeStyle = '#10B981';
                ctx.lineWidth = 6;
                ctx.stroke();
                ctx.restore();
            }

            // 3. Winding Module Road Spline (Adapts automatically to N levels!)
            if (spline.length > 1) {
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.beginPath();
                spline.forEach((p, idx) => {
                    if (idx === 0) {
                        ctx.moveTo(p.x * W, p.y * H + 4);
                    } else {
                        ctx.lineTo(p.x * W, p.y * H + 4);
                    }
                });
                ctx.strokeStyle = 'rgba(15, 23, 42, 0.18)';
                ctx.lineWidth = 32;
                ctx.stroke();

                ctx.beginPath();
                spline.forEach((p, idx) => {
                    if (idx === 0) {
                        ctx.moveTo(p.x * W, p.y * H);
                    } else {
                        ctx.lineTo(p.x * W, p.y * H);
                    }
                });
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 30;
                ctx.stroke();

                ctx.strokeStyle = '#94A3B8';
                ctx.lineWidth = 22;
                ctx.stroke();

                const unlockedIdx = Math.max(1, Math.floor(maxUnlockedProgress * (spline.length - 1)));
                if (highestUnlockedIdx > 0) {
                    ctx.beginPath();
                    for (let i = 0; i <= unlockedIdx; i++) {
                        const p = spline[i];
                        if (i === 0) {
                            ctx.moveTo(p.x * W, p.y * H);
                        } else {
                            ctx.lineTo(p.x * W, p.y * H);
                        }
                    }
                    ctx.strokeStyle = roadHex;
                    ctx.lineWidth = 22;
                    ctx.stroke();
                    ctx.strokeStyle = accentHex;
                    ctx.lineWidth = 5;
                    ctx.stroke();
                }

                ctx.save();
                ctx.setLineDash([8, 10]);
                ctx.beginPath();
                spline.forEach((p, idx) => {
                    if (idx === 0) {
                        ctx.moveTo(p.x * W, p.y * H);
                    } else {
                        ctx.lineTo(p.x * W, p.y * H);
                    }
                });
                ctx.strokeStyle = 'rgba(253, 224, 71, 0.88)';
                ctx.lineWidth = 2.4;
                ctx.stroke();
                ctx.restore();
            }

            // 4. Sustainability Field
            drawEcoSustainabilityField(ECO_ZONE_POS.x * W, ECO_ZONE_POS.y * H, state.time, state.inEco);

            // 5. Dynamic Stage Dots for this Module
            routeNodes.forEach((node, idx) => {
                const nx = node.x * W;
                const ny = node.y * H;
                const stage = stages[idx];
                const isUnlocked = stage ? Boolean(stage.unlocked) : idx === 0;
                const isPassed = stage ? Boolean(stage.is_passed) : false;
                const isSelected = !state.inEco && idx === selectedIdx && isUnlocked;

                if (isSelected) {
                    const ringRadius = 21 + 7 * ((Math.sin(state.time * 4.5) + 1) * 0.5);
                    ctx.beginPath();
                    ctx.arc(nx, ny, ringRadius, 0, Math.PI * 2);
                    ctx.strokeStyle = accentHex;
                    ctx.lineWidth = 3;
                    ctx.stroke();
                }

                ctx.fillStyle = !isUnlocked ? '#64748B' : isPassed ? '#047857' : isSelected ? '#991B1B' : '#334155';
                ctx.beginPath();
                ctx.arc(nx, ny + 4, 17, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = !isUnlocked ? '#CBD5E1' : isPassed ? '#10B981' : isSelected ? accentHex : '#FFFFFF';
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.arc(nx, ny, 16, 0, Math.PI * 2);
                ctx.fill();
                ctx.stroke();

                ctx.font = '700 12.5px Inter, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(isUnlocked ? (stage?.emoji || '🛣️') : '🔒', nx, ny + 1);

                if (isPassed) {
                    const starsCount = stage?.stars || 1;
                    ctx.fillStyle = '#FACC15';
                    ctx.beginPath();
                    ctx.roundRect(nx - 14, ny - 27, 28, 13, 6);
                    ctx.fill();
                    ctx.fillStyle = '#1E1E1E';
                    ctx.font = '900 8.5px Inter, sans-serif';
                    ctx.fillText('★'.repeat(starsCount), nx, ny - 20.5);
                }

                const labelText = `Nv.${stage?.stage_number || idx + 1} · ${stage?.short_label || `Fase ${idx + 1}`}`;
                ctx.font = '800 9.5px Inter, sans-serif';
                const textW = ctx.measureText(labelText).width;
                const pillW = textW + 12;
                const pillX = node.x > 0.55 ? nx - pillW - 20 : nx + 20;
                const pillY = ny - 9.5;

                ctx.fillStyle = !isUnlocked
                    ? 'rgba(241, 245, 249, 0.86)'
                    : isSelected
                        ? '#0F1C2E'
                        : 'rgba(255, 255, 255, 0.94)';
                ctx.beginPath();
                ctx.roundRect(pillX, pillY, pillW, 19, 9.5);
                ctx.fill();

                ctx.fillStyle = !isUnlocked ? '#64748B' : isSelected ? '#FACC15' : '#1E293B';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';
                ctx.fillText(labelText, pillX + 6, ny);
            });

            // 6. Toy Truck + Particles
            const tx = state.truckNormX * W;
            const ty = state.truckNormY * H - 13;

            if (isMoving && ts - state.lastSmokeTime > 95) {
                state.lastSmokeTime = ts;
                spawnParticle(tx + (state.facingLeft ? 20 : -20), ty + 6, state.inEco);
            }

            for (let i = state.particles.length - 1; i >= 0; i--) {
                const pt = state.particles[i];
                pt.x += pt.vx;
                pt.y += pt.vy;
                pt.life -= pt.decay;
                if (pt.life <= 0) {
                    state.particles.splice(i, 1);
                    continue;
                }
                ctx.save();
                ctx.globalAlpha = pt.life;
                ctx.fillStyle = pt.color;
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, pt.size * (pt.type === 'smoke' ? 1.4 - pt.life * 0.5 : pt.life), 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }

            const bounce = isMoving ? Math.sin(state.time * 24) * 2.2 : Math.sin(state.time * 4) * 1.1;
            drawToyTruck(tx, ty, bounce, isMoving, state.facingLeft, state.time, state.inEco);

            rafId = requestAnimationFrame(render);
        };

        rafId = requestAnimationFrame(render);
        return () => {
            cancelAnimationFrame(rafId);
            window.removeEventListener('resize', resize);
        };
    }, [activeModule, stages, routeNodes, spline, selectedIdx, nodeCount, highestUnlockedIdx, maxUnlockedProgress]);

    const getPointerNorm = (clientX, clientY) => {
        const rect = containerRef.current?.getBoundingClientRect();
        if (!rect) {
            return null;
        }
        return {
            nx: Math.max(0.05, Math.min(0.95, (clientX - rect.left) / rect.width)),
            ny: Math.max(0.05, Math.min(0.95, (clientY - rect.top) / rect.height)),
        };
    };

    const projectToSpline = (nx, ny) => {
        let bestIdx = 0;
        let bestDist = Infinity;
        for (let i = 0; i < spline.length; i++) {
            const dx = spline[i].x - nx;
            const dy = spline[i].y - ny;
            const d = dx * dx + dy * dy;
            if (d < bestDist) {
                bestDist = d;
                bestIdx = i;
            }
        }
        return spline.length > 1 ? bestIdx / (spline.length - 1) : 0;
    };

    const isNearEcoZone = (nx, ny) => Math.hypot(nx - ECO_ZONE_POS.x, ny - ECO_ZONE_POS.y) <= 0.145;

    // Generous thumb grab zone centered right on the toy truck (slightly above road dot)
    const isNearTruck = (nx, ny) => {
        const tx = animRef.current.truckNormX;
        const ty = animRef.current.truckNormY - 0.03;
        return Math.hypot(nx - tx, ny - ty) <= 0.135;
    };

    const moveTruckToNormalized = (nx, ny) => {
        if (isNearEcoZone(nx, ny) || (nx > 0.56 && ny > 0.80)) {
            animRef.current.inEco = true;
            animRef.current.truckNormX = nx;
            animRef.current.truckNormY = ny;
            animRef.current.targetNormX = ECO_ZONE_POS.x;
            animRef.current.targetNormY = ECO_ZONE_POS.y;
            if (!inEcoZone) {
                setInEcoZone(true);
                soundEngine.playBottleFizz();
            }
            return;
        }

        animRef.current.inEco = false;
        if (inEcoZone) {
            setInEcoZone(false);
        }

        const rawProg = projectToSpline(nx, ny);
        const clamped = Math.min(maxUnlockedProgress, rawProg);
        const pt = getPointOnSpline(spline, clamped);
        animRef.current.progress = clamped;
        animRef.current.targetProgress = clamped;
        animRef.current.truckNormX = pt.x;
        animRef.current.truckNormY = pt.y;

        const nearestIdx = Math.min(highestUnlockedIdx, Math.round(clamped * Math.max(0, nodeCount - 1)));
        if (nearestIdx !== selectedIdx) {
            setSelectedIdx(nearestIdx);
            onSelectStage?.(nearestIdx);
            soundEngine.playTruckMove(nearestIdx);
        }
    };

    const finishTruckDrag = () => {
        if (!animRef.current.isDragging) {
            return;
        }
        animRef.current.isDragging = false;
        setIsDraggingTruck(false);

        if (animRef.current.inEco) {
            animRef.current.targetNormX = ECO_ZONE_POS.x;
            animRef.current.targetNormY = ECO_ZONE_POS.y;
            return;
        }

        const nearestIdx = Math.min(highestUnlockedIdx, Math.round(animRef.current.progress * Math.max(0, nodeCount - 1)));
        setSelectedIdx(nearestIdx);
        animRef.current.targetProgress = nodeCount > 1 ? nearestIdx / (nodeCount - 1) : 0;
        onSelectStage?.(nearestIdx);
    };

    const handleTapAtNormalized = (nx, ny) => {
        if (isNearEcoZone(nx, ny)) {
            driveToEcoZone();
            return true;
        }

        const hitNodeIdx = routeNodes.findIndex((n) => Math.hypot(n.x - nx, n.y - ny) <= 0.095);
        if (hitNodeIdx !== -1) {
            const tappedStage = stages[hitNodeIdx];
            if (!tappedStage?.unlocked) {
                setLockedStageToast(tappedStage);
                soundEngine.playLocked();
                return true;
            }
            driveToRoadStage(hitNodeIdx);
            return true;
        }
        return false;
    };

    // Keep latest callbacks in ref so non-passive touch listeners never go stale
    const touchLogicRef = useRef(null);
    touchLogicRef.current = {
        getPointerNorm,
        isNearTruck,
        moveTruckToNormalized,
        finishTruckDrag,
        handleTapAtNormalized,
    };

    // Mobile-first touch handler:
    // - Touching & dragging the little truck locks scroll ONLY for that gesture so you can steer smoothly
    // - Swiping anywhere else over the map lets the browser scroll the page naturally (60fps pan-y!)
    // - Tapping any Level dot or Eco-Zone drives the truck right there
    useEffect(() => {
        const el = containerRef.current;
        if (!el) {
            return;
        }

        let tapCandidate = null;

        const onTouchStart = (e) => {
            if (e.touches.length !== 1) {
                return;
            }
            const t = e.touches[0];
            const logic = touchLogicRef.current;
            const pos = logic.getPointerNorm(t.clientX, t.clientY);
            if (!pos) {
                return;
            }

            if (logic.isNearTruck(pos.nx, pos.ny)) {
                // User grabbed the little truck directly -> hijack gesture to steer truck along road!
                e.preventDefault();
                setHasInteracted(true);
                animRef.current.isDragging = true;
                setIsDraggingTruck(true);
                setLockedStageToast(null);
                tapCandidate = null;
            } else {
                // User touched background/node -> do NOT block vertical page scroll!
                // If they lift finger without scrolling (< 10px), treat it as a tap on a Level/Eco-Zone.
                tapCandidate = {
                    startX: t.clientX,
                    startY: t.clientY,
                    nx: pos.nx,
                    ny: pos.ny,
                    moved: false,
                };
            }
        };

        const onTouchMove = (e) => {
            if (e.touches.length !== 1) {
                return;
            }
            const t = e.touches[0];
            if (animRef.current.isDragging) {
                e.preventDefault();
                const logic = touchLogicRef.current;
                const pos = logic.getPointerNorm(t.clientX, t.clientY);
                if (pos) {
                    logic.moveTruckToNormalized(pos.nx, pos.ny);
                }
                return;
            }
            if (tapCandidate && Math.hypot(t.clientX - tapCandidate.startX, t.clientY - tapCandidate.startY) > 10) {
                tapCandidate.moved = true;
            }
        };

        const onTouchEnd = () => {
            const logic = touchLogicRef.current;
            if (animRef.current.isDragging) {
                logic.finishTruckDrag();
                return;
            }
            if (tapCandidate && !tapCandidate.moved) {
                setHasInteracted(true);
                logic.handleTapAtNormalized(tapCandidate.nx, tapCandidate.ny);
            }
            tapCandidate = null;
        };

        el.addEventListener('touchstart', onTouchStart, { passive: false });
        el.addEventListener('touchmove', onTouchMove, { passive: false });
        el.addEventListener('touchend', onTouchEnd, { passive: true });
        el.addEventListener('touchcancel', onTouchEnd, { passive: true });

        return () => {
            el.removeEventListener('touchstart', onTouchStart);
            el.removeEventListener('touchmove', onTouchMove);
            el.removeEventListener('touchend', onTouchEnd);
            el.removeEventListener('touchcancel', onTouchEnd);
        };
    }, []);

    const handlePointerDown = (e) => {
        if (e.pointerType === 'touch') {
            return;
        }
        setHasInteracted(true);
        const pos = getPointerNorm(e.clientX, e.clientY);
        if (!pos) {
            return;
        }

        if (handleTapAtNormalized(pos.nx, pos.ny)) {
            return;
        }

        e.currentTarget.setPointerCapture?.(e.pointerId);
        animRef.current.isDragging = true;
        setIsDraggingTruck(true);
        setLockedStageToast(null);
    };

    const handlePointerMove = (e) => {
        if (e.pointerType === 'touch' || !animRef.current.isDragging) {
            return;
        }
        const pos = getPointerNorm(e.clientX, e.clientY);
        if (!pos) {
            return;
        }
        moveTruckToNormalized(pos.nx, pos.ny);
    };

    const handlePointerUp = (e) => {
        if (e.pointerType === 'touch') {
            return;
        }
        finishTruckDrag();
    };

    const activePlayableStage = inEcoZone && sustainabilityZone ? sustainabilityZone : stages[selectedIdx] || null;
    const passedCount = stages.filter((s) => s.is_passed).length;
    const eco = sustainabilityZone?.eco_ecosystem;

    return (
        <div className="space-y-4 pb-28">
            {/* HORIZONTAL MODULE / WORLD SELECTOR (10+ Dynamic Modules — changes Map Colors & Scenery!) */}
            {modules.length > 0 && (
                <div className="game-panel rounded-3xl p-3 space-y-2">
                    <div className="flex flex-wrap items-center justify-between gap-2 px-1">
                        <span className="text-[11px] font-black uppercase tracking-wider text-amber-300">
                            🗺️ Mundos / Módulos da Jornada ({modules.length} Módulos · {modules.reduce((acc, m) => acc + (m.total_levels_count || 0), 0)} Disciplinas)
                        </span>
                        {lockedModuleToast && (
                            <span className="text-[11px] font-bold text-red-300">{lockedModuleToast}</span>
                        )}
                    </div>

                    <div className="flex items-center gap-2 overflow-x-auto pb-1">
                        {modules.map((mod) => {
                            const isCurrent = activeModule?.id === mod.id;
                            return (
                                <button
                                    key={mod.id}
                                    type="button"
                                    onClick={() => {
                                        if (!mod.unlocked) {
                                            soundEngine.playLocked();
                                            setLockedModuleToast(
                                                `🔒 Conclua o Módulo ${mod.order_index - 1} para liberar o Módulo ${mod.order_index}!`
                                            );
                                            window.setTimeout(() => setLockedModuleToast(''), 3200);
                                            return;
                                        }
                                        soundEngine.playClick();
                                        setLockedModuleToast('');
                                        onSelectModule?.(mod.id);
                                    }}
                                    className={`shrink-0 min-h-[44px] rounded-2xl px-3.5 py-2 text-left transition flex items-center gap-2 border-2 cursor-pointer ${
                                        isCurrent
                                            ? 'text-white shadow-lg'
                                            : mod.unlocked
                                                ? 'border-white/10 bg-[#0A1424]/70 text-slate-200 hover:border-white/30'
                                                : 'border-white/5 bg-[#0A1424]/40 text-slate-500 opacity-70'
                                    }`}
                                    style={
                                        isCurrent
                                            ? { backgroundColor: mod.accent_hex, borderColor: '#FACC15' }
                                            : undefined
                                    }
                                >
                                    <span className="text-base">{mod.unlocked ? mod.emoji : '🔒'}</span>
                                    <div className="leading-tight">
                                        <div className="text-[10px] font-black uppercase opacity-85">
                                            Mód. {mod.order_index} · {mod.passed_levels_count}/{mod.total_levels_count}
                                        </div>
                                        <div className="text-xs font-black whitespace-nowrap">
                                            {mod.short_name}
                                        </div>
                                    </div>
                                    {mod.is_completed && (
                                        <CheckCircle2 className="h-4 w-4 text-emerald-300 shrink-0" />
                                    )}
                                </button>
                            );
                        })}
                    </div>
                </div>
            )}

            <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                {/* LEFT / MAIN: Dynamic 2D Map + Dedicated PLAY Bar */}
                <div
                    className="lg:col-span-7 relative overflow-hidden rounded-3xl border-2 bg-[#142338] shadow-2xl"
                    style={{ borderColor: activeModule?.accent_hex || '#FACC15' }}
                >
                    {/* Top Floating Module Title + Audio/Music Controls */}
                    <div className="pointer-events-none absolute inset-x-3 top-3 z-10 flex items-center justify-between gap-2">
                        <div className="inline-flex items-center gap-1.5 rounded-full bg-[#0D192B]/90 border border-amber-400/40 px-3 py-1.5 text-[11px] font-black text-amber-300 backdrop-blur-md shadow max-w-[58%] truncate">
                            <Sparkles className="h-3.5 w-3.5 text-amber-400 shrink-0" />
                            <span className="truncate">
                                {activeModule ? `${activeModule.emoji} M${activeModule.order_index}: ${activeModule.short_name}` : 'Mapa'} ({passedCount}/{nodeCount})
                            </span>
                        </div>

                        <div className="flex items-center gap-1.5">
                            {sustainabilityZone && (
                                <button
                                    type="button"
                                    onClick={driveToEcoZone}
                                    className="pointer-events-auto inline-flex h-9 items-center gap-1 rounded-full bg-emerald-600 px-2.5 text-[11px] font-black text-white shadow hover:bg-emerald-500 transition cursor-pointer"
                                    title="Ir para o Campo da Sustentabilidade"
                                >
                                    <Leaf className="h-3.5 w-3.5" />
                                    <span className="hidden sm:inline">Eco-Zona</span>
                                </button>
                            )}
                            <button
                                type="button"
                                onClick={toggleMusic}
                                className={`pointer-events-auto inline-flex h-9 items-center gap-1 rounded-full px-2.5 text-[11px] font-black shadow backdrop-blur-md transition cursor-pointer ${
                                    musicOn
                                        ? 'bg-[#F40009] text-white ring-2 ring-amber-300'
                                        : 'bg-[#0D192B]/85 border border-white/15 text-slate-200 hover:bg-[#1E3352]'
                                }`}
                                title="Ligar/Desligar Musiquinha Coca-Cola"
                            >
                                <Music className={`h-3.5 w-3.5 ${musicOn ? 'animate-bounce' : ''}`} />
                                <span className="hidden sm:inline">{musicOn ? 'Música ON' : 'Música'}</span>
                            </button>
                            <button
                                type="button"
                                onClick={toggleSfx}
                                className="pointer-events-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#0D192B]/85 border border-white/15 text-white shadow backdrop-blur-md hover:bg-[#1E3352] cursor-pointer"
                                title="Ligar/Desligar Efeitos Sonoros"
                            >
                                {soundOn ? <Volume2 className="h-4 w-4" /> : <VolumeX className="h-4 w-4 text-slate-400" />}
                            </button>
                        </div>
                    </div>

                    <AnimatePresence>
                        {arrivingBanner && (
                            <motion.div
                                initial={{ opacity: 0, y: -12 }}
                                animate={{ opacity: 1, y: 0 }}
                                exit={{ opacity: 0, y: -12 }}
                                className="pointer-events-none absolute inset-x-4 top-14 z-20 mx-auto max-w-xs rounded-2xl border-2 border-amber-400 bg-[#0D192B]/95 px-4 py-2 text-center text-xs font-black text-amber-300 shadow-2xl"
                            >
                                {arrivingBanner}
                            </motion.div>
                        )}
                    </AnimatePresence>

                    <AnimatePresence>
                        {!hasInteracted && (
                            <motion.div
                                initial={{ opacity: 0, y: 6 }}
                                animate={{ opacity: 1, y: 0 }}
                                exit={{ opacity: 0, y: -6 }}
                                className="pointer-events-none absolute left-1/2 bottom-3 z-10 -translate-x-1/2 whitespace-nowrap rounded-full bg-[#0D192B]/90 border border-white/20 px-4 py-1.5 text-[11px] font-black text-white shadow-lg flex items-center gap-1.5"
                            >
                                <Hand className="h-3.5 w-3.5 text-amber-400 shrink-0" />
                                <span className="sm:hidden">Toque no nível ou arraste o caminhão · Deslize fora p/ rolar</span>
                                <span className="hidden sm:inline">Arraste o caminhãozinho até o nível e aperte PLAY abaixo!</span>
                            </motion.div>
                        )}
                    </AnimatePresence>

                    <div
                        ref={containerRef}
                        onPointerDown={handlePointerDown}
                        onPointerMove={handlePointerMove}
                        onPointerUp={handlePointerUp}
                        onPointerCancel={handlePointerUp}
                        className={`relative h-[355px] sm:h-[465px] lg:h-[510px] w-full select-none touch-pan-y ${
                            isDraggingTruck ? 'cursor-grabbing' : 'cursor-grab'
                        }`}
                    >
                        <canvas ref={canvasRef} className="block h-full w-full" />

                        <AnimatePresence>
                            {lockedStageToast && (
                                <motion.div
                                    initial={{ opacity: 0, y: 10 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    exit={{ opacity: 0, y: 10 }}
                                    onPointerDown={(e) => e.stopPropagation()}
                                    className="absolute inset-x-4 bottom-4 z-20 mx-auto max-w-sm rounded-2xl border-2 border-amber-400/90 bg-[#0F1C2E]/95 p-3 text-white shadow-2xl flex items-center justify-between gap-2.5"
                                >
                                    <div className="min-w-0 text-xs">
                                        <div className="font-black text-amber-300">
                                            🔒 Nível {lockedStageToast.stage_number} bloqueado
                                        </div>
                                        <div className="text-[11px] text-slate-300">
                                            Conclua o Nível {lockedStageToast.stage_number - 1} ou vá à Eco-Zona livre!
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => driveToRoadStage(highestUnlockedIdx)}
                                        className="btn-tactile-gold shrink-0 min-h-[36px] rounded-xl px-3 text-[11px] font-black text-[#1E1E1E] cursor-pointer"
                                    >
                                        Ir p/ Nv.{highestUnlockedIdx + 1}
                                    </button>
                                </motion.div>
                            )}
                        </AnimatePresence>
                    </div>

                    {/* DEDICATED PLAY BAR DIRECTLY BELOW THE MAP */}
                    {activePlayableStage && (
                        <div
                            className={`border-t-2 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors ${
                                inEcoZone
                                    ? 'border-emerald-400/60 bg-gradient-to-r from-[#064E3B] via-[#065F46] to-[#064E3B]'
                                    : 'border-amber-400/40 bg-gradient-to-r from-[#0F1E34] via-[#162947] to-[#0F1E34]'
                            }`}
                        >
                            <div className="flex items-center gap-3 min-w-0">
                                <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/12 border border-white/20 text-2xl shadow-inner">
                                    {activePlayableStage.emoji}
                                </span>
                                <div className="min-w-0">
                                    <div
                                        className={`text-[10px] font-black uppercase tracking-wider ${
                                            inEcoZone ? 'text-emerald-300' : 'text-amber-300'
                                        }`}
                                    >
                                        {inEcoZone
                                            ? '🌿 Campo da Sustentabilidade · Acesso Livre'
                                            : `🚚 Módulo ${activeModule?.order_index || 1} · Nível ${activePlayableStage.stage_number} (${activePlayableStage.short_label})`}
                                    </div>
                                    <div className="truncate text-sm sm:text-base font-black text-white">
                                        {activePlayableStage.title}
                                    </div>
                                    <div className="text-[11px] font-semibold text-slate-200">
                                        {inEcoZone
                                            ? `${activePlayableStage.questions_count} perguntas ESG · Latinhas, Lixo e Elétricos`
                                            : `${activePlayableStage.questions_count} desafio(s) · +${activePlayableStage.total_xp_possible} XP`}
                                    </div>
                                </div>
                            </div>

                            <button
                                type="button"
                                onClick={() => {
                                    soundEngine.playClick();
                                    if (onDirectPlayFromTruck) {
                                        onDirectPlayFromTruck(activePlayableStage);
                                    } else {
                                        onOpenStageStart(activePlayableStage);
                                    }
                                }}
                                className={`w-full sm:w-auto shrink-0 min-h-[52px] rounded-2xl px-6 text-sm font-black uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer ${
                                    inEcoZone
                                        ? 'bg-gradient-to-b from-emerald-400 to-emerald-600 text-[#052E16] shadow-[0_4px_0_#064E3B] active:translate-y-[3px] transition'
                                        : 'btn-tactile-red text-white'
                                }`}
                            >
                                <Play className="h-5 w-5 fill-current" />
                                {inEcoZone ? 'PLAY · ECO-ROTA ESG' : 'PLAY · JOGAR AGORA'}
                            </button>
                        </div>
                    )}
                </div>

                {/* RIGHT SIDEBAR: ESG Ecosystem + Weekly Missions + Disciplines of Current Module */}
                <div className="lg:col-span-5 space-y-4">
                    {/* 1. ECOSSISTEMA ESG COCA-COLA */}
                    {sustainabilityZone && eco && (
                        <div className="rounded-3xl border-2 border-emerald-400/50 bg-gradient-to-br from-[#064E3B] via-[#0B3B32] to-[#0D2130] p-4 sm:p-5 text-white shadow-xl space-y-3">
                            <div className="flex items-start justify-between gap-2">
                                <div>
                                    <span className="inline-flex items-center gap-1 rounded-full bg-emerald-400/20 border border-emerald-300/40 px-2.5 py-0.5 text-[10px] font-black uppercase text-emerald-300">
                                        <Leaf className="h-3 w-3" />
                                        Ecossistema ESG Coca-Cola
                                    </span>
                                    <h3 className="mt-1 text-base font-black text-white">
                                        Campo da Sustentabilidade
                                    </h3>
                                </div>
                                <span className="shrink-0 rounded-2xl bg-black/30 border border-emerald-300/30 px-2.5 py-1 text-right">
                                    <div className="text-sm font-black text-emerald-300">
                                        {eco.user_eco_points} pts
                                    </div>
                                    <div className="text-[9px] font-bold text-amber-300 uppercase">
                                        {eco.economy_tier}
                                    </div>
                                </span>
                            </div>

                            <div className="grid grid-cols-3 gap-2 text-center">
                                <div className="rounded-2xl bg-black/25 p-2 border border-white/10">
                                    <div className="flex items-center justify-center gap-1 text-xs font-black text-emerald-300">
                                        <Zap className="h-3.5 w-3.5 text-amber-300" />
                                        {eco.co2_saved_kg} kg
                                    </div>
                                    <div className="text-[9px] font-bold text-emerald-100/75">CO₂ Evitado</div>
                                </div>
                                <div className="rounded-2xl bg-black/25 p-2 border border-white/10">
                                    <div className="flex items-center justify-center gap-1 text-xs font-black text-amber-300">
                                        <Recycle className="h-3.5 w-3.5 text-emerald-300" />
                                        {eco.cans_recycled_equiv}
                                    </div>
                                    <div className="text-[9px] font-bold text-emerald-100/75">Latinhas/PET</div>
                                </div>
                                <div className="rounded-2xl bg-black/25 p-2 border border-white/10">
                                    <div className="text-xs font-black text-white">{eco.company_eco_points}</div>
                                    <div className="text-[9px] font-bold text-emerald-100/75">Placar LOG TRF</div>
                                </div>
                            </div>

                            <div className="flex gap-2">
                                <button
                                    type="button"
                                    onClick={driveToEcoZone}
                                    className="flex-1 min-h-[40px] rounded-xl bg-white/12 border border-emerald-300/40 text-xs font-black text-emerald-200 hover:bg-white/20 transition cursor-pointer"
                                >
                                    🚚 Ir p/ Eco-Zona
                                </button>
                                <button
                                    type="button"
                                    onClick={() => {
                                        soundEngine.playClick();
                                        onDirectPlayFromTruck?.(sustainabilityZone);
                                    }}
                                    className="flex-1 min-h-[40px] rounded-xl bg-emerald-400 text-[#052E16] text-xs font-black uppercase hover:bg-emerald-300 transition flex items-center justify-center gap-1.5 cursor-pointer"
                                >
                                    <Play className="h-3.5 w-3.5 fill-current" />
                                    Jogar ESG
                                </button>
                            </div>
                        </div>
                    )}

                    {/* 2. MISSÕES DA SEMANA */}
                    {weeklyMissions.length > 0 && (
                        <div className="game-panel rounded-3xl p-4 space-y-2">
                            <div className="flex items-center justify-between px-1">
                                <span className="text-[11px] font-black uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
                                    <Target className="h-4 w-4 text-[#F40009]" />
                                    Missões da Semana
                                </span>
                                <span className="text-[10px] font-bold text-slate-400">
                                    {weeklyMissions.filter((m) => m.is_completed).length}/{weeklyMissions.length}
                                </span>
                            </div>
                            <div className="space-y-2">
                                {weeklyMissions.slice(0, 3).map((m) => (
                                    <div
                                        key={m.id}
                                        className="rounded-2xl bg-[#0A1424]/75 px-3 py-2 border border-white/10"
                                    >
                                        <div className="flex items-center justify-between gap-2 text-xs">
                                            <span className="font-extrabold text-white truncate flex items-center gap-1.5">
                                                {m.is_completed && (
                                                    <CheckCircle2 className="h-3.5 w-3.5 text-emerald-400 shrink-0" />
                                                )}
                                                {m.title}
                                            </span>
                                            <span className="shrink-0 rounded-lg bg-amber-400/20 px-2 py-0.5 text-[10px] font-black text-amber-300">
                                                +{m.xp_reward} XP
                                            </span>
                                        </div>
                                        <div className="mt-1.5 flex items-center gap-2">
                                            <div className="h-1.5 flex-1 overflow-hidden rounded-full bg-white/10">
                                                <div
                                                    className={`h-full rounded-full ${
                                                        m.is_completed ? 'bg-emerald-400' : 'bg-[#F40009]'
                                                    }`}
                                                    style={{ width: `${m.progress_percent}%` }}
                                                />
                                            </div>
                                            <span className="text-[10px] font-black text-slate-300">
                                                {m.progress_count}/{m.target_count}
                                            </span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* 3. DISCIPLINAS DO MÓDULO ATUAL */}
                    <div className="game-panel rounded-3xl p-4 space-y-2">
                        <div className="flex items-center justify-between px-1 mb-1">
                            <span className="text-[11px] font-black uppercase tracking-wider text-slate-200 truncate">
                                {activeModule?.emoji} Disciplinas · Módulo {activeModule?.order_index || 1}
                            </span>
                            <span className="text-[10px] font-bold text-slate-400 shrink-0">
                                {passedCount}/{nodeCount}
                            </span>
                        </div>

                        {stages.map((st, idx) => {
                            const isActive = !inEcoZone && idx === selectedIdx;
                            return (
                                <button
                                    key={`${st.game_module_id}-${st.stage_number}`}
                                    type="button"
                                    onClick={() => {
                                        if (st.unlocked) {
                                            driveToRoadStage(idx);
                                        } else {
                                            setLockedStageToast(st);
                                            soundEngine.playLocked();
                                        }
                                    }}
                                    className={`w-full min-h-[42px] flex items-center justify-between gap-2 rounded-2xl px-3 py-2 text-left transition cursor-pointer border ${
                                        !st.unlocked
                                            ? 'border-white/5 bg-[#0A1424]/50 opacity-60'
                                            : isActive
                                                ? 'border-amber-400 bg-[#1F3557] shadow-md'
                                                : 'border-white/10 bg-[#0F1E33]/80 hover:border-white/30'
                                    }`}
                                >
                                    <div className="flex items-center gap-2.5 min-w-0">
                                        <span className="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-white/10 text-sm">
                                            {st.unlocked ? st.emoji : '🔒'}
                                        </span>
                                        <div className="min-w-0">
                                            <div className="truncate text-xs font-black text-white">
                                                Nível {st.stage_number} · {st.short_label}
                                            </div>
                                            <div className="truncate text-[10px] font-semibold text-slate-400">
                                                {st.title}
                                            </div>
                                        </div>
                                    </div>

                                    {st.is_passed ? (
                                        <span className="shrink-0 text-xs font-black text-amber-300">
                                            {'★'.repeat(st.stars || 1)}
                                        </span>
                                    ) : st.unlocked ? (
                                        <span className="shrink-0 rounded-lg bg-[#F40009] px-2 py-0.5 text-[10px] font-black text-white">
                                            PLAY
                                        </span>
                                    ) : (
                                        <Lock className="h-3.5 w-3.5 text-slate-500 shrink-0" />
                                    )}
                                </button>
                            );
                        })}
                    </div>
                </div>
            </div>
        </div>
    );
}

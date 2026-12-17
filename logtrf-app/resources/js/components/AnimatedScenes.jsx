import React from 'react';
import { motion } from 'framer-motion';

const RAIN_DROPS = [
    { x: 25, delay: 0.0 },
    { x: 65, delay: 0.25 },
    { x: 105, delay: 0.5 },
    { x: 145, delay: 0.1 },
    { x: 185, delay: 0.4 },
    { x: 225, delay: 0.65 },
    { x: 265, delay: 0.2 },
    { x: 305, delay: 0.55 },
    { x: 345, delay: 0.3 },
    { x: 385, delay: 0.7 },
    { x: 425, delay: 0.15 },
    { x: 465, delay: 0.45 },
];

export function ScenarioScene({ sceneKey = 'bitrem_rain', outcome = null, compact = false }) {
    const isSafe = outcome === 'safe_rain_braking' || outcome === 'safe_stop_rest' || outcome === 'safe_urban_drive';
    const isDanger = outcome && !isSafe;

    if (sceneKey === 'dock_risk_inspection' || sceneKey === 'bitrem_inspection_yard') {
        return <RiskInspectionSvg sceneKey={sceneKey} />;
    }

    if (sceneKey === 'eco_sustainability_scene') {
        return <EcoElectricTruckScene isSafe={isSafe} isDanger={isDanger} compact={compact} />;
    }

    const skyGradient = sceneKey === 'night_highway_fatigue'
        ? ['#0B1120', '#1E293B']
        : sceneKey === 'urban_delivery_focus'
            ? ['#1F2937', '#374151']
            : ['#18212F', '#334155'];

    const speedLabel = isSafe
        ? '56 km/h · Seguro'
        : isDanger
            ? '84 km/h · Risco!'
            : sceneKey === 'urban_delivery_focus'
                ? '45 km/h · Urbana'
                : '80 km/h · Rodovia';

    return (
        <div
            className={`relative w-full overflow-hidden rounded-2xl bg-[#141821] ${
                compact ? 'h-40' : 'h-48 sm:h-56'
            }`}
        >
            <svg viewBox="0 0 500 210" className="h-full w-full" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <linearGradient id={`sky-${sceneKey}`} x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor={skyGradient[0]} />
                        <stop offset="100%" stopColor={skyGradient[1]} />
                    </linearGradient>
                    <linearGradient id="cokeTrailer" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#FF1A24" />
                        <stop offset="100%" stopColor="#C40007" />
                    </linearGradient>
                    <linearGradient id="headlightBeam" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stopColor="#FEF08A" stopOpacity="0.65" />
                        <stop offset="100%" stopColor="#FEF08A" stopOpacity="0" />
                    </linearGradient>
                </defs>

                {/* Sky */}
                <rect width="500" height="135" fill={`url(#sky-${sceneKey})`} />

                {/* Storm Clouds / Horizon */}
                <g opacity="0.55">
                    <ellipse cx="95" cy="34" rx="56" ry="20" fill="#475569" />
                    <ellipse cx="145" cy="38" rx="44" ry="18" fill="#64748B" />
                    <ellipse cx="325" cy="28" rx="64" ry="22" fill="#475569" />
                    <ellipse cx="395" cy="36" rx="52" ry="18" fill="#334155" />
                </g>

                {/* Distant Hills / City Silhouette */}
                <path d="M0 135 Q120 92 250 122 T500 112 L500 135 Z" fill="#1E293B" />

                {/* Highway Surface */}
                <rect y="132" width="500" height="78" fill="#20252E" />
                <rect y="132" width="500" height="4" fill="#94A3B8" opacity="0.4" />
                <rect y="198" width="500" height="4" fill="#EAB308" opacity="0.65" />

                {/* Animated Road Dashes */}
                <g className={isSafe ? 'animate-road-slow' : 'animate-road'}>
                    {[0, 44, 88, 132, 176, 220, 264, 308, 352, 396, 440, 484, 528].map((x) => (
                        <rect key={x} x={x} y="164" width="24" height="4" rx="2" fill="#E2E8F0" opacity="0.7" />
                    ))}
                </g>

                {/* Wet Road Reflection */}
                <rect y="148" width="500" height="44" fill="#38BDF8" opacity="0.06" />

                {/* Safe Distance Markers when safe outcome */}
                {isSafe && (
                    <g>
                        <motion.line
                            x1="395"
                            y1="158"
                            x2="478"
                            y2="158"
                            stroke="#10B981"
                            strokeWidth="3"
                            strokeDasharray="6 4"
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                        />
                        <text x="412" y="151" fill="#34D399" fontSize="10" fontWeight="800">
                            DISTÂNCIA 6s
                        </text>
                    </g>
                )}

                {/* Animated Coca-Cola Bitrem Semi-Truck */}
                <motion.g
                    animate={
                        isDanger
                            ? { x: [0, 8, -4, 6, 0], rotate: [0, -1.6, 1.4, -1.2, 0] }
                            : isSafe
                                ? { x: [0, -6, -4], y: [0, 0.5, 0] }
                                : { y: [0, -1.2, 0] }
                    }
                    transition={{
                        duration: isDanger ? 0.9 : 1.6,
                        repeat: isDanger ? 2 : Infinity,
                        ease: 'easeInOut',
                    }}
                    style={{ transformOrigin: '240px 145px' }}
                >
                    {/* Truck Shadow */}
                    <ellipse cx="220" cy="159" rx="168" ry="8" fill="#000000" opacity="0.45" />

                    {/* Headlight Cone */}
                    <polygon points="384,126 485,104 485,156 384,142" fill="url(#headlightBeam)" />

                    {/* Rear Trailer (Bitrem Trailer 1) */}
                    <rect x="46" y="76" width="122" height="62" rx="6" fill="url(#cokeTrailer)" stroke="#FFFFFF" strokeWidth="1.5" />
                    <path d="M56 108 Q96 90 158 106" fill="none" stroke="#FFFFFF" strokeWidth="3.5" strokeLinecap="round" opacity="0.92" />
                    <text x="64" y="97" fill="#FFFFFF" fontSize="10" fontWeight="900" letterSpacing="1">
                        LOG TRF
                    </text>
                    <text x="64" y="124" fill="#FEE2E2" fontSize="7.5" fontWeight="700">
                        UBERLÂNDIA REFRESCOS
                    </text>

                    {/* Articulated Coupling (Quinta Roda) */}
                    <rect x="168" y="120" width="14" height="10" rx="2" fill="#475569" />

                    {/* Front Trailer (Bitrem Trailer 2) */}
                    <rect x="179" y="76" width="126" height="62" rx="6" fill="url(#cokeTrailer)" stroke="#FFFFFF" strokeWidth="1.5" />
                    <path d="M189 112 Q242 86 296 108" fill="none" stroke="#FFFFFF" strokeWidth="4" strokeLinecap="round" />
                    <text x="196" y="98" fill="#FFFFFF" fontSize="11" fontWeight="900" letterSpacing="0.8">
                        SEGURANÇA
                    </text>
                    <rect x="275" y="83" width="22" height="12" rx="3" fill="#1E1E1E" />
                    <text x="278" y="92" fill="#FFFFFF" fontSize="7" fontWeight="800">
                        RTM
                    </text>

                    {/* Tractor Cab (Cavalo Mecânico) */}
                    <path
                        d="M312 88 H356 C366 88 374 96 378 108 L385 124 V142 H312 Z"
                        fill="#F40009"
                        stroke="#FFFFFF"
                        strokeWidth="1.5"
                    />
                    {/* Cab Windshield */}
                    <path d="M342 94 H356 C362 94 368 101 371 112 H342 Z" fill="#0F172A" />
                    <path d="M346 97 H355 L362 110 H346 Z" fill="#38BDF8" opacity="0.28" />
                    {/* Chrome Grille & Bumper */}
                    <rect x="373" y="123" width="12" height="14" rx="2" fill="#E2E8F0" />
                    <rect x="377" y="131" width="9" height="5" rx="2" fill="#FEF08A" />

                    {/* Wheels */}
                    {[72, 98, 146, 206, 232, 278, 326, 366].map((cx) => (
                        <g key={cx}>
                            <circle cx={cx} cy="144" r="11" fill="#111827" stroke="#475569" strokeWidth="2" />
                            <circle cx={cx} cy="144" r="4.5" fill="#CBD5E1" />
                        </g>
                    ))}

                    {/* Water Spray behind rear wheels */}
                    {sceneKey === 'bitrem_rain' && (
                        <g opacity="0.55">
                            <circle cx="48" cy="147" r="7" fill="#BAE6FD" />
                            <circle cx="38" cy="142" r="5" fill="#E0F2FE" />
                            <circle cx="29" cy="148" r="4" fill="#BAE6FD" />
                        </g>
                    )}
                </motion.g>

                {/* Animated Diagonal Raindrops */}
                {(sceneKey === 'bitrem_rain' || sceneKey === 'highway_slope_braking') && (
                    <g>
                        {RAIN_DROPS.map((drop, i) => (
                            <line
                                key={i}
                                x1={drop.x}
                                y1="0"
                                x2={drop.x - 9}
                                y2="22"
                                stroke="#BAE6FD"
                                strokeWidth="1.8"
                                strokeLinecap="round"
                                className="animate-rain"
                                style={{ animationDelay: `${drop.delay}s` }}
                            />
                        ))}
                    </g>
                )}

                {/* Hazard Warning Overlay for Dangerous Decision */}
                {isDanger && (
                    <g>
                        <rect width="500" height="210" fill="#DC2626" opacity="0.16" />
                        <rect x="18" y="14" width="168" height="26" rx="13" fill="#DC2626" />
                        <text x="30" y="31" fill="#FFFFFF" fontSize="10.5" fontWeight="800">
                            ⚠ ALERTA DE RISCO CRÍTICO
                        </text>
                    </g>
                )}

                {/* Safe Shield Overlay for Correct Decision */}
                {isSafe && (
                    <g>
                        <rect width="500" height="210" fill="#059669" opacity="0.12" />
                        <rect x="18" y="14" width="165" height="26" rx="13" fill="#059669" />
                        <text x="30" y="31" fill="#FFFFFF" fontSize="10.5" fontWeight="800">
                            ✓ DECISÃO SEGURA RTM
                        </text>
                    </g>
                )}
            </svg>

            {/* Telemetry Pill Badge */}
            <div
                className={`absolute right-3 top-3 flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold tracking-wide backdrop-blur-md ${
                    isSafe
                        ? 'bg-emerald-600/90 text-white'
                        : isDanger
                            ? 'bg-red-600/90 text-white'
                            : 'bg-black/65 text-white border border-white/15'
                }`}
            >
                <span
                    className={`h-2 w-2 rounded-full ${
                        isSafe ? 'bg-emerald-200' : isDanger ? 'bg-red-200 animate-ping' : 'bg-[#F40009]'
                    }`}
                />
                {speedLabel}
            </div>
        </div>
    );
}

function EcoElectricTruckScene({ isSafe, isDanger, compact }) {
    return (
        <div
            className={`relative w-full overflow-hidden rounded-2xl bg-[#0F2A24] ${
                compact ? 'h-40' : 'h-48 sm:h-56'
            }`}
        >
            <svg viewBox="0 0 500 210" className="h-full w-full" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <linearGradient id="ecoSky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#BAE6FD" />
                        <stop offset="100%" stopColor="#DCFCE7" />
                    </linearGradient>
                    <linearGradient id="ecoCokeBody" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#F40009" />
                        <stop offset="100%" stopColor="#B91C1C" />
                    </linearGradient>
                </defs>

                {/* Clean sunny green sky */}
                <rect width="500" height="135" fill="url(#ecoSky)" />
                <circle cx="430" cy="40" r="22" fill="#FDE047" opacity="0.85" />
                <g fill="#FFFFFF" opacity="0.85">
                    <ellipse cx="90" cy="36" rx="34" ry="13" />
                    <ellipse cx="122" cy="34" rx="28" ry="11" />
                    <ellipse cx="290" cy="30" rx="36" ry="12" />
                </g>

                {/* Green rolling eco hills & trees */}
                <path d="M0 135 Q125 84 260 120 T500 108 L500 135 Z" fill="#34D399" opacity="0.65" />
                {[45, 110, 395, 455].map((tx) => (
                    <g key={tx} transform={`translate(${tx}, 105)`}>
                        <rect x="-3" y="10" width="6" height="20" fill="#78350F" />
                        <circle cx="0" cy="4" r="16" fill="#059669" />
                        <circle cx="-5" cy="-1" r="9" fill="#10B981" />
                    </g>
                ))}

                {/* Recycling Bin & Solar EV Charger landmark */}
                <g transform="translate(335, 92)">
                    <rect x="0" y="10" width="22" height="30" rx="4" fill="#10B981" stroke="#FFFFFF" strokeWidth="1.5" />
                    <text x="11" y="29" textAnchor="middle" fill="#FFFFFF" fontSize="11" fontWeight="900">♻</text>
                    <rect x="30" y="6" width="16" height="34" rx="3" fill="#0EA5E9" stroke="#FFFFFF" strokeWidth="1.5" />
                    <text x="38" y="27" textAnchor="middle" fill="#FDE047" fontSize="12" fontWeight="900">⚡</text>
                </g>

                {/* Clean Eco Road */}
                <rect y="132" width="500" height="78" fill="#1F2937" />
                <g className="animate-road-slow">
                    {[0, 44, 88, 132, 176, 220, 264, 308, 352, 396, 440, 484, 528].map((x) => (
                        <rect key={x} x={x} y="166" width="22" height="4" rx="2" fill="#34D399" opacity="0.85" />
                    ))}
                </g>

                {/* Animated Coca-Cola Electric Truck (100% Zero Emission) */}
                <motion.g
                    animate={{ y: [0, -1.5, 0] }}
                    transition={{ duration: 1.5, repeat: Infinity, ease: 'easeInOut' }}
                >
                    <ellipse cx="195" cy="160" rx="108" ry="8" fill="#000000" opacity="0.35" />
                    {/* Cargo Box */}
                    <rect x="92" y="76" width="142" height="66" rx="7" fill="url(#ecoCokeBody)" stroke="#FFFFFF" strokeWidth="1.8" />
                    <path d="M104 114 Q162 86 224 110" fill="none" stroke="#FFFFFF" strokeWidth="4" strokeLinecap="round" />
                    <text x="108" y="98" fill="#FFFFFF" fontSize="11" fontWeight="900">ECO FROTA</text>
                    <rect x="192" y="83" width="34" height="14" rx="4" fill="#10B981" />
                    <text x="209" y="93" textAnchor="middle" fill="#FFFFFF" fontSize="8" fontWeight="900">100%⚡</text>

                    {/* Sleek Electric Cab */}
                    <path d="M238 88 H278 C288 88 296 96 300 109 L306 126 V142 H238 Z" fill="#FFFFFF" stroke="#10B981" strokeWidth="2" />
                    <path d="M262 94 H279 C285 94 290 101 293 112 H262 Z" fill="#0F172A" />
                    <rect x="295" y="128" width="11" height="6" rx="2" fill="#34D399" />

                    {/* Wheels */}
                    {[126, 204, 282].map((cx) => (
                        <g key={cx}>
                            <circle cx={cx} cy="144" r="12" fill="#111827" stroke="#34D399" strokeWidth="2" />
                            <circle cx={cx} cy="144" r="4.5" fill="#E2E8F0" />
                        </g>
                    ))}
                </motion.g>

                {isSafe && (
                    <g>
                        <rect x="16" y="14" width="192" height="26" rx="13" fill="#059669" />
                        <text x="28" y="31" fill="#FFFFFF" fontSize="10.5" fontWeight="900">
                            🌿 +ECO-PONTOS · ECONOMIA ESG
                        </text>
                    </g>
                )}
                {isDanger && (
                    <g>
                        <rect x="16" y="14" width="180" height="26" rx="13" fill="#DC2626" />
                        <text x="28" y="31" fill="#FFFFFF" fontSize="10.5" fontWeight="900">
                            ⚠ IMPACTO AMBIENTAL NEGATIVO
                        </text>
                    </g>
                )}
            </svg>

            <div className="absolute right-3 top-3 flex items-center gap-1.5 rounded-full bg-emerald-600/95 px-3 py-1 text-[11px] font-black text-white shadow">
                ⚡ Zero CO₂ · ESG
            </div>
        </div>
    );
}

export function RiskInspectionSvg({ sceneKey = 'dock_risk_inspection' }) {
    if (sceneKey === 'bitrem_inspection_yard') {
        return (
            <svg viewBox="0 0 500 280" className="h-full w-full select-none" preserveAspectRatio="xMidYMid slice">
                <rect width="500" height="280" fill="#1E293B" />
                {/* Yard sky & warehouse roof */}
                <rect width="500" height="115" fill="#334155" />
                <rect x="0" y="115" width="500" height="165" fill="#475569" />
                {/* Safety yellow lane lines */}
                <line x1="0" y1="230" x2="500" y2="230" stroke="#FACC15" strokeWidth="4" strokeDasharray="16 10" />
                {/* Warehouse Wall */}
                <rect x="20" y="26" width="460" height="88" rx="6" fill="#1E293B" stroke="#64748B" strokeWidth="2" />
                <text x="40" y="54" fill="#F40009" fontSize="14" fontWeight="900">LOG TRF · PÁTIO DE EXPEDIÇÃO 360°</text>
                <text x="40" y="72" fill="#CBD5E1" fontSize="9.5" fontWeight="600">INSPEÇÃO PRÉ-VIAGEM DO BITREM</text>

                {/* Bitrem Cavalo + Carreta */}
                <path d="M55 110 H125 V195 H55 Z" fill="#F40009" stroke="#FFFFFF" strokeWidth="1.5" rx="6" />
                <rect x="65" y="122" width="38" height="26" rx="3" fill="#0F172A" />
                {/* Fifth wheel area (x=27%, y=64% -> ~135, 179) */}
                <rect x="122" y="168" width="26" height="16" rx="3" fill="#F59E0B" stroke="#1E1E1E" strokeWidth="2" />
                <text x="115" y="163" fill="#FDE68A" fontSize="8" fontWeight="800">5ª RODA</text>

                {/* Trailer Body */}
                <rect x="148" y="96" width="295" height="98" rx="6" fill="#DC2626" stroke="#FFFFFF" strokeWidth="1.5" />
                <text x="172" y="124" fill="#FFFFFF" fontSize="12" fontWeight="900">UBERLÂNDIA REFRESCOS</text>

                {/* Loose Strap visual (x=54%, y=47% -> ~270, 132) */}
                <path d="M252 100 Q278 138 294 166" fill="none" stroke="#FACC15" strokeWidth="5" strokeDasharray="5 3" />
                <path d="M266 122 L288 148" stroke="#FEF08A" strokeWidth="2" />

                {/* Broken rear tail light (x=86%, y=58% -> ~430, 162) */}
                <rect x="424" y="148" width="18" height="28" rx="3" fill="#1F2937" stroke="#94A3B8" strokeWidth="1.5" />
                <line x1="426" y1="150" x2="440" y2="174" stroke="#EF4444" strokeWidth="2.5" />

                {/* Wheels & Missing Wheel Chock area (x=42%, y=78% -> ~210, 218) */}
                {[82, 112, 182, 214, 365, 398].map((cx) => (
                    <g key={cx}>
                        <circle cx={cx} cy="204" r="17" fill="#0F172A" stroke="#64748B" strokeWidth="2.5" />
                        <circle cx={cx} cy="204" r="6" fill="#CBD5E1" />
                    </g>
                ))}
                {/* Empty chock outline warning */}
                <polygon points="196,222 222,222 214,209" fill="none" stroke="#FACC15" strokeWidth="2" strokeDasharray="3 2" />
            </svg>
        );
    }

    // Default: dock_risk_inspection (5 hotspots aligned to exact % coordinates)
    return (
        <svg viewBox="0 0 500 280" className="h-full w-full select-none" preserveAspectRatio="xMidYMid slice">
            {/* Warehouse Interior & Dock Floor */}
            <rect width="500" height="145" fill="#273142" />
            <rect y="145" width="500" height="135" fill="#4B5563" />

            {/* Dock Building Header */}
            <rect x="0" y="0" width="500" height="36" fill="#141416" />
            <rect x="0" y="34" width="500" height="3" fill="#F40009" />
            <text x="16" y="23" fill="#FFFFFF" fontSize="11.5" fontWeight="900" letterSpacing="0.8">
                DOCA 04 · LOG TRF UBERLÂNDIA REFRESCOS
            </text>

            {/* Pedestrian Safety Lane */}
            <rect x="275" y="185" width="210" height="72" fill="#374151" stroke="#FACC15" strokeWidth="2.5" strokeDasharray="10 6" />
            <text x="290" y="250" fill="#FDE047" fontSize="8.5" fontWeight="800">FAIXA OPERACIONAL · EPI OBRIGATÓRIO</text>

            {/* Delivery Truck Cab (Left) — Hotspot #5 Phone on dashboard at x=15% (75), y=45% (126) */}
            <path d="M24 96 H102 V202 H24 Z" fill="#F40009" stroke="#FFFFFF" strokeWidth="1.5" />
            <rect x="34" y="106" width="56" height="34" rx="4" fill="#0F172A" />
            {/* Glowing phone on dashboard */}
            <rect x="68" y="121" width="14" height="20" rx="2" fill="#38BDF8" stroke="#FFFFFF" strokeWidth="1.5" />
            <circle cx="75" cy="136" r="1.5" fill="#FFFFFF" />

            {/* Delivery Truck Side Bays — Hotspot #1 Loose Retention Bar at x=37% (185), y=42% (118) */}
            <rect x="106" y="78" width="166" height="122" rx="5" fill="#DC2626" stroke="#FFFFFF" strokeWidth="1.5" />
            {/* Open Bay with Crates */}
            <rect x="118" y="92" width="140" height="94" rx="3" fill="#1E293B" />
            {/* Stacked Red Beverage Crates */}
            {[98, 122, 146].map((y) => (
                <g key={y}>
                    <rect x="126" y={y} width="54" height="20" rx="2" fill="#B91C1C" stroke="#FCA5A5" strokeWidth="1" />
                    <rect x="188" y={y} width="54" height="20" rx="2" fill="#B91C1C" stroke="#FCA5A5" strokeWidth="1" />
                </g>
            ))}
            {/* Tilted/Unlatched Retention Bar */}
            <line x1="158" y1="104" x2="220" y2="132" stroke="#FACC15" strokeWidth="5.5" strokeLinecap="round" />

            {/* Truck Wheels — Hotspot #3 Worn Rear Tire at x=29% (145), y=76% (213) */}
            <circle cx="62" cy="212" r="20" fill="#111827" stroke="#6B7280" strokeWidth="3" />
            <circle cx="62" cy="212" r="7" fill="#D1D5DB" />
            {/* Bald/Damaged Rear Tire */}
            <circle cx="145" cy="212" r="21" fill="#111827" stroke="#EF4444" strokeWidth="3" strokeDasharray="6 3" />
            <circle cx="145" cy="212" r="7" fill="#FCA5A5" />

            {/* Worker without reflective vest — Hotspot #4 at x=61% (305), y=67% (188) */}
            <g transform="translate(290, 148)">
                <circle cx="16" cy="14" r="10" fill="#FDBA74" />
                {/* Dark plain shirt (missing bright vest!) */}
                <rect x="5" y="25" width="22" height="34" rx="5" fill="#334155" stroke="#94A3B8" strokeWidth="1.2" />
                <rect x="7" y="59" width="7" height="24" rx="2" fill="#1E293B" />
                <rect x="18" y="59" width="7" height="24" rx="2" fill="#1E293B" />
            </g>

            {/* Unstable Pallet without stretch film — Hotspot #2 at x=76% (380), y=54% (151) */}
            <g transform="translate(348, 108)">
                {/* Wooden Pallet Base */}
                <rect x="4" y="74" width="74" height="10" rx="2" fill="#B45309" />
                {/* Leaning stacked cases */}
                <g transform="rotate(6 38 72)">
                    <rect x="10" y="50" width="60" height="22" rx="2" fill="#EF4444" stroke="#FFFFFF" strokeWidth="1" />
                    <rect x="14" y="28" width="58" height="21" rx="2" fill="#DC2626" stroke="#FFFFFF" strokeWidth="1" />
                    <rect x="20" y="8" width="52" height="19" rx="2" fill="#F40009" stroke="#FDE047" strokeWidth="1.2" />
                </g>
            </g>
        </svg>
    );
}

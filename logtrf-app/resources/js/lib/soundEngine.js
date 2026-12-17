/**
 * Lightweight 100% Offline Web Audio Synthesizer for LOG TRF – Segurança em Jogo:
 * - Crisp tactile click, map drag, bottle-fizz celebration, correct/wrong chimes
 * - Cheerful Coca-Cola-inspired refreshing jingle loop (original upbeat 5-note sparkle groove)
 */

let audioCtx = null;
let sfxEnabled = true;
let musicEnabled = false;
let musicTimerId = null;
let musicStep = 0;

function getCtx() {
    if (typeof window === 'undefined') {
        return null;
    }
    const Ctx = window.AudioContext || window.webkitAudioContext;
    if (!Ctx) {
        return null;
    }
    if (!audioCtx) {
        audioCtx = new Ctx();
    }
    if (audioCtx.state === 'suspended') {
        audioCtx.resume().catch(() => undefined);
    }
    return audioCtx;
}

function playTone(freq, duration = 0.1, type = 'triangle', volume = 0.08, delay = 0) {
    if (!sfxEnabled) {
        return;
    }
    const ctx = getCtx();
    if (!ctx) {
        return;
    }
    try {
        const now = ctx.currentTime + delay;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.linearRampToValueAtTime(volume, now + 0.012);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(now);
        osc.stop(now + duration + 0.02);
    } catch {
        // Ignore audio errors
    }
}

export const soundEngine = {
    isSfxEnabled: () => sfxEnabled,
    isMusicEnabled: () => musicEnabled,

    setSfxEnabled: (val) => {
        sfxEnabled = Boolean(val);
    },

    playClick: () => {
        playTone(680, 0.055, 'sine', 0.065);
        playTone(980, 0.04, 'triangle', 0.035, 0.025);
    },

    playTruckMove: (pitchOffset = 0) => {
        playTone(420 + pitchOffset * 28, 0.055, 'triangle', 0.05);
    },

    playLevelDot: () => {
        playTone(587.33, 0.07, 'triangle', 0.075);
        playTone(880, 0.1, 'sine', 0.075, 0.055);
    },

    playLocked: () => {
        playTone(210, 0.1, 'sawtooth', 0.045);
        playTone(170, 0.12, 'sawtooth', 0.04, 0.08);
    },

    playCorrect: () => {
        playTone(523.25, 0.09, 'triangle', 0.085, 0);
        playTone(659.25, 0.09, 'triangle', 0.085, 0.08);
        playTone(783.99, 0.14, 'sine', 0.09, 0.16);
        playTone(1046.5, 0.22, 'sine', 0.085, 0.25);
    },

    playWrong: () => {
        playTone(310, 0.14, 'triangle', 0.065, 0);
        playTone(245, 0.18, 'triangle', 0.06, 0.12);
    },

    // Refreshing bottle-open fizz + sparkling bubbles!
    playBottleFizz: () => {
        if (!sfxEnabled) {
            return;
        }
        const ctx = getCtx();
        if (!ctx) {
            return;
        }
        try {
            const bufferSize = Math.floor(ctx.sampleRate * 0.24);
            const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
            const data = buffer.getChannelData(0);
            for (let i = 0; i < bufferSize; i++) {
                data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (bufferSize * 0.35));
            }
            const noise = ctx.createBufferSource();
            noise.buffer = buffer;

            const filter = ctx.createBiquadFilter();
            filter.type = 'bandpass';
            filter.frequency.setValueAtTime(4200, ctx.currentTime);
            filter.Q.setValueAtTime(1.4, ctx.currentTime);

            const gain = ctx.createGain();
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.24);

            noise.connect(filter);
            filter.connect(gain);
            gain.connect(ctx.destination);
            noise.start();

            // Sparkle bubbles
            playTone(1180, 0.05, 'sine', 0.04, 0.06);
            playTone(1480, 0.06, 'sine', 0.04, 0.13);
        } catch {
            // Ignore
        }
    },

    // Joyful 5-note Coca-Cola-inspired upbeat victory fanfare!
    playFanfare: () => {
        const notes = [
            [523.25, 0.0],   // C5
            [659.25, 0.11],  // E5
            [783.99, 0.22],  // G5
            [659.25, 0.34],  // E5
            [1046.5, 0.45],  // C6!
        ];
        notes.forEach(([f, d]) => playTone(f, 0.22, 'triangle', 0.09, d));
        soundEngine.playBottleFizz();
    },

    // Upbeat refreshing background jingle loop (warm marimba + soft bass groove)
    startMusic: () => {
        if (musicEnabled) {
            return;
        }
        const ctx = getCtx();
        if (!ctx) {
            return;
        }
        musicEnabled = true;
        musicStep = 0;

        // Cheerful 16-step pop-jingle pattern inspired by uplifting soda commercials (C major / G / Am / F)
        const melody = [
            523.25, 0, 659.25, 783.99,
            880.0, 0, 783.99, 659.25,
            587.33, 659.25, 698.46, 0,
            783.99, 659.25, 523.25, 0,
            659.25, 783.99, 1046.5, 0,
            880.0, 783.99, 659.25, 0,
            698.46, 0, 659.25, 587.33,
            523.25, 0, 392.0, 0,
        ];
        const bass = [
            130.81, 0, 0, 0,
            196.0, 0, 0, 0,
            174.61, 0, 0, 0,
            196.0, 0, 130.81, 0,
            220.0, 0, 0, 0,
            174.61, 0, 0, 0,
            146.83, 0, 196.0, 0,
            130.81, 0, 0, 0,
        ];

        const tick = () => {
            if (!musicEnabled) {
                return;
            }
            const c = getCtx();
            if (!c) {
                return;
            }
            const idx = musicStep % melody.length;
            const mFreq = melody[idx];
            const bFreq = bass[idx];

            if (mFreq > 0) {
                try {
                    const osc = c.createOscillator();
                    const gain = c.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(mFreq, c.currentTime);
                    gain.gain.setValueAtTime(0.0001, c.currentTime);
                    gain.gain.linearRampToValueAtTime(0.042, c.currentTime + 0.015);
                    gain.gain.exponentialRampToValueAtTime(0.0001, c.currentTime + 0.22);
                    osc.connect(gain);
                    gain.connect(c.destination);
                    osc.start();
                    osc.stop(c.currentTime + 0.24);
                } catch {
                    // ignore
                }
            }

            if (bFreq > 0) {
                try {
                    const osc = c.createOscillator();
                    const gain = c.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(bFreq, c.currentTime);
                    gain.gain.setValueAtTime(0.0001, c.currentTime);
                    gain.gain.linearRampToValueAtTime(0.032, c.currentTime + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, c.currentTime + 0.34);
                    osc.connect(gain);
                    gain.connect(c.destination);
                    osc.start();
                    osc.stop(c.currentTime + 0.36);
                } catch {
                    // ignore
                }
            }

            musicStep++;
        };

        tick();
        musicTimerId = window.setInterval(tick, 240);
    },

    stopMusic: () => {
        musicEnabled = false;
        if (musicTimerId !== null) {
            window.clearInterval(musicTimerId);
            musicTimerId = null;
        }
    },

    toggleMusic: () => {
        if (musicEnabled) {
            soundEngine.stopMusic();
            return false;
        }
        soundEngine.startMusic();
        return true;
    },
};

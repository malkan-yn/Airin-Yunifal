/**
 * Procedural Literary SFX Engine (Web Audio API — Zero External Audio Files)
 * Synthesizes warm, tactile physical-book sounds:
 * - Publisher loader shimmer
 * - Hardcover book open (leather creak + air whoosh)
 * - Hardcover book close (damped heavy book thud)
 * - Paper page flip (fibrous parchment rustle)
 * - Envelope wax seal crack + paper slide
 * - Letter fold close
 * - Historical journal tick
 */

export function initSoundEffects() {
    let ctx = null;
    let noiseBuffer = null;

    const ensureContext = () => {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return null;
            if (!ctx) {
                ctx = new AudioCtx();
            }
            if (ctx.state === 'suspended') {
                ctx.resume().catch(() => {});
            }
            if (!noiseBuffer && ctx) {
                const sampleRate = ctx.sampleRate;
                const length = sampleRate * 1.5;
                noiseBuffer = ctx.createBuffer(1, length, sampleRate);
                const data = noiseBuffer.getChannelData(0);
                // Warm pink-tinted noise for organic paper/cloth textures
                let b0 = 0, b1 = 0, b2 = 0;
                for (let i = 0; i < length; i++) {
                    const white = Math.random() * 2 - 1;
                    b0 = 0.997 * b0 + white * 0.029;
                    b1 = 0.985 * b1 + white * 0.032;
                    b2 = 0.950 * b2 + white * 0.048;
                    data[i] = (b0 + b1 + b2 + white * 0.12) * 1.8;
                }
            }
            return ctx;
        } catch {
            return null;
        }
    };

    // Unlock AudioContext silently on the first user interaction anywhere
    const unlockOnce = () => {
        ensureContext();
    };
    window.addEventListener('pointerdown', unlockOnce, { once: true, passive: true });
    window.addEventListener('keydown', unlockOnce, { once: true, passive: true });

    /**
     * 1. Initial Publisher Curtain Shimmer (plays if browser allows audio)
     */
    const playLoaderShimmer = () => {
        const audio = ensureContext();
        if (!audio || audio.state !== 'running') return;
        const now = audio.currentTime;
        const notes = [293.66, 440.0, 523.25, 659.25]; // Dm9 shimmer

        notes.forEach((freq, i) => {
            const osc = audio.createOscillator();
            const gain = audio.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, now + i * 0.08);
            gain.gain.setValueAtTime(0.0001, now + i * 0.08);
            gain.gain.linearRampToValueAtTime(0.028, now + i * 0.08 + 0.06);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.08 + 1.1);
            osc.connect(gain);
            gain.connect(audio.destination);
            osc.start(now + i * 0.08);
            osc.stop(now + i * 0.08 + 1.15);
        });
    };

    /**
     * 2. Heavy Hardcover Book Opening (leather spine lift + sweeping page air whoosh)
     */
    const playBookOpen = () => {
        const audio = ensureContext();
        if (!audio || !noiseBuffer) return;
        const now = audio.currentTime;

        // Subtle wooden/leather cover unlatch thump
        const thumpOsc = audio.createOscillator();
        const thumpGain = audio.createGain();
        thumpOsc.type = 'sine';
        thumpOsc.frequency.setValueAtTime(115, now);
        thumpOsc.frequency.exponentialRampToValueAtTime(48, now + 0.18);
        thumpGain.gain.setValueAtTime(0.0001, now);
        thumpGain.gain.linearRampToValueAtTime(0.14, now + 0.015);
        thumpGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.22);
        thumpOsc.connect(thumpGain);
        thumpGain.connect(audio.destination);
        thumpOsc.start(now);
        thumpOsc.stop(now + 0.24);

        // Long velvet cloth & air sweep while cover swings 166deg
        const noise = audio.createBufferSource();
        noise.buffer = noiseBuffer;
        const filter = audio.createBiquadFilter();
        filter.type = 'bandpass';
        filter.Q.setValueAtTime(1.1, now);
        filter.frequency.setValueAtTime(320, now + 0.15);
        filter.frequency.exponentialRampToValueAtTime(1150, now + 0.65);
        filter.frequency.exponentialRampToValueAtTime(420, now + 1.25);

        const nGain = audio.createGain();
        nGain.gain.setValueAtTime(0.0001, now + 0.15);
        nGain.gain.linearRampToValueAtTime(0.13, now + 0.52);
        nGain.gain.exponentialRampToValueAtTime(0.0001, now + 1.3);

        noise.connect(filter);
        filter.connect(nGain);
        nGain.connect(audio.destination);
        noise.start(now + 0.12);
        noise.stop(now + 1.35);
    };

    /**
     * 3. Hardcover Book Closing (paper settle + satisfying heavy closed-book thud)
     */
    const playBookClose = () => {
        const audio = ensureContext();
        if (!audio || !noiseBuffer) return;
        const now = audio.currentTime;

        // Soft air rush before cover lands
        const air = audio.createBufferSource();
        air.buffer = noiseBuffer;
        const filter = audio.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(900, now + 0.15);
        filter.frequency.exponentialRampToValueAtTime(280, now + 0.85);
        const aGain = audio.createGain();
        aGain.gain.setValueAtTime(0.0001, now + 0.15);
        aGain.gain.linearRampToValueAtTime(0.09, now + 0.45);
        aGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.9);
        air.connect(filter);
        filter.connect(aGain);
        aGain.connect(audio.destination);
        air.start(now + 0.15);
        air.stop(now + 0.92);

        // Deep cushioned book thud timed as cover shuts
        const thudTime = now + 0.95;
        const osc = audio.createOscillator();
        const tGain = audio.createGain();
        osc.type = 'triangle';
        osc.frequency.setValueAtTime(125, thudTime);
        osc.frequency.exponentialRampToValueAtTime(42, thudTime + 0.22);
        tGain.gain.setValueAtTime(0.0001, thudTime);
        tGain.gain.linearRampToValueAtTime(0.24, thudTime + 0.012);
        tGain.gain.exponentialRampToValueAtTime(0.0001, thudTime + 0.28);
        osc.connect(tGain);
        tGain.connect(audio.destination);
        osc.start(thudTime);
        osc.stop(thudTime + 0.3);
    };

    /**
     * 4. Page Turn Rustle (crisp aged-paper brush)
     */
    const playPageFlip = () => {
        const audio = ensureContext();
        if (!audio || !noiseBuffer) return;
        const now = audio.currentTime;

        const src = audio.createBufferSource();
        src.buffer = noiseBuffer;

        const filter = audio.createBiquadFilter();
        filter.type = 'bandpass';
        filter.Q.setValueAtTime(1.5, now);
        filter.frequency.setValueAtTime(1350, now);
        filter.frequency.exponentialRampToValueAtTime(2900, now + 0.08);
        filter.frequency.exponentialRampToValueAtTime(880, now + 0.24);

        const gain = audio.createGain();
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.linearRampToValueAtTime(0.16, now + 0.045);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.25);

        src.connect(filter);
        filter.connect(gain);
        gain.connect(audio.destination);
        src.start(now, Math.random() * 0.35);
        src.stop(now + 0.27);
    };

    /**
     * 5. Sealed Envelope Open (wax seal snap + vintage paper slide out)
     */
    const playEnvelopeOpen = () => {
        const audio = ensureContext();
        if (!audio || !noiseBuffer) return;
        const now = audio.currentTime;

        // Subtle wax seal crack
        const crack = audio.createOscillator();
        const cGain = audio.createGain();
        crack.type = 'triangle';
        crack.frequency.setValueAtTime(520, now + 0.18);
        crack.frequency.exponentialRampToValueAtTime(140, now + 0.25);
        cGain.gain.setValueAtTime(0.0001, now + 0.18);
        cGain.gain.linearRampToValueAtTime(0.1, now + 0.19);
        cGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.26);
        crack.connect(cGain);
        cGain.connect(audio.destination);
        crack.start(now + 0.18);
        crack.stop(now + 0.27);

        // Smooth paper slide out
        const slide = audio.createBufferSource();
        slide.buffer = noiseBuffer;
        const filter = audio.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(1100, now + 0.35);
        filter.frequency.exponentialRampToValueAtTime(2200, now + 0.65);
        const sGain = audio.createGain();
        sGain.gain.setValueAtTime(0.0001, now + 0.35);
        sGain.gain.linearRampToValueAtTime(0.11, now + 0.48);
        sGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.78);
        slide.connect(filter);
        filter.connect(sGain);
        sGain.connect(audio.destination);
        slide.start(now + 0.35);
        slide.stop(now + 0.8);
    };

    /**
     * 6. Letter Fold / Close
     */
    const playEnvelopeClose = () => {
        const audio = ensureContext();
        if (!audio || !noiseBuffer) return;
        const now = audio.currentTime;

        const src = audio.createBufferSource();
        src.buffer = noiseBuffer;
        const filter = audio.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(1650, now);
        filter.frequency.exponentialRampToValueAtTime(700, now + 0.18);

        const gain = audio.createGain();
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.linearRampToValueAtTime(0.1, now + 0.03);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.2);

        src.connect(filter);
        filter.connect(gain);
        gain.connect(audio.destination);
        src.start(now, 0.2);
        src.stop(now + 0.22);
    };

    /**
     * 7. Delicate Brass / Journal Click for Timeline Milestones
     */
    const playTimelineTick = () => {
        const audio = ensureContext();
        if (!audio) return;
        const now = audio.currentTime;

        const osc = audio.createOscillator();
        const gain = audio.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(680, now);
        osc.frequency.exponentialRampToValueAtTime(320, now + 0.06);
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.linearRampToValueAtTime(0.065, now + 0.008);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.075);

        osc.connect(gain);
        gain.connect(audio.destination);
        osc.start(now);
        osc.stop(now + 0.08);
    };

    return {
        playLoaderShimmer,
        playBookOpen,
        playBookClose,
        playPageFlip,
        playEnvelopeOpen,
        playEnvelopeClose,
        playTimelineTick,
    };
}

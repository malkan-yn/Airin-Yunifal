/**
 * Music Controller
 * - Attempts automatic playback of public/audio/theme.mp3 immediately on load.
 * - If the browser blocks unmuted autoplay on a fresh tab, starts seamlessly
 *   on the very first pointer/key interaction anywhere on the page (unless muted).
 * - Speaker button remains available at all times to pause/mute or resume playback.
 */
export function initMusicToggle() {
    const toggleBtn = document.getElementById('music-toggle-btn');
    const customAudio = document.getElementById('custom-bg-audio');
    const iconOff = document.getElementById('music-icon-off');
    const iconOn = document.getElementById('music-icon-on');

    if (!toggleBtn) return;

    const BALLAD_BARS = [
        { bass: 130.81, arp: [261.63, 329.63, 392.0, 493.88], melody: [659.25, 587.33] },
        { bass: 123.47, arp: [246.94, 293.66, 392.0, 493.88], melody: [587.33, 523.25] },
        { bass: 110.0,  arp: [220.0, 261.63, 329.63, 392.0],  melody: [523.25, 493.88] },
        { bass: 87.31,  arp: [174.61, 220.0, 261.63, 329.63], melody: [440.0, 392.0] },
    ];

    let isPlaying = false;
    let userManuallyMuted = false;
    let usingCustomAudio = false;
    let customTrackChecked = false;
    let customTrackAvailable = false;

    let audioCtx = null;
    let masterGain = null;
    let barTimer = null;
    let barIndex = 0;

    const updateUI = (playing) => {
        isPlaying = playing;
        toggleBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        iconOff?.classList.toggle('hidden', playing);
        iconOn?.classList.toggle('hidden', !playing);
    };

    const triggerPianoNote = (freq, startTime, duration, peakGain, warmthHz = 950) => {
        if (!audioCtx || !masterGain) return;
        const osc = audioCtx.createOscillator();
        const overtone = audioCtx.createOscillator();
        const filter = audioCtx.createBiquadFilter();
        const gain = audioCtx.createGain();

        osc.type = 'triangle';
        osc.frequency.setValueAtTime(freq, startTime);

        overtone.type = 'sine';
        overtone.frequency.setValueAtTime(freq * 2, startTime);

        const overtoneGain = audioCtx.createGain();
        overtoneGain.gain.setValueAtTime(0.18, startTime);

        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(warmthHz, startTime);
        filter.frequency.exponentialRampToValueAtTime(340, startTime + duration);

        gain.gain.setValueAtTime(0.0001, startTime);
        gain.gain.linearRampToValueAtTime(peakGain, startTime + 0.045);
        gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);

        osc.connect(filter);
        overtone.connect(overtoneGain);
        overtoneGain.connect(filter);
        filter.connect(gain);
        gain.connect(masterGain);

        osc.start(startTime);
        overtone.start(startTime);
        osc.stop(startTime + duration + 0.08);
        overtone.stop(startTime + duration + 0.08);
    };

    const playBalladBar = () => {
        if (!audioCtx || !masterGain) return;
        const bar = BALLAD_BARS[barIndex % BALLAD_BARS.length];
        barIndex += 1;

        const now = audioCtx.currentTime;
        triggerPianoNote(bar.bass, now, 3.6, 0.075, 520);
        bar.arp.forEach((freq, i) => {
            triggerPianoNote(freq, now + i * 0.42, 2.4, 0.045, 880);
        });
        triggerPianoNote(bar.melody[0], now + 0.85, 2.1, 0.032, 1150);
        triggerPianoNote(bar.melody[1], now + 2.35, 2.0, 0.028, 1050);
    };

    const startBalladSynth = async () => {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!audioCtx) {
            audioCtx = new AudioCtx();
            masterGain = audioCtx.createGain();
            masterGain.gain.setValueAtTime(0.0001, audioCtx.currentTime);
            masterGain.connect(audioCtx.destination);
        }

        if (audioCtx.state === 'suspended') {
            await audioCtx.resume();
        }

        const now = audioCtx.currentTime;
        masterGain.gain.cancelScheduledValues(now);
        masterGain.gain.linearRampToValueAtTime(0.9, now + 0.5);

        playBalladBar();
        if (barTimer) window.clearInterval(barTimer);
        barTimer = window.setInterval(playBalladBar, 3400);
        updateUI(true);
    };

    const stopBalladSynth = () => {
        if (barTimer) {
            window.clearInterval(barTimer);
            barTimer = null;
        }
        if (audioCtx && masterGain) {
            const now = audioCtx.currentTime;
            masterGain.gain.cancelScheduledValues(now);
            masterGain.gain.linearRampToValueAtTime(0.0001, now + 0.35);
        }
        updateUI(false);
    };

    const checkCustomTrack = async () => {
        if (customTrackChecked) return customTrackAvailable;
        customTrackChecked = true;
        try {
            const res = await fetch('/audio/theme.mp3', { method: 'HEAD' });
            customTrackAvailable = res.ok;
        } catch {
            customTrackAvailable = false;
        }
        return customTrackAvailable;
    };

    const startMusic = async ({ allowSynthFallback = true } = {}) => {
        if (isPlaying || userManuallyMuted) return false;

        const hasMp3 = await checkCustomTrack();
        if (hasMp3 && customAudio) {
            try {
                customAudio.volume = 0.55;
                customAudio.muted = false;
                await customAudio.play();
                usingCustomAudio = true;
                updateUI(true);
                return true;
            } catch {
                usingCustomAudio = false;
                return false;
            }
        }

        if (allowSynthFallback) {
            try {
                await startBalladSynth();
                return true;
            } catch {
                return false;
            }
        }
        return false;
    };

    const pauseMusic = () => {
        if (usingCustomAudio && customAudio) {
            customAudio.pause();
            updateUI(false);
        } else {
            stopBalladSynth();
        }
    };

    // Keep speaker icon synchronized with real audio element state
    customAudio?.addEventListener('play', () => updateUI(true));
    customAudio?.addEventListener('pause', () => updateUI(false));

    // Toggle button to mute/pause or resume
    toggleBtn.addEventListener('click', async (e) => {
        e.stopPropagation();
        if (isPlaying) {
            userManuallyMuted = true;
            pauseMusic();
        } else {
            userManuallyMuted = false;
            await startMusic({ allowSynthFallback: true });
        }
    });

    // Attempt immediate autoplay on page load
    void startMusic({ allowSynthFallback: false }).then((started) => {
        if (started || userManuallyMuted) return;

        // If browser autoplay policy blocked unmuted playback before first interaction,
        // start seamlessly on the very first click/tap/keypress anywhere on the page.
        const unlockAndStart = async (ev) => {
            if (toggleBtn.contains(ev.target)) return;
            if (!userManuallyMuted && !isPlaying) {
                await startMusic({ allowSynthFallback: true });
            }
            window.removeEventListener('pointerdown', unlockAndStart);
            window.removeEventListener('keydown', unlockAndStart);
        };

        window.addEventListener('pointerdown', unlockAndStart, { passive: true });
        window.addEventListener('keydown', unlockAndStart, { passive: true });
    });
}

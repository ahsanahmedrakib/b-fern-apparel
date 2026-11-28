const BEAT_SECONDS = 1;
const BAR_SECONDS = BEAT_SECONDS * 4;
const LOOP_SECONDS = BAR_SECONDS * 8;

const NOTES = {
    G4: 392.0,
    A4: 440.0,
    B4: 493.88,
    C5: 523.25,
    D5: 587.33,
    E5: 659.25,
    F5: 698.46,
    G5: 783.99,
    A5: 880.0,
};

const CHORDS = [
    { root: 130.81, notes: [261.63, 329.63, 392.0] },
    { root: 110.0, notes: [220.0, 261.63, 329.63] },
    { root: 87.31, notes: [174.61, 220.0, 261.63] },
    { root: 98.0, notes: [196.0, 246.94, 293.66] },
];

const PROGRESSION = [0, 1, 2, 3, 0, 1, 2, 3];

const MELODY = [
    [[0, 'E5'], [1, 'G5'], [2, 'E5'], [3, 'D5']],
    [[0, 'C5'], [1, 'E5'], [2, 'C5'], [3, 'A4']],
    [[0, 'A4'], [1, 'C5'], [2, 'F5'], [3, 'E5']],
    [[0, 'D5'], [1, 'B4'], [2, 'G4'], [3, 'D5']],
    [[0, 'E5'], [1, 'G5'], [2, 'A5'], [3, 'G5']],
    [[0, 'E5'], [1, 'C5'], [2, 'A4'], [3, 'C5']],
    [[0, 'F5'], [1, 'E5'], [2, 'D5'], [3, 'C5']],
    [[0, 'D5'], [1, 'B4'], [2, 'G4'], [3, 'G4']],
];

function createSynth(context) {
    const master = context.createGain();
    master.gain.value = 0;

    const filter = context.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.value = 3200;
    filter.Q.value = 0.3;

    const compressor = context.createDynamicsCompressor();
    compressor.threshold.value = -18;
    compressor.ratio.value = 4;

    const delay = context.createDelay(1);
    delay.delayTime.value = 0.34;

    const feedback = context.createGain();
    feedback.gain.value = 0.26;

    const wet = context.createGain();
    wet.gain.value = 0.22;

    master.connect(filter);
    filter.connect(compressor);
    compressor.connect(context.destination);
    filter.connect(delay);
    delay.connect(feedback);
    feedback.connect(delay);
    delay.connect(wet);
    wet.connect(compressor);

    const oscillators = [];

    const scheduleTone = (frequency, startAt, { peak = 0.13, decay = 2.6 } = {}) => {
        const envelope = context.createGain();
        envelope.gain.setValueAtTime(0, startAt);
        envelope.gain.linearRampToValueAtTime(peak, startAt + 0.012);
        envelope.gain.exponentialRampToValueAtTime(0.0001, startAt + decay);
        envelope.connect(master);

        [[1, 1], [2, 0.26], [3, 0.08]].forEach(([ratio, level]) => {
            const oscillator = context.createOscillator();
            oscillator.type = 'sine';
            oscillator.frequency.value = frequency * ratio;

            const gain = context.createGain();
            gain.gain.value = level;

            oscillator.connect(gain);
            gain.connect(envelope);
            oscillator.start(startAt);
            oscillator.stop(startAt + decay + 0.05);
            oscillators.push(oscillator);
        });
    };

    const schedulePad = (notes, startAt, holdFor) => {
        notes.forEach((frequency, index) => {
            const oscillator = context.createOscillator();
            oscillator.type = 'triangle';
            oscillator.frequency.value = frequency;
            oscillator.detune.value = index % 2 === 0 ? 3 : -3;

            const gain = context.createGain();
            gain.gain.setValueAtTime(0, startAt);
            gain.gain.linearRampToValueAtTime(0.032, startAt + 1.6);
            gain.gain.setValueAtTime(0.032, startAt + holdFor - 1.4);
            gain.gain.linearRampToValueAtTime(0, startAt + holdFor);

            oscillator.connect(gain);
            gain.connect(master);
            oscillator.start(startAt);
            oscillator.stop(startAt + holdFor + 0.05);
            oscillators.push(oscillator);
        });
    };

    const scheduleBass = (frequency, startAt, holdFor) => {
        const oscillator = context.createOscillator();
        oscillator.type = 'sine';
        oscillator.frequency.value = frequency;

        const gain = context.createGain();
        gain.gain.setValueAtTime(0, startAt);
        gain.gain.linearRampToValueAtTime(0.08, startAt + 0.06);
        gain.gain.exponentialRampToValueAtTime(0.0001, startAt + holdFor);

        oscillator.connect(gain);
        gain.connect(master);
        oscillator.start(startAt);
        oscillator.stop(startAt + holdFor + 0.05);
        oscillators.push(oscillator);
    };

    return {
        start() {
            const now = context.currentTime + 0.05;

            master.gain.cancelScheduledValues(now);
            master.gain.setValueAtTime(0, now);
            master.gain.linearRampToValueAtTime(1, now + 2);

            for (let loop = 0; loop < 2; loop += 1) {
                const loopStart = now + loop * LOOP_SECONDS;

                PROGRESSION.forEach((chordIndex, barIndex) => {
                    const barStart = loopStart + barIndex * BAR_SECONDS;
                    const chord = CHORDS[chordIndex];

                    schedulePad(chord.notes, barStart, BAR_SECONDS + 0.3);
                    scheduleBass(chord.root, barStart, BAR_SECONDS * 0.9);

                    MELODY[barIndex].forEach(([beat, name]) => {
                        scheduleTone(NOTES[name], barStart + beat * BEAT_SECONDS);
                    });
                });
            }
        },
        stop(fadeSeconds = 1.4) {
            const now = context.currentTime;

            master.gain.cancelScheduledValues(now);
            master.gain.setValueAtTime(master.gain.value, now);
            master.gain.linearRampToValueAtTime(0, now + fadeSeconds);

            oscillators.forEach((oscillator) => {
                try {
                    oscillator.stop(now + fadeSeconds + 0.1);
                } catch {
                    // Oscillator already finished.
                }
            });
        },
    };
}

function createAudioPlayer(source) {
    const audio = new Audio(source);
    audio.loop = true;
    audio.preload = 'auto';
    audio.volume = 0;

    let fadeTimer = null;

    const fadeTo = (target, seconds) => {
        window.clearInterval(fadeTimer);

        const steps = Math.max(1, Math.round(seconds * 30));
        const from = audio.volume;
        let step = 0;

        fadeTimer = window.setInterval(() => {
            step += 1;
            const progress = Math.min(1, step / steps);
            audio.volume = Math.min(1, Math.max(0, from + (target - from) * progress));

            if (progress >= 1) {
                window.clearInterval(fadeTimer);
            }
        }, (seconds * 1000) / steps);
    };

    return {
        async start() {
            await audio.play();
            fadeTo(0.35, 3);
        },
        stop(fadeSeconds = 1.4) {
            fadeTo(0, fadeSeconds);
            window.setTimeout(() => {
                window.clearInterval(fadeTimer);
                audio.pause();
                audio.currentTime = 0;
            }, fadeSeconds * 1000);
        },
    };
}

export function initBackgroundMusic() {
    const root = document.getElementById('background-music');

    if (!root) {
        return;
    }

    if (new URLSearchParams(window.location.search).get('music') === 'off') {
        return;
    }

    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    const source = (root.dataset.src || '').trim();
    const durationMs = Math.max(5, Number(root.dataset.duration) || 60) * 1000;
    const toggle = root.querySelector('[data-music-toggle]');
    const label = root.querySelector('[data-music-label]');
    const onIcon = root.querySelector('[data-music-icon="on"]');
    const offIcon = root.querySelector('[data-music-icon="off"]');

    if (!toggle || (!source && !AudioContextClass)) {
        return;
    }

    let context = null;
    let synth = null;
    let audioPlayer = null;
    let playing = false;
    let starting = false;
    let stopped = false;
    let timeoutId = null;

    const interactionEvents = ['pointerdown', 'keydown', 'touchstart'];

    const setVisible = (visible) => {
        root.classList.toggle('hidden', !visible);
        root.classList.toggle('flex', visible);
    };

    const setMuted = (muted) => {
        toggle.setAttribute('aria-pressed', String(muted));
        toggle.setAttribute('aria-label', muted ? 'Play background music' : 'Mute background music');
        onIcon?.classList.toggle('hidden', muted);
        offIcon?.classList.toggle('hidden', !muted);

        if (label) {
            label.textContent = muted ? 'Play music' : 'Mute';
        }
    };

    setVisible(true);
    setMuted(false);

    const removeInteractionListeners = () => {
        interactionEvents.forEach((event) => {
            window.removeEventListener(event, onFirstInteraction, true);
        });
    };

    const resumeIfSuspended = () => {
        if (context && context.state === 'suspended') {
            context.resume().catch(() => {});
        }
    };

    function onFirstInteraction(event) {
        if (root.contains(event.target)) {
            return;
        }

        if (playing || stopped) {
            removeInteractionListeners();

            return;
        }

        resumeIfSuspended();

        startPlayback().then((started) => {
            if (started) {
                removeInteractionListeners();
            }
        });
    }

    const stopPlayback = () => {
        if (stopped) {
            return;
        }

        stopped = true;
        playing = false;
        window.clearTimeout(timeoutId);
        removeInteractionListeners();

        if (synth) {
            synth.stop();
        }

        if (audioPlayer) {
            audioPlayer.stop();
        }

        setMuted(true);
    };

    async function startPlayback() {
        if (playing || starting || stopped) {
            return playing;
        }

        starting = true;

        try {
            if (source) {
                audioPlayer ??= createAudioPlayer(source);
                await audioPlayer.start();
            } else {
                context ??= new AudioContextClass();

                if (context.state === 'suspended') {
                    context.resume().catch(() => {});

                    const deadline = window.performance.now() + 1500;

                    while (context.state !== 'running' && window.performance.now() < deadline) {
                        await new Promise((resolve) => window.setTimeout(resolve, 50));
                    }
                }

                if (context.state !== 'running') {
                    setMuted(true);

                    return false;
                }

                synth ??= createSynth(context);
                synth.start();
            }
        } catch {
            setMuted(true);

            return false;
        } finally {
            starting = false;
        }

        playing = true;
        setMuted(false);

        timeoutId = window.setTimeout(() => stopPlayback(), durationMs);

        return true;
    }

    toggle.addEventListener('click', () => {
        if (playing) {
            stopPlayback();

            return;
        }

        stopped = false;
        resumeIfSuspended();
        startPlayback();
    });

    interactionEvents.forEach((event) => {
        window.addEventListener(event, onFirstInteraction, true);
    });

    startPlayback().then((started) => {
        if (started) {
            removeInteractionListeners();
        }
    });
}

let audioCtx = null;
let isSynthPlaying = false;
let musicTimer = null;

// Полная мелодия: [Частота (Гц), Длительность (мс)]
// Ноты: C=261.63, D=293.66, E=329.63, F=349.23, G=392.00, A=440.00
const melody = [
    // Фраза 1: E E E | E E E | E G C D E
    [329.63, 300], [329.63, 300], [329.63, 600],
    [329.63, 300], [329.63, 300], [329.63, 600],
    [329.63, 300], [392.00, 300], [261.63, 400], [293.66, 250], [329.63, 1000],

    // Фраза 2: F F F F | F E E E | E D D E D | G
    [349.23, 300], [349.23, 300], [349.23, 500], [349.23, 150],
    [349.23, 300], [329.63, 300], [329.63, 300], [329.63, 300],
    [329.63, 300], [293.66, 300], [293.66, 300], [329.63, 300], [293.66, 800], [392.00, 900],

    // Фраза 3: E E E | E E E | E G C D E
    [329.63, 300], [329.63, 300], [329.63, 600],
    [329.63, 300], [329.63, 300], [329.63, 600],
    [329.63, 300], [392.00, 300], [261.63, 400], [293.66, 250], [329.63, 1000],

    // Фраза 4: F F F F | F E E E | G G F D | C
    [349.23, 300], [349.23, 300], [349.23, 500], [349.23, 150],
    [349.23, 300], [329.63, 300], [329.63, 300], [329.63, 300],
    [392.00, 300], [392.00, 300], [349.23, 300], [293.66, 300],
    [261.63, 1000] // Финальная длинная нота
];

let noteIndex = 0;

function playNextNote() {
    if (!isSynthPlaying) return;

    const [freq, duration] = melody[noteIndex];

    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc.type = 'triangle'; // Мягкое 8-битное звучание колокольчика
    osc.frequency.value = freq;

    gain.gain.setValueAtTime(0.12, audioCtx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + duration / 1000);

    osc.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start();
    osc.stop(audioCtx.currentTime + duration / 1000);

    noteIndex = (noteIndex + 1) % melody.length;
    musicTimer = setTimeout(playNextNote, duration + 20);
}

function toggleAudio() {
    const audio = document.getElementById('my-audio');
    const btnAudio = document.getElementById('btn-audio');

    if (isSynthPlaying) {
        stopSynth();
    }

    if (audio.paused) {
        audio.play();
        btnAudio.classList.add('active');
        btnAudio.textContent = '⏸ Трек';
    } else {
        audio.pause();
        btnAudio.classList.remove('active');
        btnAudio.textContent = '🎵 Трек';
    }
}

function toggleMusic() {
    const audio = document.getElementById('my-audio');
    const btnAudio = document.getElementById('btn-audio');
    const btn = document.getElementById('btn-music');

    if (!audio.paused) {
        audio.pause();
        btnAudio.classList.remove('active');
        btnAudio.textContent = '🎵 Трек';
    }

    if (!isSynthPlaying) {
        if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        if (audioCtx.state === 'suspended') audioCtx.resume();

        isSynthPlaying = true;
        btn.classList.add('active');
        btn.textContent = '⏸ Моя мелодия';
        noteIndex = 0;
        playNextNote();
    } else {
        stopSynth();
    }
}

function stopSynth() {
    const btn = document.getElementById('btn-music');
    isSynthPlaying = false;
    clearTimeout(musicTimer);
    btn.classList.remove('active');
    btn.textContent = '🎶 Моя мелодия';
}

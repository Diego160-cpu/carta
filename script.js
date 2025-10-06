const startBtn = document.getElementById('startBtn');
const card = document.getElementById('card');
const quizBtn = document.getElementById('quizBtn');
const quiz = document.getElementById('quiz');
const final = document.getElementById('final');
const revealBtn = document.getElementById('revealBtn');
const hearts = document.getElementById('hearts');
const music = document.getElementById('bgMusic');
const waveSound = document.getElementById('waveSound');

startBtn.addEventListener('click', () => {
  startBtn.classList.add('hidden');
  card.classList.remove('hidden');
  music.play();
  music.volume = 0.5;
  createBubbles();
});

quizBtn.addEventListener('click', () => {
  card.classList.add('hidden');
  quiz.classList.remove('hidden');
});

document.querySelectorAll('.option').forEach(btn => {
  btn.addEventListener('click', () => {
    if (btn.dataset.correct === 'true') {
      quiz.classList.add('hidden');
      final.classList.remove('hidden');
    } else {
      btn.style.background = '#ccc';
      btn.innerText = 'Noo 😅 intenta otra';
    }
  });
});

revealBtn.addEventListener('click', () => {
  final.classList.add('hidden');
  hearts.classList.remove('hidden');
  createHearts();
  waveSound.play();
  waveSound.loop = true;
  waveSound.volume = 0.4;
});

function createHearts() {
  const container = document.querySelector('.floating-hearts');
  for (let i = 0; i < 15; i++) {
    const heart = document.createElement('div');
    heart.innerText = '💚';
    heart.classList.add('heart');
    heart.style.left = Math.random() * 100 + 'vw';
    heart.style.animationDuration = 3 + Math.random() * 2 + 's';
    container.appendChild(heart);
    setTimeout(() => heart.remove(), 5000);
  }
  setInterval(createHearts, 3000);
}

/* 🫧 Crear burbujas marinas animadas */
function createBubbles() {
  for (let i = 0; i < 15; i++) {
    const bubble = document.createElement('div');
    bubble.classList.add('bubble');
    bubble.style.width = bubble.style.height = Math.random() * 20 + 10 + 'px';
    bubble.style.left = Math.random() * 100 + 'vw';
    bubble.style.animationDuration = 4 + Math.random() * 3 + 's';
    document.body.appendChild(bubble);
    setTimeout(() => bubble.remove(), 7000);
  }
  setInterval(createBubbles, 5000);
}

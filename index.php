<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Corazón Marino Interactivo</title>
<style>
body {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: linear-gradient(to bottom, #a0e7e5, #00b4d8);
  font-family: Arial, sans-serif;
  overflow: hidden;
}

/* Corazón clásico */
.heart {
  position: relative;
  width: 200px;
  height: 200px;
  transform: rotate(-45deg) scale(0);
  animation: growHeart 1.5s forwards;
}

.heart::before,
.heart::after {
  content: "";
  position: absolute;
  width: 200px;
  height: 200px;
  background-color: #ff6b81;
  border-radius: 50%;
}

.heart::before { top: -100px; left: 0; }
.heart::after { top: 0; left: 100px; }

.heart-body {
  width: 200px;
  height: 200px;
  background-color: #ff6b81;
  position: absolute;
  top: 0; left: 0;
  z-index: 1;
  overflow: hidden;
}

@keyframes growHeart {
  0% { transform: rotate(-45deg) scale(0); opacity: 0; }
  100% { transform: rotate(-45deg) scale(1); opacity: 1; }
}

/* Animales marinos */
.fish, .starfish, .crab {
  position: absolute;
  width: 40px;
  height: 40px;
  background-size: cover;
  animation: swim 6s linear infinite;
}

.fish:nth-child(1) { top: 50px; left: 30px; animation-duration: 7s; }
.fish:nth-child(2) { top: 120px; left: 80px; animation-duration: 9s; }
.starfish { top: 150px; left: 130px; animation-duration: 8s; }
.crab { top: 60px; left: 100px; animation-duration: 6s; }

@keyframes swim {
  0% { transform: translate(0,0) rotate(0deg); }
  25% { transform: translate(30px, 20px) rotate(10deg); }
  50% { transform: translate(-30px, 40px) rotate(-10deg); }
  75% { transform: translate(20px, -20px) rotate(5deg); }
  100% { transform: translate(0,0) rotate(0deg); }
}

/* Burbujas */
.bubble {
  position: absolute;
  bottom: 0;
  width: 10px;
  height: 10px;
  background-color: rgba(255,255,255,0.7);
  border-radius: 50%;
  animation: bubbleRise 5s infinite;
}

@keyframes bubbleRise {
  0% { transform: translateY(0) scale(1); opacity: 1; }
  100% { transform: translateY(-250px) scale(0.5); opacity: 0; }
}

.message {
  text-align: center;
  margin: 20px;
  font-size: 1.2em;
  color: #fff;
  text-shadow: 1px 1px 4px #000;
}

.button-container {
  display: flex;
  gap: 20px;
}

button {
  padding: 10px 20px;
  font-size: 1em;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}

.accept { background-color: #4CAF50; color: white; }
.deny { background-color: #f44336; color: white; }

/* Mensaje emergente */
.popup {
  position: fixed;
  top: 20%;
  left: 50%;
  transform: translateX(-50%);
  background-color: #ffeb3b;
  color: #333;
  padding: 20px 30px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  font-size: 1.2em;
  display: none;
  z-index: 999;
  animation: popupAnim 0.5s;
}

@keyframes popupAnim {
  0% { transform: translateX(-50%) scale(0.5); opacity: 0; }
  100% { transform: translateX(-50%) scale(1); opacity: 1; }
}

</style>
</head>
<body>

<div class="heart">
  <div class="heart-body">
    <!-- Animales marinos -->
    <div class="fish" style="background-image:url('img/pez.jpeg');"></div>
    <div class="fish" style="background-image:url('img/pez2.jpeg');"></div>
    <div class="starfish" style="background-image:url('img/starfish.jpeg');"></div>
    <div class="crab" style="background-image:url('img/crab.jpeg');"></div>

    <!-- Burbujas -->
    <div class="bubble" style="left:30px; animation-delay:0s;"></div>
    <div class="bubble" style="left:80px; animation-delay:1s;"></div>
    <div class="bubble" style="left:150px; animation-delay:2s;"></div>
    <div class="bubble" style="left:120px; animation-delay:3s;"></div>
  </div>
</div>
<br>
<br>
<br>

<div class="message">¿Quieres volver a hacer las cosas bien?</div>

<div class="button-container">
  <button class="accept">Sí, con amor 💚</button>
  <button class="deny">No 💔</button>
</div>

<!-- Mensaje emergente -->
<div class="popup" id="popup"></div>

<script>
let denyCount = 0;

function showPopup(text) {
  const popup = document.getElementById('popup');
  popup.innerText = text;
  popup.style.display = 'block';
  setTimeout(() => {
    popup.style.display = 'none';
  }, 3000);
}

document.querySelector('.accept').addEventListener('click', () => {
  showPopup('Muchas gracias mi amor de verdad que no te vas a arrepentir ¡Te amo y siempre te apoyaré! ❤️ en las buenas y malas');
});

document.querySelector('.deny').addEventListener('click', () => {
  denyCount++;
  if (denyCount === 5) {
    showPopup('Aunque dijiste que no, siempre te deseo lo mejor. 👋💔');
    denyCount = 0;
  }
});
</script>

</body>
</html>

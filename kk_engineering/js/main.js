const hero = document.querySelector('.hero');

const images = [
  '../public/images/bathroom.webp',
  '../public/images/diningroom.webp',
  '../public/images/kitchen.webp',
  '../public/images/livingroom.webp'
];

let current = 0;

function changeBackground() {
  hero.style.backgroundImage = `url('${images[current]}')`;
  current = (current + 1) % images.length;
}

// Initial load
changeBackground();

// Change every 5 seconds
setInterval(changeBackground, 5000);


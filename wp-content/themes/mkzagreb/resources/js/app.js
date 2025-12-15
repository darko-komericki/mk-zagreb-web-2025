import Alpine from 'alpinejs';
import Lenis from 'lenis';

window.Alpine = Alpine;
Alpine.start();

// Initialize Lenis after DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
  });

  window.lenis = lenis;

  function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
  }

  requestAnimationFrame(raf);
});

import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

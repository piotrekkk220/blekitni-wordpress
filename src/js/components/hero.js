document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.hero-slider-section').forEach((section) => {
    const slides = section.querySelectorAll('.hero-slide');
    if (slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let current = 0;
    slides[0].classList.add('first-animation');
    setTimeout(() => slides[0].classList.remove('first-animation'), 2200);
    setInterval(() => {
      slides[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
    }, 5000);
  });
});

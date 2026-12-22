document.addEventListener('DOMContentLoaded', () => {
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduced.matches || !('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver(
    (entries) =>
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        observer.unobserve(entry.target);
        const element = entry.target;
        const value = Number(element.textContent.trim());
        if (!Number.isFinite(value)) return;
        const start = performance.now();
        const tick = (now) => {
          const progress = Math.min(1, (now - start) / 1100);
          element.textContent = Math.round(value * (1 - Math.pow(1 - progress, 3))).toLocaleString('pl-PL');
          if (progress < 1 && !reduced.matches) requestAnimationFrame(tick);
          else element.textContent = value.toLocaleString('pl-PL');
        };
        requestAnimationFrame(tick);
      }),
    { threshold: 0.6 },
  );
  document.querySelectorAll('.blekitni-stat-number').forEach((el) => observer.observe(el));
});

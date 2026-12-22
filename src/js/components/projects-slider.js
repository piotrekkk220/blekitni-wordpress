document.querySelectorAll('[data-projects-slider]').forEach((slider) => {
  const sliderSurface = slider.querySelector('.projects-slider');
  const slides = [...slider.querySelectorAll('.projects-slider-slide')];
  const dots = [...slider.querySelectorAll('.projects-slider-dots button')];
  const autoPlayDelay = 6000;
  let current = 0;
  let autoPlayTimer;
  let isPaused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const show = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, itemIndex) => slide.classList.toggle('active', itemIndex === current));
    dots.forEach((dot, itemIndex) => dot.classList.toggle('active', itemIndex === current));
  };
  const animateArrow = (arrow) => {
    arrow.classList.remove('is-animating');
    requestAnimationFrame(() => arrow.classList.add('is-animating'));
    setTimeout(() => arrow.classList.remove('is-animating'), 950);
  };
  const startAutoPlay = () => {
    if (slides.length < 2) return;

    clearInterval(autoPlayTimer);
    autoPlayTimer = setInterval(() => show(current + 1), autoPlayDelay);
  };
  const resetAutoPlay = () => {
    if (!isPaused) startAutoPlay();
  };

  slider.querySelectorAll('.projects-slider-arrow.prev').forEach((arrow) => {
    arrow.addEventListener('click', (event) => {
      animateArrow(event.currentTarget);
      show(current - 1);
      resetAutoPlay();
    });
  });
  slider.querySelectorAll('.projects-slider-arrow.next').forEach((arrow) => {
    arrow.addEventListener('click', (event) => {
      animateArrow(event.currentTarget);
      show(current + 1);
      resetAutoPlay();
    });
  });
  dots.forEach((dot, index) =>
    dot.addEventListener('click', () => {
      show(index);
      resetAutoPlay();
    }),
  );

  let touchStartX = null;
  sliderSurface.addEventListener(
    'touchstart',
    (event) => {
      touchStartX = event.changedTouches[0]?.clientX ?? null;
    },
    { passive: true },
  );
  sliderSurface.addEventListener(
    'touchend',
    (event) => {
      const touchEndX = event.changedTouches[0]?.clientX;
      if (touchStartX === null || typeof touchEndX !== 'number') return;

      const distance = touchEndX - touchStartX;
      touchStartX = null;
      if (Math.abs(distance) < 40) return;

      show(distance > 0 ? current - 1 : current + 1);
      resetAutoPlay();
    },
    { passive: true },
  );
  sliderSurface?.addEventListener('mouseenter', () => {
    isPaused = true;
    clearInterval(autoPlayTimer);
  });
  sliderSurface?.addEventListener('mouseleave', () => {
    isPaused = false;
    startAutoPlay();
  });
  sliderSurface?.addEventListener('focusin', () => {
    isPaused = true;
    clearInterval(autoPlayTimer);
  });
  sliderSurface?.addEventListener('focusout', (event) => {
    if (!sliderSurface.contains(event.relatedTarget)) {
      isPaused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      resetAutoPlay();
    }
  });
  startAutoPlay();
});

// The decorative shot follows scroll progress; it never intercepts input.
const projectScenes = [...document.querySelectorAll('.projects-shot-scene')];
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let framePending = false;
let previousFrame = 0;
const sceneProgress = new WeakMap();
function updateProjectScenes(time = performance.now()) {
  framePending = false;
  const delta = Math.max(1, Math.min(24, previousFrame ? time - previousFrame : 16));
  previousFrame = time;
  let moving = false;
  projectScenes.forEach((section) => {
    const ball = section.querySelector('.projects-ball');
    if (!ball) return;
    const rect = section.getBoundingClientRect();
    // Delay the first step by a quarter of the original scroll span.
    const span = innerHeight * 0.2783;
    const start = innerHeight * 0.8985 + span * (0.55 - 1.55 * 0.25);
    const extendedSpan = span * 1.15;
    const target = reducedMotion.matches
      ? 1
      : Math.max(-0.85, Math.min(1, (start - rect.bottom) / extendedSpan - 0.85));
    const previous = sceneProgress.get(section) ?? target;
    // Limit phase velocity so a large scroll jump still shows each step and the kick.
    const gap = target - previous;
    const maxStep = (delta * 1.85) / (520 * 1.15);
    const easedStep = gap * (1 - Math.exp(-delta / 115));
    const stepTowardsTarget = maxStep * Math.tanh(easedStep / maxStep);
    let phase = reducedMotion.matches ? target : previous + stepTowardsTarget;
    if (Math.abs(target - phase) < 0.0001) phase = target;
    else moving = true;
    sceneProgress.set(section, phase);
    const progress = Math.max(0, phase);
    const run = Math.min(1, (phase + 0.85) / 0.85);
    const step = Math.sin(run * Math.PI * 3);
    const stride = step * Math.min(1, (1 - run) * 5);
    section.style.setProperty('--approach', (run - 1) * (rect.width < 744 ? 34 : 63) + '%');
    section.style.setProperty('--bounce', -6 * step * step + 'px');
    section.style.setProperty('--stride', -25 * stride - 10 * (1 - run) + 'deg');
    section.style.setProperty('--swing', 22 * stride + 'deg');
    const plant = Math.max(0, 1 - (1 - run) * 5);
    const recovery = Math.min(1, progress / 0.55);
    const followThrough = Math.sin(recovery * Math.PI);
    const kickAngle =
      phase < 0 ? 18 * (1 - run) + 32 * stride - 38 * plant : -38 * (1 - recovery) - 48 * followThrough;
    section.style.setProperty('--support-knee', 8 + 34 * Math.max(0, step) * (1 - plant) + 'deg');
    section.style.setProperty(
      '--kick-knee',
      (18 + 52 * Math.max(0, -step)) * (1 - plant) + 18 * recovery + 'deg',
    );
    section.style.setProperty('--kick-angle', `${kickAngle}deg`);
    const goal = section.querySelector('.projects-goal');
    const goalRect = goal.getBoundingClientRect();
    const distance =
      goalRect.left - rect.left + goalRect.width * 0.48 - ball.offsetLeft - ball.offsetWidth / 2;
    const targetY = goalRect.top - rect.top + goalRect.height * 0.72 - ball.offsetTop - ball.offsetHeight / 2;
    ball.style.transform =
      'translate(' +
      distance * progress +
      'px,' +
      (targetY * progress - 18 * Math.sin(progress * Math.PI)) +
      'px) rotate(' +
      progress * 650 +
      'deg) scale(' +
      (1 - progress * 0.35) +
      ')';
  });
  if (moving) scheduleProjectScene();
  else previousFrame = 0;
}
function scheduleProjectScene() {
  if (!framePending) {
    framePending = true;
    requestAnimationFrame(updateProjectScenes);
  }
}
if (projectScenes.length) {
  addEventListener('scroll', scheduleProjectScene, { passive: true });
  addEventListener('resize', scheduleProjectScene);
  reducedMotion.addEventListener('change', scheduleProjectScene);
  updateProjectScenes();
}

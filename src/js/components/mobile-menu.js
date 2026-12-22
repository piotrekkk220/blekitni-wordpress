document.addEventListener('DOMContentLoaded', () => {
  const trigger = document.querySelector('.hamburger');
  const menu = document.querySelector('.mobile-menu');
  const overlay = document.querySelector('.menu-overlay');
  if (!trigger || !menu || !overlay) return;
  menu.inert = true;

  const focusable = () => [...menu.querySelectorAll('a[href], button:not([disabled])')];
  const closeMenu = () => {
    trigger.classList.remove('active');
    trigger.setAttribute('aria-expanded', 'false');
    menu.classList.remove('active');
    menu.inert = true;
    overlay.classList.remove('active');
  };

  trigger.addEventListener('click', () => {
    const isOpen = trigger.classList.toggle('active');
    trigger.setAttribute('aria-expanded', String(isOpen));
    menu.classList.toggle('active', isOpen);
    menu.inert = !isOpen;
    overlay.classList.toggle('active', isOpen);
    if (isOpen) requestAnimationFrame(() => focusable()[0]?.focus({ preventScroll: true }));
  });
  overlay.addEventListener('click', closeMenu);
  menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !menu.classList.contains('active')) return;
    closeMenu();
    trigger.focus();
  });
  menu.addEventListener('keydown', (event) => {
    if (event.key !== 'Tab' || !menu.classList.contains('active')) return;
    const items = focusable();
    if (!items.length) return;
    const first = items[0];
    const last = items[items.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
});

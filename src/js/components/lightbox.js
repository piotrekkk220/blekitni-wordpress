document.addEventListener('DOMContentLoaded', () => {
  const images = [...document.querySelectorAll('.page-content img')].filter(
    (image) => !image.closest('.custom-trainer-img-wrapper'),
  );
  const openLightbox = (image) => {
    if (document.querySelector('.content-lightbox')) {
      return;
    }
    const previouslyFocused = document.activeElement;
    const lightbox = document.createElement('div');
    const lightboxImage = document.createElement('img');
    const closeButton = document.createElement('button');
    const closeLightbox = () => {
      document.body.classList.remove('lightbox-open');
      document.removeEventListener('keydown', handleKeydown);
      lightbox.remove();
      if (previouslyFocused instanceof HTMLElement) {
        previouslyFocused.focus();
      }
    };
    const handleKeydown = (event) => {
      if (event.key === 'Escape') {
        closeLightbox();
        return;
      }
      if (event.key !== 'Tab') return;
      const focusable = [
        ...lightbox.querySelectorAll('button:not([disabled]), a[href], input:not([disabled])'),
      ];
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (!first || !last) return;
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      }
      if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    };
    lightbox.className = 'content-lightbox';
    lightbox.setAttribute('role', 'dialog');
    lightbox.setAttribute('aria-modal', 'true');
    lightbox.setAttribute('aria-label', 'Powiększone zdjęcie');
    lightboxImage.src = image.currentSrc || image.src;
    lightboxImage.alt = image.alt;
    closeButton.type = 'button';
    closeButton.className = 'content-lightbox-close';
    closeButton.setAttribute('aria-label', 'Zamknij powiększone zdjęcie');
    closeButton.textContent = '×';
    closeButton.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) {
        closeLightbox();
      }
    });
    lightbox.append(closeButton, lightboxImage);
    document.body.appendChild(lightbox);
    document.body.classList.add('lightbox-open');
    document.addEventListener('keydown', handleKeydown);
    closeButton.focus();
  };
  images.forEach((image) => {
    image.classList.add('page-content-image-zoom');
    image.addEventListener('click', (event) => {
      event.preventDefault();
      openLightbox(image);
    });
  });
});

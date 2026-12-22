// Complianz is the single source of consent for external map requests.
export function readPrivacy() {
  return {
    externalMedia:
      typeof window.cmplz_get_cookie === 'function' && window.cmplz_get_cookie('marketing') === 'allow',
  };
}
export function savePrivacy(externalMedia) {
  if (typeof window.cmplz_set_consent !== 'function') return false;
  window.cmplz_set_consent('marketing', externalMedia ? 'allow' : 'deny');
  return readPrivacy().externalMedia === !!externalMedia;
}
const sync = () => document.dispatchEvent(new CustomEvent('blekitni:privacy', { detail: readPrivacy() }));
document.addEventListener('cmplz_status_change', sync);
document.addEventListener('cmplz_enable_category', sync);
document.addEventListener('cmplz_cookie_warning_loaded', sync);
document.addEventListener('DOMContentLoaded', () => {
  try {
    localStorage.removeItem('blekitni-privacy-v1');
  } catch {}
  sync();
});
document.addEventListener('DOMContentLoaded', () =>
  document.querySelectorAll('[data-privacy-preferences]').forEach((form) => {
    const input = form.querySelector('[name="externalMedia"]'),
      status = form.querySelector('[data-privacy-status]');
    input.checked = readPrivacy().externalMedia;
    const save = (value) => {
      const success = savePrivacy(value);
      status.textContent = success
        ? 'Zapisano wybór. Możesz go zmienić w każdej chwili.'
        : 'Nie udało się zapisać zgody. Odśwież stronę i spróbuj ponownie.';
      if (success && typeof window.cmplz_set_banner_status === 'function')
        window.cmplz_set_banner_status('dismissed');
    };
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      save(input.checked);
    });
    form.querySelector('[data-privacy-essential]').addEventListener('click', () => save(false));
    document.addEventListener('blekitni:privacy', (e) => {
      input.checked = e.detail.externalMedia;
    });
  }),
);

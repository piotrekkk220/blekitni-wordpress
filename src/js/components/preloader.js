document.addEventListener('DOMContentLoaded', function () {
  const preloader = document.getElementById('preloader');
  if (!preloader) {
    return;
  }
  preloader.classList.add('loaded');
});

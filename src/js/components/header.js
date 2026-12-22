window.addEventListener(
  "scroll",
  () => {
    const header = document.querySelector(".main-header");
    if (!header) {
      return;
    }
    if (window.scrollY > 10) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  },
  { passive: true },
);

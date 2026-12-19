const header = document.querySelector("#site-header");
const toggle = header?.querySelector(".nav-toggle");
const nav = header?.querySelector("#primary-nav");
const mobileMenu = window.matchMedia("(max-width: 900px)");

if (header && toggle && nav) {
  function closeMenu() {
    header.classList.remove("is-menu-open");
    toggle.setAttribute("aria-expanded", "false");
  }

  toggle.addEventListener("click", () => {
    const isOpen = toggle.getAttribute("aria-expanded") === "true";
    header.classList.toggle("is-menu-open", !isOpen);
    toggle.setAttribute("aria-expanded", String(!isOpen));
  });

  nav.addEventListener("click", (e) => {
    if (e.target.closest("a")) closeMenu();
  });

  document.addEventListener("click", (e) => {
    if (!header.contains(e.target)) closeMenu();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") {
      closeMenu();
      toggle.focus();
    }
  });

  mobileMenu.addEventListener("change", (e) => {
    if (!e.matches) closeMenu();
  });

  let lastScrollY = 0;
  let isCompact = false;

  const COMPACT_THRESHOLD = 40;
  const HYSTERESIS = 4;

  function updateHeader() {
    const current = window.scrollY;
    const delta = current - lastScrollY;

    if (current <= 30) {
      if (isCompact) {
        header.classList.remove("is-compact");
        isCompact = false;
      }
    } else if (delta > HYSTERESIS && current > COMPACT_THRESHOLD) {
      if (!isCompact) {
        header.classList.add("is-compact");
        isCompact = true;
      }
    } else if (delta < -HYSTERESIS) {
      if (isCompact) {
        header.classList.remove("is-compact");
        isCompact = false;
      }
    }

    lastScrollY = current;
  }

  let ticking = false;
  window.addEventListener(
    "scroll",
    () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          updateHeader();
          ticking = false;
        });
        ticking = true;
      }
    },
    { passive: true },
  );
}

export default function initScrollReveals() {
  if (
    !("IntersectionObserver" in window) ||
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  ) {
    return;
  }

  const selector = ".reveal, .reveal-left, .reveal-right, .reveal-group";
  const baseDelay = 180;

  function getItems(trigger) {
    if (trigger.classList.contains("reveal-group")) {
      return trigger.querySelectorAll(":scope > .reveal-item");
    }

    return [trigger];
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries
        .filter((entry) => entry.isIntersecting)
        .forEach((entry, batchIndex) => {
          getItems(entry.target).forEach((item, i) => {
            const index = entry.target.classList.contains("reveal-group")
              ? i
              : batchIndex;
            item.style.setProperty(
              "--reveal-delay",
              `calc(${baseDelay}ms + ${index} * var(--reveal-stagger, 100ms))`,
            );
            item.classList.add("is-visible");
          });

          observer.unobserve(entry.target);
        });
    },
    { rootMargin: "0px 0px -48px 0px", threshold: 0 },
  );

  const triggers = document.querySelectorAll(selector);

  triggers.forEach((trigger) => {
    getItems(trigger).forEach((item) => {
      item.classList.add("reveal-pending");
    });
  });

  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      triggers.forEach((trigger) => observer.observe(trigger));
    });
  });
}

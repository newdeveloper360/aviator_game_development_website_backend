"use strict";

const menu = document.querySelector("#nav-links");
const toggle = document.querySelector(".menu-toggle");
const mobileNav = window.matchMedia("(max-width: 900px)");

function setMenu(open) {
  menu.classList.toggle("open", open);
  toggle.setAttribute("aria-expanded", String(open));
  toggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
}

toggle.addEventListener("click", () => setMenu(!menu.classList.contains("open")));
menu.addEventListener("click", (event) => {
  if (event.target.closest("a")) setMenu(false);
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && menu.classList.contains("open")) {
    setMenu(false);
    toggle.focus();
  }
});
mobileNav.addEventListener("change", () => setMenu(false));

for (const button of document.querySelectorAll("[data-open]")) {
  button.addEventListener("click", () => document.getElementById(button.dataset.open).showModal());
}

const film = document.querySelector("#flight-reel");
if (film) {
  const playButton = document.querySelector("[data-video-toggle]");
  const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let shouldPlay = !motion.matches;
  let inView = false;

  function syncFilm() {
    if (!shouldPlay || !inView || document.hidden) {
      film.pause();
      return;
    }
    if (!film.hasAttribute("src")) film.src = film.dataset.videoSrc;
    film.muted = true;
    film.play().catch(() => {
      playButton.textContent = "Play background video";
    });
  }

  playButton.hidden = false;
  playButton.addEventListener("click", () => {
    shouldPlay = film.paused;
    syncFilm();
  });
  film.addEventListener("play", () => {
    playButton.textContent = "Pause background video";
  });
  film.addEventListener("pause", () => {
    playButton.textContent = "Play background video";
  });
  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    syncFilm();
  }, { threshold: 0.12 }).observe(film);
  motion.addEventListener("change", () => {
    shouldPlay = !motion.matches;
    syncFilm();
  });
  document.addEventListener("visibilitychange", syncFilm);
}

const preview = document.querySelector("#flight-demo");
if (preview) {
  const launch = preview.querySelector("[data-launch]");
  const stop = preview.querySelector("[data-stop]");
  const readout = preview.querySelector("[data-multiplier]");
  const message = preview.querySelector("[data-flight-message]");
  let interval;

  function finish(status) {
    clearInterval(interval);
    launch.disabled = false;
    stop.disabled = true;
    message.textContent = status;
  }

  launch.addEventListener("click", () => {
    const start = performance.now();
    const duration = 5200;
    launch.disabled = true;
    stop.disabled = false;
    readout.textContent = "1.00×";
    message.textContent = "Sample round in flight.";
    interval = setInterval(() => {
      const elapsed = performance.now() - start;
      const progress = Math.min(elapsed / duration, 1);
      readout.textContent = (1 + 2.36 * progress ** 1.7).toFixed(2) + "×";
      if (progress === 1) finish("Sample round completed at 3.36×.");
    }, 85);
  });
  stop.addEventListener("click", () => finish("Preview ended at " + readout.textContent + "."));
  preview.addEventListener("close", () => {
    finish("Ready to launch. Simulation only.");
    readout.textContent = "1.00×";
  });
}

function openLinkedFaq() {
  const id = location.hash.slice(1);
  if (!/^faq-\d+$/.test(id)) return;
  const item = document.getElementById(id);
  if (item instanceof HTMLDetailsElement) item.open = true;
}
openLinkedFaq();
window.addEventListener("hashchange", openLinkedFaq);

const copyArticle = document.querySelector("[data-copy-article]");
if (copyArticle) {
  const copyStatus = document.querySelector("[data-copy-status]");
  const copyField = document.querySelector(".article-copy-field");
  const address = copyField.querySelector("input");
  copyArticle.hidden = false;
  copyArticle.addEventListener("click", async () => {
    const url = new URL(location.href);
    url.hash = "";
    try {
      await navigator.clipboard.writeText(url.href);
      copyField.hidden = true;
      copyStatus.textContent = "Article link copied.";
    } catch {
      address.value = url.href;
      copyField.hidden = false;
      address.focus();
      address.select();
      copyStatus.textContent = "Copy the selected article link.";
    }
  });
}

const form = document.querySelector("#contact-form");
if (form) {
  const submit = form.querySelector('button[type="submit"]');
  const status = form.querySelector("[data-form-status]");
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (submit.disabled) return;

    const data = new FormData(form);
    const message = data.get("message").trim();
    if (!message) {
      status.textContent = "Enter a few details about your Aviator project.";
      status.hidden = false;
      form.elements.message.focus();
      return;
    }
    submit.disabled = true;
    status.textContent = "Sending your inquiry…";
    status.hidden = false;
    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: data,
        headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
      });
      const result = await response.json();
      if (response.ok && result.success) {
        form.reset();
        status.textContent = result.message;
      } else {
        status.textContent = Object.values(result.errors || {}).flat()[0] || "Could not send your inquiry. Please try again.";
      }
    } catch {
      status.textContent = "Could not send your inquiry. Please try again.";
    } finally {
      submit.disabled = false;
    }
  });
}

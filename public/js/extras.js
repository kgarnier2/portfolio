/**
 * public/js/extras.js
 * Mode clair/sombre, curseur personnalisé, barre de progression,
 * bouton retour en haut, compteurs animés
 */

/* ══════════════════════════════════════════
   BARRE DE PROGRESSION DE LECTURE
══════════════════════════════════════════ */

function initReadProgress() {
  const bar = document.createElement('div');
  bar.id = 'read-progress';
  document.body.prepend(bar);

  window.addEventListener('scroll', () => {
    const scrollTop    = window.scrollY;
    const docHeight    = document.documentElement.scrollHeight - window.innerHeight;
    const pct          = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    bar.style.width    = pct + '%';
  }, { passive: true });
}

/* ══════════════════════════════════════════
   BOUTON RETOUR EN HAUT
══════════════════════════════════════════ */

function initBackToTop() {
  const btn = document.createElement('button');
  btn.id          = 'back-to-top';
  btn.innerHTML   = '↑';
  btn.title       = 'Retour en haut';
  btn.setAttribute('aria-label', 'Retour en haut de page');
  document.body.appendChild(btn);

  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 400);
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* ══════════════════════════════════════════
   CURSEUR PERSONNALISÉ
══════════════════════════════════════════ */

function initCustomCursor(style) {
  if (!style || style === 'default' || style === 'cross') {
    // cross = CSS uniquement, default = rien
    if (style === 'cross') document.body.classList.add('cursor-cross');
    return;
  }

  // Dot ou Ring : on crée les éléments DOM
  document.body.classList.add('cursor-' + style);

  const dot  = document.createElement('div');
  dot.id = 'custom-cursor';
  document.body.appendChild(dot);

  const ring = document.createElement('div');
  ring.id = 'custom-cursor-ring';
  document.body.appendChild(ring);

  let mouseX = 0, mouseY = 0;
  let ringX  = 0, ringY  = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    dot.style.left = mouseX + 'px';
    dot.style.top  = mouseY + 'px';
  });

  // Anneau suit avec léger retard (effet inertie)
  function animateRing() {
    ringX += (mouseX - ringX) * 0.18;
    ringY += (mouseY - ringY) * 0.18;
    ring.style.left = ringX + 'px';
    ring.style.top  = ringY + 'px';
    requestAnimationFrame(animateRing);
  }
  animateRing();

  // Agrandir l'anneau sur les liens et boutons
  document.querySelectorAll('a, button, .project-card, .nav-item').forEach(el => {
    el.addEventListener('mouseenter', () => {
      ring.style.width  = '50px';
      ring.style.height = '50px';
      ring.style.opacity = '0.8';
    });
    el.addEventListener('mouseleave', () => {
      ring.style.width  = '';
      ring.style.height = '';
      ring.style.opacity = '';
    });
  });
}

/* ══════════════════════════════════════════
   MODE CLAIR / SOMBRE
══════════════════════════════════════════ */

const STORAGE_KEY = 'portfolio_theme_mode';

function initThemeToggle(defaultLight = false) {
  // Priorité : préférence sauvegardée > préférence admin > préférence système
  const saved = localStorage.getItem(STORAGE_KEY);
  let isLight;

  if (saved !== null) {
    isLight = saved === 'light';
  } else if (defaultLight) {
    isLight = true;
  } else {
    isLight = window.matchMedia('(prefers-color-scheme: light)').matches;
  }

  applyMode(isLight);

  // Créer le bouton toggle dans la navbar
  const nav = document.querySelector('.nav-links');
  if (!nav) return;

  const btn = document.createElement('button');
  btn.className = 'theme-toggle';
  btn.title     = 'Basculer mode clair/sombre';
  btn.setAttribute('aria-label', 'Basculer mode clair/sombre');
  btn.innerHTML = isLight ? '🌙' : '☀️';

  // Insérer après les liens nav
  nav.parentNode.insertBefore(btn, nav.nextSibling);

  btn.addEventListener('click', () => {
    const nowLight = !document.body.classList.contains('light-mode');
    applyMode(nowLight);
    btn.innerHTML = nowLight ? '🌙' : '☀️';
    localStorage.setItem(STORAGE_KEY, nowLight ? 'light' : 'dark');
  });
}

function applyMode(isLight) {
  document.body.classList.toggle('light-mode', isLight);
}

/* ══════════════════════════════════════════
   COMPTEURS ANIMÉS
══════════════════════════════════════════ */

function initCounters() {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      animateCounter(entry.target);
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.5 });

  counters.forEach(el => observer.observe(el));
}

function animateCounter(el) {
  const target   = parseInt(el.dataset.count, 10);
  const suffix   = el.dataset.suffix ?? '';
  const duration = 1800; // ms
  const start    = performance.now();

  function update(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / duration, 1);
    // Ease out cubic
    const eased   = 1 - Math.pow(1 - progress, 3);
    const current = Math.round(eased * target);
    el.textContent = current + suffix;

    if (progress < 1) requestAnimationFrame(update);
    else el.textContent = target + suffix;
  }

  requestAnimationFrame(update);
}

/* ══════════════════════════════════════════
   INITIALISATION GLOBALE
══════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {
  // Barre de progression (toujours active)
  initReadProgress();

  // Bouton retour en haut (toujours actif)
  initBackToTop();

  // Compteurs animés (toujours actifs)
  initCounters();

  // Curseur personnalisé (depuis variable PHP injectée)
  if (window.THEME_CURSOR) {
    initCustomCursor(window.THEME_CURSOR);
  }

  // Mode clair/sombre
  initThemeToggle(window.THEME_MODE_CLAIR === true);
});

/**
 * admin/js/theme.js
 * Panel Thème & Apparence — couleurs, polices, favicon, logo, maintenance
 */

const themeColors = { accent1: '#00e5ff', accent2: '#7c3aed' };

const FONTS_DISPLAY = [
  { name: 'Syne',              label: 'Syne (défaut)',   import: 'Syne:wght@700;800' },
  { name: 'Space Grotesk',     label: 'Space Grotesk',   import: 'Space+Grotesk:wght@700;800' },
  { name: 'Outfit',            label: 'Outfit',           import: 'Outfit:wght@700;800' },
  { name: 'Plus Jakarta Sans', label: 'Jakarta Sans',     import: 'Plus+Jakarta+Sans:wght@700;800' },
  { name: 'DM Sans',           label: 'DM Sans',          import: 'DM+Sans:wght@700;800' },
  { name: 'Unbounded',         label: 'Unbounded',        import: 'Unbounded:wght@700;800' },
];

const FONTS_MONO = [
  { name: 'IBM Plex Mono',  label: 'IBM Plex Mono (défaut)', import: 'IBM+Plex+Mono:wght@400;600' },
  { name: 'JetBrains Mono', label: 'JetBrains Mono',         import: 'JetBrains+Mono:wght@400;600' },
  { name: 'Fira Code',      label: 'Fira Code',               import: 'Fira+Code:wght@400;600' },
  { name: 'Space Mono',     label: 'Space Mono',              import: 'Space+Mono:wght@400;700' },
  { name: 'Roboto Mono',    label: 'Roboto Mono',             import: 'Roboto+Mono:wght@400;600' },
];

const ANIM_SPEEDS = [
  { value: 'slow',   label: 'Lent (1s)' },
  { value: 'normal', label: 'Normal (0.65s)' },
  { value: 'fast',   label: 'Rapide (0.3s)' },
];

const ANIM_TYPES = [
  { value: 'fadeUp',    label: 'Fade Up (défaut)' },
  { value: 'fadeIn',    label: 'Fade In' },
  { value: 'slideLeft', label: 'Slide depuis la gauche' },
  { value: 'zoom',      label: 'Zoom' },
];

// ── Pré-remplir les selects dès que le DOM est prêt ──────────
// (avant même que l'utilisateur clique sur le panel Thème)
document.addEventListener('DOMContentLoaded', () => {
  _populateFontSelects('Syne', 'IBM Plex Mono');
  _populateAnimSelects('normal', 'fadeUp');
});

function _populateFontSelects(currentDisplay, currentMono) {
  const displaySel = document.getElementById('sel-font-display');
  const monoSel    = document.getElementById('sel-font-mono');

  if (displaySel) {
    displaySel.innerHTML = FONTS_DISPLAY.map(f =>
      `<option value="${f.name}" ${f.name === currentDisplay ? 'selected' : ''}>${f.label}</option>`
    ).join('');
    displaySel.addEventListener('change', () => {
      const font = FONTS_DISPLAY.find(f => f.name === displaySel.value);
      if (font) _loadGoogleFont(font);
      _updateFontPreview();
    });
  }

  if (monoSel) {
    monoSel.innerHTML = FONTS_MONO.map(f =>
      `<option value="${f.name}" ${f.name === currentMono ? 'selected' : ''}>${f.label}</option>`
    ).join('');
    monoSel.addEventListener('change', _updateFontPreview);
  }
}

function _populateAnimSelects(currentSpeed, currentType) {
  const speedSel = document.getElementById('sel-anim-speed');
  const typeSel  = document.getElementById('sel-anim-type');

  if (speedSel) {
    speedSel.innerHTML = ANIM_SPEEDS.map(a =>
      `<option value="${a.value}" ${a.value === currentSpeed ? 'selected' : ''}>${a.label}</option>`
    ).join('');
  }
  if (typeSel) {
    typeSel.innerHTML = ANIM_TYPES.map(a =>
      `<option value="${a.value}" ${a.value === currentType ? 'selected' : ''}>${a.label}</option>`
    ).join('');
  }
}

function _loadGoogleFont(font) {
  if (document.querySelector(`link[data-font="${font.name}"]`)) return;
  const link = document.createElement('link');
  link.rel = 'stylesheet';
  link.href = `https://fonts.googleapis.com/css2?family=${font.import}&display=swap`;
  link.dataset.font = font.name;
  document.head.appendChild(link);
}

function _updateFontPreview() {
  const displayFont = document.getElementById('sel-font-display')?.value ?? 'Syne';
  const monoFont    = document.getElementById('sel-font-mono')?.value    ?? 'IBM Plex Mono';
  const preview     = document.getElementById('font-preview');
  if (!preview) return;
  preview.innerHTML = `
    <div style="font-family:'${displayFont}',sans-serif;font-size:1.5rem;font-weight:800;margin-bottom:0.5rem">
      Portfolio BTS SIO
    </div>
    <div style="font-family:'${monoFont}',monospace;font-size:0.8rem;color:var(--muted)">
      // Étudiant en BTS SIO — option SLAM
    </div>`;
}

// ── Chargement des données BDD dans le panel ─────────────────
async function loadTheme() {
  const data = await Theme.get();

  themeColors.accent1 = data.accent1 ?? '#00e5ff';
  themeColors.accent2 = data.accent2 ?? '#7c3aed';

  document.getElementById('cp-accent1').value = themeColors.accent1;
  document.getElementById('cp-accent2').value = themeColors.accent2;

  ['grille', 'grain', 'animations', 'hover_projets'].forEach(key => {
    const el = document.getElementById('t-' + key);
    if (el) el.checked = !!data[key];
  });

  // Mettre à jour les selects avec les valeurs BDD
  const displaySel = document.getElementById('sel-font-display');
  const monoSel    = document.getElementById('sel-font-mono');
  const speedSel   = document.getElementById('sel-anim-speed');
  const typeSel    = document.getElementById('sel-anim-type');

  if (displaySel) displaySel.value = data.font_display ?? 'Syne';
  if (monoSel)    monoSel.value    = data.font_mono    ?? 'IBM Plex Mono';
  if (speedSel)   speedSel.value   = data.anim_speed   ?? 'normal';
  if (typeSel)    typeSel.value    = data.anim_type     ?? 'fadeUp';

  // Curseur & mode clair
  const curseurSel = document.getElementById('sel-curseur');
  if (curseurSel) curseurSel.value = data.curseur_style ?? 'default';
  const modeClair = document.getElementById('t-mode_clair');
  if (modeClair) modeClair.checked = !!data.mode_clair;

  _updateFontPreview();

  // Favicon & Logo
  if (data.favicon_url) {
    const el = document.getElementById('favicon-preview');
    if (el) { el.src = data.favicon_url; el.style.display = 'block'; }
  }
  if (data.logo_url) {
    const el = document.getElementById('logo-preview');
    if (el) { el.src = data.logo_url; el.style.display = 'block'; }
  }
  setVal('f-logo_texte', data.logo_texte);

  // Footer
  setVal('f-footer_texte',      data.footer_texte);
  setVal('f-footer_sous_texte', data.footer_sous_texte);

  // Maintenance
  const maintEl = document.getElementById('t-maintenance');
  if (maintEl) maintEl.checked = !!data.maintenance;
  setVal('f-maintenance_msg', data.maintenance_msg);

  updateColorPreview();
}

// ── Sauvegarde ────────────────────────────────────────────────
async function saveTheme() {
  const body = {
    accent1:         themeColors.accent1,
    accent2:         themeColors.accent2,
    grille:          document.getElementById('t-grille')?.checked        ? 1 : 0,
    grain:           document.getElementById('t-grain')?.checked         ? 1 : 0,
    animations:      document.getElementById('t-animations')?.checked    ? 1 : 0,
    hover_projets:   document.getElementById('t-hover_projets')?.checked ? 1 : 0,
    font_display:    document.getElementById('sel-font-display')?.value  ?? 'Syne',
    font_mono:       document.getElementById('sel-font-mono')?.value     ?? 'IBM Plex Mono',
    anim_speed:      document.getElementById('sel-anim-speed')?.value    ?? 'normal',
    anim_type:       document.getElementById('sel-anim-type')?.value     ?? 'fadeUp',
    logo_texte:      document.getElementById('f-logo_texte')?.value      ?? '',
    footer_texte:      document.getElementById('f-footer_texte')?.value      ?? '',
    footer_sous_texte: document.getElementById('f-footer_sous_texte')?.value ?? '',
    maintenance:     document.getElementById('t-maintenance')?.checked   ? 1 : 0,
    maintenance_msg: document.getElementById('f-maintenance_msg')?.value ?? '',
    curseur_style:   document.getElementById('sel-curseur')?.value        ?? 'default',
    mode_clair:      document.getElementById('t-mode_clair')?.checked    ? 1 : 0,
  };
  await Theme.update(body);
}

// ── Couleurs ──────────────────────────────────────────────────
function pickColor(key, value, swatchEl) {
  document.querySelectorAll(`#cr-${key} .cswatch`).forEach(s => s.classList.remove('sel'));
  swatchEl.classList.add('sel');
  document.getElementById('cp-' + key).value = value;
  themeColors[key] = value;
  updateColorPreview();
}

function pickColorCustom(key, value) {
  document.querySelectorAll(`#cr-${key} .cswatch`).forEach(s => s.classList.remove('sel'));
  themeColors[key] = value;
  updateColorPreview();
}

function updateColorPreview() {
  const a1 = themeColors.accent1;
  const a2 = themeColors.accent2;
  const nameEl = document.getElementById('cp-name');
  const optEl  = document.getElementById('cp-opt');
  const btnEl  = document.getElementById('cp-btn');
  const barEl  = document.getElementById('cp-bar');
  if (nameEl) nameEl.style.webkitTextStroke = `1px ${a1}`;
  if (optEl)  optEl.style.color = a1;
  if (btnEl)  btnEl.style.background = a1;
  if (barEl)  barEl.style.background = `linear-gradient(90deg,${a2},${a1})`;
}

// ── Upload favicon ────────────────────────────────────────────
async function uploadFavicon() {
  const input = document.getElementById('favicon-input');
  if (!input.files.length) return;
  const fd = new FormData();
  fd.append('favicon', input.files[0]);
  fd.append('csrf_token', window.CSRF_TOKEN ?? '');
  try {
    const res  = await fetch('/api/index.php?resource=upload-favicon', {
      method: 'POST', headers: { 'X-CSRF-Token': window.CSRF_TOKEN ?? '' }, body: fd,
    });
    const data = await res.json();
    if (data.ok) {
      document.getElementById('favicon-preview').src = data.path + '?t=' + Date.now();
      document.getElementById('favicon-preview').style.display = 'block';
      toast('Favicon mis à jour !');
    } else toast(data.error, true);
  } catch(e) { toast('Erreur upload favicon', true); }
}

// ── Upload logo ───────────────────────────────────────────────
async function uploadLogo() {
  const input = document.getElementById('logo-input');
  if (!input.files.length) return;
  const fd = new FormData();
  fd.append('logo', input.files[0]);
  fd.append('csrf_token', window.CSRF_TOKEN ?? '');
  try {
    const res  = await fetch('/api/index.php?resource=upload-logo', {
      method: 'POST', headers: { 'X-CSRF-Token': window.CSRF_TOKEN ?? '' }, body: fd,
    });
    const data = await res.json();
    if (data.ok) {
      document.getElementById('logo-preview').src = data.path + '?t=' + Date.now();
      document.getElementById('logo-preview').style.display = 'block';
      toast('Logo mis à jour !');
    } else toast(data.error, true);
  } catch(e) { toast('Erreur upload logo', true); }
}

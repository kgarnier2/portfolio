/**
 * admin/js/app.js - Navigation, helpers, init
 */
let currentPanel = 'dashboard';
const loadedPanels = new Set();
const NEVER_CACHE  = ['theme','statistiques','sections'];

const PANEL_LABELS = {
  dashboard:'Tableau de bord', profil:'Profil & Hero', competences:'Compétences',
  projets:'Projets', stages:'Stages & Expériences', veille:'Veille Technologique',
  synthese:'Tableau de synthèse', certifications:'Certifications',
  theme:'Thème & Apparence', settings:'Paramètres', statistiques:'Statistiques', sections:'Sections',
};

function nav(id, navEl) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  const panel = document.getElementById('p-' + id);
  if (panel) panel.classList.add('active');
  if (navEl) navEl.classList.add('active');
  else document.querySelectorAll('.nav-item').forEach(n => { if (n.dataset.panel === id) n.classList.add('active'); });
  document.getElementById('bc').textContent = PANEL_LABELS[id] ?? id;
  currentPanel = id;
  if (NEVER_CACHE.includes(id) || !loadedPanels.has(id)) {
    if (!NEVER_CACHE.includes(id)) loadedPanels.add(id);
    loadPanel(id).catch(err => toast('Erreur: ' + err.message, true));
  }
}

async function loadPanel(id) {
  switch (id) {
    case 'dashboard':      return loadDashboard();
    case 'profil':         return loadProfil();
    case 'competences':    return loadCompetences();
    case 'projets':        return loadProjets();
    case 'stages':         return loadStages();
    case 'veille':         return loadVeille();
    case 'synthese':       return loadSynthese();
    case 'certifications': return loadCertifications();
    case 'theme':          return loadTheme();
    case 'settings':       return loadSettings();
    case 'statistiques':   return loadStatistiques();
    case 'sections':       return loadSections();
  }
}

async function saveCurrentPanel() {
  try {
    switch (currentPanel) {
      case 'profil':         await saveProfil(); break;
      case 'competences':    await saveCompetences(); break;
      case 'theme':          await saveTheme(); await loadTheme(); break;
      case 'settings':       await saveSettings(); break;
      case 'sections':       await saveSections(); break;
      default: toast('Utilisez les boutons 💾 individuels'); return;
    }
    toast('✓ Sauvegardé !');
  } catch (err) { toast('Erreur: ' + err.message, true); }
}

function innerTab(targetId, tabEl) {
  const parent = tabEl.closest('.card-body');
  parent.querySelectorAll('.inner-tab').forEach(t => t.classList.remove('active'));
  parent.querySelectorAll('.inner-panel').forEach(p => p.classList.remove('active'));
  tabEl.classList.add('active');
  document.getElementById(targetId).classList.add('active');
}

// Helpers
function setVal(id, value) {
  const el = document.getElementById(id); if (!el) return;
  el.value = el.tagName === 'SELECT' ? (value ?? el.options[0]?.value ?? '') : (value ?? '');
}
function escHtml(str) { const d = document.createElement('div'); d.textContent = String(str ?? ''); return d.innerHTML; }
function collectFields(container) { const d = {}; container.querySelectorAll('[data-key]').forEach(el => { d[el.dataset.key] = el.value; }); return d; }
function toast(msg, isErr = false) { const el = document.getElementById('toast'); document.getElementById('toast-msg').textContent = msg; el.className = 'toast show' + (isErr ? ' error' : ''); setTimeout(() => { el.className = 'toast'; }, 3200); }
function loaderHtml() { return '<div class="loader"><div class="spinner"></div>Chargement…</div>'; }
function emptyHtml(msg = 'Aucune entrée — cliquez sur + pour en ajouter.') { return `<div class="loader">${msg}</div>`; }

async function loadDashboard() {
  const [p, s, v, c] = await Promise.all([Projets.getAll(), Experiences.getAll(), Veille.getAll(), Certifications.getAll()]);
  document.getElementById('cnt-projets').textContent = p.length;
  document.getElementById('cnt-stages').textContent  = s.length;
  document.getElementById('cnt-veille').textContent  = v.length;
  document.getElementById('cnt-certs').textContent   = c.length;
}

document.addEventListener('DOMContentLoaded', () => { loadPanel('dashboard').catch(console.error); });

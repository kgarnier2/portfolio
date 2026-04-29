/* ═══════════════════════════════════════════════════════════════
   veille.js — Dashboard complet veille technologique
   Gère : Config (intro/conclusion), Articles sources, Éditoriaux
   ═══════════════════════════════════════════════════════════════ */

const VEILLE_CATS = [
  '🤖 Intelligence Artificielle',
  '🤖 Assistants de code',
  '🎨 Génération d\'interfaces',
  '🧪 Tests automatisés',
  '🔍 SEO & contenu',
  '⚠️ Limites & éthique',
  '🔒 Cybersécurité',
  '☁️ Cloud & DevOps',
  '📡 Réseaux',
  '⚖️ Réglementation',
  '🌐 Web',
  '📱 Mobile',
];

/* ── État global ── */
let _veilleData    = [];
let _editData      = [];
let _configData    = {};
let _activeTab     = 'config'; // 'config' | 'sources' | 'editoriale'

/* ════════════════════════════════
   CHARGEMENT INITIAL
════════════════════════════════ */
async function loadVeille() {
  const wrap = document.getElementById('p-veille');
  if (!wrap) return;

  // Injecter la structure des onglets si pas encore fait
  if (!document.getElementById('vl-tabs-bar')) {
    _injectVeilleUI(wrap);
  }

  // Charger tout en parallèle
  try {
    [_configData, _veilleData, _editData, _sectionsData] = await Promise.all([
      VeilleConfig.get().catch(() => ({})),
      Veille.getAll().catch(() => []),
      VeilleEdit.getAll().catch(() => []),
      VeilleSections.getAll().catch(() => []),
    ]);
  } catch(e) {
    toast('Erreur chargement veille : ' + e.message, true);
  }

  _updateStats();
  _renderTab(_activeTab);
}

/* ════════════════════════════════
   STRUCTURE UI AVEC ONGLETS
════════════════════════════════ */
function _injectVeilleUI(wrap) {
  // Vider le panel existant (garder les stats en haut)
  const statsDiv = wrap.querySelector('[id^="vl-total"]')?.closest('[style*="grid"]');

  // Reconstruire le contenu du panel
  wrap.innerHTML = `
    <!-- Stats rapides -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
      <div class="stat-card" style="border-left:2px solid var(--accent2)">
        <div class="stat-val" id="vl-total" style="font-size:1.8rem;color:var(--accent2)">—</div>
        <div class="stat-lbl">Articles sources</div>
      </div>
      <div class="stat-card" style="border-left:2px solid var(--green)">
        <div class="stat-val" id="vl-edit-count" style="font-size:1.8rem;color:var(--green)">—</div>
        <div class="stat-lbl">Articles éditoriaux</div>
      </div>
      <div class="stat-card" style="border-left:2px solid var(--accent3)">
        <div class="stat-val" id="vl-visible" style="font-size:1.8rem;color:var(--accent3)">—</div>
        <div class="stat-lbl">Visibles total</div>
      </div>
      <div class="stat-card" style="border-left:2px solid var(--accent)">
        <div class="stat-val" id="vl-sujet" style="font-size:0.72rem;color:var(--accent);line-height:1.3">—</div>
        <div class="stat-lbl">Sujet configuré</div>
      </div>
    </div>

    <!-- Onglets -->
    <div id="vl-tabs-bar" style="display:flex;gap:0;margin-bottom:0;border-bottom:1px solid var(--border)">
      <button class="vl-tab active" data-tab="config"      onclick="switchVeilleTab('config',this)">⚙️ Page & Textes</button>
      <button class="vl-tab"        data-tab="sources"     onclick="switchVeilleTab('sources',this)">📰 Articles sources</button>
      <button class="vl-tab"        data-tab="editoriale"  onclick="switchVeilleTab('editoriale',this)">✍️ Analyses éditoriales</button>
      <button class="vl-tab"        data-tab="sections"    onclick="switchVeilleTab('sections',this)">🧩 Sections perso</button>
      <div style="margin-left:auto;display:flex;align-items:center;padding:0 0.5rem;gap:0.5rem">
        <a href="/veille.php" target="_blank" class="btn-ghost" style="font-size:0.65rem">👁 Voir la page →</a>
      </div>
    </div>

    <!-- Panneaux onglets -->
    <div id="vl-pane-config"     class="vl-pane active"></div>
    <div id="vl-pane-sources"    class="vl-pane" style="display:none"></div>
    <div id="vl-pane-editoriale" class="vl-pane" style="display:none"></div>
    <div id="vl-pane-sections"    class="vl-pane" style="display:none"></div>
  `;

  // Styles onglets inline
  if (!document.getElementById('vl-tab-style')) {
    const s = document.createElement('style');
    s.id = 'vl-tab-style';
    s.textContent = `
      .vl-tab{background:var(--surface2);border:none;border-bottom:2px solid transparent;padding:0.75rem 1.4rem;font-family:var(--mono);font-size:0.73rem;color:var(--muted);cursor:pointer;letter-spacing:0.08em;transition:all 0.2s;outline:none}
      .vl-tab:hover{color:var(--text)}
      .vl-tab.active{background:var(--surface);color:var(--accent2);border-bottom-color:var(--accent2)}
      .vl-pane{padding:1.5rem 0}
      .vl-section-title{font-family:var(--mono);font-size:0.65rem;color:var(--accent);letter-spacing:0.2em;text-transform:uppercase;margin:2rem 0 1rem;padding-bottom:0.5rem;border-bottom:1px solid var(--border)}
      .vl-section-title:first-child{margin-top:0}
      .vl-char-counter{font-family:var(--mono);font-size:0.6rem;color:var(--muted);float:right;margin-top:0.3rem}
    `;
    document.head.appendChild(s);
  }
}

/* ════════════════════════════════
   NAVIGATION ONGLETS
════════════════════════════════ */
function switchVeilleTab(tab, btn) {
  _activeTab = tab;
  document.querySelectorAll('.vl-tab').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
  document.querySelectorAll('.vl-pane').forEach(p => p.style.display = 'none');
  const pane = document.getElementById('vl-pane-' + tab);
  if (pane) pane.style.display = 'block';
  _renderTab(tab);
}

function _renderTab(tab) {
  switch(tab) {
    case 'config':     _renderConfig(); break;
    case 'sources':    _renderSources(); break;
    case 'editoriale': _renderEditoriale(); break;
    case 'sections':   _renderSectionsTab(); break;
  }
}

/* ════════════════════════════════
   STATS
════════════════════════════════ */
function _updateStats() {
  document.getElementById('vl-total').textContent      = _veilleData.length;
  document.getElementById('vl-edit-count').textContent = _editData.length;
  const totalVis = _veilleData.filter(a => +a.visible).length + _editData.filter(a => +a.visible).length;
  document.getElementById('vl-visible').textContent    = totalVis;
  const sujet = _configData['sujet'] || '—';
  document.getElementById('vl-sujet').textContent      = sujet.length > 40 ? sujet.slice(0,38)+'…' : sujet;
}

/* ════════════════════════════════
   ONGLET CONFIG (Intro + Conclusion + Méta)
════════════════════════════════ */
function _renderConfig() {
  const pane = document.getElementById('vl-pane-config');
  const c = _configData;

  pane.innerHTML = `
    <div class="card">
      <div class="card-header">
        <div class="card-title">⚙️ Configuration de la page veille</div>
        <button class="add-btn solid" onclick="saveVeilleConfig()">💾 Sauvegarder tout</button>
      </div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:1.5rem">

        <div class="vl-section-title">— Méta & présentation —</div>

        <div class="form-row">
          <div class="field" style="flex:2">
            <label>Sujet / thème principal</label>
            <input type="text" id="vc-sujet" value="${escHtml(c.sujet ?? '')}"
              placeholder="Ex : L'Intelligence Artificielle dans le développement web">
          </div>
          <div class="field">
            <label>Période couverte</label>
            <input type="text" id="vc-periode" value="${escHtml(c.periode ?? '')}" placeholder="Ex : 2024–2025">
          </div>
        </div>

        <div class="vl-section-title">— Introduction —</div>

        <div class="field">
          <label>Titre de l'introduction</label>
          <input type="text" id="vc-intro-titre" value="${escHtml(c.intro_titre ?? '')}"
            placeholder="Ex : Pourquoi cette thématique ?">
        </div>
        <div class="field">
          <label>Texte d'introduction <span class="vl-char-counter" id="vc-intro-chars">${(c.intro_texte||'').length} car.</span></label>
          <textarea id="vc-intro-texte" style="min-height:160px"
            placeholder="Expliquez pourquoi vous avez choisi ce sujet, son importance pour votre formation BTS SIO…"
            oninput="document.getElementById('vc-intro-chars').textContent=this.value.length+' car.'"
          >${escHtml(c.intro_texte ?? '')}</textarea>
          <div style="font-family:var(--mono);font-size:0.65rem;color:var(--muted);margin-top:0.3rem">
            💡 Utilisez des sauts de ligne (Entrée) pour séparer les paragraphes.
          </div>
        </div>

        <div class="vl-section-title">— Conclusion —</div>

        <div class="field">
          <label>Titre de la conclusion</label>
          <input type="text" id="vc-conclu-titre" value="${escHtml(c.conclusion_titre ?? '')}"
            placeholder="Ex : L'IA : transformation ou révolution ?">
        </div>
        <div class="field">
          <label>Texte de conclusion <span class="vl-char-counter" id="vc-conclu-chars">${(c.conclusion_texte||'').length} car.</span></label>
          <textarea id="vc-conclu-texte" style="min-height:160px"
            placeholder="Synthèse de votre veille, bilan, perspectives pour votre futur métier…"
            oninput="document.getElementById('vc-conclu-chars').textContent=this.value.length+' car.'"
          >${escHtml(c.conclusion_texte ?? '')}</textarea>
        </div>

        <div style="display:flex;justify-content:flex-end;padding-top:0.5rem;border-top:1px solid var(--border)">
          <button class="add-btn solid" onclick="saveVeilleConfig()">💾 Sauvegarder la configuration</button>
        </div>
      </div>
    </div>
  `;
}

async function saveVeilleConfig() {
  const body = {
    sujet:             document.getElementById('vc-sujet')?.value        ?? '',
    periode:           document.getElementById('vc-periode')?.value      ?? '',
    intro_titre:       document.getElementById('vc-intro-titre')?.value  ?? '',
    intro_texte:       document.getElementById('vc-intro-texte')?.value  ?? '',
    conclusion_titre:  document.getElementById('vc-conclu-titre')?.value ?? '',
    conclusion_texte:  document.getElementById('vc-conclu-texte')?.value ?? '',
  };
  await VeilleConfig.update(body);
  Object.assign(_configData, body);
  _updateStats();
  toast('Configuration sauvegardée ✓');
}

/* ════════════════════════════════
   ONGLET SOURCES (articles veille BDD)
════════════════════════════════ */
function _renderSources() {
  const pane = document.getElementById('vl-pane-sources');

  pane.innerHTML = `
    <div class="card">
      <div class="card-header">
        <div class="card-title">📰 Articles & sources de veille</div>
        <button class="add-btn solid" onclick="addVeille()">+ Nouvel article</button>
      </div>
      <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;gap:0.8rem;flex-wrap:wrap;align-items:center">
        <input type="text" id="vl-search" placeholder="🔍 Rechercher…"
          oninput="_renderVeilleList()"
          style="flex:1;min-width:160px;background:var(--surface2);border:1px solid var(--border);padding:0.5rem 0.9rem;font-family:var(--mono);font-size:0.75rem;color:var(--text);outline:none">
        <select id="vl-filter-cat" onchange="_renderVeilleList()"
          style="background:var(--surface2);border:1px solid var(--border);padding:0.5rem 0.9rem;font-family:var(--mono);font-size:0.72rem;color:var(--muted);outline:none">
          <option value="">Toutes catégories</option>
          ${VEILLE_CATS.map(c => `<option>${escHtml(c)}</option>`).join('')}
        </select>
        <select id="vl-filter-vis" onchange="_renderVeilleList()"
          style="background:var(--surface2);border:1px solid var(--border);padding:0.5rem 0.9rem;font-family:var(--mono);font-size:0.72rem;color:var(--muted);outline:none">
          <option value="">Tous</option>
          <option value="1">Visibles</option>
          <option value="0">Masqués</option>
        </select>
        <span id="vl-count-label" style="font-family:var(--mono);font-size:0.68rem;color:var(--muted);white-space:nowrap"></span>
      </div>
      <div class="card-body"><div id="list-veille"></div></div>
    </div>
  `;

  _renderVeilleList();
}

function _renderVeilleList() {
  const list   = document.getElementById('list-veille');
  if (!list) return;
  const search = (document.getElementById('vl-search')?.value || '').toLowerCase();
  const cat    = document.getElementById('vl-filter-cat')?.value || '';
  const vis    = document.getElementById('vl-filter-vis')?.value;

  let filtered = _veilleData.filter(a => {
    if (cat && a.categorie !== cat) return false;
    if (vis !== '' && vis !== undefined) {
      if (vis === '1' && !+a.visible) return false;
      if (vis === '0' && +a.visible)  return false;
    }
    if (search) {
      if (!`${a.titre} ${a.resume} ${a.source} ${a.categorie}`.toLowerCase().includes(search)) return false;
    }
    return true;
  });

  const label = document.getElementById('vl-count-label');
  if (label) label.textContent = `${filtered.length} / ${_veilleData.length} article${filtered.length > 1 ? 's' : ''}`;

  list.innerHTML = '';
  if (!filtered.length) {
    list.innerHTML = `<div style="padding:3rem;text-align:center;font-family:var(--mono);font-size:0.8rem;color:var(--muted)">
      ${_veilleData.length ? '🔍 Aucun résultat' : '📭 Aucun article — cliquez sur \"+ Nouvel article\"'}
    </div>`;
    return;
  }
  filtered.forEach(item => list.appendChild(_renderSourceCard(item)));
}

function _renderSourceCard(d) {
  const div = document.createElement('div');
  div.className = 'entry';
  div.dataset.id = d.id;
  const isVis = +d.visible !== 0;
  const opts  = VEILLE_CATS.map(c => `<option ${d.categorie === c ? 'selected' : ''}>${escHtml(c)}</option>`).join('');

  div.innerHTML = `
    <div class="entry-hdr">
      <div style="display:flex;align-items:center;gap:0.8rem;flex-wrap:wrap">
        <span class="entry-num" style="color:var(--accent2)">SOURCE #${d.id}</span>
        <span style="font-family:var(--mono);font-size:0.6rem;padding:0.15rem 0.5rem;background:rgba(124,58,237,0.12);border:1px solid rgba(124,58,237,0.25);color:#a78bfa">${escHtml(d.categorie||'—')}</span>
        <span style="font-family:var(--mono);font-size:0.6rem;color:${isVis?'var(--green)':'var(--muted)'};display:flex;align-items:center;gap:0.3rem">
          <span style="width:6px;height:6px;border-radius:50%;background:${isVis?'var(--green)':'var(--muted)'};display:inline-block"></span>${isVis?'Visible':'Masqué'}
        </span>
      </div>
      <div class="entry-actions">
        <button class="btn-icon save" title="Sauvegarder" onclick="saveVeille(${d.id},this)">💾</button>
        <button class="btn-icon" title="${isVis?'Masquer':'Afficher'}" onclick="toggleVeilleVisible(${d.id},this)" style="color:${isVis?'var(--green)':'var(--muted)'}">
          ${isVis?'👁':'🚫'}
        </button>
        <button class="btn-icon" title="Dupliquer" onclick="duplicateVeille(${d.id})">⎘</button>
        <button class="btn-icon" title="Supprimer" onclick="deleteVeille(${d.id},this)" style="color:var(--red)">✕</button>
      </div>
    </div>

    <div class="form-row">
      <div class="field" style="flex:2">
        <label>Titre <span class="req">*</span></label>
        <input type="text" data-key="titre" value="${escHtml(d.titre??'')}" placeholder="Titre de l'article source">
      </div>
      <div class="field">
        <label>Catégorie</label>
        <select data-key="categorie">${opts}</select>
      </div>
    </div>

    <div class="field">
      <label>Résumé / Ce que vous en retenez
        <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400;margin-left:0.5rem" id="vs-chars-${d.id}">${(d.resume||'').length} car.</span>
      </label>
      <textarea data-key="resume" style="min-height:80px"
        placeholder="Résumez l'article et expliquez ce que vous en retenez pour votre veille…"
        oninput="document.getElementById('vs-chars-${d.id}').textContent=this.value.length+' car.'">${escHtml(d.resume??'')}</textarea>
    </div>

    <div class="form-row-3">
      <div class="field">
        <label>Source / auteur</label>
        <input type="text" data-key="source" value="${escHtml(d.source??'')}" placeholder="GitHub Blog, ANSSI…">
      </div>
      <div class="field">
        <label>Date de publication</label>
        <input type="date" data-key="date_pub" value="${d.date_pub??''}">
      </div>
      <div class="field">
        <label>Visible sur le site</label>
        <select data-key="visible">
          <option value="1" ${isVis?'selected':''}>✅ Oui</option>
          <option value="0" ${!isVis?'selected':''}>🚫 Non</option>
        </select>
      </div>
    </div>

    <div class="field">
      <label>Lien vers l'article</label>
      <div style="display:flex;gap:0.5rem;align-items:center">
        <input type="url" data-key="lien" value="${escHtml(d.lien??'')}" placeholder="https://…" style="flex:1"
          oninput="this.nextElementSibling.href=this.value||'#';this.nextElementSibling.style.opacity=this.value?'1':'0.3'">
        <a href="${escHtml(d.lien||'#')}" target="_blank" class="btn-ghost"
          style="font-size:0.65rem;${d.lien?'':'opacity:0.3;pointer-events:none'}">Ouvrir →</a>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:0.5rem">
      <button class="add-btn solid" style="width:auto;border-style:solid;border-color:var(--accent2);color:var(--accent2)"
        onclick="saveVeille(${d.id},this)">💾 Sauvegarder</button>
    </div>
  `;
  return div;
}

/* ── CRUD Sources ── */
async function addVeille() {
  // S'assurer qu'on est sur l'onglet sources
  switchVeilleTab('sources', document.querySelector('.vl-tab[data-tab="sources"]'));
  await new Promise(r => setTimeout(r, 50));

  const r = await Veille.create({ titre: 'Nouvel article', categorie: '🤖 Intelligence Artificielle', visible: 1 });
  const newItem = { id: r.id, titre: 'Nouvel article', categorie: '🤖 Intelligence Artificielle', visible: 1, resume: '', source: '', lien: '', date_pub: '' };
  _veilleData.unshift(newItem);
  _updateStats();
  ['vl-search','vl-filter-cat','vl-filter-vis'].forEach(id => { const el=document.getElementById(id); if(el) el.value=''; });
  _renderVeilleList();
  const first = document.querySelector('#list-veille .entry');
  if (first) { first.scrollIntoView({ behavior:'smooth', block:'start' }); setTimeout(() => first.querySelector('input[data-key="titre"]')?.select(), 300); }
  toast('Article créé — remplissez les champs et sauvegardez !');
}

async function saveVeille(id, btn) {
  const entry = btn.closest('.entry');
  const data  = collectFields(entry);
  await Veille.update(id, data);
  const idx = _veilleData.findIndex(a => +a.id === +id);
  if (idx !== -1) Object.assign(_veilleData[idx], data);
  _updateStats();
  toast('Article sauvegardé ✓');
}

async function toggleVeilleVisible(id, btn) {
  const idx = _veilleData.findIndex(a => +a.id === +id);
  if (idx === -1) return;
  const newVis = +_veilleData[idx].visible === 0 ? 1 : 0;
  await Veille.update(id, { visible: newVis });
  _veilleData[idx].visible = newVis;
  _updateStats();
  _renderVeilleList();
  toast(newVis ? '✅ Article rendu visible' : '🚫 Article masqué');
}

async function duplicateVeille(id) {
  const src = _veilleData.find(a => +a.id === +id);
  if (!src) return;
  const r = await Veille.create({ ...src, titre: `${src.titre} (copie)`, visible: 0 });
  _veilleData.unshift({ ...src, id: r.id, titre: `${src.titre} (copie)`, visible: 0 });
  _updateStats();
  _renderVeilleList();
  toast('Article dupliqué');
}

async function deleteVeille(id, btn) {
  if (!confirm('Supprimer cet article définitivement ?')) return;
  await Veille.remove(id);
  _veilleData = _veilleData.filter(a => +a.id !== +id);
  _updateStats();
  btn.closest('.entry').remove();
  if (!document.querySelector('#list-veille .entry')) _renderVeilleList();
  toast('Article supprimé');
}

/* ════════════════════════════════
   ONGLET ÉDITORIAUX
════════════════════════════════ */
function _renderEditoriale() {
  const pane = document.getElementById('vl-pane-editoriale');

  pane.innerHTML = `
    <div class="card">
      <div class="card-header">
        <div class="card-title">✍️ Analyses éditoriales approfondies</div>
        <button class="add-btn solid" onclick="addEditorial()">+ Nouvel article éditorial</button>
      </div>
      <div style="padding:0.8rem 1.5rem;border-bottom:1px solid var(--border);background:rgba(0,229,255,0.03)">
        <span style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">
          💡 Ces articles sont vos <strong style="color:var(--text)">analyses personnelles</strong> — rédigez vos propres observations, retours d'expérience et conclusions sur chaque thème de votre veille.
        </span>
      </div>
      <div class="card-body"><div id="list-editoriale"></div></div>
    </div>
  `;

  _renderEditList();
}

function _renderEditList() {
  const list = document.getElementById('list-editoriale');
  if (!list) return;
  list.innerHTML = '';
  if (!_editData.length) {
    list.innerHTML = `<div style="padding:3rem;text-align:center;font-family:var(--mono);font-size:0.8rem;color:var(--muted)">
      📭 Aucun article éditorial — cliquez sur \"+ Nouvel article éditorial\" pour commencer
    </div>`;
    return;
  }
  _editData.forEach((item, i) => list.appendChild(_renderEditCard(item, i + 1)));
}

function _renderEditCard(d, num) {
  const div = document.createElement('div');
  div.className = 'entry';
  div.dataset.id = d.id;
  const isVis = +d.visible !== 0;
  const opts  = VEILLE_CATS.map(c => `<option ${d.categorie === c ? 'selected' : ''}>${escHtml(c)}</option>`).join('');
  const tagsVal = d.tags || '';

  div.innerHTML = `
    <div class="entry-hdr">
      <div style="display:flex;align-items:center;gap:0.8rem;flex-wrap:wrap">
        <span class="entry-num" style="color:var(--accent)">ANALYSE #${String(num).padStart(2,'0')}</span>
        <span style="font-family:var(--mono);font-size:0.6rem;padding:0.15rem 0.5rem;background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.2);color:var(--accent)">${escHtml(d.categorie||'—')}</span>
        <span style="font-family:var(--mono);font-size:0.6rem;color:${isVis?'var(--green)':'var(--muted)'};display:flex;align-items:center;gap:0.3rem">
          <span style="width:6px;height:6px;border-radius:50%;background:${isVis?'var(--green)':'var(--muted)'};display:inline-block"></span>${isVis?'Visible':'Masqué'}
        </span>
      </div>
      <div class="entry-actions">
        <button class="btn-icon save" title="Sauvegarder" onclick="saveEditorial(${d.id},this)">💾</button>
        <button class="btn-icon" onclick="toggleEditVisible(${d.id},this)" title="${isVis?'Masquer':'Afficher'}" style="color:${isVis?'var(--green)':'var(--muted)'}">
          ${isVis?'👁':'🚫'}
        </button>
        <button class="btn-icon" title="Monter" onclick="moveEditorial(${d.id},-1)">↑</button>
        <button class="btn-icon" title="Descendre" onclick="moveEditorial(${d.id},1)">↓</button>
        <button class="btn-icon" title="Supprimer" onclick="deleteEditorial(${d.id},this)" style="color:var(--red)">✕</button>
      </div>
    </div>

    <div class="form-row">
      <div class="field" style="flex:2">
        <label>Titre de l'analyse <span class="req">*</span></label>
        <input type="text" data-key="titre" value="${escHtml(d.titre??'')}" placeholder="Ex : GitHub Copilot révolutionne le dev web">
      </div>
      <div class="field">
        <label>Catégorie / Thème</label>
        <select data-key="categorie">${opts}</select>
      </div>
    </div>

    <div class="field">
      <label>
        Contenu de l'analyse
        <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400;margin-left:0.5rem" id="ve-chars-${d.id}">${(d.contenu||'').length} car.</span>
      </label>
      <textarea data-key="contenu" style="min-height:200px;font-size:0.8rem;line-height:1.8"
        placeholder="Rédigez votre analyse approfondie ici. Développez vos observations, expliquez les enjeux, donnez votre point de vue en tant qu'étudiant BTS SIO…&#10;&#10;Utilisez des sauts de ligne pour structurer vos paragraphes."
        oninput="document.getElementById('ve-chars-${d.id}').textContent=this.value.length+' car.'"
      >${escHtml(d.contenu??'')}</textarea>
      <div style="font-family:var(--mono);font-size:0.65rem;color:var(--muted);margin-top:0.3rem">
        💡 Chaque saut de ligne double (ligne vide) crée un nouveau paragraphe sur la page.
      </div>
    </div>

    <div class="form-row">
      <div class="field" style="flex:2">
        <label>Tags / mots-clés
          <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400;margin-left:0.3rem">(séparés par des virgules)</span>
        </label>
        <input type="text" data-key="tags" value="${escHtml(tagsVal)}"
          placeholder="GitHub Copilot, GPT-4, Productivité, VS Code">
      </div>
      <div class="field" style="max-width:140px">
        <label>Visible</label>
        <select data-key="visible">
          <option value="1" ${isVis?'selected':''}>✅ Oui</option>
          <option value="0" ${!isVis?'selected':''}>🚫 Non</option>
        </select>
      </div>
      <div class="field" style="max-width:100px">
        <label>Ordre</label>
        <input type="number" data-key="ordre" value="${d.ordre??num}" min="0" max="99">
      </div>
    </div>

    <!-- Aperçu tags -->
    <div id="ve-tags-preview-${d.id}" style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-top:0.3rem">
      ${_renderTagsPreview(tagsVal)}
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:0.8rem">
      <button class="add-btn solid" style="width:auto;border-style:solid;border-color:var(--accent);color:var(--accent)"
        onclick="saveEditorial(${d.id},this)">💾 Sauvegarder</button>
    </div>
  `;

  // Live preview des tags
  const tagsInput = div.querySelector('input[data-key="tags"]');
  if (tagsInput) {
    tagsInput.addEventListener('input', () => {
      document.getElementById(`ve-tags-preview-${d.id}`).innerHTML = _renderTagsPreview(tagsInput.value);
    });
  }

  return div;
}

function _renderTagsPreview(tagsStr) {
  if (!tagsStr) return '<span style="font-family:var(--mono);font-size:0.62rem;color:var(--muted)">Aucun tag</span>';
  return tagsStr.split(',').map(t => t.trim()).filter(Boolean).map(t =>
    `<span style="font-family:var(--mono);font-size:0.6rem;padding:0.2rem 0.5rem;background:rgba(0,229,255,0.07);border:1px solid rgba(0,229,255,0.15);color:var(--accent)">${escHtml(t)}</span>`
  ).join('');
}

/* ── CRUD Éditoriaux ── */
async function addEditorial() {
  const r = await VeilleEdit.create({ titre: 'Nouvelle analyse', categorie: '🤖 Intelligence Artificielle', visible: 1, ordre: _editData.length + 1 });
  const newItem = { id: r.id, titre: 'Nouvelle analyse', categorie: '🤖 Intelligence Artificielle', visible: 1, contenu: '', tags: '', ordre: _editData.length + 1 };
  _editData.push(newItem);
  _updateStats();
  _renderEditList();
  const cards = document.querySelectorAll('#list-editoriale .entry');
  const last  = cards[cards.length - 1];
  if (last) { last.scrollIntoView({ behavior:'smooth', block:'start' }); setTimeout(() => last.querySelector('input[data-key="titre"]')?.select(), 300); }
  toast('Article éditorial créé !');
}

async function saveEditorial(id, btn) {
  const entry = btn.closest('.entry');
  const data  = collectFields(entry);
  await VeilleEdit.update(id, data);
  const idx = _editData.findIndex(a => +a.id === +id);
  if (idx !== -1) Object.assign(_editData[idx], data);
  _updateStats();
  toast('Analyse sauvegardée ✓');
}

async function toggleEditVisible(id, btn) {
  const idx = _editData.findIndex(a => +a.id === +id);
  if (idx === -1) return;
  const newVis = +_editData[idx].visible === 0 ? 1 : 0;
  await VeilleEdit.update(id, { visible: newVis });
  _editData[idx].visible = newVis;
  _updateStats();
  _renderEditList();
  toast(newVis ? '✅ Visible' : '🚫 Masqué');
}

async function moveEditorial(id, dir) {
  const idx = _editData.findIndex(a => +a.id === +id);
  const target = idx + dir;
  if (target < 0 || target >= _editData.length) return;
  // Swap ordre
  const aOrdre = _editData[idx].ordre ?? idx + 1;
  const bOrdre = _editData[target].ordre ?? target + 1;
  _editData[idx].ordre    = bOrdre;
  _editData[target].ordre = aOrdre;
  // Swap in array
  [_editData[idx], _editData[target]] = [_editData[target], _editData[idx]];
  // Save both
  await Promise.all([
    VeilleEdit.update(_editData[idx].id,    { ordre: _editData[idx].ordre }),
    VeilleEdit.update(_editData[target].id, { ordre: _editData[target].ordre }),
  ]);
  _renderEditList();
}

async function deleteEditorial(id, btn) {
  if (!confirm('Supprimer cette analyse définitivement ?')) return;
  await VeilleEdit.remove(id);
  _editData = _editData.filter(a => +a.id !== +id);
  _updateStats();
  btn.closest('.entry').remove();
  if (!document.querySelector('#list-editoriale .entry')) _renderEditList();
  toast('Analyse supprimée');
}

/* ── Helpers compat ── */
function filterVeille() { _renderVeilleList(); }

/* ════════════════════════════════════════════════════════════
   ONGLET SECTIONS PERSONNALISÉES
════════════════════════════════════════════════════════════ */

let _sectionsData = [];

const SECTION_TYPES = [
  { val: 'texte',     label: '📝 Texte libre',         desc: 'Paragraphes rédigés librement' },
  { val: 'liste',     label: '📋 Liste à puces',        desc: 'Points clés, avantages, inconvénients…' },
  { val: 'tableau',   label: '📊 Tableau comparatif',   desc: 'Comparaison de technologies, outils…' },
  { val: 'citation',  label: '💬 Citation / Highlight', desc: 'Mise en avant d\'une phrase ou d\'un fait' },
  { val: 'chiffres',  label: '🔢 Chiffres clés',        desc: 'Statistiques et données chiffrées' },
  { val: 'timeline',  label: '📅 Timeline',             desc: 'Chronologie d\'événements ou d\'étapes' },
  { val: 'liens',     label: '🔗 Liens & ressources',   desc: 'Liste de liens annotés' },
  { val: 'code',      label: '💻 Bloc de code',          desc: 'Code source avec coloration syntaxique' },
  { val: 'html',      label: '</> HTML libre',            desc: 'Code HTML injecté directement dans la page' },
];

const SECTION_POSITIONS = [
  { val: 'apres_intro',       label: 'Après l\'introduction' },
  { val: 'apres_sources',     label: 'Après les articles sources' },
  { val: 'apres_editoriale',  label: 'Après les analyses éditoriales' },
  { val: 'avant_conclusion',  label: 'Avant la conclusion' },
  { val: 'apres_conclusion',  label: 'Après la conclusion' },
];

/* ── Chargement ── */
async function loadVeilleSections() {
  try {
    _sectionsData = await VeilleSections.getAll().catch(() => []);
  } catch(e) { _sectionsData = []; }
}

/* ── Injecter l'onglet dans la barre ── */
function _ensureSectionsTab() {
  if (document.querySelector('.vl-tab[data-tab="sections"]')) return;
  const bar = document.getElementById('vl-tabs-bar');
  if (!bar) return;
  // Insérer avant le div margin-left:auto
  const rightDiv = bar.querySelector('div[style*="margin-left:auto"]');
  const btn = document.createElement('button');
  btn.className = 'vl-tab';
  btn.dataset.tab = 'sections';
  btn.textContent = '🧩 Sections perso';
  btn.onclick = function() { switchVeilleTab('sections', this); };
  bar.insertBefore(btn, rightDiv);

  // Ajouter le pane
  const panel = document.getElementById('p-veille');
  const pane = document.createElement('div');
  pane.id = 'vl-pane-sections';
  pane.className = 'vl-pane';
  pane.style.display = 'none';
  panel.appendChild(pane);
}

/* ── Rendu onglet sections ── */
async function _renderSectionsTab() {
  _ensureSectionsTab();
  if (!_sectionsData.length) {
    await loadVeilleSections();
  }
  const pane = document.getElementById('vl-pane-sections');
  if (!pane) return;

  // Grouper par position pour l'aperçu
  const byPos = {};
  SECTION_POSITIONS.forEach(p => byPos[p.val] = _sectionsData.filter(s => s.position === p.val).sort((a,b) => (a.ordre||0)-(b.ordre||0)));

  pane.innerHTML = `
    <div class="card" style="margin-bottom:1.5rem">
      <div class="card-header">
        <div class="card-title">🧩 Sections personnalisées</div>
        <button class="add-btn solid" onclick="addVeilleSection()">+ Nouvelle section</button>
      </div>
      <div style="padding:0.9rem 1.5rem;border-bottom:1px solid var(--border);background:rgba(124,58,237,0.04)">
        <span style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">
          💡 Ajoutez des blocs libres à n'importe quel endroit de la page veille : texte, liste, tableau comparatif, citation, chiffres clés, timeline ou liens.
        </span>
      </div>

      <!-- Aperçu de la structure de la page -->
      <div style="padding:1.2rem 1.5rem;border-bottom:1px solid var(--border)">
        <div style="font-family:var(--mono);font-size:0.65rem;color:var(--accent);letter-spacing:0.15em;text-transform:uppercase;margin-bottom:0.8rem">Structure de la page veille</div>
        <div style="display:flex;flex-direction:column;gap:0.4rem" id="vl-structure-preview">
          ${_renderStructurePreview(byPos)}
        </div>
      </div>

      <div class="card-body"><div id="list-sections"></div></div>
    </div>
  `;

  _renderSectionsList();
}

function _renderStructurePreview(byPos) {
  const fixed = [
    { key: 'hero',            label: 'Hero / Titre',         color: 'var(--muted)',   fixed: true },
    { key: 'intro',           label: 'Introduction',         color: 'var(--accent2)', fixed: true },
    { key: 'apres_intro',     label: null,                   color: 'var(--accent)',  fixed: false },
    { key: 'sources',         label: 'Articles sources',     color: 'var(--accent2)', fixed: true },
    { key: 'apres_sources',   label: null,                   color: 'var(--accent)',  fixed: false },
    { key: 'editoriale',      label: 'Analyses éditoriales', color: 'var(--accent2)', fixed: true },
    { key: 'apres_editoriale',label: null,                   color: 'var(--accent)',  fixed: false },
    { key: 'avant_conclusion',label: null,                   color: 'var(--accent)',  fixed: false },
    { key: 'conclusion',      label: 'Conclusion',           color: 'var(--accent2)', fixed: true },
    { key: 'apres_conclusion',label: null,                   color: 'var(--accent)',  fixed: false },
  ];

  return fixed.map(item => {
    if (item.fixed) {
      return `<div style="display:flex;align-items:center;gap:0.6rem">
        <div style="width:10px;height:10px;border-radius:2px;background:${item.color};flex-shrink:0"></div>
        <span style="font-family:var(--mono);font-size:0.7rem;color:var(--text)">${item.label}</span>
      </div>`;
    }
    const secs = byPos[item.key] || [];
    if (!secs.length) return '';
    return secs.map(s => {
      const typeInfo = SECTION_TYPES.find(t => t.val === s.type) || {};
      const isVis = +s.visible;
      return `<div style="display:flex;align-items:center;gap:0.6rem;padding-left:1.2rem;cursor:pointer" onclick="scrollToSection(${s.id})">
        <div style="width:8px;height:8px;border-radius:50%;background:${isVis ? 'var(--accent)' : 'var(--muted)'};flex-shrink:0"></div>
        <span style="font-family:var(--mono);font-size:0.68rem;color:${isVis ? 'var(--accent)' : 'var(--muted)'}">
          ↳ ${escHtml(s.icone || '')} ${escHtml(s.titre)} <span style="opacity:0.5">(${typeInfo.label || s.type})</span>
        </span>
        ${!isVis ? '<span style="font-family:var(--mono);font-size:0.55rem;color:var(--muted)">[masqué]</span>' : ''}
      </div>`;
    }).join('');
  }).join('');
}

function scrollToSection(id) {
  const el = document.querySelector(`#list-sections [data-id="${id}"]`);
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function _renderSectionsList() {
  const list = document.getElementById('list-sections');
  if (!list) return;
  if (!_sectionsData.length) {
    list.innerHTML = `<div style="padding:3rem;text-align:center;font-family:var(--mono);font-size:0.8rem;color:var(--muted)">
      📭 Aucune section — cliquez sur \"+ Nouvelle section\" pour commencer
    </div>`;
    return;
  }
  list.innerHTML = '';
  [..._sectionsData].sort((a,b) => {
    const posOrder = SECTION_POSITIONS.map(p=>p.val);
    return (posOrder.indexOf(a.position) - posOrder.indexOf(b.position)) || (a.ordre||0)-(b.ordre||0);
  }).forEach(s => list.appendChild(_renderSectionCard(s)));
}

/* ── Carte d'une section ── */
function _renderSectionCard(d) {
  const div = document.createElement('div');
  div.className = 'entry';
  div.dataset.id = d.id;
  const isVis = +d.visible !== 0;
  const typeInfo = SECTION_TYPES.find(t => t.val === d.type) || { label: d.type };

  const typesOpts = SECTION_TYPES.map(t =>
    `<option value="${t.val}" ${d.type === t.val ? 'selected' : ''}>${t.label}</option>`
  ).join('');
  const posOpts = SECTION_POSITIONS.map(p =>
    `<option value="${p.val}" ${d.position === p.val ? 'selected' : ''}>${p.label}</option>`
  ).join('');

  // Préparer le contenu JSON
  let contentObj = {};
  try { contentObj = JSON.parse(d.contenu || '{}'); } catch(e) {}

  div.innerHTML = `
    <div class="entry-hdr">
      <div style="display:flex;align-items:center;gap:0.8rem;flex-wrap:wrap">
        <span class="entry-num" style="color:var(--accent)">SECTION #${d.id}</span>
        <span id="vs-type-badge-${d.id}" style="font-family:var(--mono);font-size:0.6rem;padding:0.15rem 0.6rem;background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.18);color:var(--accent)">${typeInfo.label}</span>
        <span style="font-family:var(--mono);font-size:0.6rem;color:${isVis?'var(--green)':'var(--muted)'};display:flex;align-items:center;gap:0.3rem">
          <span style="width:6px;height:6px;border-radius:50%;background:${isVis?'var(--green)':'var(--muted)'};display:inline-block"></span>${isVis?'Visible':'Masqué'}
        </span>
      </div>
      <div class="entry-actions">
        <button class="btn-icon save" title="Sauvegarder" onclick="saveVeilleSection(${d.id},this)">💾</button>
        <button class="btn-icon" onclick="toggleSectionVisible(${d.id},this)" style="color:${isVis?'var(--green)':'var(--muted)'}">
          ${isVis?'👁':'🚫'}
        </button>
        <button class="btn-icon" title="Dupliquer" onclick="duplicateSection(${d.id})">⎘</button>
        <button class="btn-icon" title="Supprimer" onclick="deleteVeilleSection(${d.id},this)" style="color:var(--red)">✕</button>
      </div>
    </div>

    <div class="form-row">
      <div class="field" style="max-width:50px">
        <label>Icône</label>
        <input type="text" data-key="icone" value="${escHtml(d.icone||'')}" placeholder="🔧" style="text-align:center;font-size:1.1rem">
      </div>
      <div class="field" style="flex:2">
        <label>Titre de la section <span class="req">*</span></label>
        <input type="text" data-key="titre" value="${escHtml(d.titre||'')}" placeholder="Ex : Outils recommandés, Glossaire…">
      </div>
      <div class="field">
        <label>Visible</label>
        <select data-key="visible">
          <option value="1" ${isVis?'selected':''}>✅ Oui</option>
          <option value="0" ${!isVis?'selected':''}>🚫 Non</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="field">
        <label>Type de section</label>
        <select data-key="type" onchange="onSectionTypeChange(${d.id},this)" id="vs-type-sel-${d.id}">${typesOpts}</select>
      </div>
      <div class="field">
        <label>Position dans la page</label>
        <select data-key="position">${posOpts}</select>
      </div>
      <div class="field" style="max-width:90px">
        <label>Ordre</label>
        <input type="number" data-key="ordre" value="${d.ordre||0}" min="0" max="99">
      </div>
    </div>

    <!-- Éditeur de contenu dynamique selon le type -->
    <div id="vs-content-editor-${d.id}">
      ${_renderContentEditor(d.id, d.type, contentObj)}
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:0.8rem">
      <button class="add-btn solid" style="width:auto;border-style:solid;border-color:var(--accent);color:var(--accent)"
        onclick="saveVeilleSection(${d.id},this)">💾 Sauvegarder</button>
    </div>
  `;
  return div;
}

/* ── Éditeur de contenu selon le type ── */
function _renderContentEditor(id, type, data) {
  switch(type) {
    case 'texte':
      return `
        <div class="field">
          <label>Contenu <span id="vs-chars-${id}" style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400">${(data.texte||'').length} car.</span></label>
          <textarea id="vs-texte-${id}" style="min-height:160px"
            placeholder="Rédigez votre texte ici. Les lignes vides créent de nouveaux paragraphes."
            oninput="document.getElementById('vs-chars-${id}').textContent=this.value.length+' car.'"
          >${escHtml(data.texte||'')}</textarea>
        </div>`;

    case 'liste':
      const items = data.items || [''];
      return `
        <div class="field">
          <label>Style de liste</label>
          <select id="vs-liste-style-${id}" style="width:auto">
            <option value="bullet" ${(data.style||'bullet')==='bullet'?'selected':''}>• Puces</option>
            <option value="check"  ${data.style==='check' ?'selected':''}>✅ Cases à cocher</option>
            <option value="arrow"  ${data.style==='arrow' ?'selected':''}>→ Flèches</option>
            <option value="number" ${data.style==='number'?'selected':''}>1. Numérotée</option>
          </select>
        </div>
        <div class="field">
          <label>Éléments de la liste</label>
          <div id="vs-liste-items-${id}">
            ${items.map((it,i) => _renderListItem(id, i, it)).join('')}
          </div>
          <button class="add-btn" style="margin-top:0.5rem;width:auto" onclick="addListItem(${id})">+ Ajouter un élément</button>
        </div>`;

    case 'tableau':
      const cols = data.colonnes || ['Outil','Avantages','Inconvénients'];
      const rows = data.lignes   || [['','','']];
      return `
        <div class="field">
          <label>En-têtes des colonnes <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted)">(séparés par |)</span></label>
          <input type="text" id="vs-tab-cols-${id}" value="${escHtml(cols.join(' | '))}" placeholder="Outil | Avantages | Inconvénients">
        </div>
        <div class="field">
          <label>Lignes du tableau <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted)">(une ligne par rangée, cellules séparées par |)</span></label>
          <div id="vs-tab-rows-${id}">
            ${rows.map((r,i) => _renderTableRow(id, i, r)).join('')}
          </div>
          <button class="add-btn" style="margin-top:0.5rem;width:auto" onclick="addTableRow(${id})">+ Ajouter une ligne</button>
        </div>`;

    case 'citation':
      return `
        <div class="field">
          <label>Citation / texte mis en avant</label>
          <textarea id="vs-cit-texte-${id}" style="min-height:80px"
            placeholder="Texte de la citation ou de la mise en avant…">${escHtml(data.texte||'')}</textarea>
        </div>
        <div class="form-row">
          <div class="field">
            <label>Auteur / source <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted)">(optionnel)</span></label>
            <input type="text" id="vs-cit-auteur-${id}" value="${escHtml(data.auteur||'')}" placeholder="GitHub Blog, 2024">
          </div>
          <div class="field">
            <label>Style visuel</label>
            <select id="vs-cit-style-${id}">
              <option value="accent"   ${(data.style||'accent')==='accent'  ?'selected':''}>✨ Accent (bleu)</option>
              <option value="accent2"  ${data.style==='accent2' ?'selected':''}>💜 Violet</option>
              <option value="warning"  ${data.style==='warning' ?'selected':''}>⚠️ Avertissement</option>
              <option value="success"  ${data.style==='success' ?'selected':''}>✅ Succès</option>
            </select>
          </div>
        </div>`;

    case 'chiffres':
      const chiffres = data.chiffres || [{ val: '', label: '', sub: '' }];
      return `
        <div class="field">
          <label>Chiffres clés</label>
          <div id="vs-chiffres-${id}">
            ${chiffres.map((c,i) => _renderChiffreRow(id, i, c)).join('')}
          </div>
          <button class="add-btn" style="margin-top:0.5rem;width:auto" onclick="addChiffre(${id})">+ Ajouter un chiffre</button>
        </div>`;

    case 'timeline':
      const events = data.events || [{ date: '', titre: '', desc: '' }];
      return `
        <div class="field">
          <label>Événements / étapes</label>
          <div id="vs-timeline-${id}">
            ${events.map((ev,i) => _renderTimelineEvent(id, i, ev)).join('')}
          </div>
          <button class="add-btn" style="margin-top:0.5rem;width:auto" onclick="addTimelineEvent(${id})">+ Ajouter un événement</button>
        </div>`;

    case 'liens':
      const liens = data.liens || [{ url: '', label: '', desc: '' }];
      return `
        <div class="field">
          <label>Liens & ressources</label>
          <div id="vs-liens-${id}">
            ${liens.map((l,i) => _renderLienRow(id, i, l)).join('')}
          </div>
          <button class="add-btn" style="margin-top:0.5rem;width:auto" onclick="addLien(${id})">+ Ajouter un lien</button>
        </div>`;


    case 'code': {
      const LANGS = ['html','css','javascript','php','sql','python','bash','json','typescript','jsx','xml','plaintext'];
      const langOpts = LANGS.map(l => `<option value="${l}" ${(data.lang||'javascript')===l?'selected':''}>${l}</option>`).join('');
      return `
        <div class="form-row">
          <div class="field" style="max-width:200px">
            <label>Langage</label>
            <select id="vs-code-lang-${id}">${langOpts}</select>
          </div>
          <div class="field" style="max-width:200px">
            <label>Nom du fichier <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted)">(optionnel)</span></label>
            <input type="text" id="vs-code-file-${id}" value="${escHtml(data.filename||'')}" placeholder="index.js, style.css…">
          </div>
          <div class="field" style="max-width:200px">
            <label>Afficher les numéros de ligne</label>
            <select id="vs-code-lines-${id}">
              <option value="1" ${(data.lines||'1')==='1'?'selected':''}>✅ Oui</option>
              <option value="0" ${data.lines==='0'?'selected':''}>🚫 Non</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label>Code source
            <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400;margin-left:0.5rem" id="vs-code-chars-${id}">${(data.code||'').length} car.</span>
          </label>
          <textarea id="vs-code-${id}"
            style="min-height:220px;font-family:var(--mono);font-size:0.78rem;line-height:1.6;tab-size:2;white-space:pre;overflow-x:auto;background:var(--surface2);color:var(--text)"
            placeholder="Collez votre code ici…"
            spellcheck="false"
            oninput="document.getElementById('vs-code-chars-${id}').textContent=this.value.length+' car.'"
            onkeydown="handleCodeTab(event)"
          >${escHtml(data.code||'')}</textarea>
          <div style="font-family:var(--mono);font-size:0.65rem;color:var(--muted);margin-top:0.3rem">
            💡 Tab insère une indentation. Le code sera affiché avec coloration syntaxique sur la page.
          </div>
        </div>`;
    }

    case 'html': {
      const htmlVal = data.html || '';
      return `
        <div class="field">
          <label>Contenu HTML
            <span style="font-family:var(--mono);font-size:0.6rem;color:var(--muted);font-weight:400;margin-left:0.5rem" id="vs-html-chars-${id}">${htmlVal.length} car.</span>
          </label>
          <textarea id="vs-html-${id}"
            style="min-height:220px;font-family:var(--mono);font-size:0.8rem;line-height:1.6;tab-size:2;white-space:pre;overflow-x:auto;background:var(--surface2);color:var(--text)"
            placeholder='<div class="ma-section">\n  <p>Contenu HTML libre</p>\n  <!-- iframe, tableau, etc. -->\n</div>'
            spellcheck="false"
            oninput="document.getElementById('vs-html-chars-${id}').textContent=this.value.length+' car.'"
            onkeydown="handleCodeTab(event)"
          >${escHtml(htmlVal)}</textarea>
          <span class="hint" style="font-family:var(--mono);font-size:0.68rem;color:rgba(255,165,0,0.75);display:block;margin-top:0.4rem">⚠️ HTML brut — assurez-vous que le code est sûr.</span>
        </div>`;
    }

    default: return '';
  }
}

/* ── Sous-éditeurs : rows répétables ── */
function _renderListItem(id, i, val) {
  return `<div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:0.4rem" id="vs-li-${id}-${i}">
    <input type="text" value="${escHtml(val)}" placeholder="Élément ${i+1}…"
      style="flex:1" id="vs-li-input-${id}-${i}">
    <button class="btn-icon" style="color:var(--red);flex-shrink:0" onclick="removeListItem(${id},${i})">✕</button>
  </div>`;
}
function addListItem(id) {
  const container = document.getElementById(`vs-liste-items-${id}`);
  const i = container.children.length;
  container.insertAdjacentHTML('beforeend', _renderListItem(id, i, ''));
  container.lastElementChild.querySelector('input')?.focus();
}
function removeListItem(id, i) {
  document.getElementById(`vs-li-${id}-${i}`)?.remove();
}

function _renderTableRow(id, i, cells) {
  const cellsVal = Array.isArray(cells) ? cells.join(' | ') : cells;
  return `<div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:0.4rem" id="vs-tr-${id}-${i}">
    <input type="text" value="${escHtml(cellsVal)}" placeholder="Cellule 1 | Cellule 2 | Cellule 3"
      style="flex:1;font-family:var(--mono);font-size:0.75rem" id="vs-tr-input-${id}-${i}">
    <button class="btn-icon" style="color:var(--red);flex-shrink:0" onclick="removeTableRow(${id},${i})">✕</button>
  </div>`;
}
function addTableRow(id) {
  const container = document.getElementById(`vs-tab-rows-${id}`);
  const i = container.children.length;
  container.insertAdjacentHTML('beforeend', _renderTableRow(id, i, ''));
  container.lastElementChild.querySelector('input')?.focus();
}
function removeTableRow(id, i) {
  document.getElementById(`vs-tr-${id}-${i}`)?.remove();
}

function _renderChiffreRow(id, i, c) {
  return `<div style="display:grid;grid-template-columns:1fr 2fr 1fr auto;gap:0.5rem;align-items:center;margin-bottom:0.5rem" id="vs-chf-${id}-${i}">
    <input type="text" value="${escHtml(c.val||'')}"   placeholder="55 %" id="vs-chf-val-${id}-${i}" style="font-weight:700;text-align:center">
    <input type="text" value="${escHtml(c.label||'')}" placeholder="Gain de productivité" id="vs-chf-lbl-${id}-${i}">
    <input type="text" value="${escHtml(c.sub||'')}"   placeholder="Source (optionnel)" id="vs-chf-sub-${id}-${i}" style="font-size:0.7rem">
    <button class="btn-icon" style="color:var(--red)" onclick="removeChiffre(${id},${i})">✕</button>
  </div>`;
}
function addChiffre(id) {
  const container = document.getElementById(`vs-chiffres-${id}`);
  const i = container.children.length;
  container.insertAdjacentHTML('beforeend', _renderChiffreRow(id, i, {}));
}
function removeChiffre(id, i) {
  document.getElementById(`vs-chf-${id}-${i}`)?.remove();
}

function _renderTimelineEvent(id, i, ev) {
  return `<div style="display:grid;grid-template-columns:140px 1fr 2fr auto;gap:0.5rem;align-items:center;margin-bottom:0.5rem" id="vs-tl-${id}-${i}">
    <input type="text" value="${escHtml(ev.date||'')}"  placeholder="2024" id="vs-tl-date-${id}-${i}" style="font-family:var(--mono);font-size:0.75rem;text-align:center">
    <input type="text" value="${escHtml(ev.titre||'')}" placeholder="Titre de l'événement" id="vs-tl-titre-${id}-${i}" style="font-weight:600">
    <input type="text" value="${escHtml(ev.desc||'')}"  placeholder="Description courte…" id="vs-tl-desc-${id}-${i}">
    <button class="btn-icon" style="color:var(--red)" onclick="removeTimelineEvent(${id},${i})">✕</button>
  </div>`;
}
function addTimelineEvent(id) {
  const container = document.getElementById(`vs-timeline-${id}`);
  const i = container.children.length;
  container.insertAdjacentHTML('beforeend', _renderTimelineEvent(id, i, {}));
}
function removeTimelineEvent(id, i) {
  document.getElementById(`vs-tl-${id}-${i}`)?.remove();
}

function _renderLienRow(id, i, l) {
  return `<div style="display:grid;grid-template-columns:2fr 1fr 2fr auto;gap:0.5rem;align-items:center;margin-bottom:0.5rem" id="vs-ln-${id}-${i}">
    <input type="url" value="${escHtml(l.url||'')}"   placeholder="https://…" id="vs-ln-url-${id}-${i}">
    <input type="text" value="${escHtml(l.label||'')}" placeholder="Nom du lien" id="vs-ln-lbl-${id}-${i}" style="font-weight:600">
    <input type="text" value="${escHtml(l.desc||'')}"  placeholder="Description courte…" id="vs-ln-desc-${id}-${i}">
    <button class="btn-icon" style="color:var(--red)" onclick="removeLien(${id},${i})">✕</button>
  </div>`;
}
function addLien(id) {
  const container = document.getElementById(`vs-liens-${id}`);
  const i = container.children.length;
  container.insertAdjacentHTML('beforeend', _renderLienRow(id, i, {}));
}
function removeLien(id, i) {
  document.getElementById(`vs-ln-${id}-${i}`)?.remove();
}

/* ── Changement de type → rechargement éditeur ── */
function onSectionTypeChange(id, sel) {
  const newType = sel.value;
  // Màj badge
  const badge = document.getElementById(`vs-type-badge-${id}`);
  if (badge) badge.textContent = SECTION_TYPES.find(t => t.val === newType)?.label || newType;
  // Rechargement éditeur avec contenu vide pour le nouveau type
  const editor = document.getElementById(`vs-content-editor-${id}`);
  if (editor) editor.innerHTML = _renderContentEditor(id, newType, {});
}

/* ── Collecte du contenu JSON selon le type ── */
function _collectContent(id, type) {
  switch(type) {
    case 'texte':
      return { texte: document.getElementById(`vs-texte-${id}`)?.value || '' };

    case 'liste': {
      const style = document.getElementById(`vs-liste-style-${id}`)?.value || 'bullet';
      const container = document.getElementById(`vs-liste-items-${id}`);
      const items = [];
      if (container) {
        container.querySelectorAll('input[type="text"]').forEach(inp => {
          if (inp.value.trim()) items.push(inp.value.trim());
        });
      }
      return { style, items };
    }

    case 'tableau': {
      const colsRaw = document.getElementById(`vs-tab-cols-${id}`)?.value || '';
      const colonnes = colsRaw.split('|').map(c => c.trim()).filter(Boolean);
      const container = document.getElementById(`vs-tab-rows-${id}`);
      const lignes = [];
      if (container) {
        container.querySelectorAll('input[type="text"]').forEach(inp => {
          const cells = inp.value.split('|').map(c => c.trim());
          if (cells.some(c => c)) lignes.push(cells);
        });
      }
      return { colonnes, lignes };
    }

    case 'citation':
      return {
        texte:  document.getElementById(`vs-cit-texte-${id}`)?.value  || '',
        auteur: document.getElementById(`vs-cit-auteur-${id}`)?.value || '',
        style:  document.getElementById(`vs-cit-style-${id}`)?.value  || 'accent',
      };

    case 'chiffres': {
      const container = document.getElementById(`vs-chiffres-${id}`);
      const chiffres = [];
      if (container) {
        let i = 0;
        while (document.getElementById(`vs-chf-val-${id}-${i}`)) {
          chiffres.push({
            val:   document.getElementById(`vs-chf-val-${id}-${i}`)?.value || '',
            label: document.getElementById(`vs-chf-lbl-${id}-${i}`)?.value || '',
            sub:   document.getElementById(`vs-chf-sub-${id}-${i}`)?.value || '',
          });
          i++;
        }
      }
      return { chiffres };
    }

    case 'timeline': {
      const container = document.getElementById(`vs-timeline-${id}`);
      const events = [];
      if (container) {
        let i = 0;
        while (document.getElementById(`vs-tl-date-${id}-${i}`)) {
          events.push({
            date:  document.getElementById(`vs-tl-date-${id}-${i}`)?.value  || '',
            titre: document.getElementById(`vs-tl-titre-${id}-${i}`)?.value || '',
            desc:  document.getElementById(`vs-tl-desc-${id}-${i}`)?.value  || '',
          });
          i++;
        }
      }
      return { events };
    }

    case 'liens': {
      const container = document.getElementById(`vs-liens-${id}`);
      const liens = [];
      if (container) {
        let i = 0;
        while (document.getElementById(`vs-ln-url-${id}-${i}`)) {
          liens.push({
            url:   document.getElementById(`vs-ln-url-${id}-${i}`)?.value  || '',
            label: document.getElementById(`vs-ln-lbl-${id}-${i}`)?.value  || '',
            desc:  document.getElementById(`vs-ln-desc-${id}-${i}`)?.value || '',
          });
          i++;
        }
      }
      return { liens };
    }

    case 'code':
      return {
        lang:     document.getElementById(`vs-code-lang-${id}`)?.value  || 'javascript',
        filename: document.getElementById(`vs-code-file-${id}`)?.value  || '',
        lines:    document.getElementById(`vs-code-lines-${id}`)?.value || '1',
        code:     document.getElementById(`vs-code-${id}`)?.value       || '',
      };

    case 'html':
      return {
        html: document.getElementById(`vs-html-${id}`)?.value || '',
      };

    default: return {};
  }
}

/* ── CRUD Sections ── */
async function addVeilleSection() {
  const r = await VeilleSections.create({ titre: 'Nouvelle section', type: 'texte', position: 'apres_intro', visible: 1, contenu: '{}' });
  const newItem = { id: r.id, titre: 'Nouvelle section', type: 'texte', position: 'apres_intro', visible: 1, contenu: '{}', ordre: 0, icone: '' };
  _sectionsData.push(newItem);
  await _renderSectionsTab();
  const el = document.querySelector(`#list-sections [data-id="${r.id}"]`);
  if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); setTimeout(() => el.querySelector('input[data-key="titre"]')?.select(), 300); }
  toast('Section créée !');
}

async function saveVeilleSection(id, btn) {
  const entry = btn.closest('.entry');
  const baseData = collectFields(entry);
  const type = baseData.type || 'texte';
  const contentObj = _collectContent(id, type);
  baseData.contenu = JSON.stringify(contentObj);

  await VeilleSections.update(id, baseData);
  const idx = _sectionsData.findIndex(s => +s.id === +id);
  if (idx !== -1) Object.assign(_sectionsData[idx], baseData);

  // Recharger la preview de structure
  const byPos = {};
  SECTION_POSITIONS.forEach(p => byPos[p.val] = _sectionsData.filter(s => s.position === p.val).sort((a,b) => (a.ordre||0)-(b.ordre||0)));
  const preview = document.getElementById('vl-structure-preview');
  if (preview) preview.innerHTML = _renderStructurePreview(byPos);

  toast('Section sauvegardée ✓');
}

async function toggleSectionVisible(id, btn) {
  const idx = _sectionsData.findIndex(s => +s.id === +id);
  if (idx === -1) return;
  const newVis = +_sectionsData[idx].visible === 0 ? 1 : 0;
  await VeilleSections.update(id, { visible: newVis });
  _sectionsData[idx].visible = newVis;
  await _renderSectionsTab();
  toast(newVis ? '✅ Section visible' : '🚫 Section masquée');
}

async function duplicateSection(id) {
  const src = _sectionsData.find(s => +s.id === +id);
  if (!src) return;
  const r = await VeilleSections.create({ ...src, titre: `${src.titre} (copie)`, visible: 0 });
  _sectionsData.push({ ...src, id: r.id, titre: `${src.titre} (copie)`, visible: 0 });
  await _renderSectionsTab();
  toast('Section dupliquée');
}

async function deleteVeilleSection(id, btn) {
  if (!confirm('Supprimer cette section définitivement ?')) return;
  await VeilleSections.remove(id);
  _sectionsData = _sectionsData.filter(s => +s.id !== +id);
  btn.closest('.entry').remove();
  if (!document.querySelector('#list-sections .entry')) _renderSectionsList();
  // Recharger preview
  const byPos = {};
  SECTION_POSITIONS.forEach(p => byPos[p.val] = _sectionsData.filter(s => s.position === p.val));
  const preview = document.getElementById('vl-structure-preview');
  if (preview) preview.innerHTML = _renderStructurePreview(byPos);
  toast('Section supprimée');
}

/* ── Gestion de Tab dans les textareas de code ── */
function handleCodeTab(e) {
  if (e.key !== 'Tab') return;
  e.preventDefault();
  const ta = e.target;
  const start = ta.selectionStart;
  const end   = ta.selectionEnd;
  ta.value = ta.value.slice(0, start) + '  ' + ta.value.slice(end);
  ta.selectionStart = ta.selectionEnd = start + 2;
}
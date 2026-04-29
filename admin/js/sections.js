

async function loadSections() {
  const [ordre, custom] = await Promise.all([
    apiRequest('sections-ordre'),
    apiRequest('sections-custom'),
  ]);

  // Enrichir les sections avec les données custom
  _secData = ordre.map(s => ({
    ...s,
    customData: custom.find(c => c.slug === s.slug) || null,
  }));

  renderSectionsList();
}

async function saveSections() {
  const payload = _secData.map((s, i) => ({
    slug:    s.slug,
    ordre:   i + 1,
    visible: s.visible,
  }));
  await apiRequest('sections-ordre', 'PUT', { sections: payload });
}

// ── Rendu de la liste ─────────────────────────────────────────

function renderSectionsList() {
  const container = document.getElementById('sections-list');
  container.innerHTML = '';

  _secData.forEach((section, index) => {
    const item = document.createElement('div');
    item.className   = 'section-item' + (section.visible ? '' : ' hidden-section');
    item.draggable   = true;
    item.dataset.index = index;

    item.innerHTML = `
      <div class="section-item-drag" title="Glisser pour réordonner">⠿</div>

      <div class="section-item-info">
        <span class="section-item-num">${String(index + 1).padStart(2, '0')}</span>
        <span class="section-item-label">${escHtml(section.label)}</span>
        ${section.fixe ? '<span class="section-item-badge">native</span>' : '<span class="section-item-badge custom">custom</span>'}
      </div>

      <div class="section-item-actions">
        <!-- Toggle visible -->
        <label class="toggle" title="${section.visible ? 'Masquer' : 'Afficher'}">
          <input type="checkbox" ${section.visible ? 'checked' : ''}
            onchange="toggleSectionVisible(${index}, this.checked)">
          <div class="toggle-track"></div>
          <div class="toggle-thumb"></div>
        </label>

        <!-- Éditer (sections custom uniquement) -->
        ${!section.fixe ? `
          <button class="btn-icon save" onclick="editCustomSection(${index})" title="Éditer le contenu">✏️</button>
          <button class="btn-icon" onclick="deleteCustomSection(${index})" title="Supprimer">✕</button>
        ` : ''}
      </div>
    `;

    // Drag & drop events
    item.addEventListener('dragstart', onDragStart);
    item.addEventListener('dragover',  onDragOver);
    item.addEventListener('dragleave', onDragLeave);
    item.addEventListener('drop',      onDrop);
    item.addEventListener('dragend',   onDragEnd);

    container.appendChild(item);
  });
}

// ── Drag & Drop ───────────────────────────────────────────────

function onDragStart(e) {
  _secDragSrc = this;
  this.classList.add('dragging');
  e.dataTransfer.effectAllowed = 'move';
  e.dataTransfer.setData('text/plain', this.dataset.index);
}

function onDragOver(e) {
  e.preventDefault();
  e.dataTransfer.dropEffect = 'move';
  this.classList.add('drag-over');
}

function onDragLeave() {
  this.classList.remove('drag-over');
}

function onDrop(e) {
  e.preventDefault();
  this.classList.remove('drag-over');
  if (_secDragSrc === this) return;

  const fromIndex = parseInt(_secDragSrc.dataset.index);
  const toIndex   = parseInt(this.dataset.index);

  // Réordonner _secData
  const moved = _secData.splice(fromIndex, 1)[0];
  _secData.splice(toIndex, 0, moved);

  renderSectionsList();
}

function onDragEnd() {
  document.querySelectorAll('.section-item').forEach(el => {
    el.classList.remove('dragging', 'drag-over');
  });
  _secDragSrc = null;
}

// ── Toggle visibilité ─────────────────────────────────────────

function toggleSectionVisible(index, visible) {
  _secData[index].visible = visible ? 1 : 0;
  const item = document.querySelectorAll('.section-item')[index];
  if (item) item.classList.toggle('hidden-section', !visible);
}

// ── Sections custom ───────────────────────────────────────────

async function addCustomSection() {
  const result = await apiRequest('sections-custom', 'POST', {
    titre:        'Nouvelle section',
    type_contenu: 'texte',
    contenu:      '',
  });

  toast('Section créée !');
  // Recharger pour avoir le bon état
  loadedPanels.delete('sections');
  await loadSections();
  // Ouvrir l'éditeur directement
  const newSection = _secData.find(s => s.slug === result.slug);
  if (newSection) {
    const idx = _secData.indexOf(newSection);
    editCustomSection(idx);
  }
}

function editCustomSection(index) {
  const section = _secData[index];
  if (!section || section.fixe) return;

  const modal = document.getElementById('custom-section-modal');
  const cd    = section.customData;

  document.getElementById('cse-id').value    = cd?.id ?? '';
  document.getElementById('cse-titre').value = section.label;
  document.getElementById('cse-num').value   = cd?.numero ?? '';
  document.getElementById('cse-type').value  = cd?.type_contenu ?? 'texte';
  document.getElementById('cse-contenu').value = cd?.contenu ?? '';

  updateContentPlaceholder();
  modal.style.display = 'flex';
}

function updateContentPlaceholder() {
  const type    = document.getElementById('cse-type').value;
  const contenu = document.getElementById('cse-contenu');
  const hint    = document.getElementById('cse-hint');

  const placeholders = {
    texte:   'Écrivez vos paragraphes ici.\n\nSéparez-les par une ligne vide.',
    liste:   '- Premier point\n- Deuxième point\n- Troisième point',
    tableau: 'En-tête 1 | En-tête 2 | En-tête 3\nValeur A  | Valeur B  | Valeur C\nValeur D  | Valeur E  | Valeur F',
    html:    '<div class="ma-section">\n  <p>Contenu HTML libre</p>\n  <!-- Embed iframe, etc. -->\n</div>',
  };

  const hints = {
    texte:   'Paragraphes séparés par une ligne vide.',
    liste:   'Une ligne = un élément. Commencez chaque ligne par "- ".',
    tableau: 'Colonnes séparées par " | ". Première ligne = en-têtes.',
    html:    '⚠️ HTML brut — assurez-vous que le code est sûr.',
  };

  contenu.placeholder = placeholders[type] ?? '';
  if (hint) hint.textContent = hints[type] ?? '';
}

async function saveCustomSection() {
  const id     = document.getElementById('cse-id').value;
  const body   = {
    titre:        document.getElementById('cse-titre').value,
    numero:       document.getElementById('cse-num').value,
    type_contenu: document.getElementById('cse-type').value,
    contenu:      document.getElementById('cse-contenu').value,
  };

  if (!id) { toast('Erreur : ID manquant', true); return; }

  await apiRequest('sections-custom', 'PUT', body, parseInt(id));

  // Mettre à jour localement
  _secData = _secData.map(s => {
    if (s.customData?.id === parseInt(id)) {
      return { ...s, label: body.titre, customData: { ...s.customData, ...body } };
    }
    return s;
  });

  renderSectionsList();
  closeCustomModal();
  toast('Section sauvegardée !');
}

async function deleteCustomSection(index) {
  const section = _secData[index];
  if (!section || section.fixe) return;
  if (!confirm(`Supprimer la section "${section.label}" ?`)) return;

  const id = section.customData?.id;
  if (id) await apiRequest('sections-custom', 'DELETE', null, id);

  _secData.splice(index, 1);
  renderSectionsList();
  toast('Section supprimée');
}

function closeCustomModal() {
  document.getElementById('custom-section-modal').style.display = 'none';
}
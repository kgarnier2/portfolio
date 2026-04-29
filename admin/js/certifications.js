async function loadCertifications() {
  const list = document.getElementById('list-certifications');
  list.innerHTML = loaderHtml();
  const data = await Certifications.getAll();
  list.innerHTML = '';
  if (!data.length) { list.innerHTML = emptyHtml(); return; }
  data.forEach(item => list.appendChild(renderCert(item)));

  // Charger nb_certifs_max depuis le thème
  try {
    const th = await fetch('/api/index.php?resource=theme').then(r => r.json());
    const nb = parseInt(th.nb_certifs_max ?? 0, 10);
    const inp = document.getElementById('nb-certifs-max');
    if (inp) inp.value = nb;
  } catch(e) {}
}

async function addCert() {
  const r = await Certifications.create({ emoji: '🎓', nom: 'Nouvelle certification', media_type: 'none' });
  const list = document.getElementById('list-certifications');
  if (list.querySelector('.loader')) list.innerHTML = '';
  list.prepend(renderCert({ id: r.id, emoji: '🎓', nom: 'Nouvelle certification', media_type: 'none' }));
  toast('Créée !');
}

async function saveCert(id, btn) {
  const entry = btn.closest('.cert-entry');
  const data  = collectFields(entry);
  // media_type vient du select, media_url du champ texte
  data.media_type = entry.querySelector('.cert-media-type')?.value ?? 'none';
  data.media_url  = entry.querySelector('.cert-media-url')?.value  ?? '';
  await Certifications.update(id, data);
  updateCertMediaUI(entry);
  toast('Sauvegardé !');
}

async function deleteCert(id, btn) {
  if (!confirm('Supprimer ?')) return;
  await Certifications.remove(id);
  btn.closest('.cert-entry').remove();
  toast('Supprimé');
}

async function saveNbCertifs() {
  const nb = parseInt(document.getElementById('nb-certifs-max')?.value ?? '0', 10);
  await fetch('/api/index.php?resource=theme', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.CSRF_TOKEN ?? '' },
    body: JSON.stringify({ nb_certifs_max: nb })
  });
  toast(nb > 0 ? `Limité à ${nb} certification(s)` : 'Toutes les certifications affichées');
}

async function uploadCertMedia(id, input, entry) {
  if (!input.files.length) return;
  const fd = new FormData();
  fd.append('file', input.files[0]);
  fd.append('csrf_token', window.CSRF_TOKEN ?? '');
  try {
    const res  = await fetch('/api/index.php?resource=upload-certif-media', {
      method: 'POST',
      headers: { 'X-CSRF-Token': window.CSRF_TOKEN ?? '' },
      body: fd
    });
    const data = await res.json();
    if (data.ok) {
      const typeSelect = entry.querySelector('.cert-media-type');
      const urlInput   = entry.querySelector('.cert-media-url');
      if (typeSelect) typeSelect.value = data.type; // 'image' ou 'pdf'
      if (urlInput)   urlInput.value   = data.path;
      updateCertMediaUI(entry);
      toast('Fichier uploadé !');
    } else {
      toast(data.error ?? 'Erreur upload', true);
    }
  } catch(e) { toast('Erreur upload', true); }
}

function updateCertMediaUI(entry) {
  const mtype   = entry.querySelector('.cert-media-type')?.value  ?? 'none';
  const murl    = entry.querySelector('.cert-media-url')?.value   ?? '';
  const preview = entry.querySelector('.cert-media-preview');
  if (!preview) return;
  preview.innerHTML = '';
  if (mtype === 'image' && murl) {
    const img = document.createElement('img');
    img.src   = murl; img.style.cssText = 'max-height:80px;border:1px solid var(--border);margin-top:0.4rem';
    preview.appendChild(img);
  } else if ((mtype === 'pdf' || mtype === 'lien') && murl) {
    const a  = document.createElement('a');
    a.href   = murl; a.target = '_blank';
    a.style.cssText = 'font-size:0.7rem;color:var(--accent)';
    a.textContent = mtype === 'pdf' ? '📄 Voir le PDF' : '🔗 Ouvrir le lien';
    preview.appendChild(a);
  }
}

function renderCert(d) {
  const div = document.createElement('div');
  div.className   = 'cert-entry';
  div.dataset.id  = d.id;
  const mtype = d.media_type ?? 'none';
  const murl  = escHtml(d.media_url ?? '');

  div.innerHTML = `
    <input type="text" data-key="emoji" value="${escHtml(d.emoji ?? '🎓')}" style="text-align:center;font-size:1.2rem;padding:0.3rem" maxlength="4">
    <div style="display:flex;flex-direction:column;gap:0.4rem;flex:1">
      <input type="text" data-key="nom"       value="${escHtml(d.nom ?? '')}"       placeholder="Nom de la certification">
      <input type="text" data-key="organisme" value="${escHtml(d.organisme ?? '')}" placeholder="Organisme émetteur">
      <input type="text" data-key="detail"    value="${escHtml(d.detail ?? '')}"    placeholder="Score / Date">

      <div style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;margin-top:0.3rem">
        <select class="cert-media-type" onchange="updateCertMediaUI(this.closest('.cert-entry'))" style="font-size:0.72rem">
          <option value="none"  ${mtype==='none' ?'selected':''}>Aucun média</option>
          <option value="image" ${mtype==='image'?'selected':''}>🖼 Image</option>
          <option value="pdf"   ${mtype==='pdf'  ?'selected':''}>📄 PDF</option>
          <option value="lien"  ${mtype==='lien' ?'selected':''}>🔗 Lien externe</option>
        </select>
        <label class="add-btn" style="cursor:pointer;font-size:0.68rem">
          ⬆ Fichier
          <input type="file" accept="image/*,.pdf" style="display:none"
            onchange="uploadCertMedia(${d.id}, this, this.closest('.cert-entry'))">
        </label>
      </div>
      <input type="url" class="cert-media-url" value="${murl}" placeholder="URL image / PDF / lien (ou uploader ci-dessus)" style="font-size:0.72rem">
      <div class="cert-media-preview"></div>
    </div>
    <div style="display:flex;flex-direction:column;gap:0.4rem">
      <button class="btn-icon save" style="width:100%;justify-content:center;font-size:0.7rem;height:auto;padding:0.4rem" onclick="saveCert(${d.id},this)">💾</button>
      <button class="btn-icon" onclick="deleteCert(${d.id},this)">✕</button>
    </div>`;

  // Afficher le preview si déjà rempli
  setTimeout(() => updateCertMediaUI(div), 0);
  return div;
}

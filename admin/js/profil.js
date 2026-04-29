const PROFIL_FIELDS = ['prenom','nom','option_bts','naissance','lycee','ville','dispo','accroche','bio',
                       'stat_annees','stat_projets','stat_stages','cv_url'];

async function loadProfil() {
  const d = await Profil.get();
  PROFIL_FIELDS.forEach(k => setVal('f-' + k, d[k]));

  if (d.photo) {
    document.getElementById('photo-img').src = d.photo;
    document.getElementById('photo-current').style.display = 'block';
  }

  // Aperçu CV si déjà défini
  if (d.cv_url) _showCvPreview(d.cv_url);

  // show_photo toggle — lu depuis le thème
  try {
    const th = await fetch('/api/index.php?resource=theme').then(r => r.json());
    const toggle = document.getElementById('t-show_photo');
    if (toggle) toggle.checked = (th.show_photo ?? 1) != 0;
    toggle?.addEventListener('change', () => saveShowPhoto(toggle.checked));
  } catch(e) {}

  updateHeroPreview();
  ['f-prenom','f-nom','f-option_bts','f-accroche'].forEach(id =>
    document.getElementById(id)?.addEventListener('input', updateHeroPreview)
  );
}

function _showCvPreview(path) {
  const block = document.getElementById('cv-current');
  const link  = document.getElementById('cv-link');
  if (!block || !link) return;
  block.style.display = 'flex';
  link.href        = path;
  link.textContent = path.split('/').pop() || path;
}

async function uploadCV() {
  const input = document.getElementById('cv-input');
  if (!input.files.length) return;
  const fd = new FormData();
  fd.append('cv', input.files[0]);
  try {
    const res  = await fetch('/api/index.php?resource=upload-cv', {
      method: 'POST',
      headers: { 'X-CSRF-Token': window.CSRF_TOKEN ?? '' },
      body: fd
    });
    const data = await res.json();
    if (data.ok) {
      document.getElementById('f-cv_url').value = data.path;
      _showCvPreview(data.path);
      toast('CV uploadé !');
    } else {
      toast(data.error ?? 'Erreur upload', true);
    }
  } catch(e) { toast('Erreur upload', true); }
  input.value = '';
}

async function removeCv() {
  if (!confirm('Supprimer le lien CV ?')) return;
  document.getElementById('f-cv_url').value = '';
  const block = document.getElementById('cv-current');
  if (block) block.style.display = 'none';
  await Profil.update({ cv_url: '' });
  toast('CV supprimé');
}

async function saveShowPhoto(val) {
  await fetch('/api/index.php?resource=theme', {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.CSRF_TOKEN ?? '' },
    body: JSON.stringify({ show_photo: val ? 1 : 0 })
  });
  toast(val ? 'Photo affichée' : 'Photo masquée');
}

async function saveProfil() {
  const b = {};
  PROFIL_FIELDS.forEach(k => {
    const e = document.getElementById('f-' + k);
    if (e) b[k] = e.value;
  });
  await Profil.update(b);
}

function updateHeroPreview() {
  document.getElementById('prev-prenom').textContent = (document.getElementById('f-prenom')?.value || 'PRÉNOM').toUpperCase();
  document.getElementById('prev-nom').textContent    = (document.getElementById('f-nom')?.value    || 'NOM').toUpperCase();
  document.getElementById('prev-opt').textContent    = 'BTS SIO — ' + (document.getElementById('f-option_bts')?.value || 'SLAM');
  document.getElementById('prev-accroche').textContent = (document.getElementById('f-accroche')?.value || '').substring(0, 100);
}

async function uploadPhoto() {
  const input = document.getElementById('photo-input');
  if (!input.files.length) return;
  const fd = new FormData();
  fd.append('photo', input.files[0]);
  try {
    const res  = await fetch('/api/index.php?resource=upload-photo', {
      method: 'POST', headers: { 'X-CSRF-Token': window.CSRF_TOKEN ?? '' }, body: fd
    });
    const data = await res.json();
    if (data.ok) {
      document.getElementById('photo-img').src = data.path + '?t=' + Date.now();
      document.getElementById('photo-current').style.display = 'block';
      toast('Photo mise à jour !');
    } else toast(data.error, true);
  } catch(e) { toast('Erreur upload', true); }
}

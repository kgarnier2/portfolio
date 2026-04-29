<?php
/**
 * admin/index.php
 * Shell HTML du dashboard — les styles et scripts sont dans des fichiers séparés
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$csrf     = csrfToken();
$username = htmlspecialchars($_SESSION['admin_user']);
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin — Portfolio BTS SIO</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;600;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/css/admin.css">
</head>
<body>

<!-- ══════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════ -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-tag">// Admin Panel</div>
    <div class="logo-title">Portfolio BTS SIO</div>
    <div class="logo-sub">Connecté : <?= $username ?></div>
  </div>

  <div class="sidebar-section-label">Contenu</div>

  <div class="nav-item active" data-panel="dashboard"      onclick="nav('dashboard', this)">
    <span class="nav-icon">⊞</span> Tableau de bord
  </div>
  <div class="nav-item" data-panel="profil"               onclick="nav('profil', this)">
    <span class="nav-icon">👤</span> Profil & Hero
  </div>
  <div class="nav-item" data-panel="competences"          onclick="nav('competences', this)">
    <span class="nav-icon">⚡</span> Compétences
  </div>
  <div class="nav-item" data-panel="projets"              onclick="nav('projets', this)">
    <span class="nav-icon">📁</span> Projets
  </div>
  <div class="nav-item" data-panel="stages"               onclick="nav('stages', this)">
    <span class="nav-icon">🏢</span> Stages
  </div>
  <div class="nav-item" data-panel="veille"               onclick="nav('veille', this)">
    <span class="nav-icon">🤖</span> Veille 
  </div>
  <div class="nav-item" data-panel="synthese"             onclick="nav('synthese', this)">
    <span class="nav-icon">📋</span> Synthèse
  </div>
  <div class="nav-item" data-panel="certifications"       onclick="nav('certifications', this)">
    <span class="nav-icon">🎓</span> Certifications
  </div>

  <div class="sidebar-section-label">Mise en page</div>
  <div class="nav-item" data-panel="sections" onclick="nav('sections',this)"><span class="nav-icon">⠿</span> Sections</div>
  <div class="sidebar-section-label">Apparence</div>

  <div class="nav-item" data-panel="theme"                onclick="nav('theme', this)">
    <span class="nav-icon">🎨</span> Thème & Apparence
  </div>
  <div class="nav-item" data-panel="statistiques"         onclick="nav('statistiques', this)">
    <span class="nav-icon">📊</span> Statistiques
  </div>
  <div class="nav-item" data-panel="settings"             onclick="nav('settings', this)">
    <span class="nav-icon">⚙️</span> Paramètres
  </div>

  <div class="sidebar-footer">
    <button class="btn-primary" onclick="saveCurrentPanel()">💾 Sauvegarder</button>
    <a class="btn-ghost danger" href="/admin/logout.php">⏻ Déconnexion</a>
  </div>
</aside>

<!-- ══════════════════════════════════════════
     ZONE PRINCIPALE
══════════════════════════════════════════ -->
<div class="main">

  <!-- Barre supérieure -->
  <header class="topbar">
    <div class="topbar-bc">
      Admin <span>/</span> <span id="bc">Tableau de bord</span>
    </div>
    <div class="topbar-right">
      <div class="status-dot"></div>
      <span class="status-label">BDD connectée</span>
      <a href="/index.php" target="_blank" class="btn-ghost">👁 Aperçu du site →</a>
    </div>
  </header>

  <!-- Contenu scrollable -->
  <main class="content">

    <!-- ── TABLEAU DE BORD ── -->
    <section class="panel active" id="p-dashboard">
      <div class="stats-row">
        <div class="stat-card"><div class="stat-val" id="cnt-projets">—</div><div class="stat-lbl">Projets</div></div>
        <div class="stat-card"><div class="stat-val" id="cnt-stages">—</div><div class="stat-lbl">Stages</div></div>
        <div class="stat-card"><div class="stat-val" id="cnt-veille">—</div><div class="stat-lbl">Articles veille</div></div>
        <div class="stat-card"><div class="stat-val" id="cnt-certs">—</div><div class="stat-lbl">Certifications</div></div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">⚡ Actions rapides</div></div>
        <div class="card-body" style="display:flex;gap:0.8rem;flex-wrap:wrap">
          <button class="add-btn" style="flex:1" onclick="nav('projets'); setTimeout(addProjet, 400)">+ Projet</button>
          <button class="add-btn" style="flex:1" onclick="nav('stages');  setTimeout(addStage, 400)">+ Stage</button>
          <button class="add-btn" style="flex:1" onclick="nav('veille'); setTimeout(()=>switchVeilleTab('sources',document.querySelector('.vl-tab[data-tab=\'sources\']')),400); setTimeout(addVeille,600)">+ Source veille</button>
          <button class="add-btn" style="flex:1" onclick="nav('veille'); setTimeout(()=>switchVeilleTab('editoriale',document.querySelector('.vl-tab[data-tab=\'editoriale\']')),400); setTimeout(addEditorial,600)">+ Analyse édito</button>
          <button class="add-btn" style="flex:1" onclick="nav('certifications'); setTimeout(addCert, 400)">+ Certification</button>
        </div>
      </div>
    </section>

    <!-- ── PROFIL & HERO ── -->
    <section class="panel" id="p-profil">
      <div class="split">
        <div style="display:flex;flex-direction:column;gap:1.5rem">

          <div class="card">
            <div class="card-header"><div class="card-title">👤 Identité</div></div>
            <div class="card-body">
              <div class="form-row">
                <div class="field"><label>Prénom <span class="req">*</span></label><input type="text" id="f-prenom"></div>
                <div class="field"><label>Nom <span class="req">*</span></label><input type="text" id="f-nom"></div>
              </div>
              <div class="form-row">
                <div class="field">
                  <label>Option BTS</label>
                  <select id="f-option_bts">
                    <option value="SLAM">SLAM — Solutions Logicielles</option>
                    <option value="SISR">SISR — Infrastructures & Réseaux</option>
                  </select>
                </div>
                <div class="field"><label>Date de naissance</label><input type="date" id="f-naissance"></div>
              </div>
              <div class="form-row">
                <div class="field"><label>Lycée</label><input type="text" id="f-lycee"></div>
                <div class="field"><label>Ville</label><input type="text" id="f-ville"></div>
              </div>
              <div class="field"><label>Disponibilité (stage / alternance)</label><input type="text" id="f-dispo" placeholder="Disponible dès septembre 2025"></div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">✍️ Textes</div></div>
            <div class="card-body">
              <div class="field"><label>Accroche hero</label><textarea id="f-accroche" style="min-height:90px"></textarea></div>
              <div class="field"><label>Bio complète (section À propos)</label><textarea id="f-bio" style="min-height:120px"></textarea></div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">📊 Statistiques affichées</div></div>
            <div class="card-body">
              <div class="form-row-3">
                <div class="field"><label>Années de formation</label><input type="number" id="f-stat_annees" min="1"></div>
                <div class="field"><label>Projets réalisés</label><input type="number" id="f-stat_projets" min="0"></div>
                <div class="field"><label>Semaines de stage</label><input type="number" id="f-stat_stages" min="0"></div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">📄 Curriculum Vitae</div></div>
            <div class="card-body">
              <div id="cv-current" style="display:none;margin-bottom:1rem;padding:0.8rem;background:var(--surface2);border:1px solid var(--border);display:flex;align-items:center;gap:0.8rem">
                <span style="font-size:1.3rem">📄</span>
                <div style="flex:1;min-width:0">
                  <div style="font-size:0.78rem;font-weight:600">CV uploadé</div>
                  <a id="cv-link" href="#" target="_blank" style="font-family:var(--mono);font-size:0.68rem;color:var(--accent);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block">—</a>
                </div>
                <button class="btn-icon" onclick="removeCv()" title="Supprimer">✕</button>
              </div>
              <div style="display:flex;gap:0.6rem;align-items:center;margin-bottom:0.8rem">
                <label class="add-btn" style="cursor:pointer;flex-shrink:0">
                  ⬆ Uploader un PDF
                  <input type="file" id="cv-input" accept="application/pdf,.pdf" style="display:none" onchange="uploadCV()">
                </label>
                <span style="font-size:0.7rem;color:var(--muted)">Max 10 Mo</span>
              </div>
              <div class="field">
                <label>Ou coller une URL (Drive, Dropbox, lien direct…)</label>
                <input type="url" id="f-cv_url" placeholder="https://…">
              </div>
              <p style="font-size:0.7rem;color:var(--muted);margin-top:0.4rem">Un bouton « Voir mon CV » apparaîtra dans la section À propos.</p>
            </div>
          </div>

        </div>

        <!-- Colonne droite : aperçu + photo -->
        <div style="position:sticky;top:0;display:flex;flex-direction:column;gap:1rem">
          <div class="card">
            <div class="card-header"><div class="card-title">👁 Aperçu hero</div></div>
            <div class="card-body">
              <div style="background:#0a0a0f;padding:1.2rem;border:1px solid var(--border)">
                <div style="font-family:var(--mono);font-size:0.55rem;color:var(--accent);margin-bottom:0.4rem" id="prev-opt">BTS SIO — SLAM</div>
                <div style="font-size:1.4rem;font-weight:800;line-height:1;margin-bottom:0.6rem">
                  <span id="prev-prenom">JEAN</span><br>
                  <span id="prev-nom" style="color:transparent;-webkit-text-stroke:1px var(--accent)">DUPONT</span>
                </div>
                <div id="prev-accroche" style="font-family:var(--mono);font-size:0.62rem;color:var(--muted);line-height:1.6"></div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">📸 Photo de profil</div></div>
            <div class="card-body">
              <div class="toggle-row" style="margin-bottom:1rem">
                <div><div class="toggle-lbl">Afficher la photo</div><div class="toggle-sub">Masquer pour une mise en page pleine largeur</div></div>
                <label class="toggle"><input type="checkbox" id="t-show_photo" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
              <div id="photo-current" style="margin-bottom:1rem;display:none">
                <img id="photo-img" style="width:100%;max-height:180px;object-fit:cover;border:1px solid var(--border)">
              </div>
              <div class="photo-upload" onclick="document.getElementById('photo-input').click()">
                📷<span>Cliquer pour uploader</span>
                <span style="font-size:0.6rem">JPG, PNG, WebP — max 2 Mo</span>
              </div>
              <input type="file" id="photo-input" name="photo" accept="image/*"
                style="display:none" onchange="uploadPhoto()">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── COMPÉTENCES ── -->
    <section class="panel" id="p-competences">
      <div class="card">
        <div class="card-header"><div class="card-title">⚡ Compétences techniques</div></div>
        <div class="card-body">
          <div class="inner-tabs">
            <div class="inner-tab active" onclick="innerTab('tab-slam', this)">SLAM / Dev</div>
            <div class="inner-tab"        onclick="innerTab('tab-sisr', this)">SISR / Réseaux</div>
            <div class="inner-tab"        onclick="innerTab('tab-transverse', this)">Transverses</div>
          </div>
          <div class="inner-panel active" id="tab-slam">
            <div id="list-slam"></div>
            <button class="add-btn" onclick="addSkillRow('slam')">+ Ajouter une compétence</button>
          </div>
          <div class="inner-panel" id="tab-sisr">
            <div id="list-sisr"></div>
            <button class="add-btn" onclick="addSkillRow('sisr')">+ Ajouter une compétence</button>
          </div>
          <div class="inner-panel" id="tab-transverse">
            <div id="list-transverse"></div>
            <button class="add-btn" onclick="addSkillRow('transverse')">+ Ajouter une compétence</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ── PROJETS ── -->
    <section class="panel" id="p-projets">
      <div class="card">
        <div class="card-header">
          <div class="card-title">📁 Projets</div>
          <button class="add-btn solid" onclick="addProjet()">+ Nouveau projet</button>
        </div>
        <div class="card-body"><div id="list-projets"></div></div>
      </div>
    </section>

    <!-- ── STAGES ── -->
    <section class="panel" id="p-stages">
      <div class="card">
        <div class="card-header">
          <div class="card-title">🏢 Stages & Expériences</div>
          <button class="add-btn solid" onclick="addStage()">+ Nouveau stage</button>
        </div>
        <div class="card-body"><div id="list-stages"></div></div>
      </div>
    </section>

    <!-- ── VEILLE ── -->
    <!-- ── VEILLE — shell dynamique, construit par veille.js ── -->
    <section class="panel" id="p-veille">
      <!-- Tout est injecté dynamiquement par loadVeille() dans veille.js -->
    </section>

    <!-- ── SYNTHÈSE ── -->
    <section class="panel" id="p-synthese">
      <div class="card">
        <div class="card-header">
          <div class="card-title">📋 Tableau de synthèse BTS SIO</div>
          <button class="add-btn solid" onclick="addSynthese()">+ Nouvelle ligne</button>
        </div>
        <div class="card-body"><div id="list-synthese"></div></div>
      </div>
    </section>

    <!-- ── CERTIFICATIONS ── -->
    <section class="panel" id="p-certifications">
      <div class="card">
        <div class="card-header">
          <div class="card-title">🎓 Certifications & Formations</div>
          <button class="add-btn solid" onclick="addCert()">+ Nouvelle certification</button>
        </div>
        <div class="card-body">
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--border)">
            <label style="font-size:0.8rem;color:var(--muted);white-space:nowrap">Nb max affiché sur le site</label>
            <input type="number" id="nb-certifs-max" min="0" max="50" value="0"
              style="width:80px" placeholder="0">
            <span style="font-size:0.7rem;color:var(--muted)">0 = toutes</span>
            <button class="add-btn" onclick="saveNbCertifs()">Appliquer</button>
          </div>
          <div id="list-certifications"></div>
        </div>
      </div>
    </section>

    <!-- ── THÈME ── -->
    <section class="panel" id="p-theme">
      <div class="split">
        <div style="display:flex;flex-direction:column;gap:1.5rem">

          <!-- Couleurs -->
          <div class="card">
            <div class="card-header"><div class="card-title">🎨 Couleurs</div></div>
            <div class="card-body">
              <div class="field">
                <label>Accent principal</label>
                <div class="color-row" id="cr-accent1">
                  <div class="cswatch sel" style="background:#00e5ff" onclick="pickColor('accent1','#00e5ff',this)"></div>
                  <div class="cswatch"     style="background:#10b981" onclick="pickColor('accent1','#10b981',this)"></div>
                  <div class="cswatch"     style="background:#f59e0b" onclick="pickColor('accent1','#f59e0b',this)"></div>
                  <div class="cswatch"     style="background:#f43f5e" onclick="pickColor('accent1','#f43f5e',this)"></div>
                  <div class="cswatch"     style="background:#a78bfa" onclick="pickColor('accent1','#a78bfa',this)"></div>
                  <input type="color" class="cpicker" id="cp-accent1" value="#00e5ff" oninput="pickColorCustom('accent1',this.value)">
                </div>
              </div>
              <div class="field">
                <label>Accent secondaire</label>
                <div class="color-row" id="cr-accent2">
                  <div class="cswatch sel" style="background:#7c3aed" onclick="pickColor('accent2','#7c3aed',this)"></div>
                  <div class="cswatch"     style="background:#2563eb" onclick="pickColor('accent2','#2563eb',this)"></div>
                  <div class="cswatch"     style="background:#db2777" onclick="pickColor('accent2','#db2777',this)"></div>
                  <div class="cswatch"     style="background:#0891b2" onclick="pickColor('accent2','#0891b2',this)"></div>
                  <input type="color" class="cpicker" id="cp-accent2" value="#7c3aed" oninput="pickColorCustom('accent2',this.value)">
                </div>
              </div>
            </div>
          </div>

          <!-- Polices -->
          <div class="card">
            <div class="card-header"><div class="card-title">🔤 Typographie</div></div>
            <div class="card-body">
              <div class="field">
                <label>Police principale (titres)</label>
                <select id="sel-font-display"></select>
              </div>
              <div class="field">
                <label>Police monospace (textes / code)</label>
                <select id="sel-font-mono"></select>
              </div>
              <div style="background:var(--surface2);border:1px solid var(--border);padding:1.2rem;margin-top:0.5rem" id="font-preview">
                <div style="font-size:1.5rem;font-weight:800;margin-bottom:0.5rem">Portfolio BTS SIO</div>
                <div style="font-size:0.8rem;color:var(--muted)">// Étudiant en BTS SIO — option SLAM</div>
              </div>
            </div>
          </div>

          <!-- Animations -->
          <div class="card">
            <div class="card-header"><div class="card-title">✨ Animations & Effets</div></div>
            <div class="card-body">
              <div class="form-row">
                <div class="field">
                  <label>Type d'animation</label>
                  <select id="sel-anim-type"></select>
                </div>
                <div class="field">
                  <label>Vitesse</label>
                  <select id="sel-anim-speed"></select>
                </div>
              </div>
              <div class="toggle-row">
                <div><div class="toggle-lbl">Grille de fond</div><div class="toggle-sub">Grid dans le hero</div></div>
                <label class="toggle"><input type="checkbox" id="t-grille" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
              <div class="toggle-row">
                <div><div class="toggle-lbl">Effet grain</div><div class="toggle-sub">Texture noise</div></div>
                <label class="toggle"><input type="checkbox" id="t-grain" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
              <div class="toggle-row">
                <div><div class="toggle-lbl">Animations d'entrée</div><div class="toggle-sub">Au scroll</div></div>
                <label class="toggle"><input type="checkbox" id="t-animations" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
              <div class="toggle-row">
                <div><div class="toggle-lbl">Hover projets</div><div class="toggle-sub">Overlay démo/GitHub</div></div>
                <label class="toggle"><input type="checkbox" id="t-hover_projets" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="card">
            <div class="card-header"><div class="card-title">🦶 Footer</div></div>
            <div class="card-body">
              <div class="field">
                <label>Texte principal</label>
                <input type="text" id="f-footer_texte" placeholder="© 2025 — Jean Dupont (laisser vide = automatique)">
              </div>
              <div class="field">
                <label>Sous-texte</label>
                <input type="text" id="f-footer_sous_texte" placeholder="BTS SIO — SLAM (laisser vide = automatique)">
              </div>
            </div>
          </div>

          <!-- Favicon & Logo -->
          <div class="card">
            <div class="card-header"><div class="card-title">🖼 Favicon & Logo</div></div>
            <div class="card-body">
              <div class="form-row">
                <div class="field">
                  <label>Favicon (32×32 recommandé)</label>
                  <img id="favicon-preview" style="display:none;width:32px;height:32px;border:1px solid var(--border);margin-bottom:0.5rem;object-fit:contain">
                  <input type="file" id="favicon-input" accept="image/*" style="display:none" onchange="uploadFavicon()">
                  <button class="add-btn" onclick="document.getElementById('favicon-input').click()">📁 Choisir favicon</button>
                </div>
                <div class="field">
                  <label>Logo (PNG/WebP transparent)</label>
                  <img id="logo-preview" style="display:none;max-height:48px;border:1px solid var(--border);margin-bottom:0.5rem">
                  <input type="file" id="logo-input" accept="image/*" style="display:none" onchange="uploadLogo()">
                  <button class="add-btn" onclick="document.getElementById('logo-input').click()">📁 Choisir logo</button>
                </div>
              </div>
              <div class="field" style="margin-top:0.5rem">
                <label>Texte logo (si pas d'image)</label>
                <input type="text" id="f-logo_texte" placeholder="JD.dev">
                <span class="hint">Affiché dans la navbar si aucun logo uploadé</span>
              </div>
            </div>
          </div>

          <!-- Curseur & Mode clair -->
          <div class="card">
            <div class="card-header"><div class="card-title">🖱️ Curseur & Affichage</div></div>
            <div class="card-body">
              <div class="field">
                <label>Style de curseur</label>
                <select id="sel-curseur">
                  <option value="default">Défaut (navigateur)</option>
                  <option value="cross">Croix (crosshair)</option>
                  <option value="dot">Point lumineux + anneau</option>
                  <option value="ring">Anneau fin</option>
                </select>
              </div>
              <div class="toggle-row">
                <div>
                  <div class="toggle-lbl">Mode clair par défaut</div>
                  <div class="toggle-sub">Le portfolio s'ouvre en thème clair (le visiteur peut switcher)</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" id="t-mode_clair">
                  <div class="toggle-track"></div>
                  <div class="toggle-thumb"></div>
                </label>
              </div>
            </div>
          </div>

          <!-- Maintenance -->
          <div class="card">
            <div class="card-header"><div class="card-title">🚧 Mode Maintenance</div></div>
            <div class="card-body">
              <div class="toggle-row" style="margin-bottom:1rem">
                <div>
                  <div class="toggle-lbl">Activer la maintenance</div>
                  <div class="toggle-sub">Le site affiche une page de maintenance aux visiteurs</div>
                </div>
                <label class="toggle"><input type="checkbox" id="t-maintenance"><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
              </div>
              <div class="field">
                <label>Message affiché aux visiteurs</label>
                <textarea id="f-maintenance_msg" style="min-height:80px" placeholder="Le site est en cours de maintenance. Revenez bientôt !"></textarea>
              </div>
              <div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);padding:0.8rem;font-family:var(--mono);font-size:0.72rem;color:var(--accent3)">
                ⚠ En mode maintenance, vous restez accessible via /admin/ car vous êtes connecté.
              </div>
            </div>
          </div>

        </div>

        <!-- Colonne droite : aperçu -->
        <div style="position:sticky;top:0;display:flex;flex-direction:column;gap:1rem">
          <div class="card">
            <div class="card-header"><div class="card-title">👁 Aperçu couleurs</div></div>
            <div class="card-body">
              <div class="color-preview-box">
                <div class="preview-name">
                  JEAN<br>
                  <span id="cp-name" class="preview-name-outline">DUPONT</span>
                </div>
                <div id="cp-opt" style="font-family:var(--mono);font-size:0.6rem;color:var(--accent);margin-bottom:1rem">BTS SIO — SLAM</div>
                <div class="preview-cta">
                  <div id="cp-btn" style="background:var(--accent);color:#0a0a0f;padding:0.4rem 0.8rem;font-size:0.7rem;font-weight:700">Projets</div>
                  <div style="border:1px solid rgba(255,255,255,0.15);padding:0.4rem 0.8rem;font-size:0.7rem">Contact</div>
                </div>
                <div id="cp-bar" class="preview-bar" style="background:linear-gradient(90deg,var(--accent2),var(--accent))"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── PARAMÈTRES ── -->
    <section class="panel" id="p-settings">
      <div class="split">
        <div style="display:flex;flex-direction:column;gap:1.5rem">

          <div class="card">
            <div class="card-header"><div class="card-title">📬 Coordonnées</div></div>
            <div class="card-body">
              <div class="form-row">
                <div class="field"><label>Email</label><input type="email" id="f-email"></div>
                <div class="field"><label>Téléphone</label><input type="tel" id="f-telephone"></div>
              </div>
              <div class="form-row">
                <div class="field"><label>LinkedIn</label><input type="url" id="f-linkedin"></div>
                <div class="field"><label>GitHub</label><input type="url" id="f-github"></div>
              </div>
              <p style="font-size:0.7rem;color:var(--muted)">Le lien CV se configure dans le panel <strong>Profil & Hero</strong>.</p>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">🌍 SEO & Métadonnées</div></div>
            <div class="card-body">
              <div class="field"><label>Titre de page</label><input type="text" id="f-meta_titre"></div>
              <div class="field"><label>Description</label><textarea id="f-meta_desc" style="min-height:70px"></textarea></div>
              <div class="field"><label>Mots-clés</label><input type="text" id="f-meta_keywords"></div>
            </div>
          </div>

          <div class="card">
            <div class="card-header"><div class="card-title">🔐 Mot de passe admin</div></div>
            <div class="card-body">
              <div class="field"><label>Mot de passe actuel</label><input type="password" id="pwd-current"></div>
              <div class="form-row">
                <div class="field"><label>Nouveau mot de passe</label><input type="password" id="pwd-new"></div>
                <div class="field"><label>Confirmer</label><input type="password" id="pwd-confirm"></div>
              </div>
              <button class="add-btn" style="border-style:solid" onclick="changePassword()">Changer le mot de passe</button>
            </div>
          </div>

        </div>

        <div style="position:sticky;top:0">
          <div class="card">
            <div class="card-header"><div class="card-title">🔧 Sections visibles</div></div>
            <div class="card-body" id="sections-toggles">
              <div class="loader"><div class="spinner"></div>Chargement…</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── STATISTIQUES ── -->
    <section class="panel" id="p-statistiques">
      <div class="stats-row" style="grid-template-columns:repeat(4,1fr)">
        <div class="stat-card"><div class="stat-val" id="stat-today">—</div><div class="stat-lbl">Visiteurs aujourd'hui</div></div>
        <div class="stat-card"><div class="stat-val" id="stat-week">—</div><div class="stat-lbl">Cette semaine</div></div>
        <div class="stat-card"><div class="stat-val" id="stat-month">—</div><div class="stat-lbl">Pages vues / 30j</div></div>
        <div class="stat-card"><div class="stat-val" id="stat-total">—</div><div class="stat-lbl">Total all time</div></div>
      </div>
      <div id="stats-content">
        <div class="card">
          <div class="card-header"><div class="card-title">📈 Visiteurs uniques — 7 derniers jours</div></div>
          <div class="card-body"><div id="stats-courbe"><div class="loader"><div class="spinner"></div>Chargement…</div></div></div>
        </div>
        <div class="card" style="margin-top:1.5rem">
          <div class="card-header">
            <div class="card-title">🔗 Pages les plus visitées (30j)</div>
            <button class="add-btn solid" style="border-color:var(--red);color:var(--red)" onclick="resetStats()">🗑 Réinitialiser</button>
          </div>
          <div class="card-body"><div id="stats-pages"></div></div>
        </div>
      </div>
    </section>

    <!-- ── MODALE GALERIE ── -->
    <div id="galerie-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:200;align-items:center;justify-content:center;padding:2rem">
      <div style="background:var(--surface);border:1px solid var(--border);width:100%;max-width:800px;max-height:90vh;overflow-y:auto">
        <div class="card-header" style="position:sticky;top:0;background:var(--surface);z-index:1">
          <div class="card-title">🖼 Galerie — <span id="galerie-titre"></span></div>
          <button class="btn-icon" onclick="closeGalerie()">✕</button>
        </div>
        <div class="card-body">
          <input type="hidden" id="galerie-projet-id">

          <!-- Upload -->
          <div style="margin-bottom:1.5rem">
            <label style="display:block;margin-bottom:0.5rem">Ajouter des images</label>
            <input type="file" id="galerie-upload-input" accept="image/*" multiple
              style="display:none" onchange="uploadGalerieImages()">
            <button class="add-btn" onclick="document.getElementById('galerie-upload-input').click()">
              📷 Choisir des images (multiple)
            </button>
            <div id="galerie-progress" style="display:none;margin-top:0.8rem;height:4px;background:var(--surface3)">
              <div id="galerie-progress-bar" style="height:100%;width:0;background:linear-gradient(90deg,var(--accent2),var(--accent));transition:width 0.3s"></div>
            </div>
          </div>

          <!-- Grille images -->
          <div id="galerie-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem"></div>
        </div>
      </div>
    </div>


    <!-- ══ SECTIONS ══ -->
    <section class="panel" id="p-sections">
      <div class="split">
        <div style="display:flex;flex-direction:column;gap:1.5rem">
          <div class="card">
            <div class="card-header">
              <div class="card-title">⠿ Ordre &amp; Visibilité</div>
              <button class="add-btn solid" onclick="addCustomSection()">+ Section custom</button>
            </div>
            <div class="card-body">
              <p style="font-family:var(--mono);font-size:0.72rem;color:var(--muted);margin-bottom:1.2rem;line-height:1.7">Glissez pour réordonner. Toggle pour masquer/afficher. Les sections <span style="color:var(--accent2)">custom</span> peuvent être éditées et supprimées.</p>
              <div id="sections-list"><div class="loader"><div class="spinner"></div>Chargement…</div></div>
            </div>
          </div>
        </div>
        <div style="position:sticky;top:0">
          <div class="card"><div class="card-header"><div class="card-title">ℹ️ Types de contenu</div></div><div class="card-body" style="display:flex;flex-direction:column;gap:0.8rem">
            <div style="background:var(--surface2);border:1px solid var(--border);padding:0.8rem"><div style="font-size:0.82rem;font-weight:700;margin-bottom:0.3rem">📝 Texte libre</div><div style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">Paragraphes séparés par une ligne vide.</div></div>
            <div style="background:var(--surface2);border:1px solid var(--border);padding:0.8rem"><div style="font-size:0.82rem;font-weight:700;margin-bottom:0.3rem">• Liste de points</div><div style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">Une ligne = un point. Commencez par "- ".</div></div>
            <div style="background:var(--surface2);border:1px solid var(--border);padding:0.8rem"><div style="font-size:0.82rem;font-weight:700;margin-bottom:0.3rem">⊞ Tableau</div><div style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">Colonnes séparées par " | ". 1ère ligne = en-têtes.</div></div>
            <div style="background:var(--surface2);border:1px solid var(--border);padding:0.8rem"><div style="font-size:0.82rem;font-weight:700;margin-bottom:0.3rem">&lt;/&gt; HTML libre</div><div style="font-family:var(--mono);font-size:0.7rem;color:var(--muted)">Code HTML brut, embeds, composants custom.</div></div>
          </div></div>
        </div>
      </div>
    </section>

    <!-- ══ STATISTIQUES ══ -->
    <section class="panel" id="p-statistiques">
      <div class="stats-row"><div class="stat-card"><div class="stat-val" id="stat-today">—</div><div class="stat-lbl">Aujourd'hui</div></div><div class="stat-card"><div class="stat-val" id="stat-week">—</div><div class="stat-lbl">Cette semaine</div></div><div class="stat-card"><div class="stat-val" id="stat-month">—</div><div class="stat-lbl">Pages vues / 30j</div></div><div class="stat-card"><div class="stat-val" id="stat-total">—</div><div class="stat-lbl">Total</div></div></div>
      <div id="stats-content">
        <div class="card"><div class="card-header"><div class="card-title">📈 Visiteurs — 7 jours</div></div><div class="card-body"><div id="stats-courbe"><div class="loader"><div class="spinner"></div>Chargement…</div></div></div></div>
        <div class="card" style="margin-top:1.5rem"><div class="card-header"><div class="card-title">🔗 Top pages (30j)</div><button class="add-btn solid" style="border-color:var(--red);color:var(--red)" onclick="resetStats()">🗑 Réinitialiser</button></div><div class="card-body"><div id="stats-pages"></div></div></div>
      </div>
    </section>

    <!-- ══ MODALE SECTION CUSTOM ══ -->
    <div id="custom-section-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:300;align-items:center;justify-content:center;padding:2rem">
      <div style="background:var(--surface);border:1px solid var(--border);width:100%;max-width:700px;max-height:90vh;overflow-y:auto">
        <div class="card-header" style="position:sticky;top:0;background:var(--surface);z-index:1"><div class="card-title">✏️ Éditer la section</div><button class="btn-icon" onclick="closeCustomModal()">✕</button></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:1rem">
          <input type="hidden" id="cse-id">
          <div class="form-row">
            <div class="field"><label>Titre <span class="req">*</span></label><input type="text" id="cse-titre" placeholder="Ex: Objectifs professionnels"></div>
            <div class="field"><label>Numéro affiché</label><input type="text" id="cse-num" placeholder="09" maxlength="5"></div>
          </div>
          <div class="field"><label>Type de contenu</label><select id="cse-type" onchange="updateContentPlaceholder()"><option value="texte">📝 Texte libre</option><option value="liste">• Liste de points</option><option value="tableau">⊞ Tableau</option><option value="html">&lt;/&gt; HTML libre</option></select></div>
          <div class="field"><label>Contenu</label><textarea id="cse-contenu" style="min-height:220px;font-family:var(--mono);font-size:0.8rem"></textarea><span class="hint" id="cse-hint"></span></div>
          <div style="display:flex;gap:0.8rem;justify-content:flex-end">
            <button class="btn-ghost" onclick="closeCustomModal()">Annuler</button>
            <button class="btn-primary" onclick="saveCustomSection()">💾 Enregistrer</button>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<!-- Toast notification -->
<div class="toast" id="toast">✓ <span id="toast-msg"></span></div>

<!-- Token CSRF accessible en JS -->
<script>window.CSRF_TOKEN = '<?= $csrf ?>';</script>

<!-- ── Scripts (ordre important) ── -->
<script src="/admin/js/api.js"></script>
<script src="/admin/js/app.js"></script>
<script src="/admin/js/profil.js"></script>
<script src="/admin/js/competences.js"></script>
<script src="/admin/js/projets.js"></script>
<script src="/admin/js/galerie.js"></script>
<script src="/admin/js/stages.js"></script>
<script src="/admin/js/veille.js"></script>
<script src="/admin/js/synthese.js"></script>
<script src="/admin/js/certifications.js"></script>
<script src="/admin/js/theme.js"></script>
<script src="/admin/js/settings.js"></script>
<script src="/admin/js/statistiques.js"></script>
<script src="/admin/js/sections.js"></script>
<script src="/admin/js/sections.js"></script>
<script src="/admin/js/statistiques.js"></script>

</body>
</html>

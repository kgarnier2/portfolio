<?php
/**
 * public/sections/about.php
 * Section À propos — photo (optionnelle), bio, statistiques, bouton CV
 */
$showPhoto = ($theme['show_photo'] ?? 1) != 0;
?>
<section class="section" id="profil">
  <div class="section-header">
    <span class="section-num">01</span>
    <h2 class="section-title">À Propos</h2>
    <div class="section-line"></div>
  </div>

  <div style="display:grid;grid-template-columns:<?= $showPhoto ? '1fr 420px' : '1fr' ?>;gap:4rem;align-items:start">

    <!-- Texte -->
    <div class="anim-fadeup">

      <p style="font-size:0.92rem;margin-bottom:1.5rem;color:var(--text)">
        <?= nl2br(e($profil['bio'] ?? 'Étudiant en BTS SIO, je suis passionné par le développement web et les nouvelles technologies. Ce portfolio présente mes projets, mes stages et ma veille technologique.')) ?>
      </p>

      <?php if (!empty($profil['lycee'])): ?>
        <p style="margin-bottom:0.5rem">
          📍 <?= e($profil['lycee']) ?>
          <?php if (!empty($profil['ville'])): ?> — <?= e($profil['ville']) ?><?php endif; ?>
        </p>
      <?php endif; ?>

      <?php if (!empty($profil['dispo'])): ?>
        <p style="margin-bottom:2rem">
          🟢 <?= e($profil['dispo']) ?>
        </p>
      <?php endif; ?>

      <!-- Option choisie -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:2rem">
        <div class="option-card <?= ($profil['option_bts'] ?? 'SLAM') === 'SLAM' ? 'active' : '' ?>">
          <div class="option-card-title">SLAM</div>
          <div class="option-card-sub">Solutions Logicielles</div>
          <div class="option-card-desc">Développement d'applications, bases de données, interfaces web & mobiles.</div>
        </div>
        <div class="option-card <?= ($profil['option_bts'] ?? '') === 'SISR' ? 'active' : '' ?>">
          <div class="option-card-title">SISR</div>
          <div class="option-card-sub">Infrastructures & Réseaux</div>
          <div class="option-card-desc">Administration systèmes, réseaux, cybersécurité, Cloud.</div>
        </div>
      </div>

      <!-- Bouton CV -->
      <?php if (!empty($profil['cv_url'])): ?>
        <div style="margin-bottom:2rem">
          <a href="<?= e($profil['cv_url']) ?>" target="_blank" rel="noopener" class="cv-btn">
            📄 Voir / Télécharger mon CV
          </a>
        </div>
      <?php endif; ?>

      <!-- Statistiques -->
      <div class="stats-row">
        <div>
          <div class="stat-val" data-count="<?= (int)($profil['stat_annees'] ?? 2) ?>">
            <?= (int)($profil['stat_annees'] ?? 2) ?>
          </div>
          <div class="stat-label">Années de formation</div>
        </div>
        <div>
          <div class="stat-val" data-count="<?= (int)($profil['stat_projets'] ?? 0) ?>" data-suffix="+">
            <?= (int)($profil['stat_projets'] ?? 0) ?>+
          </div>
          <div class="stat-label">Projets réalisés</div>
        </div>
        <div>
          <div class="stat-val" data-count="<?= (int)($profil['stat_stages'] ?? 0) ?>" data-suffix="sem">
            <?= (int)($profil['stat_stages'] ?? 0) ?>sem
          </div>
          <div class="stat-label">De stage</div>
        </div>
        <div>
          <div class="stat-val" data-count="<?= (int)($profil['stat_certs'] ?? 0) ?>">
            <?= (int)($profil['stat_certs'] ?? 0) ?>
          </div>
          <div class="stat-label">Certifications</div>
        </div>
      </div>

    </div>

    <?php if ($showPhoto): ?>
    <!-- Photo -->
    <div class="anim-fadeup" style="position:sticky;top:6rem">
      <?php if (!empty($profil['photo'])): ?>
        <img
          src="<?= e($profil['photo']) ?>"
          alt="Photo de <?= e($profil['prenom'] ?? '') ?>"
          style="width:100%;aspect-ratio:3/4;object-fit:cover;border:1px solid var(--border)">
      <?php else: ?>
        <div style="width:100%;aspect-ratio:3/4;background:var(--surface2);border:1px solid var(--border);
                    display:flex;align-items:center;justify-content:center;font-size:5rem;color:var(--muted)">
          👤
        </div>
      <?php endif; ?>

      <!-- Liens sociaux -->
      <div style="display:flex;flex-direction:column;gap:0.5rem;margin-top:1rem">
        <?php if (!empty($profil['linkedin'])): ?>
          <a href="<?= e($profil['linkedin']) ?>" target="_blank" rel="noopener" class="contact-link">
            <span class="contact-link-icon">💼</span>
            <div><div class="contact-link-label">LinkedIn</div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
        <?php if (!empty($profil['github'])): ?>
          <a href="<?= e($profil['github']) ?>" target="_blank" rel="noopener" class="contact-link">
            <span class="contact-link-icon">🐙</span>
            <div><div class="contact-link-label">GitHub</div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

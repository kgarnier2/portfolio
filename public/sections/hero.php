<?php /** public/sections/hero.php */ ?>
<section class="hero" id="accueil">
  <div class="hero-bg"></div>
  <div class="hero-grid <?= empty($theme['grille'])?'hidden':'' ?>"></div>
  <div class="hero-content">
    <div class="hero-tag">BTS SIO &mdash; <?= e($profil['option_bts']??'SLAM') ?></div>
    <h1 class="hero-name">
      <?= e(strtoupper($profil['prenom']??'PRÉNOM')) ?><br>
      <span class="hero-name-outline"><?= e(strtoupper($profil['nom']??'NOM')) ?></span>
    </h1>
    <p class="hero-desc"><?= nl2br(e($profil['accroche']??'Étudiant en BTS SIO, passionné par le développement web.')) ?></p>
    <div class="hero-actions">
      <a href="#projets" class="btn-primary">Voir mes projets</a>
      <?php if(!empty($profil['cv_url'])): ?><a href="<?= e($profil['cv_url']) ?>" target="_blank" rel="noopener" class="btn-secondary">Télécharger mon CV</a><?php endif; ?>
      <a href="/veille.php" class="btn-secondary" style="border-color:rgba(124,58,237,0.5);color:#a78bfa">Ma veille technologique</a>
      <a href="#contact" class="btn-secondary">Me contacter</a>
    </div>
  </div>
  <div class="hero-scroll">Scroll</div>
</section>

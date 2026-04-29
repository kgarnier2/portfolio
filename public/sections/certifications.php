<?php
// Limite optionnelle du nombre de certifications affichées
$nbMax = (int)($theme['nb_certifs_max'] ?? 0);
$certsAffichees = ($nbMax > 0 && count($certifications) > $nbMax)
    ? array_slice($certifications, 0, $nbMax)
    : $certifications;
$hasMore = ($nbMax > 0 && count($certifications) > $nbMax);
?>
<section class="section" id="certifications">
  <div class="section-header">
    <span class="section-num">07</span>
    <h2 class="section-title">Certifications</h2>
    <div class="section-line"></div>
  </div>
  <?php if (empty($certifications)): ?>
    <p>Aucune certification.</p>
  <?php else: ?>
  <div class="grid-2">
    <?php foreach ($certsAffichees as $c): ?>
    <div class="cert-card anim-fadeup">
      <div class="cert-icon"><?= e($c['emoji'] ?? '🎓') ?></div>
      <div style="flex:1">
        <div class="cert-name"><?= e($c['nom'] ?? '') ?></div>
        <?php if (!empty($c['organisme'])): ?>
          <div class="cert-issuer"><?= e($c['organisme']) ?></div>
        <?php endif; ?>
        <?php if (!empty($c['detail'])): ?>
          <div class="cert-detail"><?= e($c['detail']) ?></div>
        <?php endif; ?>

        <?php
          $mtype = $c['media_type'] ?? 'none';
          $murl  = $c['media_url']  ?? '';
        ?>
        <?php if ($mtype === 'image' && !empty($murl)): ?>
          <a href="<?= e($murl) ?>" target="_blank" rel="noopener" class="cert-media-link cert-media-img-link">
            <img src="<?= e($murl) ?>" alt="Certificat" class="cert-media-thumb">
          </a>
        <?php elseif ($mtype === 'pdf' && !empty($murl)): ?>
          <a href="<?= e($murl) ?>" target="_blank" rel="noopener" class="cert-media-link">
            📄 Voir le certificat PDF
          </a>
        <?php elseif ($mtype === 'lien' && !empty($murl)): ?>
          <a href="<?= e($murl) ?>" target="_blank" rel="noopener" class="cert-media-link">
            🔗 Vérifier la certification →
          </a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if ($hasMore): ?>
    <div style="text-align:center;margin-top:2rem">
      <span style="font-family:var(--mono);font-size:0.75rem;color:var(--muted)">
        + <?= count($certifications) - $nbMax ?> autre(s) certification(s)
      </span>
    </div>
  <?php endif; ?>
  <?php endif; ?>
</section>

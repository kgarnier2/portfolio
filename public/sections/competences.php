<?php
$slam      = array_filter($competences, fn($c) => $c['categorie'] === 'slam');
$sisr      = array_filter($competences, fn($c) => $c['categorie'] === 'sisr');
$transverse = array_filter($competences, fn($c) => $c['categorie'] === 'transverse');

function skillStade(int $niveau): array {
    if ($niveau >= 85) return ['Expert',       'stade-expert'];
    if ($niveau >= 65) return ['Avancé',        'stade-avance'];
    if ($niveau >= 40) return ['Intermédiaire', 'stade-inter'];
    return               ['Débutant',       'stade-debutant'];
}

function renderSkillBlock($title, $icon, $skills) {
    if (empty($skills)) return;
    ?>
    <div class="skill-block anim-fadeup">
      <div class="skill-block-icon"><?= $icon ?></div>
      <div class="skill-block-title"><?= htmlspecialchars($title) ?></div>
      <?php foreach ($skills as $s):
          $niv = (int)$s['niveau'];
          [$label, $cls] = skillStade($niv);
      ?>
      <div class="skill-item">
        <div class="skill-item-top">
          <span class="skill-name"><?= htmlspecialchars($s['nom']) ?></span>
          <div class="skill-item-meta">
            <span class="skill-pct"><?= $niv ?>%</span>
            <span class="skill-stade <?= $cls ?>"><?= $label ?></span>
          </div>
        </div>
        <div class="skill-bar-wrap">
          <div class="skill-bar" style="width:<?= $niv ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php
}
?>
<div class="section-alt" id="competences">
  <section class="section">
    <div class="section-header">
      <span class="section-num">02</span>
      <h2 class="section-title">Compétences</h2>
      <div class="section-line"></div>
    </div>
    <div class="skill-tabs">
      <?php if (!empty($slam)): ?>
        <button class="skill-tab active" onclick="switchSkillTab('slam',this)">💻 SLAM</button>
      <?php endif; ?>
      <?php if (!empty($sisr)): ?>
        <button class="skill-tab<?= empty($slam) ? ' active' : '' ?>" onclick="switchSkillTab('sisr',this)">🌐 SISR</button>
      <?php endif; ?>
      <?php if (!empty($transverse)): ?>
        <button class="skill-tab" onclick="switchSkillTab('transverse',this)">🤝 Transverses</button>
      <?php endif; ?>
    </div>
    <?php if (!empty($slam)): ?>
      <div class="skill-tab-panel active" id="tab-slam">
        <?php renderSkillBlock('Développement', '💻', $slam); ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($sisr)): ?>
      <div class="skill-tab-panel<?= empty($slam) ? ' active' : '' ?>" id="tab-sisr">
        <?php renderSkillBlock('Systèmes & Réseaux', '🌐', $sisr); ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($transverse)): ?>
      <div class="skill-tab-panel" id="tab-transverse">
        <?php renderSkillBlock('Compétences transverses', '🤝', $transverse); ?>
      </div>
    <?php endif; ?>
  </section>
</div>

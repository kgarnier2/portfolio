<?php ?>
<section class="section" id="veille">
  <div class="section-header"><span class="section-num">05</span><h2 class="section-title">Veille Techno.</h2><div class="section-line"></div></div>
  <?php if(empty($veille)):?><p>Aucun article.</p><?php else:?>
  <div class="grid-3">
    <?php foreach($veille as $a):?>
    <div class="veille-card anim-fadeup">
      <div class="veille-source"><?= e($a['categorie']??'') ?></div>
      <div class="veille-title"><?= e($a['titre']??'') ?></div>
      <?php if(!empty($a['resume'])):?><div class="veille-summary"><?= e($a['resume']) ?></div><?php endif;?>
      <div class="veille-date"><?= !empty($a['source'])?'Source : '.e($a['source']):'' ?><?= !empty($a['date_pub'])?' · '.formatDate($a['date_pub']):'' ?></div>
      <?php if(!empty($a['lien'])):?><div class="veille-link"><a href="<?= e($a['lien']) ?>" target="_blank">Lire l'article →</a></div><?php endif;?>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>
</section>

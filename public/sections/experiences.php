<?php ?>
<div class="section-alt" id="stages"><section class="section">
  <div class="section-header"><span class="section-num">04</span><h2 class="section-title">Stages & Expériences</h2><div class="section-line"></div></div>
  <?php if(empty($experiences)):?><p>Aucune expérience.</p><?php else:?>
  <div class="timeline">
    <?php foreach($experiences as $exp):?>
    <div class="timeline-item anim-fadeup">
      <div class="timeline-dot"></div>
      <div class="timeline-date"><?= !empty($exp['date_debut'])?formatDate($exp['date_debut']):'' ?><?= !empty($exp['date_fin'])?' → '.formatDate($exp['date_fin']):'' ?><?= !empty($exp['type_exp'])?' · '.e($exp['type_exp']):'' ?></div>
      <div class="timeline-role"><?= e($exp['poste']??'') ?></div>
      <div class="timeline-company"><?= e($exp['entreprise']??'') ?><?= !empty($exp['ville'])?' · '.e($exp['ville']):'' ?></div>
      <?php if(!empty($exp['description'])):?><div class="timeline-desc"><?= nl2br(e($exp['description'])) ?></div><?php endif;?>
      <?php if(!empty($exp['technologies'])):?><div class="timeline-tags"><?php foreach(explode(',',$exp['technologies']) as $t):?><span class="tag"><?= e(trim($t)) ?></span><?php endforeach;?></div><?php endif;?>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>
</section></div>

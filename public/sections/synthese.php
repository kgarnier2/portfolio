<?php ?>
<div class="section-alt" id="synthese"><section class="section">
  <div class="section-header"><span class="section-num">06</span><h2 class="section-title">Tableau de Synthèse</h2><div class="section-line"></div></div>
  <?php if(empty($synthese)):?><p>Tableau non renseigné.</p><?php else:?>
  <div class="table-wrap"><table class="synthesis-table"><thead><tr><th>Activité</th><th>Contexte</th><th>Compétences BTS SIO</th><th>Outils</th><th>Statut</th></tr></thead><tbody>
    <?php foreach($synthese as $l):?><tr class="anim-fadeup"><td><strong><?= e($l['activite']??'') ?></strong></td><td><?= e($l['contexte']??'') ?></td><td style="font-size:0.75rem;color:var(--accent2)"><?= e($l['competences']??'') ?></td><td><?= e($l['outils']??'') ?></td>
    <td><?php $st=$l['statut']??'';$cl=str_contains($st,'Terminé')?'badge-green':(str_contains($st,'cours')?'badge-blue':'badge-amber');?><span class="badge <?= $cl ?>"><?= e($st) ?></span></td></tr>
    <?php endforeach;?>
  </tbody></table></div>
  <?php endif;?>
</section></div>

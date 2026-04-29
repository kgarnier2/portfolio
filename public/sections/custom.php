<?php
/**
 * public/sections/custom.php
 * Rendu d'une section personnalisée selon son type de contenu
 * Reçoit $section (array depuis sections_custom) et $ordre (int)
 */

$titre   = $section['titre']        ?? 'Section';
$numero  = $section['numero']       ?? '';
$type    = $section['type_contenu'] ?? 'texte';
$contenu = $section['contenu']      ?? '';
$slug    = $section['slug']         ?? '';
?>
<section class="section" id="<?= e($slug) ?>">
  <div class="section-header">
    <?php if ($numero): ?>
      <span class="section-num"><?= e($numero) ?></span>
    <?php endif; ?>
    <h2 class="section-title"><?= e($titre) ?></h2>
    <div class="section-line"></div>
  </div>

  <div class="anim-fadeup">
    <?php if ($type === 'texte'): ?>
      <?php
      // Découper en paragraphes séparés par lignes vides
      $paragraphes = array_filter(
          array_map('trim', preg_split('/\n\s*\n/', $contenu)),
          fn($p) => $p !== ''
      );
      foreach ($paragraphes as $p):
      ?>
        <p style="margin-bottom:1.2rem;font-family:var(--mono);font-size:0.88rem;color:var(--muted);line-height:1.9;max-width:720px">
          <?= nl2br(e($p)) ?>
        </p>
      <?php endforeach; ?>

    <?php elseif ($type === 'liste'): ?>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:0.7rem;max-width:600px">
        <?php
        $lignes = array_filter(
            array_map('trim', explode("\n", $contenu)),
            fn($l) => $l !== ''
        );
        foreach ($lignes as $ligne):
          $texte = ltrim($ligne, '- ');
        ?>
          <li style="display:flex;align-items:flex-start;gap:0.8rem;font-family:var(--mono);font-size:0.85rem;color:var(--muted);line-height:1.7">
            <span style="color:var(--accent);flex-shrink:0;margin-top:0.1rem">→</span>
            <span><?= e($texte) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>

    <?php elseif ($type === 'tableau'): ?>
      <?php
      $lignes = array_filter(
          array_map('trim', explode("\n", $contenu)),
          fn($l) => $l !== ''
      );
      if (!empty($lignes)):
        $entetes = array_map('trim', explode('|', array_shift($lignes)));
      ?>
        <div class="table-wrap">
          <table class="synthesis-table">
            <thead>
              <tr>
                <?php foreach ($entetes as $h): ?>
                  <th><?= e($h) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($lignes as $ligne): ?>
                <tr>
                  <?php foreach (array_map('trim', explode('|', $ligne)) as $cell): ?>
                    <td><?= e($cell) ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

    <?php elseif ($type === 'html'): ?>
      <div class="custom-html-section">
        <?= $contenu /* HTML brut — confiance accordée à l'admin */ ?>
      </div>

    <?php endif; ?>
  </div>
</section>

<?php
/**
 * index.php — Portfolio public
 * Charge les données depuis BDD, respecte l'ordre des sections
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/maintenance.php';
require_once __DIR__ . '/includes/stats.php';

$db = getDB();
recordVisit('/');

$profil = $db->query('SELECT * FROM profil LIMIT 1')->fetch() ?: [];
$theme  = $db->query('SELECT * FROM theme WHERE id = 1')->fetch() ?: [];
if (!empty($theme['sections_visibles']) && is_string($theme['sections_visibles']))
    $theme['sections_visibles'] = json_decode($theme['sections_visibles'], true);

// Ordre des sections
try {
    $sectionsOrdre = $db->query('SELECT * FROM sections_ordre WHERE visible=1 ORDER BY ordre,id')->fetchAll();
} catch (\Throwable $e) {
    $sectionsOrdre = [
        ['slug'=>'profil'],['slug'=>'competences'],['slug'=>'projets'],['slug'=>'stages'],
        ['slug'=>'veille'],['slug'=>'synthese'],['slug'=>'certifications'],['slug'=>'contact'],
    ];
}

$competences    = $db->query('SELECT * FROM competences ORDER BY ordre,id')->fetchAll();
$projets        = $db->query('SELECT * FROM projets WHERE visible=1 ORDER BY ordre,id')->fetchAll();
$experiences    = $db->query('SELECT * FROM experiences ORDER BY date_debut DESC')->fetchAll();
$veille         = $db->query('SELECT * FROM veille WHERE visible=1 ORDER BY date_pub DESC')->fetchAll();
$synthese       = $db->query('SELECT * FROM synthese ORDER BY ordre,id')->fetchAll();
$certifications = $db->query('SELECT * FROM certifications ORDER BY ordre,id')->fetchAll();
$galerieStmt    = $db->prepare('SELECT * FROM galerie_projets WHERE projet_id=? ORDER BY ordre,id');

try {
    $customRows = $db->query('SELECT * FROM sections_custom')->fetchAll();
    $customMap  = [];
    foreach ($customRows as $cs) $customMap[$cs['slug']] = $cs;
} catch (\Throwable $e) { $customMap = []; }

$metaTitre   = $profil['meta_titre']    ?? trim(($profil['prenom']??'').' '.($profil['nom']??'')).' — BTS SIO';
$fontDisplay = $theme['font_display']   ?? 'Syne';
$fontMono    = $theme['font_mono']      ?? 'IBM Plex Mono';
$accent1     = $theme['accent1']        ?? '#00e5ff';
$accent2     = $theme['accent2']        ?? '#7c3aed';
$bg          = $theme['bg']             ?? '#0a0a0f';

$fontMap = ['Syne'=>'Syne:wght@400;600;700;800','Space Grotesk'=>'Space+Grotesk:wght@700;800','Outfit'=>'Outfit:wght@700;800','Plus Jakarta Sans'=>'Plus+Jakarta+Sans:wght@700;800','DM Sans'=>'DM+Sans:wght@700;800','Unbounded'=>'Unbounded:wght@700;800','IBM Plex Mono'=>'IBM+Plex+Mono:wght@400;600;700','JetBrains Mono'=>'JetBrains+Mono:wght@400;600','Fira Code'=>'Fira+Code:wght@400;600','Space Mono'=>'Space+Mono:wght@400;700','Roboto Mono'=>'Roboto+Mono:wght@400;600'];
$families = [];
if (isset($fontMap[$fontDisplay])) $families[] = 'family='.$fontMap[$fontDisplay];
if (isset($fontMap[$fontMono]) && $fontMono !== $fontDisplay) $families[] = 'family='.$fontMap[$fontMono];

$animDuration = match($theme['anim_speed']??'normal') { 'slow'=>'1s','fast'=>'0.3s',default=>'0.65s' };
$animKeyframe = match($theme['anim_type']??'fadeUp') {
    'fadeIn'=>'from{opacity:0}to{opacity:1}',
    'slideLeft'=>'from{opacity:0;transform:translateX(-30px)}to{opacity:1;transform:translateX(0)}',
    'zoom'=>'from{opacity:0;transform:scale(0.93)}to{opacity:1;transform:scale(1)}',
    default=>'from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}',
};

$navLabels = ['profil'=>'Profil','competences'=>'Compétences','projets'=>'Projets','stages'=>'Stages','veille'=>'Veille','synthese'=>'Synthèse','certifications'=>'Certifications','contact'=>'Contact'];
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= e($metaTitre) ?></title>
  <meta name="description" content="<?= e($profil['meta_desc']??'Portfolio BTS SIO') ?>">
  <?php if(!empty($theme['favicon_url'])): ?><link rel="icon" href="<?= e($theme['favicon_url']) ?>" type="image/png"><?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <?php if($families): ?><link href="https://fonts.googleapis.com/css2?<?= implode('&',$families) ?>&display=swap" rel="stylesheet"><?php endif; ?>
  <link rel="stylesheet" href="/public/css/base.css">
  <link rel="stylesheet" href="/public/css/layout.css">
  <link rel="stylesheet" href="/public/css/components.css">
  <link rel="stylesheet" href="/public/css/extras.css">
  <style>
    :root{--accent:<?= e($accent1) ?>;--accent2:<?= e($accent2) ?>;--bg:<?= e($bg) ?>;--display:'<?= e($fontDisplay) ?>',sans-serif;--mono:'<?= e($fontMono) ?>',monospace}
    @keyframes anim-in{<?= $animKeyframe ?>}
    .anim-fadeup.visible{animation:anim-in <?= $animDuration ?> ease forwards}
  </style>
</head>
<body class="<?= !empty($theme['grain'])?'grain':'' ?>">

<nav class="nav">
  <div class="nav-logo">
    <?php if(!empty($theme['logo_url'])): ?><img src="<?= e($theme['logo_url']) ?>" alt="Logo">
    <?php elseif(!empty($theme['logo_texte'])): ?><?= e($theme['logo_texte']) ?>
    <?php else: ?><?= e(strtoupper(($profil['prenom'][0]??'J').($profil['nom'][0]??'D'))) ?>.dev<?php endif; ?>
  </div>
  <ul class="nav-links">
    <?php foreach($sectionsOrdre as $s):
      $slug = $s['slug'];
      $label = $navLabels[$slug] ?? ($customMap[$slug]['titre'] ?? ucfirst($slug));
    ?><li><a href="#<?= e($slug) ?>"><?= e($label) ?></a></li><?php endforeach; ?>
  </ul>
  <div class="nav-right">
    <a href="/veille.php" class="nav-badge" style="border-color:rgba(124,58,237,0.6);color:#a78bfa;text-decoration:none;transition:border-color 0.2s" title="Veille Technologique"> Veille Technologique</a>
    <div class="nav-badge">BTS SIO — <?= e($profil['option_bts']??'SLAM') ?></div>
    <div class="nav-toggle" aria-label="Menu"><span></span><span></span><span></span></div>
  </div>
</nav>

<?php require __DIR__ . '/public/sections/hero.php'; ?>
<div class="section-divider"></div>

<?php $ctr = 1; foreach($sectionsOrdre as $sd):
  $slug = $sd['slug'];
  if(str_starts_with($slug,'custom_') && isset($customMap[$slug])):
    $section = $customMap[$slug]; $numero = str_pad($ctr+1,2,'0',STR_PAD_LEFT);
    require __DIR__.'/public/sections/custom.php';
    echo '<div class="section-divider"></div>';
  else: switch($slug):
    case 'profil': require __DIR__.'/public/sections/about.php'; echo '<div class="section-divider"></div>'; break;
    case 'competences': if(!empty($competences)){require __DIR__.'/public/sections/competences.php';echo '<div class="section-divider"></div>';} break;
    case 'projets': require __DIR__.'/public/sections/projets.php'; echo '<div class="section-divider"></div>'; break;
    case 'stages': if(!empty($experiences)){require __DIR__.'/public/sections/experiences.php';echo '<div class="section-divider"></div>';} break;
    case 'veille': if(!empty($veille)){require __DIR__.'/public/sections/veille.php';echo '<div class="section-divider"></div>';} break;
    case 'synthese': if(!empty($synthese)){require __DIR__.'/public/sections/synthese.php';echo '<div class="section-divider"></div>';} break;
    case 'certifications': if(!empty($certifications)){require __DIR__.'/public/sections/certifications.php';echo '<div class="section-divider"></div>';} break;
    case 'contact': require __DIR__.'/public/sections/contact.php'; break;
  endswitch; endif;
  $ctr++;
endforeach; ?>

<footer class="footer">
  <div>
    <?php if(!empty($theme['footer_texte'])): ?>
      <?= e($theme['footer_texte']) ?>
    <?php else: ?>
      &copy; <?= date('Y') ?> — <span class="footer-accent"><?= e(($profil['prenom']??'').' '.($profil['nom']??'')) ?></span>
    <?php endif; ?>
  </div>
  <div style="font-family:var(--mono);font-size:0.68rem">
    <?php if(!empty($theme['footer_sous_texte'])): ?>
      <?= e($theme['footer_sous_texte']) ?>
    <?php else: ?>
      BTS SIO — <?= e($profil['option_bts']??'SLAM') ?>
    <?php endif; ?>
  </div>
</footer>

<script>
  window.THEME_ACCENT1='<?= e($accent1) ?>';window.THEME_ACCENT2='<?= e($accent2) ?>';window.THEME_BG='<?= e($bg) ?>';
  window.THEME_ANIMATIONS=<?= !empty($theme['animations'])?'true':'false' ?>;
  window.THEME_CURSOR='<?= e($theme['curseur_style']??'default') ?>';
  window.THEME_MODE_CLAIR=<?= !empty($theme['mode_clair'])?'true':'false' ?>;
</script>
<script src="/public/js/main.js"></script>
<script src="/public/js/portfolio.js"></script>
<script src="/public/js/extras.js"></script>
</body>
</html>

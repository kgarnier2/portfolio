<?php
/**
 * veille.php — Page dédiée à la veille technologique (100% BDD)
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/maintenance.php';
require_once __DIR__ . '/includes/stats.php';

$db = getDB();
recordVisit('/veille');

$profil = $db->query('SELECT * FROM profil LIMIT 1')->fetch() ?: [];
$theme  = $db->query('SELECT * FROM theme WHERE id = 1')->fetch() ?: [];

// Config veille
$cfg = [];
try {
    $rows = $db->query('SELECT cle, valeur FROM veille_config')->fetchAll();
    foreach ($rows as $r) $cfg[$r['cle']] = $r['valeur'];
} catch (\Throwable $e) {}

// Articles sources (visibles)
$sources = [];
try {
    $sources = $db->query('SELECT * FROM veille WHERE visible=1 ORDER BY date_pub DESC, id DESC')->fetchAll();
} catch (\Throwable $e) {}

// Articles éditoriaux (visibles)
$editoriaux = [];
try {
    $editoriaux = $db->query('SELECT * FROM veille_editoriale WHERE visible=1 ORDER BY ordre, id')->fetchAll();
} catch (\Throwable $e) {}

// Sections personnalisées (visibles)
$sections = [];
try {
    $rows = $db->query('SELECT * FROM veille_sections WHERE visible=1 ORDER BY position, ordre, id')->fetchAll();
    foreach ($rows as $r) {
        $r['contenu_decoded'] = json_decode($r['contenu'] ?? '{}', true) ?: [];
        $sections[$r['position']][] = $r;
    }
} catch (\Throwable $e) {}

function renderSection(array $s): string {
    $d = $s['contenu_decoded'];
    $titre = e($s['titre']);
    $icone = $s['icone'] ? e($s['icone']) . ' ' : '';
    $out = '<div class="vt-custom-section">';
    $out .= '<h3 class="vt-custom-title">' . $icone . $titre . '</h3>';

    switch($s['type']) {
        case 'texte':
            $out .= '<div class="vt-custom-texte">' . textToHtml($d['texte'] ?? '') . '</div>';
            break;

        case 'liste':
            $style = $d['style'] ?? 'bullet';
            $markers = ['bullet'=>'•','check'=>'✅','arrow'=>'→','number'=>''];
            $marker  = $markers[$style] ?? '•';
            $items   = $d['items'] ?? [];
            $out .= '<ul class="vt-custom-liste" data-style="'.$style.'">';
            foreach ($items as $i => $item) {
                $num = $style === 'number' ? ($i+1).'. ' : $marker.' ';
                $out .= '<li>' . ($style === 'number' ? '' : '<span class="vt-liste-marker">'.$marker.'</span>') . e($item) . '</li>';
            }
            $out .= '</ul>';
            break;

        case 'tableau':
            $cols  = $d['colonnes'] ?? [];
            $lignes = $d['lignes']  ?? [];
            if ($cols || $lignes) {
                $out .= '<div class="vt-custom-table-wrap"><table class="vt-custom-table"><thead><tr>';
                foreach ($cols as $col) $out .= '<th>' . e($col) . '</th>';
                $out .= '</tr></thead><tbody>';
                foreach ($lignes as $row) {
                    $out .= '<tr>';
                    foreach ((array)$row as $cell) $out .= '<td>' . e($cell) . '</td>';
                    $out .= '</tr>';
                }
                $out .= '</tbody></table></div>';
            }
            break;

        case 'citation':
            $style = $d['style'] ?? 'accent';
            $out .= '<blockquote class="vt-custom-citation vt-cit-'.$style.'">';
            $out .= '<div class="vt-cit-texte">'.e($d['texte'] ?? '').'</div>';
            if (!empty($d['auteur'])) $out .= '<div class="vt-cit-auteur">— '.e($d['auteur']).'</div>';
            $out .= '</blockquote>';
            break;

        case 'chiffres':
            $chiffres = $d['chiffres'] ?? [];
            $out .= '<div class="vt-custom-chiffres">';
            foreach ($chiffres as $c) {
                $out .= '<div class="vt-chiffre">';
                $out .= '<div class="vt-chiffre-val">'.e($c['val'] ?? '').'</div>';
                $out .= '<div class="vt-chiffre-label">'.e($c['label'] ?? '').'</div>';
                if (!empty($c['sub'])) $out .= '<div class="vt-chiffre-sub">'.e($c['sub']).'</div>';
                $out .= '</div>';
            }
            $out .= '</div>';
            break;

        case 'timeline':
            $events = $d['events'] ?? [];
            $out .= '<div class="vt-custom-timeline">';
            foreach ($events as $ev) {
                $out .= '<div class="vt-tl-event">';
                $out .= '<div class="vt-tl-date">'.e($ev['date'] ?? '').'</div>';
                $out .= '<div class="vt-tl-dot"></div>';
                $out .= '<div class="vt-tl-content"><div class="vt-tl-titre">'.e($ev['titre'] ?? '').'</div>';
                if (!empty($ev['desc'])) $out .= '<div class="vt-tl-desc">'.e($ev['desc']).'</div>';
                $out .= '</div></div>';
            }
            $out .= '</div>';
            break;

        case 'liens':
            $liens = $d['liens'] ?? [];
            $out .= '<div class="vt-custom-liens">';
            foreach ($liens as $l) {
                if (empty($l['url'])) continue;
                $out .= '<a href="'.e($l['url']).'" target="_blank" rel="noopener" class="vt-lien-card">';
                $out .= '<div class="vt-lien-label">'.e($l['label'] ?: $l['url']).'</div>';
                if (!empty($l['desc'])) $out .= '<div class="vt-lien-desc">'.e($l['desc']).'</div>';
                $out .= '<div class="vt-lien-arrow">→</div>';
                $out .= '</a>';
            }
            $out .= '</div>';
            break;

        case 'code':
            $lang     = preg_replace('/[^a-z0-9\-]/', '', $d['lang'] ?? 'javascript');
            $filename = $d['filename'] ?? '';
            $showLines = ($d['lines'] ?? '1') === '1';
            $code     = $d['code'] ?? '';
            $out .= '<div class="vt-custom-code">';
            $out .= '<div class="vt-code-header">';
            $out .= '<div class="vt-code-dots"><span></span><span></span><span></span></div>';
            if ($filename) $out .= '<div class="vt-code-filename">'.e($filename).'</div>';
            $out .= '<div class="vt-code-lang">'.e($lang).'</div>';
            $out .= '<button class="vt-code-copy" onclick="copyCode(this)" data-code="'.htmlspecialchars($code, ENT_QUOTES).'">⎘ Copier</button>';
            $out .= '</div>';
            $lines = explode("
", $code);
            $out .= '<div class="vt-code-scroll"><table class="vt-code-table"><tbody>';
            foreach ($lines as $i => $line) {
                $out .= '<tr>';
                if ($showLines) $out .= '<td class="vt-code-ln">'.($i+1).'</td>';
                $out .= '<td class="vt-code-line"><code class="language-'.$lang.'">'.htmlspecialchars($line).'</code></td>';
                $out .= '</tr>';
            }
            $out .= '</tbody></table></div>';
            $out .= '</div>';
            break;

        case 'html':
            // HTML brut — même comportement que custom.php section
            $out .= '<div class="custom-html-section">';
            $out .= $d['html'] ?? '';
            $out .= '</div>';
            break;
    }

    $out .= '</div>';
    return $out;
}

function renderSectionsAt(array $sections, string $position): string {
    if (empty($sections[$position])) return '';
    $out = '';
    foreach ($sections[$position] as $s) {
        $out .= renderSection($s);
    }
    return $out;
}

// Theme vars
$fontDisplay = $theme['font_display'] ?? 'Syne';
$fontMono    = $theme['font_mono']    ?? 'IBM Plex Mono';
$accent1     = $theme['accent1']      ?? '#00e5ff';
$accent2     = $theme['accent2']      ?? '#7c3aed';
$bg          = $theme['bg']           ?? '#0a0a0f';

$fontMap = ['Syne'=>'Syne:wght@400;600;700;800','Space Grotesk'=>'Space+Grotesk:wght@700;800','Outfit'=>'Outfit:wght@700;800','Plus Jakarta Sans'=>'Plus+Jakarta+Sans:wght@700;800','DM Sans'=>'DM+Sans:wght@700;800','Unbounded'=>'Unbounded:wght@700;800','IBM Plex Mono'=>'IBM+Plex+Mono:wght@400;600;700','JetBrains Mono'=>'JetBrains+Mono:wght@400;600','Fira Code'=>'Fira+Code:wght@400;600','Space Mono'=>'Space+Mono:wght@400;700','Roboto Mono'=>'Roboto+Mono:wght@400;600'];
$families = [];
if (isset($fontMap[$fontDisplay])) $families[] = 'family='.$fontMap[$fontDisplay];
if (isset($fontMap[$fontMono]) && $fontMono !== $fontDisplay) $families[] = 'family='.$fontMap[$fontMono];

// Données page
$sujet          = $cfg['sujet']            ?? "L'Intelligence Artificielle dans le développement web";
$periode        = $cfg['periode']          ?? '2024–2025';
$introTitre     = $cfg['intro_titre']      ?? 'Pourquoi cette thématique ?';
$introTexte     = $cfg['intro_texte']      ?? '';
$conclusionTitre= $cfg['conclusion_titre'] ?? 'Synthèse & Conclusion';
$conclusionTexte= $cfg['conclusion_texte'] ?? '';

$nbThemes = count($editoriaux) ?: (int)($cfg['nb_themes'] ?? 5);
$nom      = trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? ''));

// Convertit le texte (sauts de ligne) en paragraphes HTML
function textToHtml(string $text): string {
    $paras = preg_split('/\n{2,}/', trim($text));
    return implode('', array_map(fn($p) => '<p>' . nl2br(e(trim($p))) . '</p>', array_filter($paras, 'strlen')));
}
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Veille Technologique — <?= e($sujet) ?></title>
  <meta name="description" content="Veille technologique : <?= e($sujet) ?> — <?= e($nom) ?>">
  <?php if(!empty($theme['favicon_url'])): ?><link rel="icon" href="<?= e($theme['favicon_url']) ?>" type="image/png"><?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <?php if($families): ?><link href="https://fonts.googleapis.com/css2?<?= implode('&', $families) ?>&display=swap" rel="stylesheet"><?php endif; ?>
  <link rel="stylesheet" href="/public/css/base.css">
  <link rel="stylesheet" href="/public/css/layout.css">
  <link rel="stylesheet" href="/public/css/components.css">
  <link rel="stylesheet" href="/public/css/extras.css">
  <style>
    :root{--accent:<?= e($accent1) ?>;--accent2:<?= e($accent2) ?>;--bg:<?= e($bg) ?>;--display:'<?= e($fontDisplay) ?>',sans-serif;--mono:'<?= e($fontMono) ?>',monospace}

    /* ── Hero ── */
    .vt-hero{min-height:60vh;display:flex;align-items:center;padding:8rem 3rem 4rem;position:relative;overflow:hidden;
      background:radial-gradient(ellipse 90% 70% at 60% 30%,rgba(124,58,237,0.12) 0%,transparent 60%),
                 radial-gradient(ellipse 60% 80% at 10% 80%,rgba(0,229,255,0.07) 0%,transparent 60%)}
    .vt-hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(124,58,237,0.04)1px,transparent 1px),linear-gradient(90deg,rgba(124,58,237,0.04)1px,transparent 1px);background-size:50px 50px;mask-image:radial-gradient(ellipse at center,black 30%,transparent 80%)}
    .vt-hero-content{position:relative;z-index:1;max-width:860px}
    .vt-back{display:inline-flex;align-items:center;gap:0.5rem;font-family:var(--mono);font-size:0.72rem;color:var(--muted);letter-spacing:0.12em;text-transform:uppercase;margin-bottom:2rem;transition:color 0.2s;animation:fadeUp 0.5s ease 0.1s both}
    .vt-back:hover{color:var(--accent)}
    .vt-back::before{content:'←'}
    .vt-label{display:inline-flex;align-items:center;gap:0.6rem;font-family:var(--mono);font-size:0.72rem;color:var(--accent2);letter-spacing:0.2em;text-transform:uppercase;margin-bottom:1.5rem;animation:fadeUp 0.5s ease 0.2s both}
    .vt-dot{width:6px;height:6px;border-radius:50%;background:var(--accent2);box-shadow:0 0 8px var(--accent2);animation:pulse-dot 2s infinite}
    @keyframes pulse-dot{0%,100%{opacity:1}50%{opacity:0.4}}
    .vt-hero-title{font-size:clamp(2.2rem,5vw,4.5rem);font-weight:800;line-height:1;letter-spacing:-0.03em;margin-bottom:1.5rem;animation:fadeUp 0.6s ease 0.3s both}
    .vt-hero-title span{-webkit-text-stroke:1px var(--accent2);color:transparent;display:block}
    .vt-hero-sub{font-family:var(--mono);font-size:0.82rem;color:var(--muted);line-height:1.8;max-width:580px;margin-bottom:2.5rem;animation:fadeUp 0.6s ease 0.4s both}
    .vt-stats{display:flex;gap:3rem;flex-wrap:wrap;animation:fadeUp 0.6s ease 0.55s both}
    .vt-stat-val{font-size:2rem;font-weight:800;color:var(--accent);line-height:1}
    .vt-stat-lbl{font-family:var(--mono);font-size:0.63rem;color:var(--muted);letter-spacing:0.1em;text-transform:uppercase;margin-top:0.3rem}

    /* ── Sections ── */
    .vt-wrap{max-width:1200px;margin:0 auto;padding:0 3rem}
    .vt-section{padding:4rem 0 5rem}
    .vt-sec-hdr{display:flex;align-items:baseline;gap:1.5rem;margin-bottom:3rem}
    .vt-sec-num{font-family:var(--mono);font-size:0.7rem;color:var(--accent2);letter-spacing:0.2em;flex-shrink:0}
    .vt-sec-title{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:800;letter-spacing:-0.02em}
    .vt-sec-line{flex:1;height:1px;background:var(--border);max-width:200px;margin-left:auto}

    /* ── Intro ── */
    .vt-intro-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start}
    .vt-intro-text p{font-family:var(--mono);font-size:0.82rem;color:var(--muted);line-height:1.9;margin-bottom:1rem}
    .vt-intro-text p:last-child{margin-bottom:0}
    .vt-topics{display:flex;flex-direction:column;gap:0.7rem}
    .vt-topic{display:flex;align-items:center;gap:1rem;padding:1rem 1.4rem;background:var(--surface);border:1px solid var(--border);transition:border-color 0.3s}
    .vt-topic:hover{border-color:rgba(124,58,237,0.35)}
    .vt-topic-icon{font-size:1.2rem;flex-shrink:0}
    .vt-topic-name{font-family:var(--mono);font-size:0.78rem;font-weight:600}
    .vt-topic-sub{font-family:var(--mono);font-size:0.66rem;color:var(--muted)}

    /* ── Cards sources ── */
    .vt-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
    .vt-card{background:var(--surface);border:1px solid var(--border);padding:1.8rem;display:flex;flex-direction:column;gap:0.9rem;transition:border-color 0.3s,transform 0.3s;position:relative;overflow:hidden}
    .vt-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent2),var(--accent));transform:scaleX(0);transform-origin:left;transition:transform 0.4s}
    .vt-card:hover::before{transform:scaleX(1)}
    .vt-card:hover{border-color:rgba(124,58,237,0.25);transform:translateY(-4px)}
    .vt-card-cat{display:inline-flex;font-family:var(--mono);font-size:0.6rem;color:var(--accent2);background:rgba(124,58,237,0.08);border:1px solid rgba(124,58,237,0.18);padding:0.2rem 0.6rem;letter-spacing:0.1em;text-transform:uppercase;width:fit-content}
    .vt-card-title{font-size:0.95rem;font-weight:700;line-height:1.35}
    .vt-card-summary{font-family:var(--mono);font-size:0.76rem;color:var(--muted);line-height:1.75;flex:1}
    .vt-card-footer{display:flex;justify-content:space-between;align-items:center;padding-top:0.9rem;border-top:1px solid var(--border);margin-top:auto}
    .vt-card-meta{font-family:var(--mono);font-size:0.6rem;color:var(--muted)}
    .vt-card-link a{font-family:var(--mono);font-size:0.65rem;color:var(--accent);transition:gap 0.2s;display:inline-flex;align-items:center;gap:0.3rem}
    .vt-card-link a:hover{gap:0.6rem}

    /* ── Éditoriaux ── */
    .vt-editorial{background:var(--surface);border:1px solid var(--border);padding:2.5rem;margin-bottom:1.5rem;display:grid;grid-template-columns:60px 1fr;gap:2rem;align-items:start;transition:border-color 0.3s}
    .vt-editorial:hover{border-color:rgba(0,229,255,0.18)}
    .vt-ed-num{font-family:var(--mono);font-size:2rem;font-weight:800;color:var(--border);line-height:1}
    .vt-ed-cat{font-family:var(--mono);font-size:0.62rem;color:var(--accent);letter-spacing:0.15em;text-transform:uppercase;margin-bottom:0.5rem}
    .vt-ed-title{font-size:1.1rem;font-weight:700;margin-bottom:0.9rem;line-height:1.3}
    .vt-ed-body p{font-family:var(--mono);font-size:0.8rem;color:var(--muted);line-height:1.85;margin-bottom:0.9rem}
    .vt-ed-body p:last-child{margin-bottom:0}
    .vt-ed-tags{display:flex;flex-wrap:wrap;gap:0.4rem;margin-top:1rem}
    .vt-tag{font-family:var(--mono);font-size:0.6rem;padding:0.2rem 0.5rem;background:rgba(0,229,255,0.06);border:1px solid rgba(0,229,255,0.14);color:var(--accent)}

    /* ── Conclusion ── */
    .vt-conclu{background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(0,229,255,0.04));border:1px solid rgba(124,58,237,0.2);padding:3rem}
    .vt-conclu h3{font-size:1.4rem;font-weight:800;margin-bottom:1.2rem}
    .vt-conclu p{font-family:var(--mono);font-size:0.82rem;color:var(--muted);line-height:1.9;margin-bottom:0.9rem}
    .vt-conclu p:last-child{margin-bottom:0}

    /* ── Sections personnalisées ── */
    .vt-custom-section{background:var(--surface);border:1px solid var(--border);padding:2.5rem;margin-bottom:2rem}
    .vt-custom-title{font-size:1.3rem;font-weight:800;margin-bottom:1.5rem;padding-bottom:0.8rem;border-bottom:1px solid var(--border)}

    /* Texte */
    .vt-custom-texte p{font-family:var(--mono);font-size:0.82rem;color:var(--muted);line-height:1.9;margin-bottom:0.9rem}
    .vt-custom-texte p:last-child{margin-bottom:0}

    /* Liste */
    .vt-custom-liste{list-style:none;display:flex;flex-direction:column;gap:0.6rem;padding:0}
    .vt-custom-liste li{font-family:var(--mono);font-size:0.82rem;color:var(--muted);line-height:1.7;display:flex;align-items:baseline;gap:0.7rem;padding:0.5rem 0.8rem;border-left:2px solid var(--border);transition:border-color 0.2s}
    .vt-custom-liste li:hover{border-left-color:var(--accent2)}
    .vt-liste-marker{color:var(--accent2);flex-shrink:0;font-size:0.9rem}
    .vt-custom-liste[data-style="check"] li{border-left-color:rgba(16,185,129,0.3)}
    .vt-custom-liste[data-style="arrow"] .vt-liste-marker{color:var(--accent)}

    /* Tableau */
    .vt-custom-table-wrap{overflow-x:auto}
    .vt-custom-table{width:100%;border-collapse:collapse;font-family:var(--mono);font-size:0.78rem}
    .vt-custom-table th{padding:0.7rem 1rem;background:rgba(124,58,237,0.1);color:var(--accent2);font-weight:700;text-align:left;border-bottom:1px solid rgba(124,58,237,0.2);letter-spacing:0.05em;font-size:0.72rem;text-transform:uppercase}
    .vt-custom-table td{padding:0.65rem 1rem;color:var(--muted);border-bottom:1px solid var(--border)}
    .vt-custom-table tr:hover td{background:rgba(255,255,255,0.02);color:var(--text)}

    /* Citation */
    .vt-custom-citation{margin:0;padding:1.5rem 2rem;position:relative;border-left:3px solid}
    .vt-custom-citation::before{content:'"';position:absolute;top:-0.5rem;left:1.2rem;font-size:3rem;font-weight:800;opacity:0.15;line-height:1}
    .vt-cit-accent {border-left-color:var(--accent);background:rgba(0,229,255,0.04)}
    .vt-cit-accent2 {border-left-color:var(--accent2);background:rgba(124,58,237,0.05)}
    .vt-cit-warning {border-left-color:#f59e0b;background:rgba(245,158,11,0.05)}
    .vt-cit-success {border-left-color:#10b981;background:rgba(16,185,129,0.05)}
    .vt-cit-texte{font-size:1rem;font-weight:600;line-height:1.65;margin-bottom:0.8rem}
    .vt-cit-auteur{font-family:var(--mono);font-size:0.72rem;color:var(--muted)}

    /* Chiffres */
    .vt-custom-chiffres{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.5rem}
    .vt-chiffre{text-align:center;padding:1.5rem 1rem;background:var(--surface2);border:1px solid var(--border)}
    .vt-chiffre-val{font-size:2.4rem;font-weight:800;color:var(--accent);line-height:1;margin-bottom:0.4rem}
    .vt-chiffre-label{font-family:var(--mono);font-size:0.75rem;font-weight:600;margin-bottom:0.3rem}
    .vt-chiffre-sub{font-family:var(--mono);font-size:0.62rem;color:var(--muted)}

    /* Timeline */
    .vt-custom-timeline{display:flex;flex-direction:column;gap:0}
    .vt-tl-event{display:grid;grid-template-columns:120px 24px 1fr;gap:1rem;align-items:start;padding:0.8rem 0}
    .vt-tl-date{font-family:var(--mono);font-size:0.75rem;font-weight:700;color:var(--accent2);text-align:right;padding-top:0.15rem}
    .vt-tl-dot{width:12px;height:12px;border-radius:50%;background:var(--accent2);border:2px solid var(--accent2);margin-top:0.2rem;position:relative;box-shadow:0 0 8px rgba(124,58,237,0.4)}
    .vt-tl-event:not(:last-child) .vt-tl-dot::after{content:'';position:absolute;top:12px;left:50%;transform:translateX(-50%);width:1px;height:calc(100% + 1.6rem);background:var(--border)}
    .vt-tl-titre{font-size:0.9rem;font-weight:700;margin-bottom:0.25rem}
    .vt-tl-desc{font-family:var(--mono);font-size:0.75rem;color:var(--muted);line-height:1.7}

    /* Liens */
    .vt-custom-liens{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem}
    .vt-lien-card{display:flex;flex-direction:column;gap:0.4rem;padding:1.2rem 1.4rem;background:var(--surface2);border:1px solid var(--border);transition:border-color 0.25s,transform 0.25s;text-decoration:none;position:relative}
    .vt-lien-card:hover{border-color:rgba(0,229,255,0.3);transform:translateY(-2px)}
    .vt-lien-label{font-family:var(--mono);font-size:0.82rem;font-weight:700;color:var(--accent)}
    .vt-lien-desc{font-family:var(--mono);font-size:0.72rem;color:var(--muted);line-height:1.6;flex:1}
    .vt-lien-arrow{font-family:var(--mono);font-size:0.72rem;color:var(--accent);margin-top:auto;transition:transform 0.2s}
    .vt-lien-card:hover .vt-lien-arrow{transform:translateX(4px)}


    /* ── Blocs de code ── */
    .vt-custom-code{background:#0d0d14;border:1px solid rgba(255,255,255,0.08);overflow:hidden;font-family:var(--mono)}
    .vt-code-header{display:flex;align-items:center;gap:0.8rem;padding:0.65rem 1rem;background:rgba(255,255,255,0.04);border-bottom:1px solid rgba(255,255,255,0.06)}
    .vt-code-dots{display:flex;gap:0.35rem}
    .vt-code-dots span{width:10px;height:10px;border-radius:50%}
    .vt-code-dots span:nth-child(1){background:#ff5f57}
    .vt-code-dots span:nth-child(2){background:#febc2e}
    .vt-code-dots span:nth-child(3){background:#28c840}
    .vt-code-filename{font-size:0.72rem;color:rgba(255,255,255,0.5);flex:1}
    .vt-code-lang{font-size:0.62rem;color:rgba(255,255,255,0.3);letter-spacing:0.1em;text-transform:uppercase}
    .vt-code-copy{margin-left:auto;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.4);font-family:var(--mono);font-size:0.62rem;padding:0.2rem 0.6rem;cursor:pointer;transition:all 0.2s}
    .vt-code-copy:hover{background:rgba(0,229,255,0.1);border-color:rgba(0,229,255,0.3);color:var(--accent)}
    .vt-code-copy.copied{color:#28c840;border-color:#28c840}
    .vt-code-scroll{overflow-x:auto;padding:1rem 0}
    .vt-code-table{border-collapse:collapse;width:100%;min-width:100%}
    .vt-code-ln{padding:0 1rem 0 1.2rem;color:rgba(255,255,255,0.18);font-size:0.75rem;text-align:right;user-select:none;vertical-align:top;min-width:2.5rem}
    .vt-code-line{padding:0 1.5rem 0 0;vertical-align:top;white-space:pre}
    .vt-code-line code{font-size:0.8rem;line-height:1.65;color:#e2e8f0;white-space:pre;font-family:var(--mono)}
    /* Prism token colors */
    .token.comment,.token.prolog,.token.doctype,.token.cdata{color:#6b7280;font-style:italic}
    .token.keyword,.token.boolean,.token.null,.token.undefined{color:#a78bfa}
    .token.string,.token.attr-value,.token.char{color:#86efac}
    .token.number{color:#fb923c}
    .token.function,.token.method{color:#60a5fa}
    .token.class-name,.token.builtin{color:#f9a8d4}
    .token.tag,.token.selector{color:#f87171}
    .token.attr-name,.token.property{color:#7dd3fc}
    .token.operator,.token.punctuation{color:#94a3b8}
    .token.variable{color:#fcd34d}
    .token.regex,.token.important{color:#fb923c}
    .token.inserted{color:#86efac;background:rgba(134,239,172,0.1)}
    .token.deleted{color:#f87171;background:rgba(248,113,113,0.1)}

    /* ── Responsive ── */
    @media(max-width:900px){.vt-cards{grid-template-columns:1fr 1fr}.vt-intro-grid{grid-template-columns:1fr}}
    @media(max-width:600px){.vt-hero{padding:6rem 1.5rem 3rem}.vt-wrap{padding:0 1.5rem}.vt-cards{grid-template-columns:1fr}.vt-editorial{grid-template-columns:1fr;gap:0.5rem}.vt-ed-num{font-size:1.2rem}.vt-stats{gap:2rem}}
  </style>
</head>
<body class="<?= !empty($theme['grain'])?'grain':'' ?>">

<!-- NAV -->
<nav class="nav">
  <div class="nav-logo">
    <?php if(!empty($theme['logo_url'])): ?><img src="<?= e($theme['logo_url']) ?>" alt="Logo">
    <?php elseif(!empty($theme['logo_texte'])): ?><?= e($theme['logo_texte']) ?>
    <?php else: ?><?= e(strtoupper(($profil['prenom'][0]??'J').($profil['nom'][0]??'D'))) ?>.dev<?php endif; ?>
  </div>
  <ul class="nav-links">
    <li><a href="/">← Portfolio</a></li>
    <?php if($introTexte): ?><li><a href="#intro">Introduction</a></li><?php endif; ?>
    <?php if(!empty($sources)): ?><li><a href="#sources">Sources</a></li><?php endif; ?>
    <?php if(!empty($editoriaux)): ?><li><a href="#analyse">Analyses</a></li><?php endif; ?>
    <?php if($conclusionTexte): ?><li><a href="#conclusion">Conclusion</a></li><?php endif; ?>
  </ul>
  <div class="nav-right">
    <div class="nav-badge">Veille — IA & Dev Web</div>
    <div class="nav-toggle" aria-label="Menu"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- HERO -->
<section class="vt-hero">
  <div class="vt-hero-grid"></div>
  <div class="vt-hero-content">
    <a href="/" class="vt-back">Retour au portfolio</a>
    <div class="vt-label"><span class="vt-dot"></span>Veille Technologique</div>
    <h1 class="vt-hero-title">
      Intelligence<br>
      <span>Artificielle</span>
    </h1>
    <p class="vt-hero-sub"><?= e($sujet) ?></p>
    <div class="vt-stats">
      <div>
        <div class="vt-stat-val"><?= e($periode) ?></div>
        <div class="vt-stat-lbl">Période couverte</div>
      </div>
      <?php if($nbThemes): ?>
      <div>
        <div class="vt-stat-val"><?= (int)$nbThemes ?></div>
        <div class="vt-stat-lbl">Thèmes analysés</div>
      </div>
      <?php endif; ?>
      <?php if(!empty($sources)): ?>
      <div>
        <div class="vt-stat-val"><?= count($sources) ?></div>
        <div class="vt-stat-lbl">Sources</div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- INTRODUCTION -->
<?php if($introTexte || $introTitre): ?>
<div class="vt-wrap" id="intro">
  <div class="vt-section">
    <div class="vt-intro-grid">
      <div class="vt-intro-text">
        <h2 style="font-size:1.8rem;font-weight:800;margin-bottom:1.2rem"><?= e($introTitre) ?></h2>
        <?= textToHtml($introTexte) ?>
      </div>
      <?php if(!empty($editoriaux)): ?>
      <div class="vt-topics">
        <?php foreach($editoriaux as $ed): ?>
        <div class="vt-topic">
          <div class="vt-topic-icon"><?= mb_substr($ed['categorie'], 0, 2) ?></div>
          <div>
            <div class="vt-topic-name"><?= e($ed['titre']) ?></div>
            <div class="vt-topic-sub"><?= e($ed['categorie']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
    <?php echo renderSectionsAt($sections, 'apres_intro'); ?>
</div>
<div class="section-divider"></div>
<?php endif; ?>

<!-- ARTICLES SOURCES -->
<?php if(!empty($sources)): ?>
<div class="vt-wrap" id="sources">
  <div class="vt-section">
    <div class="vt-sec-hdr">
      <span class="vt-sec-num">01</span>
      <h2 class="vt-sec-title">Sources & Articles</h2>
      <div class="vt-sec-line"></div>
    </div>
    <div class="vt-cards">
      <?php foreach($sources as $src): ?>
      <div class="vt-card">
        <div class="vt-card-cat"><?= e($src['categorie'] ?? 'IA') ?></div>
        <div class="vt-card-title"><?= e($src['titre'] ?? '') ?></div>
        <?php if(!empty($src['resume'])): ?>
          <div class="vt-card-summary"><?= e($src['resume']) ?></div>
        <?php endif; ?>
        <div class="vt-card-footer">
          <div class="vt-card-meta">
            <?= e($src['source'] ?? '') ?>
            <?php if(!empty($src['date_pub'])): ?><br><?= e(date('d/m/Y', strtotime($src['date_pub']))) ?><?php endif; ?>
          </div>
          <?php if(!empty($src['lien'])): ?>
          <div class="vt-card-link"><a href="<?= e($src['lien']) ?>" target="_blank" rel="noopener">Lire →</a></div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php echo renderSectionsAt($sections, 'apres_sources'); ?>
</div>
<div class="section-divider"></div>
<?php endif; ?>

<!-- ANALYSES ÉDITORIALES -->
<?php if(!empty($editoriaux)): ?>
<div class="vt-wrap" id="analyse">
  <div class="vt-section">
    <div class="vt-sec-hdr">
      <span class="vt-sec-num"><?= empty($sources) ? '01' : '02' ?></span>
      <h2 class="vt-sec-title">Analyse Thématique</h2>
      <div class="vt-sec-line"></div>
    </div>

    <?php foreach($editoriaux as $i => $ed): ?>
    <div class="vt-editorial">
      <div class="vt-ed-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
      <div>
        <div class="vt-ed-cat"><?= e($ed['categorie']) ?></div>
        <div class="vt-ed-title"><?= e($ed['titre']) ?></div>
        <div class="vt-ed-body"><?= textToHtml($ed['contenu'] ?? '') ?></div>
        <?php if(!empty($ed['tags'])): ?>
        <div class="vt-ed-tags">
          <?php foreach(explode(',', $ed['tags']) as $tag): $tag = trim($tag); if($tag): ?>
            <span class="vt-tag"><?= e($tag) ?></span>
          <?php endif; endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php echo renderSectionsAt($sections, 'apres_editoriale'); ?>
</div>
<div class="section-divider"></div>
<?php endif; ?>

<!-- CONCLUSION -->
<?php if($conclusionTexte || $conclusionTitre): ?>
<div class="vt-wrap" id="conclusion">
  <div class="vt-section">
    <div class="vt-sec-hdr">
      <span class="vt-sec-num">
        <?php
          $n = 1;
          if(!empty($sources)) $n++;
          if(!empty($editoriaux)) $n++;
          echo str_pad($n, 2, '0', STR_PAD_LEFT);
        ?>
      </span>
      <h2 class="vt-sec-title">Synthèse & Conclusion</h2>
      <div class="vt-sec-line"></div>
    </div>
    <div class="vt-conclu">
      <h3><?= e($conclusionTitre) ?></h3>
      <div><?= textToHtml($conclusionTexte) ?></div>
    </div>
    <?php echo renderSectionsAt($sections, 'avant_conclusion'); ?>
    <div style="margin-top:3rem;text-align:center">
      <a href="/" class="btn-secondary" style="display:inline-block">← Retour au portfolio</a>
    </div>
  </div>
</div>
<?php endif; ?>

<footer class="footer">
  <div>&copy; <?= date('Y') ?> — <span class="footer-accent"><?= e($nom) ?></span> · Veille Technologique</div>
  <div style="font-family:var(--mono);font-size:0.68rem"><?= e($profil['option_bts'] ?? 'BTS SIO SLAM') ?></div>
</footer>

<script>
  window.THEME_ACCENT1='<?= e($accent1) ?>';window.THEME_ACCENT2='<?= e($accent2) ?>';
  window.THEME_BG='<?= e($bg) ?>';window.THEME_ANIMATIONS=true;
  window.THEME_CURSOR='default';window.THEME_MODE_CLAIR=<?= !empty($theme['mode_clair'])?'true':'false' ?>;
</script>
<script src="/public/js/main.js"></script>
<script src="/public/js/extras.js"></script>

<!-- Prism.js coloration syntaxique -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" media="print" onload="this.media='all'">
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js" defer></script>
<script>
function copyCode(btn) {
  const code = btn.dataset.code;
  navigator.clipboard.writeText(code).then(() => {
    btn.textContent = '✓ Copié !';
    btn.classList.add('copied');
    setTimeout(() => { btn.textContent = '⎘ Copier'; btn.classList.remove('copied'); }, 2000);
  }).catch(() => {
    // Fallback
    const ta = document.createElement('textarea');
    ta.value = code; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    btn.textContent = '✓ Copié !'; btn.classList.add('copied');
    setTimeout(() => { btn.textContent = '⎘ Copier'; btn.classList.remove('copied'); }, 2000);
  });
}
// Re-highlight après chargement Prism
document.addEventListener('DOMContentLoaded', () => {
  if (window.Prism) Prism.highlightAll();
  else setTimeout(() => window.Prism && Prism.highlightAll(), 800);
});
</script>

</body>
</html>
<?php
/**
 * 404.php — Page d'erreur 404 personnalisée
 * Sur InfinityFree, configurez via .htaccess : ErrorDocument 404 /404.php
 */

http_response_code(404);

// Charger le profil et thème si possible
$profil = [];
$theme  = [];

try {
    require_once __DIR__ . '/config/db.php';
    require_once __DIR__ . '/includes/functions.php';
    $db     = getDB();
    $profil = $db->query('SELECT prenom, nom, option_bts FROM profil LIMIT 1')->fetch() ?: [];
    $row    = $db->query('SELECT accent1, accent2, bg, font_display, font_mono FROM theme WHERE id=1')->fetch() ?: [];
    $theme  = $row;
} catch (\Throwable $e) {
    // Si BDD inaccessible, valeurs par défaut
}

$accent1     = $theme['accent1']     ?? '#00e5ff';
$accent2     = $theme['accent2']     ?? '#7c3aed';
$bg          = $theme['bg']          ?? '#0a0a0f';
$fontDisplay = $theme['font_display'] ?? 'Syne';
$fontMono    = $theme['font_mono']    ?? 'IBM Plex Mono';
$nom         = trim(($profil['prenom'] ?? '') . ' ' . ($profil['nom'] ?? '')) ?: 'Portfolio BTS SIO';
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Page introuvable</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=<?= urlencode($fontDisplay) ?>:wght@700;800&family=<?= urlencode($fontMono) ?>:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --accent:  <?= htmlspecialchars($accent1) ?>;
      --accent2: <?= htmlspecialchars($accent2) ?>;
      --bg:      <?= htmlspecialchars($bg) ?>;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      background: var(--bg);
      color: #e4e4f0;
      font-family: '<?= htmlspecialchars($fontMono) ?>', monospace;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
      background-image:
        linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
      background-size: 60px 60px;
      position: relative;
      overflow: hidden;
    }

    /* Glow background */
    body::before {
      content: '';
      position: absolute;
      top: 20%; left: 50%;
      transform: translateX(-50%);
      width: 600px; height: 400px;
      background: radial-gradient(ellipse, rgba(124,58,237,0.08) 0%, transparent 70%);
      pointer-events: none;
    }

    .code {
      font-family: '<?= htmlspecialchars($fontDisplay) ?>', sans-serif;
      font-size: clamp(6rem, 20vw, 12rem);
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.04em;
      color: transparent;
      -webkit-text-stroke: 2px var(--accent);
      margin-bottom: 1rem;
      position: relative;
      animation: glitch 4s infinite;
    }

    @keyframes glitch {
      0%, 95%, 100% { text-shadow: none; }
      96% { text-shadow: -3px 0 var(--accent2); }
      97% { text-shadow: 3px 0 var(--accent); }
      98% { text-shadow: -3px 0 var(--accent2); }
      99% { text-shadow: none; }
    }

    .tag {
      font-size: 0.7rem;
      color: var(--accent);
      letter-spacing: 0.25em;
      text-transform: uppercase;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.8rem;
    }
    .tag::before, .tag::after {
      content: '';
      width: 2rem;
      height: 1px;
      background: var(--accent);
    }

    h1 {
      font-family: '<?= htmlspecialchars($fontDisplay) ?>', sans-serif;
      font-size: clamp(1.5rem, 4vw, 2.5rem);
      font-weight: 800;
      margin-bottom: 1rem;
      letter-spacing: -0.02em;
    }

    p {
      font-size: 0.88rem;
      color: #6b6b85;
      line-height: 1.8;
      max-width: 400px;
      margin-bottom: 2.5rem;
    }

    .actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn-primary {
      background: var(--accent);
      color: #0a0a0f;
      padding: 0.85rem 2rem;
      font-family: '<?= htmlspecialchars($fontDisplay) ?>', sans-serif;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      text-decoration: none;
      clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 0 100%);
      transition: opacity 0.2s;
    }
    .btn-primary:hover { opacity: 0.85; }

    .btn-secondary {
      background: transparent;
      color: #e4e4f0;
      padding: 0.85rem 2rem;
      font-family: '<?= htmlspecialchars($fontDisplay) ?>', sans-serif;
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      text-decoration: none;
      border: 1px solid rgba(255,255,255,0.12);
      clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 0 100%);
      transition: border-color 0.2s;
    }
    .btn-secondary:hover { border-color: var(--accent2); }

    .footer-note {
      position: absolute;
      bottom: 2rem;
      font-size: 0.68rem;
      color: #3a3a4a;
      letter-spacing: 0.15em;
    }

    /* Compteur de redirection */
    #redirect-count { color: var(--accent); }
  </style>
</head>
<body>

  <div class="code">404</div>

  <div class="tag">Erreur</div>

  <h1>Page introuvable</h1>

  <p>
    La page que vous cherchez n'existe pas ou a été déplacée.<br>
    Retournez à l'accueil du portfolio.
  </p>

  <div class="actions">
    <a href="/" class="btn-primary">← Retour à l'accueil</a>
    <a href="/#contact" class="btn-secondary">Me contacter</a>
  </div>

  <div class="footer-note">
    <?= htmlspecialchars($nom) ?> — BTS SIO
  </div>

</body>
</html>

<?php
/**
 * includes/maintenance.php
 * Version simplifiée sans dépendances externes
 */

function checkMaintenance(): void
{
    // Vérifier si admin connecté (session déjà démarrée par auth.php ou on la démarre)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Admin connecté → laisser passer
    if (!empty($_SESSION['admin_id'])) {
        return;
    }

    // Lire directement en BDD sans passer par getDB() pour éviter les conflits
    try {
        $row = getDB()->query(
            'SELECT maintenance, maintenance_msg FROM theme WHERE id = 1 LIMIT 1'
        )->fetch(PDO::FETCH_ASSOC);
    } catch (\Throwable $e) {
        return; // Si BDD inaccessible, on laisse le site s'afficher
    }

    if (empty($row) || (int)$row['maintenance'] !== 1) {
        return;
    }

    // Afficher la page de maintenance
    $msg = !empty($row['maintenance_msg'])
        ? $row['maintenance_msg']
        : 'Le site est en cours de maintenance. Revenez bientôt !';

    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');

    // On arrête tout et on affiche la page maintenance
    while (ob_get_level()) ob_end_clean();

    echo '<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Maintenance</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@800&family=IBM+Plex+Mono:wght@400&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#0a0a0f;color:#e4e4f0;font-family:"IBM Plex Mono",monospace;
     min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;
     background-image:linear-gradient(rgba(255,255,255,0.02)1px,transparent 1px),
                      linear-gradient(90deg,rgba(255,255,255,0.02)1px,transparent 1px);
     background-size:60px 60px}
.box{max-width:480px;padding:3rem 2rem}
.icon{font-size:4rem;margin-bottom:1.5rem}
h1{font-family:"Syne",sans-serif;font-size:2.5rem;font-weight:800;
   color:transparent;-webkit-text-stroke:1px #00e5ff;margin-bottom:1.2rem}
p{font-size:0.85rem;color:#6b6b85;line-height:1.9;margin-bottom:2rem}
.badge{display:inline-block;border:1px solid rgba(0,229,255,0.3);
       color:#00e5ff;padding:0.4rem 1.2rem;font-size:0.7rem;
       letter-spacing:0.2em;text-transform:uppercase}
</style>
</head>
<body>
<div class="box">
  <div class="icon">🚧</div>
  <h1>MAINTENANCE</h1>
  <p>' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</p>
  <div class="badge">Bientôt de retour</div>
</div>
</body>
</html>';
    exit;
}

checkMaintenance();

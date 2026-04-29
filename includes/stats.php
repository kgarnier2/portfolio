<?php
/**
 * includes/stats.php
 * Enregistrement anonymisé des visites + lecture stats admin
 */

function recordVisit(string $page = '/'): void {
    try {
        $db = getDB();
        $ipHash = hash('sha256', ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m-d'));
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300);
        $db->prepare('INSERT INTO statistiques (date_visite, page, ip_hash, user_agent) VALUES (CURDATE(), ?, ?, ?)')->execute([$page, $ipHash, $ua]);
    } catch (\Throwable $e) {}
}

function getStats(PDO $db): array {
    $aujourdhui = $db->query("SELECT COUNT(DISTINCT ip_hash) FROM statistiques WHERE date_visite = CURDATE()")->fetchColumn();
    $semaine    = $db->query("SELECT COUNT(DISTINCT ip_hash) FROM statistiques WHERE date_visite >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();
    $mois       = $db->query("SELECT COUNT(*) FROM statistiques WHERE date_visite >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
    $total      = $db->query("SELECT COUNT(*) FROM statistiques")->fetchColumn();
    $courbe     = $db->query("SELECT date_visite, COUNT(DISTINCT ip_hash) AS visiteurs FROM statistiques WHERE date_visite >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY date_visite ORDER BY date_visite ASC")->fetchAll();
    $topPages   = $db->query("SELECT page, COUNT(*) AS vues FROM statistiques WHERE date_visite >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY page ORDER BY vues DESC LIMIT 5")->fetchAll();
    return compact('aujourdhui','semaine','mois','total','courbe','topPages');
}

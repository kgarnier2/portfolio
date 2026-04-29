<?php
function apiGetStatistiques(PDO $db): never { require_once __DIR__.'/../../includes/stats.php'; jsonResponse(getStats($db)); }
function apiDeleteStatistiques(PDO $db): never { $db->exec('TRUNCATE TABLE statistiques'); jsonResponse(['ok'=>true]); }

<?php
function apiGetProfil(PDO $db): never { jsonResponse($db->query('SELECT * FROM profil LIMIT 1')->fetch() ?: new stdClass()); }
function apiPutProfil(PDO $db, array $body): never {
    $allowed = ['prenom','nom','option_bts','naissance','lycee','ville','dispo','accroche','bio','email','telephone','linkedin','github','cv_url','stat_annees','stat_projets','stat_stages','stat_certs','meta_titre','meta_desc','meta_keywords'];
    [$sets,$values] = buildUpdateClause($body,$allowed); $values[]=1;
    $db->prepare("UPDATE profil SET {$sets} WHERE id=?")->execute($values);
    jsonResponse(['ok'=>true]);
}

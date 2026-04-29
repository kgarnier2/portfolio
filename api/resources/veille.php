<?php
/**
 * api/resources/veille.php
 * Gestion complète : articles (veille), config page (veille_config), éditoriaux (veille_editoriale)
 */

/* ── Articles de veille ── */
function apiGetVeille(PDO $db): never {
    $s = $db->prepare('SELECT * FROM veille ORDER BY date_pub DESC, id DESC');
    $s->execute();
    jsonResponse($s->fetchAll());
}
function apiPostVeille(PDO $db, array $body): never {
    $s = $db->prepare('INSERT INTO veille (titre,categorie,resume,source,lien,date_pub,ordre,visible) VALUES (?,?,?,?,?,?,?,?)');
    $s->execute([
        $body['titre']    ?? '',
        $body['categorie']?? '🤖 Intelligence Artificielle',
        $body['resume']   ?? '',
        $body['source']   ?? '',
        $body['lien']     ?? '',
        $body['date_pub'] ?? null,
        (int)($body['ordre']  ?? 0),
        (int)($body['visible']?? 1),
    ]);
    jsonResponse(['ok' => true, 'id' => (int)$db->lastInsertId()]);
}
function apiPutVeille(PDO $db, array $body, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    [$sets, $values] = buildUpdateClause($body, ['titre','categorie','resume','source','lien','date_pub','visible','ordre']);
    $values[] = $id;
    $db->prepare("UPDATE veille SET {$sets} WHERE id=?")->execute($values);
    jsonResponse(['ok' => true]);
}
function apiDeleteVeille(PDO $db, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $db->prepare('DELETE FROM veille WHERE id=?')->execute([$id]);
    jsonResponse(['ok' => true]);
}

/* ── Config page veille (intro + conclusion + meta) ── */
function apiGetVeilleConfig(PDO $db): never {
    try {
        $rows = $db->query('SELECT cle, valeur FROM veille_config')->fetchAll();
        $cfg  = [];
        foreach ($rows as $r) $cfg[$r['cle']] = $r['valeur'];
        jsonResponse($cfg);
    } catch (\Throwable $e) { jsonResponse([]); }
}
function apiPutVeilleConfig(PDO $db, array $body): never {
    $allowed = ['sujet','periode','intro_titre','intro_texte','conclusion_titre','conclusion_texte','nb_themes'];
    foreach ($allowed as $cle) {
        if (array_key_exists($cle, $body)) {
            $db->prepare('INSERT INTO veille_config (cle,valeur) VALUES (?,?) ON DUPLICATE KEY UPDATE valeur=VALUES(valeur)')
               ->execute([$cle, $body[$cle]]);
        }
    }
    jsonResponse(['ok' => true]);
}

/* ── Articles éditoriaux ── */
function apiGetVeilleEditoriale(PDO $db): never {
    try {
        $s = $db->query('SELECT * FROM veille_editoriale ORDER BY ordre, id');
        jsonResponse($s->fetchAll());
    } catch (\Throwable $e) { jsonResponse([]); }
}
function apiPostVeilleEditoriale(PDO $db, array $body): never {
    $s = $db->prepare('INSERT INTO veille_editoriale (titre,categorie,contenu,tags,ordre,visible) VALUES (?,?,?,?,?,?)');
    $s->execute([
        $body['titre']    ?? 'Nouvel article éditorial',
        $body['categorie']?? '🤖 Intelligence Artificielle',
        $body['contenu']  ?? '',
        $body['tags']     ?? '',
        (int)($body['ordre']  ?? 0),
        (int)($body['visible']?? 1),
    ]);
    jsonResponse(['ok' => true, 'id' => (int)$db->lastInsertId()]);
}
function apiPutVeilleEditoriale(PDO $db, array $body, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    [$sets, $values] = buildUpdateClause($body, ['titre','categorie','contenu','tags','ordre','visible']);
    $values[] = $id;
    $db->prepare("UPDATE veille_editoriale SET {$sets} WHERE id=?")->execute($values);
    jsonResponse(['ok' => true]);
}
function apiDeleteVeilleEditoriale(PDO $db, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $db->prepare('DELETE FROM veille_editoriale WHERE id=?')->execute([$id]);
    jsonResponse(['ok' => true]);
}

/* ── Sections personnalisées ── */
function apiGetVeilleSections(PDO $db): never {
    try {
        $s = $db->query('SELECT * FROM veille_sections ORDER BY position, ordre, id');
        jsonResponse($s->fetchAll());
    } catch (\Throwable $e) { jsonResponse([]); }
}
function apiPostVeilleSection(PDO $db, array $body): never {
    $s = $db->prepare('INSERT INTO veille_sections (titre,type,contenu,position,ordre,visible,icone) VALUES (?,?,?,?,?,?,?)');
    $s->execute([
        $body['titre']    ?? 'Nouvelle section',
        $body['type']     ?? 'texte',
        $body['contenu']  ?? '{}',
        $body['position'] ?? 'apres_intro',
        (int)($body['ordre']  ?? 0),
        (int)($body['visible']?? 1),
        $body['icone']    ?? null,
    ]);
    jsonResponse(['ok' => true, 'id' => (int)$db->lastInsertId()]);
}
function apiPutVeilleSection(PDO $db, array $body, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    [$sets, $values] = buildUpdateClause($body, ['titre','type','contenu','position','ordre','visible','icone']);
    $values[] = $id;
    $db->prepare("UPDATE veille_sections SET {$sets} WHERE id=?")->execute($values);
    jsonResponse(['ok' => true]);
}
function apiDeleteVeilleSection(PDO $db, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $db->prepare('DELETE FROM veille_sections WHERE id=?')->execute([$id]);
    jsonResponse(['ok' => true]);
}

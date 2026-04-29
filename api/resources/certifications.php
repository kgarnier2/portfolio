<?php
function apiGetCertifications(PDO $db): never {
    $s = $db->prepare('SELECT * FROM certifications ORDER BY ordre,id');
    $s->execute();
    jsonResponse($s->fetchAll());
}
function apiPostCertifications(PDO $db, array $body): never {
    $s = $db->prepare('INSERT INTO certifications (emoji,nom,organisme,detail,media_type,media_url,ordre) VALUES (?,?,?,?,?,?,?)');
    $s->execute([
        $body['emoji']      ?? '🎓',
        $body['nom']        ?? '',
        $body['organisme']  ?? '',
        $body['detail']     ?? '',
        $body['media_type'] ?? 'none',
        $body['media_url']  ?? null,
        (int)($body['ordre'] ?? 0)
    ]);
    jsonResponse(['ok' => true, 'id' => (int)$db->lastInsertId()]);
}
function apiPutCertifications(PDO $db, array $body, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    [$sets, $values] = buildUpdateClause($body, ['emoji','nom','organisme','detail','media_type','media_url','ordre']);
    $values[] = $id;
    $db->prepare("UPDATE certifications SET {$sets} WHERE id=?")->execute($values);
    jsonResponse(['ok' => true]);
}
function apiDeleteCertifications(PDO $db, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $db->prepare('DELETE FROM certifications WHERE id=?')->execute([$id]);
    jsonResponse(['ok' => true]);
}
function apiUploadCertifMedia(PDO $db): never {
    requireLogin();
    if (empty($_FILES['file'])) jsonResponse(['error' => 'Aucun fichier'], 400);
    $file = $_FILES['file'];
    $mime = mime_content_type($file['tmp_name']);
    $allowed = ['image/jpeg','image/png','image/webp','image/gif','application/pdf'];
    if (!in_array($mime, $allowed, true)) jsonResponse(['error' => 'Type non autorisé'], 400);
    if ($file['size'] > 5 * 1024 * 1024) jsonResponse(['error' => 'Fichier trop lourd (max 5 Mo)'], 400);
    $ext  = $mime === 'application/pdf' ? 'pdf' : strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $name = 'cert_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = __DIR__ . '/../../uploads/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) jsonResponse(['error' => 'Erreur upload'], 500);
    jsonResponse(['ok' => true, 'path' => '/uploads/' . $name, 'type' => $mime === 'application/pdf' ? 'pdf' : 'image']);
}

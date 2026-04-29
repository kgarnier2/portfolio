<?php
/**
 * api/resources/sections.php
 * Ordre des sections + sections personnalisées
 */

function apiGetSectionsOrdre(PDO $db): never {
    $rows = $db->query('SELECT * FROM sections_ordre ORDER BY ordre ASC, id ASC')->fetchAll();
    jsonResponse($rows);
}

function apiPutSectionsOrdre(PDO $db, array $body): never {
    if (empty($body['sections']) || !is_array($body['sections'])) {
        jsonResponse(['error' => 'Format invalide'], 400);
    }
    $stmt = $db->prepare('UPDATE sections_ordre SET ordre = ?, visible = ? WHERE slug = ?');
    $db->beginTransaction();
    try {
        foreach ($body['sections'] as $s) {
            $stmt->execute([(int)($s['ordre'] ?? 0), (int)($s['visible'] ?? 1), $s['slug'] ?? '']);
        }
        $db->commit();
    } catch (\Throwable $e) { $db->rollBack(); throw $e; }
    jsonResponse(['ok' => true]);
}

function apiGetSectionsCustom(PDO $db, ?int $id): never {
    if ($id) {
        $s = $db->prepare('SELECT * FROM sections_custom WHERE id = ?'); $s->execute([$id]); jsonResponse($s->fetch() ?: null);
    }
    jsonResponse($db->query('SELECT * FROM sections_custom ORDER BY id ASC')->fetchAll());
}

function apiPostSectionsCustom(PDO $db, array $body): never {
    $titre = $body['titre'] ?? 'Nouvelle section';
    $slug  = 'custom_' . time() . '_' . rand(100, 999);
    $stmt  = $db->prepare('INSERT INTO sections_custom (slug, titre, type_contenu, contenu, numero) VALUES (?,?,?,?,?)');
    $stmt->execute([$slug, $titre, $body['type_contenu'] ?? 'texte', $body['contenu'] ?? '', $body['numero'] ?? '']);
    $newId    = (int)$db->lastInsertId();
    $maxOrdre = (int)$db->query('SELECT MAX(ordre) FROM sections_ordre')->fetchColumn();
    $db->prepare('INSERT INTO sections_ordre (slug, label, visible, ordre, fixe) VALUES (?,?,1,?,0)')->execute([$slug, $titre, $maxOrdre + 1]);
    jsonResponse(['ok' => true, 'id' => $newId, 'slug' => $slug]);
}

function apiPutSectionsCustom(PDO $db, array $body, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $allowed = ['titre', 'type_contenu', 'contenu', 'numero'];
    [$sets, $values] = buildUpdateClause($body, $allowed); $values[] = $id;
    $db->prepare("UPDATE sections_custom SET {$sets} WHERE id = ?")->execute($values);
    if (!empty($body['titre'])) {
        $s = $db->prepare('SELECT slug FROM sections_custom WHERE id = ?'); $s->execute([$id]); $row = $s->fetch();
        if ($row) $db->prepare('UPDATE sections_ordre SET label=? WHERE slug=?')->execute([$body['titre'], $row['slug']]);
    }
    jsonResponse(['ok' => true]);
}

function apiDeleteSectionsCustom(PDO $db, ?int $id): never {
    if (!$id) jsonResponse(['error' => 'ID manquant'], 400);
    $s = $db->prepare('SELECT slug FROM sections_custom WHERE id = ?'); $s->execute([$id]); $row = $s->fetch();
    if ($row) $db->prepare('DELETE FROM sections_ordre WHERE slug = ?')->execute([$row['slug']]);
    $db->prepare('DELETE FROM sections_custom WHERE id = ?')->execute([$id]);
    jsonResponse(['ok' => true]);
}

<?php
/**
 * api/resources/theme.php
 * Lecture et mise à jour des préférences de thème (ligne unique id=1)
 */

function apiGetTheme(PDO $db): never
{
    $row = $db->query('SELECT * FROM theme WHERE id = 1')->fetch();

    if ($row && is_string($row['sections_visibles'])) {
        $row['sections_visibles'] = json_decode($row['sections_visibles'], true);
    }

    jsonResponse($row ?: new stdClass());
}

function apiPutTheme(PDO $db, array $body): never
{
    // Sérialiser le JSON des sections si fourni en tableau
    if (isset($body['sections_visibles']) && is_array($body['sections_visibles'])) {
        $body['sections_visibles'] = json_encode($body['sections_visibles']);
    }

    $allowed = [
        'accent1', 'accent2', 'bg',
        'grille', 'grain', 'animations', 'hover_projets',
        'sections_visibles',
        'font_display', 'font_mono',
        'anim_speed', 'anim_type',
        'favicon_url', 'logo_url', 'logo_texte',
        'maintenance', 'maintenance_msg',
        'curseur_style', 'mode_clair',
        // v5 — nouveaux champs
        'footer_texte', 'footer_sous_texte',
        'show_photo', 'nb_certifs_max',
    ];
    [$sets, $values] = buildUpdateClause($body, $allowed);
    $values[] = 1; // WHERE id = 1

    $db->prepare("UPDATE theme SET {$sets} WHERE id = ?")->execute($values);

    jsonResponse(['ok' => true]);
}

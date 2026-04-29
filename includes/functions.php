<?php
/**
 * includes/functions.php
 * Fonctions utilitaires partagées
 */

function jsonResponse(mixed $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function buildUpdateClause(array $data, array $allowed): array {
    $sets = []; $values = [];
    foreach ($allowed as $col) {
        if (array_key_exists($col, $data)) { $sets[] = "`{$col}` = ?"; $values[] = $data[$col]; }
    }
    if (empty($sets)) throw new \InvalidArgumentException('Aucun champ valide à mettre à jour');
    return [implode(', ', $sets), $values];
}

function getRequestBody(): array { return json_decode(file_get_contents('php://input'), true) ?? []; }

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

function formatDate(?string $date): string { if (!$date) return ''; return date('d/m/Y', strtotime($date)); }

function handleImageUpload(array $file): string {
    $allowedMimes = ['image/jpeg','image/png','image/webp'];
    if (!in_array($file['type'], $allowedMimes, true)) throw new \RuntimeException('Type non autorisé (JPG, PNG, WebP)');
    if ($file['size'] > UPLOAD_MAX_SIZE) throw new \RuntimeException('Fichier trop lourd (max 2 Mo)');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = 'img_' . uniqid() . '.' . strtolower($ext);
    $dest = UPLOAD_DIR . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) throw new \RuntimeException('Erreur déplacement fichier');
    return '/uploads/' . $name;
}

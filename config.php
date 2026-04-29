<?php
// 🔐 Configuration - MD Music
// ============================================

// Votre configuration Infinity Free
define('DB_HOST', 'sql110.infinityfree.com');           // À adapter selon Infinity Free
define('DB_USER', 'if0_41628473');                // À adapter
define('DB_PASS', 'kZ16J8SDcv71I');                    // À adapter
define('DB_NAME', 'if0_41628473_md_music');            // Nom de votre base

// Configuration du site
define('SITE_NAME', 'MD Music');
define('SITE_URL', 'http://your-domain.epizy.com/');
define('ADMIN_PASS', 'admin123');         // Changer absolument!
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');
define('MAX_UPLOAD_SIZE', 104857600);     // 100MB

// Créer le dossier uploads s'il n'existe pas
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Connexion à la base de données
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        )
    );
} catch (PDOException $e) {
    die('Erreur de connexion: ' . $e->getMessage());
}

// Fonctions utiles
function verifyAdminPassword($password) {
    return $password === ADMIN_PASS;
}

function formatDuration($seconds) {
    $mins = floor($seconds / 60);
    $secs = $seconds % 60;
    return sprintf('%d:%02d', $mins, $secs);
}

function getThumbnail($photo) {
    if (file_exists(UPLOAD_DIR . $photo)) {
        return SITE_URL . 'assets/uploads/' . $photo;
    }
    return SITE_URL . 'assets/images/placeholder.jpg';
}

function sanitize($input) {
    return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Session
session_start();
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

?>

<?php
/**
 * includes/auth.php
 * Gestion de l'authentification admin : session, login, CSRF
 */
require_once __DIR__ . '/../config/db.php';

function startSecureSession(): void {
    if (session_status() !== PHP_SESSION_NONE) return;
    session_set_cookie_params(['lifetime'=>SESSION_TIMEOUT,'path'=>'/','secure'=>isset($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Strict']);
    session_start();
}

function isLoggedIn(): bool {
    startSecureSession();
    if (empty($_SESSION['admin_id']) || empty($_SESSION['last_activity'])) return false;
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) { session_destroy(); return false; }
    $_SESSION['last_activity'] = time();
    return true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) { http_response_code(401); die(json_encode(['error'=>'Non authentifié'])); }
        header('Location: /admin/login.php'); exit;
    }
}

function login(string $username, string $password): bool {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, password FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        startSecureSession(); session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id']; $_SESSION['admin_user'] = $username; $_SESSION['last_activity'] = time();
        return true;
    }
    return false;
}

function logout(): void { startSecureSession(); session_unset(); session_destroy(); header('Location: /admin/login.php'); exit; }

function csrfToken(): string {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    startSecureSession();
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) { http_response_code(403); die(json_encode(['error'=>'Token CSRF invalide'])); }
}

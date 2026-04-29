<?php
require_once __DIR__ . '/../includes/auth.php';
if (isLoggedIn()) { header('Location: /admin/'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['username'] ?? '', $_POST['password'] ?? '')) { header('Location: /admin/'); exit; }
    $error = 'Identifiants incorrects.';
}
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Connexion — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;700&family=Syne:wght@800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#0c0c10;color:#e4e4f0;font-family:'IBM Plex Mono',monospace;min-height:100vh;display:flex;align-items:center;justify-content:center;background-image:linear-gradient(rgba(255,255,255,0.02)1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.02)1px,transparent 1px);background-size:60px 60px}
.box{width:400px;background:#16161e;border:1px solid rgba(255,255,255,0.07);padding:3rem 2.5rem}
.logo{font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;margin-bottom:0.3rem}
.logo span{color:transparent;-webkit-text-stroke:1px #00e5ff}
.sub{font-size:0.7rem;color:#6b6b85;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:2.5rem}
label{font-size:0.65rem;color:#6b6b85;letter-spacing:0.15em;text-transform:uppercase;display:block;margin-bottom:0.4rem}
input{width:100%;background:#1e1e28;border:1px solid rgba(255,255,255,0.07);padding:0.75rem 1rem;font-family:'IBM Plex Mono',monospace;font-size:0.85rem;color:#e4e4f0;outline:none;margin-bottom:1.2rem;transition:border-color 0.2s}
input:focus{border-color:#7c3aed}
button{width:100%;background:#00e5ff;color:#0c0c10;border:none;padding:0.85rem;font-family:'Syne',sans-serif;font-size:0.85rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;cursor:pointer;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,0 100%);transition:opacity 0.2s}
button:hover{opacity:0.85}
.error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;font-size:0.75rem;padding:0.7rem 1rem;margin-bottom:1.2rem}
</style>
</head>
<body>
<div class="box">
  <div class="logo">ADMIN<span>.</span></div>
  <div class="sub">Portfolio BTS SIO — Connexion</div>
  <?php if($error): ?><div class="error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <label>Identifiant</label><input type="text" name="username" required autofocus>
    <label>Mot de passe</label><input type="password" name="password" required>
    <button type="submit">Se connecter →</button>
  </form>
</div>
</body>
</html>

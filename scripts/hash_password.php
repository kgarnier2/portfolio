#!/usr/bin/env php
<?php
echo "=== Générateur de hash mot de passe ===\n\nEntrez le mot de passe : ";
$password = trim(fgets(STDIN));
if (strlen($password) < 8) { echo "❌ Minimum 8 caractères.\n"; exit(1); }
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
echo "\n✅ Hash :\n{$hash}\n\nMySQL :\nUPDATE admin_users SET password='{$hash}' WHERE username='admin';\n";

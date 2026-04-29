<?php
function apiChangePassword(PDO $db,array $body): never {
    requireLogin();
    $stmt=$db->prepare('SELECT password FROM admin_users WHERE id=?'); $stmt->execute([$_SESSION['admin_id']]); $user=$stmt->fetch();
    if(!$user||!password_verify($body['current_password']??'',$user['password'])) jsonResponse(['error'=>'Mot de passe actuel incorrect'],403);
    if(strlen($body['new_password']??'')<8) jsonResponse(['error'=>'Minimum 8 caractères'],400);
    $db->prepare('UPDATE admin_users SET password=? WHERE id=?')->execute([password_hash($body['new_password'],PASSWORD_BCRYPT,['cost'=>12]),$_SESSION['admin_id']]);
    jsonResponse(['ok'=>true]);
}
function apiUploadPhoto(PDO $db): never {
    requireLogin(); if(empty($_FILES['photo'])) jsonResponse(['error'=>'Aucun fichier'],400);
    try { $path=handleImageUpload($_FILES['photo']); $db->prepare('UPDATE profil SET photo=? WHERE id=1')->execute([$path]); jsonResponse(['ok'=>true,'path'=>$path]); }
    catch(\RuntimeException $e) { jsonResponse(['error'=>$e->getMessage()],400); }
}
function apiUploadFavicon(PDO $db): never {
    requireLogin(); if(empty($_FILES['favicon'])) jsonResponse(['error'=>'Aucun fichier'],400);
    try { $path=handleImageUpload($_FILES['favicon']); $db->prepare('UPDATE theme SET favicon_url=? WHERE id=1')->execute([$path]); jsonResponse(['ok'=>true,'path'=>$path]); }
    catch(\RuntimeException $e) { jsonResponse(['error'=>$e->getMessage()],400); }
}
function apiUploadLogo(PDO $db): never {
    requireLogin(); if(empty($_FILES['logo'])) jsonResponse(['error'=>'Aucun fichier'],400);
    try { $path=handleImageUpload($_FILES['logo']); $db->prepare('UPDATE theme SET logo_url=? WHERE id=1')->execute([$path]); jsonResponse(['ok'=>true,'path'=>$path]); }
    catch(\RuntimeException $e) { jsonResponse(['error'=>$e->getMessage()],400); }
}

function apiUploadCV(PDO $db): never {
    requireLogin();
    if (empty($_FILES['cv'])) jsonResponse(['error' => 'Aucun fichier'], 400);
    $file = $_FILES['cv'];
    $mime = mime_content_type($file['tmp_name']);
    if ($mime !== 'application/pdf') jsonResponse(['error' => 'Seuls les fichiers PDF sont acceptés'], 400);
    if ($file['size'] > 10 * 1024 * 1024) jsonResponse(['error' => 'Fichier trop lourd (max 10 Mo)'], 400);
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = 'cv_' . bin2hex(random_bytes(6)) . '.pdf';
    $dest = UPLOAD_DIR . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) jsonResponse(['error' => 'Erreur déplacement fichier'], 500);
    $path = '/uploads/' . $name;
    $db->prepare('UPDATE profil SET cv_url=? WHERE id=1')->execute([$path]);
    jsonResponse(['ok' => true, 'path' => $path]);
}

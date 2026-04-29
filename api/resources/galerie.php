<?php
function apiGetGalerie(PDO $db,?int $projetId): never {
    if(!$projetId) jsonResponse(['error'=>'projet_id manquant'],400);
    $s=$db->prepare('SELECT * FROM galerie_projets WHERE projet_id=? ORDER BY ordre,id'); $s->execute([$projetId]); jsonResponse($s->fetchAll());
}
function apiPostGalerie(PDO $db,array $body): never {
    if(empty($body['projet_id'])) jsonResponse(['error'=>'projet_id manquant'],400);
    $s=$db->prepare('INSERT INTO galerie_projets (projet_id,url,legende,ordre) VALUES (?,?,?,?)');
    $s->execute([(int)$body['projet_id'],$body['url']??'',$body['legende']??'',(int)($body['ordre']??0)]);
    jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId()]);
}
function apiPutGalerie(PDO $db,array $body,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    [$sets,$values]=buildUpdateClause($body,['legende','ordre']); $values[]=$id;
    $db->prepare("UPDATE galerie_projets SET {$sets} WHERE id=?")->execute($values); jsonResponse(['ok'=>true]);
}
function apiDeleteGalerie(PDO $db,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    $s=$db->prepare('SELECT url FROM galerie_projets WHERE id=?'); $s->execute([$id]); $row=$s->fetch();
    if($row&&str_starts_with($row['url'],'/uploads/')) { $p=__DIR__.'/../../'.ltrim($row['url'],'/'); if(file_exists($p)) @unlink($p); }
    $db->prepare('DELETE FROM galerie_projets WHERE id=?')->execute([$id]); jsonResponse(['ok'=>true]);
}
function apiUploadGalerie(PDO $db): never {
    requireLogin(); if(empty($_FILES['image'])) jsonResponse(['error'=>'Aucun fichier'],400);
    if(empty($_POST['projet_id'])) jsonResponse(['error'=>'projet_id manquant'],400);
    try {
        $path=handleImageUpload($_FILES['image']);
        $s=$db->prepare('INSERT INTO galerie_projets (projet_id,url,legende,ordre) VALUES (?,?,?,0)');
        $s->execute([(int)$_POST['projet_id'],$path,$_POST['legende']??'']);
        jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId(),'url'=>$path]);
    } catch(\RuntimeException $e) { jsonResponse(['error'=>$e->getMessage()],400); }
}

<?php
function apiGetProjets(PDO $db,?int $id): never {
    if($id){$s=$db->prepare('SELECT * FROM projets WHERE id=?');$s->execute([$id]);jsonResponse($s->fetch()?:null);}
    $s=$db->prepare('SELECT * FROM projets WHERE visible=1 ORDER BY ordre,id');$s->execute();jsonResponse($s->fetchAll());
}
function apiPostProjets(PDO $db,array $body): never {
    $s=$db->prepare('INSERT INTO projets (titre,emoji,description,lien_demo,lien_github,technologies,ordre,visible) VALUES (?,?,?,?,?,?,?,?)');
    $s->execute([$body['titre']??'Nouveau projet',$body['emoji']??'💻',$body['description']??'',$body['lien_demo']??'',$body['lien_github']??'',$body['technologies']??'',(int)($body['ordre']??0),(int)($body['visible']??1)]);
    jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId()]);
}
function apiPutProjets(PDO $db,array $body,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    [$sets,$values]=buildUpdateClause($body,['titre','emoji','description','lien_demo','lien_github','technologies','ordre','visible']); $values[]=$id;
    $db->prepare("UPDATE projets SET {$sets} WHERE id=?")->execute($values); jsonResponse(['ok'=>true]);
}
function apiDeleteProjets(PDO $db,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    $db->prepare('DELETE FROM projets WHERE id=?')->execute([$id]); jsonResponse(['ok'=>true]);
}

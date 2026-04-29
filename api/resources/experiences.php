<?php
function apiGetExperiences(PDO $db): never { $s=$db->prepare('SELECT * FROM experiences ORDER BY date_debut DESC');$s->execute();jsonResponse($s->fetchAll()); }
function apiPostExperiences(PDO $db,array $body): never {
    $s=$db->prepare('INSERT INTO experiences (poste,type_exp,entreprise,ville,date_debut,date_fin,description,technologies,ordre) VALUES (?,?,?,?,?,?,?,?,?)');
    $s->execute([$body['poste']??'',$body['type_exp']??'Stage obligatoire',$body['entreprise']??'',$body['ville']??'',$body['date_debut']??null,$body['date_fin']??null,$body['description']??'',$body['technologies']??'',(int)($body['ordre']??0)]);
    jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId()]);
}
function apiPutExperiences(PDO $db,array $body,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    [$sets,$values]=buildUpdateClause($body,['poste','type_exp','entreprise','ville','date_debut','date_fin','description','technologies','ordre']); $values[]=$id;
    $db->prepare("UPDATE experiences SET {$sets} WHERE id=?")->execute($values); jsonResponse(['ok'=>true]);
}
function apiDeleteExperiences(PDO $db,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    $db->prepare('DELETE FROM experiences WHERE id=?')->execute([$id]); jsonResponse(['ok'=>true]);
}

<?php
function apiGetCompetences(PDO $db): never {
    $cat=$_GET['categorie']??null; $sql='SELECT * FROM competences'.($cat?' WHERE categorie=?':'').' ORDER BY ordre,id';
    $s=$db->prepare($sql); $s->execute($cat?[$cat]:[]); jsonResponse($s->fetchAll());
}
function apiPostCompetences(PDO $db,array $body): never {
    $s=$db->prepare('INSERT INTO competences (categorie,nom,niveau,ordre) VALUES (?,?,?,?)');
    $s->execute([$body['categorie']??'slam',$body['nom']??'',(int)($body['niveau']??50),(int)($body['ordre']??0)]);
    jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId()]);
}
function apiPutCompetences(PDO $db,array $body,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    [$sets,$values]=buildUpdateClause($body,['nom','niveau','ordre','categorie']); $values[]=$id;
    $db->prepare("UPDATE competences SET {$sets} WHERE id=?")->execute($values); jsonResponse(['ok'=>true]);
}
function apiDeleteCompetences(PDO $db,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    $db->prepare('DELETE FROM competences WHERE id=?')->execute([$id]); jsonResponse(['ok'=>true]);
}

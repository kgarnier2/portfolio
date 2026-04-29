<?php
function apiGetSynthese(PDO $db): never { $s=$db->prepare('SELECT * FROM synthese ORDER BY ordre,id');$s->execute();jsonResponse($s->fetchAll()); }
function apiPostSynthese(PDO $db,array $body): never {
    $s=$db->prepare('INSERT INTO synthese (activite,contexte,competences,outils,statut,ordre) VALUES (?,?,?,?,?,?)');
    $s->execute([$body['activite']??'',$body['contexte']??'',$body['competences']??'',$body['outils']??'',$body['statut']??'✓ Terminé',(int)($body['ordre']??0)]);
    jsonResponse(['ok'=>true,'id'=>(int)$db->lastInsertId()]);
}
function apiPutSynthese(PDO $db,array $body,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    [$sets,$values]=buildUpdateClause($body,['activite','contexte','competences','outils','statut','ordre']); $values[]=$id;
    $db->prepare("UPDATE synthese SET {$sets} WHERE id=?")->execute($values); jsonResponse(['ok'=>true]);
}
function apiDeleteSynthese(PDO $db,?int $id): never {
    if(!$id) jsonResponse(['error'=>'ID manquant'],400);
    $db->prepare('DELETE FROM synthese WHERE id=?')->execute([$id]); jsonResponse(['ok'=>true]);
}

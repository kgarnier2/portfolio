<?php
/**
 * api/index.php — Router API REST
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$method   = $_SERVER['REQUEST_METHOD'];
$resource = trim($_GET['resource'] ?? '');
$id       = isset($_GET['id']) ? (int)$_GET['id'] : null;

const PUBLIC_RESOURCES = ['profil','competences','projets','experiences','veille','veille-config','veille-editoriale','veille-sections','synthese','certifications','theme','galerie','sections-ordre','sections-custom'];
$isPublicGet = ($method === 'GET' && in_array($resource, PUBLIC_RESOURCES, true));

if (!$isPublicGet) { requireLogin(); if ($method !== 'GET') verifyCsrf(); }

$body = in_array($method, ['POST','PUT','PATCH']) ? getRequestBody() : [];

try {
    $db = getDB();

    // Resources de base — toujours disponibles
    foreach (['profil','competences','projets','experiences','veille','synthese','certifications','theme','admin','galerie','statistiques'] as $r) {
        require_once __DIR__ . "/resources/{$r}.php";
    }

    // Sections — chargé séparément car dépend de tables v4 (migration optionnelle)
    try {
        require_once __DIR__ . '/resources/sections.php';
    } catch (\Throwable $e) {
        // Tables sections pas encore créées — on définit des fonctions vides
        function apiGetSectionsOrdre(PDO $db): never { jsonResponse([]); }
        function apiPutSectionsOrdre(PDO $db, array $body): never { jsonResponse(['ok'=>true]); }
        function apiGetSectionsCustom(PDO $db, ?int $id): never { jsonResponse([]); }
        function apiPostSectionsCustom(PDO $db, array $body): never { jsonResponse(['error'=>'Table non créée — exécutez update_v4.sql'],503); }
        function apiPutSectionsCustom(PDO $db, array $body, ?int $id): never { jsonResponse(['ok'=>true]); }
        function apiDeleteSectionsCustom(PDO $db, ?int $id): never { jsonResponse(['ok'=>true]); }
    }

    match ("$method:$resource") {
        'GET:profil'    => apiGetProfil($db),    'PUT:profil'    => apiPutProfil($db, $body),
        'GET:competences'    => apiGetCompetences($db),    'POST:competences'   => apiPostCompetences($db,$body),
        'PUT:competences'    => apiPutCompetences($db,$body,$id), 'DELETE:competences' => apiDeleteCompetences($db,$id),
        'GET:projets'    => apiGetProjets($db,$id),    'POST:projets'   => apiPostProjets($db,$body),
        'PUT:projets'    => apiPutProjets($db,$body,$id), 'DELETE:projets' => apiDeleteProjets($db,$id),
        'GET:experiences'    => apiGetExperiences($db),    'POST:experiences'   => apiPostExperiences($db,$body),
        'PUT:experiences'    => apiPutExperiences($db,$body,$id), 'DELETE:experiences' => apiDeleteExperiences($db,$id),
        'GET:veille'    => apiGetVeille($db),    'POST:veille'   => apiPostVeille($db,$body),
        'PUT:veille'    => apiPutVeille($db,$body,$id), 'DELETE:veille' => apiDeleteVeille($db,$id),
        'GET:veille-config'  => apiGetVeilleConfig($db),  'PUT:veille-config'  => apiPutVeilleConfig($db,$body),
        'GET:veille-editoriale'  => apiGetVeilleEditoriale($db), 'POST:veille-editoriale' => apiPostVeilleEditoriale($db,$body),
        'PUT:veille-editoriale'  => apiPutVeilleEditoriale($db,$body,$id), 'DELETE:veille-editoriale' => apiDeleteVeilleEditoriale($db,$id),
        'GET:veille-sections'    => apiGetVeilleSections($db), 'POST:veille-sections' => apiPostVeilleSection($db,$body),
        'PUT:veille-sections'    => apiPutVeilleSection($db,$body,$id), 'DELETE:veille-sections' => apiDeleteVeilleSection($db,$id),
        'GET:synthese'    => apiGetSynthese($db),    'POST:synthese'   => apiPostSynthese($db,$body),
        'PUT:synthese'    => apiPutSynthese($db,$body,$id), 'DELETE:synthese' => apiDeleteSynthese($db,$id),
        'GET:certifications'    => apiGetCertifications($db),    'POST:certifications'   => apiPostCertifications($db,$body),
        'PUT:certifications'    => apiPutCertifications($db,$body,$id), 'DELETE:certifications' => apiDeleteCertifications($db,$id),
        'GET:theme'  => apiGetTheme($db),  'PUT:theme'  => apiPutTheme($db,$body),
        'GET:galerie'         => apiGetGalerie($db, isset($_GET['projet_id'])?(int)$_GET['projet_id']:null),
        'POST:galerie'        => apiPostGalerie($db,$body), 'PUT:galerie' => apiPutGalerie($db,$body,$id),
        'DELETE:galerie'      => apiDeleteGalerie($db,$id), 'POST:upload-galerie' => apiUploadGalerie($db),
        'GET:statistiques'    => apiGetStatistiques($db), 'DELETE:statistiques' => apiDeleteStatistiques($db),
        'GET:sections-ordre'  => apiGetSectionsOrdre($db),  'PUT:sections-ordre'  => apiPutSectionsOrdre($db,$body),
        'GET:sections-custom' => apiGetSectionsCustom($db,$id), 'POST:sections-custom'   => apiPostSectionsCustom($db,$body),
        'PUT:sections-custom' => apiPutSectionsCustom($db,$body,$id), 'DELETE:sections-custom' => apiDeleteSectionsCustom($db,$id),
        'POST:change-password' => apiChangePassword($db,$body),
        'POST:upload-photo'    => apiUploadPhoto($db),
        'POST:upload-favicon'  => apiUploadFavicon($db),
        'POST:upload-logo'          => apiUploadLogo($db),
        'POST:upload-certif-media'  => apiUploadCertifMedia($db),
        'POST:upload-cv'            => apiUploadCV($db),
        default => jsonResponse(['error'=>"Route inconnue: $method:$resource"],404),
    };
} catch (\InvalidArgumentException $e) {
    jsonResponse(['error'=>$e->getMessage()],400);
} catch (\Throwable $e) {
    // DEBUG temporairement activé pour diagnostiquer
    jsonResponse(['error'=> $e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine()],500);
}
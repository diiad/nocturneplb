<?php
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_admin_trmt.php";
require_once "../includes/csrf.php";
require_once "../includes/activite.php";
require_once "../includes/site_contenu.php";

const DOSSIER_IMAGES = 'img/site';           // relatif à la racine du site
const TAILLE_MAX_IMAGE = 8 * 1024 * 1024;    // 8 Mo (le navigateur réduit déjà les photos avant l'envoi)
const NB_BLOCS_MAX = 6;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin_site");
    exit();
}

$retour = function (string $cle, string $msg) {
    header("Location: ../admin_site?$cle=" . urlencode($msg));
    exit();
};

// Envoi plus gros que post_max_size : PHP vide $_POST et $_FILES
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $retour('error', "Les images envoyées sont trop lourdes pour le serveur. Réessayez avec des images plus légères.");
}

$accroche = mb_substr(trim((string) ($_POST['accroche'] ?? '')), 0, 200);
$presentationBrute = str_replace("\r\n", "\n", mb_substr(trim((string) ($_POST['presentation'] ?? '')), 0, 3000));
$presentation = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", $presentationBrute)), 'strlen'));
// Un retour à la ligne simple à l'intérieur d'un paragraphe devient un espace
$presentation = array_map(fn($p) => preg_replace('/\s*\n\s*/', ' ', $p), $presentation);

$accrocheEn = mb_substr(trim((string) ($_POST['accroche_en'] ?? '')), 0, 200);
$presentationEnBrute = str_replace("\r\n", "\n", mb_substr(trim((string) ($_POST['presentation_en'] ?? '')), 0, 3000));
$presentationEn = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", $presentationEnBrute)), 'strlen'));
$presentationEn = array_map(fn($p) => preg_replace('/\s*\n\s*/', ' ', $p), $presentationEn);

$blocsPostes = is_array($_POST['blocs'] ?? null) ? $_POST['blocs'] : [];
$saisie = [
    'accroche' => $accroche,
    'presentation' => $presentationBrute,
    'accroche_en' => $accrocheEn,
    'presentation_en' => $presentationEnBrute,
    'blocs' => array_map(fn($b) => [
        'titre' => (string) ($b['titre'] ?? ''),
        'texte' => (string) ($b['texte'] ?? ''),
        'image' => (string) ($b['image'] ?? ''),
        'titre_en' => (string) ($b['titre_en'] ?? ''),
        'texte_en' => (string) ($b['texte_en'] ?? ''),
    ], array_values($blocsPostes)),
];
$erreur = function (string $msg) use ($saisie, $retour) {
    $_SESSION['form_site'] = $saisie;
    $retour('error', $msg);
};

if (!csrf_valide()) {
    $erreur('Session expirée, merci de réessayer.');
}
if ($accroche === '' || empty($presentation)) {
    $erreur("L'accroche et le texte de présentation sont obligatoires.");
}

/** Chemin d'image accepté : uniquement un fichier existant de img/site/ (pas de chemin arbitraire). */
function image_valide(string $chemin): string
{
    $chemin = ltrim($chemin, '/');
    if (!preg_match('#^' . DOSSIER_IMAGES . '/[A-Za-z0-9._-]+\.(jpe?g|png|webp)$#i', $chemin)) {
        return '';
    }
    return is_file(__DIR__ . '/../' . $chemin) ? $chemin : '';
}

/** Enregistre l'image envoyée dans img/site/ et renvoie son chemin, ou lève une exception avec un message lisible. */
function enregistrer_image(array $fichier): string
{
    if ($fichier['error'] === UPLOAD_ERR_INI_SIZE || $fichier['error'] === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException("Une image est trop lourde pour le serveur (" . ini_get('upload_max_filesize') . " max).");
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($fichier['tmp_name'])) {
        throw new RuntimeException("L'envoi d'une image a échoué, merci de réessayer.");
    }
    if ($fichier['size'] > TAILLE_MAX_IMAGE) {
        throw new RuntimeException('Une image dépasse 8 Mo.');
    }
    // Type réel du fichier (et non l'extension annoncée par le navigateur)
    $infos = @getimagesize($fichier['tmp_name']);
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$infos || !isset($extensions[$infos[2]])) {
        throw new RuntimeException('Format non pris en charge : utilisez une image JPG, PNG ou WebP.');
    }
    $dossier = __DIR__ . '/../' . DOSSIER_IMAGES;
    if (!is_dir($dossier) && !mkdir($dossier, 0775, true)) {
        throw new RuntimeException("Le dossier " . DOSSIER_IMAGES . " n'est pas accessible en écriture sur le serveur.");
    }
    $nom = 'bloc-' . bin2hex(random_bytes(6)) . '.' . $extensions[$infos[2]];
    if (!move_uploaded_file($fichier['tmp_name'], "$dossier/$nom")) {
        throw new RuntimeException("Impossible d'enregistrer l'image : vérifiez les droits d'écriture du dossier " . DOSSIER_IMAGES . ".");
    }
    @chmod("$dossier/$nom", 0644);
    return DOSSIER_IMAGES . "/$nom";
}

$blocs = [];
$nouvellesImages = [];
$siteAvant = require __DIR__ . '/../includes/site.php';
$imagesAvant = array_filter(array_map(fn($b) => $b['image'] ?? '', $siteAvant['valeurs']));
try {
    foreach (array_values($blocsPostes) as $i => $b) {
        if (count($blocs) >= NB_BLOCS_MAX) {
            break;
        }
        $titre = mb_substr(trim((string) ($b['titre'] ?? '')), 0, 150);
        $texte = mb_substr(trim((string) ($b['texte'] ?? '')), 0, 600);
        $image = image_valide((string) ($b['image'] ?? ''));
        if (!empty($b['retirer_image'])) {
            $image = '';
        }
        $fichier = $_FILES["image_$i"] ?? null;
        $aUnFichier = $fichier && $fichier['error'] !== UPLOAD_ERR_NO_FILE;

        if ($titre === '' && $texte === '') {
            continue; // bloc vidé = supprimé (l'image éventuellement envoyée est ignorée)
        }
        if ($aUnFichier) {
            $image = enregistrer_image($fichier);
            $nouvellesImages[] = $image;
        }
        $blocs[] = [
            'titre' => $titre,
            'texte' => $texte,
            'image' => $image,
            'titre_en' => mb_substr(trim((string) ($b['titre_en'] ?? '')), 0, 150),
            'texte_en' => mb_substr(trim((string) ($b['texte_en'] ?? '')), 0, 600),
        ];
    }
} catch (RuntimeException $e) {
    foreach ($nouvellesImages as $img) {
        @unlink(__DIR__ . '/../' . $img);
    }
    $erreur($e->getMessage());
}

site_contenu_ecrire($pdo, 'accroche', $accroche);
site_contenu_ecrire($pdo, 'presentation', $presentation);
site_contenu_ecrire($pdo, 'valeurs', $blocs);
site_contenu_ecrire($pdo, 'accroche_en', $accrocheEn);
site_contenu_ecrire($pdo, 'presentation_en', $presentationEn);

// Supprime les images envoyées depuis l'admin qui ne sont plus utilisées
$imagesApres = array_filter(array_column($blocs, 'image'));
foreach (array_diff($imagesAvant, $imagesApres) as $ancienne) {
    if (preg_match('#^' . DOSSIER_IMAGES . '/bloc-[a-f0-9]{12}\.(jpg|png|webp)$#', $ancienne)) {
        @unlink(__DIR__ . '/../' . $ancienne);
    }
}

journaliser($pdo, 'site_modif', "Page d'accueil modifiée (" . count($blocs) . ' bloc' . (count($blocs) > 1 ? 's' : '') . ')', null, null);

$retour('success', "Page d'accueil enregistrée.");

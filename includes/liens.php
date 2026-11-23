<?php
// Liens photos & vidéos : expiration et miniatures.

const DOSSIER_MINIATURES = 'img/liens';          // relatif à la racine du site
const TAILLE_MAX_MINIATURE = 8 * 1024 * 1024;    // 8 Mo (le navigateur réduit déjà l'image avant l'envoi)

/** Chemin absolu d'une miniature enregistrée, ou null si le chemin n'est pas un fichier de img/liens/. */
function chemin_miniature(?string $miniature): ?string
{
    if (!$miniature || !preg_match('#^' . DOSSIER_MINIATURES . '/[A-Za-z0-9._-]+\.(jpe?g|png|webp)$#i', $miniature)) {
        return null;
    }
    return __DIR__ . '/../' . $miniature;
}

function supprimer_miniature(?string $miniature): void
{
    $chemin = chemin_miniature($miniature);
    if ($chemin && is_file($chemin)) {
        @unlink($chemin);
    }
}

/** Enregistre l'image envoyée dans img/liens/ et renvoie son chemin, ou lève une exception avec un message lisible. */
function enregistrer_miniature(array $fichier): string
{
    if ($fichier['error'] === UPLOAD_ERR_INI_SIZE || $fichier['error'] === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException("L'image est trop lourde pour le serveur (" . ini_get('upload_max_filesize') . " max).");
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($fichier['tmp_name'])) {
        throw new RuntimeException("L'envoi de l'image a échoué, merci de réessayer.");
    }
    if ($fichier['size'] > TAILLE_MAX_MINIATURE) {
        throw new RuntimeException("L'image dépasse 8 Mo.");
    }
    // Type réel du fichier (et non l'extension annoncée par le navigateur)
    $infos = @getimagesize($fichier['tmp_name']);
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$infos || !isset($extensions[$infos[2]])) {
        throw new RuntimeException('Format non pris en charge : utilisez une image JPG, PNG ou WebP.');
    }
    $dossier = __DIR__ . '/../' . DOSSIER_MINIATURES;
    if (!is_dir($dossier) && !mkdir($dossier, 0775, true)) {
        throw new RuntimeException("Le dossier " . DOSSIER_MINIATURES . " n'est pas accessible en écriture sur le serveur.");
    }
    $nom = 'lien-' . bin2hex(random_bytes(6)) . '.' . $extensions[$infos[2]];
    if (!move_uploaded_file($fichier['tmp_name'], "$dossier/$nom")) {
        throw new RuntimeException("Impossible d'enregistrer l'image : vérifiez les droits d'écriture du dossier " . DOSSIER_MINIATURES . ".");
    }
    @chmod("$dossier/$nom", 0644);
    return DOSSIER_MINIATURES . "/$nom";
}

// Supprime les liens dont la date d'expiration est atteinte (et leur miniature).
// Appelé au chargement de la page publique et de l'admin : pas besoin de cron.
function purger_liens_expires(PDO $pdo): void
{
    $expires = $pdo->query("SELECT id, miniature FROM lien WHERE expire_le IS NOT NULL AND expire_le <= CURDATE()")->fetchAll(PDO::FETCH_ASSOC);
    if (!$expires) {
        return;
    }
    foreach ($expires as $lien) {
        supprimer_miniature($lien['miniature']);
    }
    $ids = array_map(fn($l) => (int) $l['id'], $expires);
    $pdo->exec("DELETE FROM lien WHERE id IN (" . implode(',', $ids) . ")");
}

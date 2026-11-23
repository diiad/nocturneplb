<?php
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_admin_trmt.php";
require_once "../includes/csrf.php";
require_once "../includes/liens.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin_liens");
    exit();
}
// Envoi plus gros que post_max_size : PHP vide $_POST et $_FILES
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    header("Location: ../admin_liens?error=" . urlencode("L'image envoyée est trop lourde pour le serveur. Réessayez avec une image plus légère."));
    exit();
}

$id = ctype_digit((string) ($_POST['id'] ?? '')) ? (int) $_POST['id'] : 0;
$titre = mb_substr(trim((string) ($_POST['titre'] ?? '')), 0, 200);
$url = trim((string) ($_POST['url'] ?? ''));
$date = trim((string) ($_POST['date_lien'] ?? ''));
$expire = trim((string) ($_POST['expire_le'] ?? ''));

$erreur = function (string $msg) use ($id, $titre, $url, $date, $expire) {
    $_SESSION['form_lien'] = ['id' => $id ?: '', 'titre' => $titre, 'url' => $url, 'date_lien' => $date, 'expire_le' => $expire];
    header("Location: ../admin_liens?" . http_build_query(array_filter(['edit' => $id ?: null, 'error' => $msg])));
    exit();
};

if (!csrf_valide()) {
    $erreur('Session expirée, merci de réessayer.');
}
if ($titre === '' || $url === '' || $date === '') {
    $erreur('Titre, lien et date sont obligatoires.');
}
// Uniquement des liens http(s) : bloque javascript:, data:, etc.
$schema = strtolower((string) parse_url($url, PHP_URL_SCHEME));
if (strlen($url) > 2000 || !filter_var($url, FILTER_VALIDATE_URL) || !in_array($schema, ['http', 'https'], true)) {
    $erreur('Le lien doit être une adresse web complète commençant par https://');
}
$d = DateTime::createFromFormat('!Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) {
    $erreur('Date invalide.');
}
// Expiration facultative : vide = jamais. Doit être dans le futur, sinon le lien serait supprimé aussitôt.
if ($expire === '') {
    $expire = null;
} else {
    $e = DateTime::createFromFormat('!Y-m-d', $expire);
    if (!$e || $e->format('Y-m-d') !== $expire) {
        $erreur("Date d'expiration invalide.");
    }
    if ($expire <= date('Y-m-d')) {
        $erreur("La date d'expiration doit être postérieure à aujourd'hui.");
    }
}

// Miniature actuelle (en modification)
$miniatureAvant = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT miniature FROM lien WHERE id = ?");
    $stmt->execute([$id]);
    $existant = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$existant) {
        header("Location: ../admin_liens?error=" . urlencode('Lien introuvable.'));
        exit();
    }
    $miniatureAvant = $existant['miniature'];
}

// Miniature facultative : nouvelle image > retrait > image actuelle conservée
$miniature = !empty($_POST['retirer_miniature']) ? null : $miniatureAvant;
$fichier = $_FILES['miniature'] ?? null;
if ($fichier && $fichier['error'] !== UPLOAD_ERR_NO_FILE) {
    try {
        $miniature = enregistrer_miniature($fichier);
    } catch (RuntimeException $e) {
        $erreur($e->getMessage());
    }
}

if ($id) {
    $stmt = $pdo->prepare("UPDATE lien SET titre = ?, url = ?, miniature = ?, date_lien = ?, expire_le = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$titre, $url, $miniature, $date, $expire, $id]);
    $msg = 'Lien modifié.';
} else {
    $stmt = $pdo->prepare("INSERT INTO lien (titre, url, miniature, date_lien, expire_le) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$titre, $url, $miniature, $date, $expire]);
    $msg = 'Lien ajouté.';
}
// L'ancienne image n'est plus utilisée : on la supprime du serveur
if ($miniatureAvant && $miniatureAvant !== $miniature) {
    supprimer_miniature($miniatureAvant);
}

header("Location: ../admin_liens?success=" . urlencode($msg));
exit();

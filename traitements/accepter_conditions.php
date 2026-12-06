<?php
// Confirmation des conditions d'utilisation (et choix promo facultatif) par un membre déjà inscrit.
session_start();
require_once "../includes/global.php";
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/csrf.php";

if (!csrf_valide()) {
    header("Location: ../accepter-conditions?error=" . urlencode('Session expirée, merci de réessayer.'));
    exit();
}
if (($_POST['cgu'] ?? '') !== '1') {
    header("Location: ../accepter-conditions?error=" . urlencode("Cochez la case pour confirmer les conditions d'utilisation, ou choisissez « Plus tard »."));
    exit();
}

$maintenant = (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');
$stmt = $pdo->prepare("UPDATE user SET cgu_acceptees_le = ? WHERE id = ?");
$stmt->execute([$maintenant, $_SESSION['id']]);

// Case promo cochée : on enregistre le consentement (jamais de retrait ici, la case n'est proposée qu'aux non-inscrits)
if (($_POST['consent_promo'] ?? '') === '1') {
    $stmt = $pdo->prepare("UPDATE user SET consent_promo = 1, consent_promo_le = ? WHERE id = ? AND consent_promo = 0");
    $stmt->execute([$maintenant, $_SESSION['id']]);
}

header("Location: ../dashboard");
exit();

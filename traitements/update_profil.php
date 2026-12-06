<?php
session_start();
require_once "../includes/global.php";
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/telephone.php";


if (!isset($_SESSION['id'])) {
    header("Location: ../login");
    exit();
}


$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !checkdnsrr(substr(strrchr($email, "@"), 1), "MX")) {
    $errorString = urlencode("L'adresse email est invalide");
    header("Location: ../profil_edit?error=$errorString");
    exit();
}

if (!empty($phone)) {
    $phoneNormalise = normaliser_telephone($phone);
    if ($phoneNormalise === null) {
        $errorString = urlencode("Le numéro de téléphone est invalide : un mobile français est attendu (ex. 06 12 34 56 78).");
        header("Location: ../profil_edit?error=$errorString");
        exit();
    }
    $phone = $phoneNormalise;
}


$stmt = $pdo->prepare("UPDATE user SET email = :email, phone = :phone WHERE id = :id");
$stmt->execute([
    'email' => $email,
    'phone' => $phone,
    'id' => $_SESSION['id']
]);

// Consentement promo : on ne date que les changements (la date sert de preuve du dernier choix).
$consentPromo = ($_POST['consent_promo'] ?? '') === '1' ? 1 : 0;
$stmt = $pdo->prepare("UPDATE user SET consent_promo = :c, consent_promo_le = :le WHERE id = :id AND consent_promo <> :c2");
$stmt->execute([
    'c' => $consentPromo,
    'c2' => $consentPromo,
    'le' => (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s'),
    'id' => $_SESSION['id']
]);


$successMessage = urlencode("Profil mis à jour avec succès.");
header("Location: ../profil?success=$successMessage");
exit();
?>
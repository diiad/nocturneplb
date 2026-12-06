<?php
require_once '../includes/bdd.php';
require_once '../includes/activite.php';
require_once '../includes/telephone.php';

$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$instagram = $_POST['instagram'] ?? '';

$nom = trim($nom);
$prenom = trim($prenom);
$phone = trim($phone);
$email = trim($email);
$instagram = trim($instagram);
$instagram = str_replace(' ', '', $instagram);
if (substr($instagram, 0, 1) === '@') {
    $instagram = substr($instagram, 1);
}

if (empty($nom) || empty($prenom) || empty($phone) || empty($email) || empty($password) || empty($instagram)) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Tous les champs sont obligatoires.");
    exit();
}


if (
    filter_var($instagram, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^(?=.*[A-Za-z])(?!.*\.\.)(?!.*\.$)(?!^\.)[A-Za-z0-9._]{1,30}$/', $instagram)
) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Identifiant Instagram invalide.");
    exit();
}

if (!preg_match("/^[a-zA-ZÀ-ÖØ-öø-ÿ\s'-]+$/u", $nom) || !preg_match("/^[a-zA-ZÀ-ÖØ-öø-ÿ\s'-]+$/u", $prenom)) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Nom ou prénom invalide (caractères interdits).");
    exit();
}

if (mb_strlen($nom, 'UTF-8') < 2 || mb_strlen($nom, 'UTF-8') > 50 ||
    mb_strlen($prenom, 'UTF-8') < 2 || mb_strlen($prenom, 'UTF-8') > 50) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Nom/Prénom doivent faire entre 2 et 50 caractères.");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Email invalide.");
    exit();
}

if (($_POST['cgu'] ?? '') !== '1') {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=" . urlencode("Merci d'accepter les conditions d'utilisation pour créer votre compte."));
    exit();
}

$phoneNormalise = normaliser_telephone($phone);
if ($phoneNormalise === null) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=" . urlencode("Numéro de téléphone invalide : un mobile français est attendu (ex. 06 12 34 56 78)."));
    exit();
}
$phone = $phoneNormalise;

$check = $pdo->prepare("SELECT 1 FROM user WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Un compte avec cet email existe déjà.");
    exit();
}

$check = $pdo->prepare("SELECT 1 FROM user WHERE phone = ?");
$check->execute([$phone]);

if ($check->rowCount() > 0) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Un compte avec ce numéro de téléphone existe déjà.");
    exit();
}

$check = $pdo->prepare("SELECT 1 FROM user WHERE instagram = ?");
$check->execute([$instagram]);

if ($check->rowCount() > 0) {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Un compte avec cet identifiant Instagram existe déjà.");
    exit();
}

if (mb_strlen($password, 'UTF-8') < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password)) {

    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    setcookie("form_insta", $instagram, time() + 60, "/");
    header("Location: ../signup?error=Mot de passe trop faible (8 caractères minimum, avec majuscule, minuscule et chiffre).");
    exit();
}

$nom = mb_convert_case($nom, MB_CASE_TITLE, 'UTF-8');
$prenom = mb_convert_case($prenom, MB_CASE_TITLE, 'UTF-8');

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Consentement promo : uniquement si la case (non cochée par défaut) a été cochée ; on date le choix comme preuve.
$consentPromo = ($_POST['consent_promo'] ?? '') === '1' ? 1 : 0;
$maintenant = (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');

$stmt = $pdo->prepare("INSERT INTO user (nom, prenom, phone, email, password, instagram, consent_promo, consent_promo_le, cgu_acceptees_le) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
try {
    $ok = $stmt->execute([$nom, $prenom, $phone, $email, $hashedPassword, $instagram, $consentPromo, $consentPromo ? $maintenant : null, $maintenant]);
} catch (PDOException $e) {
    // Doublon inséré entre les vérifications ci-dessus et l'INSERT
    if ($e->getCode() !== '23000') {
        throw $e;
    }
    $ok = false;
}

if ($ok) {
    $nouvelId = (int) $pdo->lastInsertId();
    journaliser($pdo, 'inscription', "Nouvelle inscription : $prenom $nom", $nouvelId, "$prenom $nom");
    header("Location: ../login?success=Inscription réussie, veuillez vous connecter.");
    exit();
} else {
    setcookie("form_nom", $nom, time() + 60, "/");
    setcookie("form_prenom", $prenom, time() + 60, "/");
    setcookie("form_phone", $phone, time() + 60, "/");
    setcookie("form_email", $email, time() + 60, "/");
    header("Location: ../signup?error=Erreur lors de l'inscription.");
    exit();
}
?>
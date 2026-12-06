<?php
session_start();
require_once "../includes/global.php";
require_once "../includes/bdd.php";

if (isset($_SESSION['email'])) {
    header("Location: ../dashboard");
    exit();
}


if (!isset($_POST['email'], $_POST['password'])) {
    header('Location: ../login?error=veuillez remplir le formulaire');
    exit();
}

$email = trim($_POST['email']);
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    header('Location: ../login?error=veuillez remplir tous les champs.');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && isset($user['password'])) {
    if (password_verify($password, $user['password'])) {
        setcookie('email', $email, time() + 60 * 60 * 24 * 1, '/');
        $_SESSION['email'] = $email;
        $_SESSION['id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['phone'] = $user['phone'];
        $_SESSION['role'] = $user['role'];
        // Conditions d'utilisation pas encore confirmées (ancien compte ou nouvelle version) : on le propose, sans bloquer
        // Conditions d'utilisation : ancien compte -> acceptation demandée une fois (sans bloquer) ;
        // conditions modifiées depuis -> simple message d'information dans l'espace membre.
        require_once "../includes/legal.php";
        $siteLegal = require "../includes/site.php";
        if (conditions_a_confirmer($user['cgu_acceptees_le'] ?? null)) {
            header('Location: ../accepter-conditions');
            exit();
        }
        if (conditions_a_notifier($user['cgu_acceptees_le'] ?? null, $user['conditions_vues_le'] ?? null, $siteLegal)) {
            $_SESSION['conditions_maj'] = $siteLegal['legal']['conditions_mise_a_jour'];
            $maintenant = (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');
            $pdo->prepare("UPDATE user SET conditions_vues_le = ? WHERE id = ?")->execute([$maintenant, $user['id']]);
        }
        header('Location: ../dashboard');
        exit();
    } else {
        header('Location: ../login?error=Mot de passe incorrect');
        exit();
    }
} else {
    header('Location: ../login?error=utilisateur introuvable');
    exit();
}
?>
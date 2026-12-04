<?php
session_start();
require_once '../includes/csrf.php';
require_once '../includes/i18n.php';
require_once '../includes/bdd.php';
require_once '../includes/activite.php';
$site = require '../includes/site.php';

$retour = '../collaborer';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $retour");
    exit();
}

// Robot : le champ caché a été rempli -> on fait comme si tout allait bien
if (!empty($_POST['site_web'])) {
    header("Location: $retour?success=" . urlencode(t('msg.merci')) . '#formulaire');
    exit();
}

$champ = fn(string $cle, int $max) => mb_substr(trim((string) ($_POST[$cle] ?? '')), 0, $max);
$donnees = [
    'nom' => $champ('nom', 100),
    'structure' => $champ('structure', 150),
    'email' => $champ('email', 150),
    'telephone' => $champ('telephone', 30),
    'type' => $champ('type', 30),
    'message' => $champ('message', 3000),
];

$erreur = function (string $msg) use ($retour, $donnees) {
    $_SESSION['form_partenariat'] = $donnees;
    header("Location: $retour?error=" . urlencode($msg) . '#formulaire');
    exit();
};

if (!csrf_valide()) {
    $erreur(t('msg.session'));
}
if ($donnees['nom'] === '' || $donnees['structure'] === '' || $donnees['email'] === '' || $donnees['message'] === '') {
    $erreur(t('msg.obligatoires'));
}
if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
    $erreur(t('msg.email'));
}
if (!in_array($donnees['type'], $site['partenariat_types'], true)) {
    $donnees['type'] = 'Autre';
}
// Anti-spam simple : un envoi par minute et par session
if (isset($_SESSION['partenariat_envoye']) && time() - $_SESSION['partenariat_envoye'] < 60) {
    $erreur(t('msg.attendre'));
}

// Enregistrement pour le suivi dans le back-office (admin_demandes) : pas d'envoi de mail
try {
    $stmt = $pdo->prepare("INSERT INTO demande_partenariat (created_at, nom, structure, email, telephone, type, message, langue)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s'),
        $donnees['nom'], $donnees['structure'], $donnees['email'], $donnees['telephone'] ?: null,
        $donnees['type'], $donnees['message'], langue(),
    ]);
} catch (PDOException $e) {
    error_log('[partenariat] ' . $e->getMessage());
    $erreur(t('msg.echec', ['email' => $site['email']]));
}
journaliser($pdo, 'partenariat', "Nouvelle demande ({$donnees['type']}) de {$donnees['nom']} pour {$donnees['structure']}");

$_SESSION['partenariat_envoye'] = time();
header("Location: $retour?success=" . urlencode(t('msg.merci')) . '#formulaire');
exit();

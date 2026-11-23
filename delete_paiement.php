<?php
session_start();
require_once 'includes/isset_connection.php';
require_once 'includes/bdd.php';
require_once 'includes/only_admin.php';
require_once 'includes/activite.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}

if (!isset($_POST['paiement_id'], $_POST['user_id'])) {
    die('Paramètres manquants');
}

$paiementId = (int) $_POST['paiement_id'];
$userId = (int) $_POST['user_id'];

// Sécurité basique : vérifier que le paiement existe
$stmt = $pdo->prepare('SELECT id, user_id, saison_id, montant FROM paiement WHERE id = ?');
$stmt->execute([$paiementId]);
$paiement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paiement) {
    die('Paiement introuvable');
}

$payeurId = (int) $paiement['user_id'];
$saisonId = (int) $paiement['saison_id'];
$etaitAdherent = est_adherent($pdo, $payeurId, $saisonId);

// Suppression du paiement
$stmt = $pdo->prepare('DELETE FROM paiement WHERE id = ?');
$stmt->execute([$paiementId]);

$nom = nom_complet(trouver_user($pdo, $payeurId));
$saison = libelle_saison($pdo, $saisonId);
journaliser($pdo, 'paiement_suppression', "Paiement de " . montant_fr((float) $paiement['montant']) . " supprimé pour $nom (saison $saison)", $payeurId, $nom);
if ($etaitAdherent && !est_adherent($pdo, $payeurId, $saisonId)) {
    journaliser($pdo, 'adherent_perdu', "$nom n'est plus adhérent(e) pour la saison $saison (cotisation incomplète)", $payeurId, $nom);
}

// Redirection vers la liste des paiements du même utilisateur
header('Location: show_paiement?user_id=' . $userId);
exit;

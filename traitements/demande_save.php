<?php
// Mise à jour du suivi d'une demande de partenariat (statut + note interne).
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_admin_trmt.php";
require_once "../includes/csrf.php";
require_once "../includes/activite.php";
require_once "../includes/demandes.php";

$id = (int) ($_POST['id'] ?? 0);
$filtre = isset(DEMANDE_STATUTS[$_POST['filtre'] ?? '']) ? $_POST['filtre'] : '';
$retour = fn(string $cle, string $msg) => "Location: ../admin_demandes?" . http_build_query(array_filter([
    'statut' => $filtre ?: null, 'id' => $id ?: null, $cle => $msg,
])) . ($id ? "#demande-$id" : '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valide()) {
    header($retour('error', 'Session expirée, merci de réessayer.'));
    exit();
}

$statut = $_POST['statut'] ?? '';
if (!isset(DEMANDE_STATUTS[$statut])) {
    header($retour('error', 'Statut invalide.'));
    exit();
}
$note = mb_substr(trim((string) ($_POST['note'] ?? '')), 0, 2000);

$stmt = $pdo->prepare("SELECT statut, structure, nom FROM demande_partenariat WHERE id = ?");
$stmt->execute([$id]);
$demande = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$demande) {
    header("Location: ../admin_demandes?error=" . urlencode('Demande introuvable.'));
    exit();
}

$maintenant = (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');
$stmt = $pdo->prepare("UPDATE demande_partenariat SET statut = ?, note = ?, traite_par = ?, updated_at = ? WHERE id = ?");
$stmt->execute([$statut, $note !== '' ? $note : null, (int) $_SESSION['id'], $maintenant, $id]);

if ($demande['statut'] !== $statut) {
    journaliser($pdo, 'partenariat_suivi', "Demande de {$demande['structure']} ({$demande['nom']}) : "
        . DEMANDE_STATUTS[$demande['statut']][0] . ' → ' . DEMANDE_STATUTS[$statut][0]);
}

// Si la demande sort du filtre affiché, on revient sur la liste complète pour la garder visible
if ($filtre && $filtre !== $statut) {
    $filtre = '';
}
header($retour('success', 'Suivi enregistré.'));
exit();

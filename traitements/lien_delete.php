<?php
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_admin_trmt.php";
require_once "../includes/csrf.php";
require_once "../includes/liens.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valide() || !ctype_digit((string) ($_POST['id'] ?? ''))) {
    header("Location: ../admin_liens?error=" . urlencode('Suppression impossible, merci de réessayer.'));
    exit();
}

$stmt = $pdo->prepare("SELECT miniature FROM lien WHERE id = ?");
$stmt->execute([(int) $_POST['id']]);
$miniature = $stmt->fetchColumn();

$stmt = $pdo->prepare("DELETE FROM lien WHERE id = ?");
$stmt->execute([(int) $_POST['id']]);
if ($miniature) {
    supprimer_miniature($miniature);
}

header("Location: ../admin_liens?success=" . urlencode('Lien supprimé.'));
exit();

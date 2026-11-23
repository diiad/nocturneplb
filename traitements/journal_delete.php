<?php
// Suppression d'éléments du journal d'activité (super admin uniquement).
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_super_admin_trmt.php";
require_once "../includes/activite.php";
require_once "../includes/csrf.php";

// On revient sur la même page/filtre du journal
$retour = '../journal?' . http_build_query(array_filter([
    'type' => isset(ACTIVITE_TYPES[$_POST['type'] ?? '']) ? $_POST['type'] : null,
    'page' => max(1, (int) ($_POST['page'] ?? 1)) > 1 ? (int) $_POST['page'] : null,
]));
$retour .= str_ends_with($retour, '?') ? '' : '&';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../journal");
    exit;
}
if (!csrf_valide()) {
    header("Location: {$retour}error=" . urlencode('Session expirée, merci de réessayer.'));
    exit;
}

$ids = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['ids'] ?? [])), fn($id) => $id > 0)));
if (!$ids) {
    header("Location: {$retour}error=" . urlencode('Aucun élément sélectionné.'));
    exit;
}

$marques = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("DELETE FROM activite WHERE id IN ($marques)");
$stmt->execute($ids);
$nb = $stmt->rowCount();

// Trace de la suppression elle-même (elle peut à son tour être supprimée par un super admin)
if ($nb > 0) {
    journaliser($pdo, 'journal_suppression', "$nb élément" . ($nb > 1 ? 's' : '') . " supprimé" . ($nb > 1 ? 's' : '') . " de l'historique");
}

header("Location: {$retour}success=" . urlencode("$nb élément" . ($nb > 1 ? 's' : '') . " supprimé" . ($nb > 1 ? 's' : '') . "."));
exit;

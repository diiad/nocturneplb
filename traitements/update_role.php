<?php
session_start();
require_once "../includes/global.php";
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_admin_trmt.php";
require_once "../includes/activite.php";
require_once "../includes/csrf.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || empty($_POST['id'])) {
    header("Location: ../users?error=Utilisateur introuvable.");
    exit();
}
if (!csrf_valide()) {
    header("Location: ../edit_user?id=" . (int) $_POST['id'] . "&onglet=role&error=" . urlencode('Session expirée, merci de réessayer.'));
    exit();
}

$id = (int) $_POST['id'];
$role = $_POST['role'] ?? '';

// Validation
if (!in_array($role, ['0', '1', '2', '3'], true)) {
    header("Location: ../edit_user?id=$id&onglet=role&error=Rôle invalide.");
    exit();
}

// Personne ne modifie son propre rôle (évite de se retirer ses droits par erreur)
if ($id === (int) $_SESSION['id']) {
    header("Location: ../edit_user?id=$id&onglet=role&error=Vous ne pouvez pas modifier votre propre rôle.");
    exit();
}

$cible = trouver_user($pdo, $id);
if (!$cible) {
    header("Location: ../users?error=Utilisateur introuvable.");
    exit();
}

// Seul un super admin peut nommer un super admin ou changer le rôle d'un super admin
if (!est_super_admin() && ($role === '3' || est_super_admin((int) $cible['role']))) {
    header("Location: ../edit_user?id=$id&onglet=role&error=" . urlencode("Seul un super admin peut gérer le rôle super admin."));
    exit();
}

// Mise à jour
$stmt = $pdo->prepare("UPDATE user SET role = ? WHERE id = ?");
$ok = $stmt->execute([(int) $role, $id]);

if ($ok) {
    $ancienRole = (int) $cible['role'];
    if ($ancienRole !== (int) $role) {
        $nom = nom_complet($cible);
        journaliser($pdo, 'role', "$nom est passé(e) " . ROLES_LIBELLES[(int) $role] . " (avant : " . (ROLES_LIBELLES[$ancienRole] ?? $ancienRole) . ")", $id, $nom);
    }
    header("Location: ../edit_user?id=$id&onglet=role&success=Rôle mis à jour avec succès.");
    exit();
} else {
    header("Location: ../edit_user?id=$id&onglet=role&error=Erreur lors de la mise à jour du rôle.");
    exit();
}

<?php
session_start();
require_once "../includes/isset_connection.php";
require_once "../includes/bdd.php";
require_once "../includes/only_staff_trmt.php";
require_once "../includes/activite.php";
require_once "../includes/csrf.php";

// Depuis la fiche d'un membre (edit_user), on y revient sur l'onglet Paiement ; sinon page Paiement.
$retourId = (int) ($_POST['retour_id'] ?? 0);
$retour = $retourId > 0 ? "../edit_user?id=$retourId&onglet=paiement&" : "../paiement?";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_valide()) {
        header("Location: " . $retour . "error=" . urlencode('Session expirée, merci de réessayer.'));
        exit;
    }

    $search = trim($_POST['search'] ?? '');
    $montant = floatval(str_replace(',', '.', $_POST['montant'] ?? '0'));
    $saison_id = intval($_POST['saison_id'] ?? 0);

    if (empty($search) || $montant <= 0 || $saison_id <= 0) {
        header("Location: " . $retour . "error=Tous les champs sont obligatoires");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, prenom, nom FROM user WHERE email = :search OR phone = :search  OR instagram = :search LIMIT 1");
    $stmt->execute(['search' => $search]);
    $user = $stmt->fetch();

    if (!$user) {

        header("Location: " . $retour . "error=Utilisateur non trouvé");
        exit;
    }

    $user_id = $user['id'];
    $etaitAdherent = est_adherent($pdo, (int) $user_id, $saison_id);

    $insert = $pdo->prepare("INSERT INTO paiement (user_id, montant, saison_id, date_paiement, ajoute_par) VALUES (:user_id, :montant, :saison_id, NOW(), :ajoute_par)");
    $success = $insert->execute([
        'user_id' => $user_id,
        'montant' => $montant,
        'saison_id' => $saison_id,
        'ajoute_par' => (int) $_SESSION['id']
    ]);

    if ($success) {
        $nom = nom_complet($user);
        $saison = libelle_saison($pdo, $saison_id);
        journaliser($pdo, 'paiement_ajout', "Paiement de " . montant_fr($montant) . " pour $nom (saison $saison)", (int) $user_id, $nom);
        if (!$etaitAdherent && est_adherent($pdo, (int) $user_id, $saison_id)) {
            journaliser($pdo, 'adherent', "$nom est adhérent(e) pour la saison $saison (cotisation réglée)", (int) $user_id, $nom);
        }
        header("Location: " . $retour . "success=Paiement ajouté avec succès");
    } else {

        header("Location: " . $retour . "error=Erreur lors de l'enregistrement.");
    }
    exit;
} else {
    header("Location: ../paiement");
    exit;
}
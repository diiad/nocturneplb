<?php
// Journal d'activité (visible par les admins sur /journal).

const ROLES_LIBELLES = [0 => 'Membre', 1 => 'Administrateur', 2 => 'Gestionnaire', 3 => 'Super admin'];

const ACTIVITE_TYPES = [
    'inscription'          => 'Inscription',
    'role'                 => 'Changement de rôle',
    'adherent'             => 'Passage adhérent',
    'adherent_perdu'       => 'Perte du statut adhérent',
    'paiement_ajout'       => 'Paiement ajouté',
    'paiement_suppression' => 'Paiement supprimé',
    'saison_ajout'         => 'Saison créée',
    'saison_suppression'   => 'Saison supprimée',
    'site_modif'           => 'Site modifié',
    'partenariat'          => 'Demande de partenariat',
    'partenariat_suivi'    => 'Suivi partenariat',
    'journal_suppression'  => 'Historique nettoyé',
];

function nom_complet(?array $user): string
{
    if (!$user) {
        return 'Utilisateur inconnu';
    }
    return trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
}

function trouver_user(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT id, prenom, nom, role FROM user WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function libelle_saison(PDO $pdo, int $saisonId): string
{
    $stmt = $pdo->prepare("SELECT annee_debut, annee_fin FROM saison WHERE id = ?");
    $stmt->execute([$saisonId]);
    $s = $stmt->fetch(PDO::FETCH_ASSOC);
    return $s ? $s['annee_debut'] . '/' . $s['annee_fin'] : '#' . $saisonId;
}

function montant_fr(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' €';
}

/** Adhérent = cotisation de la saison entièrement réglée (même règle que le dashboard). */
function est_adherent(PDO $pdo, int $userId, int $saisonId): bool
{
    $stmt = $pdo->prepare("SELECT prix FROM saison WHERE id = ?");
    $stmt->execute([$saisonId]);
    $prix = $stmt->fetchColumn();
    if ($prix === false) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(montant), 0) FROM paiement WHERE user_id = ? AND saison_id = ?");
    $stmt->execute([$userId, $saisonId]);
    return (float) $stmt->fetchColumn() >= (float) $prix;
}

/**
 * Enregistre une ligne dans le journal. L'auteur est l'utilisateur connecté (null pour une inscription).
 * Ne bloque jamais l'action principale : une erreur d'écriture est seulement loguée.
 */
function journaliser(PDO $pdo, string $type, string $message, ?int $cibleId = null, ?string $cibleNom = null): void
{
    $acteurId = isset($_SESSION['id']) ? (int) $_SESSION['id'] : null;
    $acteurNom = $acteurId ? nom_complet(['prenom' => $_SESSION['prenom'] ?? '', 'nom' => $_SESSION['nom'] ?? '']) : null;
    $date = (new DateTime('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare("INSERT INTO activite (created_at, type, message, acteur_id, acteur_nom, cible_id, cible_nom)
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$date, $type, mb_substr($message, 0, 500), $acteurId, $acteurNom, $cibleId, $cibleNom]);
    } catch (PDOException $e) {
        error_log('[journal] ' . $e->getMessage());
    }
}

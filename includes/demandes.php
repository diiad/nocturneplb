<?php
// Demandes de partenariat (formulaire de la page « Collaborer ») et leur suivi.

const DEMANDE_STATUTS = [
    'nouvelle' => ['Nouvelle', 'info'],
    'en_cours' => ['En cours', 'warning'],
    'acceptee' => ['Acceptée', 'success'],
    'refusee'  => ['Refusée', 'secondary'],
];

function nb_demandes_nouvelles(PDO $pdo): int
{
    try {
        return (int) $pdo->query("SELECT COUNT(*) FROM demande_partenariat WHERE statut = 'nouvelle'")->fetchColumn();
    } catch (PDOException $e) {
        return 0; // table absente tant que la migration 005 n'est pas passée
    }
}

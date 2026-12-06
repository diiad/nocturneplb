<?php
// Le lien « Mentions légales » n'apparaît qu'une fois les infos de l'association remplies (includes/site.php, 'legal').
function mentions_legales_pretes(array $site): bool
{
    foreach (['association', 'siege', 'rna', 'directeur_publication'] as $cle) {
        if (trim($site['legal'][$cle] ?? '') === '') {
            return false;
        }
    }
    return is_file(__DIR__ . '/../mentions-legales.php');
}

// Acceptation demandée une seule fois : aux comptes créés avant la mise en place des conditions.
function conditions_a_confirmer(?string $accepteesLe): bool
{
    return empty($accepteesLe);
}

// Conditions modifiées depuis que le membre les a acceptées ou a été informé de la dernière version :
// on l'informe (message à la connexion), sans redemander d'acceptation.
function conditions_a_notifier(?string $accepteesLe, ?string $vuesLe, array $site): bool
{
    $version = $site['legal']['conditions_mise_a_jour'] ?? '';
    if ($version === '' || empty($accepteesLe)) {
        return false;
    }
    $dernierContact = max(substr($accepteesLe, 0, 10), substr((string) $vuesLe, 0, 10));
    return $dernierContact < $version;
}

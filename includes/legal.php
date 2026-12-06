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

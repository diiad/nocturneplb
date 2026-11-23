<?php // Sous-onglets de la section « Site » de l'admin. Avant l'include : $sousOnglet = 'accueil' | 'liens' | 'demandes'.
require_once __DIR__ . '/demandes.php';
$nbNouvelles = nb_demandes_nouvelles($pdo);
?>
<div class="sous-onglets mb-4">
    <a href="admin_site" class="<?= $sousOnglet === 'accueil' ? 'actif' : '' ?>">Page d'accueil</a>
    <a href="admin_liens" class="<?= $sousOnglet === 'liens' ? 'actif' : '' ?>">Liens photos &amp; vidéos</a>
    <a href="admin_demandes" class="<?= $sousOnglet === 'demandes' ? 'actif' : '' ?>">Demandes<?php if ($nbNouvelles): ?> <span class="badge rounded-pill text-bg-light ms-1"><?= $nbNouvelles ?></span><?php endif; ?></a>
</div>

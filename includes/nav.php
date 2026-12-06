<?php
// Barre de navigation de l'espace membre.
// Ordinateur : barre en haut (logo + liens). Mobile : barre d'onglets fixe en bas.
require_once __DIR__ . '/roles.php';
$pageCourante = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
// Pages rattachées à un onglet
$parents = [
    'edit_user' => 'users',
    'show_paiement' => 'users',
    'manage_season' => 'stats',
    'missing_payment' => 'stats',
    'profil_edit' => 'profil',
    'admin_liens' => 'admin_site',
    'admin_demandes' => 'admin_site',
];
$ongletActif = $parents[$pageCourante] ?? $pageCourante;

// [page, icône Bootstrap Icons, libellé, visible ?]
$onglets = [
    ['dashboard', 'house-door', 'Accueil', true],
    ['stats', 'bar-chart', 'Stats', est_admin()],
    ['users', 'people', 'Membres', est_staff()],
    ['paiement', 'cash-coin', 'Paiement', est_staff()],
    ['admin_site', 'window', 'Site', est_admin()],
    ['journal', 'clock-history', 'Journal', est_admin()],
    ['profil', 'person-circle', 'Profil', true],
];
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<nav class="nav-membre" aria-label="Espace membre">
    <a class="nav-membre-logo" href="/" title="Retour au site">
        <img src="/img/NOCTURNE_blanc.png" alt="Nocturne PLB">
    </a>
    <ul>
        <?php foreach ($onglets as [$cible, $icone, $libelle, $visible]): if (!$visible) continue; $actif = $ongletActif === $cible; ?>
            <li>
                <a href="<?= $cible ?>" class="<?= $actif ? 'actif' : '' ?>" <?= $actif ? 'aria-current="page"' : '' ?>>
                    <i class="bi bi-<?= $icone ?>"></i>
                    <span><?= $libelle ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<?php if (!empty($_SESSION['conditions_maj'])):
    // Conditions d'utilisation modifiées depuis la dernière visite : message affiché une fois après la connexion.
    $dateMaj = DateTime::createFromFormat('Y-m-d', $_SESSION['conditions_maj']);
    unset($_SESSION['conditions_maj']); ?>
    <div class="container mt-3">
        <div class="alert alert-info alert-dismissible fade show mb-0" role="alert">
            <i class="bi bi-info-circle me-1"></i>
            Nos <a href="/conditions" class="alert-link">conditions d'utilisation</a> ont été mises à jour<?= $dateMaj ? ' le ' . $dateMaj->format('d/m/Y') : '' ?>.
            Elles s'appliquent dès maintenant, vous n'avez rien à faire.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    </div>
<?php endif; ?>

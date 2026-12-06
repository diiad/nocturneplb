<?php
// En-tête commun des pages publiques.
// Avant l'include : $page (accueil|liens|collaborer|contact). Le titre et les textes suivent la langue (includes/i18n.php).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/global.php';
require_once __DIR__ . '/i18n.php';
$lang = langue();
header('Vary: Accept-Language, Cookie');
header('Content-Language: ' . $lang);
$site = site_traduit(require __DIR__ . '/site.php', $lang);
$connecte = isset($_SESSION['email']);

$menu = [
    'accueil' => ['/', t('nav.accueil')],
    'liens' => ['liens', t('nav.liens')],
    'collaborer' => ['collaborer', t('nav.collaborer')],
    'contact' => ['contact', t('nav.contact')],
];
$titre = $titrePage ?? $menu[$page][1] ?? $site['nom'];
$libelleEspace = $connecte ? t('nav.mon_espace') : t('nav.espace_membre');
// Sélecteur FR / EN
$selecteurLangue = '<div class="choix-langue" role="group" aria-label="' . htmlspecialchars(t('nav.langue')) . '">';
foreach (LANGUES as $l) {
    $selecteurLangue .= '<a href="' . htmlspecialchars(url_langue($l)) . '" hreflang="' . $l . '" lang="' . $l . '"'
        . ($l === $lang ? ' class="actif" aria-current="true"' : '') . '>' . strtoupper($l) . '</a>';
}
$selecteurLangue .= '</div>';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<script>document.documentElement.className += ' js';</script>
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($site['nom'] . ' — ' . str_replace('**', '', $site['accroche'])) ?>">
    <title><?= htmlspecialchars($titre) ?> - <?= $webname ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="/css/site.css">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark site-nav sticky-top">
    <div class="container position-relative">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <img src="/img/NOCTURNE_blanc.png" alt="<?= htmlspecialchars($site['nom']) ?>" class="site-logo">
        </a>
        <div class="d-flex align-items-center gap-2 d-md-none">
            <a class="btn-espace" href="<?= $connecte ? 'dashboard' : 'login' ?>"><?= htmlspecialchars($libelleEspace) ?></a>
            <button class="btn-burger" type="button" data-bs-toggle="collapse" data-bs-target="#menuSite"
                    aria-controls="menuSite" aria-expanded="false" aria-label="<?= htmlspecialchars(t('nav.ouvrir_menu')) ?>">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="menuSite">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <?php foreach ($menu as $cle => [$href, $libelle]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $page === $cle ? ' active' : '' ?>" href="<?= $href ?>"
                            <?= $page === $cle ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($libelle) ?></a>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($site['reseaux'] as [$libelle, $url]): ?>
                    <li class="nav-item d-md-none">
                        <a class="nav-link" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($libelle) ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item nav-langue"><?= $selecteurLangue ?></li>
                <li class="nav-item d-none d-md-block">
                    <a class="btn btn-light btn-sm rounded-pill px-3" href="<?= $connecte ? 'dashboard' : 'login' ?>">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($libelleEspace) ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main>

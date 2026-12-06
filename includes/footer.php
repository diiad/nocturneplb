<?php
// Pied de page des pages de connexion / inscription : mêmes icônes que le site public.
$siteFooter = require __DIR__ . '/site.php';
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<footer class="site-footer-auth d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top text-white">
    <span class="ms-4">© <?= date('Y') ?> <?= htmlspecialchars($siteFooter['nom']) ?>
        <?php require_once __DIR__ . '/legal.php'; if (mentions_legales_pretes($siteFooter)): ?>· <a href="/mentions-legales" class="text-white-50">Mentions légales</a><?php endif; ?>
        · <a href="/conditions" class="text-white-50">Conditions d'utilisation</a>
        · <a href="/confidentialite" class="text-white-50">Confidentialité</a></span>
    <div class="d-flex align-items-center gap-3 me-4">
        <a href="mailto:<?= htmlspecialchars($siteFooter['email']) ?>" aria-label="Email"><i class="bi bi-envelope"></i></a>
        <?php foreach ($siteFooter['reseaux'] as $icone => [$libelle, $url]): ?>
            <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" aria-label="<?= htmlspecialchars($libelle) ?>">
                <i class="bi bi-<?= htmlspecialchars($icone) ?>"></i>
            </a>
        <?php endforeach; ?>
    </div>
</footer>

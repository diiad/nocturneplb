<?php
$page = 'contact';
require_once 'includes/public_header.php';
?>
<section class="section">
    <div class="container" style="max-width: 44rem;">
        <h1 class="mb-3"><?= htmlspecialchars(t('nav.contact')) ?></h1>
        <p class="texte mb-4"><?= htmlspecialchars(t('contact.intro')) ?></p>

        <div class="carte mb-4">
            <h2 class="mb-3"><i class="bi bi-envelope me-2"></i><?= htmlspecialchars(t('contact.email')) ?></h2>
            <a class="btn btn-site w-100 text-break" href="mailto:<?= htmlspecialchars($site['email']) ?>">
                <?= htmlspecialchars($site['email']) ?>
            </a>
        </div>

        <?php if (!empty($site['reseaux'])): ?>
            <div class="carte">
                <h2 class="mb-3"><i class="bi bi-share me-2"></i><?= htmlspecialchars(t('contact.reseaux')) ?></h2>
                <div class="d-grid gap-3">
                    <?php foreach ($site['reseaux'] as $icone => [$libelle, $url]): ?>
                        <a class="reseau" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener">
                            <i class="bi bi-<?= htmlspecialchars($icone) ?>"></i>
                            <span>
                                <strong><?= htmlspecialchars($libelle) ?></strong><br>
                                <small class="opacity-75"><?= htmlspecialchars(preg_replace('#^https?://(www\.)?#', '', $url)) ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <p class="mt-4 mb-0"><?= htmlspecialchars(t('contact.marque')) ?> <a href="collaborer"><?= htmlspecialchars(t('contact.marque_lien')) ?></a>.</p>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

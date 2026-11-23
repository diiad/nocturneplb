<?php
$page = 'accueil';
require_once 'includes/public_header.php';
?>
<section class="hero">
    <div class="container">
        <img src="/img/NOC_O_blanc.png" alt="Logo <?= htmlspecialchars($site['nom']) ?>">
        <h1><?= htmlspecialchars($site['nom']) ?></h1>
        <p class="lead mb-4"><?= fort($site['accroche']) ?></p>
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
            <a class="btn btn-site" href="<?= $connecte ? 'dashboard' : 'signup' ?>">
                <?= htmlspecialchars($connecte ? t('nav.mon_espace') : t('accueil.devenir_membre')) ?>
            </a>
            <a class="btn btn-contour" href="liens"><?= htmlspecialchars(t('accueil.photos_videos')) ?></a>
        </div>
    </div>
</section>

<section class="section" id="qui-sommes-nous">
    <div class="container">
        <h2 class="mb-4"><?= fort(t('accueil.qui')) ?></h2>
        <div class="texte">
            <?php foreach ($site['presentation'] as $paragraphe): ?>
                <p><?= fort($paragraphe) ?></p>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($site['valeurs'])): ?>
            <div class="blocs mt-5">
                <?php foreach ($site['valeurs'] as $i => $bloc): $cote = $i % 2 === 0 ? 'gauche' : 'droite'; ?>
                    <div class="bloc row align-items-center g-4 g-lg-5<?= $cote === 'droite' ? ' flex-md-row-reverse' : '' ?>">
                        <div class="col-12 col-md-6">
                            <div class="bloc-visuel glisse glisse-<?= $cote ?>">
                                <?php if (!empty($bloc['image'])): ?>
                                    <img src="/<?= htmlspecialchars(ltrim($bloc['image'], '/')) ?>" alt="<?= htmlspecialchars(str_replace('**', '', $bloc['titre'])) ?>" decoding="async">
                                <?php else: ?>
                                    <div class="cadre-vide">
                                        <i class="bi bi-image"></i>
                                        <span><?= htmlspecialchars(t('accueil.image_a_venir')) ?></span>
                                        <small><?= htmlspecialchars(str_replace('**', '', $bloc['titre'])) ?> · <?= htmlspecialchars(t('accueil.format')) ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="bloc-texte glisse glisse-<?= $cote === 'gauche' ? 'droite' : 'gauche' ?>">
                                <h3><?= fort($bloc['titre']) ?></h3>
                                <p class="mb-0"><?= fort($bloc['texte']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($site['visuels'])): ?>
    <section class="section pt-0">
        <div class="container">
            <div class="row g-3 galerie">
                <?php foreach ($site['visuels'] as $visuel): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <img src="/<?= htmlspecialchars(ltrim($visuel, '/')) ?>" alt="<?= htmlspecialchars($site['nom']) ?>" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="section pt-0">
    <div class="container">
        <div class="carte text-center">
            <h2 class="mb-3"><?= fort(t('accueil.partenaire_titre')) ?></h2>
            <p class="mb-4"><?= fort($site['partenariat_intro']) ?></p>
            <a class="btn btn-site" href="collaborer"><?= htmlspecialchars(t('accueil.partenaire_bouton')) ?></a>
        </div>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

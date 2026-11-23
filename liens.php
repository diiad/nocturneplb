<?php
$page = 'liens';
require_once 'includes/public_header.php';
require_once 'includes/bdd.php';
require_once 'includes/liens.php';

purger_liens_expires($pdo);
$liens = $pdo->query("SELECT titre, url, miniature, date_lien FROM lien ORDER BY date_lien DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

$mois = t('date.mois');
$dateFr = function (string $date) use ($mois): string {
    [$a, $m, $j] = explode('-', $date);
    return t('date.format', ['jour' => (int) $j, 'mois' => $mois[(int) $m - 1], 'annee' => $a]);
};

// Regroupement par année
$parAnnee = [];
foreach ($liens as $lien) {
    $parAnnee[substr($lien['date_lien'], 0, 4)][] = $lien;
}
?>
<section class="section">
    <div class="container" style="max-width: 50rem;">
        <h1 class="mb-2"><?= htmlspecialchars(t('nav.liens')) ?></h1>
        <p class="texte mb-4"><?= htmlspecialchars(t('liens.intro')) ?></p>

        <?php if (empty($liens)): ?>
            <div class="carte text-center">
                <p class="mb-0"><?= htmlspecialchars(t('liens.vide')) ?></p>
            </div>
        <?php else: ?>
            <?php foreach ($parAnnee as $annee => $liensAnnee): ?>
                <h2 class="annee"><?= htmlspecialchars($annee) ?></h2>
                <?php foreach ($liensAnnee as $lien): ?>
                    <a class="lien-item" href="<?= htmlspecialchars($lien['url']) ?>" target="_blank" rel="noopener">
                        <span class="lien-vignette">
                            <?php if ($lien['miniature']): ?>
                                <img src="/<?= htmlspecialchars($lien['miniature']) ?>" alt="" loading="lazy">
                            <?php else: ?>
                                <i class="bi bi-images" aria-hidden="true"></i>
                            <?php endif; ?>
                        </span>
                        <span class="lien-texte">
                            <span class="titre d-block"><?= htmlspecialchars($lien['titre']) ?></span>
                            <span class="date"><?= $dateFr($lien['date_lien']) ?></span>
                        </span>
                        <i class="bi bi-box-arrow-up-right flex-shrink-0" aria-hidden="true"></i>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

<?php
$page = 'collaborer';
require_once 'includes/public_header.php';
require_once 'includes/csrf.php';

// Valeurs ressaisies après une erreur de validation
$ancien = $_SESSION['form_partenariat'] ?? [];
unset($_SESSION['form_partenariat']);
$val = fn(string $cle) => htmlspecialchars($ancien[$cle] ?? '');
?>
<section class="hero pb-0">
    <div class="container">
        <h1><?= fort(t('collaborer.titre')) ?></h1>
        <p class="lead"><?= fort($site['partenariat_intro']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="mb-4"><?= htmlspecialchars(t('collaborer.offre')) ?></h2>
        <div class="row g-4">
            <?php foreach ($site['partenariat_offres'] as $titreOffre => $texte): ?>
                <div class="col-12 col-md-4">
                    <div class="carte">
                        <h3><?= fort($titreOffre) ?></h3>
                        <p class="mb-0"><?= fort($texte) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section pt-0" id="formulaire">
    <div class="container" style="max-width: 44rem;">
        <div class="carte">
            <h2 class="mb-2"><?= htmlspecialchars(t('collaborer.contact_titre')) ?></h2>
            <p class="mb-4 opacity-75"><?= htmlspecialchars(t('collaborer.contact_intro')) ?></p>
            <?php require 'includes/if_message.php'; ?>

            <form action="traitements/partenariat" method="post" class="form-site" novalidate>
                <?= csrf_field() ?>
                <div class="piege" aria-hidden="true">
                    <label for="site_web">Ne pas remplir</label>
                    <input type="text" name="site_web" id="site_web" tabindex="-1" autocomplete="off">
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nom"><?= htmlspecialchars(t('form.nom')) ?></label>
                        <input type="text" class="form-control" id="nom" name="nom" maxlength="100" required value="<?= $val('nom') ?>" autocomplete="name">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="structure"><?= htmlspecialchars(t('form.structure')) ?></label>
                        <input type="text" class="form-control" id="structure" name="structure" maxlength="150" required value="<?= $val('structure') ?>" autocomplete="organization">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email"><?= htmlspecialchars(t('form.email')) ?></label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="150" required value="<?= $val('email') ?>" autocomplete="email">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="telephone"><?= htmlspecialchars(t('form.telephone')) ?></label>
                        <input type="tel" class="form-control" id="telephone" name="telephone" maxlength="30" value="<?= $val('telephone') ?>" autocomplete="tel">
                    </div>
                    <div class="col-12">
                        <label for="type"><?= htmlspecialchars(t('form.type')) ?></label>
                        <select class="form-select" id="type" name="type" required>
                            <?php foreach ($site['partenariat_types'] as $type): ?>
                                <option value="<?= htmlspecialchars($type) ?>" <?= ($ancien['type'] ?? '') === $type ? 'selected' : '' ?>><?= htmlspecialchars(t('type.' . $type)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="message"><?= htmlspecialchars(t('form.message')) ?></label>
                        <textarea class="form-control" id="message" name="message" rows="5" maxlength="3000" required><?= $val('message') ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-site w-100"><?= htmlspecialchars(t('form.envoyer')) ?></button>
                        <p class="small opacity-75 mt-3 mb-0">
                            <?= htmlspecialchars(t('form.rgpd')) ?>
                            <a href="confidentialite" class="text-reset"><?= htmlspecialchars(t('footer.confidentialite')) ?></a>.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

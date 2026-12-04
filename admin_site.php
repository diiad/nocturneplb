<?php
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/only_admin.php";
require_once "includes/csrf.php";

$site = require "includes/site.php";

// Après une erreur : on réaffiche ce qui avait été saisi
$ancien = $_SESSION['form_site'] ?? null;
unset($_SESSION['form_site']);

$accroche = $ancien['accroche'] ?? $site['accroche'];
$presentation = $ancien['presentation'] ?? implode("\n\n", $site['presentation']);
$en = $site['traductions']['en'];
$accrocheEn = $ancien['accroche_en'] ?? $en['accroche'];
$presentationEn = $ancien['presentation_en'] ?? implode("\n\n", $en['presentation']);
$blocs = $ancien['blocs'] ?? array_map(fn($b, $i) => $b + [
    'titre_en' => $en['valeurs'][$i]['titre'] ?? '',
    'texte_en' => $en['valeurs'][$i]['texte'] ?? '',
], $site['valeurs'], array_keys($site['valeurs']));
// Un emplacement vide en plus pour ajouter un bloc (6 maximum)
if (count($blocs) < 6) {
    $blocs[] = ['titre' => '', 'texte' => '', 'image' => '', 'titre_en' => '', 'texte_en' => ''];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil - <?= $webname ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="/css/theme.css">
    <style>
        .carte {
            background: var(--carte-fond);
            border: 1px solid var(--carte-bord);
            border-radius: 1.1rem;
            padding: 1.75rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }
        @media (max-width: 576px) { .carte { padding: 1.15rem; } }
        .aide { font-size: .9rem; color: rgba(255, 255, 255, .6); }
        .aide code { color: var(--vert); }
        .badge-en { display: inline-block; font-size: .7rem; padding: .1rem .4rem; border-radius: .35rem; background: rgba(255, 255, 255, .15); color: #fff; letter-spacing: .05em; vertical-align: middle; }
        .zone-en { padding-left: .85rem; border-left: 2px solid rgba(255, 255, 255, .15); }
        input[type="file"]::file-selector-button { background: rgba(255, 255, 255, .15); color: #fff; border: 0; }
        .bloc-admin + .bloc-admin { margin-top: 1.5rem; }
        .apercu {
            aspect-ratio: 4 / 3;
            border-radius: .9rem;
            overflow: hidden;
            background: rgba(255, 255, 255, .06);
            border: 2px dashed rgba(255, 255, 255, .25);
            display: grid;
            place-items: center;
            color: rgba(255, 255, 255, .55);
            text-align: center;
            font-size: .95rem;
        }
        .apercu img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .apercu.avec-image { border-style: solid; border-color: rgba(255, 255, 255, .12); }
        .bloc-num { font-family: var(--police-titre); text-transform: uppercase; color: var(--vert); letter-spacing: .05em; }
        .barre-enregistrer {
            position: sticky; bottom: 1rem; z-index: 5;
            display: flex; justify-content: flex-end; gap: .75rem; flex-wrap: wrap;
        }
        @media (max-width: 768px) { .barre-enregistrer { bottom: 6.5rem; } }
    </style>
</head>
<body>
<?php require_once "includes/nav.php"; ?>
<div class="container my-5" style="max-width: 56rem;">
    <?php $sousOnglet = 'accueil'; require "includes/admin_site_onglets.php"; ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="mb-0">Page d'<span class="vert">accueil</span></h1>
        <a href="/" target="_blank" class="btn btn-outline-light btn-sm rounded-pill">Voir le site ↗</a>
    </div>
    <p class="aide mb-1">Pour écrire un mot en vert, entourez-le de deux étoiles : <code>Ouvert **3 fois par semaine**</code>.</p>
    <p class="aide mb-4">Le site s'affiche en anglais sur les appareils qui ne sont pas en français. Les champs <span class="badge-en">EN</span> sont facultatifs : laissés vides, c'est le texte français qui s'affiche.</p>
    <?php require "includes/if_message.php"; ?>

    <form action="traitements/site_save" method="post" enctype="multipart/form-data" id="formSite">
        <?= csrf_field() ?>

        <div class="carte mb-4">
            <h2 class="h4 mb-3">En-tête</h2>
            <label for="accroche" class="form-label">Accroche *</label>
            <input type="text" class="form-control form-control-lg" id="accroche" name="accroche" maxlength="200" required
                   value="<?= htmlspecialchars($accroche) ?>">
            <p class="aide mt-2 mb-3">Phrase affichée sous « Nocturne PLB », en haut de la page.</p>
            <label for="accroche_en" class="form-label"><span class="badge-en">EN</span> Accroche en anglais</label>
            <input type="text" class="form-control" id="accroche_en" name="accroche_en" maxlength="200"
                   value="<?= htmlspecialchars($accrocheEn) ?>">
        </div>

        <div class="carte mb-4">
            <h2 class="h4 mb-3">Qui sommes-nous ?</h2>
            <label for="presentation" class="form-label">Texte de présentation *</label>
            <textarea class="form-control" id="presentation" name="presentation" rows="6" maxlength="3000" required><?= htmlspecialchars($presentation) ?></textarea>
            <p class="aide mt-2 mb-3">Laissez une ligne vide entre deux paragraphes.</p>
            <label for="presentation_en" class="form-label"><span class="badge-en">EN</span> Présentation en anglais</label>
            <textarea class="form-control" id="presentation_en" name="presentation_en" rows="6" maxlength="3000"><?= htmlspecialchars($presentationEn) ?></textarea>
        </div>

        <div class="carte mb-4">
            <h2 class="h4 mb-1">Blocs image + texte</h2>
            <p class="aide mb-4">Affichés sous « Qui sommes-nous », image et texte en alternance. Videz le titre et le texte d'un bloc pour le supprimer. Images : JPG, PNG ou WebP, format 4:3 conseillé.</p>

            <?php foreach ($blocs as $i => $bloc): $nouveau = $bloc['titre'] === '' && $bloc['texte'] === '' && empty($bloc['image']); ?>
                <div class="bloc-num mb-2"><?= $nouveau ? 'Nouveau bloc (facultatif)' : 'Bloc ' . ($i + 1) ?></div>
                <div class="bloc-admin row g-3 align-items-start">
                    <div class="col-12 col-md-5">
                        <div class="apercu<?= !empty($bloc['image']) ? ' avec-image' : '' ?>" id="apercu<?= $i ?>">
                            <?php if (!empty($bloc['image'])): ?>
                                <img src="/<?= htmlspecialchars(ltrim($bloc['image'], '/')) ?>" alt="">
                            <?php else: ?>
                                <span>Pas d'image<br><small>(cadre « Image à venir »)</small></span>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="blocs[<?= $i ?>][image]" value="<?= htmlspecialchars($bloc['image'] ?? '') ?>">
                        <label class="form-label mt-3" for="image<?= $i ?>">Changer l'image</label>
                        <input type="file" class="form-control champ-image" id="image<?= $i ?>" name="image_<?= $i ?>"
                               accept="image/jpeg,image/png,image/webp" data-apercu="apercu<?= $i ?>">
                        <?php if (!empty($bloc['image'])): ?>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="retirer<?= $i ?>" name="blocs[<?= $i ?>][retirer_image]" value="1">
                                <label class="form-check-label aide" for="retirer<?= $i ?>" style="text-transform:none;font-family:inherit">Retirer l'image</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12 col-md-7">
                        <label class="form-label" for="titre<?= $i ?>">Titre</label>
                        <input type="text" class="form-control mb-3" id="titre<?= $i ?>" name="blocs[<?= $i ?>][titre]" maxlength="150"
                               value="<?= htmlspecialchars($bloc['titre']) ?>">
                        <label class="form-label" for="texte<?= $i ?>">Texte</label>
                        <textarea class="form-control" id="texte<?= $i ?>" name="blocs[<?= $i ?>][texte]" rows="3" maxlength="600"><?= htmlspecialchars($bloc['texte']) ?></textarea>
                        <div class="zone-en mt-3">
                            <label class="form-label" for="titre_en<?= $i ?>"><span class="badge-en">EN</span> Titre en anglais</label>
                            <input type="text" class="form-control mb-3" id="titre_en<?= $i ?>" name="blocs[<?= $i ?>][titre_en]" maxlength="150"
                                   value="<?= htmlspecialchars($bloc['titre_en'] ?? '') ?>">
                            <label class="form-label" for="texte_en<?= $i ?>"><span class="badge-en">EN</span> Texte en anglais</label>
                            <textarea class="form-control" id="texte_en<?= $i ?>" name="blocs[<?= $i ?>][texte_en]" rows="3" maxlength="600"><?= htmlspecialchars($bloc['texte_en'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <?php if ($i < count($blocs) - 1): ?><hr class="my-4 opacity-25"><?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="barre-enregistrer">
            <button type="submit" class="custom-btn" id="btnEnregistrer">Enregistrer</button>
        </div>
    </form>
</div>
<?php require_once "includes/footer2.php"; ?>
<script>
// Les photos de téléphone sont réduites dans le navigateur avant l'envoi (1600 px max, JPEG) :
// l'envoi est plus rapide et passe sous la limite d'upload du serveur.
(function () {
    var MAX = 1600;
    var enCours = 0;
    var bouton = document.getElementById('btnEnregistrer');
    function majBouton() {
        bouton.disabled = enCours > 0;
        bouton.textContent = enCours > 0 ? 'Préparation de l’image…' : 'Enregistrer';
    }
    document.querySelectorAll('.champ-image').forEach(function (champ) {
        champ.addEventListener('change', function () {
            var fichier = champ.files[0];
            var apercu = document.getElementById(champ.dataset.apercu);
            if (!fichier) return;
            if (!/^image\/(jpeg|png|webp)$/.test(fichier.type)) {
                alert('Format non pris en charge : choisissez une image JPG, PNG ou WebP.');
                champ.value = '';
                return;
            }
            var url = URL.createObjectURL(fichier);
            apercu.innerHTML = '<img src="' + url + '" alt="">';
            apercu.classList.add('avec-image');
            if (!window.DataTransfer || !HTMLCanvasElement.prototype.toBlob) return;
            enCours++; majBouton();
            var img = new Image();
            img.onload = function () {
                var echelle = Math.min(1, MAX / Math.max(img.naturalWidth, img.naturalHeight));
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(img.naturalWidth * echelle);
                canvas.height = Math.round(img.naturalHeight * echelle);
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#000';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(function (blob) {
                    if (blob && blob.size < fichier.size) {
                        var dt = new DataTransfer();
                        dt.items.add(new File([blob], fichier.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }));
                        champ.files = dt.files;
                    }
                    enCours--; majBouton();
                }, 'image/jpeg', 0.85);
            };
            img.onerror = function () { enCours--; majBouton(); };
            img.src = url;
        });
    });
})();
</script>
</body>
</html>

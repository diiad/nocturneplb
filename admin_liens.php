<?php
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/only_admin.php";
require_once "includes/csrf.php";
require_once "includes/liens.php";

purger_liens_expires($pdo);
$liens = $pdo->query("SELECT id, titre, url, miniature, date_lien, expire_le FROM lien ORDER BY date_lien DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Mode édition : ?edit=ID pré-remplit le formulaire
$edition = null;
if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT id, titre, url, miniature, date_lien, expire_le FROM lien WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $edition = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
$ancien = $_SESSION['form_lien'] ?? null;
unset($_SESSION['form_lien']);
$form = $ancien ?? $edition ?? ['id' => '', 'titre' => '', 'url' => '', 'date_lien' => date('Y-m-d'), 'expire_le' => ''];
// La miniature vient toujours de la base (un fichier choisi ne survit pas à une erreur de validation)
$miniatureActuelle = $form['id'] && $edition && (int) $edition['id'] === (int) $form['id'] ? $edition['miniature'] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les liens - <?= $webname ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/nav.css">
    <style>
        html, body {
            background-color: #4B4E53;
            background-image: linear-gradient(147deg, #4B4E53 0%, #000000 74%);
            background-attachment: fixed;
            min-height: 100vh;
            color: white;
        }
        .carte {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: rgba(0, 0, 0, 0.35) 0 5px 15px;
        }
        .custom-btn {
            background: linear-gradient(135deg, #444, #666);
            color: white;
            border: none;
            border-radius: 30px;
            padding: .75rem 2rem;
        }
        .custom-btn:hover { filter: brightness(115%); }
        .lien-ligne {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .lien-ligne:last-child { border-bottom: none; }
        .lien-ligne .infos { min-width: 0; flex: 1 1 16rem; display: flex; align-items: center; gap: 1rem; }
        .lien-ligne .infos > div { min-width: 0; }
        .vignette {
            flex-shrink: 0; width: 5.5rem; aspect-ratio: 16 / 9; border-radius: .6rem; overflow: hidden;
            background: rgba(255, 255, 255, .06); display: grid; place-items: center; color: rgba(255, 255, 255, .4);
        }
        .vignette img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .apercu-miniature {
            width: 100%; max-width: 16rem; aspect-ratio: 16 / 9; border-radius: .9rem; overflow: hidden;
            background: rgba(255, 255, 255, .06); border: 2px dashed rgba(255, 255, 255, .25);
            display: grid; place-items: center; color: rgba(255, 255, 255, .55); font-size: .95rem; text-align: center;
        }
        .apercu-miniature img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .apercu-miniature.avec-image { border-style: solid; border-color: rgba(255, 255, 255, .12); }
        .lien-ligne a.url { color: rgba(255, 255, 255, 0.65); font-size: .9rem; overflow-wrap: anywhere; }
        @media (max-width: 576px) { .carte { padding: 1.25rem; } }
        /* Apparition en fondu, comme les cartes des autres pages (dashboard, users…) */
        .carte {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .carte.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body>
<?php require_once "includes/nav.php"; ?>
<div class="container my-5" style="max-width: 50rem;">
    <?php $sousOnglet = 'liens'; require "includes/admin_site_onglets.php"; ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="mb-0">Liens photos &amp; vidéos</h1>
        <a href="liens" target="_blank" class="btn btn-outline-light btn-sm rounded-pill">Voir la page publique ↗</a>
    </div>
    <?php require "includes/if_message.php"; ?>

    <div class="carte mb-4">
        <h2 class="h4 mb-3"><?= $form['id'] ? 'Modifier le lien' : 'Ajouter un lien' ?></h2>
        <form action="traitements/lien_save" method="post" enctype="multipart/form-data" id="formLien">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $form['id']) ?>">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre *</label>
                <input type="text" class="form-control form-control-lg" id="titre" name="titre" maxlength="200" required
                       placeholder="Ex. Album photos — Nocturne de mars" value="<?= htmlspecialchars($form['titre']) ?>">
            </div>
            <div class="mb-3">
                <label for="url" class="form-label">Lien (https://…) *</label>
                <input type="url" class="form-control form-control-lg" id="url" name="url" maxlength="2000" required
                       placeholder="https://" value="<?= htmlspecialchars($form['url']) ?>">
            </div>
            <div class="mb-3">
                <label for="miniature" class="form-label">Miniature (facultatif)</label>
                <div class="apercu-miniature mb-2<?= $miniatureActuelle ? ' avec-image' : '' ?>" id="apercuMiniature">
                    <?php if ($miniatureActuelle): ?>
                        <img src="/<?= htmlspecialchars($miniatureActuelle) ?>" alt="Miniature actuelle">
                    <?php else: ?>
                        <span><i class="bi bi-image d-block fs-3 mb-1"></i>Aucune miniature</span>
                    <?php endif; ?>
                </div>
                <input type="file" class="form-control" id="miniature" name="miniature" accept="image/jpeg,image/png,image/webp" aria-describedby="miniature_aide">
                <div id="miniature_aide" class="form-text text-white-50">JPG, PNG ou WebP. Format paysage conseillé (16:9). L'image est réduite automatiquement avant l'envoi.</div>
                <?php if ($miniatureActuelle): ?>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="retirer_miniature" value="1" id="retirer_miniature">
                        <label class="form-check-label" for="retirer_miniature">Retirer la miniature</label>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="date_lien" class="form-label">Date *</label>
                <input type="date" class="form-control form-control-lg" id="date_lien" name="date_lien" required
                       value="<?= htmlspecialchars($form['date_lien']) ?>">
            </div>
            <div class="mb-4">
                <label for="expire_le" class="form-label">Date d'expiration (facultatif)</label>
                <input type="date" class="form-control form-control-lg" id="expire_le" name="expire_le"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>" aria-describedby="expire_aide"
                       value="<?= htmlspecialchars((string) ($form['expire_le'] ?? '')) ?>">
                <div id="expire_aide" class="form-text text-white-50">Le lien sera supprimé automatiquement à cette date. Laisser vide pour le garder.</div>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <button type="submit" class="custom-btn" id="btnLien" data-libelle="<?= $form['id'] ? 'Enregistrer' : 'Ajouter' ?>"><?= $form['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
                <?php if ($form['id']): ?>
                    <a href="admin_liens" class="btn btn-outline-light rounded-pill px-4">Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="carte">
        <h2 class="h4 mb-2"><?= count($liens) ?> lien<?= count($liens) > 1 ? 's' : '' ?></h2>
        <?php if (empty($liens)): ?>
            <p class="mb-0 opacity-75">Aucun lien pour le moment.</p>
        <?php endif; ?>
        <?php foreach ($liens as $lien): ?>
            <div class="lien-ligne">
                <div class="infos">
                    <div class="vignette">
                        <?php if ($lien['miniature']): ?>
                            <img src="/<?= htmlspecialchars($lien['miniature']) ?>" alt="" loading="lazy">
                        <?php else: ?>
                            <i class="bi bi-image" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                    <strong><?= htmlspecialchars($lien['titre']) ?></strong>
                    <span class="opacity-75 ms-1"><?= date('d/m/Y', strtotime($lien['date_lien'])) ?></span>
                    <?php if ($lien['expire_le']): ?>
                        <span class="badge text-bg-warning ms-1">Expire le <?= date('d/m/Y', strtotime($lien['expire_le'])) ?></span>
                    <?php endif; ?><br>
                    <a class="url" href="<?= htmlspecialchars($lien['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($lien['url']) ?></a>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin_liens?edit=<?= (int) $lien['id'] ?>" class="btn btn-sm btn-outline-light">Modifier</a>
                    <form action="traitements/lien_delete" method="post" onsubmit="return confirm('Supprimer ce lien ?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $lien['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once "includes/footer2.php"; ?>
<script>
// Miniature : aperçu immédiat, puis réduction dans le navigateur (1200 px max, JPEG) avant l'envoi.
(function () {
    var MAX = 1200;
    var champ = document.getElementById('miniature');
    var apercu = document.getElementById('apercuMiniature');
    var bouton = document.getElementById('btnLien');
    var retirer = document.getElementById('retirer_miniature');
    var original = apercu.innerHTML;
    function occupe(oui) {
        bouton.disabled = oui;
        bouton.textContent = oui ? 'Préparation de l’image…' : bouton.dataset.libelle;
    }
    if (retirer) {
        retirer.addEventListener('change', function () {
            apercu.style.opacity = retirer.checked && !champ.files.length ? .35 : 1;
        });
    }
    champ.addEventListener('change', function () {
        var fichier = champ.files[0];
        if (!fichier) {
            apercu.innerHTML = original;
            return;
        }
        if (!/^image\/(jpeg|png|webp)$/.test(fichier.type)) {
            champ.value = '';
            apercu.innerHTML = '<span class="text-warning px-2">Format non pris en charge : choisissez une image JPG, PNG ou WebP.</span>';
            apercu.classList.remove('avec-image');
            return;
        }
        var url = URL.createObjectURL(fichier);
        apercu.innerHTML = '<img src="' + url + '" alt="Aperçu de la miniature">';
        apercu.classList.add('avec-image');
        apercu.style.opacity = 1;
        if (retirer) retirer.checked = false;
        if (!window.DataTransfer || !HTMLCanvasElement.prototype.toBlob) return;
        occupe(true);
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
                occupe(false);
            }, 'image/jpeg', 0.85);
        };
        img.onerror = function () { occupe(false); };
        img.src = url;
    });
})();

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".carte").forEach((carte, i) => {
        setTimeout(() => carte.classList.add("show"), 200 * i);
    });
});
</script>
</body>
</html>

<?php
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/only_staff.php";
require_once "includes/activite.php";
require_once "includes/csrf.php";
$peutSupprimer = est_super_admin();

$parPage = 50;
// Types masqués selon le rôle : nettoyage de l'historique réservé aux super admins,
// changements de rôle cachés aux gestionnaires.
$typesMasques = [];
if (!$peutSupprimer) {
    $typesMasques[] = 'journal_suppression';
}
if (!est_admin()) {
    $typesMasques[] = 'role';
}
$typesVisibles = array_diff_key(ACTIVITE_TYPES, array_flip($typesMasques));
$type = isset($_GET['type'], $typesVisibles[$_GET['type']]) ? $_GET['type'] : '';
$pageCourante = max(1, (int) ($_GET['page'] ?? 1));

$conditions = [];
$params = [];
if ($type) {
    $conditions[] = 'type = ?';
    $params[] = $type;
}
if ($typesMasques) {
    $conditions[] = 'type NOT IN (' . implode(',', array_fill(0, count($typesMasques), '?')) . ')';
    array_push($params, ...$typesMasques);
}
$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$stmt = $pdo->prepare("SELECT COUNT(*) FROM activite $where");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$nbPages = max(1, (int) ceil($total / $parPage));
$pageCourante = min($pageCourante, $nbPages);
$offset = ($pageCourante - 1) * $parPage;

$stmt = $pdo->prepare("SELECT id, created_at, type, message, acteur_id, acteur_nom, cible_id, cible_nom FROM activite $where ORDER BY created_at DESC, id DESC LIMIT $parPage OFFSET $offset");
$stmt->execute($params);
$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$couleurs = [
    'inscription' => 'info', 'role' => 'warning', 'adherent' => 'success', 'adherent_perdu' => 'danger',
    'paiement_ajout' => 'light', 'paiement_suppression' => 'danger', 'saison_ajout' => 'secondary', 'saison_suppression' => 'secondary', 'site_modif' => 'primary', 'journal_suppression' => 'dark', 'partenariat' => 'info', 'partenariat_suivi' => 'warning',
];
// Le nom du membre concerné (inscription, rôle, adhésion, paiement) et celui de l'auteur
// renvoient vers leur fiche edit_user.
$lienMembre = fn(int $id, string $nomHtml): string => '<a href="edit_user?id=' . $id . '" class="lien-membre">' . $nomHtml . '</a>';
$messageHtml = function (array $l) use ($lienMembre): string {
    $html = htmlspecialchars($l['message']);
    if (!$l['cible_id'] || !$l['cible_nom']) {
        return $html;
    }
    $nom = htmlspecialchars($l['cible_nom']);
    return preg_replace('/' . preg_quote($nom, '/') . '/u', $lienMembre((int) $l['cible_id'], $nom), $html, 1);
};
$urlPage = fn(int $p) => 'journal?' . http_build_query(array_filter(['type' => $type, 'page' => $p > 1 ? $p : null]));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d'activité - <?= $webname ?></title>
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
            padding: 1.5rem;
            box-shadow: rgba(0, 0, 0, 0.35) 0 5px 15px;
        }
        .evenement {
            display: grid;
            grid-template-columns: 9.5rem 1fr;
            gap: .25rem 1rem;
            padding: .9rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .evenement:last-child { border-bottom: none; }
        .avec-selection .evenement { grid-template-columns: 1.5rem 9.5rem 1fr; }
        .evenement .form-check-input { margin-top: .2rem; cursor: pointer; }
        .barre-suppression { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: 1rem; }
        .evenement .quand { color: rgba(255, 255, 255, 0.65); font-variant-numeric: tabular-nums; }
        .evenement .lien-membre { color: #fff; font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .evenement .lien-membre:hover { opacity: .8; }
        .evenement .par .lien-membre { color: inherit; font-weight: 500; }
        .evenement .par { color: rgba(255, 255, 255, 0.6); font-size: .875rem; }
        @media (max-width: 576px) {
            .evenement { grid-template-columns: 1fr; }
            .avec-selection .evenement { grid-template-columns: 1.5rem 1fr; }
            .avec-selection .evenement .quand { grid-column: 2; }
            .avec-selection .evenement > div:last-child { grid-column: 2; }
            .carte { padding: 1rem; }
        }
        .pagination .page-link { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.2); }
        .pagination .active .page-link { background: #fff; color: #000; border-color: #fff; }
        .pagination .disabled .page-link { background: transparent; color: rgba(255,255,255,.4); }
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
<div class="container my-5" style="max-width: 60rem;">
    <h1 class="mb-1">Journal d'activité</h1>
    <p class="opacity-75 mb-4">Inscriptions, changements de rôle, passages adhérent et cotisations. <?= $total ?> événement<?= $total > 1 ? 's' : '' ?>.</p>

    <form method="get" class="d-flex flex-column flex-sm-row gap-2 mb-4">
        <select name="type" class="form-select" aria-label="Filtrer par type" onchange="this.form.submit()">
            <option value="">Tous les types</option>
            <?php foreach ($typesVisibles as $cle => $libelle): ?>
                <option value="<?= $cle ?>" <?= $type === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-light">Filtrer</button></noscript>
    </form>

    <?php require 'includes/if_message.php'; ?>

    <?php if ($peutSupprimer && $lignes): ?>
    <form id="form-suppression" action="traitements/journal_delete" method="post"
          onsubmit="return confirm('Supprimer définitivement les éléments sélectionnés de l\'historique ?');">
        <?= csrf_field() ?>
        <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
        <input type="hidden" name="page" value="<?= $pageCourante ?>">
    </form>
    <?php endif; ?>

    <div class="carte<?= $peutSupprimer && $lignes ? ' avec-selection' : '' ?>">
        <?php if ($peutSupprimer && $lignes): ?>
            <div class="barre-suppression">
                <label class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" id="tout-cocher">
                    <span class="form-check-label">Tout sélectionner sur cette page</span>
                </label>
                <button type="submit" form="form-suppression" class="btn btn-sm btn-outline-danger" id="btn-suppression" disabled>
                    <i class="bi bi-trash"></i> Supprimer la sélection
                </button>
            </div>
        <?php endif; ?>
        <?php if (empty($lignes)): ?>
            <p class="mb-0 opacity-75">Aucun événement enregistré<?= $type ? ' pour ce type' : '' ?>. L'historique démarre à la mise en ligne de cette fonctionnalité.</p>
        <?php endif; ?>
        <?php foreach ($lignes as $l): ?>
            <div class="evenement">
                <?php if ($peutSupprimer): ?>
                    <input type="checkbox" class="form-check-input case-evenement" name="ids[]" value="<?= (int) $l['id'] ?>" form="form-suppression" aria-label="Sélectionner cet événement">
                <?php endif; ?>
                <div class="quand"><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></div>
                <div>
                    <span class="badge text-bg-<?= $couleurs[$l['type']] ?? 'secondary' ?> me-1"><?= htmlspecialchars(ACTIVITE_TYPES[$l['type']] ?? $l['type']) ?></span>
                    <?= $messageHtml($l) ?>
                    <?php if ($l['acteur_nom']): ?>
                        <div class="par">par <?= $l['acteur_id'] ? $lienMembre((int) $l['acteur_id'], htmlspecialchars($l['acteur_nom'])) : htmlspecialchars($l['acteur_nom']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($nbPages > 1): ?>
        <div role="navigation" aria-label="Pagination" class="mt-4">
            <ul class="pagination justify-content-center flex-wrap bg-transparent">
                <li class="page-item <?= $pageCourante <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $urlPage($pageCourante - 1) ?>">‹</a>
                </li>
                <?php for ($p = 1; $p <= $nbPages; $p++): ?>
                    <?php if ($p === 1 || $p === $nbPages || abs($p - $pageCourante) <= 2): ?>
                        <li class="page-item <?= $p === $pageCourante ? 'active' : '' ?>">
                            <a class="page-link" href="<?= $urlPage($p) ?>"><?= $p ?></a>
                        </li>
                    <?php elseif (abs($p - $pageCourante) === 3): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <li class="page-item <?= $pageCourante >= $nbPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $urlPage($pageCourante + 1) ?>">›</a>
                </li>
            </ul>
        </div>
    <?php endif; ?>
</div>
<?php require_once "includes/footer2.php"; ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const cases = document.querySelectorAll(".case-evenement");
    const toutCocher = document.getElementById("tout-cocher");
    const bouton = document.getElementById("btn-suppression");
    const majBouton = () => {
        const nb = [...cases].filter(c => c.checked).length;
        if (bouton) bouton.disabled = nb === 0;
        if (toutCocher) { toutCocher.checked = nb === cases.length; toutCocher.indeterminate = nb > 0 && nb < cases.length; }
    };
    cases.forEach(c => c.addEventListener("change", majBouton));
    if (toutCocher) toutCocher.addEventListener("change", () => { cases.forEach(c => c.checked = toutCocher.checked); majBouton(); });

    document.querySelectorAll(".carte").forEach((carte, i) => {
        setTimeout(() => carte.classList.add("show"), 200 * i);
    });
});
</script>
</body>
</html>

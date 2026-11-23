<?php
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/only_admin.php";
require_once "includes/csrf.php";
require_once "includes/demandes.php";

$statut = isset($_GET['statut'], DEMANDE_STATUTS[$_GET['statut']]) ? $_GET['statut'] : '';
$ouverte = (int) ($_GET['id'] ?? 0);

$compteurs = array_fill_keys(array_keys(DEMANDE_STATUTS), 0);
foreach ($pdo->query("SELECT statut, COUNT(*) AS nb FROM demande_partenariat GROUP BY statut") as $ligne) {
    $compteurs[$ligne['statut']] = (int) $ligne['nb'];
}

$sql = "SELECT d.*, u.prenom AS traite_prenom, u.nom AS traite_nom
        FROM demande_partenariat d LEFT JOIN user u ON u.id = d.traite_par"
    . ($statut ? " WHERE d.statut = ?" : "")
    . " ORDER BY FIELD(d.statut, 'nouvelle', 'en_cours', 'acceptee', 'refusee'), d.created_at DESC LIMIT 200";
$stmt = $pdo->prepare($sql);
$stmt->execute($statut ? [$statut] : []);
$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$date = fn(?string $d) => $d ? date('d/m/Y à H:i', strtotime($d)) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de partenariat - <?= $webname ?></title>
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
        .custom-btn {
            background: linear-gradient(135deg, #444, #666);
            color: white;
            border: none;
            border-radius: 30px;
            padding: .6rem 1.75rem;
        }
        .custom-btn:hover { filter: brightness(115%); }
        .filtres { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.25rem; }
        .filtres a {
            padding: .3rem .9rem; border-radius: 999px; border: 1px solid rgba(255, 255, 255, .3);
            color: rgba(255, 255, 255, .8); text-decoration: none; font-size: .9rem;
        }
        .filtres a:hover { color: #fff; border-color: #fff; }
        .filtres a.actif { background: #fff; color: #000; border-color: #fff; }
        .demande { border-bottom: 1px solid rgba(255, 255, 255, 0.12); }
        .demande:last-child { border-bottom: none; }
        .demande > summary {
            list-style: none; cursor: pointer; padding: 1rem 0;
            display: grid; grid-template-columns: 1fr auto; gap: .25rem 1rem; align-items: center;
        }
        .demande > summary::-webkit-details-marker { display: none; }
        .demande > summary:hover .titre { text-decoration: underline; }
        .demande .meta { color: rgba(255, 255, 255, 0.65); font-size: .875rem; }
        .demande .corps { padding: 0 0 1.25rem; }
        .demande dl { display: grid; grid-template-columns: 7.5rem 1fr; gap: .35rem 1rem; margin-bottom: 1rem; }
        .demande dt { font-weight: 400; color: rgba(255, 255, 255, 0.65); }
        .demande dd { margin: 0; overflow-wrap: anywhere; }
        .demande dd a { color: #fff; }
        .demande .message {
            white-space: pre-wrap; overflow-wrap: anywhere; background: rgba(0, 0, 0, 0.25);
            border-radius: .75rem; padding: 1rem; margin-bottom: 1rem;
        }
        .demande.nouvelle .titre::before {
            content: ""; display: inline-block; width: .55rem; height: .55rem; border-radius: 50%;
            background: #0dcaf0; margin-right: .5rem; vertical-align: middle;
        }
        @media (max-width: 576px) {
            .carte { padding: 1rem; }
            .demande dl { grid-template-columns: 1fr; gap: 0; }
            .demande dd { margin-bottom: .5rem; }
        }
        .carte { opacity: 0; transform: translateY(20px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .carte.show { opacity: 1; transform: translateY(0); }
    </style>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body>
<?php require_once "includes/nav.php"; ?>
<div class="container my-5" style="max-width: 50rem;">
    <?php $sousOnglet = 'demandes'; require "includes/admin_site_onglets.php"; ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
        <h1 class="mb-0">Demandes de partenariat</h1>
        <a href="collaborer" target="_blank" class="btn btn-outline-light btn-sm rounded-pill">Voir le formulaire ↗</a>
    </div>
    <p class="opacity-75 mb-4">Envoyées depuis le formulaire de la page « Collaborer ».</p>
    <?php require "includes/if_message.php"; ?>

    <div class="carte">
        <nav class="filtres" aria-label="Filtrer par statut">
            <a href="admin_demandes" class="<?= $statut === '' ? 'actif' : '' ?>">Toutes (<?= array_sum($compteurs) ?>)</a>
            <?php foreach (DEMANDE_STATUTS as $cle => [$libelle]): ?>
                <a href="admin_demandes?statut=<?= $cle ?>" class="<?= $statut === $cle ? 'actif' : '' ?>"><?= $libelle ?> (<?= $compteurs[$cle] ?>)</a>
            <?php endforeach; ?>
        </nav>

        <?php if (empty($demandes)): ?>
            <p class="mb-0 opacity-75">Aucune demande<?= $statut ? ' avec ce statut' : '' ?>.</p>
        <?php endif; ?>

        <?php foreach ($demandes as $d): [$libelleStatut, $couleur] = DEMANDE_STATUTS[$d['statut']] ?? [$d['statut'], 'secondary']; ?>
            <details class="demande <?= $d['statut'] ?>" id="demande-<?= (int) $d['id'] ?>" <?= $ouverte === (int) $d['id'] ? 'open' : '' ?>>
                <summary>
                    <div>
                        <div class="titre"><strong><?= htmlspecialchars($d['structure']) ?></strong> · <?= htmlspecialchars($d['nom']) ?></div>
                        <div class="meta"><?= htmlspecialchars($d['type']) ?> · reçue le <?= $date($d['created_at']) ?></div>
                    </div>
                    <span class="badge text-bg-<?= $couleur ?>"><?= $libelleStatut ?></span>
                </summary>
                <div class="corps">
                    <dl>
                        <dt>Email</dt>
                        <dd><a href="mailto:<?= htmlspecialchars($d['email']) ?>"><?= htmlspecialchars($d['email']) ?></a></dd>
                        <dt>Téléphone</dt>
                        <dd><?= $d['telephone'] ? '<a href="tel:' . htmlspecialchars($d['telephone']) . '">' . htmlspecialchars($d['telephone']) . '</a>' : '—' ?></dd>
                        <dt>Langue</dt>
                        <dd><?= strtoupper(htmlspecialchars($d['langue'])) ?></dd>
                        <?php if ($d['updated_at']): ?>
                            <dt>Dernier suivi</dt>
                            <dd><?= $date($d['updated_at']) ?><?= $d['traite_prenom'] !== null ? ' par ' . htmlspecialchars(trim($d['traite_prenom'] . ' ' . $d['traite_nom'])) : '' ?></dd>
                        <?php endif; ?>
                    </dl>
                    <div class="message"><?= htmlspecialchars($d['message']) ?></div>

                    <form action="traitements/demande_save" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                        <input type="hidden" name="filtre" value="<?= htmlspecialchars($statut) ?>">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-sm-5">
                                <label for="statut-<?= (int) $d['id'] ?>" class="form-label">Statut</label>
                                <select name="statut" id="statut-<?= (int) $d['id'] ?>" class="form-select">
                                    <?php foreach (DEMANDE_STATUTS as $cle => [$libelle]): ?>
                                        <option value="<?= $cle ?>" <?= $d['statut'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="note-<?= (int) $d['id'] ?>" class="form-label">Note interne (non visible par le demandeur)</label>
                                <textarea name="note" id="note-<?= (int) $d['id'] ?>" class="form-control" rows="2" maxlength="2000" style="resize: vertical;"
                                          placeholder="Ex. Appelé le 20/11, rappel prévu la semaine prochaine"><?= htmlspecialchars($d['note'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="submit" class="custom-btn">Enregistrer</button>
                            <a class="btn btn-outline-light rounded-pill px-4"
                               href="mailto:<?= htmlspecialchars($d['email']) ?>?subject=<?= rawurlencode('Re: Partenariat Nocturne PLB – ' . $d['structure']) ?>">Répondre par mail</a>
                        </div>
                    </form>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</div>
<?php require_once "includes/footer2.php"; ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".carte").forEach((carte, i) => {
        setTimeout(() => carte.classList.add("show"), 200 * i);
    });
    const ouverte = document.querySelector(".demande[open]");
    if (ouverte) ouverte.scrollIntoView({ block: "center" });
});
</script>
</body>
</html>

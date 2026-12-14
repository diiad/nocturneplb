<?php
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/only_staff.php";
require_once "includes/csrf.php";
$isAdmin = est_admin();
$isSuperAdmin = est_super_admin();

$stmt = $pdo->prepare("SELECT id, nom, prenom, email, phone, commentaire, instagram, role, consent_promo, consent_promo_le, cgu_acceptees_le FROM user WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    header("Location: users?error=" . urlencode("Utilisateur introuvable."));
    exit();
}

// Onglets : profil et rôle réservés aux admins, paiement pour tout le staff
$sections = $isAdmin
    ? ['profil' => ['person', 'Profil'], 'role' => ['shield-lock', 'Rôle'], 'paiement' => ['cash-coin', 'Paiement']]
    : ['paiement' => ['cash-coin', 'Paiement']];
$sectionActive = isset($sections[$_GET['onglet'] ?? '']) ? $_GET['onglet'] : array_key_first($sections);
$idUser = (int) $user['id'];
$nomComplet = ucfirst(strtolower($user['prenom'])) . ' ' . strtoupper($user['nom']);
$libellesRoles = [0 => 'Adhérent', 2 => 'Gestionnaire', 1 => 'Administrateur', 3 => 'Super admin'];
// Seul un super admin attribue ou retire le rôle super admin ; personne ne modifie son propre rôle.
$rolesProposes = $isSuperAdmin ? $libellesRoles : array_diff_key($libellesRoles, [3 => true]);
$roleModifiable = $idUser !== (int) $_SESSION['id'] && ($isSuperAdmin || !est_super_admin((int) $user['role']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer Profil - <?= $webname ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/nav.css">
    <style>
        html,body {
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
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .carte.show { opacity: 1; transform: translateY(0); }
        .sous-onglets a .bi { margin-right: .35rem; }
        .custom-btn {
            display: block;
            width: 100%;
            padding: .75rem 1.5rem;
            text-align: center;
            background-color: #ffffff20;
            color: white;
            border: 1px solid white;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.3s;
        }
        .custom-btn:hover { background-color: #ffffff40; transform: scale(1.02); color: white; }
        .custom-btn.secondaire { border-color: rgba(255, 255, 255, .4); background: transparent; }
        @media (max-width: 576px) { .carte { padding: 1.25rem; } }
    </style>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body>
<?php require_once "includes/nav.php"; ?>
<div class="container my-5" style="max-width: 40rem;">
    <a href="users" class="d-inline-block mb-3 text-white-50 text-decoration-none">‹ Membres</a>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
        <h1 class="mb-0"><?= htmlspecialchars($nomComplet) ?></h1>
        <span class="badge text-bg-secondary"><?= $libellesRoles[(int) $user['role']] ?? 'Membre' ?></span>
    </div>
    <p class="opacity-75 mb-4"><?= htmlspecialchars($user['email']) ?><?= $user['phone'] ? ' · ' . htmlspecialchars($user['phone']) : '' ?></p>
    <p class="mb-4 small">
        <?php if (!empty($user['consent_promo'])): ?>
            <span class="badge text-bg-success">Accepte les communications promo</span>
        <?php else: ?>
            <span class="badge text-bg-secondary">N'a pas accepté les communications promo</span>
        <?php endif; ?>
        <?php if (!empty($user['consent_promo_le'])): ?>
            <span class="opacity-75">depuis le <?= htmlspecialchars((new DateTime($user['consent_promo_le']))->format('d/m/Y à H:i')) ?></span>
        <?php endif; ?>
        <br><span class="opacity-75">Conditions d'utilisation : <?= !empty($user['cgu_acceptees_le']) ? 'acceptées le ' . htmlspecialchars((new DateTime($user['cgu_acceptees_le']))->format('d/m/Y à H:i')) : 'non acceptées (compte antérieur)' ?></span>
    </p>

    <?php require 'includes/if_message.php'; ?>

    <?php if (count($sections) > 1): ?>
    <nav class="sous-onglets mb-4" aria-label="Sections">
        <?php foreach ($sections as $cle => [$icone, $libelle]): ?>
            <a href="edit_user?id=<?= $idUser ?>&onglet=<?= $cle ?>" data-onglet="<?= $cle ?>"
               class="<?= $cle === $sectionActive ? 'actif' : '' ?>" <?= $cle === $sectionActive ? 'aria-current="page"' : '' ?>>
                <i class="bi bi-<?= $icone ?>"></i><?= $libelle ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if ($isAdmin): ?>
    <section class="carte" data-panneau="profil" <?= $sectionActive !== 'profil' ? 'hidden' : '' ?>>
        <h2 class="h4 mb-3">Éditer le profil</h2>
        <form action="traitements/update_user" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $idUser ?>">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars(ucfirst(strtolower($user['prenom']))) ?>" required readonly>
                </div>
                <div class="col-sm-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars(strtoupper($user['nom'])) ?>" required readonly>
                </div>
                <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="col-sm-6">
                    <label for="phone" class="form-label">Téléphone</label>
                    <input type="tel" inputmode="tel" autocomplete="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
                </div>
                <div class="col-sm-6">
                    <label for="instagram" class="form-label">Instagram</label>
                    <input type="text" class="form-control" id="instagram" name="instagram" value="<?= htmlspecialchars($user['instagram'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label for="commentaire" class="form-label">Commentaire</label>
                    <textarea class="form-control" id="commentaire" name="commentaire" rows="3" style="resize: vertical;"><?= htmlspecialchars($user['commentaire'] ?? '') ?></textarea>
                </div>
            </div>
            <button type="submit" class="custom-btn mt-4">Enregistrer</button>
        </form>
    </section>

    <section class="carte" data-panneau="role" <?= $sectionActive !== 'role' ? 'hidden' : '' ?>>
        <h2 class="h4 mb-3">Changer le rôle</h2>
        <?php if (!$roleModifiable): ?>
            <p class="mb-0 opacity-75"><?= $idUser === (int) $_SESSION['id'] ? 'Vous ne pouvez pas modifier votre propre rôle.' : 'Seul un super admin peut modifier le rôle d\'un super admin.' ?></p>
        <?php else: ?>
        <form action="traitements/update_role" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $idUser ?>">
            <label for="role" class="form-label">Rôle</label>
            <select name="role" id="role" class="form-select form-select-lg" required>
                <?php foreach ($rolesProposes as $valeur => $libelle): ?>
                    <option value="<?= $valeur ?>" <?= (int) $user['role'] === $valeur ? 'selected' : '' ?>><?= $libelle ?></option>
                <?php endforeach; ?>
            </select>
            <p class="form-text text-white-50 mt-2 mb-0">Gestionnaire : membres, paiements et journal. Administrateur : accès complet (stats, site, journal).<?= $isSuperAdmin ? ' Super admin : comme administrateur, et peut supprimer des éléments du journal.' : '' ?></p>
            <button type="submit" class="custom-btn mt-4" onclick="return confirm('Confirmer le changement de rôle ?');">Changer le rôle</button>
        </form>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <section class="carte" data-panneau="paiement" <?= $sectionActive !== 'paiement' ? 'hidden' : '' ?>>
        <h2 class="h4 mb-3">Ajouter un paiement</h2>
        <form action="traitements/paiement_verif" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="search" value="<?= htmlspecialchars($user['phone']) ?>">
            <input type="hidden" name="retour_id" value="<?= $idUser ?>">
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="montant" class="form-label">Montant (€)</label>
                    <input type="text" inputmode="decimal" class="form-control form-control-lg" name="montant" id="montant" placeholder="0,00" required>
                </div>
                <div class="col-sm-6">
                    <label for="saison_id" class="form-label">Saison</label>
                    <select name="saison_id" id="saison_id" class="form-select form-select-lg" required>
                        <?php
                        $query = $pdo->query("SELECT id, CONCAT(annee_debut, '-', annee_fin) AS nom_saison, active FROM saison ORDER BY annee_debut DESC");
                        while ($row = $query->fetch()) {
                            echo '<option value="' . (int) $row['id'] . '"' . ($row['active'] ? ' selected' : '') . '>' . htmlspecialchars($row['nom_saison']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="custom-btn mt-4">Enregistrer le paiement</button>
            <?php if ($isAdmin): ?>
                <a href="show_paiement?user_id=<?= $idUser ?>" class="custom-btn secondaire mt-2">Voir tous les paiements</a>
            <?php endif; ?>
        </form>
    </section>
</div>
<?php require_once "includes/footer2.php"; ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const panneaux = document.querySelectorAll("[data-panneau]");
        const montrer = (p) => { p.classList.remove("show"); requestAnimationFrame(() => setTimeout(() => p.classList.add("show"), 20)); };
        panneaux.forEach((p) => { if (!p.hidden) montrer(p); });

        // Changement d'onglet sans recharger ; l'URL garde l'onglet (retour arrière, rechargement)
        document.querySelectorAll(".sous-onglets [data-onglet]").forEach((lien) => {
            lien.addEventListener("click", (e) => {
                e.preventDefault();
                const cible = lien.dataset.onglet;
                document.querySelectorAll(".sous-onglets [data-onglet]").forEach((l) => {
                    const actif = l === lien;
                    l.classList.toggle("actif", actif);
                    actif ? l.setAttribute("aria-current", "page") : l.removeAttribute("aria-current");
                });
                panneaux.forEach((p) => {
                    p.hidden = p.dataset.panneau !== cible;
                    if (!p.hidden) montrer(p);
                });
                history.replaceState(null, "", lien.href);
            });
        });
    });
</script>
</body>
</html>

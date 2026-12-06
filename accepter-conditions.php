<?php
// Proposée une fois, après la connexion, aux membres inscrits avant la mise en place des conditions d'utilisation.
// Non bloquante : « Plus tard » mène à l'espace membre (les conditions s'appliquent de toute façon, cf. conditions.php §10).
session_start();
require_once "includes/global.php";
require_once "includes/isset_connection.php";
require_once "includes/bdd.php";
require_once "includes/csrf.php";
require_once "includes/legal.php";
$site = require "includes/site.php";

$stmt = $pdo->prepare("SELECT prenom, consent_promo, cgu_acceptees_le FROM user WHERE id = :id");
$stmt->execute(['id' => $_SESSION['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user || !conditions_a_confirmer($user['cgu_acceptees_le'])) {
    header("Location: dashboard");
    exit();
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
    <title>Conditions d'utilisation - <?= $webname ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body { background-color: #4B4E53; background-image: linear-gradient(147deg, #4B4E53 0%, #000000 74%); min-height: 100vh; color: #fff; }
        .container { min-height: 90vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 0 1rem; }
        .formulaire { max-width: 34rem; width: 100%; padding: 2rem; border-radius: 1rem; }
        .Basdepage { display: flex; flex-direction: column; align-items: center; gap: .5rem; }
    </style>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body>
<div class="container">
    <a href="/"><img src="/img/logo_rond_blanc.png" alt="Nocturne PLB" class="logo-rond"></a>
    <div class="formulaire main">
        <?php require_once 'includes/if_message.php'; ?>
        <h1>Nos <span class="vert">conditions</span></h1>
        <p>
            Bonjour <?= htmlspecialchars($user['prenom']) ?>,
            nous avons mis en place des conditions d'utilisation pour le site et les sessions.
            Elles précisent notamment que l'adhésion n'est pas remboursable et comment sont utilisées les photos prises pendant les sessions.
        </p>
        <p class="small opacity-75">
            En continuant à utiliser le site ou à participer aux sessions, vous êtes considéré(e) comme les ayant acceptées.
            Merci de les confirmer ci-dessous.
        </p>
        <form action="traitements/accepter_conditions" method="POST">
            <?= csrf_field() ?>
            <label class="consentement" for="cgu">
                <input type="checkbox" name="cgu" id="cgu" value="1" required>
                <span>J'ai lu et j'accepte les <a href="/conditions" target="_blank">conditions d'utilisation</a>.</span>
            </label>
            <?php if (empty($user['consent_promo'])): ?>
                <label class="consentement" for="consent_promo">
                    <input type="checkbox" name="consent_promo" id="consent_promo" value="1">
                    <span>J'accepte de recevoir les actualités, événements et offres de Nocturne PLB (y compris celles de ses partenaires, envoyées par l'association) par email, SMS ou message Instagram. <em>Facultatif, modifiable à tout moment depuis mon profil.</em></span>
                </label>
            <?php endif; ?>
            <p class="mention-rgpd">Plus d'informations : <a href="/confidentialite" target="_blank">politique de confidentialité</a>.</p>
            <div class="Basdepage py-3">
                <button class="btn-login mb-2" type="submit">Confirmer</button>
                <a href="dashboard" class="text-light opacity-75">Plus tard</a>
            </div>
        </form>
    </div>
</div>
<?php require_once "includes/footer.php"; ?>
</body>
</html>

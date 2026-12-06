<?php
// Politique de confidentialité (RGPD, art. 13).
// Les informations sur l'association se règlent dans includes/site.php ('legal').
$page = 'confidentialite';
$titrePage = 'Politique de confidentialité';
require_once 'includes/public_header.php';
$legal = $site['legal'];
$asso = htmlspecialchars($legal['association'] !== '' ? $legal['association'] : $site['nom']);
$email = htmlspecialchars($site['email']);
$maj = DateTime::createFromFormat('Y-m-d', $legal['mise_a_jour']);
?>
<section class="section">
    <div class="container texte-legal" style="max-width: 48rem;">
        <h1 class="mb-2">Politique de confidentialité</h1>
        <?php if ($maj): ?>
            <p class="opacity-75 mb-4">Dernière mise à jour : <?= $maj->format('d/m/Y') ?></p>
        <?php endif; ?>

        <h2>Qui est responsable de vos données ?</h2>
        <p>
            L'association <?= $asso ?><?= $legal['association'] !== '' ? ' (' . htmlspecialchars($site['nom']) . ')' : '' ?> est responsable des données collectées sur ce site.
            Pour toute question : <a href="mailto:<?= $email ?>"><?= $email ?></a>.
        </p>

        <h2>Quelles données, pourquoi et sur quelle base ?</h2>
        <div class="table-responsive">
            <table class="table table-dark table-bordered align-top small">
                <thead>
                <tr><th>Usage</th><th>Données</th><th>Base légale</th><th>Durée de conservation</th></tr>
                </thead>
                <tbody>
                <tr>
                    <td>Créer et gérer votre compte membre, votre adhésion et vos paiements</td>
                    <td>Nom, prénom, téléphone, email, identifiant Instagram, mot de passe (chiffré), paiements et solde</td>
                    <td>Exécution de l'adhésion (art. 6.1.b RGPD)</td>
                    <td>Pendant l'adhésion, puis 3 ans après votre dernière activité. Les justificatifs de paiement : 10 ans (obligation comptable)</td>
                </tr>
                <tr>
                    <td>Vous envoyer nos actualités, événements et offres (email, SMS, message Instagram)</td>
                    <td>Prénom, nom, email, téléphone, identifiant Instagram</td>
                    <td><strong>Votre consentement</strong> (art. 6.1.a RGPD et art. L34-5 du Code des postes et des communications électroniques)</td>
                    <td>Jusqu'au retrait de votre consentement, ou 3 ans sans échange avec vous</td>
                </tr>
                <tr>
                    <td>Répondre aux demandes de partenariat (page « Collaborer »)</td>
                    <td>Nom, structure, email, téléphone, message</td>
                    <td>Mesures précontractuelles et intérêt légitime à développer nos partenariats</td>
                    <td>3 ans après le dernier échange</td>
                </tr>
                <tr>
                    <td>Sécuriser le site et garder une trace des actions de gestion</td>
                    <td>Journal des actions de l'espace membre, journaux techniques du serveur (adresse IP)</td>
                    <td>Intérêt légitime (sécurité)</td>
                    <td>1 an au maximum</td>
                </tr>
                </tbody>
            </table>
        </div>

        <h2>Communications promotionnelles</h2>
        <p>
            Nous ne vous envoyons nos actualités et offres que si vous l'avez accepté, en cochant la case prévue
            à l'inscription ou dans votre profil. Cette case n'est jamais cochée par défaut et l'inscription ne dépend pas de ce choix.
        </p>
        <p>
            Vous pouvez retirer votre accord à tout moment, sans justification : depuis
            <a href="profil_edit">votre profil</a>, en répondant « STOP » à un SMS, via le lien de désinscription
            présent dans nos emails, ou en nous écrivant à <a href="mailto:<?= $email ?>"><?= $email ?></a>.
            Nous gardons la date de votre choix comme preuve de votre consentement.
        </p>
        <p>
            Ces messages peuvent présenter des offres de nos partenaires, mais c'est toujours l'association qui les envoie :
            <strong>vos coordonnées ne sont ni vendues ni transmises à nos partenaires.</strong>
        </p>

        <h2>Qui a accès à vos données ?</h2>
        <p>
            Seuls les membres de l'association chargés de la gestion (administrateurs et gestionnaires) y ont accès,
            pour les besoins décrits ci-dessus. Notre hébergeur, OVHcloud, stocke les données pour notre compte.
            Le serveur est situé au Royaume-Uni, pays reconnu par la Commission européenne comme offrant un niveau
            de protection adéquat.
        </p>
        <p>
            Pour afficher correctement les pages, le site charge des fichiers de mise en forme depuis le service jsDelivr,
            qui reçoit alors votre adresse IP de manière technique.
        </p>

        <h2>Photos et vidéos des événements</h2>
        <p>
            Des photos et vidéos sont prises lors de nos événements et peuvent être publiées sur ce site et sur nos réseaux sociaux.
            Si vous ne souhaitez pas apparaître, signalez-le à l'équipe sur place ou écrivez-nous :
            nous retirerons les contenus où vous êtes reconnaissable.
        </p>

        <h2>Sécurité</h2>
        <p>
            Le site est accessible uniquement en HTTPS et les mots de passe sont enregistrés sous forme chiffrée :
            personne, y compris l'association, ne peut les lire.
        </p>

        <h2>Vos droits</h2>
        <p>
            Vous pouvez accéder à vos données, les faire corriger ou supprimer, en limiter l'utilisation, vous opposer
            à leur traitement, les récupérer dans un format lisible (portabilité) et retirer votre consentement à tout moment.
            Écrivez-nous à <a href="mailto:<?= $email ?>"><?= $email ?></a> : nous répondons sous un mois.
        </p>
        <p>
            Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL
            (<a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener">www.cnil.fr/fr/plaintes</a>).
        </p>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

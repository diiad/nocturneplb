<?php
// Conditions d'utilisation du site et de participation à Nocturne PLB.
// Les informations sur l'association se règlent dans includes/site.php ('legal').
$page = 'conditions';
$titrePage = "Conditions d'utilisation";
require_once 'includes/public_header.php';
$legal = $site['legal'];
$asso = htmlspecialchars($legal['association'] !== '' ? $legal['association'] : $site['nom']);
$nom = htmlspecialchars($site['nom']);
$email = htmlspecialchars($site['email']);
$maj = DateTime::createFromFormat('Y-m-d', $legal['conditions_mise_a_jour'] ?? '');

// Montant de la saison en cours, si une saison est active
$saison = null;
$pdo = site_contenu_pdo(); // connexion qui ne bloque pas la page si la base est indisponible
try {
    if ($pdo) {
        $saison = $pdo->query("SELECT annee_debut, annee_fin, prix FROM saison WHERE active = 1 ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
    }
} catch (Throwable $e) {
    $saison = null;
}
?>
<section class="section">
    <div class="container texte-legal" style="max-width: 48rem;">
        <h1 class="mb-2">Conditions d'utilisation</h1>
        <?php if ($maj): ?>
            <p class="opacity-75 mb-4">Dernière mise à jour : <?= $maj->format('d/m/Y') ?></p>
        <?php endif; ?>

        <h2>1. Objet</h2>
        <p>
            <?= $nom ?> est une activité de l'association <?= $asso ?>. Les présentes conditions encadrent l'utilisation
            du site nocturneplb.com, la création d'un compte membre, l'adhésion et la participation aux sessions et événements.
            En créant un compte, en utilisant l'espace membre ou en participant aux sessions, vous acceptez ces conditions.
            Les membres inscrits avant leur mise en place sont considérés comme les ayant acceptées.
        </p>

        <h2>2. Compte membre</h2>
        <p>
            Vous vous engagez à fournir des informations exactes et à les tenir à jour. Un compte est strictement personnel :
            une seule personne par compte, et vous êtes responsable de la confidentialité de votre mot de passe.
        </p>
        <p>
            L'association peut suspendre ou supprimer un compte en cas d'informations fausses, d'utilisation abusive du site
            ou de manquement aux présentes conditions.
        </p>

        <h2>3. Adhésion et paiement</h2>
        <p>
            L'adhésion est valable pour une saison. Son montant est fixé par l'association pour chaque saison<?php if ($saison): ?>
            (<strong><?= htmlspecialchars(number_format((float) $saison['prix'], 2, ',', ' ')) ?> €</strong> pour la saison
            <?= htmlspecialchars($saison['annee_debut'] . '-' . $saison['annee_fin']) ?>)<?php endif; ?>.
        </p>
        <p>
            Elle se règle en espèces auprès d'un responsable, par virement ou par application de paiement (Lydia, Wero…),
            en une ou plusieurs fois. Vous pouvez participer aux sessions en payant au fur et à mesure, à condition que
            le montant total soit réglé avant la fin de la saison. Vos paiements sont enregistrés et consultables dans votre espace membre.
        </p>
        <p>
            En cas de montant impayé, l'association peut refuser l'accès aux sessions jusqu'à régularisation.
        </p>

        <h2>4. Pas de remboursement</h2>
        <p>
            Les sommes versées pour l'adhésion ne sont pas remboursées, quel qu'en soit le motif (absence, arrêt en cours de saison,
            blessure, déménagement…). Seule exception : l'annulation de la saison entière par l'association.
            L'annulation ponctuelle d'une session (salle indisponible, événement exceptionnel) ne donne pas lieu à remboursement.
        </p>

        <h2>5. Participation aux sessions</h2>
        <p>
            Les sessions sont ouvertes à tous les niveaux. Chaque participant s'engage à respecter les autres joueuses et joueurs,
            les bénévoles, le matériel, les lieux et les consignes des responsables présents.
        </p>
        <p>
            Tout comportement violent, discriminatoire, harcelant ou dangereux peut entraîner l'exclusion temporaire ou définitive,
            sans remboursement.
        </p>
        <p>
            Chacun pratique sous sa propre responsabilité et doit s'assurer que son état de santé lui permet de jouer au basket.
        </p>

        <h2>6. Assurance et responsabilité</h2>
        <p>
            Nous vous invitons fortement à disposer d'une assurance personnelle (responsabilité civile et individuelle accident)
            couvrant la pratique du basket.
        </p>
        <p>
            L'association n'est pas responsable de la perte, du vol ou de la dégradation de vos affaires personnelles pendant
            les sessions et événements, et sa responsabilité ne peut être engagée qu'en cas de faute de sa part.
        </p>

        <h2>7. Photos et vidéos</h2>
        <p>
            Des photos et vidéos sont prises pendant les sessions et événements. En participant, vous acceptez d'y apparaître
            et que ces images soient publiées, sans contrepartie, sur le site et les réseaux sociaux de <?= $nom ?> et de
            l'association <?= $asso ?>, pour faire connaître leurs activités.
        </p>
        <p>
            Vous pouvez à tout moment le refuser : signalez-le à l'équipe sur place ou écrivez-nous à
            <a href="mailto:<?= $email ?>"><?= $email ?></a>, et nous retirerons les contenus où vous êtes reconnaissable.
        </p>

        <h2>8. Données personnelles</h2>
        <p>
            L'utilisation de vos données est détaillée dans notre <a href="confidentialite">politique de confidentialité</a>.
            Recevoir nos communications promotionnelles reste facultatif et se règle dans votre profil.
        </p>

        <h2>9. Disponibilité du site</h2>
        <p>
            Nous faisons notre possible pour que le site soit accessible, sans pouvoir le garantir en permanence
            (maintenance, panne, cas de force majeure).
        </p>

        <h2>10. Évolution des conditions</h2>
        <p>
            Ces conditions sont susceptibles d'évoluer, notamment pour suivre l'organisation des sessions ou la réglementation.
            La version en vigueur est celle publiée sur cette page, avec sa date de mise à jour.
        </p>
        <p>
            En cas de modification, les membres en sont informés à leur prochaine connexion, sans avoir à les accepter de nouveau :
            continuer à utiliser le site ou à participer aux sessions après la publication d'une nouvelle version vaut acceptation de celle-ci.
        </p>

        <h2>11. Droit applicable et litiges</h2>
        <p>
            Ces conditions sont soumises au droit français. En cas de désaccord, écrivez-nous d'abord à
            <a href="mailto:<?= $email ?>"><?= $email ?></a> pour trouver une solution amiable.
            À défaut, le litige sera porté devant les tribunaux compétents.
        </p>
    </div>
</section>
<?php require_once 'includes/public_footer.php'; ?>

<?php
// Contenu du site public (accueil, contact, collaborer).
// Valeurs par défaut. Les champs de la page d'accueil (accroche, présentation, blocs)
// se modifient depuis l'espace admin (admin_site) : ce qui est enregistré en base remplace ces valeurs.
// Les images vont dans img/site/ (formats jpg/png/webp, idéalement < 500 Ko).
// Mots forts en vert : les entourer de **…**, ex. 'Ouvert **3 fois par semaine**'.

$site = [
    'nom' => 'Nocturne PLB',
    'nom_long' => 'Paris Lady Basket',

    // Accueil / Qui sommes-nous
    'accroche' => 'La Nocturne est un **open gym** dédié au basket',
    'presentation' => [ // À REMPLACER : un paragraphe par ligne du tableau
        "Nocturne PLB est l'association du **Paris Lady Basket**. Nous organisons chaque saison des rencontres et des événements autour du basket.",
        "Rejoindre l'association, c'est participer à la vie du club, à nos soirées et à nos tournois, **sur et en dehors du terrain**.",
    ],
    // À REMPLACER : blocs affichés sous « Qui sommes-nous », image et texte en alternance.
    // 'image' : chemin depuis la racine (ex. 'img/site/jeu.jpg'). Vide = cadre provisoire.
    // Mettre [] pour masquer la section.
    'valeurs' => [
        ['titre' => 'Ouvert **3 fois par semaine**', 'texte' => 'Des sessions tout au long de la saison.', 'image' => ''],
        ['titre' => 'Les **événements**', 'texte' => 'Des soirées et des tournois ouverts à nos adhérent(e)s et à leurs proches.', 'image' => ''],
        ['titre' => 'À toutes et tous, **quel que soit votre niveau**', 'texte' => 'Un réseau de joueuses, de joueurs, de bénévoles et de partenaires.', 'image' => 'img/site/communaute.jpg'],
    ],
    // Chemins depuis la racine du site, ex. 'img/site/equipe.jpg'. Laisser vide pour masquer la galerie.
    'visuels' => [], // À REMPLACER

    // Nous contacter
    'email' => 'contact@nocturneplb.com', // À REMPLACER si l'adresse est différente
    'reseaux' => [ // icône Bootstrap Icons => [libellé, url]. Supprimer les lignes inutiles.
        'instagram' => ['Instagram', 'https://www.instagram.com/nocturne_plb/'],
        'tiktok' => ['TikTok', 'https://www.tiktok.com/@nocturne_plb'],
    ],

    // Mentions légales et politique de confidentialité (pages mentions-legales et confidentialite).
    // À COMPLÉTER : un champ vide s'affiche « [à compléter] » sur le site.
    'legal' => [
        'association' => 'Paris Lady Basket', // nom officiel déclaré en préfecture (Nocturne PLB est une activité de l'association)
        'siege' => '',              // adresse du siège social
        'rna' => '',                // numéro RNA (W…) ; SIRET si l'association en a un
        'directeur_publication' => '', // en général le ou la président(e)
        'mise_a_jour' => '2026-12-06', // date de la dernière modification des textes légaux
        // Date de la dernière modification des conditions d'utilisation. La changer affiche un message d'information
        // aux membres à leur prochaine connexion (pas de nouvelle acceptation demandée).
        'conditions_mise_a_jour' => '2026-12-06',
        'hebergeur' => 'OVH SAS — 2 rue Kellermann, 59100 Roubaix, France — www.ovhcloud.com',
    ],

    // Collaborer (sponsors, marques, partenaires, collaborations)
    'partenariat_intro' => "Marques, sponsors, partenaires : associez votre image à une **communauté sportive et engagée**.", // À REMPLACER
    'partenariat_offres' => [ // À REMPLACER : ce que l'association propose (titre => texte)
        'Visibilité' => 'Votre logo sur nos supports de communication, nos réseaux sociaux et lors de nos événements.',
        'Événements' => 'Une présence lors de nos soirées et tournois, au contact de notre communauté.',
        'Sur mesure' => 'Dotations, opérations spéciales, contenus : on construit le partenariat ensemble.',
    ],
    'partenariat_types' => ['Marque', 'Sponsor', 'Partenaire', 'Autre'], // libellés traduits dans lang/*.php (type.*)

    // Traductions anglaises (page affichée en anglais si l'appareil n'est pas en français).
    // Un texte vide ou absent = on affiche le français. Les blocs suivent le même ordre que 'valeurs'.
    'traductions' => [
        'en' => [
            'accroche' => 'La Nocturne is an **open gym** dedicated to basketball',
            'presentation' => [
                "Nocturne PLB is the association of **Paris Lady Basket**. Every season, we organise games and events around basketball.",
                "Joining the association means taking part in club life, our evenings and our tournaments, **on and off the court**.",
            ],
            'valeurs' => [
                ['titre' => 'Open **3 times a week**', 'texte' => 'Sessions all season long.'],
                ['titre' => '**Events**', 'texte' => 'Evenings and tournaments open to our members and their loved ones.'],
                ['titre' => 'For everyone, **whatever your level**', 'texte' => 'A network of players, volunteers and partners.'],
            ],
            'partenariat_intro' => 'Brands, sponsors, partners: associate your image with a **committed sports community**.',
            'partenariat_offres' => [
                'Visibility' => 'Your logo on our communication materials, our social media and at our events.',
                'Events' => 'A presence at our evenings and tournaments, in contact with our community.',
                'Tailor-made' => 'Equipment, special operations, content: we build the partnership together.',
            ],
        ],
    ],
];

// Surcharge par le contenu enregistré en base (table site_contenu, cf. sql/migrations/002_site_contenu.sql).
require_once __DIR__ . '/site_contenu.php';
$bdd = site_contenu_lire();
$defautFr = $site; // pour savoir si un texte a été modifié depuis l'admin
foreach (['accroche', 'presentation', 'valeurs'] as $cle) {
    if (isset($bdd[$cle])) {
        $site[$cle] = $bdd[$cle];
    }
}
// Version anglaise : celle saisie dans l'admin si elle existe ; sinon la traduction par défaut ci-dessus,
// seulement si le texte français n'a pas été modifié (sinon elle ne correspondrait plus : on affiche le français).
$en = &$site['traductions']['en'];
$en['accroche'] = ($bdd['accroche_en'] ?? '') !== '' ? $bdd['accroche_en']
    : ($site['accroche'] === $defautFr['accroche'] ? $en['accroche'] : '');
$en['presentation'] = !empty($bdd['presentation_en']) ? $bdd['presentation_en']
    : ($site['presentation'] === $defautFr['presentation'] ? $en['presentation'] : []);
$enValeurs = [];
foreach ($site['valeurs'] as $i => $bloc) {
    foreach (['titre', 'texte'] as $champ) {
        $saisi = $bloc[$champ . '_en'] ?? '';
        $inchange = ($defautFr['valeurs'][$i][$champ] ?? null) === $bloc[$champ];
        $enValeurs[$i][$champ] = $saisi !== '' ? $saisi : ($inchange ? ($en['valeurs'][$i][$champ] ?? '') : '');
    }
}
$en['valeurs'] = $enValeurs;
unset($en);
return $site;

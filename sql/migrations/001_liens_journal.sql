-- Migration : onglet Liens + journal d'activité
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/001_liens_journal.sql
-- Compatible MySQL 8 et MariaDB.

CREATE TABLE IF NOT EXISTS `lien` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(200) NOT NULL,
  `url` varchar(2000) NOT NULL,
  `date_lien` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lien_date` (`date_lien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Les noms sont copiés au moment de l'action pour que l'historique reste lisible
-- même si un utilisateur change de nom ou est supprimé (pas de clé étrangère).
CREATE TABLE IF NOT EXISTS `activite` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `type` varchar(30) NOT NULL,
  `message` varchar(500) NOT NULL,
  `acteur_id` int(11) NULL DEFAULT NULL,
  `acteur_nom` varchar(201) NULL DEFAULT NULL,
  `cible_id` int(11) NULL DEFAULT NULL,
  `cible_nom` varchar(201) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_activite_date` (`created_at`),
  KEY `idx_activite_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

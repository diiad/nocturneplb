-- Migration : demandes envoyées depuis le formulaire « Rejoins-nous », suivies dans le back-office (admin_demandes).
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/005_demandes_partenariat.sql
-- Compatible MySQL 8 et MariaDB.

CREATE TABLE IF NOT EXISTS `demande_partenariat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` datetime NOT NULL,
  `nom` varchar(100) NOT NULL,
  `structure` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(30) NULL DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `langue` varchar(5) NOT NULL DEFAULT 'fr',
  -- nouvelle | en_cours | acceptee | refusee
  `statut` varchar(20) NOT NULL DEFAULT 'nouvelle',
  `note` text NULL DEFAULT NULL,
  `traite_par` int(11) NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_demande_statut` (`statut`),
  KEY `idx_demande_date` (`created_at`),
  CONSTRAINT `fk_demande_traite_par` FOREIGN KEY (`traite_par`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

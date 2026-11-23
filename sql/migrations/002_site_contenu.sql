-- Migration : contenu de la page d'accueil modifiable depuis l'espace admin (admin_site).
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/002_site_contenu.sql
-- Compatible MySQL 8 et MariaDB. Tant que la table est vide, les valeurs de includes/site.php s'appliquent.

CREATE TABLE IF NOT EXISTS site_contenu (
    cle        VARCHAR(50)  NOT NULL PRIMARY KEY,
    valeur     MEDIUMTEXT   NOT NULL,
    updated_at DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

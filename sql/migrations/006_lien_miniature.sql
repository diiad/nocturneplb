-- Migration : miniature facultative sur les liens photos & vidéos.
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/006_lien_miniature.sql
-- Compatible MySQL 8 et MariaDB. NULL = pas de miniature. Les images sont dans img/liens/.

ALTER TABLE `lien`
  ADD COLUMN `miniature` varchar(255) NULL DEFAULT NULL AFTER `url`;

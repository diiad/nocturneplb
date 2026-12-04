-- Migration : date d'expiration facultative sur les liens photos & vidéos.
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/003_lien_expiration.sql
-- Compatible MySQL 8 et MariaDB. NULL = le lien n'expire jamais.

ALTER TABLE `lien`
  ADD COLUMN `expire_le` date NULL DEFAULT NULL AFTER `date_lien`,
  ADD KEY `idx_lien_expire` (`expire_le`);

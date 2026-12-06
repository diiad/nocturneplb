-- Migration : consentement aux communications promotionnelles (RGPD + art. L34-5 du CPCE).
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/007_consentement_promo.sql
-- Compatible MySQL 8 et MariaDB.
-- consent_promo = 0 par défaut : sans case cochée par la personne, pas de communication promotionnelle.
-- consent_promo_le garde la date du dernier choix (preuve du consentement ou du retrait).

ALTER TABLE `user`
  ADD COLUMN `consent_promo` tinyint(1) NOT NULL DEFAULT 0 AFTER `commentaire`,
  ADD COLUMN `consent_promo_le` datetime NULL DEFAULT NULL AFTER `consent_promo`;

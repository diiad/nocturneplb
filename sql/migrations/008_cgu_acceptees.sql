-- Migration : date d'acceptation des conditions d'utilisation (page /conditions).
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/008_cgu_acceptees.sql
-- Compatible MySQL 8 et MariaDB.
-- cgu_acceptees_le : date d'acceptation (NULL = compte créé avant la mise en place des conditions, acceptation demandée une fois).
-- conditions_vues_le : date à laquelle le membre a été informé de la dernière mise à jour (les mises à jour ne demandent pas de nouvelle acceptation).

ALTER TABLE `user`
  ADD COLUMN `cgu_acceptees_le` datetime NULL DEFAULT NULL AFTER `consent_promo_le`,
  ADD COLUMN `conditions_vues_le` datetime NULL DEFAULT NULL AFTER `cgu_acceptees_le`;

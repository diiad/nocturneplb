-- Migration : on garde qui a saisi chaque paiement.
-- À exécuter une fois sur la base NOCTURNEPLB (local et prod) :
--   mysql -u <user> -p NOCTURNEPLB < sql/migrations/004_paiement_auteur.sql
-- Compatible MySQL 8 et MariaDB. NULL = paiement saisi avant cette migration (auteur inconnu).

ALTER TABLE `paiement`
  ADD COLUMN `ajoute_par` int(11) NULL DEFAULT NULL AFTER `date_paiement`,
  ADD KEY `idx_paiement_ajoute_par` (`ajoute_par`),
  ADD CONSTRAINT `fk_paiement_ajoute_par` FOREIGN KEY (`ajoute_par`) REFERENCES `user` (`id`) ON DELETE SET NULL;

-- =====================================================================
--  KeyNest - copy data from the old tables into the new ones
--
--  Old tables (left untouched): `user`, `password`, `contact`
--  New tables (from schema.sql): `kn_users`, `kn_vault_items`,
--                                `kn_contact_messages`
--
--  Run in the database that holds the old tables, after schema.sql.
--  Safe to run more than once: rows already copied are skipped.
--
--  Account passwords are copied as they are (plain text). The API
--  accepts them once and replaces them with a password_hash() value
--  on that user's next successful login.
-- =====================================================================

START TRANSACTION;

-- Accounts (keeps the old ID so vault rows line up). Empty rows skipped.
INSERT IGNORE INTO `kn_users` (`id`, `name`, `login_id`, `password_hash`)
SELECT u.`ID`, u.`name`, TRIM(u.`email`), u.`password`
FROM   `user` u
WHERE  TRIM(u.`email`) <> '' AND u.`password` <> '';

-- Saved credentials (keeps the old NO as id). Orphan / empty rows skipped.
INSERT IGNORE INTO `kn_vault_items`
       (`id`, `user_id`, `title`, `username`, `secret`, `saved_on`)
SELECT p.`NO`, p.`ID`, p.`title`, p.`user`, p.`password`,
       IF(p.`date` = '0000-00-00', CURRENT_DATE, p.`date`)
FROM   `password` p
JOIN   `kn_users` k ON k.`id` = p.`ID`
WHERE  p.`title` <> '';

-- Contact messages. Empty rows skipped.
INSERT IGNORE INTO `kn_contact_messages`
       (`id`, `name`, `email`, `subject`, `message`)
SELECT c.`NO`, c.`name`, c.`email`, c.`subject`, c.`massage`
FROM   `contact` c
WHERE  c.`email` <> '' OR c.`massage` <> '';

COMMIT;

-- After checking the app works against the new tables, the old ones
-- can be dropped:
--   DROP TABLE `password`, `user`, `contact`;

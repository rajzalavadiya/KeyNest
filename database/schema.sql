-- =====================================================================
--  KeyNest - database schema
--  Target : MariaDB 10.4+ / MySQL 8+
--
--  Tables use the `kn_` prefix so they can live in a shared hosting
--  database next to other projects (the existing database already has
--  an unrelated `users` table).
--
--  Fresh install : import this file.
--  Existing data : import this file, then run migrate_from_legacy.sql.
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Local XAMPP only (shared hosting usually does not allow CREATE DATABASE):
-- CREATE DATABASE IF NOT EXISTS `keynest`
--   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `keynest`;

-- ---------------------------------------------------------------------
-- Accounts
--   `login_id` holds what the user types on the login screen
--   (email address or phone number).
--   `password_hash` is a password_hash() value, never plain text.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kn_users` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100)  NOT NULL,
  `login_id`      VARCHAR(191)  NOT NULL,
  `password_hash` VARCHAR(255)  NOT NULL,
  `created_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kn_users_login_id` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Saved credentials (one row per entry in the app's list)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kn_vault_items` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED  NOT NULL,
  `title`       VARCHAR(100)  NOT NULL,
  `username`    VARCHAR(255)  NOT NULL,
  `secret`      VARCHAR(255)  NOT NULL,
  `saved_on`    DATE          NOT NULL,
  `created_at`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kn_vault_user` (`user_id`),
  CONSTRAINT `fk_kn_vault_user`
    FOREIGN KEY (`user_id`) REFERENCES `kn_users` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- "Contact us" form submissions
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kn_contact_messages` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100)  NOT NULL,
  `email`       VARCHAR(191)  NOT NULL,
  `subject`     VARCHAR(150)  NOT NULL,
  `message`     TEXT          NOT NULL,
  `created_at`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kn_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Sewika Packers and Movers — local development schema
-- ---------------------------------------------------------------------------
-- The project shipped without a SQL dump, so this schema is reconstructed
-- from the queries the application actually runs. Column names match the code
-- exactly; types and lengths are chosen sensibly and may differ from the live
-- production database.
--
-- Import:
--   mysql -u root < database/sewikapm_schema.sql
--
-- Then point application/config/database.php and admin/config/database.php at
-- database `sewikapm`, user `root`, empty password.
-- ---------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `sewikapm`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sewikapm`;

SET FOREIGN_KEY_CHECKS = 0;

-- --- admin -----------------------------------------------------------------
-- Mdl_login matches on username + md5(password).
DROP TABLE IF EXISTS `admin_profile`;
CREATE TABLE `admin_profile` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(255) NOT NULL,
  `username`  VARCHAR(100) NOT NULL,
  `password`  VARCHAR(50)  NOT NULL COMMENT 'md5 at baseline — see DOCUMENTATION.md S2',
  `usertype`  VARCHAR(50)      NULL,
  `timestamp` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB;

-- --- public form submissions ----------------------------------------------
-- Contacts_mdl::bookings() inserts: name, email, phone, mfcity, mtcity, msg
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(250) NOT NULL,
  `email`     VARCHAR(250)     NULL,
  `phone`     VARCHAR(20)  NOT NULL,
  `mfcity`    VARCHAR(250)     NULL,
  `mtcity`    VARCHAR(250)     NULL,
  `msg`       TEXT             NULL,
  `timestamp` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Contacts_mdl::contact() inserts: name, phone, message, email
DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(150) NOT NULL,
  `email`     VARCHAR(150)     NULL,
  `phone`     VARCHAR(20)  NOT NULL,
  `message`   TEXT             NULL,
  `timestamp` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Contacts_mdl::faq() inserts: phone, name, question
DROP TABLE IF EXISTS `faq`;
CREATE TABLE `faq` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `name`      VARCHAR(150) NOT NULL,
  `phone`     VARCHAR(20)  NOT NULL,
  `question`  TEXT             NULL,
  `timestamp` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Contacts_mdl::newsletter() inserts: email
DROP TABLE IF EXISTS `newsletter`;
CREATE TABLE `newsletter` (
  `id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `email`     VARCHAR(250) NOT NULL,
  `timestamp` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- --- content ---------------------------------------------------------------
-- Blog::view() paginates ORDER BY b_id DESC; read() loads one row by b_id.
DROP TABLE IF EXISTS `blog`;
CREATE TABLE `blog` (
  `b_id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(250) NOT NULL,
  `description` LONGTEXT         NULL,
  `author`      VARCHAR(200)     NULL,
  `date`        VARCHAR(50)      NULL,
  `time`        VARCHAR(50)      NULL,
  `tags`        VARCHAR(250)     NULL,
  `image`       VARCHAR(500)     NULL,
  `views`       INT(11)      NOT NULL DEFAULT 0,
  `timestamp`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`b_id`)
) ENGINE=InnoDB;

-- Reviews::index() filters status = 1 and optionally stars.
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `r_id`        INT(11)      NOT NULL AUTO_INCREMENT,
  `b_id`        INT(11)      NOT NULL DEFAULT 0,
  `name`        VARCHAR(100) NOT NULL,
  `email`       VARCHAR(100)     NULL,
  `r_title`     VARCHAR(150)     NULL,
  `r_desc`      TEXT             NULL,
  `r_img`       VARCHAR(250)     NULL,
  `stars`       INT(11)      NOT NULL DEFAULT 5,
  `views`       INT(11)      NOT NULL DEFAULT 0,
  `status`      INT(11)      NOT NULL DEFAULT 0 COMMENT '1 = published',
  `posted_date` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`r_id`)
) ENGINE=InnoDB;

-- Gallery::photo_gallery() runs: WHERE album_name = 'gallery'
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `auto_id`    INT(11)       NOT NULL AUTO_INCREMENT,
  `album_name` VARCHAR(200)  NOT NULL DEFAULT 'gallery',
  `title`      VARCHAR(200)      NULL,
  `image`      VARCHAR(2000)     NULL,
  `timestamp`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`auto_id`)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `album`;
CREATE TABLE `album` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `album_name` VARCHAR(200) NOT NULL,
  `title`      VARCHAR(200)     NULL,
  `image`      VARCHAR(500)     NULL,
  `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- --- admin-managed data ----------------------------------------------------
DROP TABLE IF EXISTS `city`;
CREATE TABLE `city` (
  `c_id`     INT(11)      NOT NULL AUTO_INCREMENT,
  `state`    VARCHAR(150)     NULL,
  `city`     VARCHAR(150) NOT NULL,
  `title`    VARCHAR(250)     NULL,
  `content`  LONGTEXT         NULL,
  `phone`    VARCHAR(20)      NULL,
  `phone2`   VARCHAR(20)      NULL,
  `whatsapp` VARCHAR(20)      NULL,
  `status`   INT(11)      NOT NULL DEFAULT 1,
  `image`    VARCHAR(500)     NULL,
  PRIMARY KEY (`c_id`),
  UNIQUE KEY `city` (`city`)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `branches`;
CREATE TABLE `branches` (
  `id`      INT(11)      NOT NULL AUTO_INCREMENT,
  `name`    VARCHAR(200) NOT NULL,
  `city`    VARCHAR(150)     NULL,
  `state`   VARCHAR(150)     NULL,
  `address` TEXT             NULL,
  `phone`   VARCHAR(20)      NULL,
  `email`   VARCHAR(150)     NULL,
  `image`   VARCHAR(500)     NULL,
  `status`  INT(11)      NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `offers`;
CREATE TABLE `offers` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(250) NOT NULL,
  `description` TEXT             NULL,
  `image`       VARCHAR(500)     NULL,
  `status`      INT(11)      NOT NULL DEFAULT 1,
  `timestamp`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Logs::add_data($title, $object) stores user/date/time.
DROP TABLE IF EXISTS `logs`;
CREATE TABLE `logs` (
  `auto_id`    INT(11)      NOT NULL AUTO_INCREMENT,
  `data`       LONGTEXT         NULL,
  `data_title` VARCHAR(250)     NULL,
  `date`       VARCHAR(50)      NULL,
  `time`       VARCHAR(50)      NULL,
  `user`       VARCHAR(150)     NULL,
  PRIMARY KEY (`auto_id`)
) ENGINE=InnoDB;

-- --- shipment tracking -----------------------------------------------------
-- Ship_main::save_data() sets tracking_id = "VPM".date("Ymd_His") at baseline.
DROP TABLE IF EXISTS `ship_main`;
CREATE TABLE `ship_main` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `tracking_id` VARCHAR(100) NOT NULL,
  `lr_no`       VARCHAR(100)     NULL,
  `c_name`      VARCHAR(200)     NULL,
  `ship_from`   VARCHAR(200)     NULL,
  `ship_to`     VARCHAR(200)     NULL,
  `ship_type`   VARCHAR(100)     NULL,
  `date`        VARCHAR(50)      NULL,
  `ex_del_date` VARCHAR(50)      NULL,
  PRIMARY KEY (`id`),
  KEY `tracking_id` (`tracking_id`),
  KEY `lr_no` (`lr_no`)
) ENGINE=InnoDB;

-- Contacts::tracking() joins ship_main.id = ship_tracking.sh_id, ORDER BY type.
DROP TABLE IF EXISTS `ship_tracking`;
CREATE TABLE `ship_tracking` (
  `id`      INT(11)     NOT NULL AUTO_INCREMENT,
  `sh_id`   INT(11)     NOT NULL,
  `type`    INT(11)     NOT NULL DEFAULT 1,
  `date`    VARCHAR(50)     NULL,
  `time`    VARCHAR(50)     NULL,
  `place`   VARCHAR(200)    NULL,
  `remarks` TEXT            NULL,
  PRIMARY KEY (`id`),
  KEY `sh_id` (`sh_id`)
) ENGINE=InnoDB;

-- Written only by dead code (Reviews::emotions) — present for completeness.
DROP TABLE IF EXISTS `emotions`;
CREATE TABLE `emotions` (
  `e_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `b_id`    INT(11)     NULL,
  `r_id`    INT(11)     NULL,
  `user_id` VARCHAR(100) NULL,
  `likes`   INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`e_id`)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- Seed data for local development
-- ---------------------------------------------------------------------------

-- Admin login:  admin / admin123    (md5, matching the baseline auth code)
INSERT INTO `admin_profile` (`name`, `username`, `password`) VALUES
  ('Local Admin', 'admin', MD5('admin123'));

INSERT INTO `reviews` (`name`, `email`, `r_title`, `r_desc`, `stars`, `status`) VALUES
  ('Ananya Sharma', 'ananya@example.com', 'Careful and on time',
   'Everything arrived exactly as it left. The crew labelled every carton by room.', 5, 1),
  ('Rahul Kapoor', 'rahul@example.com', 'Price did not move',
   'The quote did not change by a rupee. No hidden loading charges at all.', 5, 1),
  ('Meera Pillai', 'meera@example.com', 'Office move over a weekend',
   'We were live again on Monday morning. Handled without fuss.', 4, 1);

INSERT INTO `blog` (`title`, `description`, `author`, `date`, `time`, `tags`) VALUES
  ('How to prepare your home for moving day',
   '<p>Start packing non-essentials two weeks ahead, label every carton by room, and keep documents with you rather than on the truck.</p>',
   'Sewika Team', '2026-08-01', '10:00', 'moving,tips');

INSERT INTO `gallery` (`album_name`, `title`, `image`) VALUES
  ('gallery', 'Packing in progress', 'about1.webp'),
  ('gallery', 'Loading the truck',   'gallery1.webp');

INSERT INTO `ship_main` (`tracking_id`, `lr_no`, `c_name`, `ship_from`, `ship_to`, `ship_type`, `date`, `ex_del_date`) VALUES
  ('SEW20260801_120000', 'LR1001', 'Ananya Sharma', 'Kolkata', 'Pune', 'Household', '2026-08-01', '2026-08-05');

INSERT INTO `ship_tracking` (`sh_id`, `type`, `date`, `time`, `place`, `remarks`) VALUES
  (1, 1, '2026-08-01', '09:00', 'Kolkata',  'Consignment picked up'),
  (1, 2, '2026-08-02', '18:30', 'Nagpur',   'In transit'),
  (1, 3, '2026-08-04', '11:15', 'Pune',     'Out for delivery');

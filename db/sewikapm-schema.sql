-- ---------------------------------------------------------------------------
-- Sewika Packers and Movers - database schema
--
-- Derived from the admin panel modules in admin/modules/* and the public-site
-- models in application/modules/*. Every table and column below is one the
-- running code actually reads or writes.
--
-- Target: MariaDB / MySQL (XAMPP). Charset matches admin/config/database.php
-- ('char_set' => 'utf8', 'dbcollat' => 'utf8_general_ci').
--
-- Date / time columns are VARCHAR on purpose: the admin forms post free-text
-- values (e.g. Logs writes date("d/m/Y"), which is not a valid MySQL DATE).
--
-- Apply with:
--   C:\xampp\mysql\bin\mysql.exe -u root < db/sewikapm-schema.sql
-- ---------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `sewikapm`
    DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `sewikapm`;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- Admin login  (admin/modules/login)
-- Passwords are MD5, matching Mdl_login::validate() / change_pwd().
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_profile` (
    `id`        INT(11)      NOT NULL AUTO_INCREMENT,
    `name`      VARCHAR(100) NOT NULL DEFAULT '',
    `username`  VARCHAR(100) NOT NULL,
    `password`  VARCHAR(32)  NOT NULL COMMENT 'md5',
    `usertype`  CHAR(1)      NOT NULL DEFAULT 'A',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Gallery albums  (admin/modules/album)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `album` (
    `album_id`     INT(11)      NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(255) NOT NULL,
    `description`  TEXT         DEFAULT NULL,
    PRIMARY KEY (`album_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Gallery images  (admin/modules/gallery)
-- com_id is filtered on by Gallery::view_data() via $this->data['com_id'],
-- which is never set -> the query becomes "com_id IS NULL", so the column
-- must be nullable and default NULL for uploads to remain visible.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery` (
    `auto_id`     INT(11)      NOT NULL AUTO_INCREMENT,
    `com_id`      INT(11)      DEFAULT NULL,
    `album_id`    INT(11)      DEFAULT NULL,
    `album_name`  VARCHAR(255) DEFAULT NULL,
    `title`       VARCHAR(255) NOT NULL,
    `image`       VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`auto_id`),
    KEY `idx_gallery_album` (`album_id`),
    KEY `idx_gallery_com` (`com_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Blog  (admin/modules/blog, application/modules/blog)
-- image holds either an uploaded filename or a full external URL.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog` (
    `b_id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(255) NOT NULL,
    `description`  LONGTEXT     NOT NULL,
    `author`       VARCHAR(120) DEFAULT NULL,
    `date`         VARCHAR(30)  DEFAULT NULL,
    `time`         VARCHAR(30)  DEFAULT NULL,
    `tags`         VARCHAR(255) DEFAULT NULL,
    `image`        VARCHAR(255) DEFAULT NULL,
    `timestamp`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`b_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Branch offices  (admin/modules/branches)
-- url is validated with is_unique[branches.url].
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `branches` (
    `b_id`       INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(150) NOT NULL,
    `city`       VARCHAR(120) NOT NULL,
    `state`      VARCHAR(120) NOT NULL,
    `address`    TEXT         DEFAULT NULL,
    `phone`      VARCHAR(60)  DEFAULT NULL,
    `email`      VARCHAR(190) DEFAULT NULL,
    `latitude`   VARCHAR(40)  DEFAULT NULL,
    `longitude`  VARCHAR(40)  DEFAULT NULL,
    `url`        VARCHAR(190) DEFAULT NULL,
    `image`      VARCHAR(255) DEFAULT NULL,
    `info`       TINYINT(1)   NOT NULL DEFAULT 0,
    `status`     TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (`b_id`),
    UNIQUE KEY `uq_branches_url` (`url`),
    KEY `idx_branches_city` (`city`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- City landing pages  (admin/modules/city)
-- city is validated with is_unique[city.city].
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `city` (
    `c_id`      INT(11)      NOT NULL AUTO_INCREMENT,
    `city`      VARCHAR(120) NOT NULL,
    `state`     VARCHAR(120) NOT NULL,
    `title`     VARCHAR(255) DEFAULT NULL,
    `content`   LONGTEXT     DEFAULT NULL,
    `phone`     VARCHAR(60)  DEFAULT NULL,
    `phone2`    VARCHAR(60)  DEFAULT NULL,
    `whatsapp`  VARCHAR(60)  DEFAULT NULL,
    `image`     VARCHAR(255) DEFAULT NULL,
    `status`    TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (`c_id`),
    UNIQUE KEY `uq_city_city` (`city`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Offers / coupons  (admin/modules/offers)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `offers` (
    `id`        INT(11)      NOT NULL AUTO_INCREMENT,
    `title`     VARCHAR(255) NOT NULL,
    `code`      VARCHAR(80)  DEFAULT NULL,
    `date`      VARCHAR(30)  DEFAULT NULL,
    `end_date`  VARCHAR(30)  DEFAULT NULL,
    `details`   TEXT         DEFAULT NULL,
    `image`     VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Contact form submissions  (application/modules/contacts -> admin/modules/contact)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contacts` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(150) DEFAULT NULL,
    `email`      VARCHAR(190) DEFAULT NULL,
    `phone`      VARCHAR(60)  DEFAULT NULL,
    `message`    TEXT         DEFAULT NULL,
    `category`   VARCHAR(100) DEFAULT NULL,
    `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Booking / move enquiries  (Contacts_mdl::bookings)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `bookings` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(150) DEFAULT NULL,
    `email`      VARCHAR(190) DEFAULT NULL,
    `phone`      VARCHAR(60)  DEFAULT NULL,
    `mfcity`     VARCHAR(150) DEFAULT NULL COMMENT 'moving from city',
    `mtcity`     VARCHAR(150) DEFAULT NULL COMMENT 'moving to city',
    `msg`        TEXT         DEFAULT NULL,
    `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Newsletter signups  (Contacts_mdl::newsletter)
-- Not unique: the insert has no duplicate check and would fail on a repeat.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `email`      VARCHAR(190) NOT NULL,
    `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_newsletter_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- "Ask a question" submissions  (Contacts_mdl::faq)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `faq` (
    `id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(150) DEFAULT NULL,
    `phone`      VARCHAR(60)  DEFAULT NULL,
    `question`   TEXT         DEFAULT NULL,
    `timestamp`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Customer reviews  (application/modules/reviews -> admin/modules/reviews)
-- views defaults to 1, matching the commented-out migration in Reviews.php.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reviews` (
    `r_id`         INT(11)      NOT NULL AUTO_INCREMENT,
    `b_id`         INT(11)      NOT NULL DEFAULT 1,
    `name`         VARCHAR(150) DEFAULT NULL,
    `email`        VARCHAR(190) DEFAULT NULL,
    `r_title`      VARCHAR(255) DEFAULT NULL,
    `r_desc`       TEXT         DEFAULT NULL,
    `r_img`        VARCHAR(255) NOT NULL DEFAULT '',
    `stars`        TINYINT(1)   NOT NULL DEFAULT 5,
    `status`       TINYINT(1)   NOT NULL DEFAULT 1,
    `views`        INT(11)      NOT NULL DEFAULT 1,
    `posted_date`  VARCHAR(30)  DEFAULT NULL,
    `timestamp`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`r_id`),
    KEY `idx_reviews_status` (`status`),
    KEY `idx_reviews_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Review likes  (Reviews::emotions)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `emotions` (
    `e_id`     INT(11)     NOT NULL AUTO_INCREMENT,
    `b_id`     INT(11)     DEFAULT NULL,
    `r_id`     INT(11)     DEFAULT NULL,
    `user_id`  VARCHAR(64) DEFAULT NULL,
    `likes`    TINYINT(1)  NOT NULL DEFAULT 0,
    PRIMARY KEY (`e_id`),
    KEY `idx_emotions_review` (`r_id`),
    KEY `idx_emotions_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Shipment / consignment header  (admin/modules/ship_main)
-- tracking_id and lr_no are both accepted by the public tracking lookup.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ship_main` (
    `id`            INT(11)      NOT NULL AUTO_INCREMENT,
    `tracking_id`   VARCHAR(50)  DEFAULT NULL,
    `lr_no`         VARCHAR(50)  NOT NULL,
    `gr_no`         VARCHAR(50)  DEFAULT NULL,
    `c_name`        VARCHAR(150) DEFAULT NULL,
    `ship_from`     VARCHAR(150) DEFAULT NULL,
    `ship_to`       VARCHAR(150) DEFAULT NULL,
    `ship_type`     VARCHAR(100) DEFAULT NULL,
    `date`          VARCHAR(30)  DEFAULT NULL,
    `ex_del_date`   VARCHAR(30)  DEFAULT NULL,
    `vendor_no`     VARCHAR(30)  DEFAULT NULL,
    `driver_no`     VARCHAR(30)  DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_ship_tracking_id` (`tracking_id`),
    KEY `idx_ship_lr_no` (`lr_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Shipment status timeline  (admin/modules/ship_tracking)
-- type: 1 = booked, 2 = in transit, 3 = out for delivery, 4 = delivered
-- (the four values Ship_tracking::view_data filters on).
-- No FK to ship_main: Ship_main::delete_data clears children itself, and the
-- public tracking query LEFT JOINs on sh_id.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ship_tracking` (
    `id`       INT(11)      NOT NULL AUTO_INCREMENT,
    `sh_id`    INT(11)      NOT NULL,
    `type`     TINYINT(2)   NOT NULL DEFAULT 1,
    `date`     VARCHAR(30)  DEFAULT NULL,
    `time`     VARCHAR(30)  DEFAULT NULL,
    `place`    VARCHAR(150) DEFAULT NULL,
    `remarks`  TEXT         DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_track_ship` (`sh_id`),
    KEY `idx_track_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ---------------------------------------------------------------------------
-- Admin activity log  (admin/modules/logs)
-- date/time are strings: Logs::add_data writes date("d/m/Y") and date("h:i:s").
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `logs` (
    `auto_id`     INT(11)      NOT NULL AUTO_INCREMENT,
    `data_title`  VARCHAR(255) DEFAULT NULL,
    `data`        LONGTEXT     DEFAULT NULL COMMENT 'json snapshot of the deleted row',
    `date`        VARCHAR(20)  DEFAULT NULL COMMENT 'd/m/Y',
    `time`        VARCHAR(20)  DEFAULT NULL COMMENT 'h:i:s',
    `user`        VARCHAR(100) DEFAULT NULL,
    `timestamp`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`auto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- The one row the panel cannot be used without: an admin login.
-- username: admin   password: admin123   (md5 = 0192023a7bbd73250516f069df18b500)
-- Change it immediately via Account > Change Password.
--
-- Demo content for the public pages lives separately in db/seed-demo.sql.
-- ---------------------------------------------------------------------------
INSERT INTO `admin_profile` (`name`, `username`, `password`, `usertype`)
SELECT 'Local Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'A'
WHERE NOT EXISTS (SELECT 1 FROM `admin_profile` WHERE `username` = 'admin');

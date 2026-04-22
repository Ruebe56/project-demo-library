-- init.sql — Ruebe Library Management System
-- Full schema with all migrations applied. Run this on a fresh `lms` database.
-- Replaces lms.sql + migration_v2.sql — do NOT run them alongside this file.

SET NAMES utf8mb4;
SET foreign_key_checks = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

DROP DATABASE IF EXISTS `afifzuhd_lms`;
CREATE DATABASE `afifzuhd_lms`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `afifzuhd_lms`;

-- ── user ──────────────────────────────────────────────────────────────────────
CREATE TABLE `user` (
    `RollNo`   varchar(50)  NOT NULL,
    `Name`     varchar(100) DEFAULT NULL,
    `Type`     varchar(20)  DEFAULT NULL,
    `Category` varchar(10)  DEFAULT NULL,
    `EmailId`  varchar(100) DEFAULT NULL,
    `MobNo`    varchar(20)  DEFAULT NULL,
    `Password` varchar(255) DEFAULT NULL,
    PRIMARY KEY (`RollNo`),
    UNIQUE KEY `uq_email` (`EmailId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── book ──────────────────────────────────────────────────────────────────────
CREATE TABLE `book` (
    `BookId`       int(10)      NOT NULL AUTO_INCREMENT,
    `Title`        varchar(150) DEFAULT NULL,
    `Publisher`    varchar(100) DEFAULT NULL,
    `Year`         varchar(4)   DEFAULT NULL,
    `Availability` int(5)       DEFAULT 0,
    PRIMARY KEY (`BookId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── author ────────────────────────────────────────────────────────────────────
CREATE TABLE `author` (
    `BookId` int(10)     NOT NULL,
    `Author` varchar(100) NOT NULL,
    PRIMARY KEY (`BookId`, `Author`),
    CONSTRAINT `author_ibfk_1` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── record ────────────────────────────────────────────────────────────────────
CREATE TABLE `record` (
    `id`             int(10)     NOT NULL AUTO_INCREMENT,
    `RollNo`         varchar(50) NOT NULL,
    `BookId`         int(10)     NOT NULL,
    `Date_of_Issue`  date        DEFAULT NULL,
    `Due_Date`       date        DEFAULT NULL,
    `Date_of_Return` date        DEFAULT NULL,
    `Dues`           decimal(8,2) DEFAULT NULL,
    `Renewals_left`  int(5)      DEFAULT NULL,
    `Time`           time        DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_rollno_bookid` (`RollNo`, `BookId`),
    KEY `fk_record_book` (`BookId`),
    CONSTRAINT `record_ibfk_1` FOREIGN KEY (`RollNo`) REFERENCES `user` (`RollNo`),
    CONSTRAINT `record_ibfk_2` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── message ───────────────────────────────────────────────────────────────────
CREATE TABLE `message` (
    `M_Id`    int(10)      NOT NULL AUTO_INCREMENT,
    `RollNo`  varchar(50)  DEFAULT NULL,
    `Msg`     varchar(255) DEFAULT NULL,
    `Date`    date         DEFAULT NULL,
    `Time`    time         DEFAULT NULL,
    `is_read` tinyint(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (`M_Id`),
    KEY `fk_message_user` (`RollNo`),
    CONSTRAINT `message_ibfk_1` FOREIGN KEY (`RollNo`) REFERENCES `user` (`RollNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── renew ─────────────────────────────────────────────────────────────────────
CREATE TABLE `renew` (
    `RollNo`       varchar(50) NOT NULL,
    `BookId`       int(10)     NOT NULL,
    `requested_at` timestamp   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`RollNo`, `BookId`),
    KEY `fk_renew_book` (`BookId`),
    CONSTRAINT `renew_ibfk_1` FOREIGN KEY (`RollNo`) REFERENCES `user` (`RollNo`),
    CONSTRAINT `renew_ibfk_2` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── return ────────────────────────────────────────────────────────────────────
CREATE TABLE `return` (
    `RollNo`       varchar(50) NOT NULL,
    `BookId`       int(10)     NOT NULL,
    `requested_at` timestamp   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`RollNo`, `BookId`),
    KEY `fk_return_book` (`BookId`),
    CONSTRAINT `return_ibfk_1` FOREIGN KEY (`RollNo`) REFERENCES `user` (`RollNo`),
    CONSTRAINT `return_ibfk_2` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET foreign_key_checks = 1;

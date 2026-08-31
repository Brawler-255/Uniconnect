-- =====================================================================
-- UniConnect - COMBINED schema updates (Student + CR phases)
-- Run this ONCE against your existing database.
-- Every statement is additive (ALTER TABLE ... ADD/MODIFY) - nothing
-- here deletes or overwrites existing rows or data.
-- =====================================================================

-- ---------------------------------------------------------------------
-- Phase 1 (Student module)
-- ---------------------------------------------------------------------

-- print_orders: room to store the group cover page's signature-table
-- roster, and free-text instructions from the requester.
ALTER TABLE `print_orders`
    ADD COLUMN `group_members` TEXT NULL DEFAULT NULL
        COMMENT 'JSON array of {"name":"...","reg_no":"..."} for group print jobs'
        AFTER `work_type`,
    ADD COLUMN `instructions` VARCHAR(500) NULL DEFAULT NULL
        COMMENT 'Free-text instructions from the student to the stationary, e.g. "staple pages"'
        AFTER `file_path`;

-- announcements: allow admin/CR to attach an image or a document
-- (pdf/doc/docx/xls/xlsx/ppt/pptx) to an announcement.
ALTER TABLE `announcements`
    ADD COLUMN `attachment_path` VARCHAR(255) NULL DEFAULT NULL AFTER `message`,
    ADD COLUMN `attachment_type` VARCHAR(20) NULL DEFAULT NULL
        COMMENT 'image | pdf | doc | excel | ppt' AFTER `attachment_path`;


-- ---------------------------------------------------------------------
-- Phase 2 (CR module)
-- ---------------------------------------------------------------------

-- print_orders currently requires student_id (FK -> students.id) NOT
-- NULL, so a Class Representative (a `users` row with role='cr', not a
-- row in `students`) had no way to submit a print job. We make
-- student_id nullable and add a parallel cr_id column; application
-- code guarantees exactly one of the two is populated per print order.
ALTER TABLE `print_orders`
    MODIFY COLUMN `student_id` INT(10) UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `print_orders`
    ADD COLUMN `cr_id` INT(10) UNSIGNED NULL DEFAULT NULL
        COMMENT 'users.id of the CR who submitted this job, when submitted by a CR instead of a student'
        AFTER `student_id`;

ALTER TABLE `print_orders`
    ADD CONSTRAINT `print_orders_ibfk_4`
        FOREIGN KEY (`cr_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;


-- ---------------------------------------------------------------------
-- Phase 3 (Venue Directory)
-- ---------------------------------------------------------------------

-- Master venue list, managed by Admin only.
CREATE TABLE IF NOT EXISTS `venues` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `block` VARCHAR(100) NOT NULL COMMENT 'e.g. Academic, Admin, Library, Workshop, New Lecture Halls',
    `name` VARCHAR(100) NOT NULL COMMENT 'e.g. LT2, Computer Lab 1, HOD Office',
    `direction` TEXT NOT NULL COMMENT 'Plain-language directions to find this venue once inside the block',
    `created_by` INT(10) UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `venues_block_name_unique` (`block`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `venues`
    ADD CONSTRAINT `venues_created_by_fk`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- Link timetable entries to a specific venue. The existing `room` text
-- column is left in place (untouched) so old entries keep displaying
-- exactly as before; new/edited entries use venue_id so the room name
-- becomes a clickable "Block > Venue > Direction" popup everywhere.
ALTER TABLE `timetables`
    ADD COLUMN `venue_id` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `room`;

ALTER TABLE `timetables`
    ADD CONSTRAINT `timetables_venue_id_fk`
        FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`) ON DELETE SET NULL;


-- ---------------------------------------------------------------------
-- Phase 4 (Student program selection at registration)
-- ---------------------------------------------------------------------

-- Captures the College/Department/Program a student selects during
-- registration, independent of `class_id` (which Admin still assigns
-- at approval time, since a class also needs a level + academic year).
ALTER TABLE `students`
    ADD COLUMN `program_id` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `class_id`;

ALTER TABLE `students`
    ADD CONSTRAINT `students_program_id_fk`
        FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL;

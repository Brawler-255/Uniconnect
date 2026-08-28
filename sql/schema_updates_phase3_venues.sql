-- =====================================================================
-- UniConnect - Phase 3 (Venue Directory) schema updates
-- Safe to run on your existing database: only ADDS structure, never
-- touches existing rows or data.
-- =====================================================================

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

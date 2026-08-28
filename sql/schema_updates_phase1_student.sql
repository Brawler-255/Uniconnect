-- =====================================================================
-- UniConnect - Phase 1 (Student module) schema updates
-- Safe to run on your existing database: only ADDS columns, never
-- touches existing rows or data.
-- =====================================================================

-- print_orders: work_type already correctly restricted to
-- ('individual','group') which matches the cover-page requirement.
-- We add a place to store the group member list (name + reg no) that
-- the Stationary module will print on the group cover page's
-- signature table.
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

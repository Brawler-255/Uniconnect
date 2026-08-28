-- =====================================================================
-- UniConnect - Phase 2 (CR module) schema updates
-- Safe to run on your existing database: only ADDS/MODIFIES structure,
-- never touches existing rows or data.
-- =====================================================================

-- print_orders currently requires student_id (FK -> students.id) NOT
-- NULL, so a Class Representative (who is a `users` row with role='cr',
-- not a row in `students`) has no way to submit a print job. We make
-- student_id nullable and add a parallel cr_id column; application code
-- guarantees exactly one of the two is populated per print order.
ALTER TABLE `print_orders`
    MODIFY COLUMN `student_id` INT(10) UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `print_orders`
    ADD COLUMN `cr_id` INT(10) UNSIGNED NULL DEFAULT NULL
        COMMENT 'users.id of the CR who submitted this job, when submitted by a CR instead of a student'
        AFTER `student_id`;

ALTER TABLE `print_orders`
    ADD CONSTRAINT `print_orders_ibfk_4`
        FOREIGN KEY (`cr_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

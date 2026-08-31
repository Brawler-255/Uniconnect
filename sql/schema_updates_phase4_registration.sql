-- =====================================================================
-- UniConnect - Phase 4 (Student program selection at registration)
-- Safe to run on your existing database: only ADDS structure, never
-- touches existing rows or data.
-- =====================================================================

-- Captures the College/Department/Program a student selects during
-- registration, independent of `class_id` (which Admin still assigns
-- at approval time, since a class also needs a level + academic year).
-- college_id and department_id are intentionally NOT duplicated here -
-- they are always derivable via program_id -> departments -> colleges,
-- keeping a single source of truth.
ALTER TABLE `students`
    ADD COLUMN `program_id` INT(10) UNSIGNED NULL DEFAULT NULL AFTER `class_id`;

ALTER TABLE `students`
    ADD CONSTRAINT `students_program_id_fk`
        FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL;

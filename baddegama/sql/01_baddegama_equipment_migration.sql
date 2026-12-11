-- NVTI Baddegama Equipment Management System migration
-- Run once against nvtibadde_vta_baddegama.

ALTER TABLE labs ADD COLUMN course_no VARCHAR(12) NULL AFTER lab_name;

-- This mapping is supported by the supplied database:
-- SD = Software Developer Lab and K72S014.0 = Software Developer course.
UPDATE labs
SET course_no = 'K72S014.0'
WHERE lab_code = 'SD' AND (course_no IS NULL OR course_no = '');

CREATE INDEX idx_labs_course_no ON labs(course_no);

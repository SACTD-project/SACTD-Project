-- Add the category key expected by the public and admin course queries.
-- Existing local courses are ICT/Web Development, so category 1 preserves their listing.
ALTER TABLE course
    ADD COLUMN category VARCHAR(150) NOT NULL DEFAULT '1' AFTER status;

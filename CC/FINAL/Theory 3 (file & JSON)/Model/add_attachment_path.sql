-- Add the nullable column used to store uploaded file locations.
-- Run once on the section_cc database (phpMyAdmin > SQL).
ALTER TABLE users ADD attachment_path VARCHAR(255) NULL;

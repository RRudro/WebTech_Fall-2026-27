-- Add the nullable column used to store uploaded file locations.
ALTER TABLE users ADD COLUMN IF NOT EXISTS attachment_path VARCHAR(255) NULL;

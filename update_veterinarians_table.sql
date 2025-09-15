-- Add missing columns to veterinarians table
ALTER TABLE veterinarians 
ADD COLUMN IF NOT EXISTS bio TEXT AFTER specialization,
ADD COLUMN IF NOT EXISTS experience INT AFTER bio,
ADD COLUMN IF NOT EXISTS clinic_name VARCHAR(100) AFTER experience,
ADD COLUMN IF NOT EXISTS clinic_address TEXT AFTER clinic_name,
ADD COLUMN IF NOT EXISTS phone VARCHAR(20) AFTER clinic_address,
ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) AFTER phone;

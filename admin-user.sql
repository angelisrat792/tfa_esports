-- Create Admin User for Esports Hub
-- Run this SQL in phpMyAdmin or MySQL command line

-- First, check if admin user already exists
SELECT id, name, email, role FROM users WHERE email = 'admin@esportify.com';

-- If no results, run the INSERT statement below
-- If admin exists, you can skip this

INSERT INTO users (
    name, 
    email, 
    password, 
    role, 
    status, 
    email_verified, 
    created_at
) VALUES (
    'Admin User',
    'admin@esportify.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'active',
    1,
    NOW()
);

-- Verify the admin user was created
SELECT id, name, email, role, status, created_at FROM users WHERE role = 'admin';

-- Show all users
SELECT id, name, email, role, status, created_at FROM users ORDER BY id;

-- Sample data for DIAS User Permissions System

-- It is recommended to run database_migration.sql before this script.

-- Note: This script assumes that the 'user' table with columns 
-- (u_id, u_username, U_name, u_pass, u_status) exists.
-- It also assumes that user_groups 'Admin' and 'İstifadəçi' exist from the migration script.

-- Hashing passwords with a simple string is not secure. 
-- For a real application, use password_hash() in PHP or a similar function.
-- Example passwords here are 'admin_password' and 'user_password'.

-- 1. Insert an Admin user
-- We use variables to capture the user ID for later use.
INSERT INTO user (u_username, U_name, u_pass, u_status) VALUES ('admin', 'Admin User', 'admin_password', 'admin');
SET @admin_user_id = LAST_INSERT_ID();

-- 2. Insert a standard user
INSERT INTO user (u_username, U_name, u_pass, u_status) VALUES ('user', 'Standard User', 'user_password', 'user');
SET @standard_user_id = LAST_INSERT_ID();

-- 3. Map users to groups
-- We get group IDs by name.
SET @admin_group_id = (SELECT ug_id FROM user_groups WHERE ug_name = 'Admin');
SET @user_group_id = (SELECT ug_id FROM user_groups WHERE ug_name = 'İstifadəçi');

-- Map admin user to Admin group
INSERT INTO user_group_mapping (ugm_user_id, ugm_group_id) VALUES (@admin_user_id, @admin_group_id);

-- Map standard user to User group
INSERT INTO user_group_mapping (ugm_user_id, ugm_group_id) VALUES (@standard_user_id, @user_group_id);


-- 4. Assign direct permissions to users based on their group's permissions
-- This step ensures that even if group permissions change, the user retains the permissions they had at the time of creation.
-- This is redundant if your application dynamically checks group permissions, but is included here for completeness
-- as per the logic in the existing migration script.

-- Permissions for Admin
INSERT INTO user_permissions (up_user_id, up_permission)
SELECT @admin_user_id, gp_permission 
FROM group_permissions 
WHERE gp_group_id = @admin_group_id;

-- Permissions for Standard User
INSERT INTO user_permissions (up_user_id, up_permission)
SELECT @standard_user_id, gp_permission 
FROM group_permissions 
WHERE gp_group_id = @user_group_id;

SELECT 'Sample data inserted successfully.' as 'Status';

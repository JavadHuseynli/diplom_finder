-- Database Migration for DIAS User Permissions System
-- Run this SQL to add permissions support

-- Create permissions table
CREATE TABLE IF NOT EXISTS user_permissions (
    up_id INT AUTO_INCREMENT PRIMARY KEY,
    up_user_id INT NOT NULL,
    up_permission VARCHAR(50) NOT NULL,
    up_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (up_user_id) REFERENCES user(u_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_permission (up_user_id, up_permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create groups table
CREATE TABLE IF NOT EXISTS user_groups (
    ug_id INT AUTO_INCREMENT PRIMARY KEY,
    ug_name VARCHAR(100) NOT NULL UNIQUE,
    ug_description TEXT,
    ug_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create group permissions table
CREATE TABLE IF NOT EXISTS group_permissions (
    gp_id INT AUTO_INCREMENT PRIMARY KEY,
    gp_group_id INT NOT NULL,
    gp_permission VARCHAR(50) NOT NULL,
    FOREIGN KEY (gp_group_id) REFERENCES user_groups(ug_id) ON DELETE CASCADE,
    UNIQUE KEY unique_group_permission (gp_group_id, gp_permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create user-group mapping table
CREATE TABLE IF NOT EXISTS user_group_mapping (
    ugm_id INT AUTO_INCREMENT PRIMARY KEY,
    ugm_user_id INT NOT NULL,
    ugm_group_id INT NOT NULL,
    ugm_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ugm_user_id) REFERENCES user(u_id) ON DELETE CASCADE,
    FOREIGN KEY (ugm_group_id) REFERENCES user_groups(ug_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_group (ugm_user_id, ugm_group_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default groups
INSERT IGNORE INTO user_groups (ug_name, ug_description) VALUES
('Admin', 'Tam icazələrə malik administratorlar'),
('İstifadəçi', 'Standart istifadəçilər - oxuma və yazma icazəsi');

-- Insert default permissions for Admin group
INSERT IGNORE INTO group_permissions (gp_group_id, gp_permission)
SELECT ug_id, 'read' FROM user_groups WHERE ug_name = 'Admin'
UNION ALL
SELECT ug_id, 'write' FROM user_groups WHERE ug_name = 'Admin'
UNION ALL
SELECT ug_id, 'edit' FROM user_groups WHERE ug_name = 'Admin'
UNION ALL
SELECT ug_id, 'delete' FROM user_groups WHERE ug_name = 'Admin';

-- Insert default permissions for User group
INSERT IGNORE INTO group_permissions (gp_group_id, gp_permission)
SELECT ug_id, 'read' FROM user_groups WHERE ug_name = 'İstifadəçi'
UNION ALL
SELECT ug_id, 'write' FROM user_groups WHERE ug_name = 'İstifadəçi';

-- Add default permissions for existing admin users
INSERT IGNORE INTO user_permissions (up_user_id, up_permission)
SELECT u_id, 'read' FROM user WHERE u_status = 'admin'
UNION ALL
SELECT u_id, 'write' FROM user WHERE u_status = 'admin'
UNION ALL
SELECT u_id, 'edit' FROM user WHERE u_status = 'admin'
UNION ALL
SELECT u_id, 'delete' FROM user WHERE u_status = 'admin';

-- Add default permissions for existing regular users
INSERT IGNORE INTO user_permissions (up_user_id, up_permission)
SELECT u_id, 'read' FROM user WHERE u_status != 'admin'
UNION ALL
SELECT u_id, 'write' FROM user WHERE u_status != 'admin';

-- Create remember me tokens table
CREATE TABLE IF NOT EXISTS remember_tokens (
    rt_id INT AUTO_INCREMENT PRIMARY KEY,
    rt_user_id INT NOT NULL,
    rt_token VARCHAR(64) NOT NULL UNIQUE,
    rt_expiry DATETIME NOT NULL,
    rt_created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rt_user_id) REFERENCES user(u_id) ON DELETE CASCADE,
    INDEX idx_token (rt_token),
    INDEX idx_expiry (rt_expiry)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

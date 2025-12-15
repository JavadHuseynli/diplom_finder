<?php
// Permission Management Functions

/**
 * Check if user has a specific permission
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @param string $permission Permission to check (read, write, edit, delete)
 * @return bool True if user has permission, false otherwise
 */
function hasPermission($conn, $user_id, $permission) {
    // Check if user_permissions table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'user_permissions'");
    if ($table_check->num_rows == 0) {
        // If table doesn't exist, grant all permissions to admins
        $user_sql = "SELECT u_status FROM user WHERE u_id = $user_id";
        $user_result = $conn->query($user_sql);
        if ($user_result && $user_result->num_rows > 0) {
            $user = $user_result->fetch_assoc();
            return $user['u_status'] === 'admin';
        }
        return false;
    }

    // Check permission in database
    $sql = "SELECT COUNT(*) as count FROM user_permissions
            WHERE up_user_id = $user_id AND up_permission = '" . $conn->real_escape_string($permission) . "'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    return false;
}

/**
 * Get all permissions for a user
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @return array Array of permission strings
 */
function getUserPermissions($conn, $user_id) {
    $permissions = [];

    // Check if user_permissions table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'user_permissions'");
    if ($table_check->num_rows == 0) {
        // If table doesn't exist, grant all permissions to admins
        $user_sql = "SELECT u_status FROM user WHERE u_id = $user_id";
        $user_result = $conn->query($user_sql);
        if ($user_result && $user_result->num_rows > 0) {
            $user = $user_result->fetch_assoc();
            if ($user['u_status'] === 'admin') {
                return ['read', 'write', 'edit', 'delete'];
            }
        }
        return ['read'];
    }

    $sql = "SELECT up_permission FROM user_permissions WHERE up_user_id = $user_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row['up_permission'];
        }
    }

    return $permissions;
}

/**
 * Check if user has write permission (create/add)
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @return bool
 */
function canWrite($conn, $user_id) {
    return hasPermission($conn, $user_id, 'write');
}

/**
 * Check if user has edit permission
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @return bool
 */
function canEdit($conn, $user_id) {
    return hasPermission($conn, $user_id, 'edit');
}

/**
 * Check if user has delete permission
 * @param mysqli $conn Database connection
 * @param int $user_id User ID
 * @return bool
 */
function canDelete($conn, $user_id) {
    return hasPermission($conn, $user_id, 'delete');
}

/**
 * Get current user ID from session
 * @param mysqli $conn Database connection
 * @return int|null User ID or null if not found
 */
function getCurrentUserId($conn) {
    if (!isset($_SESSION['istifadeci'])) {
        return null;
    }

    $username = $conn->real_escape_string($_SESSION['istifadeci']);
    $sql = "SELECT u_id FROM user WHERE u_username = '$username' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return (int)$row['u_id'];
    }

    return null;
}
?>

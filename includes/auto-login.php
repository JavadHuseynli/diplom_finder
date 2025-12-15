<?php
/**
 * Auto-login functionality using remember me cookies
 * Include this file at the top of pages that require authentication
 */

// Check if user is already logged in via session
if (isset($_SESSION['istifadeci'])) {
    return; // User already logged in
}

// Check if remember me cookies exist
if (isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_user'])) {
    $token = $_COOKIE['remember_token'];
    $user_id = (int)$_COOKIE['remember_user'];

    // Database connection (reuse existing connection if available)
    if (!isset($conn)) {
        $servername = "172.18.250.21:3306";
        $username_db = "admins";
        $password_db = "23234455";
        $dbname = "bbu_diplom_ish";        $conn = new mysqli($servername, $username_db, $password_db, $dbname);

        if ($conn->connect_error) {
            // Clear invalid cookies
            setcookie('remember_token', '', time() - 3600, '/');
            setcookie('remember_user', '', time() - 3600, '/');
            return;
        }
    }

    // Check if token exists and is valid
    $token = $conn->real_escape_string($token);
    $sql = "SELECT rt.*, u.U_name, u.u_status, u.u_id
            FROM remember_tokens rt
            JOIN user u ON rt.rt_user_id = u.u_id
            WHERE rt.rt_token = '$token'
            AND rt.rt_user_id = $user_id
            AND rt.rt_expiry > NOW()";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Set session variables
        $_SESSION['istifadeci'] = $row['U_name'];
        $_SESSION['user_status'] = $row['u_status'];
        $_SESSION['user_id'] = $row['u_id'];

        // Refresh token expiry
        $new_expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
        $update_sql = "UPDATE remember_tokens
                      SET rt_expiry = '$new_expiry'
                      WHERE rt_token = '$token'";
        $conn->query($update_sql);

        // Refresh cookie
        setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
        setcookie('remember_user', $user_id, time() + (30 * 24 * 60 * 60), '/', '', false, true);
    } else {
        // Invalid or expired token - clear cookies
        setcookie('remember_token', '', time() - 3600, '/');
        setcookie('remember_user', '', time() - 3600, '/');

        // Delete invalid token from database
        $delete_sql = "DELETE FROM remember_tokens
                      WHERE rt_token = '$token' OR rt_expiry < NOW()";
        $conn->query($delete_sql);
    }
}
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set session save path
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Check if user is logged in
if (!isset($_SESSION['istifadeci'])) {
    header("Location: sing-in.html");
    exit();
}

// Database connection
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_POST['user_id'];
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $status = $conn->real_escape_string($_POST['status']);
    $password = isset($_POST['password']) && !empty($_POST['password']) ? $conn->real_escape_string($_POST['password']) : null;

    // Build update query
    if ($password) {
        $sql = "UPDATE user SET U_name = '$fullname', u_status = '$status', u_pass = '$password' WHERE u_id = $user_id";
    } else {
        $sql = "UPDATE user SET U_name = '$fullname', u_status = '$status' WHERE u_id = $user_id";
    }

    if ($conn->query($sql) === TRUE) {
        // Update permissions
        // First, delete existing permissions
        $delete_perm_sql = "DELETE FROM user_permissions WHERE up_user_id = $user_id";
        $conn->query($delete_perm_sql);

        // Then, insert new permissions
        if (isset($_POST['permissions']) && is_array($_POST['permissions'])) {
            foreach ($_POST['permissions'] as $permission) {
                $perm = $conn->real_escape_string($permission);
                $perm_sql = "INSERT INTO user_permissions (up_user_id, up_permission)
                             VALUES ($user_id, '$perm')";
                $conn->query($perm_sql);
            }
        }

        echo "<script>alert('İstifadəçi məlumatları uğurla yeniləndi!'); window.location.href = 'user-management.php';</script>";
    } else {
        echo "<script>alert('Xəta: " . $conn->error . "'); window.location.href = 'user-management.php';</script>";
    }
} else {
    header("Location: user-management.php");
}

$conn->close();
?>

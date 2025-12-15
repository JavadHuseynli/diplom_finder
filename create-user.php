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
    $username = $conn->real_escape_string($_POST['username']);
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $password = $conn->real_escape_string($_POST['password']);
    $status = $conn->real_escape_string($_POST['status']);

    // Get permissions
    $permissions = isset($_POST['permissions']) ? implode(',', $_POST['permissions']) : 'read';

    // Check if username already exists
    $check_sql = "SELECT u_id FROM user WHERE u_username = '$username'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "<script>alert('Bu istifadəçi adı artıq mövcuddur!'); window.location.href = 'user-management.php';</script>";
        exit();
    }

    // Insert new user
    $sql = "INSERT INTO user (u_username, U_name, u_pass, u_status)
            VALUES ('$username', '$fullname', '$password', '$status')";

    if ($conn->query($sql) === TRUE) {
        $new_user_id = $conn->insert_id;

        // Add permissions to user_permissions table
        if (isset($_POST['permissions']) && is_array($_POST['permissions'])) {
            foreach ($_POST['permissions'] as $permission) {
                $perm = $conn->real_escape_string($permission);
                $perm_sql = "INSERT IGNORE INTO user_permissions (up_user_id, up_permission)
                             VALUES ($new_user_id, '$perm')";
                $conn->query($perm_sql);
            }
        } else {
            // Default permission: read
            $conn->query("INSERT INTO user_permissions (up_user_id, up_permission) VALUES ($new_user_id, 'read')");
        }

        echo "<script>alert('Yeni istifadəçi uğurla yaradıldı!'); window.location.href = 'user-management.php';</script>";
    } else {
        echo "<script>alert('Xəta: " . $conn->error . "'); window.location.href = 'user-management.php';</script>";
    }
}

$conn->close();
?>

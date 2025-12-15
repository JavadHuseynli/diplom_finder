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

if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // Don't allow deleting yourself
    $check_sql = "SELECT u_username FROM user WHERE u_id = $user_id";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $user = $check_result->fetch_assoc();

        if ($user['u_username'] === $_SESSION['istifadeci']) {
            echo "<script>alert('Öz hesabınızı silə bilməzsiniz!'); window.location.href = 'user-management.php';</script>";
            exit();
        }

        // Delete user
        $sql = "DELETE FROM user WHERE u_id = $user_id";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('İstifadəçi uğurla silindi!'); window.location.href = 'user-management.php';</script>";
        } else {
            echo "<script>alert('Xəta: " . $conn->error . "'); window.location.href = 'user-management.php';</script>";
        }
    } else {
        echo "<script>alert('İstifadəçi tapılmadı!'); window.location.href = 'user-management.php';</script>";
    }
} else {
    header("Location: user-management.php");
}

$conn->close();
?>

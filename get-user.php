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
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Database connection
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // Fetch user data
    $sql = "SELECT * FROM user WHERE u_id = $user_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Fetch user permissions
        $perm_sql = "SELECT up_permission FROM user_permissions WHERE up_user_id = $user_id";
        $perm_result = $conn->query($perm_sql);

        $permissions = [];
        if ($perm_result && $perm_result->num_rows > 0) {
            while ($perm = $perm_result->fetch_assoc()) {
                $permissions[] = $perm['up_permission'];
            }
        }

        $user['permissions'] = $permissions;

        header('Content-Type: application/json');
        echo json_encode($user);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'User ID not provided']);
}

$conn->close();
?>

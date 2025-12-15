<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set upload temp directory
$temp_dir = __DIR__ . '/tmp';
if (!file_exists($temp_dir)) {
    mkdir($temp_dir, 0777, true);
}
ini_set('upload_tmp_dir', $temp_dir);

// Set session save path to project directory
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Database connection parameters
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Include permissions
require_once __DIR__ . '/includes/permissions.php';

// Check if user is logged in and has edit permission
if (!isset($_SESSION['istifadeci'])) {
    header("Location: sing-in.html");
    exit();
}

$current_user_id = getCurrentUserId($conn);
if (!$current_user_id || !canEdit($conn, $current_user_id)) {
    echo "<script>alert('Fayl yükləmək üçün icazəniz yoxdur!'); window.location.href = 'tables-basic.php';</script>";
    exit();
}

// Check if file and d_id are provided
if (isset($_POST['d_id']) && isset($_FILES['new_file'])) {
    $d_id = (int)$_POST['d_id'];
    $file = $_FILES['new_file'];

    // File properties
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_error = $file['error'];

    // File extension
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed_ext = array('doc', 'docx', 'pdf');

    // Check if file type is allowed
    if (in_array($file_ext, $allowed_ext)) {
        // Check if file upload has no errors
        if ($file_error === 0) {
            // Get old filename to delete it
            $old_file_sql = "SELECT d_fayl FROM diplom WHERE d_id = $d_id";
            $old_file_result = $conn->query($old_file_sql);
            $old_file_name = null;
            if ($old_file_result && $old_file_result->num_rows > 0) {
                $old_file_name = $old_file_result->fetch_assoc()['d_fayl'];
            }

            // Generate unique filename
            $unique_file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_name);
            $file_destination = __DIR__ . '/uploads_file/' . $unique_file_name;

            // Move uploaded file to destination
            if (move_uploaded_file($file_tmp, $file_destination)) {
                // Update file path in database
                $update_sql = "UPDATE diplom SET d_fayl = '" . $conn->real_escape_string($unique_file_name) . "' WHERE d_id = $d_id";

                if ($conn->query($update_sql) === TRUE) {
                    // Delete old file if it exists and is different from the new one
                    if ($old_file_name && $old_file_name !== $unique_file_name) {
                        $old_file_path = __DIR__ . '/uploads_file/' . $old_file_name;
                        if (file_exists($old_file_path)) {
                            unlink($old_file_path);
                        }
                    }
                    echo "<script>alert('Fayl uğurla yeniləndi!'); window.location.href = 'tables-basic.php';</script>";
                } else {
                    echo "<script>alert('Database xətası: " . $conn->error . "'); window.location.href = 'tables-basic.php';</script>";
                }
            } else {
                echo "<script>alert('Fayl yükləmə xətası!'); window.location.href = 'tables-basic.php';</script>";
            }
        } else {
            $error_messages = array(
                1 => 'Fayl çox böyükdür (php.ini)',
                2 => 'Fayl çox böyükdür (form)',
                3 => 'Fayl qismən yükləndi',
                6 => 'Müvəqqəti qovluq tapılmadı',
                7 => 'Fayl yazıla bilmədi',
                8 => 'PHP extension faylı dayandırdı'
            );
            $error_msg = isset($error_messages[$file_error]) ? $error_messages[$file_error] : 'Naməlum xəta: ' . $file_error;
            echo "<script>alert('Fayl yükləmə xətası: $error_msg'); window.location.href = 'tables-basic.php';</script>";
        }
    } else {
        echo "<script>alert('Yalnız DOC, DOCX və PDF faylları yükləyə bilərsiniz!'); window.location.href = 'tables-basic.php';</script>";
    }
} else {
    echo "<script>alert('Sənədin ID-si və ya fayl seçilməyib!'); window.location.href = 'tables-basic.php';</script>";
}

// Close connection
$conn->close();
?>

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

// Check if user is logged in
if (!isset($_SESSION['istifadeci'])) {
    header("Location: sing-in.html");
    exit();
}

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

// Check if a file is uploaded
if (isset($_POST['save'])) {
    if (isset($_FILES['d_file'])) {
        $file = $_FILES['d_file'];

        // File properties
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_error = $file['error'];

        // Other form data
        $d_is = $conn->real_escape_string($_POST['d_is']);
        $d_tarix = $conn->real_escape_string($_POST['d_tarix']);
        $d_muellif = $conn->real_escape_string($_POST['d_muellif']);
        $d_is_nov = $conn->real_escape_string($_POST['d_is_nov']);
        $d_kafedra = $conn->real_escape_string($_POST['d_kafedra']);

        // File extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Allowed file types
        $allowed_ext = array('doc', 'docx', 'pdf');

        // Check if file type is allowed
        if (in_array($file_ext, $allowed_ext)) {
            // Check if file upload has no errors
            if ($file_error === 0) {
                // Generate unique filename
                $unique_file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_name);
                $file_destination = __DIR__ . '/uploads_file/' . $unique_file_name;

                // Move uploaded file to destination
                if (move_uploaded_file($file_tmp, $file_destination)) {
                    // Insert file path into database
                    $sql = "INSERT INTO Diplom (d_is_ad, d_tarix, d_fayl, d_mullif, d_ish_nov, d_kafedra)
                    SELECT * FROM (
                        SELECT '$d_is', '$d_tarix', '$unique_file_name', '$d_muellif', '$d_is_nov', '$d_kafedra') AS tmp
                    WHERE NOT EXISTS (
                        SELECT 1
                        FROM Diplom
                        WHERE d_is_ad = '$d_is'
                    )";

                    if ($conn->query($sql) === TRUE) {
                        if ($conn->affected_rows > 0) {
                            echo "<script>alert('Fayl uğurla yaddaşda yerləşdirildi!'); window.location.href = 'profile-edit.php';</script>";
                        } else {
                            echo "<script>alert('Bu iş artıq mövcuddur!'); window.location.href = 'profile-edit.php';</script>";
                        }
                    } else {
                        echo "<script>alert('Database xətası: " . $conn->error . "'); window.location.href = 'profile-edit.php';</script>";
                    }
                } else {
                    echo "<script>alert('Fayl yükləmə xətası!'); window.location.href = 'profile-edit.php';</script>";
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
                echo "<script>alert('Fayl yükləmə xətası: $error_msg'); window.location.href = 'profile-edit.php';</script>";
            }
        } else {
            echo "<script>alert('Yalnız DOC, DOCX və PDF faylları yükləyə bilərsiniz!'); window.location.href = 'profile-edit.php';</script>";
        }
    } else {
        echo "<script>alert('Heç bir fayl seçilməyib!'); window.location.href = 'profile-edit.php';</script>";
    }
} else {
    echo "<script>alert('Form məlumatları tam deyil!'); window.location.href = 'profile-edit.php';</script>";
}

// Close connection
$conn->close();
?>

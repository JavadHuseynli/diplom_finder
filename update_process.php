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

// Check if form data is submitted
if(isset($_POST['update'])) {
    // Get the values from the form
    $id = $conn->real_escape_string($_POST['id']);
    $d_is_ad = $conn->real_escape_string($_POST['d_is_ad']);
    $d_tarix = $conn->real_escape_string($_POST['d_tarix']);
    $d_ish_nov = $conn->real_escape_string($_POST['d_ish_nov']);
    $d_muellif = $conn->real_escape_string($_POST['d_muellif']);
    $d_kafedra = $conn->real_escape_string($_POST['d_kafedra']);
    $old_file = $_POST['old_file'];

    // Handle file upload
    $file_name = $old_file; // Keep old file by default

    // Debug file upload errors
    if(isset($_FILES['d_file']) && $_FILES['d_file']['error'] != 4) { // 4 means no file uploaded
        if($_FILES['d_file']['error'] != 0) {
            $error_messages = array(
                1 => 'Fayl çox böyükdür (php.ini)',
                2 => 'Fayl çox böyükdür (form)',
                3 => 'Fayl qismən yükləndi',
                6 => 'Müvəqqəti qovluq tapılmadı',
                7 => 'Fayl yazıla bilmədi',
                8 => 'PHP extension faylı dayandırdı'
            );
            $error_msg = isset($error_messages[$_FILES['d_file']['error']])
                ? $error_messages[$_FILES['d_file']['error']]
                : 'Naməlum xəta: ' . $_FILES['d_file']['error'];
            echo "<script>alert('Fayl yükləmə xətası: $error_msg'); window.location.href = 'update.php?id=$id';</script>";
            exit();
        }
    }

    if(isset($_FILES['d_file']) && $_FILES['d_file']['error'] == 0) {
        $file = $_FILES['d_file'];
        $file_tmp = $file['tmp_name'];
        $file_original_name = $file['name'];
        $file_size = $file['size'];

        // Check file extension
        $allowed_extensions = array('doc', 'docx', 'pdf');
        $file_ext = strtolower(pathinfo($file_original_name, PATHINFO_EXTENSION));

        if(in_array($file_ext, $allowed_extensions)) {
            // Generate unique file name
            $new_file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_original_name);
            $upload_path = __DIR__ . '/uploads_file/' . $new_file_name;

            // Create upload directory if it doesn't exist
            if (!file_exists(__DIR__ . '/uploads_file/')) {
                mkdir(__DIR__ . '/uploads_file/', 0777, true);
            }

            // Move uploaded file
            if(move_uploaded_file($file_tmp, $upload_path)) {
                $file_name = $new_file_name;

                // Delete old file if it exists and is different
                if($old_file && $old_file != $new_file_name) {
                    $old_file_path = __DIR__ . '/uploads_file/' . $old_file;
                    if(file_exists($old_file_path)) {
                        unlink($old_file_path);
                    }
                }
            } else {
                echo "<script>alert('Fayl yüklənmədi!'); window.location.href = 'update.php?id=$id';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Yalnız DOC, DOCX və PDF faylları yükləyə bilərsiniz!'); window.location.href = 'update.php?id=$id';</script>";
            exit();
        }
    }

    // Update query
    $sql = "UPDATE diplom SET d_is_ad='$d_is_ad', d_mullif='$d_muellif', d_tarix='$d_tarix', d_ish_nov='$d_ish_nov', d_kafedra='$d_kafedra', d_fayl='$file_name' WHERE d_id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Məlumatlar uğurla yeniləndi!'); window.location.href = 'tables-basic.php';</script>";
    } else {
        echo "<script>alert('Xəta baş verdi: " . $conn->error . "'); window.location.href = 'update.php?id=$id';</script>";
    }
} else {
    echo "<script>alert('Xəta: Məlumatlar tam deyil!'); window.location.href = 'tables-basic.php';</script>";
}

$conn->close();
?>

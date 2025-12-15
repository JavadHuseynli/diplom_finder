<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
// Your database connection code here

// Check if an ID is provided via GET parameter
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch data for the specified ID from the database
    $sql = "DELETE  FROM diplom WHERE d_id = $id";
    $result = $conn->query($sql);

   if($result){
    echo "<script>alert('Fayl uğurla yaddaşda yerləşdirildi . OK düyməsini klikləyin'); window.location.href = 'tables-basic.php';</script>";

   }
} else {
    echo "No ID provided.";
    exit;
}


 $conn->close(); ?>

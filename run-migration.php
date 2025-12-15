<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read SQL file
$sql_file = __DIR__ . '/database_migration.sql';
$sql = file_get_contents($sql_file);

// Execute multi-query
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Migration Success</title>
        <link rel='stylesheet' href='css/bootstrap.min.css'>
    </head>
    <body>
        <div class='container mt-5'>
            <div class='alert alert-success'>
                <h4>✓ Verilənlər bazası uğurla yeniləndi!</h4>
                <p>İcazələr sistemi aktivləşdirildi.</p>
                <a href='user-management.php' class='btn btn-primary'>İstifadəçi İdarəetməsinə keç</a>
            </div>
        </div>
    </body>
    </html>";
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Migration Error</title>
        <link rel='stylesheet' href='css/bootstrap.min.css'>
    </head>
    <body>
        <div class='container mt-5'>
            <div class='alert alert-danger'>
                <h4>✗ Xəta baş verdi!</h4>
                <p>" . $conn->error . "</p>
                <a href='index.php' class='btn btn-secondary'>Geri qayıt</a>
            </div>
        </div>
    </body>
    </html>";
}

$conn->close();
?>

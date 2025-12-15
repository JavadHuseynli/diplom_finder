<?php
$servername = "172.18.250.21:3306";
$username_db = "admins";
$password_db = "23234455";
$dbname = "bbu_diplom_ish";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SHOW CREATE TABLE Diplom;";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo $row['Create Table'];
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
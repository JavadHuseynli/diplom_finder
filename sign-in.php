<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "172.18.250.21:3306";
    $username_db = "admins";
    $password_db = "23234455";
    $dbname = "bbu_diplom_ish";
    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        echo "Error: " . $conn->connect_error;
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4"); // Set the character set

    // Sanitize user input to prevent SQL injection
    $username = trim($conn->real_escape_string($_POST['username']));
    $password = trim($conn->real_escape_string($_POST['password']));

    // Set session save path to project directory
    $session_path = __DIR__ . '/sessions';
    if (!file_exists($session_path)) {
        mkdir($session_path, 0777, true);
    }
    session_save_path($session_path);

    // Start session first
    session_start();

    $sqlJoin = "SELECT * FROM user where TRIM(u_username) = '$username' and TRIM(u_pass) = '$password'";
    $resultSelect = $conn->query($sqlJoin);

    if ($resultSelect->num_rows > 0) {
        // Fetch the user data
        $userData = $resultSelect->fetch_assoc();

        // Set session and redirect
        $_SESSION['istifadeci'] = $userData['U_name'];
        $_SESSION['user_status'] = $userData['u_status'];
        $_SESSION['user_id'] = $userData['u_id'];

        // Handle "Remember Me" functionality
        if (isset($_POST['remember_me']) && $_POST['remember_me'] == 'on') {
            // Check if remember_tokens table exists
            $table_check = $conn->query("SHOW TABLES LIKE 'remember_tokens'");

            if ($table_check && $table_check->num_rows > 0) {
                // Create a secure token
                $token = bin2hex(random_bytes(32));
                $user_id = $userData['u_id'];

                // Store token in database
                $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
                $token_sql = "INSERT INTO remember_tokens (rt_user_id, rt_token, rt_expiry)
                             VALUES ($user_id, '$token', '$expiry')
                             ON DUPLICATE KEY UPDATE rt_token='$token', rt_expiry='$expiry'";
                $conn->query($token_sql);

                // Set cookie for 30 days
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
                setcookie('remember_user', $user_id, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            }
            // If table doesn't exist, simply skip remember me functionality
        }

        // Redirect to admin_panel
        header("Location: index.php");
        exit();
    } else {
        echo "<h3>Giriş uğursuz oldu!</h3>";
        echo "<p>İstifadəçi adı və ya parol yanlışdır.</p>";
        echo "<p><a href='sing-in.html'>Yenidən cəhd edin</a></p>";
    }

    $conn->close();
}
?>

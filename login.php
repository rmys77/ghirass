<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "ghiras_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // rename from $phone to $password

    // Prepared statement to check email and password
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($user['email'] == $admin_email){
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_classes.php");
            exit();
    } else {
        // Redirect back with error parameter
        header("Location: login.html?error=1");
        exit();
    }

    $stmt->close();
}
$conn->close();
?>
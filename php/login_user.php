<?php
/**
 * Handles the user login functionality.
 * 
 * This script processes the login form by validating the entered username/email 
 * and password. If the credentials are correct, the user session is started, 
 * and the user is redirected to the appropriate page based on their role (admin or regular user).
 * If the credentials are incorrect, a message is displayed, and the failed attempt is logged.
 */

session_start();


include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $username = trim($_POST['username']);
    $password = $_POST['password'];


    if (empty($username) || empty($password)) {
        echo "Please enter both username/email and password.";
        exit();
    }

    // Prepare and execute the query to find the user by username or email
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
    $stmt->execute(['username' => $username, 'email' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        // Redirect user based on their role (admin or regular user)
        if ($user['role'] === 'admin') {
            header("Location: ../php/admin_profile.php");
        } else {
            header("Location: ../php/index.php");
        }
        exit();
    } else {
        // Log the failed login attempt
        error_log("Failed login attempt for: " . $username);
        echo "Invalid username or password.";
        exit();
    }
}
?>

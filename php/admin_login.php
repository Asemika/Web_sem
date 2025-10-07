<?php
/**
 * User login and authentication script.
 *
 * This script handles the user login process. It checks the provided username and password
 * against the database and determines if the user is an admin. If the user is an admin,
 * they are redirected to the admin profile page. Otherwise, an access denied message is shown.
 * If the credentials are invalid, an error message is displayed.
 */

session_start();
include 'connect.php'; 

/**
 * Handles login authentication for users.
 * 
 * This script expects the following data from the POST request:
 * - 'username': The username of the user trying to log in.
 * - 'password': The password of the user.
 *
 * The script will check the database for a matching username and verify if the password is correct.
 * If the user is found and the password matches, it checks if the user is an admin.
 * If the user is an admin, their ID is saved to the session, and they are redirected to the admin profile page.
 * Otherwise, an "Access Denied" message is displayed.
 *
 * If the username and password don't match, or if either is missing, an error message is shown.
 *
 * @return void
 * @throws Exception If there is an issue with database connection or query execution.
 */
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL query to retrieve the user based on username
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

   
    if ($user && password_verify($password, $user['password'])) {
        if ($user['role'] === 'admin') {
            $_SESSION['admin'] = $user['id']; 
            header("Location: ../php/admin_profile.php"); 
            exit();
        } else {
            echo "Access denied: You are not an admin."; 
        }
    } else {
        echo "Error: Invalid username or password."; 
    }
} else {
    echo "Please provide both username and password."; 
}
?>

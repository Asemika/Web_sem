<?php

session_start();

/**
 * Redirects the user to the login page if they are not logged in.
 */
if (!isset($_SESSION['user'])) {
    header('Location: ../php/index.php'); 
    exit(); 
}

/**
 * Includes the database connection file to interact with the database.
 */
include 'connect.php';

// Retrieves the user's session information.
$user = $_SESSION['user'];
$userId = $user['id']; 
$username = htmlspecialchars($user['username']); 
$email = htmlspecialchars($user['email']); 
$password = isset($_POST['password']) ? $_POST['password'] : null; // Password is optional.

/**
 * Handles the upload of a profile photo.
 * Verifies the file type, moves the file to the upload directory, and updates the database with the new file name.
 * 
 * @return void
 */
if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
    // Allowed file extensions for profile photo.
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $fileInfo = pathinfo($_FILES['profile_photo']['name']);
    $fileExtension = strtolower($fileInfo['extension']);

    if (in_array($fileExtension, $allowedExtensions)) {
        $fileName = uniqid() . '.' . $fileExtension; // Generates a unique file name
        $uploadDir = '../images/'; 
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $uploadFile)) {
            // Update the profile photo in the database.
            $stmt = $conn->prepare("UPDATE users SET profile_photo = :profile_photo WHERE id = :user_id");
            $stmt->execute(['profile_photo' => $fileName, 'user_id' => $userId]);

            // Update the session with the new profile photo.
            $_SESSION['user']['profile_photo'] = $fileName;

            $_SESSION['profile_update_success'] = "Profile photo updated successfully."; 
        } else {
            $_SESSION['profile_update_error'] = "Error uploading the file."; 
        }
    } else {
        $_SESSION['profile_update_error'] = "Invalid file format.";
    }
} else {
    $_SESSION['profile_update_error'] = "No file uploaded or upload error."; 
}

/**
 * Updates the user's username if it has changed.
 */
if (isset($_POST['username']) && $_POST['username'] !== $username) {
    $stmt = $conn->prepare("UPDATE users SET username = :username WHERE id = :user_id");
    if ($stmt->execute(['username' => $_POST['username'], 'user_id' => $userId])) {
        // Update the session with the new username.
        $_SESSION['user']['username'] = $_POST['username'];
    }
}

/**
 * Updates the user's email if it has changed.
 */
if (isset($_POST['email']) && $_POST['email'] !== $email) {
    $stmt = $conn->prepare("UPDATE users SET email = :email WHERE id = :user_id");
    if ($stmt->execute(['email' => $_POST['email'], 'user_id' => $userId])) {
        
        $_SESSION['user']['email'] = $_POST['email'];
    }
}

/**
 * Updates the user's password if it has been provided and is different from the current password.
 * The new password is hashed for security before being saved.
 */
if (!empty($password) && (empty($_SESSION['user']['password']) || $password !== $_SESSION['user']['password'])) {
    // Hash the new password for security.
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :user_id");
    $stmt->execute(['password' => $hashedPassword, 'user_id' => $userId]);
    
    // Update the session with the new hashed password.
    $_SESSION['user']['password'] = $hashedPassword;
}

/**
 * Redirects the user to their profile page after making updates.
 */
header('Location: ../php/profile.php');
exit(); 
?>

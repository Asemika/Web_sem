<?php
/**
 * Registers a new user by collecting input, checking for existing users, handling image uploads,
 * and saving the user's data in the database. If successful, the user is redirected based on their role.
 *
 * This script performs the following tasks:
 * 1. Sanitize input data for username, email, and password.
 * 2. Check if the user already exists in the database by matching username or email.
 * 3. Handle image upload for the user's profile picture.
 * 4. Insert the user's data (including password hash and profile picture path) into the database.
 * 5. Create a session for the logged-in user with relevant data.
 * 6. Redirect the user to their respective profile page or the home page.
 */


session_start();


include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Sanitize user input
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $role = ($username === 'admin') ? 'admin' : 'user';

        // Check if user already exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
        $stmt->execute(['username' => $username, 'email' => $email]);

        if ($stmt->rowCount() > 0) {
            throw new Exception("A user with this username or email already exists.");
        }

        // Handle profile picture upload
        $profilePicturePath = null;
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadsDir = '../images/';
            $fileName = uniqid() . '_' . basename($_FILES['profile_picture']['name']);
            $targetFilePath = $uploadsDir . $fileName;

            // Create upload directory if not exists
            if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0777, true)) {
                throw new Exception("Failed to create upload directory.");
            }

            // Validate file extension
            $fileExtension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $allowedExtensions = ['jpg', 'jpeg', 'png'];

            if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
                throw new Exception("Invalid file extension. Only JPG, JPEG, PNG allowed.");
            }

            // Move the file to the target directory
            if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFilePath)) {
                throw new Exception("Failed to upload the file. Check folder permissions.");
            }

            $profilePicturePath = $fileName; // Save the file name
        } else {
            // Check for upload errors
            if (isset($_FILES['profile_picture']['error']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
                throw new Exception("File upload error: " . $_FILES['profile_picture']['error']);
            }
        }

        // If no image uploaded, use the default image
        $profilePicturePath = $profilePicturePath ?? 'profile-default.jpg';

        // Insert user data into the database
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, profile_photo) VALUES (:username, :email, :password, :role, :profile_photo)");
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'profile_photo' => $profilePicturePath
        ]);

        $userId = $conn->lastInsertId();

        $_SESSION['user'] = [
            'id' => $userId,
            'username' => $username,
            'email' => $email,
            'role' => $role,
            'profile_photo' => $profilePicturePath
        ];

        if ($role === 'admin') {
            header("Location: ../php/admin_profile.php");
        } else {
            header("Location: ../php/index.php");
        }
        exit();

    } catch (Exception $e) {

        echo "Error: " . $e->getMessage();
    }
}
?>

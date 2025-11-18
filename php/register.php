<?php
/**
 * Starts the session to allow access to session variables such as user and admin login status.
 */
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="../new_styles.css">
    <script src="../validation.js" defer></script>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
                <?php
                /**
                 * Check if the user is logged in as an admin or a regular user.
                 * If the user is an admin, show the Admin Panel link.
                 * If the user is a regular user, show the logout link.
                 * 
                 * @param $_SESSION['admin'] - Checks if the user is an admin.
                 * @param $_SESSION['user'] - Checks if the user is a regular user.
                 */
                if (isset($_SESSION['admin'])) {
                    echo '<li><a href="admin_profile.php">Admin Panel</a></li>';
                    echo '<li><a href="../php/logout.php" class="logout-button">Logout</a></li>';
                } elseif (isset($_SESSION['user'])) {
                    echo '<li><a href="../php/logout.php" class="logout-button">Logout</a></li>';
                }
                ?>
            </ul>
        </nav>
        <h1>Register for an Event</h1>
    </header>
    <main class="main-content">
        <form action="../php/process_registration.php" method="POST" enctype="multipart/form-data" class="registration-form">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required minlength="6">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <label for="profile_picture">Profile Picture:</label>
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            <label for="agree_terms">
                <input type="checkbox" id="agree_terms" name="agree_terms" required>
                I agree to the terms and conditions
            </label>

            <button type="submit" class="button">Register</button>
        </form>
        <p class="error-message" id="errorMessage"></p>
    </main>
    <footer class="footer">
        <p>Plan your events with ease!</p>
    </footer>
</body>
</html>

<?php
/**
 * Displays the login page where users can enter their credentials to log in to the Event Reservations system.
 * 
 * This page includes a login form with fields for the username/email and password. 
 * When the form is submitted, it sends a POST request to the `login_user.php` script to validate the user's credentials.
 * If the user doesn't have an account, they can register by following the link to the registration page.
 */

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../new_styles.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main class="main-content">
        <h1 class="login_h1">Login</h1>
        <form action="../php/login_user.php" method="POST" class="login_form">
            <label for="username" class="login_label">Username or Email:</label>
            <input type="text" id="username" name="username" class="login_input" required>
            <label for="password" class="login_label">Password:</label>
            <input type="password" id="password" name="password" class="login_input" required>
            <button type="submit" class="login_button">Login</button>
        </form>
        <p class="login_p">
            Don't have an account? 
            <a href="register.php" class="login_a">Register here</a>.
        </p>
    </main>
</body>
</html>

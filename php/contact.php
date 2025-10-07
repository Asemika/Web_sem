<?php
/**
 * This script generates the "Contact Us" page for the Event Reservations website.
 *
 * The page includes a form for users to send messages, along with contact details such as address, phone number, and email.
 * The script checks if the user is logged in by using session data and provides dynamic links based on the user's authentication status.
 * - If the user is logged in, they are given the option to log out.
 * - If the user is an admin, they will have access to the Admin Panel.
 * - Otherwise, a link to the login page is provided.
 */

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <!-- Navigation links for the website -->
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <li><a href="../php/admin_profile.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="../php/profile.php">Profile</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <!-- Dynamic login/logout button -->
            <?php if (isset($_SESSION['user'])): ?>
                <a href="../php/logout.php" class="register-button">Log out</a>
            <?php else: ?>
                <a href="../php/login.php" class="register-button">Log in</a>
            <?php endif; ?>
        </nav>
        <h1>Contact Us</h1>
    </header>

    <main class="main-content">
        <h2>We'd love to hear from you!</h2>
        <p>Fill out the form below or reach us through the provided contact details.</p>

        <!-- Contact details section -->
        <div class="contact-details">
            <h3>Our Address</h3>
            <p>Event Reservations,</p>
            <p>123 Event Street, Cityville</p>
            <p>Country, 98765</p>

            <h3>Phone</h3>
            <p>+1 (123) 456-7890</p>

            <h3>Email</h3>
            <p><a href="mailto:info@eventreservations.com">info@eventreservations.com</a></p>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2024 Event Reservations. All rights reserved.</p>
    </footer>
</body>
</html>

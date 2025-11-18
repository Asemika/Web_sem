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
    <link rel="stylesheet" href="../new_styles.css">
</head>
<body>
<header class="header">
    <nav class="navbar">
        <ul class="menu">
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

        <?php if (isset($_SESSION['user'])): ?>
            <a href="../php/logout.php" class="register-button">Log out</a>
        <?php else: ?>
            <a href="../php/login.php" class="register-button">Log in</a>
        <?php endif; ?>
    </nav>

    <div class="sub-hero-section">
        <h1>Contact Us</h1>
        <p>We’re here to help you plan unforgettable events!</p>
    </div>
</header>

<main class="main-content contact-page">
    <div class="contact-wrapper">
        
        <!-- Left side : details -->
        <div class="contact-info-card">
            <h2>Reach Us</h2>
            <p class="info-text">Have questions? Want to book or collaborate?  
                <br>Feel free to contact us anytime ♥</p>

            <div class="info-block">
                <h3>Address</h3>
                <p>Event Reservations</p>
                <p>123 Event Street, Cityville</p>
                <p>Country, 98765</p>
            </div>

            <div class="info-block">
                <h3>Phone</h3>
                <p>+1 (123) 456-7890</p>
            </div>

            <div class="info-block">
                <h3>Email</h3>
                <p><a href="mailto:info@eventreservations.com">info@eventreservations.com</a></p>
            </div>
        </div>

        <!-- Right side : form -->
        <div class="contact-form-card">
            <h2>Send us a message</h2>
            <form>
                <label>Your Name</label>
                <input type="text" placeholder="Enter your name">

                <label>Your Email</label>
                <input type="email" placeholder="Enter your email">

                <label>Your Message</label>
                <textarea placeholder="Write your message"></textarea>

                <button class="cta-button" type="submit">Send Message</button>
            </form>
        </div>

    </div>
</main>

<footer class="footer">
    <p>Plan your events with joy ✨</p>
</footer>
</body>
</html>
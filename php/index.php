<?php
/**
 * Start the session to manage user authentication status across pages.
 * 
 * This script handles the display of the welcome page for the Event Reservations website.
 * The page provides links to the home, events, and contact pages, and displays dynamic 
 * content based on whether the user is logged in. It features a hero section with an introduction,
 * service cards for event types, features about the event spaces, and a call to action for bookings.
 * It also includes a navigation bar with dynamic login/logout buttons.
 */
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Event Reservations</title>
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
        <div class="hero-section">
            <h1>Welcome to Event Reservations</h1>
            <p>Find the perfect space for your next event – be it a corporate meeting, wedding, or personal gathering.</p>
            <a href="../php/events.php" class="cta-button">Browse Events</a>
        </div>
    </header>
    <main class="main-content">
        <section class="intro-section">
            <h2>Your Ideal Event Starts Here</h2>
            <p>We offer a variety of spaces for corporate, personal, and public events. Our venues are equipped with modern amenities, perfect for your event's success.</p>
            <div class="service-cards">
                <div class="service-card">
                    <h3>Corporate Events</h3>
                    <p>Book our fully equipped conference rooms and meeting spaces.</p>
                </div>
                <div class="service-card">
                    <h3>Personal Events</h3>
                    <p>Celebrate your special moments in our beautiful event spaces.</p>
                </div>
                <div class="service-card">
                    <h3>Public Events</h3>
                    <p>Host large public events with the best facilities available.</p>
                </div>
            </div>
        </section>
        <section class="features-section">
            <h2>Why Choose Us?</h2>
            <div class="features">
                <div class="feature">
                    <h3>Modern Facilities</h3>
                    <p>Our venues are equipped with state-of-the-art technology and amenities to ensure the success of your event.</p>
                </div>
                <div class="feature">
                    <h3>Flexible Spaces</h3>
                    <p>We offer versatile spaces that can be customized for various types of events, from small meetings to large gatherings.</p>
                </div>
                <div class="feature">
                    <h3>Experienced Staff</h3>
                    <p>Our team is dedicated to providing excellent service, ensuring your event runs smoothly from start to finish.</p>
                </div>
            </div>
        </section>
        <section class="cta-section">
            <h2>Ready to Book Your Event?</h2>
            <p>Start planning today and reserve the perfect venue for your upcoming event.</p>
            <a href="../php/events.php" class="cta-button">Browse Available Events</a>
        </section>
    </main>
    <footer class="footer">
        <p>Plan your events with space!</p>
        <div class="footer-links">
            <a href="../php/contact.php">Contact Us</a>
        </div>
    </footer>
</body>
</html>

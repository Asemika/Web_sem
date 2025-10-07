<?php
/**
 * Admin Profile Page for managing events.
 * 
 * This page is accessible only to admin users and allows the admin to manage events.
 * The page includes features such as viewing existing events, adding new events,
 * updating event details, and deleting events.
 *
 * @package AdminPanel
 * @author Your Name
 * @version 1.0
 * @since 2025-01-17
 */

// Start session to manage admin authentication
session_start();
include 'connect.php';

/**
 * Check if the user is authenticated as an admin.
 * If not, redirect to the login page.
 */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/**
 * SQL query to retrieve all events from the database.
 * The result is fetched into an associative array.
 */
$sql = "SELECT * FROM events";
$stmt = $conn->query($sql);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="../style.css">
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
            <!-- Dynamic Login/Logout Button -->
            <?php if (isset($_SESSION['admin'])): ?>
                <a href="../php/logout.php" class="register-button">Log out (Admin)</a>
            <?php elseif (isset($_SESSION['user'])): ?>
                <a href="../php/logout.php" class="register-button">Log out</a>
            <?php else: ?>
                <a href="../php/login.php" class="register-button">Log in</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="admin-header">
        <h1 id="admin-welcome">Welcome, Admin</h1>
        <h2 id="manage-events">Manage Events</h2>
    </div>

    <!-- Form for adding a new event -->
    <form action="../php/create_event.php" method="POST" class="create-event-form">
        <input type="text" name="name" placeholder="Event Name" class="form-input" required>
        <input type="date" name="date" class="form-input" required>
        <input type="text" name="location" placeholder="Location" class="form-input" required>
        <select name="category" class="form-input" required>
            <option value="" disabled selected>Select Category</option>
            <option value="corporate">Corporate Events</option>
            <option value="public">Public Events</option>
            <option value="personal">Personal Events</option>
        </select>
        <textarea name="description" placeholder="Event Description" class="form-input" required></textarea>
        <input type="number" name="max_attendees" placeholder="Max Attendees" class="form-input" min="1" required>
        <button type="submit" class="submit-button">Add Event</button>
    </form>

    <div class="admin-header">
        <h2 id="existing-events">Existing Events</h2>
    </div>
    <div class="admin-event-list">
        <?php foreach ($events as $event): ?>
            <div class="admin-event-card">
                <h3><?= htmlspecialchars($event['name']) ?></h3>
                <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
                <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
                <div class="event-forms-container">
                    <form action="../php/update_event.php" method="POST" class="update-event-form">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($event['id']) ?>">
                        <input type="text" name="name" value="<?= htmlspecialchars($event['name']) ?>" required class="event-name">
                        <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required class="event-date">
                        <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" required class="event-location">
                        <button type="submit" class="update-event-button">Update</button>
                    </form>
                    <form action="../php/delete_event.php" method="POST" class="delete-event-form">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($event['id']) ?>">
                        <button type="submit" class="delete-event-button">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <footer class="footer">
        <p>Plan your events with space!</p>
        <div class="footer-links">
            <a href="../php/contact.php">Contact Us</a>
        </div>
    </footer>
</body>
</html>

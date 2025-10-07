<?php
// Start session to manage user authentication
session_start();

include 'connect.php';

// Check if the 'event' is passed via GET
if (isset($_GET['event'])) {
    $eventId = $_GET['event'];

    // Fetch event details from the database
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = :eventId");
    $stmt->bindParam(':eventId', $eventId, PDO::PARAM_INT);
    $stmt->execute();
    $eventInfo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$eventInfo) {
        // If no event found, redirect or display an error message
        echo "Event not found.";
        exit();
    }
} else {
    // If no event is selected, redirect or display an error message
    echo "No event selected.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Page</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../reservations.js" defer></script>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
                <li><a href="../php/profile.php">Profile</a></li>
                <li><a href="../php/logout.php" class="logout-button">Logout</a></li>
            </ul>
        </nav>
        <h1>Reserve Your Event</h1>
    </header>
    <main class="main-content">
        <h2><?php echo htmlspecialchars($eventInfo['name']); ?></h2>
        <p><?php echo htmlspecialchars($eventInfo['description']); ?></p>

        <form action="../php/process_reservation.php" method="POST" class="reservation-form" id="reservation-form">
            <label for="attendees">Number of Attendees:</label>
            <input type="number" id="attendees" name="attendees" min="1" max="<?php echo $eventInfo['max_attendees']; ?>" required>

            <label for="special_requests">Special Requests:</label>
            <textarea id="special_requests" name="special_requests" rows="4"></textarea>
            <label for="event_date">Event Date:</label>
            <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($eventInfo['event_date']); ?>" readonly>

            <label for="event_time">Event Time:</label>
            <input type="time" id="event_time" name="event_time" value="<?php echo htmlspecialchars($eventInfo['event_time']); ?>" readonly>

            <input type="hidden" name="event" value="<?php echo $eventInfo['id']; ?>">
            <input type="hidden" name="event_name" value="<?php echo $eventInfo['name']; ?>">
            <input type="hidden" name="event_description" value="<?php echo $eventInfo['description']; ?>">

            <button type="submit" class="button" id="submit-button">Submit Reservation</button>
        </form>

    </main>
    <footer class="footer">
        <p>Plan your events with ease!</p>
    </footer>
</body>
</html>

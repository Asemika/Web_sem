<?php
/**
 * Start the session to access session variables.
 * This is necessary to verify if the user is logged in and retrieve user-related data.
 */
session_start();

/**
 * Check if the user is logged in.
 * If the user is not logged in, they are redirected to the home page (login page).
 * 
 * @throws header() Redirect to the home page if the user is not authenticated.
 */
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header('Location: ../php/index.php'); // Redirect to login page
    exit();
}

include 'connect.php';

/**
 * Retrieve the logged-in user's details from the session.
 * 
 * @var array $user The logged-in user's data from session.
 * @var string $username The user's username, sanitized for safe output.
 */
$user = $_SESSION['user'];
$username = htmlspecialchars($user['username']);

/**
 * Retrieve the count of events reserved by the logged-in user.
 * This query counts how many events the user has reserved in the system.
 * It also fetches the details of those reserved events, including name, date, time, and location.
 * 
 * @try
 * @throws PDOException If there is an issue with the database query execution.
 */
try {
    // Query to get the count of events the user has reserved.
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS event_count 
        FROM reservations 
        WHERE user_id = :user_id
    ");
    $stmt->execute(['user_id' => $user['id']]);
    $eventCount = $stmt->fetchColumn();

    // Query to fetch the details of the events the user has reserved.
    $stmt = $conn->prepare("
        SELECT r.id AS reservation_id, e.name, e.event_date, e.event_time, e.location 
        FROM reservations r
        JOIN events e ON r.event_name = e.name
        WHERE r.user_id = :user_id
    ");
    $stmt->execute(['user_id' => $user['id']]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    /**
     * Handle any errors during database queries.
     * The error message is displayed, and script execution stops.
     * 
     * @param PDOException $e The exception thrown during database interaction.
     */
    die("Error retrieving data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../new_styles.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="../php/index.php">Home</a></li>
                <li><a href="../php/events.php">Events</a></li>
                <li><a href="../php/contact.php">Contact</a></li>
                <li><a href="../php/profile.php">Profile</a></li>
            </ul>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="../php/logout.php" class="register-button">Log out</a>
            <?php else: ?>
                <a href="../php/login.php" class="register-button">Log in</a>
            <?php endif; ?>
        </nav>
        <h1>Profile</h1>
    </header>
    <main class="main-profile">
        <div class="profile-header">
            <div class="profile-photo">
                <?php 
                    // Get the image path from session or use default image if not set
                    $profilePhoto = $_SESSION['user']['profile_photo'] ?? 'profile-default.jpg';

                    // Build the path to the image
                    $imagePath = '../images/' . basename($profilePhoto);

                    // Check if the file exists and is readable
                    if (!is_readable($imagePath)) {
                        $imagePath = '../images/profile-default.jpg'; // Use default image if not found
                    }
                ?>
                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Profile Photo" class="profile-image">
            </div>

 
            <div class="profile-info">
                <p>Welcome, <strong><?php echo $username; ?></strong>!</p>
                <p>Email: <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
            </div>
        </div>


        <h2 id="your-events">Your Events</h2>
        <p id="you-reserved">You have reserved <strong><?php echo $eventCount; ?></strong> event(s):</p>


        <?php if ($eventCount > 0): ?>
            <div class="reservations-container">
                <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <h3 class="reservation-name"><?php echo htmlspecialchars($reservation['name']); ?></h3>
                        <p class="reservation-date-time">
                            <strong>Date:</strong> <?php echo htmlspecialchars($reservation['event_date']); ?>,
                            <strong>Time:</strong> <?php echo htmlspecialchars($reservation['event_time']); ?>
                        </p>
                        <p class="reservation-location"><strong>Location:</strong> <?php echo htmlspecialchars($reservation['location']); ?></p>

                     
                        <form action="delete_reservation.php" method="POST" style="display:inline;">
                            <input type="hidden" name="reservation_id" value="<?php echo $reservation['reservation_id']; ?>">
                            <button type="submit" class="button">Delete Reservation</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>You have not reserved any events yet.</p>
        <?php endif; ?>


        <h2>Update Your Information</h2>
        <form action="../php/update_profile.php" method="POST" class="rez" enctype="multipart/form-data">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="password">New Password (optional):</label>
            <input type="password" id="password" name="password">

            <label for="profile_photo">Profile Photo:</label>
            <input type="file" id="profile_photo" name="profile_photo" accept="image/*">

            <button type="submit">Update</button>
        </form>
    </main>
</body>
</html>

<?php
/**
 * This script handles the deletion of a user's reservation.
 *
 * It checks if the request is a POST request and that the user is logged in. If both conditions are met,
 * it verifies that the reservation belongs to the logged-in user. If the reservation is valid and owned by
 * the logged-in user, the reservation is deleted from the database.
 * After deletion, the user is redirected to their profile page with a success message.
 * If the reservation does not belong to the user or an error occurs, appropriate messages are displayed.
 */


session_start();

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
    // Retrieve user ID and reservation ID from the session and POST data
    $userId = $_SESSION['user']['id'];
    $reservationId = $_POST['reservation_id'];

    try {
        // Check if the reservation belongs to the current user
        $stmt = $conn->prepare("SELECT * FROM reservations WHERE id = :reservation_id AND user_id = :user_id");
        $stmt->execute(['reservation_id' => $reservationId, 'user_id' => $userId]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reservation) {
            $stmt = $conn->prepare("DELETE FROM reservations WHERE id = :reservation_id");
            $stmt->execute(['reservation_id' => $reservationId]);

            header("Location: profile.php?reservation_deleted=true");
            exit();
        } else {
            echo "Reservation not found or you do not have permission to delete it.";
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
} else {
    echo "Invalid request or user not logged in.";
    exit();
}
?>

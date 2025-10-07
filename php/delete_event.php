<?php
/**
 * This script handles the deletion of an event by an admin.
 *
 * It starts a session to ensure the user is logged in and has the 'admin' role. If the user is not an admin,
 * they will be redirected to the homepage. The script checks if an event ID is provided via POST request, 
 * validates it, and then deletes the corresponding event from the database.
 *
 * - If no event ID is provided, the user is redirected with an error message.
 * - If the event is successfully deleted, the user is redirected to the events page with a success message.
 * - If any database error occurs during deletion, it is logged and the user is redirected with an error message.
 */

session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../php/index.php'); 
    exit();
}

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    include 'connect.php'; 


    if (!isset($_POST['id']) || empty($_POST['id'])) {
        header("Location: events.php?error=missing_event_id");
        exit();
    }

    $eventId = $_POST['id'];

    try {
        // Prepare SQL query to delete the event from the database
        $stmt = $conn->prepare("DELETE FROM events WHERE id = :id");
        $stmt->execute(['id' => $eventId]);

     
        header("Location: events.php?success=event_deleted");
        exit();
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        header("Location: events.php?error=database_error");
        exit();
    }
}
?>

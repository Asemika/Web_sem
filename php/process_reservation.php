<?php
/**
 * Handles the reservation submission for logged-in users.
 * This script checks if the user is logged in, validates the form data, 
 * inserts the reservation into the database, and returns a JSON response.
 */


session_start();

include 'connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user']['id'])) {
    // If not logged in, return an error response
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in.'
    ]);
    exit();
}

// Check if the form data is present
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = $_POST['event'];  // Event ID (not used in query)
    $attendees = $_POST['attendees'];  
    $specialRequests = $_POST['special_requests'];  
    $eventName = $_POST['event_name'];  
    $eventDate = $_POST['event_date'];  
    $eventTime = $_POST['event_time'];  

    try {
        // Prepare SQL query to insert the reservation
        $stmt = $conn->prepare("INSERT INTO reservations 
            (event_name, user_id, reservation_date, reservation_time, attendees, special_requests) 
            VALUES (:eventName, :userId, :reservationDate, :reservationTime, :attendees, :specialRequests)");

        // Bind parameters to prevent SQL injection
        $stmt->bindParam(':eventName', $eventName, PDO::PARAM_STR);
        $stmt->bindParam(':userId', $_SESSION['user']['id'], PDO::PARAM_INT);
        $stmt->bindParam(':reservationDate', $eventDate, PDO::PARAM_STR);
        $stmt->bindParam(':reservationTime', $eventTime, PDO::PARAM_STR);
        $stmt->bindParam(':attendees', $attendees, PDO::PARAM_INT);
        $stmt->bindParam(':specialRequests', $specialRequests, PDO::PARAM_STR);

        // Execute the query
        $stmt->execute();

        // If reservation is successful, return success response with redirect URL
        echo json_encode([
            'success' => true,
            'message' => 'Reservation successfully submitted.',
            'redirectUrl' => '../php/profile.php' 
        ]);
    } catch (PDOException $e) {
        
        echo json_encode([
            'success' => false,
            'message' => 'Error processing reservation: ' . $e->getMessage()
        ]);
    }
} else {
    // If request method is not POST, return an error
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>

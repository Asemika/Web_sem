<?php

session_start(); 

/**
 * Verifies that the user is logged in and has the 'admin' role.
 * If the user is not an admin, redirects them to the home page.
 */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../php/index.php'); 
    exit();
}

/**
 * Processes the form submission when the request method is POST.
 * This script updates the event details in the database.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    include 'connect.php'; 

    /**
     * Verifies that the necessary fields are present in the POST data.
     * If any required field is missing, redirects to the events page with an error.
     */
    if (!isset($_POST['id'], $_POST['name'], $_POST['event_date'], $_POST['location'])) {
        header('Location: events.php?error=missing_data');
        exit();
    }

    // Sanitize and process the incoming data.
    $id = (int) $_POST['id']; 
    $name = trim($_POST['name']); 
    $date = $_POST['event_date']; 
    $location = trim($_POST['location']); 

    
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        header('Location: events.php?error=invalid_date');
        exit();
    }


    $formattedDate = date('Y-m-d', strtotime($date));

    try {
        /**
         * Prepares and executes a query to update the event details in the database.
         * If successful, redirects to the events page with a success message.
         */
        $stmt = $conn->prepare("UPDATE events SET name = :name, event_date = :event_date, location = :location WHERE id = :id");
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'event_date' => $formattedDate,
            'location' => $location
        ]);

      
        header("Location: events.php?success=event_updated");
        exit();
    } catch (PDOException $e) {
        
        header('Location: events.php?error=database_error');
        exit();
    }
}
?>

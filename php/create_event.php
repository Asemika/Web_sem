<?php
/**
 * This script handles the creation of a new event by an admin.
 *
 * It starts a session to check if the user is logged in and has the 'admin' role. If the user is not an admin,
 * they will be redirected to the home page. The script processes form submissions, validates input data, and 
 * inserts the event data into the database.
 *
 * - If any required fields are missing, the user is redirected back with an error message.
 * - If the date is not in the correct format, the user is redirected with an error message.
 * - If the event is successfully added, the user is redirected to the events page with a success message.
 * - If any errors occur during database interaction, the user is redirected with a database error message.
 */


session_start();

// Check if the user is logged in and is an admin, otherwise redirect to home page
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../php/index.php'); 
    exit();
}

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    include 'connect.php'; 

    if (!isset($_POST['name'], $_POST['date'], $_POST['location'], $_POST['category'], $_POST['description'], $_POST['max_attendees'])) {
        header('Location: events.php?error=missing_data');
        exit();
    }

    $name = trim($_POST['name']);
    $date = $_POST['date'];
    $location = trim($_POST['location']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $max_attendees = (int)$_POST['max_attendees'];

  
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        header('Location: events.php?error=invalid_date');
        exit();
    }

    try {
        // Prepare SQL query to insert the new event into the database
        $stmt = $conn->prepare("INSERT INTO events (name, event_date, location, category, description, max_attendees) 
            VALUES (:name, :event_date, :location, :category, :description, :max_attendees)");
        $stmt->execute([
            'name' => $name,
            'event_date' => $date,
            'location' => $location,
            'category' => $category,
            'description' => $description,
            'max_attendees' => $max_attendees
        ]);

    
        header("Location: events.php?success=true");
        exit();
    } catch (PDOException $e) {
        header('Location: events.php?error=database_error');
        exit();
    }
}
?>

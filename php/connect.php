<?php
/**
 * Database connection script using PDO.
 *
 * This script connects to a MySQL database using the PDO extension and provides error handling for any connection failures.
 * The connection settings such as the database server, username, password, and database name are defined here.
 *
 */
$servername = "localhost"; 
$username = "kakazass";    
$password = "webove aplikace"; 
$dbname = "kakazass";      

try {
    /**
     * Create a new PDO instance to connect to the MySQL database.
     * 
     * The PDO instance connects to the database using the provided server, database name, username, and password.
     * If the connection is successful, the error mode is set to exception for better error handling.
     */
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception for better error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    /**
     * If the connection fails, output the error message.
     * 
     * The PDOException is caught, and the error message is displayed.
     */
    die("Database connection failed: " . $e->getMessage());
}
?>

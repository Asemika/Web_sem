<?php
/**
 * Logs out the user by clearing the session and destroying the session data.
 * 
 * This script is responsible for ending the user's session by:
 * - Unsetting all session variables using `session_unset()`.
 * - Destroying the current session with `session_destroy()`.
 * Afterward, it redirects the user to the login page (`index.php`).
 */

session_start();

/**
 * Unset all session variables. This will effectively clear any session data.
 */
session_unset();

/**
 * Destroy the current session. This removes all session data.
 */
session_destroy();

/**
 * Redirect the user to the login page (index.php).
 */
header('Location: ../php/index.php'); // Redirecting to the login page

/**
 * Exit the script to prevent further code execution after the redirect.
 */
exit();
?>

<?php
session_start(); // Start the session

// Store the return URL in a variable
$redirect_url = isset($_SESSION['return_url']) ? $_SESSION['return_url'] : "index.php";

// Unset individual session variables
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect to the stored URL or a default page
header("Location: $redirect_url");
exit;
?>

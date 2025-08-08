<?php
// Start the session
session_start();

// Function to get the user ID from the session
function getUserIdFromSession() {
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    return null; // User ID not found in session
}

// Get the user ID from the session
$userId = getUserIdFromSession();

// Display the user ID
if ($userId !== null) {
    echo "User ID: $userId";
} else {
    echo "User ID not found in the session.";
}
?>

<?php
include 'db_connection.php';

// Check if the product ID is set in the POST request
if (isset($_POST['productId'])) {
    // Sanitize and validate the product ID
    $productId = mysqli_real_escape_string($conn, $_POST['productId']);

    // Check if the user is logged in
    session_start();
    if (!isset($_SESSION['user_id'])) {
        // If the user is not logged in, you might want to handle this case
        echo "User not logged in.";
        exit();
    }

    // Get user ID from the session
    $userId = $_SESSION['user_id'];

    // Remove the product from the cart_items table
    $remove_query = "DELETE FROM cart_items WHERE user_id = $userId AND product_id = $productId";
    $remove_result = mysqli_query($conn, $remove_query);

    if ($remove_result) {
        // Product removed successfully
        echo "Product removed from the cart.";
    } else {
        // Error removing product
        echo "Error removing product from the cart: " . mysqli_error($conn);
    }
} else {
    // Product ID not set in the POST request
    echo "Invalid request. Product ID not provided.";
}

// Close the database connection
mysqli_close($conn);
?>

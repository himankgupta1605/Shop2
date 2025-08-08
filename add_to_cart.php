<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include your database connection
include 'db_connection.php';

session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Show alert message
    echo "First Login or New user Signup, Then Order...";
    exit();
}

// Check if the 'productId' and 'user_id' parameters are set in the POST request
if (isset($_POST['productId']) && isset($_POST['user_id'])) {
    // Validate and sanitize the product ID and user ID
    $productId = mysqli_real_escape_string($conn, $_POST['productId']);
    $userId = mysqli_real_escape_string($conn, $_POST['user_id']);

    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check if the item already exists in the user's cart
    $checkQuery = "SELECT * FROM cart_items WHERE user_id = '$userId' AND product_id = '$productId'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        // The item already exists in the cart, update the quantity
        $updateQuery = "UPDATE cart_items SET quantity = quantity + $quantity WHERE user_id = '$userId' AND product_id = '$productId'";
        
        if (mysqli_query($conn, $updateQuery)) {
            echo "Quantity updated in the cart successfully.";
        } else {
            echo "Error updating quantity in the cart: " . mysqli_error($conn);
        }
    } else {
        // The item doesn't exist in the cart, insert a new row
        $insertQuery = "INSERT INTO cart_items (user_id, product_id, quantity) VALUES ('$userId', '$productId', '$quantity')";

        if (mysqli_query($conn, $insertQuery)) {
            echo "Product added to cart successfully.";
        } else {
            echo "Error adding product to cart: " . mysqli_error($conn);
        }
    }
} else {
    echo "Invalid request. Please provide both 'productId' and 'user_id'.";
}

// Close the database connection
mysqli_close($conn);
?>

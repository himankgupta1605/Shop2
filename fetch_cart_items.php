<?php
include 'db_connection.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page or handle as needed
    header("Location: login.php");
    exit();
}

// Get user ID from the session
$user_id = $_SESSION['user_id'];

// Fetch product IDs and quantities from the cart_items based on the user ID
$cart_items_query = "SELECT c.product_id, c.quantity, p.name, p.price, p.description, p.photos
                    FROM cart_items c
                    JOIN products p ON c.product_id = p.id
                    WHERE c.user_id = $user_id";

$cart_items_result = mysqli_query($conn, $cart_items_query);

if ($cart_items_result) {
    // Display cart items
    while ($cart_item = mysqli_fetch_assoc($cart_items_result)) {
        // Get the first image from the comma-separated list
        $images = explode(',', $cart_item['photos']);
        $first_image = reset($images);

        // Output HTML for cart item
        echo '<div class="cart-item">';
        echo '<img src="uploads/' . $first_image . '" alt="' . $cart_item['name'] . '" class="product-image">';
        echo '<div class="cart-item-details">';
        echo '<h3>' . $cart_item['name'] . '</h3>';
        echo '<p>Price: ₹' . number_format($cart_item['price'], 2) . '</p>';
        echo '<p>Description: ' . $cart_item['description'] . '</p>';
        echo '<p>Quantity: ' . $cart_item['quantity'] . '</p>';
        echo '<p>Total: ₹' . number_format($cart_item['price'] * $cart_item['quantity'], 2) . '</p>';
        echo '<button class="remove-from-cart-btn" onclick="removeFromCart(' . $cart_item['product_id'] . ')">Remove from Cart</button>';
        echo '</div>';
        echo '</div>';
    }

    // Calculate and display the total cost
    $totalCostQuery = "SELECT SUM(p.price * c.quantity) AS total_cost FROM cart_items c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
    $totalCostResult = mysqli_query($conn, $totalCostQuery);
    $totalCost = mysqli_fetch_assoc($totalCostResult)['total_cost'];

    // Check if $totalCost is not null before using number_format
    if ($totalCost !== null) {
        echo '<p>Total Cost: ₹' . number_format($totalCost, 2) . '</p>';
        echo '<button class="checkout-btn" onclick="redirectToBilling()">Checkout</button>';
    } else {
        echo '<p>Total Cost: ₹0.00</p>';

        
    }

} else {
    echo "Error fetching cart items: " . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>

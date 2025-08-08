<!-- fetch_product_details.php -->

<?php
include 'db_connection.php';

// Get the product ID from the query parameters
$productId = $_GET['id'];

// Query to fetch product details
$query = $conn->prepare("SELECT * FROM products WHERE id = ?");
$query->bind_param("i", $productId);
$query->execute();

// Check if the query was successful
if ($result = $query->get_result()) {
    // Fetch the product details as an associative array
    $productDetails = $result->fetch_assoc();

    // Output the product details as JSON
    header('Content-Type: application/json');
    echo json_encode($productDetails);
} else {
    // If the query fails, return an error message
    echo json_encode(['error' => 'Failed to fetch product details']);
}

// Close the database connection
$query->close();
$conn->close();
?>

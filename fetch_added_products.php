<?php
include 'db_connection.php';

// Query to fetch added products
$query = "SELECT * FROM products";
$result = $conn->query($query);

// Check if the query was successful
if ($result) {
    // Fetch the results as an associative array
    $addedProducts = $result->fetch_all(MYSQLI_ASSOC);

    // Output the added products as JSON
    header('Content-Type: application/json');
    echo json_encode($addedProducts);
} else {
    // If the query fails, return an error message
    echo json_encode(['error' => 'Failed to fetch added products']);
}

// Close the database connection
$conn->close();
?>

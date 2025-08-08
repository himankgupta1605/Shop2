<?php
include 'auth.php';
include 'db_connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode the JSON data from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Get the product ID from the decoded data
    $productId = $data['id'];

    // Perform the deletion in your database (replace with your actual database logic)
    // Example assuming you have a MySQL database connection (already included from db_connection.php)
    
    // Perform the deletion query (replace 'products' with your actual table name)
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete product']);
    }

    // Close the statement
    $stmt->close();
} else {
    // If the request method is not POST, respond with a method not allowed status
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}

// Close the database connection
$conn->close();
?>

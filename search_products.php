<?php
// search_products.php

// Include the database connection file
include 'db_connection.php';

// Check if the query parameter is set
if (isset($_GET['query'])) {
    // Sanitize the search query
    $searchQuery = mysqli_real_escape_string($conn, $_GET['query']);

    // Perform a search in the products table
    $searchResults = [];
    $searchQuery = '%' . $searchQuery . '%'; // Add wildcards for a partial match
    $searchQuery = mb_strtolower($searchQuery); // Convert to lowercase for case-insensitive search

    $searchQuery = mysqli_real_escape_string($conn, $searchQuery);
    $searchSql = "SELECT id, name, price, photos FROM products WHERE LOWER(name) LIKE ? ORDER BY RAND(), MOD(id, 2)";
    
    $searchStmt = $conn->prepare($searchSql);
    $searchStmt->bind_param("s", $searchQuery);
    $searchStmt->execute();
    $searchStmt->bind_result($id, $name, $price, $photos);

    while ($searchStmt->fetch()) {
        $searchResults[] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'photos' => $photos,
        ];
    }

    $searchStmt->close();

    // Return the search results as JSON
    header('Content-Type: application/json');
    echo json_encode($searchResults);
} else {
    // If the query parameter is not set, return an empty array
    echo json_encode([]);
}

// Close the database connection
$conn->close();
?>

<?php
include 'db_connection.php';

// Check if 'shop.php' is present in the URL
$query = "SELECT * FROM products ORDER BY RAND(), MOD(id, 2)"; // You can adjust the modulo value as needed

$result = mysqli_query($conn, $query);

if ($result) {
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($products);
} else {
    echo json_encode(['error' => 'Failed to fetch products']);
}

mysqli_close($conn);
?>

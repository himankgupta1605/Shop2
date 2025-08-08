<?php
// process_order.php

include 'db_connection.php';  // Assuming you have a database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $paymentMethod = $_POST['payment_method'];

    // Assuming $productId is set somewhere in your code
    $productId = 1;  // Replace with your actual product ID

    // Assuming you have a 'buy_now' table with columns 'name', 'address', 'contact', 'payment_method', and 'product_id'
    $insertOrderQuery = $conn->prepare("INSERT INTO buy_now (name, address, contact, payment_method, product_id) VALUES (?, ?, ?, ?, ?)");
    $insertOrderQuery->bind_param("ssssi", $name, $address, $contact, $paymentMethod, $productId);

    if ($insertOrderQuery->execute()) {
        echo "Order placed successfully!";
    } else {
        echo "Error placing order: " . $conn->error;
    }

    // Close the prepared statement
    $insertOrderQuery->close();

    // Close the database connection
    $conn->close();
} else {
    // Redirect or handle the case when the form is not submitted properly
    echo "Invalid request.";
}
?>

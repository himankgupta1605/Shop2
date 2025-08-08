<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_order'])) {
    $orderId = mysqli_real_escape_string($conn, $_POST['order_id']);

    // Add your cancellation logic here
    $updateQuery = "UPDATE user_details SET status = 'cancelled' WHERE id = '$orderId'";
    $result = mysqli_query($conn, $updateQuery);

    if ($result) {
        echo "Order cancelled successfully.";
    } else {
        echo "Error cancelling order: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connection.php';
include 'header.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page or handle the case where the user is not logged in
    header('Location: login.php');
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Fetch orders for the logged-in user
$query = "SELECT * FROM user_details WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        .order-container {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
        }

        .order-details {
            margin-bottom: 10px;
        }

        .order-details img {
            max-width: 100px;
            max-height: 100px;
            margin-right: 10px;
        }

        .cancel-button {
            background-color: #ff4d4d;
            color: #fff;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-button:hover {
            background-color: #cc0000;
        }

        .cancelled-text {
            color: #666;
            font-style: italic;
        }

        .cancellation-note {
            color: #999;
            font-style: italic;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <p class="cancellation-note">Orders can be cancelled only before one day of placement.</p>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="order-container">';
                echo '<div class="order-details">';

                // Fetch product details, including photos, based on product ID
                $productId = $row['product_id'];
                $productQuery = "SELECT * FROM products WHERE id = $productId";
                $productResult = mysqli_query($conn, $productQuery);

                if ($productResult && mysqli_num_rows($productResult) > 0) {
                    $productData = mysqli_fetch_assoc($productResult);

                    // Assuming 'photos' is the column name for multiple photos
                    $photos = explode(',', $productData['photos']);
                    $firstImage = $photos[0];

                    echo '<img src="uploads/' . $firstImage . '" alt="Product Image">';
                }

                echo '<p><strong>Product Name:</strong> ' . $row['product_name'] . '</p>';
                echo '<p><strong>Order Date:</strong> ' . $row['order_date'] . '</p>';
                echo '</div>';

                $orderDate = strtotime($row['order_date']);
                $currentDate = strtotime(date('Y-m-d H:i:s'));
                $difference = $currentDate - $orderDate;
                $oneDayInSeconds = 24 * 60 * 60;

                if ($difference <= $oneDayInSeconds && $row['status'] !== 'cancelled') {
                    echo '<form action="cancel_order.php" method="post" onsubmit="return confirm(\'Are you sure you want to cancel the order?\');">';
                    echo '<input type="hidden" name="order_id" value="' . $row['id'] . '">';
                    echo '<button type="submit" name="cancel_order" class="cancel-button">Cancel Order</button>';
                    echo '</form>';
                } else {
                    if ($row['status'] === 'cancelled') {
                        echo '<p class="cancelled-text">Your order has been cancelled.</p>';
                    } else {
                        echo '<p class="cancelled-text">Order cannot be canceled after one day of placement.</p>';
                    }
                }

                echo '</div>';
            }
        } else {
            echo '<p>No orders found.</p>';
        }

        mysqli_free_result($result);
        mysqli_close($conn);
        ?>
    </div>

</body>

</html>

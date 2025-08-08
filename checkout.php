<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page or handle as needed
    header("Location: login.php");
    exit();
}

// Get user ID from the session
$user_id = $_SESSION['user_id'];

// Fetch saved address if available
$getSavedAddressQuery = "SELECT * FROM addresses WHERE user_id = $user_id";
$savedAddressResult = mysqli_query($conn, $getSavedAddressQuery);
$savedAddress = mysqli_fetch_assoc($savedAddressResult);

// Initialize variables for form fields
$name = '';
$address = '';
$contact = '';

// Use saved address if available
if ($savedAddress) {
    $name = $savedAddress['username'];
    $address = $savedAddress['address'];
    $contact = $savedAddress['contact'];
}

// Fetch product ids, quantities, and details from cart_items
$cartQuery = "SELECT ci.product_id, ci.quantity, p.name as product_name, p.price
              FROM cart_items ci
              JOIN products p ON ci.product_id = p.id
              WHERE ci.user_id = $user_id";

$cartResult = mysqli_query($conn, $cartQuery);

// Initialize totalAmount to 0
$totalAmount = 0;

if ($cartResult) {
    $cartItems = mysqli_fetch_all($cartResult, MYSQLI_ASSOC);

    // Calculate total amount and tax
    $taxRate = 0.12; // 12%

    foreach ($cartItems as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }

    $taxAmount = $totalAmount * $taxRate;
    $totalAmountWithTax = $totalAmount + $taxAmount;
} else {
    echo "Error fetching cart items: " . mysqli_error($conn);
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize user input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    $saveAddress = isset($_POST['save_address']) ? 1 : 0;

    // Save address if the checkbox is checked
    if ($saveAddress) {
        $saveAddressQuery = "INSERT INTO addresses (user_id, username, contact, address) VALUES ($user_id, '$name', '$contact', '$address')";
        mysqli_query($conn, $saveAddressQuery);
    }

    // Get the saved address if it exists
    $getSavedAddressQuery = "SELECT * FROM addresses WHERE user_id = $user_id AND username = '$name' AND contact = '$contact'";
    $savedAddressResult = mysqli_query($conn, $getSavedAddressQuery);
    $savedAddress = mysqli_fetch_assoc($savedAddressResult);

    // Use the saved address if available
    if ($savedAddress) {
        $address = $savedAddress['address'];
    }

    // Get the current date and time
    $orderDate = date("Y-m-d");
    $orderTime = date("H:i:s");

    // Set the status as success
    $status = "success";

    // Insert user details along with product details into user_details table
    $insertUserDetailsQuery = "INSERT INTO user_details (user_id, name, address, contact, total_amount, tax_amount, total_amount_with_tax, order_date, time, status";

    foreach ($cartItems as $item) {
        $insertUserDetailsQuery .= ", product_id, product_name, quantity";
    }

    $insertUserDetailsQuery .= ") VALUES ($user_id, '$name', '$address', '$contact', $totalAmount, $taxAmount, $totalAmountWithTax, '$orderDate', '$orderTime', '$status'";

    foreach ($cartItems as $item) {
        $insertUserDetailsQuery .= ", {$item['product_id']}, '{$item['product_name']}', {$item['quantity']}";
    }

    $insertUserDetailsQuery .= ")";

    $result = mysqli_query($conn, $insertUserDetailsQuery);

    if (!$result) {
        echo "Error inserting user details: " . mysqli_error($conn);
    } else {
        // Redirect or perform other actions as needed
        header("Location: thank_you.php");
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #ECF0F1;
        }
        label[for="save_address"] {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    #save_address {
        margin-left: 5px; /* Add a small margin to separate the text and checkbox */
        transform: scale(0.8); /* Scale down the size of the checkbox */
    }

        form {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f20505;
        }

        .total-section {
            margin-top: 20px;
        }

        input[type="submit"] {
            background-color: #4caf50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .checkbox-label {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    .save-address-label {
        text-align: center;
        font-size: 14px;
        margin-bottom: 15px;
    }

    #save_address {
        margin-left: 5px;
        transform: scale(0.8);
        margin-left: auto;
        margin-right: 0;
    }
    </style>
</head>

<body>
    <!-- Header, main, and footer sections as before -->

    <form method="post" action="billing.php">
        <h2>Enter Your Details</h2>
        <label for="name">Name:*️</label>
<input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br>

<label for="address">Address:*️</label>
<textarea id="address" name="address" rows="4" required><?php echo htmlspecialchars($address); ?></textarea><br>

<label for="contact">Contact:*️</label>
<input type="number" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>" required><br>

        <!-- Add the following HTML for the saved addresses section -->
<!-- Modify the checkbox and label -->
<label for="save_address" class="save-address-label">
    <input type="checkbox" id="save_address" name="save_address">
    Save Address
</label>


        <h2>Your Bill</h2>
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through actual data and display each item in the bill
                foreach ($cartItems as $item) {
                    echo '<tr>';
                    echo '<td>' . $item['product_name'] . '</td>';
                    echo '<td>₹' . number_format($item['price'], 2) . '</td>';
                    echo '<td>' . $item['quantity'] . '</td>';
                    echo '<td>₹' . number_format($item['price'] * $item['quantity'], 2) . '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <div class="total-section">
            <p>Total Amount: ₹<?php echo number_format($totalAmount, 2); ?></p>
            <p>Tax (12%): ₹<?php echo number_format($taxAmount, 2); ?></p>
            <p>Total Amount with Tax: ₹<?php echo number_format($totalAmountWithTax, 2); ?></p>
        </div>

        <input type="submit" value="Place Order (Cash on Delivery)">
    </form>

    <!-- Footer section as before -->

</body>

</html>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db_connection.php';

session_start();

// Function to sanitize input data
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process order when the form is submitted

    if (isset($_GET['id'])) {
        $productId = mysqli_real_escape_string($conn, $_GET['id']);

        // Fetch product details from the database
        $productQuery = $conn->prepare("SELECT id, name, price, description, photos FROM products WHERE id = ?");
        $productQuery->bind_param("i", $productId);
        $productQuery->execute();
        $productQuery->bind_result($id, $name, $price, $description, $photos);

        if ($productQuery->fetch()) {
            // Product found, calculate total with tax
            $taxRate = 0.12;
            $tax = $price * $taxRate;
            $total = $price + $tax;
           $productQuery->close();
            // Retrieve user input from the form
            $userName = sanitize_input($_POST['name']);
            $userAddress = sanitize_input($_POST['address']);
            $userContact = sanitize_input($_POST['contact']);
            $paymentMethod = sanitize_input($_POST['payment_method']);

            // Ensure quantity is set and is an integer
            $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

            // Insert order details into the 'buy_now' table
            $insertOrderQuery = $conn->prepare("INSERT INTO buy_now (name, address, contact, payment_method, product_id, quantity, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insertOrderQuery->bind_param("ssssidi", $userName, $userAddress, $userContact, $paymentMethod, $productId, $quantity, $total);

            if ($insertOrderQuery->execute()) {
                header("Location: thank_you.php");
                exit();
            } else {
                echo "Error placing order: " . $conn->error;
            }

            // Close the prepared statement
            $insertOrderQuery->close();
        } else {
            // Product not found
            echo "Product not found.";
        }

    } else {
        // 'id' parameter not set in the URL
        echo "Invalid product ID.";
    }

    // Close the database connection
    $conn->close();
} else {
    // Display the order form when the page is initially loaded

    if (isset($_GET['id'])) {
        $productId = mysqli_real_escape_string($conn, $_GET['id']);

        // Fetch product details from the database
        $productQuery = $conn->prepare("SELECT id, name, price, description, photos FROM products WHERE id = ?");
        $productQuery->bind_param("i", $productId);
        $productQuery->execute();
        $productQuery->bind_result($id, $name, $price, $description, $photos);

        if ($productQuery->fetch()) {
            // Product found, calculate total with tax
            $taxRate = 0.12;
            $tax = $price * $taxRate;
            $total = $price + $tax;
?>

            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Buy Now - <?php echo $name; ?></title>
                <style>
                    body {
                        font-family: 'Arial', sans-serif;
                        background-color: #f9f9f9;
                        color: #333;
                        margin: 0;
                        padding: 0;
                    }

                    header {
                        background-color: #333;
                        color: #fff;
                        text-align: center;
                        padding: 10px 0;
                    }

                    main {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        
                    }

                    .bill-container {
                        width: 400px;
                        padding: 20px;
                        background-color: #fff;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        border-radius: 10px;
                    }

                    .bill-header {
                        text-align: center;
                        font-size: 24px;
                        margin-bottom: 20px;
                    }

                    .product-details {
                        margin-bottom: 10px;
                    }

                    .total {
                        font-size: 18px;
                        font-weight: bold;
                        margin-top: 20px;
                    }

                    /* Form styling */
                    form {
                        display: flex;
                        flex-direction: column;
                    }

                    label {
                        margin-bottom: 8px;
                        font-weight: bold;
                    }

                    input {
                        padding: 8px;
                        margin-bottom: 12px;
                        box-sizing: border-box;
                    }

                    textarea {
                        padding: 8px;
                        margin-bottom: 12px;
                        width: 100%;
                        box-sizing: border-box;
                    }

                    input[type="radio"] {
                        margin-right: 5px;
                    }

                    input[type="submit"] {
                        background-color: #4caf50;
                        color: #fff;
                        padding: 10px;
                        border: none;
                        border-radius: 5px;
                        cursor: pointer;
                        font-size: 16px;
                        transition: background-color 0.3s;
                    }

                    input[type="submit"]:hover {
                        background-color: #45a049;
                    }
                </style>
            </head>

            <body>
                <header>
                    <h1>Buy Now - <?php echo $name; ?></h1>
                    <p style="text-align: center; color: #ff4d4d; font-weight: bold;">Quantity will be considered as 1, For buying more than 1 use "Add to cart" option</p>
                </header>

                <main>
                    <div class="bill-container">
                        <div class="bill-header">Order Summary</div>

                        <img src="uploads/<?php echo $photos; ?>" alt="<?php echo $name; ?>" style="max-width: 100%; height: auto; margin-bottom: 10px; width: 80px; ">

                        <div class="product-details">
                            <p><strong>Product:</strong> <?php echo $name; ?></p>
                            <p><strong>Description:</strong> <?php echo $description; ?></p>
                            <p><strong>Price:</strong> ₹<?php echo number_format($price, 2); ?></p>
                            <p><strong>Tax (12%):</strong> ₹<?php echo number_format($tax, 2); ?></p>
                        </div>
                        <div class="total">
                            <p><strong>Total:</strong> ₹<?php echo number_format($total, 2); ?></p>
                        </div>

                        <!-- User details form -->
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $productId; ?>" method="post">
                            <label for="name">Name:</label>
                            <input type="text" id="name" name="name" required>

                            <label for="address">Address:</label>
                            <textarea id="address" name="address" rows="4" required></textarea>

                            <label for="contact">Contact:</label>
                            <input type="text" id="contact" name="contact" required>

                            <p><strong>Payment Method:</strong></p>
                            <label>
                                <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                                Cash on Delivery
                            </label>

                            <input type="submit" value="Place Order">
                        </form>
                    </div>
                </main>
            </body>

            </html>

<?php
        } else {
            // Product not found
            echo "Product not found.";
        }

        // Close the product query
        $productQuery->close();
    } else {
        // 'id' parameter not set in the URL
        echo "Invalid product ID.";
    }
}
?>

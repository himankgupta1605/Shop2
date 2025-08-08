<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db_connection.php';

session_start();

if (strpos($_SERVER['REQUEST_URI'], 'mobile_product_details.php') !== false) {
    $_SESSION['return_url'] = $_SERVER['REQUEST_URI'];
}

// Function to get the user ID from the session
function getUserIdFromSession()
{
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    return null; // User ID not found in session
}

// Get the user ID from the session
// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Validate and sanitize the product ID
    $productId = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch product details from the database
    $productQuery = $conn->prepare("SELECT id, name, price, description, photos FROM products WHERE id = ?");
    $productQuery->bind_param("i", $productId);
    $productQuery->execute();
    $productQuery->bind_result($id, $name, $price, $description, $photos);

    if ($productQuery->fetch()) {
        // Product found, display details
        $product = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'images' => ($photos !== null) ? explode(',', $photos) : [], // Check for null before using explode
            'description' => $description,
        ];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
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
            justify-content: space-between;
            padding: 20px;
        }

        .text-part {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-left: 20px;
        }

        h2 {
            color: #ed0909;
        }

        .original-price {
            font-size: 24px;
            position: relative;
            display: inline-block;
            text-decoration: line-through;
        }

        .original-price::after {
            content: "Sale";
            position: absolute;
            top: 50%;
            right: 0;
            transform: translate(100%, -50%);
            background-color: #ed0909;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 5px;
            font-size: 14px;
        }

        .discount-tag {
            background-color: #ed0909;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 5px;
            font-size: 14px;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: -80px;
        }

        .discounted-price {
            font-size: 32px;
            font-weight: bold;
            color: #4caf50;
            margin-top: 10px;
        }

        .product-description {
            margin-bottom: 20px;
        }

        #quantity {
            width: 50px;
            padding: 5px;
            margin-bottom: 10px;
        }

        #add-to-cart-btn {
            background-color: #4caf50;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .buttons-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .button {
            background-color: #ed0909;
            color: #fff;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin: 5px;
        }
        .button2 {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        text-align: center;
        text-decoration: none;
        background-color: #ed0909;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
        position: fixed;
        top: 0px;
        right: 0px;
    }

    .button2:hover {
        background-color: #45a049;
    }
        .product-image {
            margin-bottom: 10px;
        }

        .product-image img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 20px;
        }

        .delivery-details {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
        }

        .delivery-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        #pincode-input {
            padding: 8px;
            margin-bottom: 10px;
        }

        #check-availability-btn {
            background-color: #3498db;
            color: #fff;
            padding: 8px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #delivery-date {
            margin-top: 10px;
            font-style: italic;
            color: #555;
        }

        .footer {
            text-align: center;
            background-color: #333;
            color: #fff;
            padding: 10px 0;
        }

        .features-container {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .feature {
            text-align: center;
        }

        .feature-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }
        #buy-now-btn {
        background-color: #ed0909;
        color: #fff;
        padding: 10px 20px;
        font-size: 16px;
        text-align: center;
        text-decoration: none;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    <header>
        <h1><?php echo $product['name']; ?></h1>
    </header>

    <main>
        <div class="product-image">
    <?php foreach ($product['images'] as $image) : ?>
        <a href="uploads/<?php echo $image; ?>" title="<?php echo $product['name']; ?>">
            <img src="uploads/<?php echo $image; ?>" alt="<?php echo $product['name']; ?>">
        </a>
    <?php endforeach; ?>
</div>

        <div class="text-part">
            <h2><?php echo $product['name']; ?></h2>

            <!-- Display the original price with a discount tag -->
            <p class="original-price">
                ₹<?php echo number_format($product['price'], 2); ?>
                <span class="discount-tag">20% OFF</span>
            </p>

            <!-- Display the discounted price -->
            <p class="discounted-price">
                ₹<?php
                    // Calculate the discounted price (80% of the original price)
                    $discountedPrice = $product['price'] * 0.8;
                    echo number_format($discountedPrice, 2);
                ?>
            </p>

            <div class="product-description">
                <p><?php echo $product['description']; ?></p>
                <!-- Add to Cart Button -->
            </div>

            <input type="number" id="quantity" name="quantity" value="1" min="1">
            <button id="add-to-cart-btn">Add to cart</button>
            <button id="buy-now-btn">Buy Now</button>
        </div>
    </main>

<div class="features-container">
        <div class="feature">
            <i class="feature-icon">🚚</i>
            <p>Free Delivery</p>
        </div>
        <div class="feature">
            <i class="feature-icon">💸</i>
            <p>Cash on Delivery</p>
        </div>
        <div class="feature">
            <i class="feature-icon">🔄</i>
            <p>7 Days Money Back Guarantee</p>
        </div>
    </div>
    
    <div class="delivery-details">
        <i class="delivery-icon">🚚</i>
        <input type="text" id="pincode-input" placeholder="Enter Pincode">
        <button id="check-availability-btn" onclick="checkAvailability()">Check Availability</button>
        <div id="delivery-date"></div>
    </div>

    <div class="buttons-container">
        <a href="index.php" class="button">Home</a>

        <?php
            // Check if the user is logged in
            if (isset($_SESSION['user_id'])) {
                // User is logged in, show the Logout button
                echo '<a href="cart.php" class="button2">View Cart</a>';
                echo '<a href="my_orders.php" class="button">My Orders</a>';
                echo '<a href="logout.php" class="button">Logout</a>';
            } else {
                // User is not logged in, show the Login button
                echo '<a href="login.php" class="button2">Login/Signup</a>';
            }
        ?>
    </div>



    <footer class="footer">
        &copy; 2023 Himankgupta.in. All rights reserved.
    </footer>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <script>
        function addToCart(productId, userId, quantity) {
            console.log('Add to Cart function called for product ID:', productId, 'and user ID:', userId, 'with quantity:', quantity);

            // Use fetch to send a request to add_to_cart.php
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'productId=' + encodeURIComponent(productId) + '&user_id=' + encodeURIComponent(userId) + '&quantity=' + encodeURIComponent(quantity),
            })
            .then(response => {
                if (response.ok) {
                    return response.text();
                } else {
                    throw new Error('Failed to add product to cart. HTTP Status: ' + response.status);
                }
            })
            .then(responseText => {
                alert(responseText);
            })
            .catch(error => {
                console.error(error);
            });
        }

        function checkAvailability() {
            // Get the pincode value
            var pincode = document.getElementById('pincode-input').value;

            // Check if the pincode is entered
            if (pincode.trim() === '') {
                alert('Please enter a valid pincode.');
                return;
            }

            // Calculate the estimated delivery date (8 days from the current date)
            var currentDate = new Date();
            var deliveryDate = new Date();
            deliveryDate.setDate(currentDate.getDate() + 8);

            // Display the estimated delivery date
            document.getElementById('delivery-date').innerHTML = 'Estimated Delivery Date: ' + deliveryDate.toDateString();
        }
    

        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Magnific Popup for the images
            $('.product-image a').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                },
                image: {
                    cursor: 'mfp-zoom-out-cur',
                    titleSrc: 'title',
                },
                zoom: {
                    enabled: true,
                    duration: 300, // duration of the effect, in milliseconds
                    easing: 'ease-in-out', // CSS transition easing function
                },
            });
        });

        document.getElementById('add-to-cart-btn').addEventListener('click', function () {
            console.log('Add to Cart button clicked.');
            const productId = <?php echo $product['id']; ?>;
            const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
            const quantity = document.getElementById('quantity').value;
            addToCart(productId, userId, quantity);
        });

        // New event listener for Buy Now button
    document.getElementById('buy-now-btn').addEventListener('click', function () {
        console.log('Buy Now button clicked.');
        const productId = <?php echo $product['id']; ?>;
        window.location.href = 'buy_now.php?id=' + productId;
    });

    </script>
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

// Close the database connection
$conn->close();
?>

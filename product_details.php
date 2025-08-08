<?php
ini_set('display_errors', 1);
ini_set('memory_limit', '4G');
// Set to a value that works for your script

error_reporting(E_ALL);
include 'db_connection.php';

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

        <?php
        include 'header.php';
        ?>

        <title><?php echo $product['name']; ?> - Product Details</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/css/lightbox.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
        <style>
            html,
            body {
                height: 100%;
                margin: 0;
                font-family: 'Arial', sans-serif;
                background-color: #f9f9f9;
                color: #333;
            }

            header {
                color: #fff;
                padding: 10px;
                text-align: center;
            }

            nav ul {
                list-style-type: none;
                margin: 0;
                padding: 0;
                color: #fff;
            }

            nav ul li {
                color: #fff;
                display: inline;
                margin-right: 10px;
            }

            nav a {
                color: #fff;
                text-decoration: none;
                font-weight: bold;
            }

            .main-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                padding: 20px;
            }

            .product-info {
                width: 45%;
            }

            .product-description {
                width: 100%;
            }

            .swiper-container {
                width: 45%;
                margin-right: 30px;
            }

            .swiper-wrapper {
                display: flex;
                align-items: center;
                height: 100%;
            }

            .swiper-button-next,
            .swiper-button-prev {
                color: #ed0909;
                font-size: 24px;
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                z-index: 10;
            }

            .swiper-button-next {
                right: 10px;
            }

            .swiper-button-prev {
                left: 10px;
            }

            .swiper-slide {
                flex: 0 0 auto;
                width: 100%;
                text-align: center;
                font-size: 18px;
                background: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            .swiper-slide img {
                max-width: 100%;
                max-height: 300px;
                border-radius: 10px;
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

            .original-price {
                font-size: 24px;
                position: relative;
                display: inline-block;
                text-decoration: line-through;
            }

            .original-price::after {
                content: "";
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
                content: "Sale";
            }

            .discount-tag {
                background-color: #ed0909;
                color: #fff;
                padding: 2px 6px;
                border-radius: 3px;
                margin-left: 5px;
                font-size: 14px;
            }

            .discounted-price {
                font-size: 32px;
                font-weight: bold;
                color: #4caf50;
                margin-top: 10px;
            }

            .pincode-section {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-top: 20px;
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

            #delivery-details {
                display: flex;
                align-items: center;
                margin-top: 10px;
                color: #555;
            }

            #truck-icon {
                margin-right: 5px;
                font-size: 20px;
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

        <main class="main-container">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php foreach ($product['images'] as $image) : ?>
                        <div class="swiper-slide">
                            <a data-lightbox="product-gallery" data-title="<?php echo $product['name']; ?>">
                                <img src="uploads/<?php echo $image; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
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
                <div style="white-space: pre-line;"><?php echo $product['description']; ?></div>

                    <!-- Add to Cart Button -->
                    <input type="number" id="quantity" name="quantity" value="1" min="1">
                    <button id="add-to-cart-btn">Add to cart</button>
                    <button id="buy-now-btn">Buy Now</button>
                </div>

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

                <!-- Pincode Section -->
                <div class="pincode-section">
                    <input type="text" id="pincode-input" placeholder="Enter Pincode">
                    <button id="check-availability-btn" onclick="checkAvailability()">Check Availability</button>
                    <div id="delivery-details">
                        <span id="truck-icon">&#128666;</span>
                        <div id="delivery-date"></div>
                    </div>
                </div>
            </div>
        </main>

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/js/lightbox.min.js"></script>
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
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize Swiper
                var swiper = new Swiper('.swiper-container', {
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    spaceBetween: 2000,
                    noSwiping: true,
                    noSwipingClass: 'swiper-no-swiping',
                });

                lightbox.option({
                    'resizeDuration': 200,
                    'wrapAround': true
                });
            });

                // Add event listener for the Add to Cart button
                document.getElementById('add-to-cart-btn').addEventListener('click', function () {
                    console.log('Add to Cart button clicked.');
                    const productId = <?php echo $product['id']; ?>;
                    const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
                    const quantity = document.getElementById('quantity').value;
                    addToCart(productId, userId, quantity);
                });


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
            
                // New event listener for Buy Now button
    document.getElementById('buy-now-btn').addEventListener('click', function () {
        console.log('Buy Now button clicked.');
        const productId = <?php echo $product['id']; ?>;
        window.location.href = 'buy_now.php?id=' + productId;
    });
        </script>

        <?php
        include 'footer.php';
        ?>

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

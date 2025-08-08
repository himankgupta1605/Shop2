<?php

include 'header.php';

?>
<head>
<title>Cart</title>
</head>

<style>
.remove-from-cart-btn {
    background-color: #ff5555; /* Red color for the button */
    color: #fff; /* White text color */
    padding: 8px 12px; /* Adjust padding as needed */
    border: none;
    border-radius: 4px; /* Rounded corners */
    cursor: pointer;
    transition: background-color 0.3s ease; /* Smooth transition on hover */
}

.remove-from-cart-btn:hover {
    background-color: #ff0000; /* Darker red on hover */
}
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }



    main {
        padding: 20px;
    }

    #cart-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .cart-item {
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 15px;
        overflow: hidden;
    }

    .cart-item img {
        max-width: 100px;
        max-height: 100px;
        margin-right: 10px;
        float: left;
    }

    .cart-item-details {
        float: left;
    }

    .cart-item-details h3 {
        margin: 0;
        color: #333;
    }

    .cart-item-details p {
        color: #555;
        margin: 5px 0;
    }
    .checkout-btn {
    background-color: #4caf50; /* Green */
    color: white;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 20px;
    border: none;
}

.checkout-btn:hover {
    background-color: #45a049; /* Dark green on hover */
}

    footer {
        background-color: #333;
        color: #fff;
        padding: 10px;
        text-align: center;
        bottom: 0;
        width: 100%;
    }
</style>

<script>
function removeFromCart(productId) {
    // Use fetch to send a request to remove_from_cart.php
    fetch('remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'productId=' + encodeURIComponent(productId),
    })
    .then(response => {
        if (response.ok) {
            // If the removal is successful, refresh the page or update the cart content
            location.reload();
        } else {
            throw new Error('Failed to remove product from cart. HTTP Status: ' + response.status);
        }
    })
    .catch(error => {
        console.error(error);
    });
}

function redirectToBilling() {
window.location.href = "billing.php"
}

</script>



<main>
    <div id="cart-container"></div>
</main>



<?php

include 'footer.php';

?>


<script>
    // Use AJAX to fetch and display cart items
    document.addEventListener('DOMContentLoaded', function () {
        fetchCartItems();

        function fetchCartItems() {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        var cartContainer = document.getElementById('cart-container');
                        cartContainer.innerHTML = xhr.responseText;
                    } else {
                        console.error('Error fetching cart items:', xhr.statusText);
                    }
                }
            };

            xhr.open('GET', 'fetch_cart_items.php', true);
            xhr.send();
        }

    });
</script>





document.addEventListener('DOMContentLoaded', function () {
    fetchAndDisplayCart(); // Ensure cart items are displayed on page load

    function fetchAndDisplayCart() {
        // Fetch the cart data from the server
        fetch('fetch_cart.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch cart items. HTTP Status: ' + response.status);
                }
                return response.json();
            })
            .then(cartData => {
                // Display the cart items on the page
                displayCartItems(cartData.cartItems);

                // Update cart count
                updateCartCount(cartData.cartCount);
            })
            .catch(error => {
                console.error('Error fetching cart items:', error.message);
            });
    }

    function displayCartItems(cartItems) {
        const cartContainer = document.getElementById('cart-container');

        // Clear existing cart items
        cartContainer.innerHTML = '';

        let totalAmount = 0;

        // Display each item in the cart
        cartItems.forEach(cartItem => {
            const cartItemDiv = document.createElement('div');
            cartItemDiv.className = 'cart-item';

            // Updated HTML structure with improved styling
            cartItemDiv.innerHTML = `
                <div class="product-details">
                    <img class="product-image" src="uploads/${cartItem.productImage}" alt="${cartItem.productName}">
                    <div class="product-info">
                        <p class="product-name">${cartItem.productName}</p>
                        <p class="product-price">₹${parseFloat(cartItem.productPrice).toFixed(2)}</p>
                    </div>
                </div>
                <p class="quantity">Quantity: ${cartItem.quantity}</p>
                <button class="remove-from-cart" data-productid="${cartItem.productId}">Remove</button>
            `;

            totalAmount += parseFloat(cartItem.productPrice) * parseInt(cartItem.quantity);

            cartContainer.appendChild(cartItemDiv);
        });

        // Display total amount
        const totalAmountContainer = document.getElementById('total-amount');
        totalAmountContainer.textContent = `₹${totalAmount.toFixed(2)}`;

        // Add event listener to "Remove" buttons
        cartContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-from-cart')) {
                const productId = event.target.dataset.productid;
                removeFromCartOnServer(productId);
                // Optionally, you can update the display immediately without making another fetch
                event.target.closest('.cart-item').remove();
                // Update total amount after removal
                totalAmount -= parseFloat(event.target.closest('.cart-item').querySelector('.product-price').textContent.slice(1)) *
                    parseInt(event.target.closest('.cart-item').querySelector('.quantity').textContent.slice(9));
                totalAmountContainer.textContent = `₹${totalAmount.toFixed(2)}`;
                // Update cart count after removal
                updateCartCount(cartItems.length - 1);
            }
        });
    }

    const checkoutButton = document.getElementById('checkout-button');
    checkoutButton.addEventListener('click', function () {
        // Redirect to the billing page
        window.location.href = 'billing.php'; // Replace 'billing.html' with your actual billing page URL
    });

    function removeFromCartOnServer(productId) {
        // Send a request to the server to remove the item from the cart
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                productId: productId,
            }),
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to remove item from cart. HTTP Status: ' + response.status);
                }
            })
            .catch(error => {
                console.error('Error removing item from cart:', error.message);
            });
    }

    function updateCartCount(count) {
        const cartCountElement = document.getElementById('cart-count');
        cartCountElement.textContent = count.toString();
    }
});

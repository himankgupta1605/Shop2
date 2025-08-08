// common.js

// Function to display products on the page
function displayProducts(products) {
    const productsContainer = document.getElementById('products-container');

    // Clear existing products
    productsContainer.innerHTML = '';

    products.forEach(product => {
        // Check if product.photos is a string before attempting to split
        const photosArray = typeof product.photos === 'string' ? product.photos.split(',') : [];

        // Use the first photo or a placeholder if there are no photos
        const firstPhoto = photosArray.length > 0 ? photosArray[0].trim() : 'default-placeholder.jpg';

        const productDiv = document.createElement('div');
        productDiv.className = 'product';
        productDiv.innerHTML = `
            <a href="product_details.php?id=${product.id}">
                <img src="uploads/${firstPhoto}" alt="${product.name}">
                <p class="price">${product.name} - ₹${parseFloat(product.price).toFixed(2)}</p>
            </a>
            <div class="quantity-container">
                <input type="number" class="quantity" value="1" min="1">
                <button class="add-to-cart" data-productid="${product.id}" data-productname="${product.name}" data-productprice="${product.price}" data-productimage="${firstPhoto}">Add to Cart</button>
            </div>
        `;
        productsContainer.appendChild(productDiv);
    });
}


document.addEventListener('click', function (event) {
    // Check if the clicked element is an "Add to Cart" button
    if (event.target.classList.contains('add-to-cart')) {
        const productId = event.target.dataset.productid;
        const productName = event.target.dataset.productname;
        const productPrice = event.target.dataset.productprice;
        const productImage = event.target.dataset.productimage;
        const quantity = event.target.parentNode.querySelector('.quantity').value;

        // Add the selected product to the cart
        addToCart(productId, productName, productPrice, productImage, quantity);

        // Make an AJAX request to add the product to the cart in the database
        addToCartDatabase(productId, productName, productPrice, productImage, quantity);
    }
});

function addToCartDatabase(productId, productName, productPrice, productImage, quantity) {
    // Make an AJAX request to add the product to the cart in the database
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            productId: productId,
            productName: productName,
            productPrice: productPrice,
            productImage: productImage,
            quantity: quantity,
        }),
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Failed to add product to cart. HTTP Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        // Optionally handle the response data if needed
        console.log('Product added to cart:', data);
    })
    .catch(error => {
        console.error('Error adding product to cart:', error.message);
    });
}
document.getElementById('search-icon').addEventListener('click', function() {
            var searchBox = document.getElementById('search-box');
            searchBox.style.display = (searchBox.style.display === 'block') ? 'none' : 'block';
        });

        document.getElementById('search-form').addEventListener('submit', function(event) {
            event.preventDefault();

            var query = document.getElementById('search-input').value;

            // Send the search query to search.php using AJAX
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById('search-results').innerHTML = xhr.responseText;
                }
            };

            xhr.open('GET', 'search.php?query=' + encodeURIComponent(query), true);
            xhr.send();
        });

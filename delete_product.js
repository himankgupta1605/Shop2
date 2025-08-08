// delete_product.js

document.addEventListener('DOMContentLoaded', function () {
    const addedProductsContainer = document.getElementById('added-products-container');

    // Add event listener to handle delete button clicks
    addedProductsContainer.addEventListener('click', function (event) {
        if (event.target.classList.contains('delete-product')) {
            const productId = event.target.dataset.productId;

            // Send a request to the server to delete the product
            deleteProduct(productId);
        }
    });

    function deleteProduct(productId) {
        // Make an AJAX request to delete the product
        fetch('delete_product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `productId=${productId}`,
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to delete product. HTTP Status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                // Refresh the added products after successful deletion
                fetchAddedProducts();
                alert(data.success || data.error);
            })
            .catch(error => {
                console.error('Error deleting product:', error.message);
                alert('Failed to delete product. Please try again.');
            });
    }

    // Function to fetch added products from the server
    function fetchAddedProducts() {
        fetch('fetch_added_products.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch added products. HTTP Status: ' + response.status);
                }
                return response.json();
            })
            .then(addedProducts => {
                // Display the added products
                displayAddedProducts(addedProducts);
            })
            .catch(error => {
                console.error('Error fetching added products:', error.message);
                alert('Failed to fetch added products. Please try again.');
            });
    }

    // Function to display added products
    function displayAddedProducts(addedProducts) {
        addedProductsContainer.innerHTML = '';

        addedProducts.forEach(product => {
            const productDiv = document.createElement('div');
            productDiv.className = 'product';
            productDiv.innerHTML = `
                <img src="${product.image}" alt="${product.name}">
                <p>${product.name} - $${parseFloat(product.price).toFixed(2)}</p>
                <button class="delete-product" data-product-id="${product.id}">Delete</button>
            `;
            addedProductsContainer.appendChild(productDiv);
        });
    }

    // Fetch added products when the page loads
    fetchAddedProducts();
});

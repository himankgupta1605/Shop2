<?php include 'auth.php'; ?>
<?php include 'header.php'; ?>
<style>
.delete-product-btn {
    background-color: #dc3545; /* Bootstrap's red color */
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.delete-product-btn:hover {
    background-color: #c82333; /* Darker red on hover */
}
/* Style the product container */
#products-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between; /* Adjust the alignment based on your design */
}

/* Style each product */
.product {
    transition: transform 0.3s ease-in-out;
    cursor: pointer;
    margin: 10px; /* Add margin for spacing between products */
    width: calc(25% - 20px); /* 25% width for each product with margin */
    box-sizing: border-box;
}
#search-bar {
    margin-bottom: 20px;
}

</style>
    <main>
        <h2>Added Products</h2>

<input type="text" id="search-bar" placeholder="Search for products"> 

        <div id="products-container"></div>

        <script>
         document.addEventListener('DOMContentLoaded', function () {
        fetchAndDisplayProducts(); // Ensure products are displayed on page load

    

        document.addEventListener('click', function (event) {
            const deleteProductBtn = event.target.closest('.delete-product-btn');

        if (deleteProductBtn) {
            const productId = deleteProductBtn.dataset.productid;

            // Call the function to delete the product
            deleteProduct(productId);
        }


            const productLink = event.target.closest('.product-link');

    if (productLink) {
            const productId = productLink.dataset.productid;

            // Check if the user agent indicates a mobile device
            if (/Mobi|Android/i.test(navigator.userAgent)) {
                // Redirect to the mobile version of the product details page
                window.location.href = `mobile_product_details.php?id=${productId}`;
            } else {
                // Redirect to the desktop version of the product details page
                window.location.href = `product_details.php?id=${productId}`;
            }
        }
        

        });
    


        async function fetchAndDisplayProducts() {
            try {
                const response = await fetch('fetch_products.php');
                if (!response.ok) {
                    throw new Error('Failed to fetch products. HTTP Status: ' + response.status);
                }

                const products = await response.json();
                displayProducts(products);
            } catch (error) {
                console.error('Error fetching products:', error.message);
            }
        }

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
            <a href="#" class="product-link" data-productid="${product.id}">
                <img class = "image" src="uploads/${firstPhoto}" alt="${product.name}">
                <p class ="name">${product.name}</p>
                <p class="price" >₹${parseFloat(product.price).toFixed(2)}</p>
            </a>
            <button class="delete-product-btn" data-productid="${product.id}">Delete</button>
        `;
        productsContainer.appendChild(productDiv);
    });
}


const searchBar = document.getElementById('search-bar');
            searchBar.addEventListener('input', function () {
                filterProducts(this.value.toLowerCase());
            });



async function deleteProduct(productId) {
        try {
            const response = await fetch('delete_product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: productId }),
            });

            if (!response.ok) {
                throw new Error('Failed to delete product. HTTP Status: ' + response.status);
            }

            // Reload the products after deletion
            fetchAndDisplayProducts();
        } catch (error) {
            console.error('Error deleting product:', error.message);
        }
    }

    function filterProducts(searchTerm) {
                const products = document.querySelectorAll('.product');
                products.forEach(product => {
                    const productName = product.querySelector('.name').textContent.toLowerCase();
                    const isVisible = productName.includes(searchTerm);
                    product.style.display = isVisible ? 'block' : 'none';
                });
            }
});
</script>
    </main>

    <footer>
        <p>&copy; 2023 Your eCommerce Store. All rights reserved.</p>
    </footer>
</body>

</html>


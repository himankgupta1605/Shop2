<?php include 'header.php'; ?>
<style>
#products-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between; /* Adjust the alignment based on your design */
}

/* Style each product */
 
.product {
    width: 80px;
    transition: transform 0.3s ease-in-out;
    cursor: pointer;
    margin: 10px; /* Add margin for spacing between products */
    width: calc(25% - 20px); /* 25% width for each product with margin */
    box-sizing: border-box;
}
</style>
<script>
    document.getElementById('search-form').addEventListener('submit', function (event) {
        // Prevent the default form submission
        event.preventDefault();

        // Get the value from the search input
        var query = document.getElementById('search-input').value;

        // Update the action attribute of the form with the search query
        this.action = 'search_results.php?query=' + encodeURIComponent(query);

        // Submit the form
        this.submit();
    });
    document.addEventListener('click', async function (event) {
        if (event.target.id === 'options-btn') {
            // Toggle the display of the options menu
            const optionsMenu = document.getElementById('options-menu');
            optionsMenu.style.display = optionsMenu.style.display === 'none' ? 'block' : 'none';
        }

        });
</script>


    <div id="search-results"></div>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Search Results</h2>
        <div id="products-container"></div>
    </main>

    <footer>
        <p>&copy; 2023 Himankgupta.in. All rights reserved.</p>
    </footer>

    
    <script>
    document.addEventListener('click', function (event) {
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


        document.addEventListener('DOMContentLoaded', function () {
            // Fetch and display search results
            fetchAndDisplaySearchResults();
            
            function fetchAndDisplaySearchResults() {
                // Get the search query from the URL
                const searchParams = new URLSearchParams(window.location.search);
                const query = searchParams.get('query');

                // If there's no search query, do nothing
                if (!query) {
                    return;
                }

                // Fetch search results
                fetch(`search_products.php?query=${query}`)
                    .then(response => response.json())
                    .then(products => displayProducts(products))
                    .catch(error => console.error('Error fetching search results:', error));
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
        `;
        productsContainer.appendChild(productDiv);
    });
}

            
        });
    </script>
</body>
</html>

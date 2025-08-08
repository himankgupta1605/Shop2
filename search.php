<!-- search_results.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header>
        <h1>Himankgupta.in</h1>
        <nav>
            <ul id="nav-list">
                <!-- Your navigation items here -->
                <li><a href="index.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="cart.html">Cart</a></li>
                <li><a href="search.php">🔍</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Search for Products...</h2>
        <!-- Add a search form -->
        <form id="search-form">
            <label for="search-input">Search:</label>
            <input type="text" id="search-input" name="query" placeholder="Enter your search">
            <button type="submit">Search</button>
        </form>
        
        <div id="products-container"></div>
    </main>

    <footer>
        <p>&copy; 2023 Himankgupta.in. All rights reserved.</p>
    </footer>

    <script src="common.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Fetch and display search results
            fetchAndDisplaySearchResults();

            // Add event listener for the search form
            document.getElementById('search-form').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the form from submitting normally
                const query = document.getElementById('search-input').value;
                // Redirect to the search_results.php page with the search query
                window.location.href = `search_results.php?query=${query}`;
            });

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
        // Check if product.photos is an array
        const photosString = product.photos || ''; // Handle the case where photos is not defined
const photosArray = photosString.split(',').map(photo => photo.trim());

// Use the first photo or a placeholder if there are no photos
const firstPhoto = photosArray.length > 0 ? photosArray[0] : 'default-placeholder.jpg';


        const productDiv = document.createElement('div');
        productDiv.className = 'product';
        productDiv.innerHTML = `
            <a href="product_details.php?id=${product.id}">
                <img src="uploads/${firstPhoto}" alt="${product.name}">
                <p>${product.name}</p>
                <p> ₹${parseFloat(product.price).toFixed(2)}</p>
            </a>
        `;
        productsContainer.appendChild(productDiv);
    });
}

                
            
        });
    </script>
</body>
</html>

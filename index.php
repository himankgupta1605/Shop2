<?php include 'header.php'; ?>
<head>
<title> Himankgupta.in</title>
</head>

<body>
    <main>
        <section>
            <h1><a href="search_results.php?query=iphone+14"><span id="product-heading" class = "label-name" >Iphone 14</span></a></h1>

            <label for="product-dropdown1" class= "label">Select iPhone Model:</label>
            <select id="product-dropdown1" class="styled-dropdown">
                <option value="Pro">Pro</option>
                <option value="Pro Max">Pro Max</option>
                <option value="Plus">Plus</option>
                <option value="Original">Original</option>
            </select>

            <div id="products-container1" class="product-container1"></div>
        </section>

        <section>
            <h1><a href="search_results.php?query=iphone+13" class = "label-name">Iphone 13 </a></h1>

            <label for="product-dropdown2" class= "label">Select iPhone Model:</label>
            <select id="product-dropdown2" class="styled-dropdown">
                <option value="Pro">Pro</option>
                <option value="Pro Max">Pro Max</option>
                <option value="Original">Original</option>
            </select>

            <div id="products-container2" class="product-container2"></div>
        </section>

        <section>
            <h1><a href="search_results.php?query=iphone+12" class = "label-name">Iphone 12 </a></h1>

            <label for="product-dropdown3" class= "label">Select iPhone Model:</label>
            <select id="product-dropdown3" class="styled-dropdown">
                <option value="Pro">Pro</option>
                <option value="Pro Max">Pro Max</option>
                <option value="Original">Original</option>
                <option value="Mini">Mini</option>
            </select>

            <div id="products-container3" class="product-container3"></div>
        </section>

        <section>
            <h1><a href="search_results.php?query=iphone+11" class = "label-name">Iphone 11 </a></h1>

            <label for="product-dropdown4" class= "label">Select iPhone Model:</label>
            <select id="product-dropdown4" class="styled-dropdown">
                <option value="Pro">Pro</option>
                <option value="Pro Max">Pro Max</option>
                <option value="Original">Original</option>
            </select>

            <div id="products-container4" class="product-container4"></div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="common.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            fetchAndDisplayProducts('iphone 14 Pro Back cover', 'products-container1');
            fetchAndDisplayProducts('iphone 13 Pro Back cover', 'products-container2');
            fetchAndDisplayProducts('iphone 12 Pro Back Cover', 'products-container3');
            fetchAndDisplayProducts('iphone 11 Pro Back cover', 'products-container4');

            // Function to fetch and display products
            async function fetchAndDisplayProducts(productKeyword, containerId) {
                try {
                    const response = await fetch(`search_products.php?query=${encodeURIComponent(productKeyword)}`);
                    if (!response.ok) {
                        throw new Error('Failed to fetch products. HTTP Status: ' + response.status);
                    }

                    const products = await response.json();
                    displayProducts(products, containerId);
                } catch (error) {
                    console.error('Error fetching products:', error.message);
                }
            }

            // Function to display products in a container
            function displayProducts(products, containerId) {
                const productsContainer = document.getElementById(containerId);

                // Clear existing products
                productsContainer.innerHTML = '';

                products.forEach(product => {
                    const photosArray = typeof product.photos === 'string' ? product.photos.split(',') : [];
                    const firstPhoto = photosArray.length > 0 ? photosArray[0].trim() : 'default-placeholder.jpg';

                    const productDiv = document.createElement('div');
                    productDiv.className = 'product';
                    productDiv.innerHTML = `
                        <div class="product" onclick="expandProductContainer(this)">
                            <a href="#" class="product-link" data-productid="${product.id}">
                                <img class="image" src="uploads/${firstPhoto}" alt="${product.name}">
                            </a>
                        </div>
                    `;
                    productsContainer.appendChild(productDiv);
                });
            }

            // Event listeners for dropdowns
            for (let i = 1; i <= 4; i++) {
                const dropdownId = `product-dropdown${i}`;
                const containerId = `products-container${i}`;

                document.getElementById(dropdownId).addEventListener('change', function () {
                    const selectedProduct = this.value;
                    let searchQuery;

                    // Customize search queries based on selected options
                    switch (i) {
                        case 1:
                            searchQuery = getProductSearchQuery(selectedProduct, 'iphone 14');
                            break;
                        case 2:
                            searchQuery = getProductSearchQuery(selectedProduct, 'iphone 13');
                            break;
                        case 3:
                            searchQuery = getProductSearchQuery(selectedProduct, 'iphone 12');
                            break;
                        case 4:
                            searchQuery = getProductSearchQuery(selectedProduct, 'iphone 11');
                            break;
                        default:
                            searchQuery = '';
                    }

                    fetchAndDisplayProducts(searchQuery, containerId);
                });
            }

            // Function to generate product search query based on selected options
            function getProductSearchQuery(selectedProduct, baseKeyword) {
                switch (selectedProduct) {
                    case 'Pro':
                        return `${baseKeyword} Pro Back cover`;
                    case 'Pro Max':
                        return `${baseKeyword} Pro Max Back cover`;
                    case 'Plus':
                        return `${baseKeyword} Plus back cover`;
                    case 'Mini':
                        return `${baseKeyword} Mini back cover`;    
                    case 'Original':
                        return `${baseKeyword} back cover`;
                    default:
                        return '';
                }
            }

            window.scrollContainer = function (containerId, direction) {
                const container = document.getElementById(containerId);
                const scrollAmount = 200; // Adjust the scroll amount as needed

                if (direction === 'right') {
                    container.scrollLeft += scrollAmount;
                } else if (direction === 'left') {
                    container.scrollLeft -= scrollAmount;
                }
            };
           
        });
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

                const addToCartBtn = event.target.closest('.add-to-cart-btn');

                if (addToCartBtn) {
                    const productId = event.target.dataset.productid;
                    const productName = event.target.dataset.productname;
                    const productPrice = event.target.dataset.productprice;
                    const productImage = event.target.dataset.productimage;

                    // Add the selected product to the cart
                    addToCart(productId, productName, productPrice, productImage);
                }
            });

            function expandProductContainer(container) {
                // Toggle the 'expanded' class to expand or collapse the container
                container.classList.toggle('expanded');
            }

    </script>

</body>

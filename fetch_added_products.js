 document.addEventListener('DOMContentLoaded', function () {
        fetchAndDisplayProducts(); // Ensure products are displayed on page load

    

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
        `;
        productsContainer.appendChild(productDiv);
    });
}
});
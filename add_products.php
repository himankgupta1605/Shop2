<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        /* Your styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #ADD8E6;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
        }

        main {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            background-color: #4caf50;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        progress {
            width: 100%;
            margin-bottom: 15px;
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
            bottom: 0;
            width: 100%;
        }

        /* Multi-line column layout for form elements */
        #productForm {
            display: flex;
            flex-direction: column;
        }

        #productForm label,
        #productForm textarea,
        #productForm input,
        #productForm progress,
        #productForm button {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <header>
        <h1>HimankGupta.IN</h1>
    </header>

    <main>
        <h1>Add Product</h1>
        <form id="productForm">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="description">Product Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <label for="price">Product Price:</label>
            <input type="number" id="price" name="price" required>

            <label for="photos">Upload Photos:</label>
            <input type="file" id="photos" multiple accept="image/*">

            <progress id="uploadProgress" value="0" max="100"></progress>

            <button type="button" id="submitBtn">Add Product</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2023 Himankgupta.in. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('submitBtn').addEventListener('click', function () {
            // Get form data
            const formData = new FormData();
            formData.append('name', document.getElementById('name').value);
            formData.append('description', document.getElementById('description').value);
            formData.append('price', document.getElementById('price').value);

            // Add files to FormData
            const fileInput = document.getElementById('photos');
            for (const file of fileInput.files) {
                formData.append('photos[]', file);
            }

            // Disable the button to prevent multiple clicks
            document.getElementById('submitBtn').disabled = true;

            // Display progress bar
            const progressBar = document.getElementById('uploadProgress');
            progressBar.style.display = 'block';

            // Send data to server using XMLHttpRequest
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'add_product.php', true);

            xhr.upload.addEventListener('progress', function (event) {
                if (event.lengthComputable) {
                    const percentComplete = (event.loaded / event.total) * 100;
                    progressBar.value = percentComplete;
                }
            });

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    progressBar.style.display = 'none';

                    // Handle the server response
                    if (xhr.status === 200) {
                        const data = JSON.parse(xhr.responseText);
                        console.log(data);

                        if (data.status === 'success') {
                            // Display success message on the page
                            const successMessage = document.createElement('p');
                            successMessage.style.color = 'green';
                            successMessage.textContent = data.message;
                            document.getElementById('productForm').appendChild(successMessage);

                            // Optional: Show a success message
                            // alert(data.message);

                            // Redirect to the shop page or another page after a delay
                            setTimeout(() => {
                                window.location.href = 'shop.php'; // Replace with your actual shop page URL
                            }, 2000); // Delay in milliseconds
                        } else {
                            // Display error message on the page
                            const errorMessage = document.createElement('p');
                            errorMessage.style.color = 'red';
                            errorMessage.textContent = data.message;
                            document.getElementById('productForm').appendChild(errorMessage);

                            // Show an error message
                            // alert(data.message);
                        }
                    } else {
                        console.error('Error:', xhr.status);
                    }

                    // Enable the button after processing
                    document.getElementById('submitBtn').disabled = false;
                }
            };

            // Send the FormData object
            xhr.send(formData);
        });
    </script>
</body>

</html>

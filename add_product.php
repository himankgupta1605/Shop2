<?php
// Include the database connection file (db_connection.php)
include 'db_connection.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $productName = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $productDescription = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $productPrice = floatval($_POST['price'] ?? 0); // Assuming it's a numeric field

    
    // Upload additional product photos
    $uploadDir = 'uploads/'; // Specify your upload directory
    $uploadedPhotos = [];

    // Process each uploaded file
    foreach ($_FILES['photos']['tmp_name'] as $index => $tmpName) {
        // Check if the file was successfully uploaded
        if ($_FILES['photos']['error'][$index] === UPLOAD_ERR_OK) {
            // Generate a unique filename to prevent overwriting
            $filename = uniqid() . '_' . $_FILES['photos']['name'][$index];
            $uploadPath = $uploadDir . $filename;

            // Move the file to the upload directory
            if (move_uploaded_file($tmpName, $uploadPath)) {
                // Store the filename in the array
                $uploadedPhotos[] = $filename;
            } else {
                // Handle the case when one of the photo uploads fails
                echo "Failed to upload photo: " . $_FILES['photos']['name'][$index];
            }
        } else {
            // Handle the case when there is an error in file upload
            echo "Error uploading photo: " . $_FILES['photos']['name'][$index];
        }
    }

    // Convert the array of filenames to a comma-separated string
    $photosString = implode(',', $uploadedPhotos);

    // Insert the product into the database
    $query = $conn->prepare("INSERT INTO products (name, description, price, photos) VALUES (?, ?, ?, ?)");
    $query->bind_param("ssds", $productName, nl2br($productDescription), $productPrice, $photosString);

    $response = [];

    if ($query->execute()) {
        // Return success message as JSON
        $response['status'] = 'success';
        $response['message'] = 'Product added successfully.';
    } else {
        // Return error message as JSON
        $response['status'] = 'error';
        $response['message'] = 'Failed to add the product to the database.';
    }

    $query->close();

    // Close the database connection
    $conn->close();

    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>

<?php
include 'db_connection.php';

session_start();

// Initialize the error message variable
$error_message = '';

// Check if the user is already logged in and redirect to index.php

// Store the current URL in the session only if it's a product page

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Validate user credentials (you should hash passwords in a real-world scenario)
    $query = "SELECT user_id FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        // User is authenticated, set session variable
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $username;

        // Redirect to the previously stored URL or index.php if not set
        $redirect_url = isset($_SESSION['return_url']) ? $_SESSION['return_url'] : "index.php";
        header("Location: $redirect_url");
        exit();
    } else {
        // Authentication failed
        $error_message = "Invalid username or password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himankgupta.in - Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
    body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    color: #333;
    margin: 0;
    padding: 0;
}

header {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px 0;
}

main {
    max-width: 400px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    margin-top: 20px;
}

h2 {
    color: #333;
}

form {
    margin-top: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #333;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

button {
    background-color: #333;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #555;
}

.error {
    color: #e74c3c;
    margin-top: 10px;
}

p {
    margin-top: 20px;
}

footer {
    text-align: center;
    background-color: #333;
    color: #fff;
    padding: 10px 0;
}

a {
    color: #333;
    text-decoration: none;
}

a:hover {
    color: #555;
}
</style>
</head>

<body>

    <header>
        <h1>Himankgupta.in</h1>
    </header>

    <main>
        <h2>Login</h2>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <?php
        // Display error message if set
        if (!empty($error_message)) {
            echo "<p class='error'>$error_message</p>";
        }
        ?>

        <p>Don't have an account? <a href="register.php">Register here</a>.</p>
        <p>By Clicking on Login, You agree to our <a href="privacy_policy.php"><u>Privacy Policy</u></a> and <a href = "t&c.html"><u>Terms and Conditions</u></a>.</p>
    </main>

    <footer>
        <p>&copy; 2023 Himankgupta.in. All rights reserved.</p>
    </footer>

</body>

</html>

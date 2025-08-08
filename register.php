<?php
include 'db_connection.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = ''; // Variable to store success message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if the username already exists
    $checkUsernameQuery = "SELECT * FROM users WHERE username = '$username'";
    $resultUsername = mysqli_query($conn, $checkUsernameQuery);

    if (!$resultUsername) {
        // Handle query execution error
        $message = "Error: " . mysqli_error($conn);
    } elseif (mysqli_num_rows($resultUsername) > 0) {
        // Username already exists, set an error message
        $message = "Error: Username already exists. Please choose another username.";
    } else {
        // Check if the email already exists
        $checkEmailQuery = "SELECT * FROM users WHERE email = '$email'";
        $resultEmail = mysqli_query($conn, $checkEmailQuery);

        if (!$resultEmail) {
            // Handle query execution error
            $message = "Error: " . mysqli_error($conn);
        } elseif (mysqli_num_rows($resultEmail) > 0) {
            // Email already exists, set an error message
            $message = "Error: Email already exists. Please choose another email.";
        } else {
            // Username and email are unique, proceed with user registration
            $insertQuery = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";

            if (mysqli_query($conn, $insertQuery)) {
        
                $message = "Registration successful. Redirecting to Login page, Login with your credentials...";

                // Login the user


                echo "<script>alert('$message'); window.location.href = 'login.php';</script>";
                exit();
            } else {
                // Handle the case when the insertion fails
                $message = "Error: Registration failed. Please try again later.";
            }
        }
    }
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        main {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            background-color: #4caf50;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .message-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success {
            color: #4caf50;
        }

        .error {
            color: #ff3d00;
        }
    </style>
</head>

<body>

    <header>
        <h1>Himankgupta.in</h1>
        <nav>
            <ul>
                <li class="active"><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <div class="message-container <?php echo (empty($message) ? '' : (strpos($message, 'successful') !== false ? 'success' : 'error')); ?>">
        <p><?php echo $message; ?></p>
    </div>

    <main>
        <h2>Create an Account</h2>
        <form action="register.php" method="post">
            <label for="username">Create Username:*</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Create Password:*</label>
            <input type="password" id="password" name="password" required>

            <label for="email">Enter Your Email:*</label>
            <input type="email" id="email" name="email" required>

            <button type="submit">Signup</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2023 Himankgupta.in. All rights reserved.</p>
    </footer>

</body>

</html>

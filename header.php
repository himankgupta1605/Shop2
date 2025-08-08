<?php
session_start();

$_SESSION['return_url'] = $_SERVER['REQUEST_URI'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">

</head>

<body>
    <header>
       <a href="index.php" style="background-color: #FFCC99;" "text-decoration: none; display: flex; align-items: center; justify-content: center;">
    <img src="favicon.ico" alt="Site Logo" style="width: 30px; height: 30px; margin-right: 10px;">
</a>
<h2>India's Largest Collection of Iphone Back Covers</h2>


        <nav>
            <ul style="background-color: #FFCC99;" id="nav-list">
                <li  id="login-li"><a   href="login.php" id="login-btn">Login</a></li>
                
                <li id="register-li"><a href="register.html">Signup</a></li>
                <li id="options-li" style="display: none;">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="my_orders.php">Orders</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
        </nav>

                <div id="search-box">
        <form id="search-form" action="search_results.php" method="get">
            <input type="text" name="query" id="search-input" placeholder="Search iPhone models...">
            <button type="submit" id="search-btn">
    <img src="search.png" alt="Search">
</button>

        </form>
    </div>

    <script>
        document.getElementById('search-form').addEventListener('submit', function (event) {
            event.preventDefault();
            var query = document.getElementById('search-input').value;
            this.action = 'search_results.php?query=' + encodeURIComponent(query);
            this.submit();
        });
    </script>
                <div id="search-results"></div>
    
    </header>

    <?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    $isLoggedIn = false;

    if (isset($_SESSION['user_id'])) {
        $isLoggedIn = true;
    }

    //if (!$isLoggedIn) {
        //echo '<p style="text-align: center; color: #ff4d4d; font-weight: bold;">Login is necessary to place an order.</p>';
    //}

    if ($isLoggedIn) {
        echo '<script>';
        echo 'document.getElementById("login-li").style.display = "none";';
        echo 'document.getElementById("register-li").style.display = "none";';
        echo 'document.getElementById("options-li").style.display = "block";';
        echo '</script>';
    }

    if (!$isLoggedIn) {
        echo '<script>';
        echo 'document.getElementById("options-li").style.display = "none";';
        echo '</script>';
    }
    ?>
</body>

</html>

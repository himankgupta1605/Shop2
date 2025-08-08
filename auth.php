<?php
// Define valid credentials
$valid_user = 'himank';
$valid_pass = password_hash('metujenahi', PASSWORD_DEFAULT);

// Check if the user is already authenticated
if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
    // If not, send authentication headers
    header('WWW-Authenticate: Basic realm="Restricted Area"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'Authorization Required.';
    exit;
} else {
    // Check the provided credentials
    $entered_user = $_SERVER['PHP_AUTH_USER'];
    $entered_pass = $_SERVER['PHP_AUTH_PW'];

    if ($entered_user !== $valid_user || !password_verify($entered_pass, $valid_pass)) {
        // Invalid credentials
        header('WWW-Authenticate: Basic realm="Restricted Area"');
        header('HTTP/1.0 401 Unauthorized');
        echo 'Invalid username or password.';
        exit;
    }
}
?>

<?php
$db_host = 'localhost';  
$db_user = 'himankgu_himank';
$db_pass = 'metujenahibataunga';
$db_name = 'himankgu_himank';

// Create a connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

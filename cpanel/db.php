<?php
// db_config.php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'snsy_college';

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
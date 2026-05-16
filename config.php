<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "coffee_store";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

$site_url = "http://localhost/test";
$site_name = "CoffeeTools";
?>
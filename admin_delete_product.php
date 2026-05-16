<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {
    header("Location: admin_login.php");
}

if(isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $sql = "SELECT image FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);

    if($product['image'] && file_exists("images/" . $product['image'])) {
        unlink("images/" . $product['image']);
    }

    $sql = "DELETE FROM products WHERE product_id = $product_id";
    mysqli_query($conn, $sql);
}

header("Location: admin_dashboard.php");
exit();
?>
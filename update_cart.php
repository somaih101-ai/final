<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    $stmt = $conn->prepare("SELECT quantity FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if($quantity > 0 && $quantity <= $product['quantity']){
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        echo "<script>alert('Invalid quantity or exceeds stock!');</script>";
    }
    
    header("Location: cart.php");
    exit();
}
?>
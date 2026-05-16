<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if($quantity < 1){
        echo "<script>alert('Invalid quantity!'); window.history.back();</script>";
        exit();
    }
    
    $stmt = $conn->prepare("SELECT product_id, name, price, quantity FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows == 0){
        header("Location: index.php");
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    if($quantity > $product['quantity']){
        echo "<script>alert('Only " . $product['quantity'] . " items available in stock.'); window.history.back();</script>";
        exit();
    }
    
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }
    
    if(isset($_SESSION['cart'][$product_id])){
        $new_qty = $_SESSION['cart'][$product_id] + $quantity;
        if($new_qty > $product['quantity']){
            echo "<script>alert('Total quantity in cart exceeds available stock!'); window.history.back();</script>";
            exit();
        }
        $_SESSION['cart'][$product_id] = $new_qty;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    header("Location: cart.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
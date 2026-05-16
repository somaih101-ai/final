<?php
session_start();
include 'config.php';

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = mysqli_real_escape_string($conn, $_POST['name']);
    $customer_address = mysqli_real_escape_string($conn, $_POST['address']);
    $customer_email = mysqli_real_escape_string($conn, $_POST['email']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment']);
    
    $total = 0;
    foreach($_SESSION['cart'] as $product_id => $quantity) {
        $sql = "SELECT price FROM products WHERE product_id = $product_id";
        $result = mysqli_query($conn, $sql);
        $product = mysqli_fetch_assoc($result);
        $total += $product['price'] * $quantity;
    }
    
    $sql = "INSERT INTO orders (customer_name, customer_address, customer_email, payment_method, total_amount) 
            VALUES ('$customer_name', '$customer_address', '$customer_email', '$payment_method', '$total')";
    
    if(mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);
        $_SESSION['cart'] = [];
        header("Location: success.php?order_id=" . $order_id);
        exit();
    } else {
        $error = "Order creation failed: " . mysqli_error($conn);
    }
}

$checkout_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="past_order.php">Past Orders</a></li>
        </ul>
    </nav>
</header>

<section class="container checkout-section">
    <div class="checkout-flex-container">
        
        <div class="order-summary-box">
            <h2>Order Summary</h2>
            <div class="summary-items-list">
                <?php 
                $total = 0;
                foreach($_SESSION['cart'] as $product_id => $quantity): 
                    $sql = "SELECT * FROM products WHERE product_id = $product_id";
                    $result = mysqli_query($conn, $sql);
                    $product = mysqli_fetch_assoc($result);
                    if($product):
                        $subtotal = $product['price'] * $quantity;
                        $total += $subtotal;
                ?>
                <div class="summary-item-row">
                    <span class="item-name"><?php echo htmlspecialchars($product['name']); ?> x <?php echo $quantity; ?></span>
                    <span class="item-price"><?php echo number_format($subtotal, 2); ?> SAR</span>
                </div>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>
            <div class="summary-total-row">
                <span>Total:</span>
                <strong><?php echo number_format($total, 2); ?> SAR</strong>
            </div>
        </div>
        
        <div class="shipping-details-box">
            <h2>Shipping Details</h2>
            
            <?php if($error): ?>
                <p class="checkout-error-msg"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="checkout-form-group">
                    <input type="text" name="name" placeholder="Full Name" class="checkout-input-field" required>
                </div>
                <div class="checkout-form-group">
                    <input type="text" name="address" placeholder="Address" class="checkout-input-field" required>
                </div>
                <div class="checkout-form-group">
                    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($checkout_email); ?>" class="checkout-input-field" required>
                </div>
                <div class="checkout-form-group">
                    <select name="payment" class="checkout-select-field" required>
                        <option value="">Select Payment Method</option>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="Credit Card">Credit Card</option>
                    </select>
                </div>
                
                <button type="submit" class="checkout-submit-btn">Place Order</button>
                <a href="cart.php" class="checkout-back-link">Back to Cart</a>
            </form>
        </div>

    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
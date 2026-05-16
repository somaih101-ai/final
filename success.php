<?php
session_start();
include 'config.php';

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 0;

$sql = "SELECT * FROM orders WHERE order_id = $order_id";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if(!$order) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<section class="container success" style="text-align: center; padding: 50px 0;">
    <h1 style="color: green;">🎉 Order Placed Successfully!</h1>
    <p>Thank you for your purchase, <?php echo $order['customer_name']; ?>!</p>
    <p><strong>Order Number:</strong> #<?php echo $order['order_id']; ?></p>
    <p><strong>Total Amount:</strong> <?php echo $order['total_amount']; ?> SAR</p>
    <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
    
    <br>
    <a href="index.php"><button>Continue Shopping</button></a>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>

<?php mysqli_close($conn); ?>
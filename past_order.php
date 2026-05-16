<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user_email'];
$res = mysqli_query($conn, "SELECT * FROM orders WHERE customer_email = '$user_email' ORDER BY order_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Past Purchases</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="past-orders-style.css">
</head>
<body>
<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="logout.php" style="color: #e74c3c; font-weight: bold;">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container" style="margin-top:50px;">
    <h2>Your Purchase History (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</h2>
    <table class="table-custom">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
                <th>Payment Method</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td>#<?php echo $row['order_id']; ?></td>
                <td><?php echo $row['order_date']; ?></td>
                <td><?php echo number_format($row['total_amount'], 2); ?> SAR</td>
                <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res) == 0): ?>
            <tr>
                <td colspan="4" style="text-align:center; padding: 20px;">You haven't made any purchases yet.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
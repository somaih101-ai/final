<?php
session_start();
include 'config.php';
$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="padding:40px 0;">
    <h1> Order Management</h1>
    <table class="table-custom">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Method</th>
            </tr>
        </thead>
        <tbody>
            <?php while($order = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?php echo $order['order_id']; ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                <td><?php echo $order['total_amount']; ?> SAR</td>
                <td><?php echo $order['payment_method']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php
session_start();
include 'config.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#products">Products</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="past_order.php">My Purchases</a></li>
            <li><a href="help.php">Help</a></li>
            <li><a href="cart.php">🛒 <span class="badge"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span></a></li>
            <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                <li><a href="logout.php" style="color: #e74c3c; font-weight: bold;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" style="font-weight: bold;">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="container login-section-wrapper">
    <div class="admin-login-card">
        <h2>Customer Login</h2>

        <?php if($error != ""): ?>
            <p class="login-error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <input type="email" name="email" placeholder="Your Email" class="login-input-field" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" class="login-input-field" required>
            </div>
            <button type="submit" class="login-submit-btn">Login</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px; color: #555;">
            Don't have an account? <a href="register.php" style="color: #3b141c; font-weight: bold; text-decoration: none;">Register here</a>
        </p>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>

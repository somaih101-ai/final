<?php
session_start();
include 'config.php';

if(isset($_SESSION['user_logged_in'])){
    header("Location: past_order.php");
    exit();
}

$message = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check_email) > 0){
        $error = "This email is already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        
        if(mysqli_query($conn, $sql)){
            $message = "Account created successfully! You can now login.";
            $name = $email = $password = "";
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
</header>

<section class="container login-section-wrapper">
    <div class="admin-login-card">
        <h2>Create Account</h2>

        <?php if($message != ""): ?>
            <p style="color: green; background-color: #e8f5e9; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500;"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if($error != ""): ?>
            <p class="login-error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" class="login-input-field" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Your Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" class="login-input-field" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" class="login-input-field" required>
            </div>
            <button type="submit" class="login-submit-btn">Register</button>
        </form>

        <p style="margin-top: 20px; font-size: 14px; color: #555;">
            Already have an account? <a href="login.php" style="color: #3b141c; font-weight: bold; text-decoration: none;">Login here</a>
        </p>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
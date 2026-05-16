<?php
session_start();
include 'config.php';

if(isset($_SESSION['admin_logged_in'])){
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1){

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        header("Location: admin_dashboard.php");
        exit();

    }else{
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm(){
            let username = document.forms["loginForm"]["username"].value;
            let password = document.forms["loginForm"]["password"].value;

            if(username == "" || password == ""){
                alert("All fields are required!");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ Admin </h2>
        <ul class="nav-menu">
            <li><a href="index.php">Store</a></li>
        </ul>
    </nav>
</header>

<section class="container login-section-wrapper">
    <div class="admin-login-card">
        <h2>Admin Login</h2>

        <?php if($error != ""): ?>
            <p class="login-error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form name="loginForm" method="POST" onsubmit="return validateForm()">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" class="login-input-field">
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" class="login-input-field">
            </div>
            <button type="submit" class="login-submit-btn">Login</button>
        </form>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
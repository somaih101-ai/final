<?php
session_start();
include 'config.php';

$conn->set_charset("utf8mb4");

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg_content = mysqli_real_escape_string($conn, $_POST['message']);
    
    $full_message = "Subject: " . $subject . "\n\nMessage:\n" . $msg_content;
    $full_message = mysqli_real_escape_string($conn, $full_message);
    
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$full_message')";
    
    if(mysqli_query($conn, $sql)) {
        $success = "true";
    } else {
        $error = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
    
    <script>
        function validateContactForm() {
            let name = document.forms["contactForm"]["name"].value.trim();
            let email = document.forms["contactForm"]["email"].value.trim();
            let subject = document.forms["contactForm"]["subject"].value.trim();
            let message = document.forms["contactForm"]["message"].value.trim();
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (name === "" || name.length < 3) {
                alert("Please enter a valid name (at least 3 characters).");
                return false;
            }
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }
            if (subject === "") {
                alert("Please enter a subject.");
                return false;
            }
            if (message === "" || message.length < 10) {
                alert("Please enter a message (at least 10 characters).");
                return false;
            }
            return true;
        }

        window.onload = function() {
            <?php if($success === "true"): ?>
                alert("✓ Message sent successfully!");
                window.location.href = "contact.php";
            <?php endif; ?>
            
            <?php if($error !== ""): ?>
                alert("✗ Error: <?php echo $error; ?>");
            <?php endif; ?>
        };
    </script>
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#products">Products</a></li>
            <li><a href="contact.php" style="font-weight: bold;">Contact</a></li>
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

<section class="container contact-wrapper">
    
    <div class="contact-info-panel">
        <h2>Get in Touch</h2>
        <p>Have questions? We're here to help!</p>
        
        <div class="info-block">
            <h3>📍 Address</h3>
            <p>CoffeeTools Store<br>123 Coffee Street<br>Riyadh, Saudi Arabia</p>
        </div>
        
        <div class="info-block">
            <h3>📞 Phone</h3>
            <p>+966 12 345 6789</p>
        </div>
        
        <div class="info-block">
            <h3>✉️ Email</h3>
            <p>support@coffeetools.com</p>
        </div>
        
        <div class="info-block">
            <h3>🕒 Business Hours</h3>
            <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
        </div>
    </div>
    
    <div class="contact-form-panel">
        <h2>Send Us a Message</h2>
        <form name="contactForm" method="POST" action="" onsubmit="return validateContactForm()">
            <input type="text" name="name" placeholder="Your Name" class="checkout-input" required>
            <input type="email" name="email" placeholder="Your Email" class="checkout-input" required>
            <input type="text" name="subject" placeholder="Subject" class="checkout-input" required>
            <textarea name="message" placeholder="Your Message" rows="5" class="checkout-input" style="height: auto;" required></textarea>
            <button type="submit" class="checkout-btn">Send Message</button>
        </form>
    </div>

</section>

<div class="container map-holder">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d14300.000000000002!2d50.197!3d26.3!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2ssa!4v1620000000000!5m2!1sen!2ssa"
        width="100%" height="300" style="border:0; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    </iframe>
</div>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
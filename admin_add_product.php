<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $image_name = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $image_name = time() . "_" . $filename;
            $upload_path = "images/" . $image_name;
            
            if(!file_exists("images")) {
                mkdir("images", 0777, true);
            }
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $message = "Image uploaded successfully!";
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif";
        }
    }
    
    $sql = "INSERT INTO products (name, category, price, quantity, description, image) 
            VALUES ('$name', '$category', '$price', '$quantity', '$description', '$image_name')";
    
    if(mysqli_query($conn, $sql)) {
        $message = "Product added successfully!";
        $name = $category = $price = $quantity = $description = "";
    } else {
        $error = "Database error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ Add New Product</h2>
        <ul class="nav-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="admin_logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="container" style="padding: 30px 0;">
    <div class="checkout" style="max-width: 500px; margin: auto;">
        <h2>Add Product</h2>
        
        <?php if($message != ""): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <?php if($error != ""): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="text" name="category" placeholder="Category (e.g., Coffee Machines)" required>
            <input type="number" step="0.01" name="price" placeholder="Price (SAR)" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <textarea name="description" placeholder="Product Description" rows="4"></textarea>
            <input type="file" name="image" accept="image/*">
            <button type="submit">Add Product</button>
        </form>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
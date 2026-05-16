<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {
    header("Location: admin_login.php");
    exit();
}

if(!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$product_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if(!$product) {
    header("Location: admin_dashboard.php");
    exit();
}

$message = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        
        $image_name = $product['image'];
        
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)) {
                if($image_name && file_exists("images/" . $image_name)) {
                    unlink("images/" . $image_name);
                }
                
                $image_name = time() . "_" . $filename;
                $upload_path = "images/" . $image_name;
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $message = "Image updated!";
                } else {
                    $error = "Failed to upload new image.";
                }
            } else {
                $error = "Invalid file type.";
            }
        }
        
        $sql = "UPDATE products SET 
                name = '$name',
                category = '$category',
                price = '$price',
                quantity = '$quantity',
                description = '$description',
                image = '$image_name'
                WHERE product_id = $product_id";
        
        if(mysqli_query($conn, $sql)) {
            $message = "Product updated successfully!";
            $sql = "SELECT * FROM products WHERE product_id = $product_id";
            $result = mysqli_query($conn, $sql);
            $product = mysqli_fetch_assoc($result);
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ Edit Product</h2>
        <ul class="nav-menu">
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="admin_logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="container" style="padding: 30px 0;">
    <div class="checkout" style="max-width: 500px; margin: auto;">
        <h2>Edit Product</h2>
        
        <?php if($message != ""): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <?php if($error != ""): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
            <input type="text" name="category" value="<?php echo $product['category']; ?>" required>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
            <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>
            <textarea name="description" rows="4"><?php echo $product['description']; ?></textarea>
            
            <?php if($product['image']): ?>
                <p>Current Image:</p>
                <img src="images/<?php echo $product['image']; ?>" width="100">
            <?php endif; ?>
            
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="update">Update Product</button>
            <a href="admin_dashboard.php"><button type="button">Cancel</button></a>
        </form>
    </div>
</section>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

</body>
</html>
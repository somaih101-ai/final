<?php
session_start();
include 'config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {

    header("Location: admin_login.php");
    exit();
}

// Handle search
$search = "";

if(isset($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT * FROM products
            WHERE name LIKE '%$search%'
            OR category LIKE '%$search%'";

} else {

    $sql = "SELECT * FROM products
            ORDER BY category, name";
}

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard - CoffeeTools</title>

<link rel="stylesheet" href="style.css">

<script>

function confirmDelete(){

    return confirm(
        "Are you sure you want to delete this product?"
    );
}

</script>

</head>

<body>

<header>

<nav class="navbar container">

<h2 class="logo">
☕ Admin Dashboard
</h2>

<ul class="nav-menu">

<li>
<a href="index.php">
Home
</a>
</li>

<li>
<a href="admin_add_product.php">
Add Product
</a>
</li>

    <li><a href="orders.php">orders</a></li>

<li>
<a href="admin_logout.php">
Logout
</a>
</li>


</ul>

</nav>

</header>

<section class="container admin-section">

<h1 class="admin-title">

Manage Products

</h1>

<form
method="GET"
action=""
class="admin-search-form">

<input
type="text"
name="search"
placeholder="Search by name or category..."
value="<?php echo htmlspecialchars($search); ?>"

class="admin-search-input">

<button type="submit"
class="btn">

Search

</button>

<?php if($search != ""): ?>

<a href="admin_dashboard.php">

<button
type="button"
class="btn-remove-text">

Clear

</button>

</a>

<?php endif; ?>

</form>

<table class="admin-table">

<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Quantity</th>
<th>Actions</th>

</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td>

<?php echo $row['product_id']; ?>

</td>

<td>

<?php if($row['image']): ?>

<img src="images/<?php echo $row['image']; ?>" class="admin-prod-img">

<?php else: ?>

No Image

<?php endif; ?>

</td>

<td>

<?php echo htmlspecialchars($row['name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['category']); ?>

</td>

<td>

<?php echo number_format($row['price'],2); ?>

SAR

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

<a
href="admin_edit_product.php?id=<?php echo $row['product_id']; ?>">

<button class="edit-btn">

Edit

</button>

</a>

<a
href="admin_delete_product.php?id=<?php echo $row['product_id']; ?>"
onclick="return confirmDelete()">

<button class="delete-btn">

Delete

</button>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php if(mysqli_num_rows($result) == 0): ?>

<tr>

<td colspan="7"
style="text-align:center;">

No products found

</td>

</tr>

<?php endif; ?>

</table>

</section>

<footer>

<p>
© 2026 CoffeeTools Store
</p>

</footer>

</body>
</html>

<?php mysqli_close($conn); ?>
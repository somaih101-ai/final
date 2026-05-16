<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<h1>Form received!</h1>";
    echo "Name: " . $_POST['name'] . "<br>";
    echo "Email: " . $_POST['email'] . "<br>";
    echo "Message: " . $_POST['message'] . "<br>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Contact</title>
</head>
<body>
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <textarea name="message" placeholder="Message"></textarea><br>
        <button type="submit">Send</button>
    </form>
</body>
</html>
<?php
include 'database.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $query = "INSERT INTO products(name, price, category)
              VALUES('$name','$price','$category')";

    mysqli_query($conn, $query);

    header("Location:view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<form method="POST">

    <h2>Add Product</h2>

    <input type="text" name="name" placeholder="Product Name" required>

    <input type="number" name="price" placeholder="Price" required>

    <input type="text" name="category" placeholder="Category" required>

    <button class="btn" name="submit">Save Product</button>

</form>

</div>

</body>
</html>

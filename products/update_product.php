<?php
include '../includes/db_connect.php';

$id = $_GET['id'];

$name = $_POST['product_name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$category = $_POST['category'];

mysqli_query($conn, "UPDATE products 
SET product_name='$name', price='$price', stock='$stock', category='$category'
WHERE id=$id");

header("Location: ../products.php");

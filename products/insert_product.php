<?php
include '../includes/db_connect.php';

$name = $_POST['product_name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$category = $_POST['category'];

mysqli_query($conn, "INSERT INTO products(product_name, price, stock, category)
VALUES('$name', '$price', '$stock', '$category')");

header("Location: ../products.php");

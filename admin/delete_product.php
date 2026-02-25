<?php
include("../config/connect.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("location:manage_products.php");
?>
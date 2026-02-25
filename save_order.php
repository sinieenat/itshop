<?php
session_start();
include "config/connect.php";

$total = $_POST['total'];
$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO orders (user_id,total) VALUES ('$user_id','$total')";
mysqli_query($conn,$sql);

$order_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $id => $qty){

    $sql = "SELECT * FROM products WHERE id=$id";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    $price = $row['price'];

    mysqli_query($conn,"INSERT INTO order_items 
        (order_id,product_id,qty,price)
        VALUES ('$order_id','$id','$qty','$price')");
}

unset($_SESSION['cart']);

header("location:thankyou.php");
?>
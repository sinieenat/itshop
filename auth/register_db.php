<?php
include("../config/connect.php");

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users(fullname,username,email,password)
        VALUES('$fullname','$username','$email','$password')";

mysqli_query($conn,$sql);

header("location: ../index.php");
?>
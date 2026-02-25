<?php
session_start();
include("../config/connect.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if($user){

    $_SESSION['user'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];

    // เช็คสิทธิ์
    if($user['role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    }else{
        header("Location: ../user/dashboard.php");
    }

}else{
    echo "<script>
            alert('Username หรือ Password ไม่ถูกต้อง');
            window.location='../index.php';
          </script>";
}
?>
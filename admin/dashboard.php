<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background: linear-gradient(135deg,#6a11cb,#2575fc);
    color:white;
}

.container{
    width:90%;
    margin:auto;
    margin-top:50px;
    text-align:center;
}

.card{
    background:white;
    color:black;
    padding:30px;
    border-radius:15px;
    margin:20px;
    display:inline-block;
    width:250px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

a{
    text-decoration:none;
    color:black;
    font-weight:bold;
}

.logout{
    margin-top:30px;
    display:inline-block;
    padding:10px 20px;
    background:red;
    color:white;
    border-radius:8px;
}
</style>

</head>
<body>

<div class="container">

<h1>👑 Admin Dashboard</h1>
<p>ยินดีต้อนรับ <?php echo $_SESSION['user']; ?></p>

<div class="card">
    <h2>➕ เพิ่มสินค้า</h2>
    <a href="add_product.php">ไปหน้าเพิ่มสินค้า</a>
</div>

<div class="card">
    <h2>📦 จัดการสินค้า</h2>
    <a href="manage_products.php">ไปหน้าจัดการสินค้า</a>
</div>

<br>

<a class="logout" href="../auth/logout.php">ออกจากระบบ</a>

</div>

</body>
</html>
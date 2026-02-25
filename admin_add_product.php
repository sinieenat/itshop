<?php
session_start();
include "config/connect.php";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $description = $_POST['description'];

    $sql = "INSERT INTO products (name, price, image, description)
            VALUES ('$name','$price','$image','$description')";

    mysqli_query($conn,$sql);

    echo "<script>alert('เพิ่มสินค้าสำเร็จ');</script>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin เพิ่มสินค้า</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family: 'Segoe UI', sans-serif;
}

.card{
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}
</style>

</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <h2>📦 Admin เพิ่มสินค้า</h2>
        <hr>

        <form method="post">

            <div class="mb-3">
                <label>ชื่อสินค้า</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ราคา</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ลิงค์รูปภาพ</label>
                <input type="text" name="image" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>รายละเอียดสินค้า</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-success">
                ✅ เพิ่มสินค้า
            </button>

            <a href="shop.php" class="btn btn-primary">
                ← กลับหน้าร้าน
            </a>

        </form>

    </div>

</div>

</body>
</html>
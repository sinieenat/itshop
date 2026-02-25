<?php
include("../config/connect.php");

if(isset($_POST['submit'])){

  $name = $_POST['name'];
  $price = $_POST['price'];

  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  move_uploaded_file($tmp,"../uploads/".$img);

  mysqli_query($conn,"INSERT INTO products(name,price,image)
  VALUES('$name','$price','$img')");

  header("location:manage_products.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="admin-container">

<div style="display:flex;justify-content:space-between;">
  <div class="admin-title">➕ เพิ่มสินค้า</div>
  <a href="manage_products.php" class="admin-btn btn-back">← กลับ</a>
</div>

<form method="post" enctype="multipart/form-data" class="admin-form">

<input type="text" name="name" placeholder="ชื่อสินค้า" required>
<input type="number" name="price" placeholder="ราคา" required>
<input type="file" name="image" required>

<button type="submit" name="submit" class="admin-btn btn-add">
บันทึกสินค้า
</button>

</form>

</div>
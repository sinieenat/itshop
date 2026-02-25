<?php
include("../config/connect.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update'])){

  $name = $_POST['name'];
  $price = $_POST['price'];

  if(!empty($_FILES['image']['name'])){
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp,"../uploads/".$img);

    mysqli_query($conn,"UPDATE products SET
      name='$name',
      price='$price',
      image='$img'
      WHERE id=$id");
  }else{
    mysqli_query($conn,"UPDATE products SET
      name='$name',
      price='$price'
      WHERE id=$id");
  }

  header("location:manage_products.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="admin-container">

<div style="display:flex;justify-content:space-between;">
  <div class="admin-title">✏️ แก้ไขสินค้า</div>
  <a href="manage_products.php" class="admin-btn btn-back">← กลับ</a>
</div>

<form method="post" enctype="multipart/form-data" class="admin-form">

<input type="text" name="name" value="<?= $data['name'] ?>" required>
<input type="number" name="price" value="<?= $data['price'] ?>" required>

<img src="../uploads/<?= $data['image'] ?>" width="120"><br><br>

<input type="file" name="image">

<button type="submit" name="update" class="admin-btn btn-edit">
อัปเดตสินค้า
</button>

</form>

</div>
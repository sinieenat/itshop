<?php
include("../config/connect.php");
$result = mysqli_query($conn,"SELECT * FROM products");
?>

<link rel="stylesheet" href="../css/style.css">

<div class="admin-container">

<div style="display:flex;justify-content:space-between;">
  <div class="admin-title">📦 จัดการสินค้า</div>
  <div>
    <a href="../admin/dashboard.php" class="admin-btn btn-back">← กลับ</a>
    <a href="add_product.php" class="admin-btn btn-add">+ เพิ่มสินค้า</a>
  </div>
</div>

<table class="admin-table">
<tr>
  <th>ID</th>
  <th>ชื่อสินค้า</th>
  <th>ราคา</th>
  <th>รูป</th>
  <th>จัดการ</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['price'] ?> บาท</td>
  <td><img src="../uploads/<?= $row['image'] ?>" width="60"></td>
  <td>
    <a href="edit_product.php?id=<?= $row['id'] ?>" class="admin-btn btn-edit">แก้ไข</a>
    <a href="delete_product.php?id=<?= $row['id'] ?>" 
       class="admin-btn btn-delete"
       onclick="return confirm('ลบสินค้า?')">ลบ</a>
  </td>
</tr>
<?php } ?>

</table>

</div>
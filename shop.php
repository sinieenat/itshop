<?php
session_start();
include "config/connect.php";

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Shop — สินค้าทั้งหมด</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
  <div class="navbar">
    <div class="logo">⚡ IT SHOP</div>
    <div>
      <a href="cart.php"><i class="fa fa-shopping-cart" style="margin-right:6px"></i>ตะกร้า</a>
      <a href="logout.php" class="logout"><i class="fa fa-sign-out-alt" style="margin-right:6px"></i>ออกจากระบบ</a>
    </div>
  </div>

  <div class="page-title">
    <i class="fa fa-microchip" style="color:var(--accent)"></i>
    รายการสินค้าทั้งหมด
  </div>

  <div class="product-grid">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
      <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
      <h3><?php echo htmlspecialchars($row['name']); ?></h3>
      <p><?php echo htmlspecialchars($row['detail']); ?></p>
      <div class="price"><?php echo number_format($row['price']); ?> <span style="font-size:12px;color:var(--text-secondary)">บาท</span></div>
      <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn">
        <i class="fa fa-cart-plus"></i> เพิ่มลงตะกร้า
      </a>
    </div>
    <?php } ?>
  </div>
</div>

</body>
</html>

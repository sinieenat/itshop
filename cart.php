<?php
session_start();
include "config/connect.php";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Shop — ตะกร้าสินค้า</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">

  <div class="navbar">
    <div class="logo">⚡ IT SHOP</div>
    <div>
      <a href="shop.php"><i class="fa fa-store" style="margin-right:6px"></i>หน้าสินค้า</a>
      <a href="logout.php" class="logout"><i class="fa fa-sign-out-alt" style="margin-right:6px"></i>ออกจากระบบ</a>
    </div>
  </div>

  <div class="page-title">
    <i class="fa fa-shopping-cart" style="color:var(--accent)"></i>
    ตะกร้าสินค้า
  </div>

<?php
$total = 0;
$has_items = !empty($_SESSION['cart']);

if($has_items):
?>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>สินค้า</th>
          <th>ราคา/ชิ้น</th>
          <th>จำนวน</th>
          <th>รวม</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach($_SESSION['cart'] as $id => $qty){
            $sql = "SELECT * FROM products WHERE id=$id";
            $result = mysqli_query($conn,$sql);
            $row = mysqli_fetch_assoc($result);
            $sum = $row['price'] * $qty;
            $total += $sum;
        ?>
        <tr>
          <td><strong><?= htmlspecialchars($row['name']); ?></strong></td>
          <td><?= number_format($row['price']); ?> บาท</td>
          <td>
            <span style="background:rgba(0,212,255,0.1);color:var(--accent);padding:4px 12px;border-radius:20px;font-weight:600">
              <?= $qty; ?>
            </span>
          </td>
          <td style="color:var(--accent);font-weight:600"><?= number_format($sum); ?> บาท</td>
        </tr>
        <?php } ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3" style="color:var(--text-secondary);font-weight:600;padding:16px 18px">รวมทั้งหมด</td>
          <td style="color:var(--accent);font-family:'Orbitron',monospace;font-size:16px;font-weight:700;padding:16px 18px"><?= number_format($total); ?> บาท</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="cart-actions">
    <a href="shop.php" class="btn btn-secondary">
      <i class="fa fa-arrow-left"></i> ซื้อสินค้าเพิ่ม
    </a>
    <a href="checkout.php" class="btn">
      <i class="fa fa-credit-card"></i> ไปชำระเงิน
    </a>
  </div>

<?php else: ?>
  <div class="table-container">
    <div class="empty-state">
      <div class="empty-icon">🛒</div>
      <p>ยังไม่มีสินค้าในตะกร้า</p>
      <a href="shop.php" class="btn"><i class="fa fa-store"></i> เลือกดูสินค้า</a>
    </div>
  </div>
<?php endif; ?>

</div>
</body>
</html>

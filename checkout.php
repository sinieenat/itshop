<?php
session_start();
include "config/connect.php";

$total = 0;
if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $id => $qty){
        $sql = "SELECT * FROM products WHERE id=$id";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);
        $sum = $row['price'] * $qty;
        $total += $sum;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IT Shop — ชำระเงิน</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="form-container" style="align-items:center">
  <div class="form-box" style="max-width:420px;text-align:center">

    <div style="font-size:48px;margin-bottom:12px">💳</div>
    <h3 style="text-align:center">ชำระเงิน</h3>

    <div style="background:rgba(0,212,255,0.06);border:1px solid var(--border);border-radius:var(--radius-sm);padding:20px;margin:20px 0">
      <div style="color:var(--text-secondary);font-size:13px;margin-bottom:8px;letter-spacing:1px;text-transform:uppercase">ยอดรวมทั้งสิ้น</div>
      <div style="font-family:'Orbitron',monospace;font-size:28px;font-weight:700;color:var(--accent);text-shadow:0 0 20px rgba(0,212,255,0.4)">
        <?php echo number_format($total); ?>
        <span style="font-size:14px;color:var(--text-secondary)">บาท</span>
      </div>
    </div>

    <form action="save_order.php" method="post">
      <input type="hidden" name="total" value="<?php echo $total; ?>">
      <button type="submit" class="btn" style="width:100%;padding:14px;font-size:15px;border:none;cursor:pointer">
        <i class="fa fa-check-circle"></i> ยืนยันการสั่งซื้อ
      </button>
    </form>

    <a href="cart.php" class="back-link"><i class="fa fa-arrow-left" style="margin-right:6px"></i>กลับตะกร้าสินค้า</a>

  </div>
</div>

</body>
</html>

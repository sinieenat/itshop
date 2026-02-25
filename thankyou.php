<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IT Shop — สั่งซื้อสำเร็จ</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div style="display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;position:relative;z-index:1">
  <div class="form-box" style="text-align:center;max-width:460px">
    <div style="font-size:64px;margin-bottom:16px;animation:pulse 2s infinite">✅</div>
    <div style="font-family:'Orbitron',monospace;font-size:22px;font-weight:700;background:var(--accent-grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px;letter-spacing:1px">สั่งซื้อสำเร็จ!</div>
    <p style="color:var(--text-secondary);margin-bottom:28px;font-size:15px">ขอบคุณสำหรับการสั่งซื้อ เราจะดำเนินการจัดส่งให้เร็วที่สุด</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="shop.php" class="btn"><i class="fa fa-store"></i> ซื้อสินค้าต่อ</a>
      <a href="logout.php" class="btn" style="background:var(--glass);border:1px solid var(--border);color:var(--text-secondary)">
        <i class="fa fa-sign-out-alt"></i> ออกจากระบบ
      </a>
    </div>
  </div>
</div>
</body>
</html>

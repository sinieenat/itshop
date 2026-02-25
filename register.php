<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Shop — สมัครสมาชิก</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="form-container">
  <div class="form-box">

    <div style="font-family:'Orbitron',monospace;font-size:22px;font-weight:900;text-align:center;background:var(--accent-grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:3px;margin-bottom:6px">IT SHOP</div>
    <h3 style="text-align:center;margin-bottom:24px">สมัครสมาชิก</h3>

    <form action="auth/register_db.php" method="POST">

      <label>ชื่อ-นามสกุล</label>
      <div class="input-group">
        <input class="form-input" name="fullname" placeholder="ชื่อ นามสกุล" required style="padding:12px 14px">
      </div>

      <label>ชื่อผู้ใช้งาน</label>
      <input name="username" placeholder="Username" required>

      <label>อีเมล</label>
      <input type="email" name="email" placeholder="email@example.com" required>

      <label>รหัสผ่าน</label>
      <input type="password" name="password" placeholder="รหัสผ่านอย่างน้อย 6 ตัว" required>

      <button type="submit" class="btn">
        <i class="fa fa-user-plus"></i> สมัครสมาชิก
      </button>

    </form>

    <a href="index.php" class="back-link"><i class="fa fa-arrow-left" style="margin-right:6px"></i>กลับหน้าเข้าสู่ระบบ</a>

  </div>
</div>

</body>
</html>

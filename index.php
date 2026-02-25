<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IT Shop — เข้าสู่ระบบ</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="login-container">
  <div class="login-box">

    <div class="login-logo">IT SHOP</div>
    <h2>ยินดีต้อนรับ</h2>
    <p class="subtitle">เข้าสู่ระบบเพื่อช้อปปิ้งกับเรา</p>

    <form action="auth/login.php" method="post">

      <div class="input-group">
        <i class="fa fa-user input-icon"></i>
        <input type="text" name="username" placeholder="ชื่อผู้ใช้งาน" required>
      </div>

      <div class="input-group">
        <i class="fa fa-lock input-icon"></i>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
      </div>

      <button type="submit">
        <i class="fa fa-sign-in-alt" style="margin-right:8px"></i>เข้าสู่ระบบ
      </button>

    </form>

    <a href="register.php" class="register-link">ยังไม่มีบัญชี? <span>สมัครสมาชิกฟรี</span></a>

  </div>
</div>

</body>
</html>

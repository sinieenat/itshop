<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Shop — Dashboard</title>

    <!-- Shared project CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Extra fonts & icons -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ── Override body for centered layout ── */
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }

        /* ── Floating blobs (layered over grid bg) ── */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            pointer-events: none;
            animation: blobDrift 10s ease-in-out infinite alternate;
            z-index: 0;
        }
        .blob-1 {
            width: 380px; height: 380px;
            top: -100px; left: -80px;
            background: radial-gradient(circle, rgba(0,212,255,0.12), rgba(124,58,237,0.08));
            animation-duration: 12s;
        }
        .blob-2 {
            width: 280px; height: 280px;
            bottom: -60px; right: -60px;
            background: radial-gradient(circle, rgba(124,58,237,0.1), rgba(0,212,255,0.06));
            animation-duration: 9s;
            animation-delay: -4s;
        }
        @keyframes blobDrift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(20px, 15px) scale(1.05); }
        }

        /* ── Sparkles ── */
        .sparkle {
            position: fixed;
            pointer-events: none;
            color: var(--accent);
            animation: twinkle 3s ease-in-out infinite;
            opacity: 0.4;
            z-index: 0;
        }
        .sparkle:nth-child(1){ top:10%; left:7%;  font-size:12px; animation-delay:0s; }
        .sparkle:nth-child(2){ top:18%; right:9%; font-size:16px; animation-delay:.8s; }
        .sparkle:nth-child(3){ bottom:22%; left:10%; font-size:10px; animation-delay:1.5s; }
        .sparkle:nth-child(4){ bottom:14%; right:7%; font-size:20px; animation-delay:2.2s; }
        @keyframes twinkle {
            0%,100% { transform: scale(1) rotate(0deg);   opacity: 0.35; }
            50%      { transform: scale(1.5) rotate(20deg); opacity: 0.8; }
        }

        /* ── Dashboard card ── */
        .dash-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 430px;
            background: var(--bg-card, rgba(13,15,30,0.9));
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 0 0 1px rgba(0,212,255,0.06),
                        0 32px 80px rgba(0,0,0,0.6),
                        var(--shadow-glow);
            animation: cardPop 0.65s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes cardPop {
            from { opacity: 0; transform: scale(0.88) translateY(30px); }
            to   { opacity: 1; transform: scale(1)    translateY(0); }
        }

        /* Gradient top bar */
        .card-topbar {
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--accent), #c084fc, var(--accent), transparent);
            animation: shimmer 3s linear infinite;
            background-size: 200% 100%;
        }
        @keyframes shimmer {
            0%   { background-position: -100% 0; }
            100% { background-position:  200% 0; }
        }

        /* ── Card header ── */
        .card-header {
            padding: 36px 36px 24px;
            text-align: center;
        }

        /* Badge */
        .shop-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: rgba(0,212,255,0.08);
            border: 1px solid var(--border);
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 24px;
            font-family: 'Nunito', sans-serif;
        }

        /* Avatar */
        .avatar-wrap {
            position: relative;
            width: 86px; height: 86px;
            margin: 0 auto 18px;
        }

        .avatar-ring {
            width: 86px; height: 86px;
            border-radius: 50%;
            padding: 3px;
            background: conic-gradient(from 0deg, var(--accent), #c084fc, #60a5fa, var(--accent));
            animation: rotateSlow 6s linear infinite;
            box-shadow: 0 0 28px rgba(0,212,255,0.3);
        }

        .avatar-inner {
            width: 100%; height: 100%;
            border-radius: 50%;
            background: #0d0f1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        @keyframes rotateSlow {
            to { transform: rotate(360deg); }
        }

        /* Online dot */
        .online-dot {
            position: absolute;
            bottom: 4px; right: 4px;
            width: 16px; height: 16px;
            background: #34d399;
            border-radius: 50%;
            border: 2.5px solid #0d0f1e;
            animation: onlinePulse 2s ease-in-out infinite;
        }
        @keyframes onlinePulse {
            0%,100% { box-shadow: 0 0 0 3px rgba(52,211,153,0.2); }
            50%      { box-shadow: 0 0 0 7px rgba(52,211,153,0.05); }
        }

        /* Greeting */
        .greeting-lbl {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 5px;
            letter-spacing: 0.5px;
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
        }

        .username-display {
            font-family: 'Nunito', sans-serif;
            font-size: 24px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--accent), #c084fc, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .welcome-sub {
            font-size: 13px;
            color: var(--text-secondary);
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
        }

        /* Divider */
        .card-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 36px;
            margin-bottom: 20px;
        }
        .card-divider::before,
        .card-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border), transparent);
        }
        .card-divider span {
            font-size: 12px;
            color: var(--accent);
            opacity: 0.6;
        }

        /* ── Action buttons ── */
        .dash-actions {
            padding: 0 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .dash-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 18px;
            border-radius: 16px;
            text-decoration: none;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 15px;
            border: 1px solid transparent;
            transition: transform 0.22s cubic-bezier(0.34,1.56,0.64,1),
                        box-shadow 0.2s ease,
                        background 0.2s ease;
            position: relative;
            overflow: hidden;
            animation: btnSlide 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }

        .dash-btn:nth-child(1) { animation-delay: 0.15s; }
        .dash-btn:nth-child(2) { animation-delay: 0.25s; }
        .dash-btn:nth-child(3) { animation-delay: 0.35s; }

        @keyframes btnSlide {
            from { opacity: 0; transform: translateX(-16px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* Shine sweep */
        .dash-btn::after {
            content: '';
            position: absolute;
            top: 0; left: -80%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transform: skewX(-18deg);
            transition: left 0.5s ease;
        }
        .dash-btn:hover::after { left: 140%; }

        .dash-btn:hover { transform: translateX(4px) scale(1.01); }
        .dash-btn:active { transform: scale(0.98); }

        .btn-icon-box {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .dash-btn:hover .btn-icon-box { transform: scale(1.12) rotate(-5deg); }

        .btn-label { flex: 1; }
        .btn-label-main  { display: block; font-size: 15px; }
        .btn-label-sub   { display: block; font-size: 11px; font-weight: 600; opacity: 0.6; margin-top: 1px; }

        .btn-chevron {
            color: currentColor;
            opacity: 0.5;
            font-size: 12px;
            transition: transform 0.2s ease, opacity 0.2s;
        }
        .dash-btn:hover .btn-chevron { transform: translateX(3px); opacity: 0.9; }

        /* Shop button */
        .btn-shop {
            background: linear-gradient(135deg, rgba(0,212,255,0.12), rgba(124,58,237,0.12));
            border-color: var(--border);
            color: var(--text-primary);
        }
        .btn-shop .btn-icon-box { background: rgba(0,212,255,0.12); }
        .btn-shop:hover {
            background: linear-gradient(135deg, rgba(0,212,255,0.2), rgba(124,58,237,0.18));
            border-color: var(--border-hover);
            box-shadow: 0 8px 24px rgba(0,212,255,0.15);
            color: var(--text-primary);
        }

        /* Cart button */
        .btn-cart {
            background: linear-gradient(135deg, rgba(192,132,252,0.12), rgba(96,165,250,0.1));
            border-color: rgba(192,132,252,0.2);
            color: var(--text-primary);
        }
        .btn-cart .btn-icon-box { background: rgba(192,132,252,0.12); }
        .btn-cart:hover {
            background: linear-gradient(135deg, rgba(192,132,252,0.22), rgba(96,165,250,0.18));
            border-color: rgba(192,132,252,0.5);
            box-shadow: 0 8px 24px rgba(192,132,252,0.2);
            color: var(--text-primary);
        }

        /* Logout button */
        .btn-logout {
            background: rgba(255,255,255,0.03);
            border-color: rgba(255,75,110,0.15);
            color: var(--text-secondary);
        }
        .btn-logout .btn-icon-box { background: rgba(255,75,110,0.08); }
        .btn-logout:hover {
            background: rgba(255,75,110,0.08);
            border-color: rgba(255,75,110,0.4);
            color: #ff4b6e;
            box-shadow: 0 8px 20px rgba(255,75,110,0.15);
        }

        /* ── Footer ── */
        .card-foot {
            text-align: center;
            padding-bottom: 24px;
            font-size: 12px;
            color: var(--text-secondary);
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
        }
        .card-foot .heart { color: #f472b6; }
    </style>
</head>
<body>

<!-- Blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- Sparkles -->
<div class="sparkle">✦</div>
<div class="sparkle">✧</div>
<div class="sparkle">✦</div>
<div class="sparkle">✨</div>

<!-- Dashboard Card -->
<div class="dash-card">

    <div class="card-topbar"></div>

    <div class="card-header">
        <div class="shop-badge">
            <i class="fa fa-bolt"></i> IT SHOP
        </div>

        <div class="avatar-wrap">
            <div class="avatar-ring">
                <div class="avatar-inner">🛍️</div>
            </div>
            <div class="online-dot"></div>
        </div>

        <div class="greeting-lbl">สวัสดีคุณ 👋</div>
        <div class="username-display"><?php echo htmlspecialchars($user); ?></div>
        <div class="welcome-sub">ยินดีต้อนรับกลับมา ✨</div>
    </div>

    <div class="card-divider">
        <span>✦</span>
    </div>

    <div class="dash-actions">

        <a href="../shop.php" class="dash-btn btn-shop">
            <div class="btn-icon-box">🛒</div>
            <div class="btn-label">
                <span class="btn-label-main">เลือกสินค้า</span>
                <span class="btn-label-sub">ดูสินค้าทั้งหมด</span>
            </div>
            <i class="fa fa-chevron-right btn-chevron"></i>
        </a>

        <a href="../cart.php" class="dash-btn btn-cart">
            <div class="btn-icon-box">📦</div>
            <div class="btn-label">
                <span class="btn-label-main">ตะกร้าสินค้า</span>
                <span class="btn-label-sub">ดูรายการที่เลือกไว้</span>
            </div>
            <i class="fa fa-chevron-right btn-chevron"></i>
        </a>

        <a href="../auth/logout.php" class="dash-btn btn-logout">
            <div class="btn-icon-box">🚪</div>
            <div class="btn-label">
                <span class="btn-label-main">ออกจากระบบ</span>
                <span class="btn-label-sub">Logout</span>
            </div>
            <i class="fa fa-chevron-right btn-chevron"></i>
        </a>

    </div>

    <div class="card-foot">
        Made with <span class="heart">♥</span> by IT Shop
    </div>

</div>

</body>
</html>
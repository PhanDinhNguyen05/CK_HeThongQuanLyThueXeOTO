<?php
$user = currentUser();
$flash = getFlash();
$curCtrl = $_GET['controller'] ?? 'staff';
$curAct = $_GET['action'] ?? 'dashboard';
$isAdmin = ($user['VaiTro'] ?? '') === 'Quản trị viên';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'AUK Management') ?></title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
<?php if ($flash): ?>
  <div class="toast-stack">
    <div class="toast toast-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
  </div>
<?php endif; ?>

<div class="dashboard-shell">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <a href="<?= url('home', 'index') ?>" style="color:#fff;text-decoration:none;display:flex;align-items:center;gap:10px;">
        <span style="color:#b69a65;font-size:22px;">✺</span>
        <div>
          <strong style="letter-spacing:1px;">AUK CAR RENTAL</strong>
          <div style="font-size:11px;color:#b69a65;margin-top:2px;"><?= e($user['VaiTro'] ?? '') ?></div>
        </div>
      </a>
    </div>

    <div class="sidebar-user" style="padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.08);font-size:13px;color:#e5e2d8;">
      <div><strong><?= e($user['HoTen'] ?? '') ?></strong></div>
      <div style="font-size:11.5px;color:#9d9b92;">Tài khoản: <?= e($user['TenDN'] ?? '') ?></div>
    </div>

    <nav class="sidebar-nav">
      <?php if ($isAdmin): ?>
        <a href="<?= url('admin', 'dashboard') ?>" class="<?= $curCtrl === 'admin' && $curAct === 'dashboard' ? 'active' : '' ?>">📊 Tổng quan hệ thống</a>
        <a href="<?= url('admin', 'employees') ?>" class="<?= $curCtrl === 'admin' && $curAct === 'employees' ? 'active' : '' ?>">👥 Quản lý nhân viên</a>
      <?php else: ?>
        <a href="<?= url('staff', 'dashboard') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'dashboard' ? 'active' : '' ?>">📊 Tổng quan cửa hàng</a>
        <a href="<?= url('staff', 'bookings') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'bookings' ? 'active' : '' ?>">📋 Xử lý đơn đặt xe</a>
        <a href="<?= url('staff', 'createRental') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'createRental' ? 'active' : '' ?>">📝 Thuê xe &amp; Lập hợp đồng</a>
        <a href="<?= url('staff', 'returnCar') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'returnCar' ? 'active' : '' ?>">🔑 Xử lý trả xe</a>
        <a href="<?= url('staff', 'penalties') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'penalties' ? 'active' : '' ?>">⚠️ Lập khoản phạt</a>
        <a href="<?= url('staff', 'extensions') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'extensions' ? 'active' : '' ?>">⏱️ Xét duyệt gia hạn</a>
        <a href="<?= url('staff', 'carModels') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'carModels' ? 'active' : '' ?>">🚘 Quản lý mẫu xe</a>
        <a href="<?= url('staff', 'cars') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'cars' ? 'active' : '' ?>">🚗 Quản lý danh sách xe</a>
        <a href="<?= url('staff', 'operations') ?>" class="<?= $curCtrl === 'staff' && $curAct === 'operations' ? 'active' : '' ?>">🔧 Bảo dưỡng &amp; Sự cố</a>
      <?php endif; ?>
      <hr style="border:none;border-top:1px solid rgba(255,255,255,.08);margin:12px 0;">
      <a href="<?= url('home', 'index') ?>">🏠 Về trang chủ</a>
      <a href="<?= url('auth', 'logout') ?>" style="color:#f28b82;">🚪 Đăng xuất</a>
    </nav>
  </aside>

  <main class="dashboard-main">
    <?= $content ?>
  </main>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>

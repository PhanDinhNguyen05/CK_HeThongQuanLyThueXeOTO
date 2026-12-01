<?php
$activeEmployees = count(array_filter($employees, fn($e) => $e['TrangThai'] === 'Đang làm việc'));
?>
<div class="page-header">
  <div>
    <span class="eyebrow">CỔNG QUẢN TRỊ VIÊN AUK</span>
    <h1>Tổng quan hệ thống</h1>
    <p>Quản lý nhân sự, tài khoản truy cập và theo dõi quy mô vận hành của AUK Car Rental.</p>
  </div>
  <a href="<?= url('admin', 'employees') ?>" class="button button-gold button-sm">Quản lý nhân viên</a>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Nhân viên đang làm việc</div>
    <div class="stat-value"><?= $activeEmployees ?> / <?= count($employees) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Tài khoản hệ thống</div>
    <div class="stat-value"><?= count($accounts) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Khách hàng đăng ký</div>
    <div class="stat-value"><?= (int)($stats['totalCustomers'] ?? 0) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Tổng số xe / Hợp đồng</div>
    <div class="stat-value"><?= (int)($stats['totalCars'] ?? 0) ?> / <?= (int)($stats['totalContracts'] ?? 0) ?></div>
  </div>
</div>

<div class="card">
  <h3 class="card-title">Danh sách tài khoản hệ thống</h3>
  <div class="table-wrap">
    <table class="auk-table">
      <thead>
        <tr><th>Tên đăng nhập</th><th>Vai trò</th><th>Mã liên kết</th><th>Số lần sai</th><th>Trạng thái</th></tr>
      </thead>
      <tbody>
        <?php foreach ($accounts as $a): ?>
          <tr>
            <td><strong><?= e($a['TenDN']) ?></strong></td>
            <td><?= e($a['VaiTro']) ?></td>
            <td><?= e($a['MaKH'] ?: $a['MaNV'] ?: '—') ?></td>
            <td><?= (int)$a['SoLanDangNhapSai'] ?></td>
            <td><?= renderStatusBadge($a['TrangThaiTaiKhoan']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

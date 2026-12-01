<?php
$readyCars = count(array_filter($cars, fn($c) => $c['TrangThai'] === 'Sẵn sàng'));
$pendingBookings = count(array_filter($bookings, fn($b) => $b['TrangThai'] === 'Chờ xác nhận'));
$activeContracts = count(array_filter($contracts, fn($c) => $c['TrangThaiHopDong'] === 'Đang thuê'));
$pendingExt = count(array_filter($extensions, fn($r) => $r['TrangThai'] === 'Chờ xét duyệt'));
?>
<div class="page-header">
  <div>
    <span class="eyebrow">CỔNG NHÂN VIÊN CỬA HÀNG</span>
    <h1>Tổng quan vận hành</h1>
    <p>Theo dõi nhanh tình trạng đội xe, đơn đặt chờ duyệt, hợp đồng đang thuê và yêu cầu gia hạn.</p>
  </div>
  <a href="<?= url('staff', 'createRental') ?>" class="button button-gold button-sm">+ Lập hợp đồng thuê</a>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Xe sẵn sàng / Tổng xe</div>
    <div class="stat-value"><?= $readyCars ?> / <?= count($cars) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Đơn đặt chờ xác nhận</div>
    <div class="stat-value"><?= $pendingBookings ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Hợp đồng đang thuê</div>
    <div class="stat-value"><?= $activeContracts ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Yêu cầu gia hạn chờ duyệt</div>
    <div class="stat-value"><?= $pendingExt ?></div>
  </div>
</div>

<div class="card">
  <h3 class="card-title">Đơn đặt xe gần đây</h3>
  <div class="table-wrap">
    <table class="auk-table">
      <thead>
        <tr><th>Mã đơn</th><th>Khách hàng</th><th>Mẫu xe</th><th>Nhận – Trả</th><th>Tổng dự kiến</th><th>Trạng thái</th></tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($bookings, 0, 8) as $b): ?>
          <tr>
            <td><strong><?= e($b['MaDD']) ?></strong></td>
            <td><?= e($b['HoVaTen'] ?: $b['MaKH']) ?></td>
            <td><?= e($b['TenMauXe'] ?: $b['MaMauXe']) ?></td>
            <td><?= formatDate($b['NgayNhan']) ?> → <?= formatDate($b['NgayTra']) ?></td>
            <td><?= formatCurrency($b['TongGia']) ?></td>
            <td><?= renderStatusBadge($b['TrangThai']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="page-header">
  <div>
    <span class="eyebrow">XỬ LÝ ĐƠN ĐẶT XE</span>
    <h1>Quản lý &amp; Xử lý đơn đặt xe</h1>
    <p>Kiểm tra tình trạng xe, điều kiện thuê và xác nhận hoặc từ chối đơn đặt xe của khách hàng.</p>
  </div>
</div>

<form class="card filter-bar" method="GET" action="index.php">
  <input type="hidden" name="controller" value="staff">
  <input type="hidden" name="action" value="bookings">
  <input type="text" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm theo mã đơn hoặc tên khách hàng...">
  <select name="status">
    <?php foreach (['Tất cả', 'Chờ xác nhận', 'Đã xác nhận', 'Đã thực hiện', 'Từ chối', 'Đã hủy'] as $st): ?>
      <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="button button-gold button-sm">Lọc</button>
  <a href="<?= url('staff', 'bookings') ?>" class="button button-light button-sm">Đặt lại</a>
</form>

<div class="card">
  <?php if (empty($bookings)): ?>
    <div style="text-align:center;padding:28px;color:#77766e;">Không có đơn đặt xe nào phù hợp.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="auk-table">
        <thead>
          <tr><th>Mã đơn</th><th>Khách hàng</th><th>Mẫu xe</th><th>Ngày nhận – Trả</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td><strong><?= e($b['MaDD']) ?></strong></td>
              <td><?= e($b['HoVaTen']) ?><br><small style="color:#77766e;"><?= e($b['DienThoai']) ?></small></td>
              <td><?= e($b['TenMauXe']) ?></td>
              <td><?= formatDate($b['NgayNhan']) ?> → <?= formatDate($b['NgayTra']) ?></td>
              <td><?= formatCurrency($b['TongGia']) ?></td>
              <td><?= renderStatusBadge($b['TrangThai']) ?><?php if (!empty($b['LyDo'])): ?><br><small style="color:#77766e;"><?= e($b['LyDo']) ?></small><?php endif; ?></td>
              <td>
                <?php if ($b['TrangThai'] === 'Chờ xác nhận'): ?>
                  <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                    <form method="POST" action="<?= url('staff', 'processBooking') ?>">
                      <input type="hidden" name="MaDD" value="<?= e($b['MaDD']) ?>">
                      <input type="hidden" name="decision" value="approve">
                      <button type="submit" class="button button-gold button-sm">Xác nhận</button>
                    </form>
                    <form method="POST" action="<?= url('staff', 'processBooking') ?>" style="display:flex;gap:4px;">
                      <input type="hidden" name="MaDD" value="<?= e($b['MaDD']) ?>">
                      <input type="hidden" name="decision" value="reject">
                      <input type="text" name="LyDo" placeholder="Lý do từ chối..." required style="padding:5px 8px;font-size:12px;width:140px;">
                      <button type="submit" class="button button-danger button-sm">Từ chối</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span style="color:#8e8c84;font-size:12.5px;">Đã xử lý</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

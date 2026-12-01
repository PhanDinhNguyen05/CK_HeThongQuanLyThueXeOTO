<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap">
    <div class="page-header">
      <div>
        <span class="eyebrow">AUK CAR RENTAL</span>
        <h1>Đơn đặt xe của tôi</h1>
        <p>Theo dõi trạng thái đơn đặt xe, hủy đặt xe hoặc gửi yêu cầu gia hạn đặt chỗ.</p>
      </div>
      <a href="<?= url('customer', 'booking') ?>" class="button button-gold button-sm">+ Đặt xe mới</a>
    </div>

    <div class="card">
      <h3 class="card-title">Danh sách đơn đặt xe</h3>
      <?php if (empty($bookings)): ?>
        <div style="text-align:center;padding:32px;color:#77766e;">
          Bạn chưa có đơn đặt xe nào. <a href="<?= url('customer', 'booking') ?>" style="color:#b69a65;font-weight:600;">Đặt thuê xe ngay</a>
        </div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="auk-table">
            <thead>
              <tr>
                <th>Mã đơn</th>
                <th>Mẫu xe</th>
                <th>Ngày nhận</th>
                <th>Ngày trả</th>
                <th>Tổng dự kiến</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($bookings as $b): ?>
                <tr>
                  <td><strong><?= e($b['MaDD']) ?></strong></td>
                  <td><?= e($b['TenMauXe'] ?: $b['MaMauXe']) ?></td>
                  <td><?= formatDate($b['NgayNhan']) ?></td>
                  <td><?= formatDate($b['NgayTra']) ?></td>
                  <td><?= formatCurrency($b['TongGia']) ?></td>
                  <td><?= renderStatusBadge($b['TrangThai']) ?></td>
                  <td>
                    <a href="<?= url('customer', 'myBookings', ['id' => $b['MaDD']]) ?>" class="button button-dark button-sm">Xem chi tiết</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($selected): ?>
      <?php $canModify = in_array($selected['TrangThai'], ['Chờ xác nhận', 'Đã xác nhận'], true); ?>
      <div class="card">
        <h3 class="card-title">Chi tiết đơn đặt xe <?= e($selected['MaDD']) ?></h3>
        <div class="detail-kv" style="margin-bottom:18px;">
          <div class="detail-kv-item"><label>Mã đơn</label><div><?= e($selected['MaDD']) ?></div></div>
          <div class="detail-kv-item"><label>Mẫu xe</label><div><?= e($selected['TenMauXe'] ?: $selected['MaMauXe']) ?></div></div>
          <div class="detail-kv-item"><label>Ngày nhận – Ngày trả</label><div><?= formatDate($selected['NgayNhan']) ?> → <?= formatDate($selected['NgayTra']) ?></div></div>
          <div class="detail-kv-item"><label>Trạng thái</label><div><?= renderStatusBadge($selected['TrangThai']) ?></div></div>
          <div class="detail-kv-item"><label>Ghi chú / Lý do</label><div><?= e($selected['LyDo'] ?: 'Không có') ?></div></div>
        </div>

        <?php if ($canModify): ?>
          <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <form method="POST" action="<?= url('customer', 'cancelBooking') ?>" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt xe <?= e($selected['MaDD']) ?>?');">
              <input type="hidden" name="MaDD" value="<?= e($selected['MaDD']) ?>">
              <button type="submit" class="button button-danger button-sm">Hủy đặt xe</button>
            </form>

            <button type="button" class="button button-gold button-sm" onclick="openModal('extendBookingModal')">Yêu cầu gia hạn đặt chỗ</button>
          </div>

          <div id="extendBookingModal" class="modal-backdrop" style="display:none;">
            <div class="modal-box">
              <h3 style="margin-top:0;">Yêu cầu gia hạn đơn <?= e($selected['MaDD']) ?></h3>
              <p style="font-size:13.5px;color:#77766e;">Ngày trả hiện tại: <strong><?= formatDate($selected['NgayTra']) ?></strong></p>
              <form method="POST" action="<?= url('customer', 'extendBooking') ?>">
                <input type="hidden" name="MaDD" value="<?= e($selected['MaDD']) ?>">
                <label class="field">
                  <span>Ngày trả mới đề nghị <em>*</em></span>
                  <input type="date" name="NgayTraMoi" min="<?= e($selected['NgayTra']) ?>" required>
                </label>
                <label class="field">
                  <span>Lý do gia hạn</span>
                  <textarea name="LyDo" placeholder="Nhập lý do muốn gia hạn..."></textarea>
                </label>
                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px;">
                  <button type="button" class="button button-light button-sm" onclick="closeModal('extendBookingModal')">Đóng</button>
                  <button type="submit" class="button button-gold button-sm">Gửi yêu cầu</button>
                </div>
              </form>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

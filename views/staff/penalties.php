<div class="page-header">
  <div>
    <span class="eyebrow">LẬP KHOẢN PHẠT</span>
    <h1>Quản lý &amp; Lập khoản phạt</h1>
    <p>Xác định, thông báo và ghi nhận khoản phạt hoặc phí phát sinh liên quan đến hợp đồng thuê xe.</p>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <form class="card" method="POST" action="<?= url('staff', 'penalties') ?>">
    <h3 class="card-title">Lập khoản phạt mới</h3>
    <label class="field">
      <span>Chọn hợp đồng thuê xe <em>*</em></span>
      <select name="MaHD" required>
        <?php foreach ($contracts as $c): ?>
          <option value="<?= e($c['MaHD']) ?>"><?= e($c['MaHD']) ?> (<?= e($c['SoHD']) ?>) — <?= e($c['HoVaTen']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label class="field">
      <span>Loại vi phạm / Phí phát sinh <em>*</em></span>
      <select name="LoaiViPham">
        <option value="Trả xe trễ hạn">Trả xe trễ hạn</option>
        <option value="Thiếu nhiên liệu">Thiếu nhiên liệu</option>
        <option value="Hư hỏng nội thất / xe">Hư hỏng nội thất / xe</option>
        <option value="Mất chìa khóa">Mất chìa khóa</option>
        <option value="Vi phạm giao thông">Vi phạm giao thông</option>
      </select>
    </label>

    <label class="field">
      <span>Mô tả căn cứ vi phạm <em>*</em></span>
      <textarea name="MoTa" placeholder="Nhập chi tiết vi phạm..." required></textarea>
    </label>

    <label class="field">
      <span>Số tiền phạt (VNĐ) <em>*</em></span>
      <input type="number" name="SoTienPhat" value="500000" min="1000" step="50000" required>
    </label>

    <button type="submit" class="button button-gold">Lập khoản phạt</button>
  </form>

  <div class="card">
    <h3 class="card-title">Danh sách khoản phạt</h3>
    <?php if (empty($penalties)): ?>
      <p style="color:#77766e;">Chưa có khoản phạt nào.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="auk-table">
          <thead>
            <tr><th>Mã phạt</th><th>Hợp đồng / KH</th><th>Loại &amp; Mô tả</th><th>Số tiền</th><th>Trạng thái</th></tr>
          </thead>
          <tbody>
            <?php foreach ($penalties as $p): ?>
              <tr>
                <td><strong><?= e($p['MaKhoanPhat']) ?></strong><br><small><?= formatDate($p['NgayPhat']) ?></small></td>
                <td><?= e($p['MaHD']) ?><br><small><?= e($p['HoVaTen']) ?></small></td>
                <td><strong><?= e($p['LoaiViPham']) ?></strong><br><small style="color:#77766e;"><?= e($p['MoTa']) ?></small></td>
                <td><?= formatCurrency($p['SoTienPhat']) ?></td>
                <td><?= renderStatusBadge($p['TrangThaiThanhToan']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

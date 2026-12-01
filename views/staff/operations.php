<div class="page-header">
  <div>
    <span class="eyebrow">BẢO DƯỠNG &amp; SỰ CỐ</span>
    <h1>Quản lý bảo dưỡng &amp; Xử lý sự cố</h1>
    <p>Ghi nhận lịch sử bảo dưỡng định kỳ và tiếp nhận xử lý sự cố phát sinh trong quá trình thuê xe.</p>
  </div>
</div>

<div style="display:flex;gap:10px;margin-bottom:18px;">
  <a href="<?= url('staff', 'operations', ['tab' => 'maintenance']) ?>" class="button <?= $tab === 'maintenance' ? 'button-gold' : 'button-light' ?> button-sm">Bảo dưỡng xe</a>
  <a href="<?= url('staff', 'operations', ['tab' => 'incident']) ?>" class="button <?= $tab === 'incident' ? 'button-gold' : 'button-light' ?> button-sm">Xử lý sự cố</a>
</div>

<?php if ($tab === 'maintenance'): ?>
  <div class="grid-2" style="align-items:start;">
    <form class="card" method="POST" action="<?= url('staff', 'operations') ?>">
      <input type="hidden" name="tab" value="maintenance">
      <h3 class="card-title">Ghi nhận bảo dưỡng mới</h3>
      <label class="field">
        <span>Chọn xe <em>*</em></span>
        <select name="MaXe" required>
          <?php foreach ($cars as $c): ?>
            <option value="<?= e($c['MaXe']) ?>"><?= e($c['MaXe']) ?> — <?= e($c['BienSo']) ?> (<?= e($c['TenMauXe']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">
        <span>Nội dung bảo dưỡng <em>*</em></span>
        <textarea name="NoiDungBaoDuong" placeholder="VD: Thay nhớt, kiểm tra phanh, lọc gió..." required></textarea>
      </label>
      <label class="field">
        <span>Phí bảo dưỡng (VNĐ) <em>*</em></span>
        <input type="number" name="PhiBaoDuong" value="500000" min="0" step="50000" required>
      </label>
      <label class="field">
        <span>Số chứng từ</span>
        <input type="text" name="SoChungTu" placeholder="Để trống sẽ tự sinh mã chứng từ">
      </label>
      <button type="submit" class="button button-gold">Lưu phiếu bảo dưỡng</button>
    </form>

    <div class="card">
      <h3 class="card-title">Lịch sử bảo dưỡng</h3>
      <div class="table-wrap">
        <table class="auk-table">
          <thead><tr><th>Mã</th><th>Xe</th><th>Ngày</th><th>Nội dung</th><th>Chi phí</th></tr></thead>
          <tbody>
            <?php foreach ($maintenanceLogs as $m): ?>
              <tr>
                <td><strong><?= e($m['MaBaoDuong']) ?></strong></td>
                <td><?= e($m['BienSo']) ?><br><small><?= e($m['TenMauXe']) ?></small></td>
                <td><?= formatDate($m['NgayBaoDuong']) ?></td>
                <td><?= e($m['NoiDungBaoDuong']) ?></td>
                <td><?= formatCurrency($m['PhiBaoDuong']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php else: ?>
  <div class="grid-2" style="align-items:start;">
    <form class="card" method="POST" action="<?= url('staff', 'operations') ?>">
      <input type="hidden" name="tab" value="incident">
      <h3 class="card-title">Ghi nhận sự cố thuê xe</h3>
      <label class="field">
        <span>Chọn hợp đồng <em>*</em></span>
        <select name="MaHD" required>
          <?php foreach ($contracts as $c): ?>
            <option value="<?= e($c['MaHD']) ?>"><?= e($c['MaHD']) ?> (<?= e($c['SoHD']) ?>) — Xe <?= e($c['BienSo']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">
        <span>Loại sự cố <em>*</em></span>
        <select name="LoaiSuCo">
          <option value="Mất chìa khóa">Mất chìa khóa</option>
          <option value="Hư hỏng kỹ thuật nhẹ">Hư hỏng kỹ thuật nhẹ</option>
          <option value="Tai nạn / Hư hỏng nghiêm trọng">Tai nạn / Hư hỏng nghiêm trọng</option>
          <option value="Vi phạm giao thông">Vi phạm giao thông</option>
        </select>
      </label>
      <label class="field">
        <span>Vị trí xảy ra sự cố <em>*</em></span>
        <input type="text" name="ViTri" placeholder="VD: Quận 7, TP.HCM" required>
      </label>
      <label class="field">
        <span>Mô tả chi tiết <em>*</em></span>
        <textarea name="MoTa" placeholder="Mô tả tình trạng sự cố..." required></textarea>
      </label>
      <label class="field">
        <span>Chi phí phát sinh dự kiến (VNĐ)</span>
        <input type="number" name="ChiPhiPhatSinh" value="0" min="0" step="50000">
      </label>
      <label style="display:flex;align-items:center;gap:8px;margin-bottom:14px;cursor:pointer;">
        <input type="checkbox" name="ChuyenPhapChe" value="1">
        <span>Chuyển hồ sơ sang Phòng Pháp chế</span>
      </label>
      <button type="submit" class="button button-gold">Ghi nhận sự cố</button>
    </form>

    <div class="card">
      <h3 class="card-title">Danh sách sự cố đã ghi nhận</h3>
      <?php if (empty($incidents)): ?>
        <p style="color:#77766e;">Chưa có sự cố nào được ghi nhận.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="auk-table">
            <thead><tr><th>Mã</th><th>HĐ / Xe</th><th>Loại &amp; Vị trí</th><th>Chi phí</th><th>Trạng thái</th></tr></thead>
            <tbody>
              <?php foreach ($incidents as $sc): ?>
                <tr>
                  <td><strong><?= e($sc['MaSuCo']) ?></strong><br><small><?= formatDate($sc['NgayGhiNhan']) ?></small></td>
                  <td><?= e($sc['MaHD']) ?><br><small><?= e($sc['BienSo']) ?></small></td>
                  <td><strong><?= e($sc['LoaiSuCo']) ?></strong><br><small><?= e($sc['ViTri']) ?></small></td>
                  <td><?= formatCurrency($sc['ChiPhiPhatSinh']) ?></td>
                  <td><?= renderStatusBadge($sc['TrangThai']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

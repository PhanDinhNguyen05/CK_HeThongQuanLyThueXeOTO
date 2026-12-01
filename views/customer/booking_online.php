<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap" style="max-width:820px;">
    <div class="card">
      <span class="eyebrow">ĐẶT THUÊ XE ONLINE</span>
      <h1 style="margin:6px 0 6px;font-size:26px;">Đặt thuê xe trực tuyến</h1>
      <p style="margin-top:0;color:#77766e;font-size:13.5px;">
        Chọn mẫu xe, ngày nhận và ngày trả. Thông tin cá nhân được tự điền từ hồ sơ khách hàng.
      </p>

      <?php if (!empty($errorMsg)): ?>
        <div class="form-message error"><?= e($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= url('customer', 'booking') ?>">
        <div class="register-grid" style="margin-top:14px;">
          <label class="field" style="grid-column:1 / -1;">
            <span>Chọn mẫu xe <em>*</em></span>
            <select name="MaMauXe" required>
              <?php foreach ($models as $m): ?>
                <option value="<?= e($m['MaMauXe']) ?>" <?= $selectedModelId === $m['MaMauXe'] ? 'selected' : '' ?>>
                  <?= e($m['TenMauXe']) ?> — <?= formatCurrency($m['GiaThueNgay']) ?>/ngày (Còn <?= (int)$m['SoXeSanSang'] ?> xe sẵn sàng)
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="field">
            <span>Ngày nhận xe <em>*</em></span>
            <input type="date" name="NgayNhan" value="<?= e($ngayNhan) ?>" min="<?= todayISO() ?>" required>
          </label>

          <label class="field">
            <span>Ngày trả xe <em>*</em></span>
            <input type="date" name="NgayTra" value="<?= e($ngayTra) ?>" min="<?= e($ngayNhan ?: todayISO()) ?>" required>
          </label>

          <label class="field">
            <span>Khách hàng</span>
            <input type="text" value="<?= e(($profile['HoVaTen'] ?? '') . ' (' . ($profile['MaKH'] ?? '') . ')') ?>" readonly>
          </label>

          <label class="field">
            <span>Giấy phép lái xe</span>
            <input type="text" value="<?= e($profile['GiayPhepLaiXe'] ?? '') ?>" readonly>
          </label>
        </div>

        <div style="display:flex;gap:10px;margin-top:18px;">
          <button type="submit" class="button button-gold">Xác nhận đặt thuê xe</button>
          <a href="<?= url('customer', 'myBookings') ?>" class="button button-light">Xem đơn đặt xe</a>
        </div>
      </form>
    </div>
  </div>
</section>

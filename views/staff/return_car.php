<div class="page-header">
  <div>
    <span class="eyebrow">XỬ LÝ TRẢ XE</span>
    <h1>Tiếp nhận trả xe &amp; Kiểm tra tình trạng</h1>
    <p>Hoàn tất hợp đồng đang thuê, cập nhật trạng thái xe và tự động ghi nhận khoản phạt phát sinh (trễ hạn, thiếu nhiên liệu, hư hỏng).</p>
  </div>
</div>

<div class="card">
  <?php if (empty($activeContracts)): ?>
    <div style="text-align:center;padding:32px;color:#77766e;">Hiện không có hợp đồng nào đang ở trạng thái Đang thuê.</div>
  <?php else: ?>
    <form method="POST" action="<?= url('staff', 'returnCar') ?>">
      <div class="register-grid">
        <label class="field" style="grid-column:1 / -1;">
          <span>Chọn hợp đồng đang thuê <em>*</em></span>
          <select name="MaHD" required>
            <?php foreach ($activeContracts as $c): ?>
              <option value="<?= e($c['MaHD']) ?>">
                <?= e($c['MaHD']) ?> (<?= e($c['SoHD']) ?>) — Xe <?= e($c['BienSo']) ?> (<?= e($c['TenMauXe']) ?>) — KH: <?= e($c['HoVaTen']) ?> — Hạn trả: <?= formatDate($c['NgayTra']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field">
          <span>Ngày trả xe thực tế <em>*</em></span>
          <input type="date" name="NgayTraThucTe" value="<?= todayISO() ?>" required>
        </label>

        <label class="field">
          <span>Mức nhiên liệu khi trả <em>*</em></span>
          <select name="MucNhienLieu">
            <option value="Đầy bình (100%)">Đầy bình (100%)</option>
            <option value="Thiếu 1/4 bình">Thiếu 1/4 bình (+250.000₫)</option>
            <option value="Thiếu 1/2 bình">Thiếu 1/2 bình (+250.000₫)</option>
            <option value="Gần cạn">Gần cạn (+250.000₫)</option>
          </select>
        </label>

        <label class="field">
          <span>Tình trạng xe thực tế <em>*</em></span>
          <select name="TinhTrangXe">
            <option value="Bình thường">Bình thường (Chuyển xe → Sẵn sàng)</option>
            <option value="Trầy xước nhẹ">Trầy xước nhẹ (+400.000₫, Xe → Sẵn sàng)</option>
            <option value="Hư hỏng">Hư hỏng (+1.500.000₫, Xe → Bảo trì)</option>
          </select>
        </label>

        <label class="field">
          <span>Ghi chú kiểm tra</span>
          <input type="text" name="GhiChu" placeholder="Ghi chú biên bản bàn giao trả xe...">
        </label>
      </div>

      <button type="submit" class="button button-gold" style="margin-top:14px;">Hoàn tất trả xe</button>
    </form>
  <?php endif; ?>
</div>

<div class="page-header">
  <div>
    <span class="eyebrow">QUẢN LÝ XE</span>
    <h1>Quản lý danh sách xe</h1>
    <p>Khai báo xe mới, cập nhật thông số / trạng thái và ngừng hoạt động xe.</p>
  </div>
</div>

<div class="card">
  <h3 class="card-title"><?= $editingCar ? 'Cập nhật xe ' . e($editingCar['MaXe']) : 'Thêm xe mới' ?></h3>
  <form method="POST" action="<?= url('staff', 'cars') ?>" class="register-grid">
    <input type="hidden" name="editingId" value="<?= e($editingCar['MaXe'] ?? '') ?>">
    <label class="field">
      <span>Biển số xe <em>*</em></span>
      <input type="text" name="BienSo" value="<?= e($editingCar['BienSo'] ?? '') ?>" placeholder="VD: 51H-12345" required>
    </label>
    <label class="field">
      <span>Mẫu xe <em>*</em></span>
      <select name="MaMauXe">
        <?php foreach ($models as $m): ?>
          <option value="<?= e($m['MaMauXe']) ?>" <?= ($editingCar['MaMauXe'] ?? '') === $m['MaMauXe'] ? 'selected' : '' ?>><?= e($m['TenMauXe']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field">
      <span>Màu sắc</span>
      <input type="text" name="MauSac" value="<?= e($editingCar['MauSac'] ?? 'Trắng') ?>">
    </label>
    <label class="field">
      <span>Năm sản xuất</span>
      <input type="number" name="NamSanXuat" value="<?= e($editingCar['NamSanXuat'] ?? 2024) ?>" min="2015" max="2030">
    </label>
    <label class="field">
      <span>Số khung <em>*</em></span>
      <input type="text" name="SoKhung" value="<?= e($editingCar['SoKhung'] ?? '') ?>" required>
    </label>
    <label class="field">
      <span>Số máy <em>*</em></span>
      <input type="text" name="SoMay" value="<?= e($editingCar['SoMay'] ?? '') ?>" required>
    </label>
    <label class="field">
      <span>Số km hiện tại</span>
      <input type="number" name="SoKmHienTai" value="<?= e($editingCar['SoKmHienTai'] ?? 0) ?>" min="0">
    </label>
    <?php if ($editingCar): ?>
      <label class="field">
        <span>Trạng thái</span>
        <select name="TrangThai">
          <?php foreach (['Sẵn sàng', 'Bảo trì', 'Ngừng hoạt động'] as $st): ?>
            <option value="<?= e($st) ?>" <?= ($editingCar['TrangThai'] ?? '') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    <?php endif; ?>
    <div style="grid-column:1 / -1;display:flex;gap:10px;">
      <button type="submit" class="button button-gold button-sm"><?= $editingCar ? 'Lưu cập nhật' : 'Thêm xe mới' ?></button>
      <?php if ($editingCar): ?>
        <a href="<?= url('staff', 'cars') ?>" class="button button-light button-sm">Hủy sửa</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <form class="filter-bar" method="GET" action="index.php" style="margin-bottom:14px;">
    <input type="hidden" name="controller" value="staff">
    <input type="hidden" name="action" value="cars">
    <input type="text" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm theo biển số, mã xe hoặc tên mẫu xe...">
    <button type="submit" class="button button-dark button-sm">Tìm kiếm</button>
  </form>
  <div class="table-wrap">
    <table class="auk-table">
      <thead>
        <tr><th>Mã xe</th><th>Biển số</th><th>Mẫu xe</th><th>Màu / Năm</th><th>Số km</th><th>Trạng thái</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php foreach ($cars as $c): ?>
          <tr>
            <td><strong><?= e($c['MaXe']) ?></strong></td>
            <td><?= e($c['BienSo']) ?></td>
            <td><?= e($c['TenMauXe']) ?></td>
            <td><?= e($c['MauSac']) ?> · <?= e($c['NamSanXuat']) ?></td>
            <td><?= number_format((int)$c['SoKmHienTai'], 0, ',', '.') ?> km</td>
            <td><?= renderStatusBadge($c['TrangThai']) ?></td>
            <td style="display:flex;gap:6px;">
              <a href="<?= url('staff', 'cars', ['edit' => $c['MaXe']]) ?>" class="button button-light button-sm">Sửa</a>
              <form method="POST" action="<?= url('staff', 'deleteCar') ?>" onsubmit="return confirm('Ngừng hoạt động xe <?= e($c['BienSo']) ?>?');">
                <input type="hidden" name="MaXe" value="<?= e($c['MaXe']) ?>">
                <button type="submit" class="button button-danger button-sm">Ngừng HĐ</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

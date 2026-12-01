<div class="page-header">
  <div>
    <span class="eyebrow">QUẢN LÝ MẪU XE</span>
    <h1>Danh mục mẫu xe</h1>
    <p>Thêm mới, cập nhật thông số kỹ thuật, hình ảnh poster và xóa mẫu xe khi không còn tham chiếu.</p>
  </div>
</div>

<div class="card">
  <h3 class="card-title"><?= $editingModel ? 'Cập nhật mẫu xe ' . e($editingModel['MaMauXe']) : 'Thêm mẫu xe mới' ?></h3>
  <form method="POST" action="<?= url('staff', 'carModels') ?>" class="register-grid">
    <input type="hidden" name="editingId" value="<?= e($editingModel['MaMauXe'] ?? '') ?>">
    <label class="field">
      <span>Tên mẫu xe <em>*</em></span>
      <input type="text" name="TenMauXe" value="<?= e($editingModel['TenMauXe'] ?? '') ?>" required>
    </label>
    <label class="field">
      <span>Giá thuê ngày (VNĐ) <em>*</em></span>
      <input type="number" name="GiaThueNgay" value="<?= e($editingModel['GiaThueNgay'] ?? '') ?>" min="100000" step="50000" required>
    </label>
    <label class="field">
      <span>Hãng xe <em>*</em></span>
      <select name="MaHang">
        <?php foreach ($brands as $b): ?>
          <option value="<?= e($b['MaHang']) ?>" <?= ($editingModel['MaHang'] ?? '') === $b['MaHang'] ? 'selected' : '' ?>><?= e($b['TenHang']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field">
      <span>Phân khúc <em>*</em></span>
      <select name="MaPhanKhuc">
        <?php foreach ($segments as $s): ?>
          <option value="<?= e($s['MaPhanKhuc']) ?>" <?= ($editingModel['MaPhanKhuc'] ?? '') === $s['MaPhanKhuc'] ? 'selected' : '' ?>><?= e($s['TenPhanKhuc']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field">
      <span>Động cơ <em>*</em></span>
      <input type="text" name="DongCo" value="<?= e($editingModel['DongCo'] ?? '') ?>" placeholder="VD: 1.5L Dual VVT-i" required>
    </label>
    <label class="field">
      <span>Số chỗ ngồi</span>
      <input type="number" name="SoChoNgoi" value="<?= e($editingModel['SoChoNgoi'] ?? 5) ?>" min="2" max="16">
    </label>
    <label class="field">
      <span>Hộp số</span>
      <input type="text" name="HopSo" value="<?= e($editingModel['HopSo'] ?? 'Số tự động') ?>">
    </label>
    <label class="field">
      <span>Nhiên liệu</span>
      <input type="text" name="NhienLieu" value="<?= e($editingModel['NhienLieu'] ?? 'Xăng') ?>">
    </label>
    <label class="field" style="grid-column:1 / -1;">
      <span>URL Ảnh poster</span>
      <input type="text" name="AnhPoster" value="<?= e($editingModel['AnhPoster'] ?? 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=900&auto=format&fit=crop') ?>">
    </label>
    <label class="field" style="grid-column:1 / -1;">
      <span>Mô tả</span>
      <textarea name="MoTa"><?= e($editingModel['MoTa'] ?? '') ?></textarea>
    </label>
    <div style="grid-column:1 / -1;display:flex;gap:10px;">
      <button type="submit" class="button button-gold button-sm"><?= $editingModel ? 'Lưu cập nhật' : 'Thêm mẫu xe' ?></button>
      <?php if ($editingModel): ?>
        <a href="<?= url('staff', 'carModels') ?>" class="button button-light button-sm">Hủy sửa</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <form class="filter-bar" method="GET" action="index.php" style="margin-bottom:14px;">
    <input type="hidden" name="controller" value="staff">
    <input type="hidden" name="action" value="carModels">
    <input type="text" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm theo tên hoặc mã mẫu xe...">
    <button type="submit" class="button button-dark button-sm">Tìm kiếm</button>
  </form>
  <div class="table-wrap">
    <table class="auk-table">
      <thead>
        <tr><th>Mã</th><th>Tên mẫu xe</th><th>Hãng / Phân khúc</th><th>Động cơ</th><th>Giá/ngày</th><th>Thao tác</th></tr>
      </thead>
      <tbody>
        <?php foreach ($models as $m): ?>
          <tr>
            <td><strong><?= e($m['MaMauXe']) ?></strong></td>
            <td><?= e($m['TenMauXe']) ?></td>
            <td><?= e($m['TenHang']) ?> · <?= e($m['TenPhanKhuc']) ?></td>
            <td><?= e($m['DongCo']) ?></td>
            <td><?= formatCurrency($m['GiaThueNgay']) ?></td>
            <td style="display:flex;gap:6px;">
              <a href="<?= url('staff', 'carModels', ['edit' => $m['MaMauXe']]) ?>" class="button button-light button-sm">Sửa</a>
              <form method="POST" action="<?= url('staff', 'deleteModel') ?>" onsubmit="return confirm('Xóa mẫu xe <?= e($m['TenMauXe']) ?>?');">
                <input type="hidden" name="MaMauXe" value="<?= e($m['MaMauXe']) ?>">
                <button type="submit" class="button button-danger button-sm">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

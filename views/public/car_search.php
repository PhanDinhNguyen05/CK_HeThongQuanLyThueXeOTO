<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap">
    <div class="page-header">
      <div>
        <span class="eyebrow">DANH MỤC XE AUK</span>
        <h1>Tìm kiếm mẫu xe cho thuê</h1>
        <p>Lọc theo tên xe, hãng xe, phân khúc và mức giá thuê mỗi ngày.</p>
      </div>
    </div>

    <form class="card filter-bar" method="GET" action="index.php" style="margin-bottom:22px;">
      <input type="hidden" name="controller" value="home">
      <input type="hidden" name="action" value="cars">
      <input type="text" name="keyword" value="<?= e($keyword) ?>" placeholder="Tìm theo tên xe, mã mẫu xe hoặc hãng...">
      <select name="maPhanKhuc">
        <option value="">Tất cả phân khúc</option>
        <?php foreach ($segments as $s): ?>
          <option value="<?= e($s['MaPhanKhuc']) ?>" <?= $maPhanKhuc === $s['MaPhanKhuc'] ? 'selected' : '' ?>>
            <?= e($s['TenPhanKhuc']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="maxPrice" value="<?= e($maxPrice) ?>" placeholder="Giá tối đa / ngày (VNĐ)" min="0" step="100000">
      <button type="submit" class="button button-gold button-sm">Lọc xe</button>
      <a href="<?= url('home', 'cars') ?>" class="button button-light button-sm">Đặt lại</a>
    </form>

    <?php if (empty($models)): ?>
      <div class="card" style="text-align:center;padding:42px;">
        <h3>Không tìm thấy mẫu xe phù hợp</h3>
        <p style="color:#77766e;">Hãy thử thay đổi từ khóa hoặc xóa bớt điều kiện lọc.</p>
      </div>
    <?php else: ?>
      <div class="car-grid">
        <?php foreach ($models as $m): ?>
          <article class="car-card">
            <div class="car-thumb">
              <img src="<?= e($m['AnhPoster']) ?>" alt="<?= e($m['TenMauXe']) ?>">
              <span class="car-tag"><?= e($m['TenPhanKhuc']) ?></span>
            </div>
            <div class="car-body">
              <h3><?= e($m['TenMauXe']) ?></h3>
              <p class="car-meta"><?= e($m['TenHang']) ?> · <?= e($m['SoChoNgoi']) ?> chỗ · <?= e($m['DongCo']) ?></p>
              <div class="car-footer">
                <div>
                  <div class="car-price"><?= formatCurrency($m['GiaThueNgay']) ?><span>/ngày</span></div>
                  <small style="color:<?= (int)$m['SoXeSanSang'] > 0 ? '#2f7a4b' : '#c93b3b' ?>;">
                    <?= (int)$m['SoXeSanSang'] > 0 ? 'Còn ' . (int)$m['SoXeSanSang'] . ' xe sẵn sàng' : 'Tạm hết xe' ?>
                  </small>
                </div>
                <a href="<?= url('home', 'carDetail', ['id' => $m['MaMauXe']]) ?>" class="button button-gold button-sm">Xem chi tiết</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

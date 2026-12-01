<?php $user = currentUser(); ?>
<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap">
    <a href="<?= url('home', 'cars') ?>" class="button button-light button-sm" style="margin-bottom:18px;">← Quay lại danh mục xe</a>

    <div class="card">
      <div class="grid-2" style="align-items:start;">
        <div>
          <img src="<?= e($model['AnhPoster']) ?>" alt="<?= e($model['TenMauXe']) ?>" style="width:100%;border-radius:10px;object-fit:cover;max-height:360px;">
        </div>
        <div>
          <span class="eyebrow"><?= e($model['TenHang']) ?> · <?= e($model['TenPhanKhuc']) ?></span>
          <h1 style="margin:6px 0 8px;font-size:28px;"><?= e($model['TenMauXe']) ?></h1>
          <div style="font-size:24px;font-weight:700;color:#b69a65;margin-bottom:12px;">
            <?= formatCurrency($model['GiaThueNgay']) ?> <span style="font-size:14px;color:#77766e;font-weight:400;">/ ngày</span>
          </div>
          <p style="color:#555349;line-height:1.6;"><?= e($model['MoTa']) ?></p>

          <div class="detail-kv" style="margin:18px 0;">
            <div class="detail-kv-item"><label>Số chỗ ngồi</label><div><?= e($model['SoChoNgoi']) ?> chỗ</div></div>
            <div class="detail-kv-item"><label>Hộp số</label><div><?= e($model['HopSo']) ?></div></div>
            <div class="detail-kv-item"><label>Nhiên liệu</label><div><?= e($model['NhienLieu']) ?></div></div>
            <div class="detail-kv-item"><label>Động cơ</label><div><?= e($model['DongCo']) ?></div></div>
            <div class="detail-kv-item">
              <label>Tình trạng kho</label>
              <div>
                <?= (int)$model['SoXeSanSang'] > 0
                  ? '<span class="badge badge-success">Còn ' . (int)$model['SoXeSanSang'] . ' xe sẵn sàng</span>'
                  : '<span class="badge badge-danger">Tạm hết xe</span>' ?>
              </div>
            </div>
          </div>

          <?php if ($user && $user['VaiTro'] === 'Khách hàng'): ?>
            <a href="<?= url('customer', 'booking', ['maMauXe' => $model['MaMauXe']]) ?>" class="button button-gold">Đặt thuê mẫu xe này</a>
          <?php elseif (!$user): ?>
            <a href="<?= url('auth', 'login') ?>" class="button button-gold">Đăng nhập để đặt xe</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="hero">
  <div class="wrap hero-inner">
    <span class="eyebrow">AUK LUXURY CAR RENTAL</span>
    <h1>Trải nghiệm thuê xe tự lái đẳng cấp &amp; minh bạch</h1>
    <p>
      Đặt xe trực tuyến nhanh chóng, thủ tục hợp đồng rõ ràng, đội xe đời mới được bảo dưỡng định kỳ trên toàn hệ thống AUK.
    </p>

    <form class="hero-search" method="GET" action="index.php">
      <input type="hidden" name="controller" value="home">
      <input type="hidden" name="action" value="cars">
      <label class="field">
        <span>Tìm theo tên mẫu xe / hãng</span>
        <input type="text" name="keyword" placeholder="VD: Toyota Vios, Mazda 3, Mercedes...">
      </label>
      <label class="field">
        <span>Phân khúc xe</span>
        <select name="maPhanKhuc">
          <option value="">Tất cả phân khúc</option>
          <?php foreach ($segments as $s): ?>
            <option value="<?= e($s['MaPhanKhuc']) ?>"><?= e($s['TenPhanKhuc']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button type="submit" class="button button-gold">Tìm xe ngay</button>
    </form>
  </div>
</section>

<section id="gioi-thieu" class="section section-soft">
  <div class="wrap">
    <div class="section-head">
      <div>
        <span class="eyebrow">DANH MỤC NỔI BẬT</span>
        <h2>Các mẫu xe được ưa chuộng</h2>
      </div>
      <a href="<?= url('home', 'cars') ?>" class="button button-dark button-sm">Xem tất cả xe</a>
    </div>

    <div class="car-grid">
      <?php foreach ($models as $m): ?>
        <article class="car-card">
          <div class="car-thumb">
            <img src="<?= e($m['AnhPoster']) ?>" alt="<?= e($m['TenMauXe']) ?>">
            <span class="car-tag"><?= e($m['TenPhanKhuc']) ?></span>
          </div>
          <div class="car-body">
            <h3><?= e($m['TenMauXe']) ?></h3>
            <p class="car-meta"><?= e($m['TenHang']) ?> · <?= e($m['SoChoNgoi']) ?> chỗ · <?= e($m['HopSo']) ?></p>
            <div class="car-footer">
              <div>
                <div class="car-price"><?= formatCurrency($m['GiaThueNgay']) ?><span>/ngày</span></div>
                <small style="color:<?= (int)$m['SoXeSanSang'] > 0 ? '#2f7a4b' : '#c93b3b' ?>;">
                  <?= (int)$m['SoXeSanSang'] > 0 ? 'Còn ' . (int)$m['SoXeSanSang'] . ' xe sẵn sàng' : 'Tạm hết xe' ?>
                </small>
              </div>
              <a href="<?= url('home', 'carDetail', ['id' => $m['MaMauXe']]) ?>" class="button button-gold button-sm">Chi tiết</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="quy-trinh" class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <span class="eyebrow">QUY TRÌNH 4 BƯỚC</span>
        <h2>Thuê xe đơn giản tại AUK</h2>
      </div>
    </div>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Bước 1</div>
        <h3 style="margin:6px 0;">Tìm &amp; Chọn xe</h3>
        <p style="margin:0;color:#77766e;font-size:13.5px;">Tra cứu mẫu xe theo phân khúc, giá thuê và số lượng xe sẵn sàng.</p>
      </div>
      <div class="stat-card">
        <div class="stat-label">Bước 2</div>
        <h3 style="margin:6px 0;">Đặt xe trực tuyến</h3>
        <p style="margin:0;color:#77766e;font-size:13.5px;">Chọn ngày nhận – ngày trả và gửi yêu cầu đặt xe online.</p>
      </div>
      <div class="stat-card">
        <div class="stat-label">Bước 3</div>
        <h3 style="margin:6px 0;">Ký hợp đồng &amp; Nhận xe</h3>
        <p style="margin:0;color:#77766e;font-size:13.5px;">Nhân viên xác nhận đơn, lập hợp đồng minh bạch và bàn giao xe.</p>
      </div>
      <div class="stat-card">
        <div class="stat-label">Bước 4</div>
        <h3 style="margin:6px 0;">Trả xe &amp; Thanh toán</h3>
        <p style="margin:0;color:#77766e;font-size:13.5px;">Kiểm tra tình trạng xe, tất toán nhanh chóng và tích điểm thành viên.</p>
      </div>
    </div>
  </div>
</section>

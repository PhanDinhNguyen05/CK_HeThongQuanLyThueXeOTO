<div class="page-header">
  <div>
    <span class="eyebrow">THUÊ XE &amp; LẬP HỢP ĐỒNG</span>
    <h1>Thuê xe &amp; Lập hợp đồng thuê xe</h1>
    <p>Kiểm tra xe sẵn sàng, xác minh hồ sơ / GPLX / công nợ và tạo hợp đồng thuê xe cho khách hàng hoặc khách vãng lai.</p>
  </div>
</div>

<form method="POST" action="<?= url('staff', 'createRental') ?>" class="card">
  <h3 class="card-title">1. Nguồn yêu cầu &amp; Chọn xe sẵn sàng</h3>
  <div class="register-grid">
    <label class="field">
      <span>Từ đơn đặt xe đã xác nhận (tùy chọn)</span>
      <select name="MaDD">
        <option value="">-- Tạo hợp đồng trực tiếp tại quầy --</option>
        <?php foreach ($confirmedBookings as $b): ?>
          <option value="<?= e($b['MaDD']) ?>">
            <?= e($b['MaDD']) ?> — <?= e($b['HoVaTen']) ?> (<?= e($b['TenMauXe']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label class="field">
      <span>Chọn xe cụ thể (Sẵn sàng) <em>*</em></span>
      <select name="MaXe" required>
        <option value="">-- Chọn xe --</option>
        <?php foreach ($readyCars as $c): ?>
          <option value="<?= e($c['MaXe']) ?>">
            <?= e($c['BienSo']) ?> — <?= e($c['TenMauXe']) ?> (<?= formatCurrency($c['GiaThueNgay']) ?>/ngày)
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label class="field">
      <span>Ngày nhận xe <em>*</em></span>
      <input type="date" name="NgayNhan" value="<?= todayISO() ?>" required>
    </label>

    <label class="field">
      <span>Ngày trả xe <em>*</em></span>
      <input type="date" name="NgayTra" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
    </label>
  </div>

  <h3 class="card-title" style="margin-top:22px;">2. Thông tin khách hàng</h3>
  <div style="display:flex;gap:16px;margin-bottom:14px;">
    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
      <input type="radio" name="customerMode" value="member" checked>
      <span>Khách đã có hồ sơ / Thành viên</span>
    </label>
    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
      <input type="radio" name="customerMode" value="walkin">
      <span>Khách vãng lai</span>
    </label>
  </div>

  <div id="memberCustomerBox">
    <label class="field">
      <span>Chọn khách hàng <em>*</em></span>
      <select name="MaKH">
        <?php foreach ($customers as $kh): ?>
          <option value="<?= e($kh['MaKH']) ?>">
            <?= e($kh['MaKH']) ?> — <?= e($kh['HoVaTen']) ?> (SĐT: <?= e($kh['DienThoai']) ?> · GPLX: <?= e($kh['GiayPhepLaiXe']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

  <div id="walkinCustomerBox" style="display:none;">
    <div class="register-grid">
      <label class="field"><span>Họ tên khách vãng lai <em>*</em></span><input type="text" name="walkin_HoVaTen" placeholder="Nhập họ tên"></label>
      <label class="field"><span>Số điện thoại (10 số) <em>*</em></span><input type="text" name="walkin_DienThoai" placeholder="09xxxxxxxx"></label>
      <label class="field"><span>Số CCCD</span><input type="text" name="walkin_SoDinhDanh" placeholder="CCCD"></label>
      <label class="field"><span>Số GPLX <em>*</em></span><input type="text" name="walkin_GiayPhepLaiXe" placeholder="VD: B2-123456"></label>
    </div>
  </div>

  <h3 class="card-title" style="margin-top:22px;">3. Tiền cọc &amp; Thanh toán</h3>
  <div class="register-grid">
    <label class="field">
      <span>Tiền đặt cọc (VNĐ)</span>
      <input type="number" name="TienDatCoc" value="3000000" min="0" step="100000">
    </label>
    <label class="field">
      <span>Phương thức thanh toán</span>
      <select name="PhuongThuc">
        <option value="Tiền mặt">Tiền mặt</option>
        <option value="Chuyển khoản">Chuyển khoản</option>
        <option value="Thẻ tín dụng">Thẻ tín dụng</option>
      </select>
    </label>
    <label class="field" style="grid-column:1 / -1;">
      <span>Ghi chú hợp đồng</span>
      <input type="text" name="NoiDung" placeholder="Để trống sẽ tự động tạo mô tả hợp đồng">
    </label>
  </div>

  <button type="submit" class="button button-gold" style="margin-top:12px;">Lập hợp đồng &amp; Bàn giao xe</button>
</form>

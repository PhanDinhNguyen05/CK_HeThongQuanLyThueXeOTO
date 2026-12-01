<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap" style="max-width:820px;">
    <div class="card">
      <span class="eyebrow">QUẢN LÝ THÔNG TIN CÁ NHÂN</span>
      <h1 style="margin:6px 0 6px;font-size:26px;">Thông tin khách hàng (<?= e($profile['MaKH'] ?? '') ?>)</h1>
      <p style="margin-top:0;color:#77766e;font-size:13.5px;">
        Xem và cập nhật số điện thoại, email, địa chỉ. Họ tên, CCCD và GPLX là thông tin định danh cố định.
      </p>

      <form method="POST" action="<?= url('customer', 'profile') ?>">
        <div class="register-grid" style="margin-top:14px;">
          <label class="field">
            <span>Họ và tên (Không thể chỉnh sửa)</span>
            <input type="text" value="<?= e($profile['HoVaTen'] ?? '') ?>" readonly>
          </label>
          <label class="field">
            <span>Số CCCD (Không thể chỉnh sửa)</span>
            <input type="text" value="<?= e($profile['SoDinhDanh'] ?? '') ?>" readonly>
          </label>
          <label class="field">
            <span>Số giấy phép lái xe (Không thể chỉnh sửa)</span>
            <input type="text" value="<?= e($profile['GiayPhepLaiXe'] ?? '') ?>" readonly>
          </label>
          <label class="field">
            <span>Số điện thoại <em>*</em></span>
            <input type="text" name="DienThoai" value="<?= e($profile['DienThoai'] ?? '') ?>" required>
          </label>
          <label class="field">
            <span>Email <em>*</em></span>
            <input type="email" name="email" value="<?= e($profile['email'] ?? '') ?>" required>
          </label>
          <label class="field">
            <span>Địa chỉ</span>
            <input type="text" name="DiaChi" value="<?= e($profile['DiaChi'] ?? '') ?>">
          </label>
        </div>

        <div style="display:flex;gap:10px;margin-top:18px;">
          <button type="submit" class="button button-gold">Lưu thay đổi</button>
          <a href="<?= url('customer', 'profile') ?>" class="button button-light">Hủy</a>
        </div>
      </form>
    </div>
  </div>
</section>

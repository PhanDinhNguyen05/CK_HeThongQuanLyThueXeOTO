<section class="auth-bg">
  <div class="wrap">
    <div class="register-card">
      <span class="eyebrow">ĐĂNG KÝ TÀI KHOẢN</span>
      <h1>Đăng ký tài khoản khách hàng</h1>
      <p>Vui lòng nhập đầy đủ thông tin cá nhân để tạo tài khoản trên hệ thống AUK Car Rental.</p>

      <?php if (!empty($errorMsg)): ?>
        <div class="form-message error"><?= e($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= url('auth', 'register') ?>" class="register-grid">
        <label class="field">
          <span>Họ và tên <em>*</em></span>
          <input type="text" name="HoVaTen" value="<?= e($old['HoVaTen'] ?? '') ?>" placeholder="Nhập họ và tên" required>
        </label>

        <label class="field">
          <span>Giới tính <em>*</em></span>
          <select name="GioiTinh" required>
            <option value="">-- Chọn giới tính --</option>
            <option value="Nam" <?= ($old['GioiTinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
            <option value="Nữ" <?= ($old['GioiTinh'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
            <option value="Khác" <?= ($old['GioiTinh'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
          </select>
        </label>

        <label class="field">
          <span>Số điện thoại (10 chữ số) <em>*</em></span>
          <input type="text" name="DienThoai" value="<?= e($old['DienThoai'] ?? '') ?>" placeholder="VD: 0912345678" required>
        </label>

        <label class="field">
          <span>Số định danh (CCCD) <em>*</em></span>
          <input type="text" name="SoDinhDanh" maxlength="12" minlength="12" pattern="[0-9]{12}" inputmode="numeric" placeholder="Nhập CCCD gồm 12 chữ số" required>
        </label>

        <label class="field">
          <span>Số giấy phép lái xe <em>*</em></span>
          <input type="text" name="GiayPhepLaiXe" value="<?= e($old['GiayPhepLaiXe'] ?? '') ?>" placeholder="VD: B2-790123456" required>
        </label>

        <label class="field">
          <span>Email <em>*</em></span>
          <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="email@example.com" required>
        </label>

        <label class="field" style="grid-column:1 / -1;">
          <span>Địa chỉ</span>
          <input type="text" name="DiaChi" value="<?= e($old['DiaChi'] ?? '') ?>" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành">
        </label>

        <label class="field">
          <span>Tên đăng nhập <em>*</em></span>
          <input type="text" name="TenDN" value="<?= e($old['TenDN'] ?? '') ?>" placeholder="Nhập tên đăng nhập" required>
        </label>

        <label class="field">
          <span>Mật khẩu (tối thiểu 8 ký tự) <em>*</em></span>
          <input type="password" name="MatKhau" placeholder="Tối thiểu 8 ký tự" required>
        </label>

        <div style="grid-column:1 / -1;display:flex;gap:10px;margin-top:8px;">
          <button type="submit" class="button button-gold">Đăng ký tài khoản</button>
          <a href="<?= url('auth', 'login') ?>" class="button button-light">Quay lại đăng nhập</a>
        </div>
      </form>
    </div>
  </div>
</section>

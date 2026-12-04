
<section class="auth-bg">
  <div class="wrap auth-layout">
    <div class="auth-aside">
      <span class="eyebrow">CỔNG XÁC THỰC AUK</span>
      <h1>Chào mừng trở lại hệ thống AUK</h1>
      <p>
        Đăng nhập để sử dụng các chức năng của hệ thống quản lý thuê xe ô tô AUK.
      </p>
      <div class="auth-illustration" aria-hidden="true">🚘</div>
    </div>

    <div class="auth-card">
      <span class="eyebrow">ĐĂNG NHẬP HỆ THỐNG</span>
      <h2>Đăng nhập tài khoản</h2>
      <p>Vui lòng nhập tên đăng nhập và mật khẩu để tiếp tục.</p>

      <?php if (!empty($errorMsg)): ?>
        <div class="form-message error">
          <?= e($errorMsg) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?= url('auth', 'login') ?>">
        <label class="field">
          <span>Tên đăng nhập <em>*</em></span>
          <input
            id="loginTenDN"
            type="text"
            name="TenDN"
            value="<?= e($tenDN) ?>"
            placeholder="Nhập tên đăng nhập"
            required
          >
        </label>

        <label class="field">
          <span>Mật khẩu <em>*</em></span>
          <input
            id="loginMatKhau"
            type="password"
            name="MatKhau"
            placeholder="Nhập mật khẩu"
            required
          >
        </label>

        <div style="display:flex;gap:10px;margin-top:18px;">
          <button type="submit" class="button button-gold" style="flex:1;">
            Đăng nhập
          </button>

          <a href="<?= url('home', 'index') ?>" class="button button-light">
            Hủy
          </a>
        </div>
      </form>

      <p style="margin-top:18px;font-size:13.5px;text-align:center;">
        Chưa có tài khoản khách hàng?
        <a href="<?= url('auth', 'register') ?>" style="color:#b69a65;font-weight:600;">
          Đăng ký ngay
        </a>
      </p>

      <p style="margin-top:6px;font-size:12px;color:#8e8c84;text-align:center;">
        Lưu ý bảo mật: Nhập sai mật khẩu 5 lần liên tiếp sẽ tự động tạm khóa tài khoản.
      </p>
    </div>
  </div>
</section>

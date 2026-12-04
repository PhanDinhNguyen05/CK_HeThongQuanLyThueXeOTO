
<div class="page-header">
    <div>
        <span class="eyebrow">BẢO MẬT TÀI KHOẢN</span>
        <h1>Đổi mật khẩu lần đầu</h1>
        <p>
            Bạn đang sử dụng mật khẩu mặc định.
            Vui lòng tạo mật khẩu mới để tiếp tục sử dụng hệ thống.
        </p>
    </div>
</div>

<div class="card" style="max-width:550px; margin:0 auto;">
    <h3 class="card-title">Thiết lập mật khẩu mới</h3>

    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-error">
            <?= e($errorMsg) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?= url('auth', 'changePassword') ?>">

        <label class="field">
            <span>Mật khẩu mới <em>*</em></span>
            <input
                type="password"
                name="MatKhauMoi"
                minlength="8"
                required
                autocomplete="new-password"
                placeholder="Nhập mật khẩu mới">
        </label>

        <label class="field" style="margin-top:15px;">
            <span>Xác nhận mật khẩu mới <em>*</em></span>
            <input
                type="password"
                name="XacNhanMatKhau"
                minlength="8"
                required
                autocomplete="new-password"
                placeholder="Nhập lại mật khẩu mới">
        </label>

        <p style="margin-top:12px;">
            <small>
                Mật khẩu phải có ít nhất 8 ký tự và không được
                trùng với mật khẩu mặc định 11111111.
            </small>
        </p>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit"
                    class="button button-gold button-sm">
                Đổi mật khẩu
            </button>

            <a href="<?= url('auth', 'logout') ?>"
               class="button button-light button-sm">
                Đăng xuất
            </a>
        </div>
    </form>
</div>

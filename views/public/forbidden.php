<div class="wrap" style="padding:64px 22px;">
  <div class="card" style="max-width:520px;margin:auto;text-align:center;">
    <h2 style="color:#c93b3b;margin-top:0;">403 · Không có quyền truy cập</h2>
    <p style="color:#77766e;">
      Tài khoản vai trò <strong><?= e($user['VaiTro'] ?? '') ?></strong> không được phép truy cập phân hệ này.
    </p>
    <a href="<?= url('home', 'index') ?>" class="button button-dark button-sm">Về trang chủ</a>
  </div>
</div>

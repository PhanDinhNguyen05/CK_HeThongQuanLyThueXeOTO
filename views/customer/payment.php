<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap" style="max-width:960px;">
    <div class="page-header">
      <div>
        <span class="eyebrow">THANH TOÁN</span>
        <h1>Thanh toán khoản phí</h1>
        <p>Chọn khoản chưa thanh toán và phương thức phù hợp để hoàn tất giao dịch.</p>
      </div>
    </div>

    <div class="card">
      <h3 class="card-title">Các khoản cần thanh toán</h3>
      <?php if (empty($unpaid)): ?>
        <div style="text-align:center;padding:24px;color:#2f7a4b;font-weight:600;">
          Bạn không có khoản nợ hay khoản phạt nào chưa thanh toán.
        </div>
      <?php else: ?>
        <form method="POST" action="<?= url('customer', 'payment') ?>">
          <div style="display:grid;gap:10px;margin-bottom:18px;">
            <?php foreach ($unpaid as $idx => $item): ?>
              <label style="display:flex;justify-content:space-between;align-items:center;padding:12px 14px;border:1px solid #e4dfd4;border-radius:8px;cursor:pointer;background:#fbfaf6;">
                <span style="display:flex;align-items:center;gap:10px;">
                  <input type="radio" name="itemId" value="<?= e($item['id']) ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                  <span>
                    <strong><?= e($item['ref']) ?></strong> · <?= e($item['title']) ?>
                  </span>
                </span>
                <strong style="color:#b69a65;"><?= formatCurrency($item['amount']) ?></strong>
              </label>
            <?php endforeach; ?>
          </div>

          <h4 style="margin:12px 0 8px;">Phương thức thanh toán</h4>
          <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
            <?php foreach (['Thẻ tín dụng', 'Ngân hàng', 'Ví điện tử', 'Tiền mặt'] as $i => $m): ?>
              <label style="display:flex;align-items:center;gap:6px;padding:8px 12px;border:1px solid #e4dfd4;border-radius:8px;cursor:pointer;">
                <input type="radio" name="phuongThuc" value="<?= e($m) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                <span><?= e($m) ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <div id="cardFields" class="register-grid" style="margin-bottom:14px;">
            <label class="field">
              <span>Số thẻ tín dụng (12-19 số)</span>
              <input type="text" name="cardNumber" placeholder="4111 2222 3333 4444">
            </label>
            <label class="field">
              <span>Tên chủ thẻ</span>
              <input type="text" name="cardHolder" placeholder="NGUYEN VAN AN">
            </label>
            <label class="field">
              <span>Hết hạn (MM/YY)</span>
              <input type="text" name="cardExpiry" placeholder="12/28">
            </label>
            <label class="field">
              <span>CVV</span>
              <input type="password" name="cardCvv" placeholder="123">
            </label>
          </div>

          <div id="bankFields" style="display:none;margin-bottom:14px;">
            <label class="field">
              <span>Chọn ngân hàng</span>
              <select name="nganHang">
                <option value="">-- Chọn ngân hàng --</option>
                <option value="Vietcombank">Vietcombank</option>
                <option value="Techcombank">Techcombank</option>
                <option value="ACB">ACB</option>
                <option value="BIDV">BIDV</option>
              </select>
            </label>
          </div>

          <button type="submit" class="button button-gold">Xác nhận thanh toán</button>
        </form>
      <?php endif; ?>
    </div>

    <div class="card">
      <h3 class="card-title">Lịch sử giao dịch thanh toán</h3>
      <?php if (empty($history)): ?>
        <p style="color:#77766e;">Chưa có giao dịch thanh toán nào.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="auk-table">
            <thead>
              <tr>
                <th>Mã GD</th>
                <th>Tham chiếu</th>
                <th>Loại khoản</th>
                <th>Số tiền</th>
                <th>Phương thức</th>
                <th>Ngày thanh toán</th>
                <th>Trạng thái</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($history as $g): ?>
                <tr>
                  <td><strong><?= e($g['MaGiaoDich']) ?></strong></td>
                  <td><?= e($g['MaHD'] ?: $g['MaKhoanPhat']) ?></td>
                  <td><?= e($g['LoaiKhoan']) ?></td>
                  <td><?= formatCurrency($g['SoTien']) ?></td>
                  <td><?= e($g['PhuongThuc']) ?></td>
                  <td><?= formatDate($g['NgayThanhToan']) ?></td>
                  <td><?= renderStatusBadge($g['TrangThai']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

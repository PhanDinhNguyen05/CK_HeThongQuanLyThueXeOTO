
<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap" style="max-width:860px;">
    <div class="card">
      <span class="eyebrow">CHƯƠNG TRÌNH THÀNH VIÊN AUK</span>
      <h1 style="margin:6px 0 8px;font-size:26px;">Thẻ thành viên khách hàng</h1>

      <?php if (!$member): ?>
        <p style="color:#555349;">
          Bạn chưa đăng ký thành viên AUK. Đăng ký ngay để tích điểm ưu đãi, hưởng chính sách giữ xe ưu tiên và nhiều quyền lợi khác.
        </p>

        <form method="POST" action="<?= url('customer', 'membership') ?>">
          <input type="hidden" name="mode" value="register">
          <button type="submit" class="button button-gold">
            Đăng ký thành viên ngay
          </button>
        </form>

      <?php else: ?>

        <div class="detail-kv" style="margin:16px 0 22px;">
          <div class="detail-kv-item">
            <label>Mã thành viên</label>
            <div><strong><?= e($member['MaTV']) ?></strong></div>
          </div>

          <div class="detail-kv-item">
            <label>Tình trạng</label>
            <div><?= renderStatusBadge($member['TinhTrang']) ?></div>
          </div>

          <div class="detail-kv-item">
            <label>Ngày bắt đầu</label>
            <div><?= formatDate($member['NgayBatDau']) ?></div>
          </div>

          <div class="detail-kv-item">
            <label>Ngày hết hạn</label>
            <div><?= formatDate($member['NgayHetHan']) ?></div>
          </div>

          <div class="detail-kv-item">
            <label>Điểm tích lũy</label>
            <div><strong><?= (int)$member['DiemTichLuy'] ?> điểm</strong></div>
          </div>
        </div>

        <form method="POST" action="<?= url('customer', 'membership') ?>"
              style="border-top:1px solid #ece8de;padding-top:16px;">

          <input type="hidden" name="mode" value="extend">

          <input type="hidden" name="GoiGiaHan"
                 value="Gia hạn 1 Năm (900.000đ)">

          <h3 class="card-title">Gia hạn thẻ thành viên</h3>

          <div style="margin:12px 0;color:#555349;">
            <p>
              Thời hạn gia hạn:
              <strong>1 năm (12 tháng)</strong>
            </p>

            <p>
              Phí gia hạn:
              <strong>900.000đ</strong>
            </p>
          </div>

          <button type="submit" class="button button-gold button-sm">
            Gửi yêu cầu gia hạn
          </button>
        </form>

      <?php endif; ?>
    </div>

    <?php if (!empty($requests)): ?>
      <div class="card">
        <h3 class="card-title">Lịch sử yêu cầu gia hạn thành viên</h3>

        <div class="table-wrap">
          <table class="auk-table">
            <thead>
              <tr>
                <th>Mã YC</th>
                <th>Gói đề nghị</th>
                <th>Ngày gửi</th>
                <th>Trạng thái</th>
                <th>Ghi chú</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($requests as $r): ?>
                <tr>
                  <td><strong><?= e($r['MaYC']) ?></strong></td>
                  <td><?= e($r['GoiHoacNgayDeNghi']) ?></td>
                  <td><?= formatDate($r['NgayGui']) ?></td>
                  <td><?= renderStatusBadge($r['TrangThai']) ?></td>
                  <td><?= e($r['LyDoTuChoi'] ?: '—') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

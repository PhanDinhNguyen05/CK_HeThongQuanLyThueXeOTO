<section class="section section-soft" style="padding-top:36px;padding-bottom:60px;">
  <div class="wrap">
    <div class="page-header">
      <div>
        <span class="eyebrow">LỊCH SỬ THUÊ XE</span>
        <h1>Hợp đồng &amp; Lịch sử thuê xe</h1>
        <p>Tra cứu các hợp đồng thuê xe của bạn, lọc theo trạng thái và gửi yêu cầu gia hạn hợp đồng đang thuê.</p>
      </div>
    </div>

    <form class="card filter-bar" method="GET" action="index.php">
      <input type="hidden" name="controller" value="customer">
      <input type="hidden" name="action" value="rentalHistory">
      <select name="status">
        <?php foreach (['Tất cả', 'Đang thuê', 'Hoàn tất'] as $st): ?>
          <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="date" name="from" value="<?= e($from) ?>" title="Từ ngày">
      <input type="date" name="to" value="<?= e($to) ?>" title="Đến ngày">
      <button type="submit" class="button button-gold button-sm">Lọc dữ liệu</button>
      <a href="<?= url('customer', 'rentalHistory') ?>" class="button button-light button-sm">Xóa lọc</a>
    </form>

    <div class="card">
      <?php if (empty($contracts)): ?>
        <div style="text-align:center;padding:32px;color:#77766e;">Không có hợp đồng thuê xe nào phù hợp.</div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="auk-table">
            <thead>
              <tr>
                <th>Số HĐ</th>
                <th>Xe</th>
                <th>Bắt đầu – Hạn trả</th>
                <th>Tổng tiền / Còn nợ</th>
                <th>Trạng thái</th>
                <th>Gia hạn hợp đồng</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($contracts as $c): ?>
                <tr>
                  <td><strong><?= e($c['SoHD']) ?></strong><br><small style="color:#77766e;"><?= e($c['MaHD']) ?></small></td>
                  <td><?= e($c['TenMauXe']) ?><br><small><?= e($c['BienSo']) ?></small></td>
                  <td><?= formatDate($c['NgayBatDau']) ?> → <?= formatDate($c['NgayTra']) ?></td>
                  <td><?= formatCurrency($c['TongTien']) ?><br><small style="color:<?= (float)$c['TienConNo'] > 0 ? '#c93b3b' : '#2f7a4b' ?>;">Nợ: <?= formatCurrency($c['TienConNo']) ?></small></td>
                  <td><?= renderStatusBadge($c['TrangThaiHopDong']) ?></td>
                  <td>
                    <?php if ($c['TrangThaiHopDong'] === 'Đang thuê'): ?>
                      <form method="POST" action="<?= url('customer', 'extendContract') ?>" style="display:flex;gap:6px;align-items:center;">
                        <input type="hidden" name="MaHD" value="<?= e($c['MaHD']) ?>">
                        <input type="date" name="NgayTraDeNghi" min="<?= e($c['NgayTra']) ?>" required style="padding:6px;font-size:12.5px;">
                        <button type="submit" class="button button-gold button-sm">Gia hạn</button>
                      </form>
                    <?php else: ?>
                      <span style="color:#8e8c84;font-size:12.5px;">Đã kết thúc</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

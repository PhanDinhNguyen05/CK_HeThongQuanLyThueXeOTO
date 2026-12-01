<div class="page-header">
  <div>
    <span class="eyebrow">XÉT DUYỆT GIA HẠN</span>
    <h1>Xét duyệt yêu cầu gia hạn</h1>
    <p>Phê duyệt hoặc từ chối yêu cầu gia hạn thành viên, gia hạn hợp đồng thuê và gia hạn đặt chỗ.</p>
  </div>
</div>

<div style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;">
  <?php foreach (['Gia hạn thành viên', 'Gia hạn hợp đồng', 'Gia hạn đặt chỗ'] as $t): ?>
    <a href="<?= url('staff', 'extensions', ['tab' => $t]) ?>" class="button <?= $tab === $t ? 'button-gold' : 'button-light' ?> button-sm">
      <?= e($t) ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <?php if (empty($list)): ?>
    <div style="text-align:center;padding:32px;color:#77766e;">Không có yêu cầu nào trong mục <?= e($tab) ?>.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="auk-table">
        <thead>
          <tr><th>Mã YC</th><th>Đối tượng / KH</th><th>Đề nghị</th><th>Lý do</th><th>Trạng thái</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
          <?php foreach ($list as $r): ?>
            <tr>
              <td><strong><?= e($r['MaYC']) ?></strong><br><small><?= formatDate($r['NgayGui']) ?></small></td>
              <td><?= e($r['MaDoiTuong']) ?><br><small><?= e($r['HoVaTen']) ?></small></td>
              <td><strong><?= e($r['GoiHoacNgayDeNghi']) ?></strong></td>
              <td><?= e($r['LyDo']) ?><?php if (!empty($r['LyDoTuChoi'])): ?><br><small style="color:#c93b3b;">Từ chối: <?= e($r['LyDoTuChoi']) ?></small><?php endif; ?></td>
              <td><?= renderStatusBadge($r['TrangThai']) ?></td>
              <td>
                <?php if ($r['TrangThai'] === 'Chờ xét duyệt'): ?>
                  <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                    <form method="POST" action="<?= url('staff', 'reviewExtension') ?>">
                      <input type="hidden" name="MaYC" value="<?= e($r['MaYC']) ?>">
                      <input type="hidden" name="tab" value="<?= e($tab) ?>">
                      <input type="hidden" name="decision" value="approve">
                      <button type="submit" class="button button-gold button-sm">Phê duyệt</button>
                    </form>
                    <form method="POST" action="<?= url('staff', 'reviewExtension') ?>" style="display:flex;gap:4px;">
                      <input type="hidden" name="MaYC" value="<?= e($r['MaYC']) ?>">
                      <input type="hidden" name="tab" value="<?= e($tab) ?>">
                      <input type="hidden" name="decision" value="reject">
                      <input type="text" name="LyDoTuChoi" placeholder="Lý do từ chối..." required style="padding:5px 8px;font-size:12px;width:140px;">
                      <button type="submit" class="button button-danger button-sm">Từ chối</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span style="color:#8e8c84;font-size:12.5px;">Đã xử lý</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>


<div class="page-header">
    <div>
        <span class="eyebrow">QUẢN LÝ NHÂN VIÊN</span>
        <h1>Danh sách nhân viên hệ thống</h1>
        <p>Thêm mới, cập nhật, tìm kiếm và xóa / ngừng hoạt động nhân viên.</p>
    </div>
</div>

<div class="card">
    <h3 class="card-title">
        <?= $editingEmp
            ? 'Cập nhật nhân viên ' . e($editingEmp['MaNV'])
            : 'Thêm nhân viên mới' ?>
    </h3>

    <form method="POST"
          action="<?= url('admin', 'employees') ?>"
          class="register-grid">

        <input type="hidden"
               name="editingMaNV"
               value="<?= e($editingEmp['MaNV'] ?? '') ?>">

        <?php if ($editingEmp): ?>
            <label class="field">
                <span>Mã nhân viên</span>
                <input type="text"
                       value="<?= e($editingEmp['MaNV']) ?>"
                       readonly>
            </label>
        <?php else: ?>
            <div class="field">
                <span>Mã nhân viên</span>
                <input type="text"
                       value="Hệ thống tự động tạo"
                       readonly>
            </div>
        <?php endif; ?>

        <label class="field">
            <span>Họ tên <em>*</em></span>
            <input type="text"
                   name="HoTen"
                   maxlength="100"
                   value="<?= e($editingEmp['HoTen'] ?? '') ?>"
                   placeholder="Nhập họ tên nhân viên"
                   required>
        </label>

        <label class="field">
            <span>Số điện thoại (10 chữ số) <em>*</em></span>
            <input type="text"
                   name="DienThoai"
                   maxlength="15"
                   inputmode="numeric"
                   value="<?= e($editingEmp['DienThoai'] ?? '') ?>"
                   placeholder="Nhập số điện thoại"
                   required>
        </label>

        <label class="field">
            <span>Mô tả công việc</span>
            <input type="text"
                   name="MoTa"
                   maxlength="255"
                   value="<?= e($editingEmp['MoTa'] ?? '') ?>"
                   placeholder="VD: Nhân viên giao nhận xe">
        </label>

        <?php if (!$editingEmp): ?>
            <p style="grid-column:1 / -1; margin:0;">
                <small>
                    Mã nhân viên, tên đăng nhập và mật khẩu tạm
                    sẽ được hệ thống tự động tạo.
                </small>
            </p>
        <?php endif; ?>

        <div style="grid-column:1 / -1; display:flex; gap:10px;">
            <button type="submit" class="button button-gold button-sm">
                <?= $editingEmp ? 'Lưu cập nhật' : 'Thêm nhân viên' ?>
            </button>

            <?php if ($editingEmp): ?>
                <a href="<?= url('admin', 'employees') ?>"
                   class="button button-light button-sm">
                    Hủy sửa
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <form class="filter-bar"
          method="GET"
          action="index.php"
          style="margin-bottom:14px;">

        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action" value="employees">

        <input type="text"
               name="keyword"
               value="<?= e($keyword) ?>"
               placeholder="Tìm theo mã NV, họ tên hoặc SĐT...">

        <button type="submit" class="button button-dark button-sm">
            Tìm kiếm
        </button>

        <a href="<?= url('admin', 'employees') ?>"
           class="button button-light button-sm">
            Đặt lại
        </a>
    </form>

    <div class="table-wrap">
        <table class="auk-table">
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Số điện thoại</th>
                    <th>Mô tả</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td>
                            <strong><?= e($emp['MaNV']) ?></strong>
                        </td>

                        <td><?= e($emp['HoTen']) ?></td>
                        <td><?= e($emp['DienThoai']) ?></td>
                        <td><?= e($emp['MoTa']) ?></td>
                        <td><?= renderStatusBadge($emp['TrangThai']) ?></td>

                        <td style="display:flex; gap:6px;">
                            <a href="<?= url('admin', 'employees', ['edit' => $emp['MaNV']]) ?>"
                               class="button button-light button-sm">
                                Sửa
                            </a>

                            <form method="POST"
                                  action="<?= url('admin', 'deleteEmployee') ?>"
                                  onsubmit="return confirm('Xóa / ngừng hoạt động nhân viên <?= e($emp['MaNV']) ?>?');">

                                <input type="hidden"
                                       name="MaNV"
                                       value="<?= e($emp['MaNV']) ?>">

                                <button type="submit"
                                        class="button button-danger button-sm">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

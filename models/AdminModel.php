
<?php
class AdminModel
{
    // Lấy dữ liệu tổng quan hệ thống
    public static function getOverview(): array
    {
        $db = DB::getInstance();

        $accounts = $db->query(
            'SELECT TenDN, TrangThaiTaiKhoan, SoLanDangNhapSai,
                    VaiTro, MaKH, MaNV
             FROM TAI_KHOAN
             ORDER BY VaiTro, TenDN'
        )->fetchAll();

        $stats = $db->query(
            'SELECT
                (SELECT COUNT(*) FROM XE) AS totalCars,
                (SELECT COUNT(*) FROM HOP_DONG_THUE) AS totalContracts,
                (SELECT COUNT(*) FROM KHACH_HANG) AS totalCustomers'
        )->fetch();

        return [
            'accounts' => $accounts,
            'stats' => $stats
        ];
    }

    // Lấy danh sách và tìm kiếm nhân viên
    public static function listEmployees(string $keyword = ''): array
    {
        $db = DB::getInstance();

        if (trim($keyword) === '') {
            return $db->query(
                'SELECT * FROM NHAN_VIEN ORDER BY MaNV'
            )->fetchAll();
        }

        $kw = '%' . trim($keyword) . '%';

        $stmt = $db->prepare(
            'SELECT *
             FROM NHAN_VIEN
             WHERE MaNV LIKE ?
                OR HoTen LIKE ?
                OR DienThoai LIKE ?
             ORDER BY MaNV'
        );

        $stmt->execute([$kw, $kw, $kw]);

        return $stmt->fetchAll();
    }

    // Thêm mới hoặc cập nhật nhân viên
    public static function saveEmployee(
        array $payload,
        ?string $editingMaNV = null
    ): array {
        $hoTen = trim($payload['HoTen'] ?? '');
        $dienThoai = trim($payload['DienThoai'] ?? '');
        $moTa = trim($payload['MoTa'] ?? '');

        // Kiểm tra dữ liệu bắt buộc
        if ($hoTen === '' || $dienThoai === '') {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập đầy đủ Họ tên và Số điện thoại.'
            ];
        }

        // Kiểm tra độ dài dữ liệu
        if (mb_strlen($hoTen) > 100 || mb_strlen($moTa) > 255) {
            return [
                'success' => false,
                'message' => 'Họ tên hoặc mô tả vượt quá độ dài cho phép.'
            ];
        }

        // Kiểm tra số điện thoại
        if (!isValidPhone($dienThoai)) {
            return [
                'success' => false,
                'message' => 'Số điện thoại không hợp lệ (phải gồm đúng 10 chữ số).'
            ];
        }

        $db = DB::getInstance();

        // Trường hợp cập nhật nhân viên
        if ($editingMaNV !== null) {
            $stmt = $db->prepare(
                'UPDATE NHAN_VIEN
                 SET HoTen = ?, DienThoai = ?, MoTa = ?
                 WHERE MaNV = ?'
            );

            $stmt->execute([
                $hoTen,
                $dienThoai,
                $moTa ?: null,
                $editingMaNV
            ]);

            return [
                'success' => true,
                'message' => "Cập nhật nhân viên {$editingMaNV} thành công!"
            ];
        }

        // Khóa để tránh hai lần thêm nhân viên tạo cùng mã
        $lock = $db->query(
            "SELECT GET_LOCK('auk_them_nhan_vien', 10)"
        )->fetchColumn();

        if ((int) $lock !== 1) {
            return [
                'success' => false,
                'message' => 'Hệ thống đang bận. Vui lòng thử lại.'
            ];
        }

        try {
            // Bắt đầu giao dịch
            $db->beginTransaction();

            // Tìm số thứ tự mã nhân viên lớn nhất
            $stmt = $db->query(
                "SELECT COALESCE(
                    MAX(CAST(SUBSTRING(MaNV, 3) AS UNSIGNED)), 0
                 )
                 FROM NHAN_VIEN
                 WHERE MaNV REGEXP '^NV[0-9]+$'"
            );

            $soThuTu = (int) $stmt->fetchColumn();

            // Tạo mã nhân viên tiếp theo
            do {
                $soThuTu++;

                $maNV = 'NV' . str_pad(
                    $soThuTu,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $tenDN = strtolower($maNV);

                // Kiểm tra tên đăng nhập đã tồn tại chưa
                $check = $db->prepare(
                    'SELECT TenDN
                     FROM TAI_KHOAN
                     WHERE TenDN = ?'
                );

                $check->execute([$tenDN]);

                $taiKhoanTonTai = $check->fetch();

            } while ($taiKhoanTonTai);

            // Mật khẩu mặc định cho nhân viên
            $matKhauTam = '11111111';

            // Mã hóa mật khẩu trước khi lưu
            $matKhauHash = password_hash(
                $matKhauTam,
                PASSWORD_DEFAULT
            );

            // Thêm thông tin nhân viên
            $stmtNV = $db->prepare(
                "INSERT INTO NHAN_VIEN
                    (MaNV, HoTen, DienThoai, MoTa, TrangThai)
                 VALUES (?, ?, ?, ?, 'Đang làm việc')"
            );

            $stmtNV->execute([
                $maNV,
                $hoTen,
                $dienThoai,
                $moTa ?: 'Nhân viên'
            ]);

            // Tạo tài khoản đăng nhập cho nhân viên
            $stmtTK = $db->prepare(
                "INSERT INTO TAI_KHOAN
                    (TenDN, MatKhau, TrangThaiTaiKhoan,
                     SoLanDangNhapSai, VaiTro, MaKH, MaNV)
                 VALUES (?, ?, 'Hoạt động', 0, 'Nhân viên', NULL, ?)"
            );

            $stmtTK->execute([
                $tenDN,
                $matKhauHash,
                $maNV
            ]);

            // Hoàn tất giao dịch
            $db->commit();

            return [
                'success' => true,
                'message' => "Thêm nhân viên thành công!"
                    . " | Mã nhân viên: {$maNV}"
                    . " | Tên đăng nhập: {$tenDN}"
                    . " | Mật khẩu mặc định: {$matKhauTam}"
            ];

        } catch (Throwable $e) {
            // Có lỗi thì hoàn tác dữ liệu
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return [
                'success' => false,
                'message' => 'Thêm nhân viên thất bại. Vui lòng kiểm tra dữ liệu và thử lại.'
            ];

        } finally {
            // Giải phóng khóa
            $db->query(
                "SELECT RELEASE_LOCK('auk_them_nhan_vien')"
            );
        }
    }

    // Xóa hoặc ngừng hoạt động nhân viên
    public static function deleteEmployee(string $maNV): array
    {
        $db = DB::getInstance();

        if ($maNV === '') {
            return [
                'success' => false,
                'message' => 'Mã nhân viên không hợp lệ.'
            ];
        }

        try {
            $db->beginTransaction();

            // Kiểm tra nhân viên có dữ liệu liên quan không
            $stmt = $db->prepare(
                'SELECT
                    (SELECT COUNT(*) FROM DON_DAT_XE WHERE MaNV = ?) +
                    (SELECT COUNT(*) FROM HOP_DONG_THUE WHERE MaNV = ?) +
                    (SELECT COUNT(*) FROM BAO_DUONG WHERE MaNV = ?)
                    AS RefCount'
            );

            $stmt->execute([
                $maNV,
                $maNV,
                $maNV
            ]);

            $refCount = (int) $stmt->fetch()['RefCount'];

            if ($refCount > 0) {
                // Có dữ liệu liên quan: ngừng hoạt động nhân viên
                $updNV = $db->prepare(
                    "UPDATE NHAN_VIEN
                     SET TrangThai = 'Ngừng hoạt động'
                     WHERE MaNV = ?"
                );

                $updNV->execute([$maNV]);

                // Khóa tài khoản đăng nhập
                $updTK = $db->prepare(
                    "UPDATE TAI_KHOAN
                     SET TrangThaiTaiKhoan = 'Tạm khóa'
                     WHERE MaNV = ?"
                );

                $updTK->execute([$maNV]);

                $db->commit();

                return [
                    'success' => true,
                    'message' => "Nhân viên {$maNV} có dữ liệu liên quan, đã chuyển sang trạng thái Ngừng hoạt động và khóa tài khoản."
                ];
            }

            // Không có dữ liệu liên quan: xóa tài khoản trước
            $delTK = $db->prepare(
                'DELETE FROM TAI_KHOAN WHERE MaNV = ?'
            );

            $delTK->execute([$maNV]);

            // Sau đó xóa nhân viên
            $delNV = $db->prepare(
                'DELETE FROM NHAN_VIEN WHERE MaNV = ?'
            );

            $delNV->execute([$maNV]);

            $db->commit();

            return [
                'success' => true,
                'message' => "Đã xóa nhân viên {$maNV} và tài khoản đăng nhập thành công!"
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return [
                'success' => false,
                'message' => 'Không thể xóa nhân viên. Vui lòng kiểm tra lại dữ liệu.'
            ];
        }
    }
}

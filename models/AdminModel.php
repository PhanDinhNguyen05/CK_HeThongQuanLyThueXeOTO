<?php
class AdminModel
{
    public static function getOverview(): array
    {
        $db = DB::getInstance();
        $accounts = $db->query(
            'SELECT TenDN, TrangThaiTaiKhoan, SoLanDangNhapSai, VaiTro, MaKH, MaNV FROM TAI_KHOAN ORDER BY VaiTro, TenDN'
        )->fetchAll();
        $stats = $db->query(
            'SELECT (SELECT COUNT(*) FROM XE) AS totalCars,
                    (SELECT COUNT(*) FROM HOP_DONG_THUE) AS totalContracts,
                    (SELECT COUNT(*) FROM KHACH_HANG) AS totalCustomers'
        )->fetch();
        return ['accounts' => $accounts, 'stats' => $stats];
    }

    public static function listEmployees(string $keyword = ''): array
    {
        $db = DB::getInstance();
        if (trim($keyword) === '') {
            return $db->query('SELECT * FROM NHAN_VIEN ORDER BY MaNV')->fetchAll();
        }
        $kw = '%' . trim($keyword) . '%';
        $stmt = $db->prepare('SELECT * FROM NHAN_VIEN WHERE MaNV LIKE ? OR HoTen LIKE ? OR DienThoai LIKE ? ORDER BY MaNV');
        $stmt->execute([$kw, $kw, $kw]);
        return $stmt->fetchAll();
    }

    public static function saveEmployee(array $payload, ?string $editingMaNV = null): array
    {
        $maNV = strtoupper(trim($payload['MaNV'] ?? ''));
        $hoTen = trim($payload['HoTen'] ?? '');
        $dienThoai = trim($payload['DienThoai'] ?? '');
        $moTa = trim($payload['MoTa'] ?? '');

        if ($maNV === '' || $hoTen === '' || $dienThoai === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ Mã nhân viên, Họ tên và Số điện thoại.'];
        }
        if (!isValidPhone($dienThoai)) {
            return ['success' => false, 'message' => 'Số điện thoại không hợp lệ (phải gồm đúng 10 chữ số).'];
        }

        $db = DB::getInstance();
        if ($editingMaNV) {
            $stmt = $db->prepare('UPDATE NHAN_VIEN SET HoTen = ?, DienThoai = ?, MoTa = ? WHERE MaNV = ?');
            $stmt->execute([$hoTen, $dienThoai, $moTa, $editingMaNV]);
            return ['success' => true, 'message' => "Cập nhật nhân viên {$editingMaNV} thành công!"];
        }

        $dup = $db->prepare('SELECT MaNV FROM NHAN_VIEN WHERE LOWER(MaNV) = LOWER(?)');
        $dup->execute([$maNV]);
        if ($dup->fetch()) {
            return ['success' => false, 'message' => 'Mã nhân viên đã tồn tại trong hệ thống.'];
        }

        $stmt = $db->prepare(
            "INSERT INTO NHAN_VIEN (MaNV, HoTen, DienThoai, MoTa, TrangThai) VALUES (?, ?, ?, ?, 'Đang làm việc')"
        );
        $stmt->execute([$maNV, $hoTen, $dienThoai, $moTa ?: 'Nhân viên']);
        return ['success' => true, 'message' => "Thêm nhân viên {$maNV} thành công!"];
    }

    public static function deleteEmployee(string $maNV): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare(
            'SELECT (SELECT COUNT(*) FROM DON_DAT_XE WHERE MaNV = ?) +
                    (SELECT COUNT(*) FROM HOP_DONG_THUE WHERE MaNV = ?) +
                    (SELECT COUNT(*) FROM BAO_DUONG WHERE MaNV = ?) AS RefCount'
        );
        $stmt->execute([$maNV, $maNV, $maNV]);
        if ((int) $stmt->fetch()['RefCount'] > 0) {
            $upd = $db->prepare("UPDATE NHAN_VIEN SET TrangThai = 'Ngừng hoạt động' WHERE MaNV = ?");
            $upd->execute([$maNV]);
            return ['success' => true, 'message' => "Nhân viên {$maNV} có dữ liệu liên quan, đã chuyển sang trạng thái Ngừng hoạt động."];
        }

        $del = $db->prepare('DELETE FROM NHAN_VIEN WHERE MaNV = ?');
        $del->execute([$maNV]);
        return ['success' => true, 'message' => "Đã xóa nhân viên {$maNV} thành công!"];
    }
}

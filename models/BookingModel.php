<?php
class BookingModel
{
    public static function listForCustomer(string $maKH): array
    {
        $stmt = DB::getInstance()->prepare(
            'SELECT d.*, m.TenMauXe, m.GiaThueNgay
             FROM DON_DAT_XE d
             LEFT JOIN MAU_XE m ON m.MaMauXe = d.MaMauXe
             WHERE d.MaKH = ?
             ORDER BY d.NgayDat DESC, d.MaDD DESC'
        );
        $stmt->execute([$maKH]);
        return $stmt->fetchAll();
    }

    public static function listAll(string $keyword = '', string $status = 'Tất cả'): array
    {
        $sql = 'SELECT d.*, m.TenMauXe, kh.HoVaTen, kh.DienThoai, kh.GiayPhepLaiXe
                FROM DON_DAT_XE d
                LEFT JOIN MAU_XE m ON m.MaMauXe = d.MaMauXe
                LEFT JOIN KHACH_HANG kh ON kh.MaKH = d.MaKH
                WHERE 1=1';
        $params = [];
        if (trim($keyword) !== '') {
            $sql .= ' AND (d.MaDD LIKE ? OR kh.HoVaTen LIKE ?)';
            $kw = '%' . trim($keyword) . '%';
            $params[] = $kw;
            $params[] = $kw;
        }
        if ($status !== '' && $status !== 'Tất cả') {
            $sql .= ' AND d.TrangThai = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY d.NgayDat DESC, d.MaDD DESC';
        $stmt = DB::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(string $maKH, string $maMauXe, string $ngayNhan, string $ngayTra): array
    {
        $today = todayISO();
        if ($ngayNhan === '' || $ngayTra === '') {
            return ['success' => false, 'message' => 'Vui lòng chọn đầy đủ ngày nhận xe và ngày trả xe.'];
        }
        if ($ngayNhan < $today) {
            return ['success' => false, 'message' => 'Ngày nhận xe không được trước ngày hiện tại.'];
        }
        if ($ngayTra <= $ngayNhan) {
            return ['success' => false, 'message' => 'Ngày trả xe phải sau ngày nhận xe.'];
        }

        $db = DB::getInstance();
        $khStmt = $db->prepare('SELECT * FROM KHACH_HANG WHERE MaKH = ?');
        $khStmt->execute([$maKH]);
        $customer = $khStmt->fetch();
        if (!$customer || empty($customer['GiayPhepLaiXe']) || (!empty($customer['HanGPLX']) && $customer['HanGPLX'] < $today)) {
            return ['success' => false, 'message' => 'Giấy phép lái xe trong hồ sơ thiếu hoặc đã hết hiệu lực.'];
        }

        $mStmt = $db->prepare('SELECT * FROM MAU_XE WHERE MaMauXe = ?');
        $mStmt->execute([$maMauXe]);
        $model = $mStmt->fetch();
        if (!$model) {
            return ['success' => false, 'message' => 'Mẫu xe không tồn tại trong hệ thống.'];
        }

        $cStmt = $db->prepare("SELECT COUNT(*) AS cnt FROM XE WHERE MaMauXe = ? AND TrangThai = 'Sẵn sàng'");
        $cStmt->execute([$maMauXe]);
        if ((int) $cStmt->fetch()['cnt'] === 0) {
            return ['success' => false, 'message' => 'Hiện không có xe sẵn sàng thuộc mẫu đã chọn. Vui lòng chọn mẫu xe khác.'];
        }

        $dup = $db->prepare(
            "SELECT MaDD FROM DON_DAT_XE
             WHERE MaKH = ? AND MaMauXe = ?
               AND TrangThai IN ('Chờ xác nhận', 'Đã xác nhận')
               AND NOT (NgayTra <= ? OR NgayNhan >= ?)"
        );
        $dup->execute([$maKH, $maMauXe, $ngayNhan, $ngayTra]);
        if ($existing = $dup->fetch()) {
            return ['success' => false, 'message' => "Bạn đã có đơn {$existing['MaDD']} còn hiệu lực cho mẫu xe và khoảng thời gian này."];
        }

        $days = calcDays($ngayNhan, $ngayTra);
        $tongGia = (float) $model['GiaThueNgay'] * $days;
        $maDD = DB::nextCode('DD', 'DON_DAT_XE', 'MaDD', 3);

        $ins = $db->prepare(
            "INSERT INTO DON_DAT_XE (MaDD, NgayDat, NgayNhan, NgayTra, TongGia, TrangThai, LyDo, MaKH, MaMauXe, MaNV)
             VALUES (?, ?, ?, ?, ?, 'Chờ xác nhận', '', ?, ?, NULL)"
        );
        $ins->execute([$maDD, $today, $ngayNhan, $ngayTra, $tongGia, $maKH, $maMauXe]);
        return ['success' => true, 'maDD' => $maDD, 'message' => "Đặt thuê xe thành công! Mã đơn của bạn là {$maDD}."];
    }

    public static function cancel(string $maDD, array $user): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM DON_DAT_XE WHERE MaDD = ?');
        $stmt->execute([$maDD]);
        $bk = $stmt->fetch();
        if (!$bk) {
            return ['success' => false, 'message' => 'Không tìm thấy đơn đặt xe.'];
        }
        if ($user['VaiTro'] === 'Khách hàng' && $bk['MaKH'] !== $user['MaKH']) {
            return ['success' => false, 'message' => 'Bạn không có quyền hủy đơn đặt xe này.'];
        }
        if (!in_array($bk['TrangThai'], ['Chờ xác nhận', 'Đã xác nhận'], true)) {
            return ['success' => false, 'message' => 'Chỉ được hủy đơn đang ở trạng thái Chờ xác nhận hoặc Đã xác nhận.'];
        }
        $upd = $db->prepare("UPDATE DON_DAT_XE SET TrangThai = 'Đã hủy', LyDo = ? WHERE MaDD = ?");
        $upd->execute(['Hủy lúc ' . todayISO(), $maDD]);
        return ['success' => true, 'message' => "Đã hủy đơn đặt xe {$maDD} thành công."];
    }

    public static function process(string $maDD, string $maNV, string $action, string $lyDo = ''): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM DON_DAT_XE WHERE MaDD = ?');
        $stmt->execute([$maDD]);
        $bk = $stmt->fetch();
        if (!$bk) {
            return ['success' => false, 'message' => 'Không tìm thấy đơn đặt xe.'];
        }
        if ($bk['TrangThai'] !== 'Chờ xác nhận') {
            return ['success' => false, 'message' => 'Đơn đặt xe đã được xử lý trước đó.'];
        }

        if ($action === 'approve') {
            $cStmt = $db->prepare("SELECT COUNT(*) AS cnt FROM XE WHERE MaMauXe = ? AND TrangThai = 'Sẵn sàng'");
            $cStmt->execute([$bk['MaMauXe']]);
            if ((int) $cStmt->fetch()['cnt'] === 0) {
                return ['success' => false, 'message' => 'Mẫu xe hiện không có xe sẵn sàng! Vui lòng kiểm tra kho xe hoặc từ chối đơn.'];
            }
            $upd = $db->prepare("UPDATE DON_DAT_XE SET TrangThai = 'Đã xác nhận', MaNV = ?, LyDo = '' WHERE MaDD = ?");
            $upd->execute([$maNV, $maDD]);
            return ['success' => true, 'message' => "Đã xác nhận đơn đặt xe {$maDD}!"];
        }

        if ($action === 'reject') {
            if (trim($lyDo) === '') {
                return ['success' => false, 'message' => 'Vui lòng nhập lý do từ chối đơn đặt xe.'];
            }
            $upd = $db->prepare("UPDATE DON_DAT_XE SET TrangThai = 'Từ chối', MaNV = ?, LyDo = ? WHERE MaDD = ?");
            $upd->execute([$maNV, trim($lyDo), $maDD]);
            return ['success' => true, 'message' => "Đã từ chối đơn {$maDD} và lưu lý do."];
        }

        return ['success' => false, 'message' => 'Hành động xử lý không hợp lệ.'];
    }

    public static function requestExtension(string $maDD, string $maKH, string $ngayTraMoi, string $lyDo = ''): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM DON_DAT_XE WHERE MaDD = ? AND MaKH = ?');
        $stmt->execute([$maDD, $maKH]);
        $bk = $stmt->fetch();
        if (!$bk) {
            return ['success' => false, 'message' => 'Không tìm thấy đơn đặt xe phù hợp.'];
        }
        if (!in_array($bk['TrangThai'], ['Chờ xác nhận', 'Đã xác nhận'], true)) {
            return ['success' => false, 'message' => 'Đơn đặt xe ở trạng thái hiện tại không thể gia hạn.'];
        }
        if ($ngayTraMoi === '' || $ngayTraMoi <= $bk['NgayTra']) {
            return ['success' => false, 'message' => 'Ngày trả mới phải sau ngày trả hiện tại.'];
        }

        $pend = $db->prepare(
            "SELECT MaYC FROM YEU_CAU_GIA_HAN WHERE LoaiYeuCau = 'Gia hạn đặt chỗ' AND MaDoiTuong = ? AND TrangThai = 'Chờ xét duyệt'"
        );
        $pend->execute([$maDD]);
        if ($pend->fetch()) {
            return ['success' => false, 'message' => 'Đơn đặt xe này đã có yêu cầu gia hạn đang chờ duyệt.'];
        }

        $maYC = DB::nextCode('YC', 'YEU_CAU_GIA_HAN', 'MaYC', 3);
        $ins = $db->prepare(
            "INSERT INTO YEU_CAU_GIA_HAN (MaYC, LoaiYeuCau, MaDoiTuong, MaKH, GoiHoacNgayDeNghi, LyDo, NgayGui, TrangThai, LyDoTuChoi)
             VALUES (?, 'Gia hạn đặt chỗ', ?, ?, ?, ?, ?, 'Chờ xét duyệt', '')"
        );
        $ins->execute([
            $maYC,
            $maDD,
            $maKH,
            $ngayTraMoi,
            trim($lyDo) ?: 'Khách hàng yêu cầu gia hạn thời gian trả xe',
            todayISO(),
        ]);
        return ['success' => true, 'message' => "Đã gửi yêu cầu gia hạn đặt chỗ {$maYC} (Chờ xét duyệt)."];
    }
}

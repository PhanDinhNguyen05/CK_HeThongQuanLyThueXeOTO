
<?php
class CustomerModel
{
    public static function listAll(): array
    {
        return DB::getInstance()
            ->query('SELECT * FROM KHACH_HANG ORDER BY MaKH')
            ->fetchAll();
    }

    public static function getProfile(string $maKH): ?array
    {
        $db = DB::getInstance();

        $stmt = $db->prepare(
            'SELECT * FROM KHACH_HANG WHERE MaKH = ?'
        );
        $stmt->execute([$maKH]);

        $customer = $stmt->fetch();

        if (!$customer) {
            return null;
        }

        $s2 = $db->prepare(
            'SELECT * FROM THANH_VIEN WHERE MaKH = ?'
        );
        $s2->execute([$maKH]);

        $customer['thanhVien'] = $s2->fetch() ?: null;

        return $customer;
    }

    public static function updateProfile(string $maKH, array $payload): array
    {
        $dienThoai = trim($payload['DienThoai'] ?? '');
        $email = trim($payload['email'] ?? '');
        $diaChi = trim($payload['DiaChi'] ?? '');

        if (!isValidPhone($dienThoai)) {
            return [
                'success' => false,
                'message' => 'Số điện thoại phải gồm đúng 10 chữ số.'
            ];
        }

        if (!isValidEmail($email)) {
            return [
                'success' => false,
                'message' => 'Email không hợp lệ hoặc đang để trống.'
            ];
        }

        $db = DB::getInstance();

        $s1 = $db->prepare(
            'SELECT MaKH FROM KHACH_HANG
             WHERE MaKH <> ? AND DienThoai = ?'
        );
        $s1->execute([$maKH, $dienThoai]);

        if ($s1->fetch()) {
            return [
                'success' => false,
                'message' => 'Số điện thoại đã được sử dụng bởi khách hàng khác.'
            ];
        }

        $s2 = $db->prepare(
            'SELECT MaKH FROM KHACH_HANG
             WHERE MaKH <> ? AND LOWER(email) = LOWER(?)'
        );
        $s2->execute([$maKH, $email]);

        if ($s2->fetch()) {
            return [
                'success' => false,
                'message' => 'Email đã được sử dụng bởi khách hàng khác.'
            ];
        }

        $upd = $db->prepare(
            'UPDATE KHACH_HANG
             SET DienThoai = ?, email = ?, DiaChi = ?
             WHERE MaKH = ?'
        );
        $upd->execute([
            $dienThoai,
            $email,
            $diaChi,
            $maKH
        ]);

        return [
            'success' => true,
            'message' => 'Cập nhật thông tin cá nhân thành công!'
        ];
    }

    // Đăng ký thành viên với thời hạn mặc định 1 năm
    public static function registerMembership(string $maKH): array
    {
        $db = DB::getInstance();

        $check = $db->prepare(
            'SELECT MaTV FROM THANH_VIEN WHERE MaKH = ?'
        );
        $check->execute([$maKH]);

        if ($check->fetch()) {
            return [
                'success' => false,
                'message' => 'Bạn đã là thành viên của hệ thống.'
            ];
        }

        $maTV = DB::nextCode(
            'TV',
            'THANH_VIEN',
            'MaTV',
            3
        );

        $today = todayISO();

        // Thời hạn thành viên mặc định là 1 năm
        $expiry = date(
            'Y-m-d',
            strtotime('+1 year', strtotime($today))
        );

        $stmt = $db->prepare(
            "INSERT INTO THANH_VIEN
            (MaTV, MaKH, TinhTrang, NgayBatDau, NgayHetHan, DiemTichLuy)
            VALUES (?, ?, 'Hoạt động', ?, ?, 0)"
        );

        $stmt->execute([
            $maTV,
            $maKH,
            $today,
            $expiry
        ]);

        return [
            'success' => true,
            'message' => "Đăng ký thành viên thành công! Mã thành viên của bạn là {$maTV}."
        ];
    }

    // Gửi yêu cầu gia hạn thành viên cố định 1 năm
    public static function requestMembershipExtension(
        string $maKH,
        string $goiGiaHan
    ): array {
        $db = DB::getInstance();

        $profile = self::getProfile($maKH);
        $member = $profile['thanhVien'] ?? null;

        if (!$member) {
            return [
                'success' => false,
                'message' => 'Bạn chưa đăng ký thành viên.'
            ];
        }

        if (!empty($profile['BiCamThue'])) {
            return [
                'success' => false,
                'message' => 'Tài khoản thành viên đang bị cấm thuê, không thể gia hạn.'
            ];
        }

        // Kiểm tra công nợ
        $debt = $db->prepare(
            "SELECT
                (SELECT COUNT(*)
                 FROM HOP_DONG_THUE
                 WHERE MaKH = ? AND TienConNo > 0)
                +
                (SELECT COUNT(*)
                 FROM KHOAN_PHAT
                 WHERE MaKH = ?
                 AND TrangThaiThanhToan = 'Chưa thanh toán')
                AS DebtCount"
        );

        $debt->execute([$maKH, $maKH]);

        if ((int) $debt->fetch()['DebtCount'] > 0) {
            return [
                'success' => false,
                'message' => 'Bạn còn khoản chưa thanh toán. Vui lòng thanh toán trước khi gia hạn thành viên.'
            ];
        }

        // Chỉ được gia hạn khi còn tối đa 30 ngày hoặc đã hết hạn
        $daysLeft = (int) ceil(
            (strtotime($member['NgayHetHan']) - strtotime(todayISO())) / 86400
        );

        if ($daysLeft > 30) {
            return [
                'success' => false,
                'message' => "Thẻ thành viên còn {$daysLeft} ngày. Chỉ được gia hạn khi còn tối đa 30 ngày hoặc đã hết hạn."
            ];
        }

        // Kiểm tra yêu cầu gia hạn đang chờ xét duyệt
        $pend = $db->prepare(
            "SELECT MaYC
             FROM YEU_CAU_GIA_HAN
             WHERE LoaiYeuCau = 'Gia hạn thành viên'
             AND MaDoiTuong = ?
             AND TrangThai = 'Chờ xét duyệt'"
        );

        $pend->execute([$member['MaTV']]);

        if ($pend->fetch()) {
            return [
                'success' => false,
                'message' => 'Bạn đã có yêu cầu gia hạn thành viên đang chờ xét duyệt.'
            ];
        }

        // Không lấy gói gia hạn từ người dùng.
        // Hệ thống luôn cố định thời hạn 1 năm và phí 900.000đ.
        $goiGiaHan = 'Gia hạn 1 Năm (900.000đ)';

        $maYC = DB::nextCode(
            'YC',
            'YEU_CAU_GIA_HAN',
            'MaYC',
            3
        );

        $stmt = $db->prepare(
            "INSERT INTO YEU_CAU_GIA_HAN
            (
                MaYC,
                LoaiYeuCau,
                MaDoiTuong,
                MaKH,
                GoiHoacNgayDeNghi,
                LyDo,
                NgayGui,
                TrangThai,
                LyDoTuChoi
            )
            VALUES (
                ?, 'Gia hạn thành viên', ?, ?, ?,
                'Gia hạn thẻ thành viên AUK', ?,
                'Chờ xét duyệt', ''
            )"
        );

        $stmt->execute([
            $maYC,
            $member['MaTV'],
            $maKH,
            $goiGiaHan,
            todayISO()
        ]);

        return [
            'success' => true,
            'message' => "Đã tiếp nhận yêu cầu gia hạn thành viên {$maYC}. Thời hạn gia hạn là 1 năm (12 tháng), phí 900.000đ. Yêu cầu đang chờ xét duyệt."
        ];
    }

    // Lấy lịch sử yêu cầu gia hạn thành viên
    public static function getMemberExtensionRequests(string $maKH): array
    {
        $stmt = DB::getInstance()->prepare(
            "SELECT *
             FROM YEU_CAU_GIA_HAN
             WHERE MaKH = ?
             AND LoaiYeuCau = 'Gia hạn thành viên'
             ORDER BY NgayGui DESC, MaYC DESC"
        );

        $stmt->execute([$maKH]);

        return $stmt->fetchAll();
    }
}

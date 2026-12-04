
<?php
class AuthModel
{
    // CHỨC NĂNG ĐĂNG KÝ
    public static function register(array $payload): array
    {
        $hoVaTen = trim($payload['HoVaTen'] ?? '');
        $gioiTinh = trim($payload['GioiTinh'] ?? '');
        $dienThoai = trim($payload['DienThoai'] ?? '');
        $soDinhDanh = trim($payload['SoDinhDanh'] ?? '');
        $gplx = trim($payload['GiayPhepLaiXe'] ?? '');
        $email = trim($payload['email'] ?? '');
        $diaChi = trim($payload['DiaChi'] ?? '');
        $tenDN = trim($payload['TenDN'] ?? '');
        $matKhau = $payload['MatKhau'] ?? '';

        if (
            $hoVaTen == '' || $gioiTinh == '' ||
            $dienThoai == '' || $soDinhDanh == '' ||
            $gplx == '' || $email == '' ||
            $tenDN == '' || $matKhau == ''
        ) {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập đầy đủ các trường bắt buộc.'
            ];
        }

        if (!preg_match('/^[0-9]{10}$/', $dienThoai)) {
            return [
                'success' => false,
                'message' => 'Số điện thoại phải gồm đúng 10 chữ số.'
            ];
        }

        if (!preg_match('/^[0-9]{12}$/', $soDinhDanh)) {
            return [
                'success' => false,
                'message' => 'CCCD phải gồm đúng 12 chữ số.'
            ];
        }

        if (strlen($gplx) < 6) {
            return [
                'success' => false,
                'message' => 'Số giấy phép lái xe phải có ít nhất 6 ký tự.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Email không đúng định dạng.'
            ];
        }

        if (strlen($matKhau) < 8) {
            return [
                'success' => false,
                'message' => 'Mật khẩu phải có ít nhất 8 ký tự.'
            ];
        }

        $db = DB::getInstance();

        try {
            $db->beginTransaction();

            // Kiểm tra tên đăng nhập
            $stmt = $db->prepare(
                'SELECT TenDN FROM TAI_KHOAN
                 WHERE LOWER(TenDN) = LOWER(?)'
            );
            $stmt->execute([$tenDN]);

            if ($stmt->fetch()) {
                $db->rollBack();

                return [
                    'success' => false,
                    'message' => 'Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.'
                ];
            }

            // Kiểm tra CCCD
            $stmt = $db->prepare(
                'SELECT MaKH FROM KHACH_HANG WHERE SoDinhDanh = ?'
            );
            $stmt->execute([$soDinhDanh]);

            if ($stmt->fetch()) {
                $db->rollBack();

                return [
                    'success' => false,
                    'message' => 'Số CCCD đã tồn tại trong hệ thống.'
                ];
            }

            // Kiểm tra giấy phép lái xe
            $stmt = $db->prepare(
                'SELECT MaKH FROM KHACH_HANG WHERE GiayPhepLaiXe = ?'
            );
            $stmt->execute([$gplx]);

            if ($stmt->fetch()) {
                $db->rollBack();

                return [
                    'success' => false,
                    'message' => 'Số giấy phép lái xe đã tồn tại.'
                ];
            }

            // Tạo mã khách hàng
            $maKH = DB::nextCode('KH', 'KHACH_HANG', 'MaKH', 2);

            // Thêm khách hàng
            $stmt = $db->prepare(
                'INSERT INTO KHACH_HANG
                (MaKH, HoVaTen, GioiTinh, DienThoai, SoDinhDanh,
                 GiayPhepLaiXe, HanGPLX, email, DiaChi, BiCamThue)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)'
            );

            $stmt->execute([
                $maKH,
                $hoVaTen,
                $gioiTinh,
                $dienThoai,
                $soDinhDanh,
                $gplx,
                '2030-12-31',
                $email,
                $diaChi
            ]);

            // Mã hóa mật khẩu
            $matKhauMaHoa = password_hash(
                $matKhau,
                PASSWORD_BCRYPT
            );

            // Tạo tài khoản khách hàng
            $stmt = $db->prepare(
                'INSERT INTO TAI_KHOAN
                (TenDN, MatKhau, TrangThaiTaiKhoan,
                 SoLanDangNhapSai, VaiTro, MaKH, MaNV)
                VALUES (?, ?, ?, 0, ?, ?, NULL)'
            );

            $stmt->execute([
                $tenDN,
                $matKhauMaHoa,
                'Hoạt động',
                'Khách hàng',
                $maKH
            ]);

            $db->commit();

            return [
                'success' => true,
                'message' => 'Đăng ký tài khoản thành công!'
            ];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return [
                'success' => false,
                'message' => 'Lỗi đăng ký: ' . $e->getMessage()
            ];
        }
    }

    // CHỨC NĂNG ĐĂNG NHẬP
    public static function login(string $tenDN, string $matKhau): array
    {
        $tenDN = trim($tenDN);

        if ($tenDN == '' || $matKhau == '') {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập tên đăng nhập và mật khẩu.'
            ];
        }

        $db = DB::getInstance();

        // Tìm tài khoản
        $stmt = $db->prepare(
            'SELECT * FROM TAI_KHOAN
             WHERE LOWER(TenDN) = LOWER(?)'
        );
        $stmt->execute([$tenDN]);

        $acc = $stmt->fetch();

        if (!$acc) {
            return [
                'success' => false,
                'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'
            ];
        }

        // Kiểm tra trạng thái tài khoản
        if ($acc['TrangThaiTaiKhoan'] == 'Vô hiệu hóa') {
            return [
                'success' => false,
                'message' => 'Tài khoản đã bị vô hiệu hóa.'
            ];
        }

        if ($acc['TrangThaiTaiKhoan'] == 'Tạm khóa') {
            return [
                'success' => false,
                'message' => 'Tài khoản đã bị tạm khóa.'
            ];
        }

        // Kiểm tra mật khẩu
        if (!password_verify($matKhau, $acc['MatKhau'])) {
            $soLanSai = (int) $acc['SoLanDangNhapSai'] + 1;

            if ($soLanSai >= 5) {
                $trangThai = 'Tạm khóa';
            } else {
                $trangThai = $acc['TrangThaiTaiKhoan'];
            }

            $stmt = $db->prepare(
                'UPDATE TAI_KHOAN
                 SET SoLanDangNhapSai = ?, TrangThaiTaiKhoan = ?
                 WHERE TenDN = ?'
            );

            $stmt->execute([
                $soLanSai,
                $trangThai,
                $acc['TenDN']
            ]);

            if ($soLanSai >= 5) {
                return [
                    'success' => false,
                    'message' => 'Bạn đã nhập sai 5 lần. Tài khoản đã bị khóa.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Mật khẩu không đúng. Bạn còn '
                    . (5 - $soLanSai) . ' lần thử.'
            ];
        }

        // Đăng nhập thành công: đặt lại số lần sai
        $stmt = $db->prepare(
            'UPDATE TAI_KHOAN
             SET SoLanDangNhapSai = 0
             WHERE TenDN = ?'
        );
        $stmt->execute([$acc['TenDN']]);

        // Lấy họ tên người đăng nhập
        $hoTen = $acc['TenDN'];

        if ($acc['VaiTro'] == 'Khách hàng' && $acc['MaKH']) {
            $stmt = $db->prepare(
                'SELECT HoVaTen FROM KHACH_HANG WHERE MaKH = ?'
            );
            $stmt->execute([$acc['MaKH']]);

            $row = $stmt->fetch();
            $hoTen = $row['HoVaTen'] ?? $tenDN;

        } elseif ($acc['MaNV']) {
            $stmt = $db->prepare(
                'SELECT HoTen FROM NHAN_VIEN WHERE MaNV = ?'
            );
            $stmt->execute([$acc['MaNV']]);

            $row = $stmt->fetch();
            $hoTen = $row['HoTen'] ?? $tenDN;
        }

        // Kiểm tra nhân viên có đang dùng mật khẩu mặc định không
        $mustChangePassword = false;

        if ($acc['VaiTro'] == 'Nhân viên') {
            $mustChangePassword = password_verify(
                '11111111',
                $acc['MatKhau']
            );
        }

        return [
            'success' => true,
            'mustChangePassword' => $mustChangePassword,
            'user' => [
                'TenDN' => $acc['TenDN'],
                'VaiTro' => $acc['VaiTro'],
                'MaKH' => $acc['MaKH'],
                'MaNV' => $acc['MaNV'],
                'HoTen' => $hoTen
            ]
        ];
    }

    // CHỨC NĂNG ĐỔI MẬT KHẨU LẦN ĐẦU
    public static function changePassword(
        string $tenDN,
        string $matKhauMoi
    ): array {
        $matKhauMoi = trim($matKhauMoi);

        if (strlen($matKhauMoi) < 8) {
            return [
                'success' => false,
                'message' => 'Mật khẩu mới phải có ít nhất 8 ký tự.'
            ];
        }

        if ($matKhauMoi === '11111111') {
            return [
                'success' => false,
                'message' => 'Bạn không được tiếp tục sử dụng mật khẩu mặc định.'
            ];
        }

        $db = DB::getInstance();

        try {
            // Kiểm tra tài khoản nhân viên
            $stmt = $db->prepare(
                "SELECT TenDN FROM TAI_KHOAN
                 WHERE TenDN = ?
                   AND VaiTro = 'Nhân viên'
                   AND TrangThaiTaiKhoan = 'Hoạt động'"
            );

            $stmt->execute([$tenDN]);

            if (!$stmt->fetch()) {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy tài khoản nhân viên hợp lệ.'
                ];
            }

            // Mã hóa mật khẩu mới
            $matKhauMaHoa = password_hash(
                $matKhauMoi,
                PASSWORD_DEFAULT
            );

            // Cập nhật mật khẩu
            $stmt = $db->prepare(
                "UPDATE TAI_KHOAN
                 SET MatKhau = ?, SoLanDangNhapSai = 0
                 WHERE TenDN = ?
                   AND VaiTro = 'Nhân viên'"
            );

            $stmt->execute([
                $matKhauMaHoa,
                $tenDN
            ]);

            return [
                'success' => true,
                'message' => 'Đổi mật khẩu thành công!'
            ];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Không thể đổi mật khẩu. Vui lòng thử lại.'
            ];
        }
    }
}

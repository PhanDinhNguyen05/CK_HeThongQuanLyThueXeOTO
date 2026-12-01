<?php
class AuthModel
{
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
        $matKhau = (string) ($payload['MatKhau'] ?? '');

        if ($hoVaTen === '' || $gioiTinh === '' || $tenDN === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ họ tên, giới tính và tên đăng nhập.'];
        }
        if (!isValidPhone($dienThoai)) {
            return ['success' => false, 'message' => 'Số điện thoại phải gồm đúng 10 chữ số và không chứa ký tự chữ.'];
        }
        if (!isValidCCCD($soDinhDanh)) {
            return ['success' => false, 'message' => 'Số định danh (CCCD) không hợp lệ (9-12 chữ số).'];
        }
        if (!isValidLicense($gplx)) {
            return ['success' => false, 'message' => 'Số giấy phép lái xe phải có ít nhất 6 ký tự.'];
        }
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Email không được để trống và phải đúng định dạng.'];
        }
        if (!isValidPassword($matKhau)) {
            return ['success' => false, 'message' => 'Mật khẩu phải có ít nhất 8 ký tự.'];
        }

        $db = DB::getInstance();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT TenDN FROM TAI_KHOAN WHERE LOWER(TenDN) = LOWER(?)');
            $stmt->execute([$tenDN]);
            if ($stmt->fetch()) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Tên đăng nhập đã tồn tại, vui lòng chọn tên khác.'];
            }

            $stmt = $db->prepare('SELECT MaKH FROM KHACH_HANG WHERE SoDinhDanh = ?');
            $stmt->execute([$soDinhDanh]);
            if ($stmt->fetch()) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Số định danh đã tồn tại trong hệ thống.'];
            }

            $stmt = $db->prepare('SELECT MaKH FROM KHACH_HANG WHERE GiayPhepLaiXe = ?');
            $stmt->execute([$gplx]);
            if ($stmt->fetch()) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Số giấy phép lái xe đã tồn tại trong hệ thống.'];
            }

            $maKH = DB::nextCode('KH', 'KHACH_HANG', 'MaKH', 2);

            $stmt = $db->prepare(
                'INSERT INTO KHACH_HANG (MaKH, HoVaTen, GioiTinh, DienThoai, SoDinhDanh, GiayPhepLaiXe, HanGPLX, email, DiaChi, BiCamThue)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)'
            );
            $stmt->execute([$maKH, $hoVaTen, $gioiTinh, $dienThoai, $soDinhDanh, $gplx, '2030-12-31', $email, $diaChi]);

            $hash = password_hash($matKhau, PASSWORD_BCRYPT);
            $stmt = $db->prepare(
                'INSERT INTO TAI_KHOAN (TenDN, MatKhau, TrangThaiTaiKhoan, SoLanDangNhapSai, VaiTro, MaKH, MaNV)
                 VALUES (?, ?, ?, 0, ?, ?, NULL)'
            );
            $stmt->execute([$tenDN, $hash, 'Hoạt động', 'Khách hàng', $maKH]);

            $db->commit();
            return ['success' => true, 'message' => 'Đăng ký tài khoản khách hàng thành công! Bạn có thể đăng nhập ngay.'];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi hệ thống khi đăng ký: ' . $e->getMessage()];
        }
    }

    public static function login(string $tenDN, string $matKhau): array
    {
        $username = trim($tenDN);
        if ($username === '' || $matKhau === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.'];
        }

        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM TAI_KHOAN WHERE LOWER(TenDN) = LOWER(?)');
        $stmt->execute([$username]);
        $acc = $stmt->fetch();

        if (!$acc) {
            return ['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.'];
        }
        if ($acc['TrangThaiTaiKhoan'] === 'Vô hiệu hóa') {
            return ['success' => false, 'message' => 'Tài khoản không hợp lệ hoặc đã bị vô hiệu hóa.'];
        }
        if ($acc['TrangThaiTaiKhoan'] === 'Tạm khóa') {
            return ['success' => false, 'message' => 'Tài khoản đã bị tạm khóa do nhập sai quá 5 lần. Vui lòng liên hệ bộ phận hỗ trợ.'];
        }

        if (!password_verify($matKhau, $acc['MatKhau'])) {
            $nextFails = (int) $acc['SoLanDangNhapSai'] + 1;
            $shouldLock = $nextFails >= 5;
            $upd = $db->prepare('UPDATE TAI_KHOAN SET SoLanDangNhapSai = ?, TrangThaiTaiKhoan = ? WHERE TenDN = ?');
            $upd->execute([$nextFails, $shouldLock ? 'Tạm khóa' : $acc['TrangThaiTaiKhoan'], $acc['TenDN']]);

            if ($shouldLock) {
                return ['success' => false, 'message' => 'Bạn đã nhập sai mật khẩu 5 lần. Tài khoản đã bị tạm khóa, vui lòng liên hệ hỗ trợ.'];
            }
            return ['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng (còn ' . (5 - $nextFails) . ' lần thử).'];
        }

        $upd = $db->prepare('UPDATE TAI_KHOAN SET SoLanDangNhapSai = 0 WHERE TenDN = ?');
        $upd->execute([$acc['TenDN']]);

        $hoTen = $acc['TenDN'];
        if ($acc['VaiTro'] === 'Khách hàng' && $acc['MaKH']) {
            $s = $db->prepare('SELECT HoVaTen FROM KHACH_HANG WHERE MaKH = ?');
            $s->execute([$acc['MaKH']]);
            $row = $s->fetch();
            $hoTen = $row['HoVaTen'] ?? $acc['TenDN'];
        } elseif ($acc['MaNV']) {
            $s = $db->prepare('SELECT HoTen FROM NHAN_VIEN WHERE MaNV = ?');
            $s->execute([$acc['MaNV']]);
            $row = $s->fetch();
            $hoTen = $row['HoTen'] ?? $acc['TenDN'];
        }

        return [
            'success' => true,
            'user' => [
                'TenDN' => $acc['TenDN'],
                'VaiTro' => $acc['VaiTro'],
                'MaKH' => $acc['MaKH'],
                'MaNV' => $acc['MaNV'],
                'HoTen' => $hoTen,
            ],
        ];
    }
}

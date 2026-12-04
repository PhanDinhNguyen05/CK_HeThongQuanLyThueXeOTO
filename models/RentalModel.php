
<?php
class RentalModel
{
    public static function listContracts(array $user, string $status = 'Tất cả', string $from = '', string $to = ''): array
    {
        $sql = 'SELECT hd.*, x.BienSo, x.MaVach, m.TenMauXe, kh.HoVaTen, kh.DienThoai
                FROM HOP_DONG_THUE hd
                LEFT JOIN XE x ON x.MaXe = hd.MaXe
                LEFT JOIN MAU_XE m ON m.MaMauXe = x.MaMauXe
                LEFT JOIN KHACH_HANG kh ON kh.MaKH = hd.MaKH
                WHERE 1=1';
        $params = [];

        if ($user['VaiTro'] === 'Khách hàng') {
            $sql .= ' AND hd.MaKH = ?';
            $params[] = $user['MaKH'];
        }

        if ($status !== '' && $status !== 'Tất cả') {
            $sql .= ' AND hd.TrangThaiHopDong = ?';
            $params[] = $status;
        }

        if ($from !== '') {
            $sql .= ' AND hd.NgayBatDau >= ?';
            $params[] = $from;
        }

        if ($to !== '') {
            $sql .= ' AND hd.NgayBatDau <= ?';
            $params[] = $to;
        }

        $sql .= ' ORDER BY hd.NgayLap DESC, hd.MaHD DESC';

        $stmt = DB::getInstance()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function createContract(string $maNV, array $payload): array
    {
        $maDD = trim($payload['MaDD'] ?? '') ?: null;
        $maXe = trim($payload['MaXe'] ?? '');
        $customerMode = $payload['customerMode'] ?? 'member';
        $maKH = trim($payload['MaKH'] ?? '');
        $ngayNhan = trim($payload['NgayNhan'] ?? '');
        $ngayTra = trim($payload['NgayTra'] ?? '');
        $tienDatCoc = (float) ($payload['TienDatCoc'] ?? 3000000);
        $noiDung = trim($payload['NoiDung'] ?? '');
        $phuongThuc = trim($payload['PhuongThuc'] ?? 'Tiền mặt');

        if ($maXe === '') {
            return ['success' => false, 'message' => 'Vui lòng chọn chiếc xe cụ thể đang ở trạng thái Sẵn sàng.'];
        }

        if ($ngayNhan === '' || $ngayTra === '' || $ngayTra <= $ngayNhan) {
            return ['success' => false, 'message' => 'Ngày nhận và ngày trả xe không hợp lệ.'];
        }

        $db = DB::getInstance();
        $db->beginTransaction();

        try {
            $cStmt = $db->prepare(
                'SELECT x.*, m.TenMauXe, m.GiaThueNgay
                 FROM XE x
                 JOIN MAU_XE m ON m.MaMauXe = x.MaMauXe
                 WHERE x.MaXe = ?'
            );
            $cStmt->execute([$maXe]);
            $car = $cStmt->fetch();

            if (!$car || $car['TrangThai'] !== 'Sẵn sàng') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Xe được chọn không tồn tại hoặc không ở trạng thái Sẵn sàng.'];
            }

            if ($customerMode === 'member') {
                $kStmt = $db->prepare('SELECT * FROM KHACH_HANG WHERE MaKH = ?');
                $kStmt->execute([$maKH]);
                $customer = $kStmt->fetch();

                if (!$customer) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Vui lòng chọn khách hàng.'];
                }

                if (!empty($customer['BiCamThue'])) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Khách hàng thuộc danh sách bị cấm thuê, không thể lập hợp đồng.'];
                }

                if (empty($customer['GiayPhepLaiXe']) || (!empty($customer['HanGPLX']) && $customer['HanGPLX'] < todayISO())) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Giấy phép lái xe của khách hàng thiếu hoặc đã hết hiệu lực.'];
                }

                $dStmt = $db->prepare(
                    "SELECT COUNT(*) AS cnt
                     FROM KHOAN_PHAT
                     WHERE MaKH = ? AND TrangThaiThanhToan = 'Chưa thanh toán'"
                );
                $dStmt->execute([$maKH]);

                if ((int) $dStmt->fetch()['cnt'] > 0) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Khách hàng còn khoản nợ chưa thanh toán. Vui lòng thu nợ trước khi lập hợp đồng.'];
                }
            } else {
                $wName = trim($payload['walkin_HoVaTen'] ?? '');
                $wPhone = trim($payload['walkin_DienThoai'] ?? '');
                $wCccd = trim($payload['walkin_SoDinhDanh'] ?? '');
                $wLic = trim($payload['walkin_GiayPhepLaiXe'] ?? '');

                if ($wName === '' || !isValidPhone($wPhone) || !isValidLicense($wLic)) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ Tên, SĐT (10 chữ số) và GPLX hợp lệ cho khách vãng lai.'];
                }

                $maKH = DB::nextCode('KH', 'KHACH_HANG', 'MaKH', 2);

                $insK = $db->prepare(
                    "INSERT INTO KHACH_HANG
                     (MaKH, HoVaTen, GioiTinh, DienThoai, SoDinhDanh, GiayPhepLaiXe, HanGPLX, email, DiaChi, BiCamThue)
                     VALUES (?, ?, 'Khác', ?, ?, ?, '2030-12-31', '', 'Khách vãng lai', 0)"
                );
                $insK->execute([$maKH, $wName, $wPhone, $wCccd ?: ('VL-' . $maKH), $wLic]);

                $db->prepare('INSERT INTO KHACH_VANG_LAI (MaKH) VALUES (?)')->execute([$maKH]);
            }

            $days = calcDays($ngayNhan, $ngayTra);
            $tongTien = (float) $car['GiaThueNgay'] * $days;
            $maHD = DB::nextCode('HD', 'HOP_DONG_THUE', 'MaHD', 3);
            $soHD = 'AUK-2026-' . preg_replace('/\D+/', '', $maHD);

            $content = $noiDung ?: "Thuê xe {$car['TenMauXe']} ({$car['BienSo']}) - {$days} ngày ({$phuongThuc})";

            $insHD = $db->prepare(
                "INSERT INTO HOP_DONG_THUE
                 (MaHD, SoHD, NgayLap, NgayBatDau, NgayTra, NgayTraThucTe, TongTien, TienDatCoc, TienDaThu, TienConNo, NoiDung, TrangThaiHopDong, MucNhienLieuGiao, MaDD, MaXe, MaNV, MaKH)
                 VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?, 0, ?, 'Đang thuê', 'Đầy bình (100%)', ?, ?, ?, ?)"
            );

            $insHD->execute([
                $maHD, $soHD, todayISO(), $ngayNhan, $ngayTra,
                $tongTien, $tienDatCoc, $tongTien, $content,
                $maDD, $maXe, $maNV, $maKH
            ]);

            $db->prepare("UPDATE XE SET TrangThai = 'Đang thuê' WHERE MaXe = ?")
                ->execute([$maXe]);

            if ($maDD) {
                $db->prepare("UPDATE DON_DAT_XE SET TrangThai = 'Đã thực hiện' WHERE MaDD = ?")
                    ->execute([$maDD]);
            }

            $db->commit();

            return [
                'success' => true,
                'message' => "Lập hợp đồng thuê xe {$maHD} thành công! Xe {$car['BienSo']} đã chuyển sang Đang thuê."
            ];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return ['success' => false, 'message' => 'Lỗi lập hợp đồng: ' . $e->getMessage()];
        }
    }

    public static function processReturn(string $maHD, string $ngayTraThucTe, string $mucNhienLieu, string $tinhTrangXe, string $ghiChu = ''): array
    {
        $db = DB::getInstance();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'SELECT hd.*, x.BienSo
                 FROM HOP_DONG_THUE hd
                 JOIN XE x ON x.MaXe = hd.MaXe
                 WHERE hd.MaHD = ?'
            );
            $stmt->execute([$maHD]);
            $hd = $stmt->fetch();

            if (!$hd || $hd['TrangThaiHopDong'] !== 'Đang thuê') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Không tìm thấy hợp đồng đang thuê phù hợp.'];
            }

            $returnDate = $ngayTraThucTe ?: todayISO();
            $nextContent = trim($ghiChu) !== '' ? ($hd['NoiDung'] . ' | Trả xe: ' . trim($ghiChu)) : $hd['NoiDung'];
            $nextCarStatus = $tinhTrangXe === 'Hư hỏng' ? 'Bảo trì' : 'Sẵn sàng';

            $db->prepare(
                "UPDATE HOP_DONG_THUE
                 SET TrangThaiHopDong = 'Hoàn tất', NgayTraThucTe = ?, NoiDung = ?
                 WHERE MaHD = ?"
            )->execute([$returnDate, $nextContent, $maHD]);

            $db->prepare('UPDATE XE SET TrangThai = ? WHERE MaXe = ?')
                ->execute([$nextCarStatus, $hd['MaXe']]);

            $penalties = [];
            $lateDays = $returnDate > $hd['NgayTra'] ? calcDays($hd['NgayTra'], $returnDate) : 0;

            if ($lateDays > 0) {
                $penalties[] = [
                    'Trả xe trễ hạn',
                    "Trễ {$lateDays} ngày so với hạn trả " . formatDate($hd['NgayTra']),
                    $lateDays * 300000
                ];
            }

            if ($mucNhienLieu !== 'Đầy bình (100%)') {
                $penalties[] = ['Thiếu nhiên liệu', "Mức nhiên liệu khi trả: {$mucNhienLieu}", 250000];
            }

            if ($tinhTrangXe !== 'Bình thường') {
                $fee = $tinhTrangXe === 'Hư hỏng' ? 1500000 : 400000;
                $penalties[] = [
                    'Hư hỏng xe',
                    "Tình trạng thực tế: {$tinhTrangXe}" . ($ghiChu ? " ({$ghiChu})" : ''),
                    $fee
                ];
            }

            foreach ($penalties as $p) {
                $maPhat = DB::nextCode('PH', 'KHOAN_PHAT', 'MaKhoanPhat', 3);

                $db->prepare(
                    "INSERT INTO KHOAN_PHAT
                     (MaKhoanPhat, MaHD, MaKH, LoaiViPham, MoTa, SoTienPhat, NgayPhat, TrangThaiThanhToan)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 'Chưa thanh toán')"
                )->execute([
                    $maPhat, $hd['MaHD'], $hd['MaKH'],
                    $p[0], $p[1], $p[2], $returnDate
                ]);
            }

            $db->commit();

            $extra = count($penalties) > 0
                ? ' Đã ghi nhận ' . count($penalties) . ' khoản phát sinh.'
                : '';

            return [
                'success' => true,
                'message' => "Đã hoàn tất trả xe {$hd['BienSo']}. Xe chuyển sang {$nextCarStatus}.{$extra}"
            ];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return ['success' => false, 'message' => 'Lỗi xử lý trả xe: ' . $e->getMessage()];
        }
    }

    public static function listPenalties(): array
    {
        return DB::getInstance()->query(
            'SELECT kp.*, kh.HoVaTen, hd.SoHD
             FROM KHOAN_PHAT kp
             LEFT JOIN KHACH_HANG kh ON kh.MaKH = kp.MaKH
             LEFT JOIN HOP_DONG_THUE hd ON hd.MaHD = kp.MaHD
             ORDER BY kp.NgayPhat DESC, kp.MaKhoanPhat DESC'
        )->fetchAll();
    }

    public static function createPenalty(string $maHD, string $loaiViPham, string $moTa, float $soTien): array
    {
        if (trim($moTa) === '' || $soTien <= 0) {
            return ['success' => false, 'message' => 'Vui lòng nhập mô tả vi phạm và số tiền phạt dương hợp lệ.'];
        }

        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT MaHD, MaKH FROM HOP_DONG_THUE WHERE MaHD = ?');
        $stmt->execute([$maHD]);
        $hd = $stmt->fetch();

        if (!$hd) {
            return ['success' => false, 'message' => 'Không tìm thấy hợp đồng thuê xe.'];
        }

        $code = DB::nextCode('PH', 'KHOAN_PHAT', 'MaKhoanPhat', 3);

        $db->prepare(
            "INSERT INTO KHOAN_PHAT
             (MaKhoanPhat, MaHD, MaKH, LoaiViPham, MoTa, SoTienPhat, NgayPhat, TrangThaiThanhToan)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'Chưa thanh toán')"
        )->execute([
            $code, $hd['MaHD'], $hd['MaKH'],
            $loaiViPham, trim($moTa), $soTien, todayISO()
        ]);

        return [
            'success' => true,
            'message' => "Đã lập khoản phạt {$code} (" . formatCurrency($soTien) . ') với trạng thái Chưa thanh toán.'
        ];
    }

    public static function requestContractExtension(string $maHD, string $maKH, string $ngayTraDeNghi): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM HOP_DONG_THUE WHERE MaHD = ? AND MaKH = ?');
        $stmt->execute([$maHD, $maKH]);
        $hd = $stmt->fetch();

        if (!$hd || $hd['TrangThaiHopDong'] !== 'Đang thuê') {
            return ['success' => false, 'message' => 'Chỉ được gia hạn hợp đồng đang ở trạng thái Đang thuê.'];
        }

        if ($ngayTraDeNghi === '' || $ngayTraDeNghi <= $hd['NgayTra']) {
            return ['success' => false, 'message' => 'Ngày trả đề nghị phải sau ngày trả hiện tại của hợp đồng.'];
        }

        $debt = $db->prepare(
            "SELECT COUNT(*) AS cnt
             FROM KHOAN_PHAT
             WHERE MaHD = ? AND TrangThaiThanhToan = 'Chưa thanh toán'"
        );
        $debt->execute([$maHD]);

        if ((float) $hd['TienConNo'] > 0 || (int) $debt->fetch()['cnt'] > 0) {
            return ['success' => false, 'message' => 'Hợp đồng còn khoản chưa thanh toán. Vui lòng thanh toán trước khi gia hạn.'];
        }

        $pend = $db->prepare(
            "SELECT MaYC
             FROM YEU_CAU_GIA_HAN
             WHERE LoaiYeuCau = 'Gia hạn hợp đồng'
             AND MaDoiTuong = ?
             AND TrangThai = 'Chờ xét duyệt'"
        );
        $pend->execute([$maHD]);

        if ($pend->fetch()) {
            return ['success' => false, 'message' => 'Hợp đồng này đã có yêu cầu gia hạn đang chờ xét duyệt.'];
        }

        $maYC = DB::nextCode('YC', 'YEU_CAU_GIA_HAN', 'MaYC', 3);

        $db->prepare(
            "INSERT INTO YEU_CAU_GIA_HAN
             (MaYC, LoaiYeuCau, MaDoiTuong, MaKH, GoiHoacNgayDeNghi, LyDo, NgayGui, TrangThai, LyDoTuChoi)
             VALUES (?, 'Gia hạn hợp đồng', ?, ?, ?, 'Gia hạn hợp đồng đang thuê', ?, 'Chờ xét duyệt', '')"
        )->execute([$maYC, $maHD, $maKH, $ngayTraDeNghi, todayISO()]);

        return [
            'success' => true,
            'message' => "Đã gửi yêu cầu gia hạn hợp đồng {$maYC} (Chờ xét duyệt)."
        ];
    }

    public static function listExtensionRequests(string $type = ''): array
    {
        $sql = 'SELECT yc.*, kh.HoVaTen
                FROM YEU_CAU_GIA_HAN yc
                LEFT JOIN KHACH_HANG kh ON kh.MaKH = yc.MaKH';
        $params = [];

        if ($type !== '') {
            $sql .= ' WHERE yc.LoaiYeuCau = ?';
            $params[] = $type;
        }

        $sql .= ' ORDER BY yc.NgayGui DESC, yc.MaYC DESC';

        $stmt = DB::getInstance()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function reviewExtension(string $maYC, string $action, string $lyDoTuChoi = ''): array
    {
        $db = DB::getInstance();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare('SELECT * FROM YEU_CAU_GIA_HAN WHERE MaYC = ?');
            $stmt->execute([$maYC]);
            $req = $stmt->fetch();

            if (!$req) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Không tìm thấy yêu cầu gia hạn.'];
            }

            if ($req['TrangThai'] !== 'Chờ xét duyệt') {
                $db->rollBack();
                return ['success' => false, 'message' => 'Yêu cầu gia hạn này đã được xử lý trước đó.'];
            }

            if ($action === 'approve') {
                if ($req['LoaiYeuCau'] === 'Gia hạn thành viên') {
                    $s = $db->prepare('SELECT * FROM THANH_VIEN WHERE MaTV = ?');
                    $s->execute([$req['MaDoiTuong']]);
                    $mem = $s->fetch();

                    if (!$mem) {
                        $db->rollBack();
                        return [
                            'success' => false,
                            'message' => 'Không tìm thấy thẻ thành viên cần gia hạn.'
                        ];
                    }

                    // Gia hạn cố định 12 tháng
                    $today = todayISO();

                    // Nếu còn hạn: tính từ ngày hết hạn hiện tại.
                    // Nếu hết hạn: tính từ ngày duyệt.
                    $baseDate = $mem['NgayHetHan'] < $today
                        ? $today
                        : $mem['NgayHetHan'];

                    $newExp = date(
                        'Y-m-d',
                        strtotime('+12 months', strtotime($baseDate))
                    );

                    $db->prepare(
                        "UPDATE THANH_VIEN
                         SET NgayHetHan = ?, TinhTrang = 'Hoạt động'
                         WHERE MaTV = ?"
                    )->execute([$newExp, $req['MaDoiTuong']]);

                } elseif ($req['LoaiYeuCau'] === 'Gia hạn hợp đồng') {
                    $db->prepare('UPDATE HOP_DONG_THUE SET NgayTra = ? WHERE MaHD = ?')
                        ->execute([$req['GoiHoacNgayDeNghi'], $req['MaDoiTuong']]);

                } elseif ($req['LoaiYeuCau'] === 'Gia hạn đặt chỗ') {
                    $s = $db->prepare(
                        'SELECT d.*, m.GiaThueNgay
                         FROM DON_DAT_XE d
                         JOIN MAU_XE m ON m.MaMauXe = d.MaMauXe
                         WHERE d.MaDD = ?'
                    );
                    $s->execute([$req['MaDoiTuong']]);

                    if ($bk = $s->fetch()) {
                        $days = calcDays($bk['NgayNhan'], $req['GoiHoacNgayDeNghi']);
                        $newTotal = $days > 0
                            ? (float) $bk['GiaThueNgay'] * $days
                            : (float) $bk['TongGia'];

                        $db->prepare(
                            'UPDATE DON_DAT_XE SET NgayTra = ?, TongGia = ? WHERE MaDD = ?'
                        )->execute([
                            $req['GoiHoacNgayDeNghi'],
                            $newTotal,
                            $req['MaDoiTuong']
                        ]);
                    }
                }

                $db->prepare(
                    "UPDATE YEU_CAU_GIA_HAN SET TrangThai = 'Đã phê duyệt' WHERE MaYC = ?"
                )->execute([$maYC]);

                $db->commit();

                return ['success' => true, 'message' => "Đã phê duyệt yêu cầu {$maYC}."];
            }

            if ($action === 'reject') {
                if (trim($lyDoTuChoi) === '') {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Vui lòng nhập lý do từ chối.'];
                }

                $db->prepare(
                    "UPDATE YEU_CAU_GIA_HAN
                     SET TrangThai = 'Từ chối', LyDoTuChoi = ?
                     WHERE MaYC = ?"
                )->execute([trim($lyDoTuChoi), $maYC]);

                $db->commit();

                return ['success' => true, 'message' => "Đã từ chối yêu cầu {$maYC}."];
            }

            $db->rollBack();

            return ['success' => false, 'message' => 'Hành động không hợp lệ.'];

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return ['success' => false, 'message' => 'Lỗi xét duyệt gia hạn: ' . $e->getMessage()];
        }
    }
}

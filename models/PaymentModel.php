<?php
class PaymentModel
{
    public static function getUnpaidItems(string $maKH): array
    {
        $db = DB::getInstance();
        $items = [];

        $s1 = $db->prepare('SELECT MaHD, NoiDung, TienConNo FROM HOP_DONG_THUE WHERE MaKH = ? AND TienConNo > 0');
        $s1->execute([$maKH]);
        foreach ($s1->fetchAll() as $c) {
            $items[] = [
                'id' => 'HD:' . $c['MaHD'],
                'ref' => $c['MaHD'],
                'type' => 'Tiền thuê xe',
                'title' => $c['NoiDung'],
                'amount' => (float) $c['TienConNo'],
            ];
        }

        $s2 = $db->prepare("SELECT MaKhoanPhat, LoaiViPham, MoTa, SoTienPhat FROM KHOAN_PHAT WHERE MaKH = ? AND TrangThaiThanhToan = 'Chưa thanh toán'");
        $s2->execute([$maKH]);
        foreach ($s2->fetchAll() as $p) {
            $items[] = [
                'id' => 'PH:' . $p['MaKhoanPhat'],
                'ref' => $p['MaKhoanPhat'],
                'type' => $p['LoaiViPham'],
                'title' => $p['LoaiViPham'] . ' (' . $p['MoTa'] . ')',
                'amount' => (float) $p['SoTienPhat'],
            ];
        }
        return $items;
    }

    public static function getHistory(string $maKH): array
    {
        $stmt = DB::getInstance()->prepare(
            'SELECT * FROM GIAO_DICH_THANH_TOAN WHERE MaKH = ? ORDER BY NgayThanhToan DESC, MaGiaoDich DESC'
        );
        $stmt->execute([$maKH]);
        return $stmt->fetchAll();
    }

    public static function pay(string $maKH, array $payload): array
    {
        $itemId = trim($payload['itemId'] ?? '');
        $method = trim($payload['phuongThuc'] ?? '');
        $bank = trim($payload['nganHang'] ?? '');

        if ($itemId === '' || $method === '') {
            return ['success' => false, 'message' => 'Vui lòng chọn khoản cần thanh toán và phương thức thanh toán.'];
        }
        if ($method === 'Thẻ tín dụng') {
            $cardNumber = preg_replace('/\s+/', '', $payload['cardNumber'] ?? '');
            $cardHolder = trim($payload['cardHolder'] ?? '');
            $cardExpiry = trim($payload['cardExpiry'] ?? '');
            $cardCvv = trim($payload['cardCvv'] ?? '');
            if (!preg_match('/^\d{12,19}$/', $cardNumber) || $cardHolder === '' || !preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $cardExpiry) || !preg_match('/^\d{3,4}$/', $cardCvv)) {
                return ['success' => false, 'message' => 'Thông tin thẻ tín dụng chưa đầy đủ hoặc sai định dạng.'];
            }
        }
        if ($method === 'Ngân hàng' && $bank === '') {
            return ['success' => false, 'message' => 'Vui lòng chọn ngân hàng thanh toán.'];
        }

        $db = DB::getInstance();
        $db->beginTransaction();
        try {
            $amount = 0;
            $loai = '';
            $maHD = null;
            $maPhat = null;

            if (str_starts_with($itemId, 'HD:')) {
                $ref = substr($itemId, 3);
                $s = $db->prepare('SELECT * FROM HOP_DONG_THUE WHERE MaHD = ? AND MaKH = ? AND TienConNo > 0');
                $s->execute([$ref, $maKH]);
                $hd = $s->fetch();
                if (!$hd) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Không tìm thấy khoản hợp đồng cần thanh toán.'];
                }
                $amount = (float) $hd['TienConNo'];
                $loai = 'Tiền thuê xe';
                $maHD = $hd['MaHD'];
                $db->prepare('UPDATE HOP_DONG_THUE SET TienDaThu = TienDaThu + ?, TienConNo = 0 WHERE MaHD = ?')
                    ->execute([$amount, $maHD]);
            } elseif (str_starts_with($itemId, 'PH:')) {
                $ref = substr($itemId, 3);
                $s = $db->prepare("SELECT * FROM KHOAN_PHAT WHERE MaKhoanPhat = ? AND MaKH = ? AND TrangThaiThanhToan = 'Chưa thanh toán'");
                $s->execute([$ref, $maKH]);
                $ph = $s->fetch();
                if (!$ph) {
                    $db->rollBack();
                    return ['success' => false, 'message' => 'Không tìm thấy khoản phạt cần thanh toán.'];
                }
                $amount = (float) $ph['SoTienPhat'];
                $loai = $ph['LoaiViPham'];
                $maPhat = $ph['MaKhoanPhat'];
                $db->prepare("UPDATE KHOAN_PHAT SET TrangThaiThanhToan = 'Đã thanh toán' WHERE MaKhoanPhat = ?")
                    ->execute([$maPhat]);
            } else {
                $db->rollBack();
                return ['success' => false, 'message' => 'Mã khoản thanh toán không hợp lệ.'];
            }

            // Không lưu số thẻ và CVV
            $maGD = DB::nextCode('GD', 'GIAO_DICH_THANH_TOAN', 'MaGiaoDich', 3);
            $methodLabel = $method === 'Ngân hàng' ? "Ngân hàng ({$bank})" : $method;
            $db->prepare(
                "INSERT INTO GIAO_DICH_THANH_TOAN (MaGiaoDich, MaHD, MaKhoanPhat, MaKH, LoaiKhoan, SoTien, PhuongThuc, NgayThanhToan, TrangThai)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Thành công')"
            )->execute([$maGD, $maHD, $maPhat, $maKH, $loai, $amount, $methodLabel, todayISO()]);

            $db->commit();
            return ['success' => true, 'message' => "Thanh toán thành công! Mã giao dịch: {$maGD}."];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi thanh toán: ' . $e->getMessage()];
        }
    }
}

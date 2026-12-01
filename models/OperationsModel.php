<?php
class OperationsModel
{
    public static function listMaintenance(): array
    {
        return DB::getInstance()->query(
            'SELECT bd.*, x.BienSo, m.TenMauXe
             FROM BAO_DUONG bd
             LEFT JOIN XE x ON x.MaXe = bd.MaXe
             LEFT JOIN MAU_XE m ON m.MaMauXe = x.MaMauXe
             ORDER BY bd.NgayBaoDuong DESC, bd.MaBaoDuong DESC'
        )->fetchAll();
    }

    public static function createMaintenance(string $maNV, array $payload): array
    {
        $maXe = trim($payload['MaXe'] ?? '');
        $noiDung = trim($payload['NoiDungBaoDuong'] ?? '');
        $phi = (float) ($payload['PhiBaoDuong'] ?? -1);
        $soChungTu = trim($payload['SoChungTu'] ?? '');

        if ($maXe === '' || $noiDung === '' || $phi < 0) {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ xe, nội dung và phí bảo dưỡng hợp lệ.'];
        }

        $code = DB::nextCode('BD', 'BAO_DUONG', 'MaBaoDuong', 3);
        DB::getInstance()->prepare(
            'INSERT INTO BAO_DUONG (MaBaoDuong, MaXe, MaNV, NgayBaoDuong, NoiDungBaoDuong, PhiBaoDuong, SoChungTu)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([$code, $maXe, $maNV, todayISO(), $noiDung, $phi, $soChungTu ?: ('CT-' . $code)]);
        return ['success' => true, 'message' => "Ghi nhận bảo dưỡng {$code} thành công!"];
    }

    public static function listIncidents(): array
    {
        return DB::getInstance()->query(
            'SELECT sc.*, x.BienSo, hd.SoHD
             FROM SU_CO sc
             LEFT JOIN XE x ON x.MaXe = sc.MaXe
             LEFT JOIN HOP_DONG_THUE hd ON hd.MaHD = sc.MaHD
             ORDER BY sc.NgayGhiNhan DESC, sc.MaSuCo DESC'
        )->fetchAll();
    }

    public static function createIncident(array $payload): array
    {
        $maHD = trim($payload['MaHD'] ?? '');
        $loai = trim($payload['LoaiSuCo'] ?? '');
        $moTa = trim($payload['MoTa'] ?? '');
        $viTri = trim($payload['ViTri'] ?? '');
        $chiPhi = (float) ($payload['ChiPhiPhatSinh'] ?? 0);
        $chuyenPhapChe = !empty($payload['ChuyenPhapChe']);

        if ($maHD === '' || $moTa === '' || $viTri === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ hợp đồng, mô tả và vị trí sự cố.'];
        }

        $db = DB::getInstance();
        $db->beginTransaction();
        try {
            $s = $db->prepare('SELECT MaHD, MaXe FROM HOP_DONG_THUE WHERE MaHD = ?');
            $s->execute([$maHD]);
            $hd = $s->fetch();
            if (!$hd) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Không tìm thấy hợp đồng thuê xe.'];
            }

            $code = DB::nextCode('SC', 'SU_CO', 'MaSuCo', 3);
            $status = $chuyenPhapChe ? 'Đã chuyển Phòng Pháp chế' : 'Đã ghi nhận';
            $db->prepare(
                'INSERT INTO SU_CO (MaSuCo, MaHD, MaXe, LoaiSuCo, MoTa, ViTri, ChiPhiPhatSinh, ChuyenPhapChe, NgayGhiNhan, TrangThai)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$code, $hd['MaHD'], $hd['MaXe'], $loai, $moTa, $viTri, $chiPhi, $chuyenPhapChe ? 1 : 0, todayISO(), $status]);

            if ($loai === 'Tai nạn / Hư hỏng nghiêm trọng') {
                $db->prepare("UPDATE XE SET TrangThai = 'Bảo trì' WHERE MaXe = ?")->execute([$hd['MaXe']]);
            }

            $db->commit();
            return [
                'success' => true,
                'message' => $chuyenPhapChe
                    ? "Đã ghi nhận sự cố {$code} và chuyển hồ sơ sang Phòng Pháp chế."
                    : "Ghi nhận sự cố {$code} thành công!",
            ];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi ghi nhận sự cố: ' . $e->getMessage()];
        }
    }
}

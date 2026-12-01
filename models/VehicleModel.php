<?php
class VehicleModel
{
    public static function getBrands(): array
    {
        return DB::getInstance()->query('SELECT * FROM HANG_XE ORDER BY MaHang')->fetchAll();
    }

    public static function getSegments(): array
    {
        return DB::getInstance()->query('SELECT * FROM PHAN_KHUC_XE ORDER BY MaPhanKhuc')->fetchAll();
    }

    public static function searchModels(string $keyword = '', string $maPhanKhuc = '', string $maxPrice = ''): array
    {
        $db = DB::getInstance();
        $sql = "SELECT m.*, ts.SoChoNgoi, ts.HopSo, ts.NhienLieu, ts.DongCo,
                       pk.TenPhanKhuc, hx.TenHang,
                       (SELECT COUNT(*) FROM XE x WHERE x.MaMauXe = m.MaMauXe AND x.TrangThai = 'Sẵn sàng') AS SoXeSanSang
                FROM MAU_XE m
                LEFT JOIN THONG_SO_MAU_XE ts ON ts.MaMauXe = m.MaMauXe
                LEFT JOIN PHAN_KHUC_XE pk ON pk.MaPhanKhuc = m.MaPhanKhuc
                LEFT JOIN HANG_XE hx ON hx.MaHang = m.MaHang
                WHERE 1=1";
        $params = [];
        if (trim($keyword) !== '') {
            $sql .= ' AND (m.TenMauXe LIKE ? OR m.MaMauXe LIKE ? OR hx.TenHang LIKE ?)';
            $kw = '%' . trim($keyword) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }
        if ($maPhanKhuc !== '') {
            $sql .= ' AND m.MaPhanKhuc = ?';
            $params[] = $maPhanKhuc;
        }
        if ($maxPrice !== '' && is_numeric($maxPrice)) {
            $sql .= ' AND m.GiaThueNgay <= ?';
            $params[] = (float) $maxPrice;
        }
        $sql .= ' ORDER BY m.MaMauXe';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getModelById(string $maMauXe): ?array
    {
        $stmt = DB::getInstance()->prepare(
            "SELECT m.*, ts.SoChoNgoi, ts.HopSo, ts.NhienLieu, ts.DongCo,
                    pk.TenPhanKhuc, hx.TenHang,
                    (SELECT COUNT(*) FROM XE x WHERE x.MaMauXe = m.MaMauXe AND x.TrangThai = 'Sẵn sàng') AS SoXeSanSang
             FROM MAU_XE m
             LEFT JOIN THONG_SO_MAU_XE ts ON ts.MaMauXe = m.MaMauXe
             LEFT JOIN PHAN_KHUC_XE pk ON pk.MaPhanKhuc = m.MaPhanKhuc
             LEFT JOIN HANG_XE hx ON hx.MaHang = m.MaHang
             WHERE m.MaMauXe = ?"
        );
        $stmt->execute([$maMauXe]);
        return $stmt->fetch() ?: null;
    }

    public static function saveModel(array $payload, ?string $editingId = null): array
    {
        $ten = trim($payload['TenMauXe'] ?? '');
        $gia = (float) ($payload['GiaThueNgay'] ?? 0);
        $pk = trim($payload['MaPhanKhuc'] ?? '');
        $hang = trim($payload['MaHang'] ?? '');
        $dongCo = trim($payload['DongCo'] ?? '');
        $soCho = (int) ($payload['SoChoNgoi'] ?? 5);
        $hopSo = trim($payload['HopSo'] ?? 'Số tự động');
        $nhienLieu = trim($payload['NhienLieu'] ?? 'Xăng');
        $moTa = trim($payload['MoTa'] ?? '');
        $quangBa = trim($payload['NoiDungQuangBa'] ?? '');
        $poster = trim($payload['AnhPoster'] ?? '');

        if ($ten === '' || $dongCo === '' || $gia <= 0) {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ Tên mẫu xe, Động cơ và Giá thuê ngày dương.'];
        }

        $db = DB::getInstance();
        $dupSql = 'SELECT m.MaMauXe FROM MAU_XE m JOIN THONG_SO_MAU_XE ts ON ts.MaMauXe = m.MaMauXe
                   WHERE LOWER(m.TenMauXe) = LOWER(?) AND m.MaHang = ? AND LOWER(ts.DongCo) = LOWER(?)';
        $dupParams = [$ten, $hang, $dongCo];
        if ($editingId) {
            $dupSql .= ' AND m.MaMauXe <> ?';
            $dupParams[] = $editingId;
        }
        $dup = $db->prepare($dupSql);
        $dup->execute($dupParams);
        if ($dup->fetch()) {
            return ['success' => false, 'message' => 'Mẫu xe với cùng hãng và cấu hình động cơ đã tồn tại.'];
        }

        $db->beginTransaction();
        try {
            if ($editingId) {
                $stmt = $db->prepare(
                    'UPDATE MAU_XE SET TenMauXe = ?, MaPhanKhuc = ?, MaHang = ?, GiaThueNgay = ?, MoTa = ?, NoiDungQuangBa = ?, AnhPoster = ? WHERE MaMauXe = ?'
                );
                $stmt->execute([$ten, $pk, $hang, $gia, $moTa, $quangBa, $poster, $editingId]);

                $stmt2 = $db->prepare(
                    'UPDATE THONG_SO_MAU_XE SET SoChoNgoi = ?, HopSo = ?, NhienLieu = ?, DongCo = ? WHERE MaMauXe = ?'
                );
                $stmt2->execute([$soCho, $hopSo, $nhienLieu, $dongCo, $editingId]);
                $db->commit();
                return ['success' => true, 'message' => "Cập nhật mẫu xe {$editingId} thành công!"];
            }

            $maMauXe = DB::nextCode('MX', 'MAU_XE', 'MaMauXe', 2);
            $stmt = $db->prepare(
                'INSERT INTO MAU_XE (MaMauXe, TenMauXe, MaPhanKhuc, MaHang, GiaThueNgay, MoTa, NoiDungQuangBa, AnhPoster)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$maMauXe, $ten, $pk, $hang, $gia, $moTa, $quangBa, $poster]);

            $stmt2 = $db->prepare(
                'INSERT INTO THONG_SO_MAU_XE (MaMauXe, SoChoNgoi, HopSo, NhienLieu, DongCo) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt2->execute([$maMauXe, $soCho, $hopSo, $nhienLieu, $dongCo]);

            $db->commit();
            return ['success' => true, 'message' => "Thêm mẫu xe mới {$maMauXe} thành công!"];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => 'Lỗi lưu mẫu xe: ' . $e->getMessage()];
        }
    }

    public static function deleteModel(string $maMauXe): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare(
            'SELECT (SELECT COUNT(*) FROM XE WHERE MaMauXe = ?) + (SELECT COUNT(*) FROM DON_DAT_XE WHERE MaMauXe = ?) AS RefCount'
        );
        $stmt->execute([$maMauXe, $maMauXe]);
        if ((int) $stmt->fetch()['RefCount'] > 0) {
            return ['success' => false, 'message' => 'Không thể xóa mẫu xe vì đang được tham chiếu bởi xe hoặc đơn đặt xe.'];
        }
        $del = $db->prepare('DELETE FROM MAU_XE WHERE MaMauXe = ?');
        $del->execute([$maMauXe]);
        return ['success' => true, 'message' => "Đã xóa mẫu xe {$maMauXe} khỏi danh mục."];
    }

    public static function listCars(string $keyword = ''): array
    {
        $db = DB::getInstance();
        $sql = 'SELECT x.*, m.TenMauXe, m.GiaThueNgay FROM XE x LEFT JOIN MAU_XE m ON m.MaMauXe = x.MaMauXe WHERE 1=1';
        $params = [];
        if (trim($keyword) !== '') {
            $sql .= ' AND (x.BienSo LIKE ? OR x.MaXe LIKE ? OR m.TenMauXe LIKE ?)';
            $kw = '%' . trim($keyword) . '%';
            $params = [$kw, $kw, $kw];
        }
        $sql .= ' ORDER BY x.MaXe';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getReadyCars(): array
    {
        return DB::getInstance()->query(
            "SELECT x.*, m.TenMauXe, m.GiaThueNgay FROM XE x JOIN MAU_XE m ON m.MaMauXe = x.MaMauXe WHERE x.TrangThai = 'Sẵn sàng' ORDER BY x.MaXe"
        )->fetchAll();
    }

    public static function saveCar(array $payload, ?string $editingId = null): array
    {
        $bienSo = trim($payload['BienSo'] ?? '');
        $maMauXe = trim($payload['MaMauXe'] ?? '');
        $mauSac = trim($payload['MauSac'] ?? 'Trắng');
        $soKhung = trim($payload['SoKhung'] ?? '');
        $soMay = trim($payload['SoMay'] ?? '');
        $namSX = (int) ($payload['NamSanXuat'] ?? 2024);
        $soKm = (int) ($payload['SoKmHienTai'] ?? 0);
        $trangThai = trim($payload['TrangThai'] ?? 'Sẵn sàng');

        if ($bienSo === '' || $soKhung === '' || $soMay === '') {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ Biển số xe, Số khung và Số máy.'];
        }
        if ($soKm < 0) {
            return ['success' => false, 'message' => 'Số km hiện tại không được là số âm.'];
        }

        $db = DB::getInstance();
        $dupSql = 'SELECT MaXe FROM XE WHERE LOWER(BienSo) = LOWER(?)';
        $dupParams = [$bienSo];
        if ($editingId) {
            $dupSql .= ' AND MaXe <> ?';
            $dupParams[] = $editingId;
        }
        $dup = $db->prepare($dupSql);
        $dup->execute($dupParams);
        if ($dup->fetch()) {
            return ['success' => false, 'message' => 'Biển số xe đã tồn tại trong hệ thống.'];
        }

        try {
            if ($editingId) {
                $cur = $db->prepare('SELECT TrangThai FROM XE WHERE MaXe = ?');
                $cur->execute([$editingId]);
                $row = $cur->fetch();
                if (!$row) {
                    return ['success' => false, 'message' => 'Không tìm thấy xe.'];
                }
                if ($row['TrangThai'] === 'Đang thuê') {
                    return ['success' => false, 'message' => 'Xe đang được xử lý cho thuê, không thể cập nhật lúc này.'];
                }
                $stmt = $db->prepare(
                    'UPDATE XE SET BienSo = ?, MaMauXe = ?, MauSac = ?, SoKhung = ?, SoMay = ?, NamSanXuat = ?, SoKmHienTai = ?, TrangThai = ? WHERE MaXe = ?'
                );
                $stmt->execute([$bienSo, $maMauXe, $mauSac, $soKhung, $soMay, $namSX, $soKm, $trangThai, $editingId]);
                return ['success' => true, 'message' => "Cập nhật thông tin xe {$bienSo} thành công!"];
            }

            $maXe = DB::nextCode('XE', 'XE', 'MaXe', 2);
            $stmt = $db->prepare(
                "INSERT INTO XE (MaXe, BienSo, MaMauXe, MauSac, SoKhung, SoMay, NamSanXuat, SoKmHienTai, TrangThai, MaVach)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Sẵn sàng', ?)"
            );
            $stmt->execute([$maXe, $bienSo, $maMauXe, $mauSac, $soKhung, $soMay, $namSX, $soKm, 'BC-' . $maXe]);
            return ['success' => true, 'message' => "Thêm xe mới {$bienSo} ({$maXe}) thành công!"];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Không thể lưu xe (kiểm tra trùng Số khung / Số máy): ' . $e->getMessage()];
        }
    }

    public static function deleteCar(string $maXe): array
    {
        $db = DB::getInstance();
        $stmt = $db->prepare('SELECT * FROM XE WHERE MaXe = ?');
        $stmt->execute([$maXe]);
        $car = $stmt->fetch();
        if (!$car) {
            return ['success' => false, 'message' => 'Không tìm thấy xe.'];
        }
        if ($car['TrangThai'] === 'Đang thuê') {
            return ['success' => false, 'message' => 'Không được xóa xe khi xe đang ở trạng thái Đang thuê.'];
        }
        $upd = $db->prepare("UPDATE XE SET TrangThai = 'Ngừng hoạt động' WHERE MaXe = ?");
        $upd->execute([$maXe]);
        return ['success' => true, 'message' => "Đã chuyển xe {$car['BienSo']} sang trạng thái Ngừng hoạt động."];
    }
}

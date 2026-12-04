
<?php
class AIModel
{
    // Tìm xe theo tên xe, hãng, phân khúc và giá thuê
    public static function searchCars(
        string $keyword = '',
        string $maPhanKhuc = '',
        string $maxPrice = ''
    ): array {

        $db = DB::getInstance();

        // Câu truy vấn lấy thông tin xe
        $sql = "
            SELECT
                m.MaMauXe,
                m.TenMauXe,
                m.GiaThueNgay,
                m.MoTa,
                hx.TenHang,
                pk.TenPhanKhuc,
                ts.SoChoNgoi,

                (SELECT COUNT(*)
                 FROM XE x
                 WHERE x.MaMauXe = m.MaMauXe
                 AND x.TrangThai = 'Sẵn sàng'
                ) AS SoXeSanSang

            FROM MAU_XE m

            LEFT JOIN HANG_XE hx
                ON m.MaHang = hx.MaHang

            LEFT JOIN PHAN_KHUC_XE pk
                ON m.MaPhanKhuc = pk.MaPhanKhuc

            LEFT JOIN THONG_SO_MAU_XE ts
                ON m.MaMauXe = ts.MaMauXe

            WHERE 1 = 1
        ";

        // Lưu các giá trị cần tìm
        $params = [];

        // Tìm theo tên xe hoặc hãng xe
        if ($keyword !== '') {
            $sql .= "
                AND (
                    m.TenMauXe LIKE ?
                    OR hx.TenHang LIKE ?
                )
            ";

            $tuKhoa = '%' . $keyword . '%';

            $params[] = $tuKhoa;
            $params[] = $tuKhoa;
        }

        // Tìm theo phân khúc
        if ($maPhanKhuc !== '') {
            $sql .= " AND m.MaPhanKhuc = ?";
            $params[] = $maPhanKhuc;
        }

        // Tìm xe theo giá thuê tối đa
        if ($maxPrice !== '' && is_numeric($maxPrice)) {
            $sql .= " AND m.GiaThueNgay <= ?";
            $params[] = (float) $maxPrice;
        }

        // Chỉ lấy mẫu xe có xe đang sẵn sàng
        $sql .= "
            AND EXISTS (
                SELECT 1
                FROM XE x
                WHERE x.MaMauXe = m.MaMauXe
                AND x.TrangThai = 'Sẵn sàng'
            )
            ORDER BY m.GiaThueNgay ASC
            LIMIT 10
        ";

        // Thực hiện truy vấn
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}

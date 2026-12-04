
<?php

require_once __DIR__ . '/../models/AIModel.php';

class AIController
{
    // Chuyển tiếng Việt thành chữ thường không dấu
    private function chuanHoaTuKhoa(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        $text = strtr($text, [
            'á'=>'a', 'à'=>'a', 'ả'=>'a', 'ã'=>'a', 'ạ'=>'a',
            'ă'=>'a', 'ắ'=>'a', 'ằ'=>'a', 'ẳ'=>'a', 'ẵ'=>'a', 'ặ'=>'a',
            'â'=>'a', 'ấ'=>'a', 'ầ'=>'a', 'ẩ'=>'a', 'ẫ'=>'a', 'ậ'=>'a',
            'é'=>'e', 'è'=>'e', 'ẻ'=>'e', 'ẽ'=>'e', 'ẹ'=>'e',
            'ê'=>'e', 'ế'=>'e', 'ề'=>'e', 'ể'=>'e', 'ễ'=>'e', 'ệ'=>'e',
            'í'=>'i', 'ì'=>'i', 'ỉ'=>'i', 'ĩ'=>'i', 'ị'=>'i',
            'ó'=>'o', 'ò'=>'o', 'ỏ'=>'o', 'õ'=>'o', 'ọ'=>'o',
            'ô'=>'o', 'ố'=>'o', 'ồ'=>'o', 'ổ'=>'o', 'ỗ'=>'o', 'ộ'=>'o',
            'ơ'=>'o', 'ớ'=>'o', 'ờ'=>'o', 'ở'=>'o', 'ỡ'=>'o', 'ợ'=>'o',
            'ú'=>'u', 'ù'=>'u', 'ủ'=>'u', 'ũ'=>'u', 'ụ'=>'u',
            'ư'=>'u', 'ứ'=>'u', 'ừ'=>'u', 'ử'=>'u', 'ữ'=>'u', 'ự'=>'u',
            'ý'=>'y', 'ỳ'=>'y', 'ỷ'=>'y', 'ỹ'=>'y', 'ỵ'=>'y',
            'đ'=>'d'
        ]);

        return $text;
    }

    // Phân tích câu hỏi và ngân sách
    private function phanTichCauHoi(string $message): array
    {
        $text = $this->chuanHoaTuKhoa($message);

        $keyword = $text;
        $maxPrice = '';

        // Tìm điều kiện giá
        if (preg_match('/duoi|toi da|ngan sach|gia|trieu|nghin|ngan|\d+k\b/', $text)) {

            if (preg_match('/(\d+(?:[.,]\d+)?)\s*(trieu|tr|nghin|ngan|k)?/', $text, $matches)) {

                $soTien = (float) str_replace(',', '.', $matches[1]);
                $donVi = $matches[2] ?? '';

                if ($donVi === 'trieu' || $donVi === 'tr') {
                    $soTien *= 1000000;
                } elseif (in_array($donVi, ['nghin', 'ngan', 'k'])) {
                    $soTien *= 1000;
                }

                if ($soTien > 0) {
                    $maxPrice = (string) $soTien;
                }

                $keyword = str_replace($matches[0], '', $keyword);
            }

            $keyword = preg_replace(
                '/\b(duoi|toi da|ngan sach|gia|tam gia|moi ngay|ngay)\b/',
                ' ',
                $keyword
            );
        }

        // Loại bỏ những từ không cần thiết
        $tuKhongCanThiet = [
            'toi', 'muon', 'tim', 'kiem', 'thue',
            'xe', 'co', 'khong', 'cho', 'mot',
            'chiec', 'loai', 'nao', 'giup',
            'minh', 'voi', 'tai', 'auk'
        ];

        foreach ($tuKhongCanThiet as $tu) {
            $keyword = preg_replace(
                '/\b' . preg_quote($tu, '/') . '\b/',
                ' ',
                $keyword
            );
        }

        $keyword = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $keyword);
        $keyword = trim(preg_replace('/\s+/', ' ', $keyword));  

        return [
            'keyword' => $keyword,
            'maxPrice' => $maxPrice
        ];
    }

    // Xử lý yêu cầu chatbot
    public function chat(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);

            echo json_encode([
                'success' => false,
                'message' => 'Phương thức không hợp lệ.',
                'cars' => []
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $message = trim($_POST['keyword'] ?? '');

        if ($message === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Bạn vui lòng nhập câu hỏi.',
                'cars' => []
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        try {
            $filters = $this->phanTichCauHoi($message);

            $cars = AIModel::searchCars(
                $filters['keyword'],
                '',
                $filters['maxPrice']
            );

            if (!empty($cars)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Đã tìm thấy xe phù hợp tại AUK Car Rental.',
                    'cars' => $cars
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'Hiện chưa tìm thấy xe phù hợp. Bạn hãy thử từ khóa khác nhé!',
                    'cars' => []
                ], JSON_UNESCAPED_UNICODE);
            }

        } catch (Throwable $e) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Hệ thống đang gặp lỗi. Vui lòng thử lại sau.',
                'cars' => []
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}

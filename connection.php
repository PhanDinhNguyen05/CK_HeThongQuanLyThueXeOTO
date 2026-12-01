<?php
/**
 * Kết nối PDO tới MySQL / MariaDB (XAMPP) theo mẫu Singleton DB::getInstance()
 */
class DB
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $port = getenv('DB_PORT') ?: '3306';
            $dbname = getenv('DB_NAME') ?: 'auk_car_rental';
            $username = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            try {
                self::$instance = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                self::$instance->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            } catch (PDOException $e) {
                http_response_code(500);
                die(
                    '<div style="font-family:sans-serif;max-width:680px;margin:48px auto;padding:24px;border:1px solid #e7b5b5;background:#fdecec;border-radius:10px;color:#8a1f1f;">'
                    . '<h2 style="margin-top:0;">Không thể kết nối CSDL MySQL (XAMPP)</h2>'
                    . '<p>Vui lòng kiểm tra: <strong>MySQL trong XAMPP đã Start</strong> và đã import file <code>database/auk_car_rental.sql</code> vào phpMyAdmin.</p>'
                    . '<p style="font-size:13px;color:#555;">Chi tiết: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
                    . '</div>'
                );
            }
        }
        return self::$instance;
    }

    /**
     * Sinh mã tiếp theo (VD: KH03, DD004, HD003...)
     */
    public static function nextCode(string $prefix, string $table, string $column, int $pad = 3): string
    {
        $db = self::getInstance();
        $stmt = $db->query("SELECT `{$column}` FROM `{$table}`");
        $max = 0;
        while ($row = $stmt->fetch()) {
            $num = (int) preg_replace('/\D+/', '', (string) ($row[$column] ?? ''));
            if ($num > $max) {
                $max = $num;
            }
        }
        return $prefix . str_pad((string) ($max + 1), $pad, '0', STR_PAD_LEFT);
    }
}

<?php
/**
 * Bộ kiểm thử tự động toàn diện cho AUK Car Rental (PHP MVC + PDO MySQL)
 * Chạy: C:\xampp\php\php.exe tests/run_tests.php
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('Asia/Ho_Chi_Minh');

$root = dirname(__DIR__);
require_once $root . '/connection.php';
require_once $root . '/controllers/BaseController.php';
require_once $root . '/models/AuthModel.php';
require_once $root . '/models/VehicleModel.php';
require_once $root . '/models/CustomerModel.php';
require_once $root . '/models/BookingModel.php';
require_once $root . '/models/RentalModel.php';
require_once $root . '/models/PaymentModel.php';
require_once $root . '/models/OperationsModel.php';
require_once $root . '/models/AdminModel.php';

$passed = 0;
$failed = 0;
$failures = [];

function assertTrue(bool $cond, string $msg): void
{
    if (!$cond) {
        throw new RuntimeException($msg);
    }
}

function assertEqual($expected, $actual, string $msg = ''): void
{
    if ($expected !== $actual) {
        $expStr = var_export($expected, true);
        $actStr = var_export($actual, true);
        throw new RuntimeException(($msg ? $msg . ' — ' : '') . "Expected {$expStr}, got {$actStr}");
    }
}

function runTest(string $name, callable $fn): void
{
    global $passed, $failed, $failures;
    try {
        $fn();
        $passed++;
        echo "[PASS] {$name}\n";
    } catch (Throwable $e) {
        $failed++;
        $failures[] = "{$name}: {$e->getMessage()}";
        echo "[FAIL] {$name}\n       -> {$e->getMessage()}\n";
    }
}

function resetDatabase(string $sqlFile): void
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $sql = file_get_contents($sqlFile);
    // Tách theo dấu ; ở cuối câu lệnh (đã loại bỏ comment --)
    $lines = preg_split('/\R/', $sql);
    $clean = [];
    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '' || str_starts_with($trim, '--')) {
            continue;
        }
        $clean[] = $line;
    }
    $statements = explode(';', implode("\n", $clean));
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if ($stmt !== '') {
            $pdo->exec($stmt);
        }
    }
}

echo "=== AUK CAR RENTAL (PHP MVC) - AUTOMATED TEST SUITE ===\n";

try {
    resetDatabase($root . '/database/auk_car_rental.sql');
    echo "[INIT] Đã khởi tạo lại CSDL auk_car_rental thành công.\n\n";
} catch (Throwable $e) {
    echo "[ERROR] Không thể kết nối hoặc import MySQL (XAMPP): " . $e->getMessage() . "\n";
    echo "Hãy bật MySQL trong XAMPP Control Panel rồi chạy lại.\n";
    exit(2);
}

// =====================================================================
// PHẦN 1: KIỂM THỬ MODELS & NGHIỆP VỤ (PDO MYSQL)
// =====================================================================

runTest('01. AuthModel::register kiểm tra validate SĐT/CCCD/GPLX/Email/Mật khẩu và đăng ký thành công', function () {
    $bad = AuthModel::register([
        'HoVaTen' => 'Nguyễn Test',
        'GioiTinh' => 'Nam',
        'DienThoai' => '09123',
        'SoDinhDanh' => '079111222333',
        'GiayPhepLaiXe' => 'B2-111222',
        'email' => 'test@gmail.com',
        'TenDN' => 'testkh01',
        'MatKhau' => '12345678',
    ]);
    assertEqual(false, $bad['success'], 'SĐT sai phải bị từ chối');

    $ok = AuthModel::register([
        'HoVaTen' => 'Nguyễn Test',
        'GioiTinh' => 'Nam',
        'DienThoai' => '0911223344',
        'SoDinhDanh' => '079111222333',
        'GiayPhepLaiXe' => 'B2-111222',
        'email' => 'testkh01@gmail.com',
        'DiaChi' => 'Quận 3, TP.HCM',
        'TenDN' => 'testkh01',
        'MatKhau' => '12345678',
    ]);
    assertEqual(true, $ok['success'], 'Đăng ký hợp lệ phải thành công');

    $dup = AuthModel::register([
        'HoVaTen' => 'Nguyễn Test 2',
        'GioiTinh' => 'Nam',
        'DienThoai' => '0911223355',
        'SoDinhDanh' => '079111222999',
        'GiayPhepLaiXe' => 'B2-111999',
        'email' => 'testkh02@gmail.com',
        'TenDN' => 'testkh01',
        'MatKhau' => '12345678',
    ]);
    assertEqual(false, $dup['success'], 'Trùng TenDN phải bị chặn');
});

runTest('02. AuthModel::login thành công và khóa tài khoản sau 5 lần nhập sai', function () {
    $ok = AuthModel::login('khach01', '12345678');
    assertEqual(true, $ok['success']);
    assertEqual('Khách hàng', $ok['user']['VaiTro']);
    assertEqual('KH01', $ok['user']['MaKH']);

    for ($i = 1; $i <= 4; $i++) {
        $fail = AuthModel::login('khach02', 'wrongpass');
        assertEqual(false, $fail['success']);
        assertTrue(str_contains($fail['message'], 'còn ' . (5 - $i)), 'Phải báo đúng số lần thử còn lại');
    }
    $lock = AuthModel::login('khach02', 'wrongpass');
    assertEqual(false, $lock['success']);
    assertTrue(str_contains($lock['message'], 'tạm khóa'), 'Lần thứ 5 phải tạm khóa tài khoản');

    $afterLock = AuthModel::login('khach02', '12345678');
    assertEqual(false, $afterLock['success'], 'Tài khoản bị khóa không được đăng nhập dù đúng mật khẩu');
});

runTest('03. CustomerModel hồ sơ cá nhân & đăng ký thành viên', function () {
    $login = AuthModel::login('testkh01', '12345678');
    $maKH = $login['user']['MaKH'];

    $bad = CustomerModel::updateProfile($maKH, ['DienThoai' => '123', 'email' => 'bad', 'DiaChi' => '']);
    assertEqual(false, $bad['success']);

    $ok = CustomerModel::updateProfile($maKH, ['DienThoai' => '0988776655', 'email' => 'testkh01.new@gmail.com', 'DiaChi' => 'Quận 1']);
    assertEqual(true, $ok['success']);
    $profile = CustomerModel::getProfile($maKH);
    assertEqual('0988776655', $profile['DienThoai']);

    $mem = CustomerModel::registerMembership($maKH);
    assertEqual(true, $mem['success']);
    $dupMem = CustomerModel::registerMembership($maKH);
    assertEqual(false, $dupMem['success'], 'Không được đăng ký thành viên trùng');
});

runTest('04. VehicleModel tìm kiếm, CRUD mẫu xe & xe, chặn trùng biển số & chặn xóa khi tham chiếu', function () {
    $list = VehicleModel::searchModels('Vios');
    assertTrue(count($list) >= 1, 'Phải tìm thấy Toyota Vios');

    $delRef = VehicleModel::deleteModel('MX01');
    assertEqual(false, $delRef['success'], 'Không được xóa mẫu xe đang có xe tham chiếu');

    $addM = VehicleModel::saveModel([
        'TenMauXe' => 'VinFast VF8 Eco',
        'GiaThueNgay' => 1500000,
        'MaPhanKhuc' => 'PK02',
        'MaHang' => 'HANG01',
        'DongCo' => 'Electric 260kW',
        'SoChoNgoi' => 5,
    ]);
    assertEqual(true, $addM['success']);
    $vf8 = VehicleModel::searchModels('VF8')[0];

    $addC = VehicleModel::saveCar([
        'BienSo' => '51K-999.88',
        'MaMauXe' => $vf8['MaMauXe'],
        'MauSac' => 'Đen',
        'SoKhung' => 'VF8SK001',
        'SoMay' => 'VF8SM001',
        'NamSanXuat' => 2025,
        'SoKmHienTai' => 100,
    ]);
    assertEqual(true, $addC['success']);

    $dupC = VehicleModel::saveCar([
        'BienSo' => '51K-999.88',
        'MaMauXe' => $vf8['MaMauXe'],
        'MauSac' => 'Trắng',
        'SoKhung' => 'VF8SK002',
        'SoMay' => 'VF8SM002',
    ]);
    assertEqual(false, $dupC['success'], 'Không được trùng biển số xe');

    $delBusy = VehicleModel::deleteCar('XE02');
    assertEqual(false, $delBusy['success'], 'Không được xóa xe Đang thuê');

    $cars = VehicleModel::listCars('51K-999.88');
    $softDel = VehicleModel::deleteCar($cars[0]['MaXe']);
    assertEqual(true, $softDel['success']);
    assertEqual('Ngừng hoạt động', VehicleModel::listCars('51K-999.88')[0]['TrangThai']);
});

runTest('05. BookingModel đặt xe, hủy đơn, duyệt/từ chối đơn và gia hạn đặt chỗ', function () {
    $d1 = date('Y-m-d', strtotime('+10 days'));
    $d2 = date('Y-m-d', strtotime('+12 days'));
    $d3 = date('Y-m-d', strtotime('+14 days'));

    $bk1 = BookingModel::create('KH01', 'MX03', $d1, $d2);
    assertEqual(true, $bk1['success']);

    $dup = BookingModel::create('KH01', 'MX03', $d1, $d2);
    assertEqual(false, $dup['success'], 'Không được đặt trùng lịch cùng mẫu xe');

    $ext = BookingModel::requestExtension($bk1['maDD'], 'KH01', $d3, 'Gia hạn thêm 2 ngày');
    assertEqual(true, $ext['success']);

    $exts = RentalModel::listExtensionRequests('Gia hạn đặt chỗ');
    $approveExt = RentalModel::reviewExtension($exts[0]['MaYC'], 'approve');
    assertEqual(true, $approveExt['success']);

    $approveBk = BookingModel::process($bk1['maDD'], 'NV001', 'approve');
    assertEqual(true, $approveBk['success']);

    // Tạo đơn khác rồi hủy
    $d4 = date('Y-m-d', strtotime('+20 days'));
    $d5 = date('Y-m-d', strtotime('+22 days'));
    $bk2 = BookingModel::create('KH01', 'MX01', $d4, $d5);
    assertEqual(true, $bk2['success']);
    $cancel = BookingModel::cancel($bk2['maDD'], ['VaiTro' => 'Khách hàng', 'MaKH' => 'KH01']);
    assertEqual(true, $cancel['success']);
});

runTest('06. PaymentModel thanh toán khoản phạt, RentalModel lập hợp đồng & xử lý trả xe tự sinh phạt', function () {
    // KH01 đang có PH001 chưa thanh toán -> thanh toán trước
    $unpaidBefore = PaymentModel::getUnpaidItems('KH01');
    assertTrue(count($unpaidBefore) >= 1, 'KH01 phải có PH001 chưa thanh toán');

    $pay = PaymentModel::pay('KH01', [
        'itemId' => 'PH:PH001',
        'phuongThuc' => 'Ngân hàng',
        'nganHang' => 'Vietcombank',
    ]);
    assertEqual(true, $pay['success']);

    // Lập hợp đồng thuê xe XE04 cho KH01
    $n1 = todayISO();
    $n2 = date('Y-m-d', strtotime('+2 days'));
    $ct = RentalModel::createContract('NV001', [
        'MaXe' => 'XE04',
        'customerMode' => 'member',
        'MaKH' => 'KH01',
        'NgayNhan' => $n1,
        'NgayTra' => $n2,
        'TienDatCoc' => 3000000,
    ]);
    assertEqual(true, $ct['success'], $ct['message']);

    // Xử lý trả xe với thiếu nhiên liệu -> tự sinh khoản phạt
    $contracts = RentalModel::listContracts(['VaiTro' => 'Nhân viên'], 'Đang thuê');
    $xe04Contract = null;
    foreach ($contracts as $c) {
        if ($c['MaXe'] === 'XE04') {
            $xe04Contract = $c;
            break;
        }
    }
    assertTrue($xe04Contract !== null, 'Phải tìm thấy hợp đồng vừa lập trên XE04');

    $ret = RentalModel::processReturn($xe04Contract['MaHD'], $n2, 'Thiếu 1/4 bình', 'Bình thường', 'OK');
    assertEqual(true, $ret['success']);
    assertTrue(str_contains($ret['message'], '1 khoản phát sinh'), 'Phải tự sinh 1 khoản phạt thiếu nhiên liệu');
    assertEqual('Sẵn sàng', VehicleModel::listCars('XE04')[0]['TrangThai']);
});

runTest('07. OperationsModel bảo dưỡng & xử lý sự cố nghiêm trọng (tự chuyển xe sang Bảo trì)', function () {
    $m = OperationsModel::createMaintenance('NV002', [
        'MaXe' => 'XE01',
        'NoiDungBaoDuong' => 'Thay dầu định kỳ 20.000km',
        'PhiBaoDuong' => 650000,
    ]);
    assertEqual(true, $m['success']);

    $sc = OperationsModel::createIncident([
        'MaHD' => 'HD001',
        'LoaiSuCo' => 'Tai nạn / Hư hỏng nghiêm trọng',
        'MoTa' => 'Va chạm nhẹ phần cản trước',
        'ViTri' => 'Quận 7, TP.HCM',
        'ChiPhiPhatSinh' => 2500000,
        'ChuyenPhapChe' => '1',
    ]);
    assertEqual(true, $sc['success']);
    assertEqual('Bảo trì', VehicleModel::listCars('XE02')[0]['TrangThai']);
});

runTest('08. AdminModel CRUD nhân viên (xóa vật lý & xóa mềm khi có dữ liệu liên quan)', function () {
    $add = AdminModel::saveEmployee([
        'MaNV' => 'NV009',
        'HoTen' => 'Lê Văn Test',
        'DienThoai' => '0909888777',
        'MoTa' => 'Nhân viên thử việc',
    ]);
    assertEqual(true, $add['success']);

    $upd = AdminModel::saveEmployee([
        'MaNV' => 'NV009',
        'HoTen' => 'Lê Văn Test Updated',
        'DienThoai' => '0909888778',
        'MoTa' => 'Nhân viên chính thức',
    ], 'NV009');
    assertEqual(true, $upd['success']);

    // Xóa vật lý NV009 (chưa có dữ liệu liên quan)
    $delHard = AdminModel::deleteEmployee('NV009');
    assertEqual(true, $delHard['success']);
    assertEqual(0, count(AdminModel::listEmployees('NV009')));

    // Xóa mềm NV001 (đã có hợp đồng/đơn liên quan)
    $delSoft = AdminModel::deleteEmployee('NV001');
    assertEqual(true, $delSoft['success']);
    assertEqual('Ngừng hoạt động', AdminModel::listEmployees('NV001')[0]['TrangThai']);
});

// =====================================================================
// PHẦN 2: KIỂM THỬ HTTP END-TO-END, VIEWS & RBAC TRÊN PHP SERVER THẬT
// =====================================================================

// Reset DB sạch trước khi test HTTP
resetDatabase($root . '/database/auk_car_rental.sql');

$port = 18999;
$phpBin = PHP_BINARY;
$cmd = sprintf('"%s" -S 127.0.0.1:%d -t "%s"', $phpBin, $port, $root);
$nullDev = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['file', $nullDev, 'w'],
    2 => ['file', $nullDev, 'w'],
];
$proc = proc_open($cmd, $descriptors, $pipes);
usleep(700000); // Chờ PHP built-in server khởi động

function httpReq(string $method, string $path, array $postData = [], string &$cookie = ''): array
{
    global $port;
    $headers = [];
    if ($cookie !== '') {
        $headers[] = 'Cookie: ' . $cookie;
    }
    $content = '';
    if ($method === 'POST') {
        $content = http_build_query($postData);
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        $headers[] = 'Content-Length: ' . strlen($content);
    }

    $ctx = stream_context_create([
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'content' => $content,
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 5,
        ],
    ]);

    $body = @file_get_contents("http://127.0.0.1:{$port}{$path}", false, $ctx);
    $respHeaders = $http_response_header ?? [];
    $status = 0;
    $location = '';
    foreach ($respHeaders as $h) {
        if (preg_match('/^HTTP\/\S+\s+(\d+)/', $h, $m)) {
            $status = (int) $m[1];
        } elseif (stripos($h, 'Set-Cookie:') === 0) {
            if (preg_match('/Set-Cookie:\s*([^;]+)/i', $h, $m)) {
                $cookie = $m[1];
            }
        } elseif (stripos($h, 'Location:') === 0) {
            $location = trim(substr($h, 9));
        }
    }
    return ['status' => $status, 'body' => (string) $body, 'location' => $location];
}

function assertCleanHtml(array $res, string $label): void
{
    assertEqual(200, $res['status'], "{$label} phải trả HTTP 200");
    foreach (['Fatal error', 'Parse error', 'Warning:', 'Notice:', 'Uncaught '] as $errWord) {
        assertTrue(!str_contains($res['body'], $errWord), "{$label} không được chứa lỗi PHP ({$errWord})");
    }
}

try {
    runTest('09. HTTP Public pages & 404 route không có lỗi PHP', function () {
        $c = '';
        assertCleanHtml(httpReq('GET', '/index.php', [], $c), 'Home');
        assertCleanHtml(httpReq('GET', '/index.php?controller=home&action=cars', [], $c), 'CarSearch');
        assertCleanHtml(httpReq('GET', '/index.php?controller=home&action=carDetail&id=MX01', [], $c), 'CarDetail');
        assertCleanHtml(httpReq('GET', '/index.php?controller=auth&action=login', [], $c), 'Login');
        assertCleanHtml(httpReq('GET', '/index.php?controller=auth&action=register', [], $c), 'Register');

        $notFound = httpReq('GET', '/index.php?controller=invalid&action=xyz', [], $c);
        assertEqual(404, $notFound['status'], 'Route không tồn tại phải trả 404');

        $guestBlocked = httpReq('GET', '/index.php?controller=staff&action=dashboard', [], $c);
        assertEqual(302, $guestBlocked['status'], 'Chưa đăng nhập vào trang bảo vệ phải redirect 302');
    });

    runTest('10. HTTP Customer session: tất cả 6 trang Khách hàng 200 OK & bị chặn 403 ở Staff/Admin', function () {
        $cookie = '';
        $login = httpReq('POST', '/index.php?controller=auth&action=login', ['TenDN' => 'khach01', 'MatKhau' => '12345678'], $cookie);
        assertEqual(302, $login['status']);

        foreach (['booking', 'myBookings', 'rentalHistory', 'payment', 'membership', 'profile'] as $act) {
            assertCleanHtml(httpReq('GET', "/index.php?controller=customer&action={$act}", [], $cookie), "customer/{$act}");
        }
        assertEqual(403, httpReq('GET', '/index.php?controller=staff&action=dashboard', [], $cookie)['status']);
        assertEqual(403, httpReq('GET', '/index.php?controller=admin&action=dashboard', [], $cookie)['status']);
    });

    runTest('11. HTTP Staff session: tất cả 9 trang Nhân viên 200 OK & bị chặn 403 ở Admin/Customer', function () {
        $cookie = '';
        $login = httpReq('POST', '/index.php?controller=auth&action=login', ['TenDN' => 'nv01', 'MatKhau' => '12345678'], $cookie);
        assertEqual(302, $login['status']);

        foreach (['dashboard', 'bookings', 'createRental', 'returnCar', 'penalties', 'extensions', 'carModels', 'cars', 'operations'] as $act) {
            assertCleanHtml(httpReq('GET', "/index.php?controller=staff&action={$act}", [], $cookie), "staff/{$act}");
        }
        assertEqual(403, httpReq('GET', '/index.php?controller=admin&action=dashboard', [], $cookie)['status']);
        assertEqual(403, httpReq('GET', '/index.php?controller=customer&action=profile', [], $cookie)['status']);
    });

    runTest('12. HTTP Admin session: cả 2 trang Quản trị 200 OK & bị chặn 403 ở Staff/Customer', function () {
        $cookie = '';
        $login = httpReq('POST', '/index.php?controller=auth&action=login', ['TenDN' => 'admin', 'MatKhau' => '12345678'], $cookie);
        assertEqual(302, $login['status']);

        foreach (['dashboard', 'employees'] as $act) {
            assertCleanHtml(httpReq('GET', "/index.php?controller=admin&action={$act}", [], $cookie), "admin/{$act}");
        }
        assertEqual(403, httpReq('GET', '/index.php?controller=staff&action=dashboard', [], $cookie)['status']);
        assertEqual(403, httpReq('GET', '/index.php?controller=customer&action=profile', [], $cookie)['status']);
    });
} finally {
    if (is_resource($proc)) {
        proc_terminate($proc);
        proc_close($proc);
    }
    // Khôi phục dữ liệu mẫu sạch sẽ sau khi test xong
    resetDatabase($root . '/database/auk_car_rental.sql');
}

echo "\n=== TỔNG KẾT: {$passed} PASS / {$failed} FAIL ===\n";
if ($failed > 0) {
    exit(1);
}

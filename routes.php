
<?php
/**
 * Định tuyến Controller và Action
 * Theo mẫu: ?controller=...&action=...
 */

$routes = [

    // TRANG CHỦ
    'home' => [
        'class' => 'HomeController',
        'actions' => [
            'index',
            'cars',
            'carDetail'
        ],
    ],

    // TÀI KHOẢN
    'auth' => [
        'class' => 'AuthController',
        'actions' => [
            'login',
            'register',
            'logout',
            'changePassword'
        ],
    ],

    // KHÁCH HÀNG
    'customer' => [
        'class' => 'CustomerController',
        'actions' => [
            'booking',
            'myBookings',
            'cancelBooking',
            'extendBooking',
            'rentalHistory',
            'extendContract',
            'payment',
            'membership',
            'profile',
        ],
    ],

    // NHÂN VIÊN
    'staff' => [
        'class' => 'StaffController',
        'actions' => [
            'dashboard',
            'bookings',
            'processBooking',
            'createRental',
            'returnCar',
            'penalties',
            'extensions',
            'reviewExtension',
            'carModels',
            'deleteModel',
            'cars',
            'deleteCar',
            'operations',
        ],
    ],

    // QUẢN TRỊ VIÊN
    'admin' => [
        'class' => 'AdminController',
        'actions' => [
            'dashboard',
            'employees',
            'deleteEmployee'
        ],
    ],

    // TRỢ LÝ AI AUK CAR RENTAL
    'ai' => [
        'class' => 'AIController',
        'actions' => [
            'chat'
        ],
    ],

];

// KIỂM TRA CONTROLLER VÀ ACTION
if (
    !isset($routes[$controller]) ||
    !in_array($action, $routes[$controller]['actions'], true)
) {
    http_response_code(404);

    require_once __DIR__ . '/controllers/HomeController.php';

    (new HomeController())->notFound();
    exit;
}

// KIỂM TRA BẮT BUỘC ĐỔI MẬT KHẨU
// Chỉ áp dụng cho nhân viên, không áp dụng cho admin và khách hàng.
if (
    !empty($_SESSION['must_change_password']) &&
    !empty($_SESSION['user']) &&
    ($_SESSION['user']['VaiTro'] ?? '') === 'Nhân viên'
) {
    // Nhân viên chỉ được đổi mật khẩu hoặc đăng xuất
    $duocPhepTruyCap = (
        $controller === 'auth' &&
        in_array($action, [
            'changePassword',
            'logout'
        ], true)
    );

    if (!$duocPhepTruyCap) {
        redirect(url('auth', 'changePassword'));
        exit;
    }
}

// TẢI CONTROLLER
$controllerClass = $routes[$controller]['class'];

require_once __DIR__ . '/controllers/' . $controllerClass . '.php';

// KHỞI TẠO VÀ GỌI ACTION
$instance = new $controllerClass();
$instance->$action();

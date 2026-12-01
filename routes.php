<?php
/**
 * Định tuyến Controller & Action theo mẫu ?controller=...&action=...
 */
$routes = [
    'home' => [
        'class' => 'HomeController',
        'actions' => ['index', 'cars', 'carDetail'],
    ],
    'auth' => [
        'class' => 'AuthController',
        'actions' => ['login', 'register', 'logout'],
    ],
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
    'admin' => [
        'class' => 'AdminController',
        'actions' => ['dashboard', 'employees', 'deleteEmployee'],
    ],
];

if (!isset($routes[$controller]) || !in_array($action, $routes[$controller]['actions'], true)) {
    http_response_code(404);
    require_once __DIR__ . '/controllers/HomeController.php';
    (new HomeController())->notFound();
    exit;
}

$controllerClass = $routes[$controller]['class'];
require_once __DIR__ . '/controllers/' . $controllerClass . '.php';

$instance = new $controllerClass();
$instance->$action();

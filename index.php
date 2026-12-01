<?php
/**
 * Single Entry Point của Hệ thống Quản lý Thuê Xe Ô Tô (AUK Car Rental - PHP MVC)
 */
session_start();
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/controllers/BaseController.php';

$controller = isset($_GET['controller']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['controller']) : 'home';
$action = isset($_GET['action']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['action']) : 'index';

require_once __DIR__ . '/routes.php';

<?php
require_once __DIR__ . '/../models/AuthModel.php';

class AuthController extends BaseController
{
    public function login(): void
    {
        $errorMsg = '';
        $tenDN = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tenDN = trim($_POST['TenDN'] ?? '');
            $matKhau = (string) ($_POST['MatKhau'] ?? '');
            $res = AuthModel::login($tenDN, $matKhau);

            if ($res['success']) {
                $_SESSION['user'] = $res['user'];
                setFlash('success', 'Đăng nhập thành công (' . $res['user']['VaiTro'] . ').');
                if ($res['user']['VaiTro'] === 'Quản trị viên') {
                    redirect(url('admin', 'dashboard'));
                } elseif ($res['user']['VaiTro'] === 'Nhân viên') {
                    redirect(url('staff', 'dashboard'));
                } else {
                    redirect(url('customer', 'myBookings'));
                }
            } else {
                $errorMsg = $res['message'];
            }
        }

        $this->render('public/login', [
            'pageTitle' => 'Đăng nhập | AUK Car Rental',
            'errorMsg' => $errorMsg,
            'tenDN' => $tenDN,
        ]);
    }

    public function register(): void
    {
        $errorMsg = '';
        $old = $_POST ?: [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = AuthModel::register($_POST);
            if ($res['success']) {
                setFlash('success', $res['message']);
                redirect(url('auth', 'login'));
            } else {
                $errorMsg = $res['message'];
            }
        }

        $this->render('public/register', [
            'pageTitle' => 'Đăng ký tài khoản | AUK Car Rental',
            'errorMsg' => $errorMsg,
            'old' => $old,
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        setFlash('info', 'Bạn đã đăng xuất khỏi hệ thống.');
        redirect(url('home', 'index'));
    }
}

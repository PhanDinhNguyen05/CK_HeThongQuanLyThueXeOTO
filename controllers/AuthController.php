
<?php
require_once __DIR__ . '/../models/AuthModel.php';

class AuthController extends BaseController
{
    // ĐIỀU HƯỚNG SAU ĐĂNG NHẬP
    private function redirectAfterLogin(): void
    {
        $vaiTro = $_SESSION['user']['VaiTro'];

        if ($vaiTro === 'Quản trị viên') {
            redirect(url('admin', 'dashboard'));
        } elseif ($vaiTro === 'Nhân viên') {
            redirect(url('staff', 'dashboard'));
        } else {
            redirect(url('customer', 'myBookings'));
        }
    }

    // ĐĂNG NHẬP
    public function login(): void
    {
        $errorMsg = '';
        $tenDN = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tenDN = trim($_POST['TenDN'] ?? '');
            $matKhau = (string) ($_POST['MatKhau'] ?? '');

            $res = AuthModel::login($tenDN, $matKhau);

            if ($res['success']) {
                // Tạo session mới khi đăng nhập
                session_regenerate_id(true);

                // Xóa trạng thái đổi mật khẩu của tài khoản trước
                unset($_SESSION['must_change_password']);

                // Lưu thông tin người dùng
                $_SESSION['user'] = $res['user'];

                // Chỉ nhân viên dùng mật khẩu mặc định mới phải đổi
                if (
                    $res['user']['VaiTro'] === 'Nhân viên' &&
                    !empty($res['mustChangePassword'])
                ) {
                    $_SESSION['must_change_password'] = true;

                    setFlash(
                        'info',
                        'Bạn đang sử dụng mật khẩu mặc định. Vui lòng đổi mật khẩu trước khi tiếp tục.'
                    );

                    redirect(url('auth', 'changePassword'));
                    exit;
                }

                setFlash(
                    'success',
                    'Đăng nhập thành công (' . $res['user']['VaiTro'] . ').'
                );

                $this->redirectAfterLogin();
                exit;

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

    // ĐĂNG KÝ
    public function register(): void
    {
        $errorMsg = '';
        $old = $_POST ?: [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = AuthModel::register($_POST);

            if ($res['success']) {
                setFlash('success', $res['message']);
                redirect(url('auth', 'login'));
                exit;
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

    // ĐỔI MẬT KHẨU LẦN ĐẦU
    public function changePassword(): void
    {
        // Chưa đăng nhập thì quay về trang đăng nhập
        if (empty($_SESSION['user'])) {
            redirect(url('auth', 'login'));
            exit;
        }

        // Chỉ nhân viên đang bị yêu cầu đổi mật khẩu mới được vào
        if (
            empty($_SESSION['must_change_password']) ||
            ($_SESSION['user']['VaiTro'] ?? '') !== 'Nhân viên'
        ) {
            $this->redirectAfterLogin();
            exit;
        }

        $errorMsg = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $matKhauMoi = (string) ($_POST['MatKhauMoi'] ?? '');
            $xacNhanMatKhau = (string) ($_POST['XacNhanMatKhau'] ?? '');

            if ($matKhauMoi !== $xacNhanMatKhau) {
                $errorMsg = 'Xác nhận mật khẩu không khớp.';
            } else {
                $res = AuthModel::changePassword(
                    $_SESSION['user']['TenDN'],
                    $matKhauMoi
                );

                if ($res['success']) {
                    // Xóa trạng thái bắt buộc đổi mật khẩu
                    unset($_SESSION['must_change_password']);

                    setFlash('success', $res['message']);

                    $this->redirectAfterLogin();
                    exit;
                } else {
                    $errorMsg = $res['message'];
                }
            }
        }

        $this->render('public/change_password', [
            'pageTitle' => 'Đổi mật khẩu lần đầu | AUK Car Rental',
            'errorMsg' => $errorMsg
        ]);
    }

    // ĐĂNG XUẤT
    public function logout(): void
    {
        unset($_SESSION['user']);
        unset($_SESSION['must_change_password']);

        setFlash('info', 'Bạn đã đăng xuất khỏi hệ thống.');

        redirect(url('home', 'index'));
        exit;
    }
}

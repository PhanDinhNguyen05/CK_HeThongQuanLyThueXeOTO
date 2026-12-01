<?php
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/VehicleModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/RentalModel.php';
require_once __DIR__ . '/../models/PaymentModel.php';

class CustomerController extends BaseController
{
    public function booking(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        $models = VehicleModel::searchModels();
        $profile = CustomerModel::getProfile($user['MaKH']);
        $selectedModelId = trim($_GET['maMauXe'] ?? $_POST['MaMauXe'] ?? ($models[0]['MaMauXe'] ?? ''));
        $ngayNhan = trim($_GET['ngayNhan'] ?? $_POST['NgayNhan'] ?? todayISO());
        $ngayTra = trim($_GET['ngayTra'] ?? $_POST['NgayTra'] ?? date('Y-m-d', strtotime('+2 days')));
        $errorMsg = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = BookingModel::create($user['MaKH'], $selectedModelId, $ngayNhan, $ngayTra);
            if ($res['success']) {
                setFlash('success', $res['message']);
                redirect(url('customer', 'myBookings'));
            }
            $errorMsg = $res['message'];
        }

        $this->render('customer/booking_online', [
            'pageTitle' => 'Đặt thuê xe online | AUK Car Rental',
            'models' => $models,
            'profile' => $profile,
            'selectedModelId' => $selectedModelId,
            'ngayNhan' => $ngayNhan,
            'ngayTra' => $ngayTra,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function myBookings(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        $bookings = BookingModel::listForCustomer($user['MaKH']);
        $selectedId = trim($_GET['id'] ?? ($bookings[0]['MaDD'] ?? ''));
        $selected = null;
        foreach ($bookings as $b) {
            if ($b['MaDD'] === $selectedId) {
                $selected = $b;
                break;
            }
        }

        $this->render('customer/my_bookings', [
            'pageTitle' => 'Đơn đặt xe của tôi | AUK Car Rental',
            'bookings' => $bookings,
            'selected' => $selected,
        ]);
    }

    public function cancelBooking(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maDD = trim($_POST['MaDD'] ?? '');
            $res = BookingModel::cancel($maDD, $user);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('customer', 'myBookings'));
    }

    public function extendBooking(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maDD = trim($_POST['MaDD'] ?? '');
            $ngayTraMoi = trim($_POST['NgayTraMoi'] ?? '');
            $lyDo = trim($_POST['LyDo'] ?? '');
            $res = BookingModel::requestExtension($maDD, $user['MaKH'], $ngayTraMoi, $lyDo);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('customer', 'myBookings'));
    }

    public function rentalHistory(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        $status = trim($_GET['status'] ?? 'Tất cả');
        $from = trim($_GET['from'] ?? '');
        $to = trim($_GET['to'] ?? '');

        if ($from !== '' && $to !== '' && $from > $to) {
            setFlash('error', 'Khoảng thời gian lọc không hợp lệ (Từ ngày phải trước hoặc bằng Đến ngày).');
            $from = '';
            $to = '';
        }

        $contracts = RentalModel::listContracts($user, $status, $from, $to);
        $this->render('customer/rental_history', [
            'pageTitle' => 'Lịch sử thuê xe | AUK Car Rental',
            'contracts' => $contracts,
            'status' => $status,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function extendContract(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maHD = trim($_POST['MaHD'] ?? '');
            $ngayTraDeNghi = trim($_POST['NgayTraDeNghi'] ?? '');
            $res = RentalModel::requestContractExtension($maHD, $user['MaKH'], $ngayTraDeNghi);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('customer', 'rentalHistory'));
    }

    public function payment(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = PaymentModel::pay($user['MaKH'], $_POST);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('customer', 'payment'));
        }

        $unpaid = PaymentModel::getUnpaidItems($user['MaKH']);
        $history = PaymentModel::getHistory($user['MaKH']);
        $this->render('customer/payment', [
            'pageTitle' => 'Thanh toán | AUK Car Rental',
            'unpaid' => $unpaid,
            'history' => $history,
        ]);
    }

    public function membership(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mode = $_POST['mode'] ?? '';
            if ($mode === 'register') {
                $res = CustomerModel::registerMembership($user['MaKH']);
            } else {
                $goi = trim($_POST['GoiGiaHan'] ?? 'Gia hạn 1 Năm (900.000đ)');
                $res = CustomerModel::requestMembershipExtension($user['MaKH'], $goi);
            }
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('customer', 'membership'));
        }

        $profile = CustomerModel::getProfile($user['MaKH']);
        $requests = CustomerModel::getMemberExtensionRequests($user['MaKH']);
        $this->render('customer/membership', [
            'pageTitle' => 'Thành viên AUK | AUK Car Rental',
            'profile' => $profile,
            'member' => $profile['thanhVien'] ?? null,
            'requests' => $requests,
        ]);
    }

    public function profile(): void
    {
        $user = $this->requireRole(['Khách hàng']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = CustomerModel::updateProfile($user['MaKH'], $_POST);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('customer', 'profile'));
        }

        $profile = CustomerModel::getProfile($user['MaKH']);
        $this->render('customer/profile', [
            'pageTitle' => 'Hồ sơ cá nhân | AUK Car Rental',
            'profile' => $profile,
        ]);
    }
}

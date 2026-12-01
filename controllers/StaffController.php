<?php
require_once __DIR__ . '/../models/VehicleModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/RentalModel.php';
require_once __DIR__ . '/../models/OperationsModel.php';

class StaffController extends BaseController
{
    protected string $layout = 'dashboard';

    public function dashboard(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        $cars = VehicleModel::listCars();
        $bookings = BookingModel::listAll();
        $contracts = RentalModel::listContracts($user);
        $extensions = RentalModel::listExtensionRequests();
        $penalties = RentalModel::listPenalties();

        $this->render('staff/dashboard', [
            'pageTitle' => 'Tổng quan Nhân viên | AUK Car Rental',
            'cars' => $cars,
            'bookings' => $bookings,
            'contracts' => $contracts,
            'extensions' => $extensions,
            'penalties' => $penalties,
        ]);
    }

    public function bookings(): void
    {
        $this->requireRole(['Nhân viên']);
        $keyword = trim($_GET['keyword'] ?? '');
        $status = trim($_GET['status'] ?? 'Tất cả');
        $bookings = BookingModel::listAll($keyword, $status);

        $this->render('staff/manage_bookings', [
            'pageTitle' => 'Xử lý đơn đặt xe | AUK Car Rental',
            'bookings' => $bookings,
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function processBooking(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maDD = trim($_POST['MaDD'] ?? '');
            $act = trim($_POST['decision'] ?? '');
            $lyDo = trim($_POST['LyDo'] ?? '');
            $res = BookingModel::process($maDD, $user['MaNV'] ?: 'NV001', $act, $lyDo);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('staff', 'bookings'));
    }

    public function createRental(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = RentalModel::createContract($user['MaNV'] ?: 'NV001', $_POST);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'createRental'));
        }

        $confirmedBookings = BookingModel::listAll('', 'Đã xác nhận');
        $readyCars = VehicleModel::getReadyCars();
        $customers = CustomerModel::listAll();

        $this->render('staff/create_rental', [
            'pageTitle' => 'Thuê xe & Lập hợp đồng | AUK Car Rental',
            'confirmedBookings' => $confirmedBookings,
            'readyCars' => $readyCars,
            'customers' => $customers,
        ]);
    }

    public function returnCar(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = RentalModel::processReturn(
                trim($_POST['MaHD'] ?? ''),
                trim($_POST['NgayTraThucTe'] ?? todayISO()),
                trim($_POST['MucNhienLieu'] ?? 'Đầy bình (100%)'),
                trim($_POST['TinhTrangXe'] ?? 'Bình thường'),
                trim($_POST['GhiChu'] ?? '')
            );
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'returnCar'));
        }

        $activeContracts = RentalModel::listContracts($user, 'Đang thuê');
        $this->render('staff/return_car', [
            'pageTitle' => 'Xử lý trả xe | AUK Car Rental',
            'activeContracts' => $activeContracts,
        ]);
    }

    public function penalties(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = RentalModel::createPenalty(
                trim($_POST['MaHD'] ?? ''),
                trim($_POST['LoaiViPham'] ?? ''),
                trim($_POST['MoTa'] ?? ''),
                (float) ($_POST['SoTienPhat'] ?? 0)
            );
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'penalties'));
        }

        $contracts = RentalModel::listContracts($user);
        $penalties = RentalModel::listPenalties();
        $this->render('staff/penalties', [
            'pageTitle' => 'Quản lý khoản phạt | AUK Car Rental',
            'contracts' => $contracts,
            'penalties' => $penalties,
        ]);
    }

    public function extensions(): void
    {
        $this->requireRole(['Nhân viên']);
        $tab = trim($_GET['tab'] ?? 'Gia hạn thành viên');
        $all = RentalModel::listExtensionRequests();
        $list = array_values(array_filter($all, fn($r) => $r['LoaiYeuCau'] === $tab));

        $this->render('staff/extensions', [
            'pageTitle' => 'Xét duyệt gia hạn | AUK Car Rental',
            'tab' => $tab,
            'list' => $list,
            'all' => $all,
        ]);
    }

    public function reviewExtension(): void
    {
        $this->requireRole(['Nhân viên']);
        $tab = trim($_POST['tab'] ?? 'Gia hạn thành viên');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = RentalModel::reviewExtension(
                trim($_POST['MaYC'] ?? ''),
                trim($_POST['decision'] ?? ''),
                trim($_POST['LyDoTuChoi'] ?? '')
            );
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('staff', 'extensions', ['tab' => $tab]));
    }

    public function carModels(): void
    {
        $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $editingId = trim($_POST['editingId'] ?? '') ?: null;
            $res = VehicleModel::saveModel($_POST, $editingId);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'carModels'));
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $editId = trim($_GET['edit'] ?? '');
        $models = VehicleModel::searchModels($keyword);
        $editingModel = $editId !== '' ? VehicleModel::getModelById($editId) : null;

        $this->render('staff/car_models', [
            'pageTitle' => 'Quản lý mẫu xe | AUK Car Rental',
            'models' => $models,
            'brands' => VehicleModel::getBrands(),
            'segments' => VehicleModel::getSegments(),
            'keyword' => $keyword,
            'editingModel' => $editingModel,
        ]);
    }

    public function deleteModel(): void
    {
        $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = VehicleModel::deleteModel(trim($_POST['MaMauXe'] ?? ''));
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('staff', 'carModels'));
    }

    public function cars(): void
    {
        $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $editingId = trim($_POST['editingId'] ?? '') ?: null;
            $res = VehicleModel::saveCar($_POST, $editingId);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'cars'));
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $editId = trim($_GET['edit'] ?? '');
        $cars = VehicleModel::listCars($keyword);
        $editingCar = null;
        if ($editId !== '') {
            foreach ($cars as $c) {
                if ($c['MaXe'] === $editId) {
                    $editingCar = $c;
                    break;
                }
            }
        }

        $this->render('staff/cars', [
            'pageTitle' => 'Quản lý danh sách xe | AUK Car Rental',
            'cars' => $cars,
            'models' => VehicleModel::searchModels(),
            'keyword' => $keyword,
            'editingCar' => $editingCar,
        ]);
    }

    public function deleteCar(): void
    {
        $this->requireRole(['Nhân viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = VehicleModel::deleteCar(trim($_POST['MaXe'] ?? ''));
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('staff', 'cars'));
    }

    public function operations(): void
    {
        $user = $this->requireRole(['Nhân viên']);
        $tab = trim($_GET['tab'] ?? $_POST['tab'] ?? 'maintenance');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($tab === 'maintenance') {
                $res = OperationsModel::createMaintenance($user['MaNV'] ?: 'NV001', $_POST);
            } else {
                $res = OperationsModel::createIncident($_POST);
            }
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('staff', 'operations', ['tab' => $tab]));
        }

        $this->render('staff/operations', [
            'pageTitle' => 'Bảo dưỡng & Sự cố | AUK Car Rental',
            'tab' => $tab,
            'cars' => VehicleModel::listCars(),
            'contracts' => RentalModel::listContracts($user),
            'maintenanceLogs' => OperationsModel::listMaintenance(),
            'incidents' => OperationsModel::listIncidents(),
        ]);
    }
}

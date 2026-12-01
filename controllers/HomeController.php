<?php
require_once __DIR__ . '/../models/VehicleModel.php';

class HomeController extends BaseController
{
    public function index(): void
    {
        $models = VehicleModel::searchModels();
        $segments = VehicleModel::getSegments();
        $this->render('public/home', [
            'pageTitle' => 'AUK Car Rental | Hệ thống quản lý thuê xe ô tô',
            'models' => array_slice($models, 0, 6),
            'segments' => $segments,
        ]);
    }

    public function cars(): void
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $maPhanKhuc = trim($_GET['maPhanKhuc'] ?? '');
        $maxPrice = trim($_GET['maxPrice'] ?? '');
        $models = VehicleModel::searchModels($keyword, $maPhanKhuc, $maxPrice);
        $segments = VehicleModel::getSegments();

        $this->render('public/car_search', [
            'pageTitle' => 'Danh mục xe | AUK Car Rental',
            'models' => $models,
            'segments' => $segments,
            'keyword' => $keyword,
            'maPhanKhuc' => $maPhanKhuc,
            'maxPrice' => $maxPrice,
        ]);
    }

    public function carDetail(): void
    {
        $maMauXe = trim($_GET['id'] ?? '');
        $model = $maMauXe !== '' ? VehicleModel::getModelById($maMauXe) : null;
        if (!$model) {
            setFlash('error', 'Không tìm thấy mẫu xe yêu cầu.');
            redirect(url('home', 'cars'));
        }
        $this->render('public/car_detail', [
            'pageTitle' => $model['TenMauXe'] . ' | AUK Car Rental',
            'model' => $model,
        ]);
    }

    public function notFound(): void
    {
        $this->render('public/not_found', [
            'pageTitle' => '404 - Không tìm thấy trang',
        ]);
    }
}

<?php
require_once __DIR__ . '/../models/AdminModel.php';

class AdminController extends BaseController
{
    protected string $layout = 'dashboard';

    public function dashboard(): void
    {
        $this->requireRole(['Quản trị viên']);
        $overview = AdminModel::getOverview();
        $employees = AdminModel::listEmployees();

        $this->render('admin/dashboard', [
            'pageTitle' => 'Tổng quan Quản trị | AUK Car Rental',
            'employees' => $employees,
            'accounts' => $overview['accounts'],
            'stats' => $overview['stats'],
        ]);
    }

    public function employees(): void
    {
        $this->requireRole(['Quản trị viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $editingMaNV = trim($_POST['editingMaNV'] ?? '') ?: null;
            $res = AdminModel::saveEmployee($_POST, $editingMaNV);
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
            redirect(url('admin', 'employees'));
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $editId = trim($_GET['edit'] ?? '');
        $employees = AdminModel::listEmployees($keyword);
        $editingEmp = null;
        if ($editId !== '') {
            foreach ($employees as $emp) {
                if ($emp['MaNV'] === $editId) {
                    $editingEmp = $emp;
                    break;
                }
            }
        }

        $this->render('admin/employees', [
            'pageTitle' => 'Quản lý nhân viên | AUK Car Rental',
            'employees' => $employees,
            'keyword' => $keyword,
            'editingEmp' => $editingEmp,
        ]);
    }

    public function deleteEmployee(): void
    {
        $this->requireRole(['Quản trị viên']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = AdminModel::deleteEmployee(trim($_POST['MaNV'] ?? ''));
            setFlash($res['success'] ? 'success' : 'error', $res['message']);
        }
        redirect(url('admin', 'employees'));
    }
}

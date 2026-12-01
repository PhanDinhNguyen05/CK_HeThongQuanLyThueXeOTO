<?php
/**
 * BaseController & các hàm tiện ích dùng chung cho toàn bộ hệ thống MVC
 */
class BaseController
{
    protected string $layout = 'public';

    protected function render(string $view, array $data = [], ?string $layout = null): void
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo 'Không tìm thấy giao diện: ' . e($view);
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $chosenLayout = $layout ?? $this->layout;
        $layoutFile = __DIR__ . '/../views/layouts/' . $chosenLayout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function requireLogin(): array
    {
        $user = currentUser();
        if (!$user) {
            setFlash('warning', 'Vui lòng đăng nhập để tiếp tục.');
            redirect(url('auth', 'login'));
        }
        return $user;
    }

    protected function requireRole(array $allowedRoles): array
    {
        $user = $this->requireLogin();
        if (!in_array($user['VaiTro'], $allowedRoles, true)) {
            http_response_code(403);
            $this->render('public/forbidden', [
                'pageTitle' => '403 - Không có quyền truy cập',
                'user' => $user,
            ], 'public');
            exit;
        }
        return $user;
    }
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url(string $controller, string $action = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $controller, 'action' => $action], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function todayISO(): string
{
    return date('Y-m-d');
}

function calcDays(?string $from, ?string $to): int
{
    if (!$from || !$to) {
        return 0;
    }
    $d1 = strtotime($from);
    $d2 = strtotime($to);
    if ($d1 === false || $d2 === false || $d2 <= $d1) {
        return 0;
    }
    return (int) ceil(($d2 - $d1) / 86400);
}

function formatCurrency($amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' ₫';
}

function formatDate(?string $iso): string
{
    if (!$iso) {
        return '—';
    }
    $ts = strtotime($iso);
    return $ts ? date('d/m/Y', $ts) : $iso;
}

function renderStatusBadge(?string $status): string
{
    $s = (string) ($status ?? '');
    $map = [
        'Sẵn sàng' => 'badge-success',
        'Hoạt động' => 'badge-success',
        'Đang làm việc' => 'badge-success',
        'Đã xác nhận' => 'badge-info',
        'Đã phê duyệt' => 'badge-success',
        'Thành công' => 'badge-success',
        'Đã thanh toán' => 'badge-success',
        'Hoàn tất' => 'badge-success',
        'Đã thực hiện' => 'badge-success',
        'Đã ghi nhận' => 'badge-info',
        'Chờ xác nhận' => 'badge-warning',
        'Chờ xét duyệt' => 'badge-warning',
        'Chưa thanh toán' => 'badge-warning',
        'Đang thuê' => 'badge-info',
        'Bảo trì' => 'badge-warning',
        'Đã chuyển Phòng Pháp chế' => 'badge-danger',
        'Từ chối' => 'badge-danger',
        'Đã hủy' => 'badge-muted',
        'Ngừng hoạt động' => 'badge-muted',
        'Tạm khóa' => 'badge-danger',
        'Vô hiệu hóa' => 'badge-danger',
    ];
    $cls = $map[$s] ?? 'badge-muted';
    return '<span class="badge ' . $cls . '">' . e($s) . '</span>';
}

function isValidPhone(string $phone): bool
{
    return (bool) preg_match('/^\d{10}$/', trim($phone));
}

function isValidCCCD(string $cccd): bool
{
    return (bool) preg_match('/^\d{9,12}$/', trim($cccd));
}

function isValidLicense(string $lic): bool
{
    return strlen(trim($lic)) >= 6;
}

function isValidEmail(string $email): bool
{
    return (bool) filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

function isValidPassword(string $pw): bool
{
    return strlen($pw) >= 8;
}

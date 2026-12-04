
<?php
$user = currentUser();
$flash = getFlash();
$curCtrl = $_GET['controller'] ?? 'home';
$curAct = $_GET['action'] ?? 'index';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle ?? 'AUK Car Rental') ?></title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/ai-chat.css?v=1">
</head>

<body>
<div style="min-height:100vh;display:flex;flex-direction:column;">

    <!-- THANH THÔNG TIN -->
    <div class="topbar">
        <div class="wrap topbar-inner">
            <span>⌖ &nbsp;HỆ THỐNG THUÊ XE Ô TÔ AUK</span>
            <span>Hotline hỗ trợ: 1900 6868 · PHP MVC &amp; MySQL</span>
        </div>
    </div>

    <!-- HEADER -->
    <header class="brand-header">
        <div class="wrap brand-row">

            <a href="<?= url('home', 'index') ?>" class="brand">
                <span class="brand-symbol">✺</span>
                <span>
                    AUK <b>CAR RENTAL</b>
                    <small>ĐỒNG HÀNH TRÊN MỌI HÀNH TRÌNH</small>
                </span>
            </a>

            <div class="brand-center">
                <strong>THUÊ XE TỰ LÁI · ĐẶT XE THUẬN TIỆN</strong>
                <span>Hệ thống quản lý thuê xe ô tô chuyên nghiệp</span>
            </div>

            <div class="brand-icon" aria-hidden="true">🚘</div>

        </div>
    </header>

    <!-- MENU ĐIỀU HƯỚNG -->
    <nav class="main-nav" aria-label="Điều hướng chính">
        <div class="wrap nav-row">

            <button id="menuToggleBtn" class="menu-toggle" type="button">
                ☰ &nbsp; DANH MỤC
            </button>

            <div id="mainNavItems" class="nav-items">

                <a href="<?= url('home', 'index') ?>"
                   class="<?= $curCtrl === 'home' && $curAct === 'index' ? 'active' : '' ?>">
                    TRANG CHỦ
                </a>

                <a href="<?= url('home', 'index') ?>#gioi-thieu">
                    GIỚI THIỆU
                </a>

                <a href="<?= url('home', 'cars') ?>"
                   class="<?= $curCtrl === 'home' && in_array($curAct, ['cars', 'carDetail'], true) ? 'active' : '' ?>">
                    DANH MỤC XE
                </a>

                <a href="<?= url('home', 'index') ?>#quy-trinh">
                    QUY TRÌNH THUÊ XE
                </a>

                <a href="<?= url('home', 'index') ?>#lien-he">
                    LIÊN HỆ
                </a>

            </div>

            <!-- TÀI KHOẢN -->
            <div class="nav-auth">

                <?php if (!$user): ?>

                    <a href="<?= url('auth', 'login') ?>"
                       class="<?= $curCtrl === 'auth' && $curAct === 'login' ? 'active' : '' ?>">
                        ĐĂNG NHẬP
                    </a>

                    <a href="<?= url('auth', 'register') ?>" class="nav-register">
                        ĐĂNG KÝ
                    </a>

                <?php else: ?>

                    <?php if ($user['VaiTro'] === 'Nhân viên'): ?>

                        <a href="<?= url('staff', 'dashboard') ?>">
                            CỔNG NHÂN VIÊN
                        </a>

                    <?php elseif ($user['VaiTro'] === 'Quản trị viên'): ?>

                        <a href="<?= url('admin', 'dashboard') ?>">
                            CỔNG QUẢN TRỊ
                        </a>

                    <?php else: ?>

                        <a href="<?= url('customer', 'profile') ?>">
                            👤 <?= e($user['HoTen']) ?>
                        </a>

                    <?php endif; ?>

                    <a href="<?= url('auth', 'logout') ?>"
                       class="nav-register"
                       style="background:#555349;color:#fff;">
                        Đăng xuất
                    </a>

                <?php endif; ?>

            </div>
        </div>
    </nav>

    <!-- MENU KHÁCH HÀNG -->
    <?php if ($user && $user['VaiTro'] === 'Khách hàng'): ?>

        <div style="background:#f3efe6;border-bottom:1px solid #e4dfd4;">
            <div class="wrap"
                 style="display:flex;gap:14px;flex-wrap:wrap;padding:10px 22px;font-size:13px;font-weight:600;">

                <a href="<?= url('customer', 'booking') ?>"
                   style="color:<?= $curAct === 'booking' ? '#b69a65' : '#292923' ?>;">
                    Đặt thuê xe
                </a>

                <a href="<?= url('customer', 'myBookings') ?>"
                   style="color:<?= $curAct === 'myBookings' ? '#b69a65' : '#292923' ?>;">
                    Đơn đặt xe của tôi
                </a>

                <a href="<?= url('customer', 'rentalHistory') ?>"
                   style="color:<?= $curAct === 'rentalHistory' ? '#b69a65' : '#292923' ?>;">
                    Lịch sử thuê xe
                </a>

                <a href="<?= url('customer', 'payment') ?>"
                   style="color:<?= $curAct === 'payment' ? '#b69a65' : '#292923' ?>;">
                    Thanh toán
                </a>

                <a href="<?= url('customer', 'membership') ?>"
                   style="color:<?= $curAct === 'membership' ? '#b69a65' : '#292923' ?>;">
                    Thành viên AUK
                </a>

                <a href="<?= url('customer', 'profile') ?>"
                   style="color:<?= $curAct === 'profile' ? '#b69a65' : '#292923' ?>;">
                    Hồ sơ cá nhân
                </a>

            </div>
        </div>

    <?php endif; ?>

    <!-- THÔNG BÁO -->
    <?php if ($flash): ?>

        <div class="toast-stack">
            <div class="toast toast-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        </div>

    <?php endif; ?>

    <!-- NỘI DUNG TRANG -->
    <main style="flex:1;">
        <?= $content ?>
    </main>

    <!-- FOOTER -->
    <footer id="lien-he" class="site-footer">

        <div class="wrap footer-grid">

            <div>
                <h4>AUK CAR RENTAL</h4>
                <p>
                    Hệ thống quản lý thuê xe ô tô cao cấp —
                    đồng hành tin cậy trên mọi hành trình công tác và gia đình.
                </p>
            </div>

            <div>
                <h4>LIÊN KẾT NHANH</h4>

                <ul style="list-style:none;padding:0;margin:0;display:grid;gap:6px;">
                    <li>
                        <a href="<?= url('home', 'cars') ?>">
                            Danh mục xe cho thuê
                        </a>
                    </li>

                    <li>
                        <a href="<?= url('auth', 'login') ?>">
                            Đăng nhập hệ thống
                        </a>
                    </li>

                    <li>
                        <a href="<?= url('auth', 'register') ?>">
                            Đăng ký tài khoản khách hàng
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4>THÔNG TIN LIÊN HỆ</h4>

                <p>
                    Địa chỉ: 123 Nguyễn Văn Cừ, Quận 5, TP.HCM<br>
                    Hotline: 1900 6868 · Email: support@aukcarrental.vn
                </p>
            </div>

        </div>

        <div class="footer-bottom">
            © <?= date('Y') ?> AUK Car Rental System. All rights reserved.
        </div>

    </footer>

</div>

<!-- CHATBOT AUK CAR RENTAL -->
<button
    class="ai-chat-button"
    type="button"
    onclick="toggleAIChat()"
    aria-label="Mở trợ lý AUK">
    💬
</button>

<div class="ai-chat-box" id="aiChatBox">

    <!-- TIÊU ĐỀ CHATBOT -->
    <div class="ai-chat-header">
        <span>🤖 Trợ lý AUK Car Rental</span>

        <button
            type="button"
            onclick="toggleAIChat()"
            style="background:none;border:none;color:white;font-size:20px;cursor:pointer;">
            ×
        </button>
    </div>

    <!-- NỘI DUNG TIN NHẮN -->
    <div class="ai-chat-messages" id="aiChatMessages">

        <div class="ai-message bot">
            Xin chào! 👋<br>
            Mình là trợ lý AUK Car Rental.<br>
            Bạn cần tìm xe hoặc tư vấn dịch vụ gì?
        </div>

    </div>

    <!-- Ô NHẬP TIN NHẮN -->
    <div class="ai-chat-input">

        <input
            type="text"
            id="aiChatInput"
            placeholder="Nhập câu hỏi của bạn..."
            autocomplete="off"
            onkeydown="if(event.key === 'Enter') sendAIMessage()">

        <button type="button" onclick="sendAIMessage()">
            Gửi
        </button>

    </div>

</div>

<!-- JAVASCRIPT -->
<script src="assets/js/main.js"></script>
<script src="assets/js/ai-chat.js"></script>

</body>
</html>

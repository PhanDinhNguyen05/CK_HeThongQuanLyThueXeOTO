
<style>
/* ==============================
   TRANG CHỦ AUK CAR RENTAL
============================== */

.home-page {
    --auk-gold: #c9a45c;
    --auk-dark: #171717;
    --auk-text: #292929;
    --auk-muted: #777;
    --auk-light: #f7f6f3;
    color: var(--auk-text);
}

.home-page .wrap {
    width: min(1180px, calc(100% - 40px));
    margin: 0 auto;
}

.home-page .eyebrow {
    display: inline-block;
    color: var(--auk-gold);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
    margin-bottom: 14px;
}

.home-page .section {
    padding: 85px 0;
}

.home-page .section-soft {
    background: var(--auk-light);
}

.home-page .section-head {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 35px;
}

.home-page .section-head h2 {
    margin: 0;
    color: var(--auk-dark);
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 800;
}

/* HERO */

.home-page .hero {
    position: relative;
    overflow: hidden;
    padding: 100px 0 85px;
    background:
        radial-gradient(circle at 85% 30%, rgba(201,164,92,.17), transparent 30%),
        linear-gradient(120deg, #171717 0%, #25231f 55%, #111 100%);
    color: white;
}

.home-page .hero::after {
    content: "AUK";
    position: absolute;
    right: -20px;
    bottom: -95px;
    font-size: clamp(180px, 28vw, 390px);
    font-weight: 900;
    color: rgba(255,255,255,.025);
    pointer-events: none;
}

.home-page .hero-inner {
    position: relative;
    z-index: 1;
}

.home-page .hero-content {
    max-width: 760px;
}

.home-page .hero h1 {
    max-width: 760px;
    margin: 0 0 22px;
    color: white;
    font-size: clamp(36px, 5vw, 62px);
    line-height: 1.13;
    font-weight: 800;
    letter-spacing: -1.5px;
}

.home-page .hero h1 span {
    color: var(--auk-gold);
}

.home-page .hero-description {
    max-width: 620px;
    margin: 0;
    color: #d0cfca;
    font-size: 16px;
    line-height: 1.8;
}

.home-page .hero-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    margin-top: 32px;
}

.home-page .hero-highlight {
    color: #e5e3dc;
    font-size: 13px;
}

.home-page .hero-highlight strong {
    display: block;
    color: var(--auk-gold);
    font-size: 20px;
    margin-bottom: 4px;
}

/* SEARCH */

.home-page .hero-search {
    display: grid;
    grid-template-columns: 1.3fr 1fr auto;
    align-items: end;
    gap: 15px;
    margin-top: 48px;
    padding: 24px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 14px;
    background: white;
    box-shadow: 0 18px 45px rgba(0,0,0,.2);
}

.home-page .hero-search .field {
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin: 0;
}

.home-page .hero-search .field span {
    color: #454545;
    font-size: 12px;
    font-weight: 700;
}

.home-page .hero-search input,
.home-page .hero-search select {
    width: 100%;
    min-height: 46px;
    padding: 0 13px;
    border: 1px solid #e4e2dd;
    border-radius: 7px;
    outline: none;
    background: #fafafa;
    color: #333;
    font-size: 13px;
}

.home-page .hero-search input:focus,
.home-page .hero-search select:focus {
    border-color: var(--auk-gold);
}

.home-page .hero-search .button {
    min-height: 46px;
    white-space: nowrap;
    border: none;
    cursor: pointer;
}

/* CAR LIST */

.home-page .car-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.home-page .car-card {
    overflow: hidden;
    border: 1px solid #eae8e2;
    border-radius: 13px;
    background: white;
    transition: transform .25s ease, box-shadow .25s ease;
}

.home-page .car-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 35px rgba(0,0,0,.09);
}

.home-page .car-thumb {
    position: relative;
    height: 220px;
    overflow: hidden;
    background: #e9e7e1;
}

.home-page .car-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.home-page .car-card:hover .car-thumb img {
    transform: scale(1.05);
}

.home-page .car-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 7px 12px;
    border-radius: 4px;
    background: var(--auk-gold);
    color: #171717;
    font-size: 11px;
    font-weight: 800;
}

.home-page .car-body {
    padding: 21px;
}

.home-page .car-body h3 {
    margin: 0 0 9px;
    color: var(--auk-dark);
    font-size: 19px;
    font-weight: 800;
}

.home-page .car-meta {
    min-height: 22px;
    margin: 0;
    color: var(--auk-muted);
    font-size: 12px;
}

.home-page .car-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 20px;
    padding-top: 17px;
    border-top: 1px solid #eee;
}

.home-page .car-price {
    color: #a47d37;
    font-size: 19px;
    font-weight: 800;
}

.home-page .car-price span {
    color: #888;
    font-size: 11px;
    font-weight: 400;
}

.home-page .car-footer small {
    display: block;
    margin-top: 6px;
    font-size: 11px;
}

/* BUTTON */

.home-page .button-gold {
    border-radius: 6px;
    background: var(--auk-gold);
    color: #171717;
    font-weight: 800;
    transition: background .2s ease;
}

.home-page .button-gold:hover {
    background: #dfbd79;
}

.home-page .button-dark {
    border-radius: 6px;
}

/* PROCESS */

.home-page .process-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.home-page .process-card {
    position: relative;
    padding: 27px 22px;
    border: 1px solid #e9e6df;
    border-radius: 12px;
    background: white;
    transition: transform .2s ease;
}

.home-page .process-card:hover {
    transform: translateY(-5px);
}

.home-page .process-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    margin-bottom: 22px;
    border-radius: 50%;
    background: #f4ead7;
    color: #9b7433;
    font-size: 14px;
    font-weight: 900;
}

.home-page .process-card h3 {
    margin: 0 0 11px;
    color: var(--auk-dark);
    font-size: 17px;
}

.home-page .process-card p {
    margin: 0;
    color: var(--auk-muted);
    font-size: 13px;
    line-height: 1.8;
}

/* EMPTY DATA */

.home-page .empty-cars {
    grid-column: 1 / -1;
    padding: 45px 20px;
    border: 1px dashed #d7d1c5;
    border-radius: 12px;
    text-align: center;
    color: #777;
    background: white;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .home-page .car-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .process-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .home-page .hero-search {
        grid-template-columns: 1fr 1fr;
    }

    .home-page .hero-search button {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .home-page .section {
        padding: 58px 0;
    }

    .home-page .hero {
        padding: 65px 0 55px;
    }

    .home-page .hero h1 {
        font-size: 37px;
    }

    .home-page .hero-search {
        grid-template-columns: 1fr;
        padding: 18px;
    }

    .home-page .hero-search button {
        grid-column: auto;
        width: 100%;
    }

    .home-page .car-grid,
    .home-page .process-grid {
        grid-template-columns: 1fr;
    }

    .home-page .section-head {
        align-items: flex-start;
        flex-direction: column;
    }

    .home-page .car-thumb {
        height: 210px;
    }

    .home-page .hero-highlights {
        gap: 18px;
    }
}
</style>

<div class="home-page">

    <!-- BANNER TRANG CHỦ -->
    <section class="hero">
        <div class="wrap hero-inner">

            <div class="hero-content">
                <span class="eyebrow">AUK LUXURY CAR RENTAL</span>

                <h1>
                    Hành trình của bạn,
                    <span>phong cách của bạn.</span>
                </h1>

                <p class="hero-description">
                    Khám phá dịch vụ thuê xe tự lái tại AUK.
                    Đa dạng mẫu xe, quy trình đặt xe trực tuyến
                    thuận tiện và thông tin thuê xe minh bạch.
                </p>

                <div class="hero-highlights">
                    <div class="hero-highlight">
                        <strong>01</strong>
                        Đặt xe trực tuyến
                    </div>

                    <div class="hero-highlight">
                        <strong>02</strong>
                        Đa dạng mẫu xe
                    </div>

                    <div class="hero-highlight">
                        <strong>03</strong>
                        Hợp đồng minh bạch
                    </div>
                </div>
            </div>

            <!-- TÌM KIẾM XE -->
            <form class="hero-search" method="GET" action="index.php">

                <input type="hidden" name="controller" value="home">
                <input type="hidden" name="action" value="cars">

                <label class="field">
                    <span>TÊN MẪU XE / HÃNG XE</span>
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Ví dụ: Toyota Vios, Mazda 3..."
                    >
                </label>

                <label class="field">
                    <span>PHÂN KHÚC XE</span>
                    <select name="maPhanKhuc">
                        <option value="">Tất cả phân khúc</option>

                        <?php foreach ($segments as $s): ?>
                            <option value="<?= e($s['MaPhanKhuc']) ?>">
                                <?= e($s['TenPhanKhuc']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <button type="submit" class="button button-gold">
                    Tìm xe ngay
                </button>

            </form>
        </div>
    </section>

    <!-- DANH SÁCH XE -->
    <section id="gioi-thieu" class="section section-soft">
        <div class="wrap">

            <div class="section-head">
                <div>
                    <span class="eyebrow">AUK COLLECTION</span>
                    <h2>Khám phá các mẫu xe nổi bật</h2>
                </div>

                <a href="<?= url('home', 'cars') ?>"
                   class="button button-dark button-sm">
                    Xem tất cả xe
                </a>
            </div>

            <div class="car-grid">

                <?php if (!empty($models)): ?>

                    <?php foreach ($models as $m): ?>
                        <article class="car-card">

                            <div class="car-thumb">
                                <img
                                    src="<?= e($m['AnhPoster'] ?? '') ?>"
                                    alt="<?= e($m['TenMauXe']) ?>"
                                    loading="lazy"
                                >

                                <span class="car-tag">
                                    <?= e($m['TenPhanKhuc']) ?>
                                </span>
                            </div>

                            <div class="car-body">
                                <h3><?= e($m['TenMauXe']) ?></h3>

                                <p class="car-meta">
                                    <?= e($m['TenHang']) ?>
                                    · <?= e($m['SoChoNgoi']) ?> chỗ
                                    · <?= e($m['HopSo']) ?>
                                </p>

                                <div class="car-footer">
                                    <div>
                                        <div class="car-price">
                                            <?= formatCurrency($m['GiaThueNgay']) ?>
                                            <span>/ngày</span>
                                        </div>

                                        <small style="color:<?= (int)$m['SoXeSanSang'] > 0 ? '#2f7a4b' : '#c93b3b' ?>;">
                                            <?= (int)$m['SoXeSanSang'] > 0
                                                ? 'Còn ' . (int)$m['SoXeSanSang'] . ' xe sẵn sàng'
                                                : 'Tạm hết xe' ?>
                                        </small>
                                    </div>

                                    <a
                                        href="<?= url('home', 'carDetail', ['id' => $m['MaMauXe']]) ?>"
                                        class="button button-gold button-sm"
                                    >
                                        Chi tiết
                                    </a>
                                </div>
                            </div>

                        </article>
                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty-cars">
                        Hiện chưa có mẫu xe nào được hiển thị.
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- QUY TRÌNH THUÊ XE -->
    <section id="quy-trinh" class="section">
        <div class="wrap">

            <div class="section-head">
                <div>
                    <span class="eyebrow">HOW IT WORKS</span>
                    <h2>Thuê xe dễ dàng với 4 bước</h2>
                </div>
            </div>

            <div class="process-grid">

                <div class="process-card">
                    <div class="process-number">01</div>
                    <h3>Tìm và chọn xe</h3>
                    <p>
                        Tra cứu mẫu xe theo hãng, phân khúc,
                        giá thuê và số lượng xe sẵn sàng.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">02</div>
                    <h3>Đặt xe trực tuyến</h3>
                    <p>
                        Chọn thời gian nhận xe, trả xe
                        và gửi yêu cầu đặt xe trực tuyến.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">03</div>
                    <h3>Nhận xe và ký hợp đồng</h3>
                    <p>
                        Nhân viên xác nhận đơn, lập hợp đồng
                        và bàn giao xe cho khách hàng.
                    </p>
                </div>

                <div class="process-card">
                    <div class="process-number">04</div>
                    <h3>Trả xe và thanh toán</h3>
                    <p>
                        Kiểm tra tình trạng xe, hoàn tất
                        thanh toán và tích điểm thành viên.
                    </p>
                </div>

            </div>
        </div>
    </section>

</div>

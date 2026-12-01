-- =====================================================================
-- HỆ THỐNG QUẢN LÝ THUÊ XE Ô TÔ (AUK CAR RENTAL)
-- CSDL MYSQL / MARIADB (XAMPP - PHPMYADMIN)
-- Mật khẩu mặc định của các tài khoản mẫu: 12345678
-- =====================================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS `auk_car_rental`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `auk_car_rental`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `SU_CO`;
DROP TABLE IF EXISTS `BAO_DUONG`;
DROP TABLE IF EXISTS `YEU_CAU_GIA_HAN`;
DROP TABLE IF EXISTS `GIAO_DICH_THANH_TOAN`;
DROP TABLE IF EXISTS `KHOAN_PHAT`;
DROP TABLE IF EXISTS `HOP_DONG_THUE`;
DROP TABLE IF EXISTS `CHI_TIET_DAT_XE`;
DROP TABLE IF EXISTS `DON_DAT_XE`;
DROP TABLE IF EXISTS `XE`;
DROP TABLE IF EXISTS `THONG_SO_MAU_XE`;
DROP TABLE IF EXISTS `MAU_XE`;
DROP TABLE IF EXISTS `HANG_XE`;
DROP TABLE IF EXISTS `PHAN_KHUC_XE`;
DROP TABLE IF EXISTS `TAI_KHOAN`;
DROP TABLE IF EXISTS `NHAN_VIEN`;
DROP TABLE IF EXISTS `KHACH_VANG_LAI`;
DROP TABLE IF EXISTS `THANH_VIEN`;
DROP TABLE IF EXISTS `KHACH_HANG`;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- 1. NHÓM KHÁCH HÀNG, THÀNH VIÊN, NHÂN VIÊN & TÀI KHOẢN
-- =====================================================================

CREATE TABLE `KHACH_HANG` (
  `MaKH`          VARCHAR(10)  NOT NULL,
  `HoVaTen`       VARCHAR(100) NOT NULL,
  `GioiTinh`      VARCHAR(10)  NOT NULL,
  `DienThoai`     VARCHAR(15)  NOT NULL,
  `SoDinhDanh`    VARCHAR(20)  NOT NULL,
  `GiayPhepLaiXe` VARCHAR(20)  NOT NULL,
  `HanGPLX`       DATE         NULL,
  `email`         VARCHAR(100) NULL,
  `DiaChi`        VARCHAR(255) NULL,
  `BiCamThue`     TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (`MaKH`),
  UNIQUE KEY `UQ_KH_CCCD` (`SoDinhDanh`),
  UNIQUE KEY `UQ_KH_GPLX` (`GiayPhepLaiXe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `THANH_VIEN` (
  `MaTV`        VARCHAR(10) NOT NULL,
  `MaKH`        VARCHAR(10) NOT NULL,
  `TinhTrang`   VARCHAR(30) NOT NULL DEFAULT 'Hoạt động',
  `NgayBatDau`  DATE        NOT NULL,
  `NgayHetHan`  DATE        NOT NULL,
  `DiemTichLuy` INT         NOT NULL DEFAULT 0,
  PRIMARY KEY (`MaTV`),
  UNIQUE KEY `UQ_TV_MAKH` (`MaKH`),
  CONSTRAINT `FK_THANH_VIEN_KHACH_HANG` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `KHACH_VANG_LAI` (
  `MaKH` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`MaKH`),
  CONSTRAINT `FK_KHACH_VANG_LAI_KHACH_HANG` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `NHAN_VIEN` (
  `MaNV`      VARCHAR(10)  NOT NULL,
  `HoTen`     VARCHAR(100) NOT NULL,
  `DienThoai` VARCHAR(15)  NOT NULL,
  `MoTa`      VARCHAR(255) NULL,
  `TrangThai` VARCHAR(30)  NOT NULL DEFAULT 'Đang làm việc',
  PRIMARY KEY (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `TAI_KHOAN` (
  `TenDN`             VARCHAR(50)  NOT NULL,
  `MatKhau`           VARCHAR(255) NOT NULL,
  `TrangThaiTaiKhoan` VARCHAR(30)  NOT NULL DEFAULT 'Hoạt động',
  `SoLanDangNhapSai`  INT          NOT NULL DEFAULT 0,
  `VaiTro`            VARCHAR(30)  NOT NULL,
  `MaKH`              VARCHAR(10)  NULL,
  `MaNV`              VARCHAR(10)  NULL,
  PRIMARY KEY (`TenDN`),
  CONSTRAINT `FK_TAI_KHOAN_KHACH_HANG` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`),
  CONSTRAINT `FK_TAI_KHOAN_NHAN_VIEN`  FOREIGN KEY (`MaNV`) REFERENCES `NHAN_VIEN`(`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 2. NHÓM DANH MỤC MẪU XE, THÔNG SỐ & XE
-- =====================================================================

CREATE TABLE `PHAN_KHUC_XE` (
  `MaPhanKhuc`  VARCHAR(10)  NOT NULL,
  `TenPhanKhuc` VARCHAR(50)  NOT NULL,
  `MoTa`        VARCHAR(255) NULL,
  PRIMARY KEY (`MaPhanKhuc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `HANG_XE` (
  `MaHang`  VARCHAR(10) NOT NULL,
  `TenHang` VARCHAR(80) NOT NULL,
  `QuocGia` VARCHAR(50) NULL,
  PRIMARY KEY (`MaHang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `MAU_XE` (
  `MaMauXe`        VARCHAR(10)    NOT NULL,
  `TenMauXe`       VARCHAR(120)   NOT NULL,
  `MaPhanKhuc`     VARCHAR(10)    NOT NULL,
  `MaHang`         VARCHAR(10)    NOT NULL,
  `GiaThueNgay`    DECIMAL(15, 2) NOT NULL,
  `MoTa`           VARCHAR(500)   NULL,
  `NoiDungQuangBa` VARCHAR(300)   NULL,
  `AnhPoster`      VARCHAR(500)   NULL,
  PRIMARY KEY (`MaMauXe`),
  CONSTRAINT `FK_MAU_XE_PHAN_KHUC` FOREIGN KEY (`MaPhanKhuc`) REFERENCES `PHAN_KHUC_XE`(`MaPhanKhuc`),
  CONSTRAINT `FK_MAU_XE_HANG_XE`   FOREIGN KEY (`MaHang`)     REFERENCES `HANG_XE`(`MaHang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `THONG_SO_MAU_XE` (
  `MaMauXe`   VARCHAR(10) NOT NULL,
  `SoChoNgoi` INT         NOT NULL DEFAULT 5,
  `HopSo`     VARCHAR(50) NOT NULL,
  `NhienLieu` VARCHAR(50) NOT NULL,
  `DongCo`    VARCHAR(80) NOT NULL,
  PRIMARY KEY (`MaMauXe`),
  CONSTRAINT `FK_THONG_SO_MAU_XE` FOREIGN KEY (`MaMauXe`) REFERENCES `MAU_XE`(`MaMauXe`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `XE` (
  `MaXe`        VARCHAR(10) NOT NULL,
  `BienSo`      VARCHAR(20) NOT NULL,
  `MaMauXe`     VARCHAR(10) NOT NULL,
  `MauSac`      VARCHAR(30) NOT NULL,
  `SoKhung`     VARCHAR(50) NOT NULL,
  `SoMay`       VARCHAR(50) NOT NULL,
  `NamSanXuat`  INT         NOT NULL,
  `SoKmHienTai` INT         NOT NULL DEFAULT 0,
  `TrangThai`   VARCHAR(30) NOT NULL DEFAULT 'Sẵn sàng',
  `MaVach`      VARCHAR(30) NOT NULL,
  PRIMARY KEY (`MaXe`),
  UNIQUE KEY `UQ_XE_BIENSO` (`BienSo`),
  UNIQUE KEY `UQ_XE_SOKHUNG` (`SoKhung`),
  UNIQUE KEY `UQ_XE_SOMAY` (`SoMay`),
  UNIQUE KEY `UQ_XE_MAVACH` (`MaVach`),
  CONSTRAINT `FK_XE_MAU_XE` FOREIGN KEY (`MaMauXe`) REFERENCES `MAU_XE`(`MaMauXe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 3. NHÓM ĐẶT XE, HỢP ĐỒNG THUÊ, PHẠT, THANH TOÁN & GIA HẠN
-- =====================================================================

CREATE TABLE `DON_DAT_XE` (
  `MaDD`      VARCHAR(10)    NOT NULL,
  `NgayDat`   DATE           NOT NULL,
  `NgayNhan`  DATE           NOT NULL,
  `NgayTra`   DATE           NOT NULL,
  `TongGia`   DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `TrangThai` VARCHAR(30)    NOT NULL DEFAULT 'Chờ xác nhận',
  `LyDo`      VARCHAR(255)   NULL,
  `MaKH`      VARCHAR(10)    NOT NULL,
  `MaMauXe`   VARCHAR(10)    NOT NULL,
  `MaNV`      VARCHAR(10)    NULL,
  PRIMARY KEY (`MaDD`),
  CONSTRAINT `FK_DON_DAT_XE_KHACH_HANG` FOREIGN KEY (`MaKH`)    REFERENCES `KHACH_HANG`(`MaKH`),
  CONSTRAINT `FK_DON_DAT_XE_MAU_XE`     FOREIGN KEY (`MaMauXe`) REFERENCES `MAU_XE`(`MaMauXe`),
  CONSTRAINT `FK_DON_DAT_XE_NHAN_VIEN`  FOREIGN KEY (`MaNV`)    REFERENCES `NHAN_VIEN`(`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `CHI_TIET_DAT_XE` (
  `MaDD`   VARCHAR(10)  NOT NULL,
  `MaXe`   VARCHAR(10)  NOT NULL,
  `GhiChu` VARCHAR(255) NULL,
  PRIMARY KEY (`MaDD`, `MaXe`),
  CONSTRAINT `FK_CT_DAT_XE_DON` FOREIGN KEY (`MaDD`) REFERENCES `DON_DAT_XE`(`MaDD`),
  CONSTRAINT `FK_CT_DAT_XE_XE`  FOREIGN KEY (`MaXe`) REFERENCES `XE`(`MaXe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `HOP_DONG_THUE` (
  `MaHD`             VARCHAR(10)    NOT NULL,
  `SoHD`             VARCHAR(20)    NOT NULL,
  `NgayLap`          DATE           NOT NULL,
  `NgayBatDau`       DATE           NOT NULL,
  `NgayTra`          DATE           NOT NULL,
  `NgayTraThucTe`    DATE           NULL,
  `TongTien`         DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `TienDatCoc`       DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `TienDaThu`        DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `TienConNo`        DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `NoiDung`          VARCHAR(500)   NULL,
  `TrangThaiHopDong` VARCHAR(30)    NOT NULL DEFAULT 'Đang thuê',
  `MucNhienLieuGiao` VARCHAR(50)    NULL,
  `MaDD`             VARCHAR(10)    NULL,
  `MaXe`             VARCHAR(10)    NOT NULL,
  `MaNV`             VARCHAR(10)    NOT NULL,
  `MaKH`             VARCHAR(10)    NOT NULL,
  PRIMARY KEY (`MaHD`),
  UNIQUE KEY `UQ_HD_SOHD` (`SoHD`),
  CONSTRAINT `FK_HD_DON_DAT_XE` FOREIGN KEY (`MaDD`) REFERENCES `DON_DAT_XE`(`MaDD`),
  CONSTRAINT `FK_HD_XE`         FOREIGN KEY (`MaXe`) REFERENCES `XE`(`MaXe`),
  CONSTRAINT `FK_HD_NHAN_VIEN`  FOREIGN KEY (`MaNV`) REFERENCES `NHAN_VIEN`(`MaNV`),
  CONSTRAINT `FK_HD_KHACH_HANG` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `KHOAN_PHAT` (
  `MaKhoanPhat`        VARCHAR(10)    NOT NULL,
  `MaHD`               VARCHAR(10)    NOT NULL,
  `MaKH`               VARCHAR(10)    NOT NULL,
  `LoaiViPham`         VARCHAR(100)   NOT NULL,
  `MoTa`               VARCHAR(255)   NOT NULL,
  `SoTienPhat`         DECIMAL(15, 2) NOT NULL,
  `NgayPhat`           DATE           NOT NULL,
  `TrangThaiThanhToan` VARCHAR(30)    NOT NULL DEFAULT 'Chưa thanh toán',
  PRIMARY KEY (`MaKhoanPhat`),
  CONSTRAINT `FK_KHOAN_PHAT_HD` FOREIGN KEY (`MaHD`) REFERENCES `HOP_DONG_THUE`(`MaHD`),
  CONSTRAINT `FK_KHOAN_PHAT_KH` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `GIAO_DICH_THANH_TOAN` (
  `MaGiaoDich`    VARCHAR(10)    NOT NULL,
  `MaHD`          VARCHAR(10)    NULL,
  `MaKhoanPhat`   VARCHAR(10)    NULL,
  `MaKH`          VARCHAR(10)    NOT NULL,
  `LoaiKhoan`     VARCHAR(100)   NOT NULL,
  `SoTien`        DECIMAL(15, 2) NOT NULL,
  `PhuongThuc`    VARCHAR(50)    NOT NULL,
  `NgayThanhToan` DATE           NOT NULL,
  `TrangThai`     VARCHAR(30)    NOT NULL DEFAULT 'Thành công',
  PRIMARY KEY (`MaGiaoDich`),
  CONSTRAINT `FK_GDTT_HD` FOREIGN KEY (`MaHD`)        REFERENCES `HOP_DONG_THUE`(`MaHD`),
  CONSTRAINT `FK_GDTT_PH` FOREIGN KEY (`MaKhoanPhat`) REFERENCES `KHOAN_PHAT`(`MaKhoanPhat`),
  CONSTRAINT `FK_GDTT_KH` FOREIGN KEY (`MaKH`)        REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `YEU_CAU_GIA_HAN` (
  `MaYC`              VARCHAR(10)  NOT NULL,
  `LoaiYeuCau`        VARCHAR(50)  NOT NULL,
  `MaDoiTuong`        VARCHAR(10)  NOT NULL,
  `MaKH`              VARCHAR(10)  NOT NULL,
  `GoiHoacNgayDeNghi` VARCHAR(100) NOT NULL,
  `LyDo`              VARCHAR(255) NULL,
  `NgayGui`           DATE         NOT NULL,
  `TrangThai`         VARCHAR(30)  NOT NULL DEFAULT 'Chờ xét duyệt',
  `LyDoTuChoi`        VARCHAR(255) NULL,
  PRIMARY KEY (`MaYC`),
  CONSTRAINT `FK_YCGH_KHACH_HANG` FOREIGN KEY (`MaKH`) REFERENCES `KHACH_HANG`(`MaKH`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 4. NHÓM BẢO DƯỠNG & SỰ CỐ XE
-- =====================================================================

CREATE TABLE `BAO_DUONG` (
  `MaBaoDuong`      VARCHAR(10)    NOT NULL,
  `MaXe`            VARCHAR(10)    NOT NULL,
  `MaNV`            VARCHAR(10)    NOT NULL,
  `NgayBaoDuong`    DATE           NOT NULL,
  `NoiDungBaoDuong` VARCHAR(255)   NOT NULL,
  `PhiBaoDuong`     DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `SoChungTu`       VARCHAR(50)    NULL,
  PRIMARY KEY (`MaBaoDuong`),
  CONSTRAINT `FK_BAO_DUONG_XE` FOREIGN KEY (`MaXe`) REFERENCES `XE`(`MaXe`),
  CONSTRAINT `FK_BAO_DUONG_NV` FOREIGN KEY (`MaNV`) REFERENCES `NHAN_VIEN`(`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `SU_CO` (
  `MaSuCo`         VARCHAR(10)    NOT NULL,
  `MaHD`           VARCHAR(10)    NOT NULL,
  `MaXe`           VARCHAR(10)    NOT NULL,
  `LoaiSuCo`       VARCHAR(100)   NOT NULL,
  `MoTa`           VARCHAR(500)   NOT NULL,
  `ViTri`          VARCHAR(200)   NOT NULL,
  `ChiPhiPhatSinh` DECIMAL(15, 2) NOT NULL DEFAULT 0,
  `ChuyenPhapChe`  TINYINT(1)     NOT NULL DEFAULT 0,
  `NgayGhiNhan`    DATE           NOT NULL,
  `TrangThai`      VARCHAR(50)    NOT NULL DEFAULT 'Đã ghi nhận',
  PRIMARY KEY (`MaSuCo`),
  CONSTRAINT `FK_SU_CO_HD` FOREIGN KEY (`MaHD`) REFERENCES `HOP_DONG_THUE`(`MaHD`),
  CONSTRAINT `FK_SU_CO_XE` FOREIGN KEY (`MaXe`) REFERENCES `XE`(`MaXe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 5. DỮ LIỆU MẪU KIỂM THỬ
-- =====================================================================

INSERT INTO `PHAN_KHUC_XE` (`MaPhanKhuc`, `TenPhanKhuc`, `MoTa`) VALUES
('PK01', 'Sedan',  'Xe 4-5 chỗ thanh lịch, tiết kiệm nhiên liệu'),
('PK02', 'SUV',    'Xe gầm cao 5-7 chỗ đa dụng'),
('PK03', 'MPV',    'Xe 7 chỗ rộng rãi cho gia đình'),
('PK04', 'Luxury', 'Xe hạng sang phục vụ doanh nhân & sự kiện');

INSERT INTO `HANG_XE` (`MaHang`, `TenHang`, `QuocGia`) VALUES
('HANG01', 'Toyota',        'Nhật Bản'),
('HANG02', 'Honda',         'Nhật Bản'),
('HANG03', 'Mazda',         'Nhật Bản'),
('HANG04', 'Kia',           'Hàn Quốc'),
('HANG05', 'Hyundai',       'Hàn Quốc'),
('HANG06', 'Mercedes-Benz', 'Đức');

INSERT INTO `MAU_XE` (`MaMauXe`, `TenMauXe`, `MaPhanKhuc`, `MaHang`, `GiaThueNgay`, `MoTa`, `NoiDungQuangBa`, `AnhPoster`) VALUES
('MX01', 'Toyota Vios 2024',       'PK01', 'HANG01', 700000,  'Mẫu xe sedan phổ thông, vận hành êm ái, tiết kiệm nhiên liệu.', 'Toyota Vios – Lựa chọn tin cậy trên mọi hành trình.', 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=900&auto=format&fit=crop'),
('MX02', 'Honda City RS 2024',     'PK01', 'HANG02', 800000,  'Thiết kế thể thao, khoang lái rộng rãi và Honda Sensing.', 'Honda City RS – Mạnh mẽ và tinh tế từng chi tiết.', 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=900&auto=format&fit=crop'),
('MX03', 'Mazda 3 Luxury 2024',    'PK01', 'HANG03', 900000,  'Ngôn ngữ thiết kế KODO sang trọng, nội thất cao cấp.', 'Mazda 3 – Đẳng cấp phong cách Nhật Bản.', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=900&auto=format&fit=crop'),
('MX04', 'Kia Seltos Premium',     'PK02', 'HANG04', 1100000, 'SUV đô thị gầm cao linh hoạt, phù hợp các chuyến đi xa.', 'Kia Seltos – Tự tin chinh phục mọi cung đường.', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=900&auto=format&fit=crop'),
('MX05', 'Hyundai SantaFe 2024',   'PK02', 'HANG05', 1450000, 'SUV 7 chỗ rộng rãi, cửa sổ trời toàn cảnh.', 'Hyundai SantaFe – Tiện nghi chuẩn hạng sang cho cả gia đình.', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=900&auto=format&fit=crop'),
('MX06', 'Mercedes-Benz C300 AMG', 'PK04', 'HANG06', 2800000, 'Sedan hạng sang phục vụ đón tiễn VIP và sự kiện.', 'Mercedes-Benz C300 – Khẳng định vị thế thượng lưu.', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=900&auto=format&fit=crop');

INSERT INTO `THONG_SO_MAU_XE` (`MaMauXe`, `SoChoNgoi`, `HopSo`, `NhienLieu`, `DongCo`) VALUES
('MX01', 5, 'Số tự động (CVT)',  'Xăng',         '1.5L Dual VVT-i'),
('MX02', 5, 'Số tự động (CVT)',  'Xăng',         '1.5L i-VTEC'),
('MX03', 5, 'Số tự động 6 cấp',  'Xăng',         '1.5L SkyActiv-G'),
('MX04', 5, 'Ly hợp kép 7 cấp',  'Xăng',         '1.4L Turbo'),
('MX05', 7, 'Số tự động 8 cấp',  'Dầu (Diesel)', '2.2L Smartstream'),
('MX06', 5, '9G-TRONIC',         'Xăng',         '2.0L Turbo EQ Boost');

INSERT INTO `XE` (`MaXe`, `BienSo`, `MaMauXe`, `MauSac`, `SoKhung`, `SoMay`, `NamSanXuat`, `SoKmHienTai`, `TrangThai`, `MaVach`) VALUES
('XE01', '51H-12345', 'MX01', 'Trắng',    'RL4B123456789001',  '2NR-110001',  2024, 18500, 'Sẵn sàng',  'BC-XE01'),
('XE02', '51H-67890', 'MX01', 'Đen',      'RL4B123456789002',  '2NR-110002',  2024, 24200, 'Đang thuê', 'BC-XE02'),
('XE03', '51K-24680', 'MX02', 'Xám',      'MRHGM123456789003', 'L15Z-220003', 2024, 12100, 'Sẵn sàng',  'BC-XE03'),
('XE04', '51K-13579', 'MX03', 'Đỏ',       'JM7BP123456789004', 'PE-330004',   2023, 31000, 'Sẵn sàng',  'BC-XE04'),
('XE05', '51L-55588', 'MX04', 'Vàng cát', 'KNAE123456789005',  'G4LD-440005', 2023, 28900, 'Bảo trì',   'BC-XE05'),
('XE06', '51L-88899', 'MX05', 'Trắng',    'KMHS123456789006',  'D4HE-550006', 2024, 14300, 'Sẵn sàng',  'BC-XE06'),
('XE07', '51A-99999', 'MX06', 'Đen',      'W1K20612345678907', 'M254-660007', 2024, 9200,  'Sẵn sàng',  'BC-XE07');

INSERT INTO `KHACH_HANG` (`MaKH`, `HoVaTen`, `GioiTinh`, `DienThoai`, `SoDinhDanh`, `GiayPhepLaiXe`, `HanGPLX`, `email`, `DiaChi`, `BiCamThue`) VALUES
('KH01', 'Nguyễn Văn An', 'Nam', '0912345678', '079123456789', 'B2-790123456', '2029-12-31', 'an.nguyen@gmail.com', '123 Nguyễn Văn Cừ, Quận 5, TP.HCM', 0),
('KH02', 'Trần Thị Bình', 'Nữ',  '0987654321', '079987654321', 'B2-790987654', '2028-08-15', 'binh.tran@gmail.com', '45 Lê Lợi, Quận 1, TP.HCM',         0);

INSERT INTO `THANH_VIEN` (`MaTV`, `MaKH`, `TinhTrang`, `NgayBatDau`, `NgayHetHan`, `DiemTichLuy`) VALUES
('TV001', 'KH01', 'Hoạt động', '2025-12-01', '2026-12-01', 320);

INSERT INTO `NHAN_VIEN` (`MaNV`, `HoTen`, `DienThoai`, `MoTa`, `TrangThai`) VALUES
('NV001', 'Nguyễn Minh Hoàng', '0901234567', 'Trợ lý tại cửa hàng - Xử lý đặt xe & giao nhận', 'Đang làm việc'),
('NV002', 'Lê Thị Thu Hà',     '0902345678', 'Nhân viên kiểm tra xe & bảo dưỡng',             'Đang làm việc'),
('NV003', 'Phạm Quốc Bảo',     '0903456789', 'Quản trị viên hệ thống AUK',                    'Đang làm việc');

INSERT INTO `TAI_KHOAN` (`TenDN`, `MatKhau`, `TrangThaiTaiKhoan`, `SoLanDangNhapSai`, `VaiTro`, `MaKH`, `MaNV`) VALUES
('khach01', '$2a$08$efWg2LG3oSv5QvDpkuryae1aRk98gLEv2a3dV17zW3DOp61i1Tuwi', 'Hoạt động', 0, 'Khách hàng',    'KH01', NULL),
('khach02', '$2a$08$efWg2LG3oSv5QvDpkuryae1aRk98gLEv2a3dV17zW3DOp61i1Tuwi', 'Hoạt động', 0, 'Khách hàng',    'KH02', NULL),
('nv01',    '$2a$08$efWg2LG3oSv5QvDpkuryae1aRk98gLEv2a3dV17zW3DOp61i1Tuwi', 'Hoạt động', 0, 'Nhân viên',     NULL,   'NV001'),
('admin',   '$2a$08$efWg2LG3oSv5QvDpkuryae1aRk98gLEv2a3dV17zW3DOp61i1Tuwi', 'Hoạt động', 0, 'Quản trị viên', NULL,   'NV003');

INSERT INTO `DON_DAT_XE` (`MaDD`, `NgayDat`, `NgayNhan`, `NgayTra`, `TongGia`, `TrangThai`, `LyDo`, `MaKH`, `MaMauXe`, `MaNV`) VALUES
('DD001', '2026-11-18', '2026-12-10', '2026-12-12', 1400000, 'Chờ xác nhận', NULL, 'KH01', 'MX01', NULL),
('DD002', '2026-11-10', '2026-12-05', '2026-12-07', 1600000, 'Đã xác nhận',  NULL, 'KH01', 'MX02', 'NV001'),
('DD003', '2026-11-05', '2026-11-12', '2026-11-14', 1800000, 'Đã thực hiện', NULL, 'KH02', 'MX03', 'NV001');

INSERT INTO `HOP_DONG_THUE` (`MaHD`, `SoHD`, `NgayLap`, `NgayBatDau`, `NgayTra`, `NgayTraThucTe`, `TongTien`, `TienDatCoc`, `TienDaThu`, `TienConNo`, `NoiDung`, `TrangThaiHopDong`, `MucNhienLieuGiao`, `MaDD`, `MaXe`, `MaNV`, `MaKH`) VALUES
('HD001', 'AUK-2026-001', '2026-11-19', '2026-11-19', '2026-12-05', NULL,         2100000, 3000000, 2100000, 0, 'Thuê xe Toyota Vios 51H-67890 (3 ngày)', 'Đang thuê', 'Đầy bình (100%)', NULL,    'XE02', 'NV001', 'KH01'),
('HD002', 'AUK-2026-002', '2026-11-12', '2026-11-12', '2026-11-14', '2026-11-14', 1800000, 3000000, 1800000, 0, 'Thuê xe Mazda 3 51K-13579 (2 ngày)',     'Hoàn tất',  'Đầy bình (100%)', 'DD003', 'XE04', 'NV001', 'KH02');

INSERT INTO `KHOAN_PHAT` (`MaKhoanPhat`, `MaHD`, `MaKH`, `LoaiViPham`, `MoTa`, `SoTienPhat`, `NgayPhat`, `TrangThaiThanhToan`) VALUES
('PH001', 'HD001', 'KH01', 'Phí dịch vụ phát sinh', 'Vệ sinh nội thất đặc biệt', 200000, '2026-11-20', 'Chưa thanh toán');

INSERT INTO `GIAO_DICH_THANH_TOAN` (`MaGiaoDich`, `MaHD`, `MaKhoanPhat`, `MaKH`, `LoaiKhoan`, `SoTien`, `PhuongThuc`, `NgayThanhToan`, `TrangThai`) VALUES
('GD001', 'HD002', NULL, 'KH02', 'Tiền thuê xe', 1800000, 'Ngân hàng (Vietcombank)', '2026-11-12', 'Thành công');

INSERT INTO `BAO_DUONG` (`MaBaoDuong`, `MaXe`, `MaNV`, `NgayBaoDuong`, `NoiDungBaoDuong`, `PhiBaoDuong`, `SoChungTu`) VALUES
('BD001', 'XE05', 'NV002', '2026-11-15', 'Bảo dưỡng định kỳ 30.000km, thay nhớt & lọc gió', 1850000, 'CT-BD001');

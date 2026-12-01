# HỆ THỐNG QUẢN LÝ THUÊ XE Ô TÔ (AUK CAR RENTAL — PHP MVC)

Hệ thống quản lý thuê xe ô tô được xây dựng theo mô hình **PHP thuần MVC + PDO MySQL (XAMPP)**.

---

## 📁 Cấu Trúc Thư Mục Dự Án

```text
CK_HeThongQuanLyThueXeOTO/
├── assets/                     # Front-end Assets (CSS giao diện AUK & JS)
│   ├── css/style.css
│   └── js/main.js
├── controllers/                # Tầng Controllers (BaseController + 5 Controllers theo vai trò)
│   ├── BaseController.php
│   ├── HomeController.php
│   ├── AuthController.php
│   ├── CustomerController.php
│   ├── StaffController.php
│   └── AdminController.php
├── models/                     # Tầng Models (Tương tác CSDL qua DB::getInstance())
│   ├── AuthModel.php
│   ├── VehicleModel.php
│   ├── CustomerModel.php
│   ├── BookingModel.php
│   ├── RentalModel.php
│   ├── PaymentModel.php
│   ├── OperationsModel.php
│   └── AdminModel.php
├── views/                      # Tầng Views (Giao diện phân tách theo vai trò)
│   ├── layouts/                # public.php, dashboard.php
│   ├── public/                 # home, car_search, car_detail, login, register, ...
│   ├── customer/               # booking_online, my_bookings, rental_history, payment, membership, profile
│   ├── staff/                  # dashboard, manage_bookings, create_rental, return_car, penalties, extensions, car_models, cars, operations
│   └── admin/                  # dashboard, employees
├── database/                   # Script tạo CSDL & dữ liệu mẫu MySQL (XAMPP)
│   └── auk_car_rental.sql
├── connection.php              # Kết nối PDO CSDL XAMPP (DB::getInstance())
├── routes.php                  # Định tuyến Controller & Action
└── index.php                   # Single Entry Point của toàn bộ hệ thống
```

---

## 🚀 Hướng Dẫn Cài Đặt & Chạy Bằng XAMPP

### Bước 1: Bật XAMPP
1. Mở **XAMPP Control Panel**.
2. Bấm **Start** ở cả 2 dịch vụ: **Apache** và **MySQL**.

### Bước 2: Import Cơ Sở Dữ Liệu
1. Truy cập **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Chọn tab **Import** → chọn file `database/auk_car_rental.sql` → bấm **Import / Go**.
3. Kiểm tra thấy database `auk_car_rental` có đầy đủ **17 bảng** và dữ liệu mẫu.

### Bước 3: Chạy dự án
- **Cách 1 (Khuyên dùng — chạy trực tiếp qua PHP Built-in Server không cần copy vào `htdocs`)**:
  Mở terminal tại thư mục dự án và chạy:
  ```powershell
  C:\xampp\php\php.exe -S localhost:8000
  ```
  Sau đó mở trình duyệt vào: `http://localhost:8000`

- **Cách 2 (Chạy qua Apache XAMPP)**:
  Copy hoặc đặt thư mục `CK_HeThongQuanLyThueXeOTO` vào `C:\xampp\htdocs\`, sau đó truy cập:
  `http://localhost/CK_HeThongQuanLyThueXeOTO/`

> Cấu hình kết nối CSDL mặc định trong `connection.php`: host `127.0.0.1`, port `3306`, database `auk_car_rental`, user `root`, password rỗng `""` (chuẩn mặc định XAMPP).

---

## 🔑 Tài Khoản Đăng Nhập Mẫu

| Vai trò | Tên đăng nhập | Mật khẩu |
| :--- | :--- | :--- |
| Khách hàng / Thành viên | `khach01` | `12345678` |
| Khách hàng | `khach02` | `12345678` |
| Nhân viên | `nv01` | `12345678` |
| Quản trị viên | `admin` | `12345678` |

---

## 🤝 Quy Trình Làm Việc Nhóm Với GitHub
```bash
git pull origin main
git status
git add .
git commit -m "Mô tả ngắn gọn thay đổi"
git push origin main
```

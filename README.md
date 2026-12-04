# AUK CAR RENTAL – HỆ THỐNG QUẢN LÝ THUÊ XE Ô TÔ

## 1. Giới thiệu dự án

**AUK Car Rental** là hệ thống quản lý thuê xe ô tô được xây dựng bằng PHP thuần theo mô hình MVC (Model – View – Controller), sử dụng PDO để kết nối và thao tác với cơ sở dữ liệu MySQL.

Dự án hướng đến việc hỗ trợ số hóa quy trình thuê xe, quản lý khách hàng, phương tiện, hợp đồng và các hoạt động liên quan. Hệ thống được phân chia chức năng theo từng vai trò nhằm giúp người dùng thao tác thuận tiện và hỗ trợ nhân viên quản lý hoạt động cho thuê xe hiệu quả hơn.

### Chức năng chính

**Khách hàng**
- Đăng ký, đăng nhập và quản lý thông tin cá nhân.
- Xem danh sách, tìm kiếm và xem chi tiết xe.
- Đặt xe trực tuyến và theo dõi trạng thái đặt xe.
- Theo dõi hợp đồng thuê xe và lịch sử thuê xe.
- Theo dõi thanh toán, khoản phạt và chi phí phát sinh.
- Đăng ký thành viên và gửi yêu cầu gia hạn thành viên.
- Gia hạn thành viên theo thời hạn cố định 1 năm.
- Sử dụng AI hỗ trợ giải đáp và tìm kiếm xe thông qua giao diện chat.

**Nhân viên**
- Quản lý yêu cầu đặt xe.
- Lập và quản lý hợp đồng thuê xe.
- Thực hiện quy trình giao xe và nhận xe trả.
- Theo dõi tình trạng thuê xe.
- Quản lý khoản phạt và chi phí phát sinh.
- Xử lý các yêu cầu gia hạn thành viên.
- Theo dõi thông tin khách hàng và hoạt động cho thuê.

**Quản trị viên**
- Quản lý và theo dõi hoạt động hệ thống.
- Quản lý dữ liệu và các chức năng quản trị theo phân quyền.

### Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP thuần |
| Kiến trúc | MVC (Model – View – Controller) |
| Cơ sở dữ liệu | MySQL |
| Kết nối cơ sở dữ liệu | PDO |
| Frontend | HTML, CSS, JavaScript |
| Môi trường phát triển | XAMPP |
| Quản lý mã nguồn | Git, GitHub |

---

## 2. Cấu trúc thư mục dự án

```text
CK_HeThongQuanLyThueXeOTO/
│
├── assets/                         # Tài nguyên giao diện
│   ├── css/                        # Các file CSS
│   └── js/                         # Các file JavaScript
│
├── controllers/                    # Tầng điều khiển
│   ├── BaseController.php
│   ├── HomeController.php
│   ├── AuthController.php
│   ├── CustomerController.php
│   ├── StaffController.php
│   └── AdminController.php
│
├── models/                         # Tầng xử lý dữ liệu
│   ├── AuthModel.php
│   ├── VehicleModel.php
│   ├── CustomerModel.php
│   ├── BookingModel.php
│   ├── RentalModel.php
│   ├── PaymentModel.php
│   ├── OperationsModel.php
│   └── AdminModel.php
│
├── views/                          # Tầng giao diện
│   ├── layouts/
│   ├── public/
│   ├── customer/
│   ├── staff/
│   └── admin/
│
├── database/
│   └── auk_car_rental.sql          # Cơ sở dữ liệu và dữ liệu mẫu
│
├── connection.php                  # Kết nối cơ sở dữ liệu
├── routes.php                      # Khai báo định tuyến
└── index.php                       # Điểm truy cập chính
```

*Lưu ý: Cấu trúc trên thể hiện các thư mục và file chính của dự án; một số file có thể được bổ sung trong quá trình phát triển.*

### Mô hình MVC

- **Model:** Truy vấn và xử lý dữ liệu, thực hiện các nghiệp vụ liên quan đến cơ sở dữ liệu.
- **View:** Hiển thị giao diện và thông tin cho người dùng.
- **Controller:** Tiếp nhận yêu cầu, xử lý dữ liệu và điều phối giữa Model với View.

---

## 3. Hướng dẫn cài đặt và chạy dự án

### 3.1. Chuẩn bị môi trường

Cần cài đặt:
- XAMPP.
- PHP tương thích với mã nguồn.
- MySQL.
- Trình duyệt web.
- Git (nếu tải dự án từ GitHub).

### 3.2. Tải mã nguồn

Clone dự án từ GitHub:

```bash
git clone https://github.com/Vy161105/QL_THUE_XE_O_TO.git
```

Di chuyển vào thư mục dự án:

```bash
cd QL_THUE_XE_O_TO/CK_HeThongQuanLyThueXeOTO
```

### 3.3. Khởi động XAMPP

1. Mở XAMPP Control Panel.
2. Nhấn **Start** tại Apache.
3. Nhấn **Start** tại MySQL.
4. Kiểm tra hai dịch vụ đang hoạt động.

### 3.4. Tạo và import cơ sở dữ liệu

1. Truy cập phpMyAdmin:

   `http://localhost/phpmyadmin`

2. Tạo cơ sở dữ liệu có tên:

   `auk_car_rental`

3. Chọn cơ sở dữ liệu vừa tạo.
4. Mở tab **Import**.
5. Chọn file `database/auk_car_rental.sql`.
6. Nhấn **Import** hoặc **Go** để thực hiện.
7. Kiểm tra các bảng và dữ liệu mẫu sau khi import.

### 3.5. Cấu hình kết nối cơ sở dữ liệu

Mở file `connection.php` và kiểm tra các thông số kết nối:

| Thông số | Giá trị mặc định |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| Database | `auk_car_rental` |
| Username | `root` |
| Password | Rỗng (`""`) |

Các thông số trên áp dụng cho cấu hình XAMPP mặc định. Nếu máy tính sử dụng cấu hình MySQL khác, cần điều chỉnh lại cho phù hợp.

### 3.6. Chạy dự án

**Cách 1: Sử dụng Apache của XAMPP**

1. Đặt thư mục dự án vào thư mục `htdocs` của XAMPP.
2. Khởi động Apache và MySQL.
3. Truy cập đường dẫn:

   `http://localhost/CK_HeThongQuanLyThueXeOTO/`

**Cách 2: Sử dụng PHP Built-in Server**

Mở terminal tại thư mục chứa `index.php`, chạy:

```bash
php -S localhost:8000
```

Nếu sử dụng PHP của XAMPP trên Windows:

```powershell
C:\xampp\php\php.exe -S localhost:8000
```

Sau đó truy cập:

`http://localhost:8000`

---

## 4. Tài khoản kiểm thử

Sau khi import cơ sở dữ liệu, có thể sử dụng các tài khoản mẫu được cung cấp trong dữ liệu SQL để kiểm tra hệ thống.

| Vai trò | Tên đăng nhập |
|---|---|
| Khách hàng | `khach01` |
| Khách hàng | `khach02` |
| Nhân viên | `nv01` |
| Quản trị viên | `admin` |

**Lưu ý:**
- Mật khẩu phụ thuộc vào dữ liệu tài khoản trong file SQL.
- Nếu mật khẩu đã được thay đổi trong quá trình kiểm thử, cần sử dụng mật khẩu mới tương ứng.
- Không sử dụng tài khoản hoặc mật khẩu kiểm thử làm thông tin đăng nhập thực tế khi triển khai hệ thống.

---

## 5. Quy trình làm việc với GitHub

Dự án sử dụng Git và GitHub để quản lý mã nguồn và đồng bộ các thay đổi trong quá trình phát triển.

### 5.1. Cập nhật mã nguồn mới nhất

```bash
git pull origin main
```

### 5.2. Kiểm tra trạng thái thay đổi

```bash
git status
```

### 5.3. Thêm các file đã chỉnh sửa

```bash
git add .
```

### 5.4. Tạo commit

```bash
git commit -m "Mo ta thay doi"
```

Ví dụ:

```bash
git commit -m "Update membership features"
```

### 5.5. Đẩy mã nguồn lên GitHub

```bash
git push origin main
```

### Lưu ý khi làm việc nhóm

- Cập nhật mã nguồn mới nhất trước khi bắt đầu chỉnh sửa.
- Kiểm tra các thay đổi bằng `git status`.
- Đặt tên commit ngắn gọn, thể hiện đúng nội dung công việc.
- Không đưa mật khẩu, thông tin cá nhân hoặc thông tin cấu hình nhạy cảm lên GitHub.
- Trao đổi với các thành viên khi chỉnh sửa những file có liên quan đến cùng một chức năng.
- Kiểm tra và chạy thử chức năng trước khi commit, push.

---

## 6. Định hướng phát triển

Một số hướng có thể tiếp tục phát triển:
- Hoàn thiện chức năng thống kê và báo cáo hoạt động kinh doanh.
- Cải thiện giao diện trên thiết bị di động.
- Mở rộng chức năng AI hỗ trợ khách hàng.
- Tăng cường kiểm tra dữ liệu và bảo mật tài khoản.
- Hoàn thiện quy trình thanh toán và quản lý giao dịch.

---

## 7. Kết luận

AUK Car Rental được xây dựng nhằm hỗ trợ quản lý quy trình thuê xe ô tô thông qua hệ thống chức năng dành cho khách hàng, nhân viên và quản trị viên.

Việc sử dụng PHP theo mô hình MVC kết hợp với PDO và MySQL giúp mã nguồn được tổ chức rõ ràng, thuận tiện cho việc phát triển, bảo trì và mở rộng. Bên cạnh các nghiệp vụ quản lý thuê xe, hệ thống còn tích hợp chức năng hỗ trợ khách hàng bằng AI, góp phần nâng cao trải nghiệm sử dụng.

Dự án là sản phẩm thực hành áp dụng kiến thức về lập trình web, cơ sở dữ liệu và quản lý mã nguồn bằng Git/GitHub.
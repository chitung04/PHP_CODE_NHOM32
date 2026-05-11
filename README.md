# 🏥 DUO PHARMA - Hệ Thống Quản Lý Nhà Thuốc

Hệ thống quản lý nhà thuốc chuyên nghiệp với đầy đủ chức năng quản lý thuốc, bán hàng, thanh toán, tồn kho và báo cáo.

---

## 🖥️ Yêu cầu hệ thống

- **PHP**: 7.4 trở lên
- **MySQL**: 5.7 trở lên
- **Web Server**: Apache (XAMPP khuyến nghị)
- **Trình duyệt**: Chrome, Firefox, Edge (phiên bản mới nhất)

---

## 🚀 Cài đặt

### Bước 1: Chuẩn bị môi trường

1. Tải và cài đặt [XAMPP](https://www.apachefriends.org/)
2. Khởi động Apache và MySQL trong XAMPP Control Panel

### Bước 2: Cài đặt dự án

1. Copy thư mục dự án vào `C:\xampp\htdocs\`
2. Giữ nguyên tên thư mục `PHP_CODE_NHOM32`

### Bước 3: Tạo database

1. Mở phpMyAdmin: `http://localhost/phpmyadmin`
2. Tạo database mới tên `qlnt_db`
3. Import file `qlnt_db.sql` (file SQL đầy đủ)

### Bước 4: Cấu hình

File `.env` đã được cấu hình sẵn cho XAMPP:

```env
DB_HOST=localhost
DB_NAME=qlnt_db
DB_USER=root
DB_PASS=
```

### Bước 5: Truy cập hệ thống

Mở trình duyệt: `http://localhost/PHP_CODE_NHOM32`

### Bước 6: Đăng nhập

**Tài khoản mặc định:**
- Username: `admin`
- Password: `123456`

---

## ✨ Tính năng chính

### 📦 Quản lý thuốc
- Thêm/Sửa/Xóa thuốc
- Tìm kiếm và lọc thuốc
- Quản lý thông tin chi tiết (giá, đơn vị, nhóm thuốc)
- Theo dõi tồn kho

### 🏷️ Quản lý lô thuốc
- Thêm lô thuốc mới (có modal thêm thuốc nhanh)
- Import lô thuốc từ SQL
- Theo dõi hạn sử dụng
- Cảnh báo thuốc sắp hết hạn
- Quản lý số lượng tồn kho theo lô

### 💰 Bán hàng
- Tạo đơn hàng nhanh chóng
- Tìm kiếm thuốc theo tên
- Giỏ hàng với cập nhật số lượng
- Áp dụng chiết khấu
- Tính tiền thừa tự động

### 💳 Thanh toán
- **Tiền mặt**: Nhập số tiền, tính tiền thừa
- **Chuyển khoản**: 
  - QR Code VietQR tự động nhúng số tiền
  - Hiển thị thông tin ngân hàng
  - Xác nhận thanh toán thủ công

### 📊 Báo cáo
- Báo cáo doanh thu theo ngày/tháng/năm
- Báo cáo tồn kho
- Báo cáo thuốc sắp hết hạn
- Báo cáo thuốc sắp hết hàng
- Thống kê top bán chạy

### 🔔 Thông báo
- Thông báo thuốc sắp hết hạn (< 90 ngày)
- Thông báo thuốc sắp hết hàng (< 50 đơn vị)
- Thanh cuộn thông báo trên dashboard
- Chuông thông báo trên navbar

### 👥 Quản lý người dùng
- Phân quyền (Quản lý/Nhân viên)
- Quản lý tài khoản
- Audit log (theo dõi thay đổi)
- Đổi mật khẩu

### 🔒 Bảo mật
- Session management
- CSRF protection
- SQL injection prevention (PDO)
- XSS protection
- Password hashing (bcrypt)

---

## 🛠️ Công nghệ

| Công nghệ | Mục đích |
|-----------|----------|
| **PHP** | Backend logic, xử lý nghiệp vụ |
| **MySQL** | Lưu trữ dữ liệu |
| **JavaScript/AJAX** | Tương tác frontend không reload trang |
| **VietQR API** | Tạo QR Code thanh toán ngân hàng |
| **Bootstrap 5** | UI Framework responsive |
| **PDO** | Database abstraction, bảo mật |

---

## 📁 Cấu trúc dự án

```
PHP_CODE_NHOM32/
├── ajax/                    # AJAX API endpoints
│   ├── add_to_cart.php
│   ├── confirm_payment.php
│   ├── create_medicine.php
│   └── ...
├── assets/                  # Static files
│   ├── css/style.css       # CSS chính (glass morphism)
│   ├── js/main.js
│   ├── images/
│   └── qrcodes/
├── config/                  # Configuration
│   ├── config.php
│   └── database.php
├── controllers/             # MVC Controllers
│   ├── AuthController.php
│   ├── SalesController.php
│   ├── MedicineController.php
│   └── ...
├── helpers/                 # Helper functions
│   ├── env.php
│   ├── secure_session.php
│   ├── qrcode.php
│   └── ...
├── models/                  # MVC Models
│   ├── Database.php
│   ├── Medicine.php
│   ├── Batch.php
│   ├── Invoice.php
│   └── ...
├── views/                   # MVC Views
│   ├── layouts/
│   ├── medicines/
│   ├── batches/
│   ├── sales/
│   └── ...
├── logs/                    # Log files
├── uploads/                 # Upload files
│   └── backups/
├── .env                     # Environment config
├── .htaccess               # Apache config
├── index.php               # Entry point
├── login.php               # Login page
├── qlnt_db.sql             # Database SQL
└── README.md               # This file
```

---

## 📖 Hướng dẫn sử dụng

### 🛒 Bán hàng

1. Vào menu **Bán hàng**
2. Tìm thuốc bằng cách gõ tên
3. Click **Thêm vào giỏ**
4. Điều chỉnh số lượng nếu cần
5. Nhập chiết khấu (nếu có)
6. Click **Thanh toán**
7. Chọn hình thức:
   - **Tiền mặt**: Nhập số tiền khách đưa → Hoàn tất
   - **Chuyển khoản**: Khách quét QR → Click "Đã thanh toán"

### 💳 Thanh toán chuyển khoản

**Thông tin tài khoản:**
- Ngân hàng: **MB Bank**
- Số TK: **0398266899**
- Chủ TK: **DO CHI TUNG**

**Quy trình:**
1. Hệ thống hiển thị QR Code với số tiền đã nhúng
2. Khách hàng quét mã bằng app ngân hàng
3. Nhân viên kiểm tra app đã nhận tiền
4. Click **"Đã thanh toán"**
5. Hệ thống tự động lưu đơn hàng

### 📦 Quản lý lô thuốc

**Thêm lô mới:**
1. Vào **Quản lý lô thuốc** → **Thêm lô mới**
2. Nếu thuốc chưa có → Click **"Thêm thuốc mới"** trong modal
3. Chọn thuốc, nhập số lô, số lượng, giá nhập, hạn sử dụng
4. Click **Lưu**

**Import lô thuốc:**
1. Vào **Quản lý lô thuốc** → **Import SQL**
2. Upload file SQL
3. Click **Upload và Import**

---

## 🐛 Xử lý lỗi thường gặp

### Lỗi kết nối database
```
Fatal error: Undefined constant "DB_HOST"
```
**Giải pháp**: Kiểm tra file `.env` đã tồn tại

### Không thêm được vào giỏ hàng
**Giải pháp**: 
- Mở Console (F12) để xem lỗi
- Kiểm tra đã đăng nhập
- Kiểm tra thuốc còn tồn kho

### QR Code không hiển thị
**Giải pháp**: Kiểm tra kết nối internet (dùng VietQR API)

---

## 🎨 Giao diện

- **Glass Morphism Design**: Giao diện trong suốt hiện đại
- **Responsive**: Tương thích mọi thiết bị
- **Dark Background**: Nền tối với hiệu ứng gradient
- **Smooth Animations**: Chuyển động mượt mà

---

## 👥 Nhóm phát triển

**Nhóm 32 - Công Nghệ Mạng**

---

## 📄 License

MIT License - Tự do sử dụng cho mục đích học tập

---

## 🆘 Hỗ trợ

Nếu gặp vấn đề:
1. Kiểm tra file `logs/actions.log`
2. Mở Console (F12) để xem lỗi JavaScript
3. Kiểm tra phpMyAdmin xem database đã import đúng chưa

---

**Phiên bản**: 1.0.0  
**Cập nhật**: 2026-05-11  
**Trạng thái**: ✅ Production Ready

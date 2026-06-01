# 🏥 HỆ THỐNG QUẢN LÝ NHÀ THUỐC - DUOPHARMA

Hệ thống quản lý nhà thuốc toàn diện với đầy đủ tính năng hiện đại.

## ✨ TÍNH NĂNG CHÍNH

### 📦 Quản lý kho
- ✅ Quản lý thuốc với barcode/QR code
- ✅ Quản lý lô thuốc (FIFO)
- ✅ Cảnh báo hết hạn tự động
- ✅ Quét mã nhanh với ZXing
- ✅ Bộ lọc nâng cao (danh mục, đơn vị, tồn kho)

### 🛒 Bán hàng
- ✅ Giỏ hàng thông minh
- ✅ Quét mã barcode/QR để thêm sản phẩm
- ✅ Quản lý nhiều đơn hàng cùng lúc
- ✅ Tìm kiếm khách hàng nhanh
- ✅ Tính toán tự động (giảm giá, tổng tiền)

### 💳 Thanh toán
- ✅ Thanh toán tiền mặt
- ✅ Thanh toán chuyển khoản
- ✅ Tích hợp PayOS (QR Code)
- ✅ In hóa đơn PDF

### 👥 Quản lý
- ✅ Quản lý khách hàng
- ✅ Quản lý nhà cung cấp
- ✅ Quản lý người dùng (phân quyền)
- ✅ Audit logs (lịch sử thao tác)

### 📊 Báo cáo
- ✅ Thống kê doanh thu
- ✅ Báo cáo bán hàng
- ✅ Thuốc bán chạy
- ✅ Cảnh báo tồn kho

### 💬 Chat hỗ trợ
- ✅ Chat bot thông minh
- ✅ Lưu lịch sử trò chuyện
- ✅ Tra cứu thông tin nhanh

---

## 🛠️ CÔNG NGHỆ SỬ DỤNG

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Framework CSS:** Bootstrap 5
- **Icons:** Bootstrap Icons
- **Barcode Scanner:** ZXing Library
- **QR Code:** PHP QR Code
- **Payment:** PayOS API

---

## 📋 YÊU CẦU HỆ THỐNG

- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx
- GD Library (cho QR Code)
- cURL extension
- PDO extension

---

## 🚀 CÀI ĐẶT

### 1. Clone repository
```bash
git clone https://github.com/chitung04/PHP_CODE_NHOM28.git
cd PHP_CODE_NHOM28
```

### 2. Cấu hình database
```bash
# Tạo database
mysql -u root -p
CREATE DATABASE qlnt_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Import schema (nếu có file dump)
mysql -u root -p qlnt_db < database/schema.sql
```

### 3. Cấu hình môi trường
```bash
# Copy file .env.example thành .env
cp .env.example .env

# Sửa thông tin database trong .env
DB_HOST=localhost
DB_NAME=qlnt_db
DB_USER=root
DB_PASS=your_password
```

### 4. Chạy các file SQL cập nhật
```bash
# Chạy file SQL trong phpMyAdmin
# File: database/CHI_CHAY_CAI_NAY.sql
```

### 5. Cấu hình web server
```apache
# Apache .htaccess đã có sẵn
# Đảm bảo mod_rewrite được bật
```

### 6. Truy cập hệ thống
```
http://localhost/PHP_CODE_NHOM28
```

**Tài khoản mặc định:**
- Username: `admin`
- Password: `admin123`

---

## 📁 CẤU TRÚC THƯ MỤC

```
PHP_CODE_NHOM28/
├── ajax/                   # API endpoints
├── assets/                 # CSS, JS, Images
│   ├── css/
│   ├── js/
│   ├── images/
│   └── qrcodes/
├── config/                 # Cấu hình
├── controllers/            # Controllers
├── database/               # SQL files
├── helpers/                # Helper functions
├── models/                 # Models
├── views/                  # Views
│   ├── layouts/
│   ├── dashboard/
│   ├── medicines/
│   ├── sales/
│   └── ...
├── logs/                   # Log files
├── uploads/                # Uploaded files
├── .env                    # Environment config (không commit)
├── .gitignore
├── index.php               # Entry point
└── README.md
```

---

## 🔐 BẢO MẬT

- ✅ Prepared statements (SQL Injection)
- ✅ CSRF protection
- ✅ XSS prevention
- ✅ Session security
- ✅ Password hashing (bcrypt)
- ✅ Input validation
- ✅ Audit logging

---

## 📝 HƯỚNG DẪN SỬ DỤNG

### Quét mã sản phẩm
1. Vào trang **Bán hàng**
2. Click nút **"Quét mã"**
3. Cho phép truy cập camera
4. Quét barcode/QR code
5. Chọn số lượng → Thêm vào giỏ

### Tạo đơn hàng
1. Click **"Tạo đơn hàng"**
2. Tìm và chọn khách hàng
3. Thêm sản phẩm
4. Nhập giảm giá (nếu có)
5. Click **"Lưu đơn hàng"**

### Thanh toán
1. Mở **"Giỏ hàng"**
2. Click **"Thanh toán"**
3. Chọn phương thức thanh toán
4. Hoàn tất

---

## 🐛 BÁO LỖI

Nếu gặp lỗi, vui lòng tạo issue tại:
https://github.com/chitung04/PHP_CODE_NHOM28/issues

---

## 👥 NHÓM PHÁT TRIỂN

**Nhóm 28 - Đồ án PHP**

- Đỗ Chí Tùng
- [Thành viên khác]
- [Thành viên khác]

---

## 📄 LICENSE

MIT License - Xem file LICENSE để biết thêm chi tiết

---

## 🙏 CẢM ƠN

- Bootstrap Team
- ZXing Project
- PayOS Vietnam
- PHP Community

---

**⭐ Nếu thấy hữu ích, hãy cho dự án một star nhé!**

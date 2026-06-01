# 📋 HƯỚNG DẪN CẬP NHẬT DATABASE

## 🎯 Mục đích
Cập nhật database để hỗ trợ đầy đủ các tính năng:
- ✅ Giỏ hàng với thông tin khách hàng
- ✅ Quét mã barcode/QR code
- ✅ Chat history
- ✅ Quản lý khách hàng

---

## 📝 CÁCH 1: CHẠY FILE SQL TỔNG HỢP (KHUYẾN NGHỊ)

### Bước 1: Mở phpMyAdmin
1. Truy cập: `http://localhost/phpmyadmin`
2. Đăng nhập với tài khoản MySQL của bạn
3. Chọn database `qlnt_db` (hoặc tên database bạn đang dùng)

### Bước 2: Import file SQL
1. Click tab **"SQL"** ở trên cùng
2. Mở file: `database/FINAL_UPDATE_ALL.sql`
3. Copy toàn bộ nội dung
4. Paste vào ô SQL trong phpMyAdmin
5. Click nút **"Go"** hoặc **"Thực hiện"**

### Bước 3: Kiểm tra kết quả
Bạn sẽ thấy các thông báo:
- ✅ Bước 1: Đã thêm customer_id vào invoices
- ✅ Bước 2: Đã kiểm tra bảng chat_history
- ✅ Bước 3: Đã kiểm tra bảng customers
- ✅ Bước 4: Đã thêm cột barcode vào medicines
- ✅ Bước 5: Kiểm tra cấu trúc bảng invoices
- ✅ Bước 6: Thống kê dữ liệu
- 🎉 ĐÃ HOÀN TẤT TẤT CẢ CẬP NHẬT!

---

## 📝 CÁCH 2: CHẠY TỪNG FILE RIÊNG LẺ

Nếu muốn chạy từng file một, thực hiện theo thứ tự:

### 1. Thêm cột customer_id vào invoices
```sql
-- File: database/add_customer_to_invoices.sql
ALTER TABLE invoices 
ADD COLUMN IF NOT EXISTS customer_id INT NULL AFTER user_id;

ALTER TABLE invoices 
ADD CONSTRAINT fk_invoice_customer 
FOREIGN KEY (customer_id) REFERENCES customers(customer_id) 
ON DELETE SET NULL;
```

### 2. Tạo bảng chat_history
```sql
-- File: database/chat_history_table.sql
CREATE TABLE IF NOT EXISTS chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
```

### 3. Tạo bảng customers
```sql
-- File: database/customers_table.sql
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100) NULL,
    address TEXT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 4. Thêm cột barcode vào medicines
```sql
-- File: database/add_barcode_column.sql
ALTER TABLE medicines 
ADD COLUMN IF NOT EXISTS barcode VARCHAR(50) NULL UNIQUE AFTER medicine_name;

CREATE INDEX IF NOT EXISTS idx_barcode ON medicines(barcode);
```

---

## ✅ KIỂM TRA SAU KHI CẬP NHẬT

### 1. Kiểm tra cấu trúc bảng invoices
```sql
DESCRIBE invoices;
```
Phải có cột: `customer_id INT NULL`

### 2. Kiểm tra bảng customers
```sql
SELECT * FROM customers LIMIT 5;
```

### 3. Kiểm tra bảng chat_history
```sql
SELECT * FROM chat_history LIMIT 5;
```

### 4. Kiểm tra cột barcode
```sql
SELECT medicine_name, barcode FROM medicines WHERE barcode IS NOT NULL LIMIT 5;
```

---

## 🔧 XỬ LÝ LỖI

### Lỗi: "Table 'customers' doesn't exist"
**Giải pháp:** Chạy file `database/customers_table.sql` trước

### Lỗi: "Duplicate column name 'customer_id'"
**Giải pháp:** Cột đã tồn tại, bỏ qua lỗi này

### Lỗi: "Cannot add foreign key constraint"
**Giải pháp:** 
1. Kiểm tra bảng `customers` đã tồn tại chưa
2. Chạy lệnh:
```sql
ALTER TABLE invoices DROP FOREIGN KEY fk_invoice_customer;
ALTER TABLE invoices ADD CONSTRAINT fk_invoice_customer 
FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL;
```

### Lỗi: "Duplicate key name 'idx_barcode'"
**Giải pháp:** Index đã tồn tại, bỏ qua lỗi này

---

## 📊 THỐNG KÊ SAU KHI CẬP NHẬT

Chạy lệnh này để xem thống kê:
```sql
SELECT 
    'Tổng số hóa đơn' AS item, COUNT(*) AS count FROM invoices
UNION ALL
SELECT 'Hóa đơn chưa thanh toán', COUNT(*) FROM invoices WHERE payment_method IS NULL
UNION ALL
SELECT 'Tổng số khách hàng', COUNT(*) FROM customers
UNION ALL
SELECT 'Tổng số thuốc', COUNT(*) FROM medicines
UNION ALL
SELECT 'Thuốc có barcode', COUNT(*) FROM medicines WHERE barcode IS NOT NULL;
```

---

## 🎉 HOÀN TẤT!

Sau khi chạy xong, các tính năng sau sẽ hoạt động:
- ✅ Quét mã barcode/QR → Tự động tạo đơn hàng
- ✅ Giỏ hàng hiển thị đơn hàng hiện tại
- ✅ Thêm thông tin khách hàng vào đơn hàng
- ✅ Chat lưu lịch sử
- ✅ Quản lý khách hàng đầy đủ

---

## 📞 HỖ TRỢ

Nếu gặp lỗi, hãy:
1. Chụp màn hình lỗi
2. Copy toàn bộ thông báo lỗi
3. Gửi cho tôi để được hỗ trợ

**Chúc bạn thành công! 🚀**

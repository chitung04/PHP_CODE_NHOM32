-- Script sắp xếp lại ID khách hàng theo thứ tự
-- Chạy script này nếu ID bị lộn xộn

-- Bước 1: Tạo bảng tạm để lưu dữ liệu
CREATE TABLE IF NOT EXISTS customers_temp LIKE customers;

-- Bước 2: Copy dữ liệu sang bảng tạm (sắp xếp theo thời gian tạo)
INSERT INTO customers_temp (full_name, phone, email, address, date_of_birth, notes, created_at, updated_at, created_by, is_active)
SELECT full_name, phone, email, address, date_of_birth, notes, created_at, updated_at, created_by, is_active
FROM customers
ORDER BY created_at ASC, customer_id ASC;

-- Bước 3: Xóa dữ liệu cũ
TRUNCATE TABLE customers;

-- Bước 4: Reset AUTO_INCREMENT về 1
ALTER TABLE customers AUTO_INCREMENT = 1;

-- Bước 5: Copy dữ liệu từ bảng tạm về (ID sẽ tự động tăng từ 1)
INSERT INTO customers (full_name, phone, email, ahttp://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=qlnt_db&table=customersddress, date_of_birth, notes, created_at, updated_at, created_by, is_active)
SELECT full_name, phone, email, address, date_of_birth, notes, created_at, updated_at, created_by, is_active
FROM customers_temp
ORDER BY created_at ASC;

-- Bước 6: Xóa bảng tạm
DROP TABLE customers_temp;

-- Bước 7: Kiểm tra kết quả
SELECT customer_id, full_name, phone, created_at 
FROM customers 
ORDER BY customer_id ASC;

-- Hiển thị AUTO_INCREMENT hiện tại
SELECT AUTO_INCREMENT 
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'customers';

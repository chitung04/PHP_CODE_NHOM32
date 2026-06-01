-- =====================================================
-- FILE SQL ĐƠN GIẢN - CHẠY TỪNG LỆNH MỘT
-- =====================================================

-- ⚠️ BƯỚC 1: Chọn database
USE qlnt_db;

-- =====================================================
-- BƯỚC 2: Thêm cột customer_id vào invoices
-- =====================================================
-- Nếu báo lỗi "Duplicate column", bỏ qua và chạy tiếp
ALTER TABLE invoices ADD COLUMN customer_id INT NULL AFTER user_id;

-- =====================================================
-- BƯỚC 3: Thêm foreign key cho customer_id
-- =====================================================
-- Nếu báo lỗi "Duplicate key", bỏ qua và chạy tiếp
ALTER TABLE invoices 
ADD CONSTRAINT fk_invoice_customer 
FOREIGN KEY (customer_id) REFERENCES customers(customer_id) 
ON DELETE SET NULL;

-- =====================================================
-- BƯỚC 4: Tạo bảng chat_history
-- =====================================================
CREATE TABLE IF NOT EXISTS chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BƯỚC 5: Tạo bảng customers (nếu chưa có)
-- =====================================================
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100) NULL,
    address TEXT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_phone (phone),
    INDEX idx_name (full_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- BƯỚC 6: Thêm cột barcode vào medicines
-- =====================================================
-- Nếu báo lỗi "Duplicate column", bỏ qua và chạy tiếp
ALTER TABLE medicines ADD COLUMN barcode VARCHAR(50) NULL UNIQUE AFTER medicine_name;

-- =====================================================
-- BƯỚC 7: Thêm index cho barcode
-- =====================================================
-- Nếu báo lỗi "Duplicate key", bỏ qua và chạy tiếp
CREATE INDEX idx_barcode ON medicines(barcode);

-- =====================================================
-- HOÀN TẤT! Kiểm tra kết quả
-- =====================================================
SELECT '✅ ĐÃ HOÀN TẤT CẬP NHẬT!' AS status;

-- Kiểm tra cấu trúc bảng invoices
DESCRIBE invoices;

-- Thống kê dữ liệu
SELECT 'Tổng số hóa đơn' AS item, COUNT(*) AS count FROM invoices
UNION ALL
SELECT 'Hóa đơn chưa thanh toán', COUNT(*) FROM invoices WHERE payment_method IS NULL
UNION ALL
SELECT 'Tổng số khách hàng', COUNT(*) FROM customers
UNION ALL
SELECT 'Tổng số thuốc', COUNT(*) FROM medicines
UNION ALL
SELECT 'Thuốc có barcode', COUNT(*) FROM medicines WHERE barcode IS NOT NULL;

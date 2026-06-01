-- =====================================================
-- FILE SQL TỔNG HỢP - CHẠY TẤT CẢ CÁC CẬP NHẬT
-- Chạy file này trong phpMyAdmin để cập nhật database
-- =====================================================

-- ⚠️ QUAN TRỌNG: Chọn database qlnt_db trước khi chạy!
USE qlnt_db;

-- 1. THÊM CỘT customer_id VÀO BẢNG invoices (nếu chưa có)
-- =====================================================
ALTER TABLE invoices 
ADD COLUMN IF NOT EXISTS customer_id INT NULL AFTER user_id;

-- Thêm foreign key constraint (nếu chưa có)
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM information_schema.TABLE_CONSTRAINTS 
    WHERE CONSTRAINT_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'invoices' 
    AND CONSTRAINT_NAME = 'fk_invoice_customer'
);

SET @query = IF(@fk_exists = 0,
    'ALTER TABLE invoices ADD CONSTRAINT fk_invoice_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL',
    'SELECT "Foreign key already exists" AS message'
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT '✅ Bước 1: Đã thêm customer_id vào invoices' AS status;


-- 2. KIỂM TRA VÀ TẠO BẢNG chat_history (nếu chưa có)
-- =====================================================
CREATE TABLE IF NOT EXISTS chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SELECT '✅ Bước 2: Đã kiểm tra bảng chat_history' AS status;


-- 3. KIỂM TRA VÀ TẠO BẢNG customers (nếu chưa có)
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

SELECT '✅ Bước 3: Đã kiểm tra bảng customers' AS status;


-- 4. THÊM CỘT barcode VÀO BẢNG medicines (nếu chưa có)
-- =====================================================
ALTER TABLE medicines 
ADD COLUMN IF NOT EXISTS barcode VARCHAR(50) NULL UNIQUE AFTER medicine_name;

-- Thêm index cho barcode
CREATE INDEX IF NOT EXISTS idx_barcode ON medicines(barcode);

SELECT '✅ Bước 4: Đã thêm cột barcode vào medicines' AS status;


-- 5. KIỂM TRA CẤU TRÚC BẢNG invoices
-- =====================================================
SELECT '✅ Bước 5: Kiểm tra cấu trúc bảng invoices' AS status;

SELECT 
    COLUMN_NAME,
    COLUMN_TYPE,
    IS_NULLABLE,
    COLUMN_KEY,
    COLUMN_DEFAULT
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'invoices'
ORDER BY ORDINAL_POSITION;


-- 6. KIỂM TRA DỮ LIỆU
-- =====================================================
SELECT '✅ Bước 6: Thống kê dữ liệu' AS status;

SELECT 
    'Tổng số hóa đơn' AS item,
    COUNT(*) AS count
FROM invoices
UNION ALL
SELECT 
    'Hóa đơn chưa thanh toán' AS item,
    COUNT(*) AS count
FROM invoices
WHERE payment_method IS NULL
UNION ALL
SELECT 
    'Tổng số khách hàng' AS item,
    COUNT(*) AS count
FROM customers
UNION ALL
SELECT 
    'Tổng số thuốc' AS item,
    COUNT(*) AS count
FROM medicines
UNION ALL
SELECT 
    'Thuốc có barcode' AS item,
    COUNT(*) AS count
FROM medicines
WHERE barcode IS NOT NULL;


-- =====================================================
-- HOÀN TẤT!
-- =====================================================
SELECT '🎉 ĐÃ HOÀN TẤT TẤT CẢ CẬP NHẬT!' AS final_status;

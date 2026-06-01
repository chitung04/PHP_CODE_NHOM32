-- ═══════════════════════════════════════════════════════
-- 🎯 CHỈ CHẠY FILE NÀY THÔI - ĐƠN GIẢN NHẤT!
-- ═══════════════════════════════════════════════════════
-- Copy toàn bộ và paste vào phpMyAdmin → Click "Go"
-- ═══════════════════════════════════════════════════════

-- Chọn database
USE qlnt_db;

-- Thêm cột customer_id (nếu lỗi "Duplicate column" thì bỏ qua)
ALTER TABLE invoices ADD COLUMN customer_id INT NULL AFTER user_id;

-- Thêm foreign key (nếu lỗi "Duplicate key" thì bỏ qua)
ALTER TABLE invoices ADD CONSTRAINT fk_invoice_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL;

-- Tạo bảng chat_history
CREATE TABLE IF NOT EXISTS chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Tạo bảng customers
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

-- Thêm cột barcode (nếu lỗi "Duplicate column" thì bỏ qua)
ALTER TABLE medicines ADD COLUMN barcode VARCHAR(50) NULL UNIQUE AFTER medicine_name;

-- Thêm index (nếu lỗi "Duplicate key" thì bỏ qua)
CREATE INDEX idx_barcode ON medicines(barcode);

-- ═══════════════════════════════════════════════════════
-- ✅ XONG! Kiểm tra kết quả:
-- ═══════════════════════════════════════════════════════

SELECT '✅ HOÀN TẤT!' AS status;

-- Xem cấu trúc bảng invoices (phải có cột customer_id)
DESCRIBE invoices;

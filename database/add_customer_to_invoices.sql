-- Thêm cột customer_id vào bảng invoices
-- Chạy file này trong phpMyAdmin

-- Kiểm tra xem cột đã tồn tại chưa
SET @col_exists = 0;
SELECT COUNT(*) INTO @col_exists 
FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
  AND TABLE_NAME = 'invoices' 
  AND COLUMN_NAME = 'customer_id';

-- Thêm cột nếu chưa tồn tại
SET @query = IF(@col_exists = 0,
    'ALTER TABLE invoices ADD COLUMN customer_id INT NULL AFTER user_id, ADD CONSTRAINT fk_invoice_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL',
    'SELECT "Column customer_id already exists" AS message'
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Hiển thị kết quả
SELECT 
    CASE 
        WHEN @col_exists = 0 THEN '✅ Đã thêm cột customer_id vào bảng invoices'
        ELSE '⚠️ Cột customer_id đã tồn tại'
    END AS result;

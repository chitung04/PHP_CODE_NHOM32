-- Script đơn giản hơn: Chỉ reset AUTO_INCREMENT
-- Dùng khi muốn ID tiếp theo bắt đầu từ số đúng

-- Tìm ID lớn nhất hiện tại
SET @max_id = (SELECT IFNULL(MAX(customer_id), 0) FROM customers);

-- Reset AUTO_INCREMENT = max_id + 1
SET @sql = CONCAT('ALTER TABLE customers AUTO_INCREMENT = ', @max_id + 1);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Kiểm tra
SELECT 
    TABLE_NAME,
    AUTO_INCREMENT,
    CONCAT('ID tiếp theo sẽ là: ', AUTO_INCREMENT) as next_id
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'customers';

-- Hiển thị danh sách khách hàng theo thứ tự ID
SELECT customer_id, full_name, phone, created_at 
FROM customers 
ORDER BY customer_id ASC;

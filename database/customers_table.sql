-- Tạo bảng customers (Khách hàng)
-- Chạy script này để tạo bảng quản lý khách hàng

CREATE TABLE IF NOT EXISTS `customers` (
  `customer_id` INT PRIMARY KEY AUTO_INCREMENT COMMENT 'ID khách hàng',
  `full_name` VARCHAR(100) NOT NULL COMMENT 'Họ và tên',
  `phone` VARCHAR(20) NOT NULL UNIQUE COMMENT 'Số điện thoại (duy nhất)',
  `email` VARCHAR(100) DEFAULT NULL COMMENT 'Email',
  `address` TEXT DEFAULT NULL COMMENT 'Địa chỉ',
  `date_of_birth` DATE DEFAULT NULL COMMENT 'Ngày sinh',
  `notes` TEXT DEFAULT NULL COMMENT 'Ghi chú',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày tạo',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Ngày cập nhật',
  `created_by` INT DEFAULT NULL COMMENT 'Người tạo (user_id)',
  `is_active` TINYINT(1) DEFAULT 1 COMMENT 'Trạng thái hoạt động (1: active, 0: inactive)',
  
  -- Foreign key
  FOREIGN KEY (`created_by`) REFERENCES `users`(`user_id`) ON DELETE SET NULL,
  
  -- Indexes để tăng tốc tìm kiếm
  INDEX `idx_phone` (`phone`),
  INDEX `idx_full_name` (`full_name`),
  INDEX `idx_is_active` (`is_active`)
  
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng quản lý khách hàng';

-- Thêm cột customer_id vào bảng invoices (nếu chưa có)
-- Để liên kết hóa đơn với khách hàng
ALTER TABLE `invoices` 
ADD COLUMN IF NOT EXISTS `customer_id` INT DEFAULT NULL COMMENT 'ID khách hàng' AFTER `invoice_id`;

-- Thêm foreign key nếu chưa có
SET @fk_exists = (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS 
                  WHERE CONSTRAINT_SCHEMA = DATABASE() 
                  AND TABLE_NAME = 'invoices' 
                  AND CONSTRAINT_NAME = 'invoices_ibfk_customer');

SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE `invoices` ADD FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`) ON DELETE SET NULL',
    'SELECT "Foreign key already exists"');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Thêm index cho customer_id trong invoices nếu chưa có
ALTER TABLE `invoices` 
ADD INDEX IF NOT EXISTS `idx_customer_id` (`customer_id`);

-- Thêm dữ liệu mẫu (tùy chọn)
INSERT INTO `customers` (`full_name`, `phone`, `email`, `address`, `date_of_birth`, `notes`, `created_by`) VALUES
('Nguyễn Văn A', '0912345678', 'nguyenvana@email.com', '123 Đường ABC, Quận 1, TP.HCM', '1990-05-15', 'Khách hàng thân thiết', 1),
('Trần Thị B', '0987654321', 'tranthib@email.com', '456 Đường XYZ, Quận 2, TP.HCM', '1985-08-20', NULL, 1),
('Lê Văn C', '0901234567', NULL, '789 Đường DEF, Quận 3, TP.HCM', '1995-12-10', 'Khách hàng mới', 1);

-- Kiểm tra kết quả
SELECT * FROM `customers`;

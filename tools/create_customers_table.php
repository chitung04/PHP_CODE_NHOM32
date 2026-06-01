<?php
/**
 * Script tạo bảng customers trong database
 * Chạy file này một lần để tạo bảng
 */

require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Database.php';
require_once '../models/Customer.php';

try {
    echo "Đang tạo bảng customers...\n";
    
    $customerModel = new Customer();
    $result = $customerModel->createTable();
    
    if ($result) {
        echo "✓ Tạo bảng customers thành công!\n";
        echo "\nCấu trúc bảng:\n";
        echo "- customer_id (INT, PRIMARY KEY, AUTO_INCREMENT)\n";
        echo "- full_name (VARCHAR(100), NOT NULL)\n";
        echo "- phone (VARCHAR(20), NOT NULL, UNIQUE)\n";
        echo "- email (VARCHAR(100))\n";
        echo "- address (TEXT)\n";
        echo "- date_of_birth (DATE)\n";
        echo "- notes (TEXT)\n";
        echo "- created_at (TIMESTAMP)\n";
        echo "- updated_at (TIMESTAMP)\n";
        echo "- created_by (INT, FOREIGN KEY)\n";
        echo "- is_active (TINYINT(1))\n";
        echo "\nBạn có thể bắt đầu sử dụng chức năng quản lý khách hàng!\n";
    } else {
        echo "✗ Có lỗi khi tạo bảng customers\n";
    }
    
} catch (Exception $e) {
    echo "✗ Lỗi: " . $e->getMessage() . "\n";
}

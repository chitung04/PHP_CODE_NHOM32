<?php
/**
 * Tạo barcode tự động cho tất cả thuốc chưa có mã
 */

header('Content-Type: application/json');
session_start();

require_once '../config/database.php';
require_once '../models/Database.php';

try {
    // Kiểm tra quyền (chỉ admin mới được tạo barcode hàng loạt)
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo json_encode([
            'success' => false,
            'message' => 'Bạn không có quyền thực hiện thao tác này'
        ]);
        exit;
    }

    $db = Database::getInstance()->getConnection();

    // Tạo barcode cho tất cả thuốc chưa có mã
    // Format: 893 + medicine_id (10 số) = 13 số (chuẩn EAN-13)
    $stmt = $db->prepare("
        UPDATE medicines 
        SET barcode = CONCAT('893', LPAD(medicine_id, 10, '0'))
        WHERE barcode IS NULL OR barcode = ''
    ");

    $stmt->execute();
    $count = $stmt->rowCount();

    echo json_encode([
        'success' => true,
        'count' => $count,
        'message' => "Đã tạo barcode cho $count thuốc"
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

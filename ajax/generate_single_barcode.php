<?php
/**
 * Tạo barcode cho 1 thuốc
 */

header('Content-Type: application/json');
session_start();

require_once '../config/database.php';
require_once '../models/Database.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $medicineId = $input['medicine_id'] ?? 0;

    if (!$medicineId) {
        echo json_encode([
            'success' => false,
            'message' => 'ID thuốc không hợp lệ'
        ]);
        exit;
    }

    $db = Database::getInstance()->getConnection();

    // Tạo barcode: 893 + medicine_id (10 số)
    $barcode = '893' . str_pad($medicineId, 10, '0', STR_PAD_LEFT);

    // Cập nhật barcode
    $stmt = $db->prepare("UPDATE medicines SET barcode = ? WHERE medicine_id = ?");
    $stmt->execute([$barcode, $medicineId]);

    echo json_encode([
        'success' => true,
        'barcode' => $barcode,
        'message' => 'Đã tạo barcode thành công'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

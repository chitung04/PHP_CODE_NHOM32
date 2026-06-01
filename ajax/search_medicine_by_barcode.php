<?php
/**
 * Tìm thuốc theo mã barcode/QR code
 */

header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../models/Database.php';

try {
    // Lấy barcode từ request
    $input = json_decode(file_get_contents('php://input'), true);
    $barcode = $input['barcode'] ?? '';

    if (empty($barcode)) {
        echo json_encode([
            'success' => false,
            'message' => 'Mã barcode không được để trống'
        ]);
        exit;
    }

    // Kết nối database
    $db = Database::getInstance()->getConnection();

    // Tìm thuốc theo barcode
    $stmt = $db->prepare("
        SELECT 
            m.medicine_id,
            m.medicine_name,
            m.barcode,
            m.price,
            m.description,
            c.category_name,
            u.unit_name,
            COALESCE(SUM(b.quantity), 0) as total_stock
        FROM medicines m
        LEFT JOIN categories c ON m.category_id = c.category_id
        LEFT JOIN units u ON m.unit_id = u.unit_id
        LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
        WHERE m.barcode = ?
        GROUP BY m.medicine_id, m.medicine_name, m.barcode, m.price, m.description, c.category_name, u.unit_name
        LIMIT 1
    ");

    $stmt->execute([$barcode]);
    $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($medicine) {
        echo json_encode([
            'success' => true,
            'medicine' => $medicine
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Không tìm thấy thuốc với mã barcode này'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

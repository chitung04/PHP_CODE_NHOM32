<?php
/**
 * API thêm thuốc nhanh từ quét barcode (bao gồm cả lô nhập kho)
 */

// Bắt đầu output buffering để tránh lỗi JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../config/database.php';
require_once '../models/Medicine.php';
require_once '../models/Batch.php';

// Không dùng audit để tránh lỗi
// require_once '../helpers/audit.php';

try {
    // Kiểm tra đăng nhập
    if (!isset($_SESSION['user_id'])) {
        ob_clean(); // Xóa output buffer
        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Lấy dữ liệu từ request
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Thông tin thuốc
    $medicine_name = trim($input['medicine_name'] ?? '');
    $barcode = trim($input['barcode'] ?? '');
    $price = $input['price'] ?? 0;
    $category_id = $input['category_id'] ?? null;
    $unit_id = $input['unit_id'] ?? null;
    $description = trim($input['description'] ?? '');

    // Thông tin lô nhập kho
    $quantity = $input['quantity'] ?? 0;
    $batch_number = trim($input['batch_number'] ?? '');
    $expiry_date = $input['expiry_date'] ?? null;

    // Validate thuốc
    if (empty($medicine_name)) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Tên thuốc không được để trống'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (empty($price) || $price <= 0) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Giá bán phải lớn hơn 0'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Validate lô nhập kho
    if (empty($quantity) || $quantity <= 0) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Số lượng phải lớn hơn 0'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (empty($expiry_date)) {
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Hạn sử dụng không được để trống'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Bắt đầu transaction
    $db = Database::getInstance()->getConnection();
    $db->beginTransaction();

    try {
        // 1. Tạo thuốc mới
        $medicineModel = new Medicine();
        
        $medicineData = [
            'medicine_name' => $medicine_name,
            'barcode' => $barcode,
            'category_id' => $category_id ?: null,
            'unit_id' => $unit_id ?: null,
            'price' => $price,
            'description' => $description
        ];

        $medicine_id = $medicineModel->create($medicineData);

        if (!$medicine_id) {
            throw new Exception('Không thể tạo thuốc');
        }

        // 2. Tạo lô nhập kho
        $batchModel = new Batch();
        
        // Tạo số lô tự động nếu không nhập
        if (empty($batch_number)) {
            $batch_number = 'LOT' . date('Ymd') . '_' . $medicine_id;
        }

        $batchData = [
            'medicine_id' => $medicine_id,
            'batch_number' => $batch_number,
            'quantity' => $quantity,
            'import_date' => date('Y-m-d'), // Ngày nhập = hôm nay
            'expiry_date' => $expiry_date,
            'supplier_id' => null // Có thể thêm sau
        ];

        $batch_id = $batchModel->create($batchData);

        if (!$batch_id) {
            throw new Exception('Không thể tạo lô nhập kho');
        }

        // Commit transaction
        $db->commit();

        ob_clean(); // Xóa output buffer
        echo json_encode([
            'success' => true,
            'message' => 'Thêm thuốc và lô nhập kho thành công',
            'medicine_id' => $medicine_id,
            'batch_id' => $batch_id
        ], JSON_UNESCAPED_UNICODE);

    } catch (Exception $e) {
        // Rollback nếu có lỗi
        $db->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    ob_clean(); // Xóa output buffer
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

ob_end_flush(); // Kết thúc output buffering

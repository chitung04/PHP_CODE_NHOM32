<?php
/**
 * API thêm thuốc nhanh - Phiên bản đơn giản
 */

// Bắt đầu output buffering TRƯỚC KHI CÓ BẤT KỲ OUTPUT NÀO
ob_start();

// Tắt display errors nhưng vẫn log errors
ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/quick_add_medicine_errors.log');

// Set header
header('Content-Type: application/json; charset=utf-8');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Vui lòng đăng nhập'
    ], JSON_UNESCAPED_UNICODE));
}

// Lấy dữ liệu từ request
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$input) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Dữ liệu không hợp lệ'
    ], JSON_UNESCAPED_UNICODE));
}

// Lấy thông tin
$medicine_name = trim($input['medicine_name'] ?? '');
$barcode = trim($input['barcode'] ?? '');
$price = floatval($input['price'] ?? 0);
$category_id = !empty($input['category_id']) ? intval($input['category_id']) : null;
$unit_id = !empty($input['unit_id']) ? intval($input['unit_id']) : null;
$description = trim($input['description'] ?? '');
$quantity = intval($input['quantity'] ?? 0);
$batch_number = trim($input['batch_number'] ?? '');
$expiry_date = trim($input['expiry_date'] ?? '');

// Validate
if (empty($medicine_name)) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Tên thuốc không được để trống'
    ], JSON_UNESCAPED_UNICODE));
}

if ($price <= 0) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Giá bán phải lớn hơn 0'
    ], JSON_UNESCAPED_UNICODE));
}

if ($quantity <= 0) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Số lượng phải lớn hơn 0'
    ], JSON_UNESCAPED_UNICODE));
}

if (empty($expiry_date)) {
    ob_clean();
    die(json_encode([
        'success' => false,
        'message' => 'Hạn sử dụng không được để trống'
    ], JSON_UNESCAPED_UNICODE));
}

try {
    // Kết nối database
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../models/Database.php';
    $db = Database::getInstance()->getConnection();
    
    // Lấy pharmacy_id
    $pharmacy_id = $_SESSION['pharmacy_id'] ?? 1;
    
    // Bắt đầu transaction
    $db->beginTransaction();
    
    // 1. Tạo QR code
    $qr_code = 'MED_' . time() . '_' . rand(1000, 9999);
    
    // 2. Insert medicine
    $sql = "INSERT INTO medicines (medicine_name, barcode, category_id, unit_id, price, description, qr_code, pharmacy_id, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $medicine_name,
        $barcode,
        $category_id,
        $unit_id,
        $price,
        $description,
        $qr_code,
        $pharmacy_id
    ]);
    
    $medicine_id = $db->lastInsertId();
    
    if (!$medicine_id) {
        throw new Exception('Không thể tạo thuốc');
    }
    
    // 3. Tạo batch number nếu trống
    if (empty($batch_number)) {
        $batch_number = 'LOT' . date('Ymd') . '_' . $medicine_id;
    }
    
    // 4. Tạo QR code cho batch
    $batch_qr_code = 'BATCH_' . time() . '_' . rand(1000, 9999);
    
    // 5. Insert batch
    $sql = "INSERT INTO batches (medicine_id, batch_number, quantity, import_date, expiry_date, qr_code, pharmacy_id, status, created_at) 
            VALUES (?, ?, ?, CURDATE(), ?, ?, ?, 'active', NOW())";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $medicine_id,
        $batch_number,
        $quantity,
        $expiry_date,
        $batch_qr_code,
        $pharmacy_id
    ]);
    
    $batch_id = $db->lastInsertId();
    
    if (!$batch_id) {
        throw new Exception('Không thể tạo lô nhập kho');
    }
    
    // Commit
    $db->commit();
    
    // Trả về kết quả
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Thêm thuốc thành công',
        'medicine_id' => $medicine_id,
        'batch_id' => $batch_id
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Log lỗi chi tiết
    error_log("Quick Add Medicine Error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // Rollback nếu có lỗi
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // Log lỗi database
    error_log("Database Error in Quick Add Medicine: " . $e->getMessage());
    
    // Rollback nếu có lỗi
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi database: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

ob_end_flush();

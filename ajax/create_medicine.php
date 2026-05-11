<?php
// Bắt tất cả lỗi và trả về JSON
try {
    session_start();
    
    // Set header trước khi có bất kỳ output nào
    header('Content-Type: application/json; charset=utf-8');
    
    // Tắt hiển thị lỗi ra output
    ini_set('display_errors', 0);
    error_reporting(0);
    
    require_once '../config/database.php';
    require_once '../models/Medicine.php';
    require_once '../helpers/secure_session.php';
    
    // Kiểm tra quyền truy cập (chỉ manager mới được thêm thuốc)
    if (!isLoggedIn() || !isManager()) {
        echo json_encode([
            'success' => false,
            'message' => 'Bạn không có quyền thực hiện thao tác này'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Kiểm tra method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request method'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Lấy dữ liệu từ form
    $medicineName = trim($_POST['medicine_name'] ?? '');
    $categoryId = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $unitId = !empty($_POST['unit_id']) ? intval($_POST['unit_id']) : null;
    $price = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    // Validate
    if (empty($medicineName)) {
        echo json_encode([
            'success' => false,
            'message' => 'Tên thuốc không được để trống'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if ($price < 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Giá bán phải lớn hơn hoặc bằng 0'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Tạo thuốc mới
    $medicineModel = new Medicine();
    $data = [
        'medicine_name' => $medicineName,
        'category_id' => $categoryId,
        'unit_id' => $unitId,
        'price' => $price,
        'description' => $description
    ];
    
    $medicineId = $medicineModel->create($data);
    
    if ($medicineId) {
        // Ghi log audit (không bắt buộc)
        try {
            require_once '../helpers/audit.php';
            auditCreate('medicines', $medicineId, $data);
        } catch (Exception $auditError) {
            // Bỏ qua lỗi audit
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Thêm thuốc thành công',
            'medicine_id' => $medicineId,
            'medicine_name' => $medicineName
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Không thể tạo thuốc mới'
        ], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    // Bắt mọi lỗi và trả về JSON
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
} catch (Error $e) {
    // Bắt cả PHP Error
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi hệ thống: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>

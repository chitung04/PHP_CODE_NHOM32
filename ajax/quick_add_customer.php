<?php
/**
 * AJAX: Thêm nhanh khách hàng khi bán hàng
 */
session_start();
header('Content-Type: application/json');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Database.php';
require_once '../models/Customer.php';
require_once '../helpers/audit.php';

try {
    // Lấy dữ liệu từ POST
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // Validate
    if (empty($fullName)) {
        throw new Exception("Vui lòng nhập tên khách hàng");
    }
    
    if (empty($phone)) {
        throw new Exception("Vui lòng nhập số điện thoại");
    }
    
    // Validate số điện thoại
    if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        throw new Exception("Số điện thoại không hợp lệ (10-11 chữ số)");
    }
    
    $customerModel = new Customer();
    
    // Kiểm tra số điện thoại đã tồn tại chưa
    $existingCustomer = $customerModel->getByPhone($phone);
    
    if ($existingCustomer) {
        // Nếu đã tồn tại, trả về thông tin khách hàng cũ
        echo json_encode([
            'success' => true,
            'message' => 'Khách hàng đã tồn tại trong hệ thống',
            'customer' => [
                'customer_id' => $existingCustomer['customer_id'],
                'full_name' => $existingCustomer['full_name'],
                'phone' => $existingCustomer['phone']
            ],
            'is_existing' => true
        ]);
        exit;
    }
    
    // Tạo khách hàng mới
    $data = [
        'full_name' => $fullName,
        'phone' => $phone,
        'created_by' => $_SESSION['user_id']
    ];
    
    $customerId = $customerModel->create($data);
    
    if ($customerId) {
        // Ghi log
        auditCreate('customers', $customerId, [
            'full_name' => $fullName,
            'phone' => $phone,
            'source' => 'quick_add'
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Thêm khách hàng thành công',
            'customer' => [
                'customer_id' => $customerId,
                'full_name' => $fullName,
                'phone' => $phone
            ],
            'is_existing' => false
        ]);
    } else {
        throw new Exception("Không thể lưu thông tin khách hàng");
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

<?php
/**
 * AJAX: Tìm kiếm khách hàng theo số điện thoại hoặc tên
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

try {
    $keyword = trim($_POST['keyword'] ?? '');
    
    if (empty($keyword)) {
        echo json_encode(['success' => true, 'customers' => []]);
        exit;
    }
    
    $customerModel = new Customer();
    $customers = $customerModel->search($keyword);
    
    // Chỉ lấy thông tin cần thiết
    $result = array_map(function($customer) {
        return [
            'customer_id' => $customer['customer_id'],
            'full_name' => $customer['full_name'],
            'phone' => $customer['phone'],
            'email' => $customer['email'] ?? ''
        ];
    }, $customers);
    
    echo json_encode([
        'success' => true,
        'customers' => $result
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

<?php
/**
 * Xác nhận thanh toán chuyển khoản - Version mới hoàn toàn
 */

// Tắt mọi error display
ini_set('display_errors', '0');
error_reporting(0);

// Start session
session_start();

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Vui lòng đăng nhập lại'
    ]);
    exit;
}

// Lấy parameters
$invoiceId = isset($_POST['invoice_id']) ? intval($_POST['invoice_id']) : 0;
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

// Validate
if ($invoiceId <= 0 || $amount <= 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Thông tin không hợp lệ'
    ]);
    exit;
}

// Connect database
try {
    // Load config và env
    require_once __DIR__ . '/../helpers/env.php';
    loadEnv(__DIR__ . '/../.env');
    
    // Define DB constants
    if (!defined('DB_HOST')) {
        define('DB_HOST', env('DB_HOST', 'localhost'));
        define('DB_NAME', env('DB_NAME', 'qlnt_db'));
        define('DB_USER', env('DB_USER', 'root'));
        define('DB_PASS', env('DB_PASS', ''));
        define('DB_CHARSET', 'utf8mb4');
    }
    
    require_once __DIR__ . '/../models/Database.php';
    
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // Bắt đầu transaction
    $conn->beginTransaction();
    
    // Update invoice
    $sql = "UPDATE invoices 
            SET payment_method = 'bank_transfer', 
                amount_paid = :amount, 
                payment_status = 'completed',
                payment_time = NOW()
            WHERE invoice_id = :invoice_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':invoice_id', $invoiceId);
    $stmt->execute();
    
    // Insert transaction record
    $sql = "INSERT INTO payment_transactions 
            (invoice_id, transaction_id, amount, description, transaction_date, payment_method, created_at) 
            VALUES (:invoice_id, :transaction_id, :amount, :description, NOW(), 'bank_transfer_manual', NOW())";
    
    $transactionId = 'MANUAL_' . time();
    $description = 'Xac nhan chuyen khoan thu cong';
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':invoice_id', $invoiceId);
    $stmt->bindParam(':transaction_id', $transactionId);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Commit
    $conn->commit();
    
    // Success response
    echo json_encode([
        'success' => true,
        'message' => 'Đã xác nhận thanh toán thành công!',
        'invoice_id' => $invoiceId
    ]);
    
} catch (Exception $e) {
    // Rollback nếu có lỗi
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    
    // Error response
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

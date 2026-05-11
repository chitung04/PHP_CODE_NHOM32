<?php
/**
 * PayOS Webhook Handler
 * Nhận thông báo từ PayOS khi thanh toán thành công
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/payos_helper.php';
require_once __DIR__ . '/../models/Invoice.php';

// Chỉ chấp nhận POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Đọc dữ liệu webhook
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

// Log webhook để debug
error_log('PayOS Webhook received: ' . $rawData);

// Xác thực webhook signature
$signature = $_SERVER['HTTP_X_PAYOS_SIGNATURE'] ?? '';
if (!verifyPayOSWebhook($data, $signature)) {
    error_log('PayOS Webhook: Invalid signature');
    http_response_code(401);
    exit('Unauthorized');
}

try {
    $invoiceModel = new Invoice();
    
    // Lấy thông tin từ webhook
    $orderCode = $data['data']['orderCode'] ?? null;
    $status = $data['data']['status'] ?? '';
    $amount = $data['data']['amount'] ?? 0;
    $description = $data['data']['description'] ?? '';
    
    if (!$orderCode || $status !== 'PAID') {
        error_log('PayOS Webhook: Invalid data or not paid');
        http_response_code(200);
        exit('OK');
    }
    
    // Tìm invoice từ order_code trong database
    $conn = $invoiceModel->getConnection();
    $sql = "SELECT invoice_id, invoice_number, final_amount FROM invoices WHERE payos_order_code = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$orderCode]);
    $invoice = $stmt->fetch();
    
    if (!$invoice) {
        error_log("PayOS Webhook: Invoice not found for order code: $orderCode");
        http_response_code(200);
        exit('OK');
    }
    
    // Kiểm tra đơn hàng chưa thanh toán
    if ($invoice['payment_status'] === 'completed') {
        error_log("PayOS Webhook: Invoice already paid: " . $invoice['invoice_number']);
        http_response_code(200);
        exit('OK');
    }
    
    // Cập nhật trạng thái thanh toán
    $sql = "UPDATE invoices 
            SET payment_method = 'payos', 
                amount_paid = ?, 
                payment_status = 'completed',
                payment_time = NOW()
            WHERE invoice_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$amount, $invoice['invoice_id']]);
    
    // Lưu thông tin giao dịch
    $sql = "INSERT INTO payment_transactions 
            (invoice_id, transaction_id, amount, description, transaction_date, payment_method, created_at) 
            VALUES (?, ?, ?, ?, NOW(), 'payos', NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $invoice['invoice_id'],
        $orderCode,
        $amount,
        $description
    ]);
    
    error_log("PayOS Webhook: Payment completed for " . $invoice['invoice_number']);
    
    // Ghi log audit
    require_once __DIR__ . '/../helpers/audit.php';
    auditLog('AUTO_PAYMENT_COMPLETED', 'invoices', $invoice['invoice_id'], null, [
        'invoice_number' => $invoice['invoice_number'],
        'amount' => $amount,
        'order_code' => $orderCode,
        'payment_method' => 'payos'
    ]);
    
    // Trả về success
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Webhook processed']);
    
} catch (Exception $e) {
    error_log('PayOS Webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal Server Error']);
}

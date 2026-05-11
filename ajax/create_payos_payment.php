<?php
/**
 * Tạo payment link PayOS
 */

require_once '../config/config.php';
require_once '../helpers/payos_helper.php';
require_once '../models/Invoice.php';

header('Content-Type: application/json');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Lấy invoice_id từ request
$invoiceId = $_POST['invoice_id'] ?? 0;

if (!$invoiceId) {
    echo json_encode(['success' => false, 'message' => 'Invoice ID required']);
    exit;
}

try {
    $invoiceModel = new Invoice();
    $invoice = $invoiceModel->getById($invoiceId);
    
    if (!$invoice) {
        echo json_encode(['success' => false, 'message' => 'Invoice not found']);
        exit;
    }
    
    // Kiểm tra đã thanh toán chưa
    if ($invoice['payment_method'] !== null) {
        echo json_encode(['success' => false, 'message' => 'Invoice already paid']);
        exit;
    }
    
    // Tạo payment link qua PayOS
    $paymentInfo = createPayOSPaymentLink(
        $invoice['invoice_number'],
        $invoice['final_amount'],
        'Thanh toan don hang ' . $invoice['invoice_number']
    );
    
    if ($paymentInfo === false) {
        echo json_encode([
            'success' => false, 
            'message' => 'Không thể tạo link thanh toán. Vui lòng kiểm tra cấu hình PayOS.'
        ]);
        exit;
    }
    
    // Lưu order_code vào database
    $conn = $invoiceModel->getConnection();
    $sql = "UPDATE invoices SET payos_order_code = ? WHERE invoice_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$paymentInfo['order_code'], $invoiceId]);
    
    // Ghi log
    require_once '../helpers/audit.php';
    auditLog('CREATE_PAYOS_PAYMENT', 'invoices', $invoiceId, null, [
        'invoice_number' => $invoice['invoice_number'],
        'order_code' => $paymentInfo['order_code'],
        'amount' => $invoice['final_amount']
    ]);
    
    echo json_encode([
        'success' => true,
        'payment_url' => $paymentInfo['payment_url'],
        'qr_code' => $paymentInfo['qr_code'],
        'order_code' => $paymentInfo['order_code']
    ]);
    
} catch (Exception $e) {
    error_log('Create PayOS payment error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

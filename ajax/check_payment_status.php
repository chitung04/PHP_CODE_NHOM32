<?php
/**
 * AJAX endpoint để kiểm tra trạng thái thanh toán
 * Frontend sẽ gọi API này mỗi 3 giây để kiểm tra
 */

require_once '../config/config.php';
require_once '../helpers/casso_helper.php';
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
    
    // Kiểm tra xem đã thanh toán chưa
    if ($invoice['payment_method'] !== null && $invoice['payment_status'] === 'completed') {
        echo json_encode([
            'success' => true,
            'paid' => true,
            'message' => 'Thanh toán thành công!',
            'payment_method' => $invoice['payment_method'],
            'amount_paid' => $invoice['amount_paid'],
            'payment_time' => $invoice['payment_time']
        ]);
        exit;
    }
    
    // Nếu chưa thanh toán, kiểm tra với PayOS
    if (isPayOSConfigured() && !empty($invoice['payos_order_code'])) {
        require_once '../helpers/payos_helper.php';
        
        $paymentInfo = checkPayOSPaymentStatus($invoice['payos_order_code']);
        
        if ($paymentInfo !== false && $paymentInfo['status'] === 'PAID') {
            // Thanh toán thành công, cập nhật đơn hàng
            $conn = $invoiceModel->getConnection();
            $sql = "UPDATE invoices 
                    SET payment_method = 'payos', 
                        amount_paid = ?, 
                        payment_status = 'completed',
                        payment_time = NOW()
                    WHERE invoice_id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([$paymentInfo['amount'], $invoiceId]);
            
            // Ghi log
            require_once '../helpers/audit.php';
            auditLog('AUTO_PAYMENT_COMPLETED', 'invoices', $invoiceId, null, [
                'invoice_number' => $invoice['invoice_number'],
                'amount' => $paymentInfo['amount'],
                'order_code' => $invoice['payos_order_code'],
                'payment_method' => 'payos'
            ]);
            
            echo json_encode([
                'success' => true,
                'paid' => true,
                'message' => '✅ Đã nhận tiền! Thanh toán thành công!',
                'payment_method' => 'payos',
                'amount_paid' => $paymentInfo['amount']
            ]);
            exit;
        }
    }
    
    // Chưa thanh toán
    echo json_encode([
        'success' => true,
        'paid' => false,
        'message' => 'Đang chờ thanh toán...'
    ]);
    
} catch (Exception $e) {
    error_log('Check payment status error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi kiểm tra thanh toán: ' . $e->getMessage()
    ]);
}

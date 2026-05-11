<?php
/**
 * Casso Webhook Handler
 * Nhận thông báo từ Casso khi có giao dịch mới
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/casso_helper.php';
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
error_log('Casso Webhook received: ' . $rawData);

// Xác thực webhook signature
$signature = $_SERVER['HTTP_X_CASSO_SIGNATURE'] ?? '';
if (!verifyCassoWebhook($data, $signature)) {
    error_log('Casso Webhook: Invalid signature');
    http_response_code(401);
    exit('Unauthorized');
}

// Kiểm tra dữ liệu hợp lệ
if (!isset($data['data']) || !is_array($data['data'])) {
    error_log('Casso Webhook: Invalid data format');
    http_response_code(400);
    exit('Bad Request');
}

try {
    $invoiceModel = new Invoice();
    
    // Xử lý từng giao dịch
    foreach ($data['data'] as $transaction) {
        $description = $transaction['description'] ?? '';
        $amount = abs($transaction['amount']);
        
        // Tìm mã đơn hàng trong nội dung chuyển khoản
        // Format: INV_XXXXXXXXXX_XXXX
        if (preg_match('/INV_\d+_\d+/', $description, $matches)) {
            $invoiceNumber = $matches[0];
            
            // Tìm đơn hàng
            $invoice = $invoiceModel->getByInvoiceNumber($invoiceNumber);
            
            if (!$invoice) {
                error_log("Casso Webhook: Invoice not found: $invoiceNumber");
                continue;
            }
            
            // Kiểm tra đơn hàng chưa thanh toán
            if ($invoice['payment_method'] !== null) {
                error_log("Casso Webhook: Invoice already paid: $invoiceNumber");
                continue;
            }
            
            // Kiểm tra số tiền khớp (cho phép sai lệch 1000đ)
            $expectedAmount = $invoice['final_amount'];
            if (abs($amount - $expectedAmount) > 1000) {
                error_log("Casso Webhook: Amount mismatch for $invoiceNumber. Expected: $expectedAmount, Got: $amount");
                continue;
            }
            
            // Lưu thông tin giao dịch
            $transactionData = [
                'transaction_id' => $transaction['id'],
                'amount' => $amount,
                'description' => $description,
                'when' => $transaction['when'],
                'bank_sub_acc_id' => $transaction['bank_sub_acc_id']
            ];
            
            savePaymentTransaction($invoice['invoice_id'], $transactionData);
            
            // Cập nhật trạng thái đơn hàng
            $conn = $invoiceModel->getConnection();
            $sql = "UPDATE invoices 
                    SET payment_method = 'bank_transfer', 
                        amount_paid = ?, 
                        payment_status = 'completed',
                        payment_time = NOW()
                    WHERE invoice_id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([$amount, $invoice['invoice_id']]);
            
            error_log("Casso Webhook: Payment completed for $invoiceNumber");
            
            // Ghi log audit
            require_once __DIR__ . '/../helpers/audit.php';
            auditLog('AUTO_PAYMENT_COMPLETED', 'invoices', $invoice['invoice_id'], null, [
                'invoice_number' => $invoiceNumber,
                'amount' => $amount,
                'transaction_id' => $transaction['id'],
                'payment_method' => 'bank_transfer_auto'
            ]);
        }
    }
    
    // Trả về success
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Webhook processed']);
    
} catch (Exception $e) {
    error_log('Casso Webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal Server Error']);
}

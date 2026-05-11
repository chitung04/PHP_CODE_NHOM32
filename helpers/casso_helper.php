<?php
/**
 * Casso Payment Helper Functions
 * Xử lý thanh toán tự động qua Casso API
 */

require_once __DIR__ . '/../config/casso.php';

/**
 * Tạo QR Code VietQR cho MB Bank
 * 
 * @param string $invoiceNumber Mã đơn hàng
 * @param float $amount Số tiền
 * @return string URL QR Code
 */
function generateVietQRCode($invoiceNumber, $amount) {
    $bankCode = BANK_CODE;
    $accountNumber = BANK_ACCOUNT_NUMBER;
    $accountName = BANK_ACCOUNT_NAME;
    
    // Nội dung chuyển khoản = Mã đơn hàng (để đối soát)
    $description = $invoiceNumber;
    
    // Tạo URL VietQR theo chuẩn
    // Format: https://img.vietqr.io/image/{BANK_CODE}-{ACCOUNT_NUMBER}-{TEMPLATE}.png?amount={AMOUNT}&addInfo={DESCRIPTION}&accountName={ACCOUNT_NAME}
    $qrUrl = sprintf(
        'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
        $bankCode,
        $accountNumber,
        (int)$amount,
        urlencode($description),
        urlencode($accountName)
    );
    
    return $qrUrl;
}

/**
 * Gọi Casso API để lấy danh sách giao dịch
 * 
 * @param int $fromDate Timestamp bắt đầu
 * @param int $toDate Timestamp kết thúc
 * @return array|false Danh sách giao dịch hoặc false nếu lỗi
 */
function getCassoTransactions($fromDate = null, $toDate = null) {
    if (!isCassoConfigured()) {
        error_log('Casso chưa được cấu hình');
        return false;
    }
    
    $apiKey = CASSO_API_KEY;
    $apiUrl = CASSO_API_URL . '/transactions';
    
    // Mặc định lấy giao dịch 1 giờ gần nhất
    if ($fromDate === null) {
        $fromDate = time() - 3600;
    }
    if ($toDate === null) {
        $toDate = time();
    }
    
    $params = [
        'fromDate' => date('Y-m-d', $fromDate),
        'toDate' => date('Y-m-d', $toDate),
        'sort' => 'DESC'
    ];
    
    $url = $apiUrl . '?' . http_build_query($params);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Apikey ' . $apiKey,
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        error_log('Casso API error: HTTP ' . $httpCode . ' - ' . $response);
        return false;
    }
    
    $data = json_decode($response, true);
    
    if (!isset($data['data']['records'])) {
        error_log('Casso API response invalid: ' . $response);
        return false;
    }
    
    return $data['data']['records'];
}

/**
 * Kiểm tra giao dịch có khớp với đơn hàng không
 * 
 * @param string $invoiceNumber Mã đơn hàng
 * @param float $amount Số tiền cần thanh toán
 * @param int $createdTime Thời gian tạo đơn hàng (timestamp)
 * @return array|false Thông tin giao dịch nếu tìm thấy, false nếu không
 */
function checkPaymentStatus($invoiceNumber, $amount, $createdTime) {
    // Lấy giao dịch từ thời điểm tạo đơn đến hiện tại
    $transactions = getCassoTransactions($createdTime - 60, time());
    
    if ($transactions === false) {
        return false;
    }
    
    // Tìm giao dịch khớp
    foreach ($transactions as $transaction) {
        // Kiểm tra nội dung chuyển khoản có chứa mã đơn hàng
        $description = $transaction['description'] ?? '';
        
        // Kiểm tra số tiền khớp (cho phép sai lệch 1000đ)
        $transAmount = abs($transaction['amount']);
        $amountMatch = abs($transAmount - $amount) <= 1000;
        
        // Kiểm tra nội dung có chứa mã đơn hàng
        $descriptionMatch = stripos($description, $invoiceNumber) !== false;
        
        if ($amountMatch && $descriptionMatch) {
            return [
                'transaction_id' => $transaction['id'],
                'amount' => $transAmount,
                'description' => $description,
                'when' => $transaction['when'],
                'bank_sub_acc_id' => $transaction['bank_sub_acc_id']
            ];
        }
    }
    
    return false;
}

/**
 * Lưu thông tin thanh toán vào database
 * 
 * @param int $invoiceId ID đơn hàng
 * @param array $transactionData Thông tin giao dịch từ Casso
 * @return bool
 */
function savePaymentTransaction($invoiceId, $transactionData) {
    try {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/Database.php';
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        // Kiểm tra xem giao dịch đã được lưu chưa
        $sql = "SELECT id FROM payment_transactions WHERE transaction_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$transactionData['transaction_id']]);
        
        if ($stmt->fetch()) {
            // Giao dịch đã tồn tại
            return true;
        }
        
        // Lưu giao dịch mới
        $sql = "INSERT INTO payment_transactions 
                (invoice_id, transaction_id, amount, description, transaction_date, bank_sub_acc_id, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            $invoiceId,
            $transactionData['transaction_id'],
            $transactionData['amount'],
            $transactionData['description'],
            $transactionData['when'],
            $transactionData['bank_sub_acc_id']
        ]);
        
    } catch (Exception $e) {
        error_log('Error saving payment transaction: ' . $e->getMessage());
        return false;
    }
}

/**
 * Xác thực webhook từ Casso
 * 
 * @param array $data Dữ liệu webhook
 * @param string $signature Chữ ký từ header
 * @return bool
 */
function verifyCassoWebhook($data, $signature) {
    $secret = CASSO_WEBHOOK_SECRET;
    
    if (empty($secret)) {
        return false;
    }
    
    // Tính toán signature
    $dataString = json_encode($data);
    $expectedSignature = hash_hmac('sha256', $dataString, $secret);
    
    return hash_equals($expectedSignature, $signature);
}

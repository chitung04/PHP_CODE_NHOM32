<?php
/**
 * PayOS Payment Helper Functions
 * Xử lý thanh toán tự động qua PayOS API
 */

require_once __DIR__ . '/../config/casso.php';

/**
 * Tạo link thanh toán PayOS
 * 
 * @param string $invoiceNumber Mã đơn hàng
 * @param float $amount Số tiền
 * @param string $description Mô tả
 * @return array|false Thông tin payment link hoặc false nếu lỗi
 */
function createPayOSPaymentLink($invoiceNumber, $amount, $description = '') {
    if (!isPayOSConfigured()) {
        error_log('PayOS chưa được cấu hình');
        return false;
    }
    
    $config = getPayOSConfig();
    
    // Tạo order code (unique) - dùng timestamp
    $orderCode = (int)(microtime(true) * 1000);
    
    // Dữ liệu thanh toán
    $data = [
        'orderCode' => $orderCode,
        'amount' => (int)$amount,
        'description' => $description ?: $invoiceNumber,
        'cancelUrl' => getBaseUrl() . '/index.php?page=sales&action=payment_cancelled&invoice=' . urlencode($invoiceNumber),
        'returnUrl' => getBaseUrl() . '/index.php?page=sales&action=payment_success&invoice=' . urlencode($invoiceNumber)
    ];
    
    // Tạo signature
    $signature = createPayOSSignature($data, $config['checksum_key']);
    $data['signature'] = $signature;
    
    // Gọi API
    $url = $config['api_url'] . '/v2/payment-requests';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'x-client-id: ' . $config['client_id'],
        'x-api-key: ' . $config['api_key'],
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    // Log để debug
    error_log('PayOS API Request: ' . json_encode($data));
    error_log('PayOS API Response: HTTP ' . $httpCode . ' - ' . $response);
    
    if ($httpCode !== 200) {
        error_log('PayOS API error: HTTP ' . $httpCode . ' - ' . $response);
        if ($curlError) {
            error_log('CURL Error: ' . $curlError);
        }
        return false;
    }
    
    $result = json_decode($response, true);
    
    if (!isset($result['data'])) {
        error_log('PayOS API response invalid: ' . $response);
        return false;
    }
    
    return [
        'order_code' => $orderCode,
        'payment_url' => $result['data']['checkoutUrl'],
        'qr_code' => $result['data']['qrCode'] ?? null
    ];
}

/**
 * Tạo chữ ký PayOS
 */
function createPayOSSignature($data, $checksumKey) {
    $sortedData = $data;
    ksort($sortedData);
    
    $dataStr = '';
    foreach ($sortedData as $key => $value) {
        if ($key !== 'signature') {
            $dataStr .= $key . '=' . $value . '&';
        }
    }
    $dataStr = rtrim($dataStr, '&');
    
    return hash_hmac('sha256', $dataStr, $checksumKey);
}

/**
 * Kiểm tra trạng thái thanh toán PayOS
 */
function checkPayOSPaymentStatus($orderCode) {
    if (!isPayOSConfigured()) {
        return false;
    }
    
    $config = getPayOSConfig();
    $url = $config['api_url'] . '/v2/payment-requests/' . $orderCode;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'x-client-id: ' . $config['client_id'],
        'x-api-key: ' . $config['api_key']
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return false;
    }
    
    $result = json_decode($response, true);
    
    if (!isset($result['data'])) {
        return false;
    }
    
    return $result['data'];
}

/**
 * Xác thực webhook PayOS
 */
function verifyPayOSWebhook($data, $signature) {
    $config = getPayOSConfig();
    $expectedSignature = createPayOSSignature($data, $config['checksum_key']);
    
    return hash_equals($expectedSignature, $signature);
}

/**
 * Lấy base URL
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    
    return $protocol . '://' . $host . $scriptName;
}

/**
 * Tạo QR Code VietQR cho MB Bank (fallback nếu PayOS không có QR)
 */
function generateVietQRCode($invoiceNumber, $amount) {
    $bankCode = BANK_CODE;
    $accountNumber = BANK_ACCOUNT_NUMBER;
    $accountName = BANK_ACCOUNT_NAME;
    $description = $invoiceNumber;
    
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

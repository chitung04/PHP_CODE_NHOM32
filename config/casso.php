<?php
/**
 * PayOS Payment Gateway Configuration
 * Tích hợp thanh toán tự động qua PayOS.vn
 */

// PayOS API Configuration
define('PAYOS_CLIENT_ID', 'c45c1cf8-7286-45b1-adf3-c2a9fe7ea9cf');
define('PAYOS_API_KEY', 'b8bda9b6-d958-4484-9929-fa83b068e878');
define('PAYOS_CHECKSUM_KEY', 'b400367a9e85428bc3c042dc12cb372d181f775d');
define('PAYOS_API_URL', 'https://api-merchant.payos.vn');

// MB Bank Account Information (for display)
define('BANK_ACCOUNT_NUMBER', '0398266899');
define('BANK_ACCOUNT_NAME', 'DO CHI TUNG');
define('BANK_NAME', 'MB Bank');
define('BANK_CODE', 'MB');

// Payment Settings
define('PAYMENT_TIMEOUT', 600); // 10 phút timeout cho thanh toán
define('PAYMENT_CHECK_INTERVAL', 3000); // Kiểm tra mỗi 3 giây

/**
 * Lấy thông tin cấu hình PayOS
 */
function getPayOSConfig() {
    return [
        'client_id' => PAYOS_CLIENT_ID,
        'api_key' => PAYOS_API_KEY,
        'checksum_key' => PAYOS_CHECKSUM_KEY,
        'api_url' => PAYOS_API_URL,
        'bank_account' => BANK_ACCOUNT_NUMBER,
        'bank_name' => BANK_ACCOUNT_NAME,
        'bank_code' => BANK_CODE,
        'timeout' => PAYMENT_TIMEOUT,
        'check_interval' => PAYMENT_CHECK_INTERVAL
    ];
}

/**
 * Kiểm tra cấu hình PayOS đã đầy đủ chưa
 */
function isPayOSConfigured() {
    return !empty(PAYOS_CLIENT_ID) && !empty(PAYOS_API_KEY) && !empty(PAYOS_CHECKSUM_KEY);
}

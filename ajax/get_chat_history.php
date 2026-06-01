<?php
/**
 * Lấy lịch sử chat của user
 */

// Tắt hiển thị lỗi
ini_set('display_errors', 0);
error_reporting(0);

// Bắt đầu output buffering
ob_start();

// Load dependencies
$basePath = dirname(__DIR__);
try {
    require_once $basePath . '/config/config.php';
    require_once $basePath . '/config/database.php';
    require_once $basePath . '/models/Database.php';
    require_once $basePath . '/helpers/secure_session.php';
} catch (Exception $e) {
    ob_end_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi tải hệ thống']);
    exit;
}

// Xóa output buffer
ob_end_clean();

// Set content type
header('Content-Type: application/json');

// Chỉ chấp nhận GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Kiểm tra đăng nhập
try {
    $secureSession = SecureSession::getInstance();
    if (!$secureSession->isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
        exit;
    }
    
    $currentUser = $secureSession->getCurrentUser();
    if (!$currentUser) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi session']);
    exit;
}

try {
    // Kết nối database
    $db = Database::getInstance()->getConnection();
    
    // Lấy số lượng tin nhắn (mặc định 20)
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;
    $limit = min($limit, 100); // Tối đa 100
    
    // Lấy lịch sử chat
    $stmt = $db->prepare("
        SELECT chat_id, message, response, created_at
        FROM chat_history
        WHERE user_id = ?
        ORDER BY created_at DESC
        LIMIT ?
    ");
    $stmt->execute([$currentUser['user_id'], $limit]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Đảo ngược để hiển thị từ cũ đến mới
    $history = array_reverse($history);
    
    echo json_encode([
        'success' => true,
        'history' => $history,
        'count' => count($history)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

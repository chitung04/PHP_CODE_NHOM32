<?php
/**
 * Quản lý cuộc trò chuyện AI
 * - Tạo cuộc trò chuyện mới
 * - Lấy danh sách cuộc trò chuyện
 * - Lấy lịch sử một cuộc trò chuyện
 * - Xóa cuộc trò chuyện
 */

ini_set('display_errors', 0);
error_reporting(0);
ob_start();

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

ob_end_clean();
header('Content-Type: application/json');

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

$db = Database::getInstance()->getConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            // Lấy danh sách cuộc trò chuyện
            $stmt = $db->prepare("
                SELECT 
                    cc.conversation_id,
                    cc.title,
                    cc.created_at,
                    cc.updated_at,
                    cc.is_active,
                    COUNT(ch.chat_id) as message_count,
                    (SELECT message FROM chat_history 
                     WHERE conversation_id = cc.conversation_id 
                     ORDER BY created_at DESC LIMIT 1) as last_message
                FROM chat_conversations cc
                LEFT JOIN chat_history ch ON cc.conversation_id = ch.conversation_id
                WHERE cc.user_id = ?
                GROUP BY cc.conversation_id
                ORDER BY cc.updated_at DESC
                LIMIT 50
            ");
            $stmt->execute([$currentUser['user_id']]);
            $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'conversations' => $conversations
            ]);
            break;
            
        case 'create':
            // Tạo cuộc trò chuyện mới
            $title = $_POST['title'] ?? 'Cuộc trò chuyện mới';
            
            $stmt = $db->prepare("
                INSERT INTO chat_conversations (user_id, title, created_at, updated_at)
                VALUES (?, ?, NOW(), NOW())
            ");
            $stmt->execute([$currentUser['user_id'], $title]);
            $conversationId = $db->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'conversation_id' => $conversationId,
                'message' => 'Đã tạo cuộc trò chuyện mới'
            ]);
            break;
            
        case 'get':
            // Lấy lịch sử một cuộc trò chuyện
            $conversationId = $_GET['conversation_id'] ?? 0;
            
            // Kiểm tra quyền truy cập
            $stmt = $db->prepare("
                SELECT conversation_id FROM chat_conversations 
                WHERE conversation_id = ? AND user_id = ?
            ");
            $stmt->execute([$conversationId, $currentUser['user_id']]);
            
            if (!$stmt->fetch()) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
                exit;
            }
            
            // Lấy lịch sử chat
            $stmt = $db->prepare("
                SELECT chat_id, message, response, created_at
                FROM chat_history
                WHERE conversation_id = ?
                ORDER BY created_at ASC
            ");
            $stmt->execute([$conversationId]);
            $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'history' => $history
            ]);
            break;
            
        case 'delete':
            // Xóa cuộc trò chuyện
            $conversationId = $_POST['conversation_id'] ?? 0;
            
            // Kiểm tra quyền
            $stmt = $db->prepare("
                SELECT conversation_id FROM chat_conversations 
                WHERE conversation_id = ? AND user_id = ?
            ");
            $stmt->execute([$conversationId, $currentUser['user_id']]);
            
            if (!$stmt->fetch()) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Không có quyền xóa']);
                exit;
            }
            
            // Xóa cuộc trò chuyện (cascade sẽ xóa chat_history)
            $stmt = $db->prepare("DELETE FROM chat_conversations WHERE conversation_id = ?");
            $stmt->execute([$conversationId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Đã xóa cuộc trò chuyện'
            ]);
            break;
            
        case 'get_active':
            // Lấy cuộc trò chuyện đang active
            $stmt = $db->prepare("
                SELECT conversation_id, title
                FROM chat_conversations
                WHERE user_id = ? AND is_active = TRUE
                ORDER BY updated_at DESC
                LIMIT 1
            ");
            $stmt->execute([$currentUser['user_id']]);
            $active = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Nếu không có -> tạo mới
            if (!$active) {
                $stmt = $db->prepare("
                    INSERT INTO chat_conversations (user_id, title, is_active)
                    VALUES (?, 'Cuộc trò chuyện mới', TRUE)
                ");
                $stmt->execute([$currentUser['user_id']]);
                $conversationId = $db->lastInsertId();
                
                $active = [
                    'conversation_id' => $conversationId,
                    'title' => 'Cuộc trò chuyện mới'
                ];
            }
            
            echo json_encode([
                'success' => true,
                'conversation' => $active
            ]);
            break;
            
        case 'set_active':
            // Đặt cuộc trò chuyện làm active
            $conversationId = $_POST['conversation_id'] ?? 0;
            
            // Bỏ active tất cả
            $stmt = $db->prepare("UPDATE chat_conversations SET is_active = FALSE WHERE user_id = ?");
            $stmt->execute([$currentUser['user_id']]);
            
            // Set active cho conversation này
            $stmt = $db->prepare("
                UPDATE chat_conversations 
                SET is_active = TRUE 
                WHERE conversation_id = ? AND user_id = ?
            ");
            $stmt->execute([$conversationId, $currentUser['user_id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Đã chuyển cuộc trò chuyện'
            ]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ]);
}

<?php
/**
 * DuoPharma Chat Backend
 * Xử lý tin nhắn từ người dùng và trả về câu trả lời
 */

// Tắt hiển thị lỗi ra output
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
    require_once $basePath . '/helpers/env.php';
} catch (Exception $e) {
    ob_end_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'response' => 'Lỗi tải hệ thống: ' . $e->getMessage()]);
    exit;
}

// Xóa output buffer
ob_end_clean();

// Set content type
header('Content-Type: application/json');

// Chỉ chấp nhận POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'response' => 'Method not allowed']);
    exit;
}

// Kiểm tra đăng nhập
try {
    $secureSession = SecureSession::getInstance();
    if (!$secureSession->isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'response' => 'Vui lòng đăng nhập để sử dụng AI']);
        exit;
    }
    
    $currentUser = $secureSession->getCurrentUser();
    if (!$currentUser) {
        http_response_code(401);
        echo json_encode(['success' => false, 'response' => 'Không tìm thấy thông tin người dùng']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'response' => 'Lỗi session: ' . $e->getMessage()]);
    exit;
}

// Lấy tin nhắn từ user
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['success' => false, 'response' => 'Tin nhắn không được để trống']);
    exit;
}

// Giới hạn độ dài tin nhắn
if (strlen($userMessage) > 1000) {
    echo json_encode(['success' => false, 'response' => 'Tin nhắn quá dài (tối đa 1000 ký tự)']);
    exit;
}

try {
    // Kết nối database
    $db = Database::getInstance()->getConnection();
    
    // Tạm thời không dùng conversation (sẽ thêm sau)
    $conversationId = null;
    
    // Xử lý tin nhắn với AI
    $response = processMessageWithAI($userMessage, $db, $currentUser);
    
    // Lưu lịch sử chat (không cần conversation_id)
    try {
        $stmt = $db->prepare("
            INSERT INTO chat_history (user_id, message, response, created_at) 
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$currentUser['user_id'], $userMessage, strip_tags($response)]);
    } catch (Exception $e) {
        error_log("Failed to save chat history: " . $e->getMessage());
    }
    
    echo json_encode([
        'success' => true,
        'response' => $response
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'response' => 'Lỗi xử lý: ' . $e->getMessage()
    ]);
}

/**
 * Xử lý tin nhắn với AI thực sự (Claude hoặc Gemini)
 */
function processMessageWithAI($message, $db, $user) {
    // Ưu tiên Claude API
    $claudeKey = $_ENV['CLAUDE_API_KEY'] ?? getenv('CLAUDE_API_KEY') ?? '';
    if ($claudeKey && !empty(trim($claudeKey)) && $claudeKey !== 'your_api_key_here') {
        return processWithClaudeAI($message, $db, $user, $claudeKey);
    }
    
    // Fallback: Gemini API
    $geminiKey = $_ENV['GEMINI_API_KEY'] ?? getenv('GEMINI_API_KEY') ?? '';
    if ($geminiKey && !empty(trim($geminiKey)) && $geminiKey !== 'your_api_key_here') {
        return processWithGeminiAI($message, $db, $user, $geminiKey);
    }
    
    // Fallback cuối: Rule-based AI
    return processWithRuleBasedAI($message, $db, $user);
}

/**
 * Xử lý với Claude AI (Anthropic)
 */
function processWithClaudeAI($message, $db, $user, $apiKey) {
    try {
        // Lấy context về hệ thống
        $systemContext = getSystemContext($db, $user);
        
        // Tạo prompt cho Claude
        $systemPrompt = buildClaudeSystemPrompt($systemContext, $user);
        
        // Call Claude API
        $claudeResponse = callClaudeAPI($message, $systemPrompt, $apiKey);
        
        if ($claudeResponse) {
            return $claudeResponse;
        }
        
        // Nếu API fail -> fallback
        return processWithRuleBasedAI($message, $db, $user);
        
    } catch (Exception $e) {
        error_log("Claude API Error: " . $e->getMessage());
        return processWithRuleBasedAI($message, $db, $user);
    }
}

/**
 * Call Claude API
 */
function callClaudeAPI($userMessage, $systemPrompt, $apiKey) {
    $url = "https://api.anthropic.com/v1/messages";
    
    $data = [
        'model' => 'claude-3-5-sonnet-20241022',
        'max_tokens' => 1024,
        'system' => $systemPrompt,
        'messages' => [
            [
                'role' => 'user',
                'content' => $userMessage
            ]
        ]
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'x-api-key: ' . $apiKey,
        'anthropic-version: 2023-06-01'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $result = json_decode($response, true);
        if (isset($result['content'][0]['text'])) {
            return $result['content'][0]['text'];
        }
    }
    
    return null;
}

/**
 * Tạo system prompt cho Claude
 */
function buildClaudeSystemPrompt($systemContext, $user) {
    $prompt = "Bạn là DuoPharma AI - trợ lý thông minh của hệ thống quản lý nhà thuốc DuoPharma.\n\n";
    $prompt .= "THÔNG TIN NGƯỜI DÙNG:\n";
    $prompt .= "- Tên: " . $user['full_name'] . "\n";
    $prompt .= "- Vai trò: " . $user['role'] . "\n\n";
    
    $prompt .= "THÔNG TIN HỆ THỐNG:\n";
    $prompt .= $systemContext . "\n\n";
    
    $prompt .= "YÊU CẦU:\n";
    $prompt .= "1. Trả lời bằng tiếng Việt, thân thiện và chuyên nghiệp\n";
    $prompt .= "2. Nếu câu hỏi liên quan đến thuốc/kho/doanh thu → Sử dụng dữ liệu thực từ THÔNG TIN HỆ THỐNG\n";
    $prompt .= "3. Nếu câu hỏi chung (kiến thức, tư vấn) → Trả lời dựa trên kiến thức của bạn\n";
    $prompt .= "4. Sử dụng emoji phù hợp (💊🏥📊💰)\n";
    $prompt .= "5. Format: dùng <strong> cho chữ đậm, <em> cho chữ nghiêng, \\n cho xuống dòng\n";
    $prompt .= "6. Nếu hỏi về tính năng hệ thống → Hướng dẫn cụ thể\n";
    $prompt .= "7. Luôn kết thúc bằng câu hỏi hoặc gợi ý tiếp theo\n";
    
    return $prompt;
}

/**
 * Xử lý với Gemini AI (Google)
 */
function processWithGeminiAI($message, $db, $user, $apiKey) {
    try {
        // Lấy context về hệ thống
        $systemContext = getSystemContext($db, $user);
        
        // Tạo prompt cho Gemini
        $prompt = buildGeminiPrompt($message, $systemContext, $user);
        
        // Call Gemini API
        $geminiResponse = callGeminiAPI($prompt, $apiKey);
        
        if ($geminiResponse) {
            return $geminiResponse;
        }
        
        // Nếu API fail -> fallback
        return processWithRuleBasedAI($message, $db, $user);
        
    } catch (Exception $e) {
        error_log("Gemini API Error: " . $e->getMessage());
        return processWithRuleBasedAI($message, $db, $user);
    }
}

/**
 * Call Gemini API - Hỗ trợ cả API key và OAuth token
 */
function callGeminiAPI($prompt, $apiKey) {
    // Kiểm tra loại key
    $isOAuthToken = strpos($apiKey, 'AQ.') === 0;
    
    if ($isOAuthToken) {
        // Sử dụng OAuth token với header Authorization
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent";
    } else {
        // Sử dụng API key truyền thống
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;
    }
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'maxOutputTokens' => 1000,
        ]
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $headers = ['Content-Type: application/json'];
    if ($isOAuthToken) {
        // Thêm Authorization header cho OAuth token
        $headers[] = 'Authorization: Bearer ' . $apiKey;
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $result = json_decode($response, true);
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        }
    }
    
    return null;
}

/**
 * Tạo prompt cho Gemini với context
 */
function buildGeminiPrompt($userMessage, $systemContext, $user) {
    $prompt = "Bạn là DuoPharma AI - trợ lý thông minh của hệ thống quản lý nhà thuốc DuoPharma.\n\n";
    $prompt .= "THÔNG TIN NGƯỜI DÙNG:\n";
    $prompt .= "- Tên: " . $user['full_name'] . "\n";
    $prompt .= "- Vai trò: " . $user['role'] . "\n\n";
    
    $prompt .= "THÔNG TIN HỆ THỐNG:\n";
    $prompt .= $systemContext . "\n\n";
    
    $prompt .= "YÊU CẦU:\n";
    $prompt .= "1. Trả lời bằng tiếng Việt, thân thiện và chuyên nghiệp\n";
    $prompt .= "2. Nếu câu hỏi liên quan đến thuốc/kho/doanh thu → Sử dụng dữ liệu thực từ THÔNG TIN HỆ THỐNG\n";
    $prompt .= "3. Nếu câu hỏi chung (kiến thức, tư vấn) → Trả lời dựa trên kiến thức của bạn\n";
    $prompt .= "4. Sử dụng emoji phù hợp (💊🏥📊💰)\n";
    $prompt .= "5. Format: dùng <strong> cho chữ đậm, <em> cho chữ nghiêng\n";
    $prompt .= "6. Nếu hỏi về tính năng hệ thống → Hướng dẫn cụ thể\n";
    $prompt .= "7. Luôn kết thúc bằng câu hỏi hoặc gợi ý tiếp theo\n\n";
    
    $prompt .= "CÂU HỎI CỦA NGƯỜI DÙNG:\n";
    $prompt .= $userMessage . "\n\n";
    $prompt .= "TRẢ LỜI:";
    
    return $prompt;
}

/**
 * Lấy context về hệ thống
 */
function getSystemContext($db, $user) {
    $context = "";
    
    try {
        // Tổng số thuốc
        $stmt = $db->query("SELECT COUNT(*) as total FROM medicines");
        $totalMeds = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $context .= "- Tổng số loại thuốc: " . $totalMeds . "\n";
        
        // Tổng tồn kho
        $stmt = $db->query("SELECT SUM(quantity) as total FROM batches WHERE status = 'active'");
        $totalStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        $context .= "- Tổng số lượng tồn kho: " . $totalStock . "\n";
        
        // Thuốc sắp hết
        $stmt = $db->query("
            SELECT COUNT(*) as total FROM (
                SELECT m.medicine_id
                FROM medicines m
                LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                GROUP BY m.medicine_id
                HAVING SUM(b.quantity) < 10
            ) as low_stock
        ");
        $lowStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $context .= "- Số thuốc sắp hết (< 10): " . $lowStock . "\n";
        
        // Thuốc sắp hết hạn
        $stmt = $db->query("
            SELECT COUNT(*) as total
            FROM batches
            WHERE status = 'active' 
              AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
              AND expiry_date >= CURDATE()
        ");
        $expiring = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $context .= "- Số lô thuốc sắp hết hạn (30 ngày): " . $expiring . "\n";
        
        // Doanh thu hôm nay
        $stmt = $db->query("
            SELECT COUNT(*) as orders, COALESCE(SUM(final_amount), 0) as revenue
            FROM invoices
            WHERE DATE(created_at) = CURDATE() AND payment_method IS NOT NULL
        ");
        $today = $stmt->fetch(PDO::FETCH_ASSOC);
        $context .= "- Doanh thu hôm nay: " . number_format($today['revenue']) . "đ (" . $today['orders'] . " đơn)\n";
        
        // Top 5 thuốc đắt nhất
        $stmt = $db->query("
            SELECT medicine_name, price
            FROM medicines
            ORDER BY price DESC
            LIMIT 5
        ");
        $expensive = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($expensive)) {
            $context .= "- Top 5 thuốc đắt nhất:\n";
            foreach ($expensive as $med) {
                $context .= "  + " . $med['medicine_name'] . ": " . number_format($med['price']) . "đ\n";
            }
        }
        
        // Top 5 thuốc rẻ nhất
        $stmt = $db->query("
            SELECT medicine_name, price
            FROM medicines
            WHERE price > 0
            ORDER BY price ASC
            LIMIT 5
        ");
        $cheap = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($cheap)) {
            $context .= "- Top 5 thuốc rẻ nhất:\n";
            foreach ($cheap as $med) {
                $context .= "  + " . $med['medicine_name'] . ": " . number_format($med['price']) . "đ\n";
            }
        }
        
    } catch (Exception $e) {
        $context .= "- Không thể lấy dữ liệu hệ thống\n";
    }
    
    return $context;
}

/**
 * Xử lý với Rule-based AI (fallback)
 */
/**
 * Xử lý với Rule-based AI (fallback)
 */
function processWithRuleBasedAI($message, $db, $user) {
    $originalMessage = $message;
    $message = mb_strtolower($message, 'UTF-8');
    
    // Chào hỏi và giới thiệu bản thân
    if (preg_match('/(xin chào|chào|hello|hi|hey|tôi là|mình là|tên tôi|tên mình|my name)/i', $message)) {
        // Trích xuất tên nếu có
        $name = null;
        if (preg_match('/(tôi là|mình là|tên tôi là|tên mình là|my name is)\s+([a-zA-ZÀ-ỹ\s]+)/iu', $originalMessage, $matches)) {
            $name = trim($matches[2]);
        }
        
        if ($name) {
            return "Xin chào <strong>" . htmlspecialchars($name) . "</strong>! 👋\n\n" .
                   "Rất vui được làm quen với bạn! Tôi là <strong>DuoPharma AI</strong>, trợ lý thông minh của hệ thống.\n\n" .
                   "Tôi có thể giúp bạn:\n" .
                   "• 🔍 Tìm kiếm thuốc và kiểm tra tồn kho\n" .
                   "• 💰 Thống kê doanh thu và báo cáo\n" .
                   "• 💊 Tư vấn đơn thuốc theo triệu chứng\n" .
                   "• 📊 Phân tích dữ liệu hệ thống\n" .
                   "• ❓ Trả lời mọi câu hỏi của bạn\n\n" .
                   "Bạn muốn hỏi gì không? 😊";
        }
        
        return "Xin chào <strong>" . htmlspecialchars($user['full_name']) . "</strong>! 👋\n\nTôi có thể giúp gì cho bạn hôm nay?";
    }
    
    // Kiến thức y tế - Ưu tiên cao (kiểm tra TRƯỚC khi tìm thuốc)
    if (preg_match('/(tác dụng|là gì|giải thích|công dụng|dùng như thế nào|cách dùng|how to|what is)/i', $message)) {
        $knowledgeAnswer = getKnowledgeBase($originalMessage);
        if ($knowledgeAnswer) {
            return $knowledgeAnswer;
        }
    }
    
    // Phân tích thống kê - TOP, NHẤT, NHIỀU NHẤT, ÍT NHẤT
    if (preg_match('/(top|nhất|nhiều nhất|ít nhất|cao nhất|thấp nhất|đắt nhất|rẻ nhất|bán chạy|chạy nhất)/i', $message)) {
        return handleAnalyticsQuery($originalMessage, $db);
    }
    
    // Tồn kho - kiểm tra xem có tên thuốc kèm theo không
    if (preg_match('/(tồn kho|kiểm tra kho|còn bao nhiêu|inventory|còn|hết|có)/i', $message)) {
        // Trích xuất tên thuốc từ câu hỏi
        $tenThuoc = extractMedicineNameSmart($originalMessage);
        if ($tenThuoc) {
            // Hỏi về thuốc cụ thể
            return timThuocInfo($db, $tenThuoc);
        }
        // Hỏi tổng quan
        return getTonKhoInfo($db);
    }
    
    // Thuốc hết hạn
    if (preg_match('/(hết hạn|sắp hết hạn|expiry|expired)/i', $message)) {
        return getThuocHetHanInfo($db);
    }
    
    // Doanh thu
    if (preg_match('/(doanh thu|bán được|revenue|sales)/i', $message)) {
        return getDoanhThuInfo($db);
    }
    
    // Tìm thuốc - nhiều pattern hơn và thông minh hơn
    if (preg_match('/(tìm thuốc|có thuốc|thuốc gì|kiểm tra.*thuốc|tồn kho.*thuốc|thuốc.*nào|search|find)/i', $message)) {
        $tenThuoc = extractMedicineNameSmart($originalMessage);
        if ($tenThuoc) {
            return timThuocInfo($db, $tenThuoc);
        }
        return "Bạn muốn tìm thuốc gì? Hãy cho tôi biết tên thuốc nhé! 💊";
    }
    
    // Kiến thức y tế - Trả lời câu hỏi về thuốc
    $knowledgeAnswer = getKnowledgeBase($originalMessage);
    if ($knowledgeAnswer) {
        return $knowledgeAnswer;
    }
    
    // Nếu tin nhắn ngắn và không chứa từ khóa đặc biệt -> có thể là tên thuốc
    $keywords = ['tồn kho', 'hết hạn', 'doanh thu', 'bán được', 'đau', 'sốt', 'ho', 'cảm', 'bụng', 
                 'dị ứng', 'kê đơn', 'bán', 'hướng dẫn', 'help', 'cảm ơn', 'tạm biệt', 'xin chào',
                 'làm sao', 'thế nào', 'như thế nào', 'bao nhiêu tiền', 'giá'];
    
    $hasKeyword = false;
    foreach ($keywords as $keyword) {
        if (stripos($message, $keyword) !== false) {
            $hasKeyword = true;
            break;
        }
    }
    
    // Nếu không có keyword đặc biệt và độ dài hợp lý -> tìm thuốc
    if (!$hasKeyword && strlen(trim($originalMessage)) >= 3 && strlen(trim($originalMessage)) <= 50) {
        $tenThuoc = trim($originalMessage);
        // Loại bỏ các ký tự đặc biệt
        $tenThuoc = preg_replace('/[?!.,;]/', '', $tenThuoc);
        return timThuocInfo($db, $tenThuoc);
    }
    
    // Gợi ý đơn thuốc theo triệu chứng
    if (preg_match('/(đau đầu|nhức đầu|headache)/i', $message)) {
        return goiYDonThuoc($db, 'đau đầu');
    }
    
    if (preg_match('/(sốt|fever|nóng)/i', $message)) {
        return goiYDonThuoc($db, 'sốt');
    }
    
    if (preg_match('/(ho|cough|khàn)/i', $message)) {
        return goiYDonThuoc($db, 'ho');
    }
    
    if (preg_match('/(cảm|flu|cúm)/i', $message)) {
        return goiYDonThuoc($db, 'cảm cúm');
    }
    
    if (preg_match('/(đau bụng|đau dạ dày|stomach)/i', $message)) {
        return goiYDonThuoc($db, 'đau bụng');
    }
    
    if (preg_match('/(dị ứng|allergy|ngứa)/i', $message)) {
        return goiYDonThuoc($db, 'dị ứng');
    }
    
    // Kê đơn thuốc - nhiều pattern hơn
    if (preg_match('/(kê đơn|tạo đơn|lập đơn|viết đơn|đơn thuốc|prescription|bán thuốc|tạo hóa đơn)/i', $message)) {
        return huongDanKeDon();
    }
    
    // Hỏi về cách bán hàng
    if (preg_match('/(bán hàng|bán thuốc|làm sao|cách nào|how to sell)/i', $message)) {
        return huongDanBanHang();
    }
    
    // Hướng dẫn
    if (preg_match('/(hướng dẫn|help|giúp|how to)/i', $message)) {
        return getHuongDan();
    }
    
    // Cảm ơn
    if (preg_match('/(cảm ơn|thank|thanks|cám ơn)/i', $message)) {
        return "Không có gì! 😊 Tôi luôn sẵn sàng giúp đỡ bạn. Hãy hỏi tôi bất cứ lúc nào nhé!";
    }
    
    // Tạm biệt
    if (preg_match('/(tạm biệt|bye|goodbye|see you)/i', $message)) {
        return "Tạm biệt! 👋 Hẹn gặp lại bạn sau. Chúc bạn một ngày tốt lành!";
    }
    
    // Mặc định - GỢI Ý THÔNG MINH HƠN
    return "🤔 Hmm... Tôi chưa hiểu rõ câu hỏi: <strong>\"" . htmlspecialchars($originalMessage) . "\"</strong>\n\n" .
           "<strong>💡 Bạn có thể hỏi tôi:</strong>\n\n" .
           "🔍 <strong>Tìm thuốc:</strong>\n" .
           "• Gõ trực tiếp tên thuốc: \"<em>Paracetamol</em>\"\n" .
           "• \"Tìm thuốc Vitamin C\"\n" .
           "• \"Có thuốc Aspirin không?\"\n" .
           "• \"Kiểm tra tồn kho Amoxicillin\"\n\n" .
           "📦 <strong>Quản lý kho:</strong>\n" .
           "• \"Kiểm tra tồn kho\"\n" .
           "• \"Thuốc nào sắp hết hạn?\"\n" .
           "• \"Còn bao nhiêu thuốc?\"\n\n" .
           "💊 <strong>Tư vấn thuốc:</strong>\n" .
           "• \"Tôi bị đau đầu\" / \"Bị sốt\" / \"Ho\"\n" .
           "• \"Thuốc trị cảm cúm\"\n" .
           "• \"Thuốc dị ứng\"\n\n" .
           "🛒 <strong>Bán hàng:</strong>\n" .
           "• \"Kê đơn thuốc\" / \"Tạo đơn\"\n" .
           "• \"Hướng dẫn bán hàng\"\n\n" .
           "💰 <strong>Thống kê:</strong>\n" .
           "• \"Doanh thu hôm nay\"\n" .
           "• \"Bán được bao nhiêu?\"\n\n" .
           "Hãy thử hỏi tôi nhé! 🚀";
}

/**
 * Lấy thông tin tồn kho
 */
function getTonKhoInfo($db) {
    try {
        // Tổng số thuốc
        $stmt = $db->query("SELECT COUNT(*) as total FROM medicines");
        $totalMedicines = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Tổng tồn kho
        $stmt = $db->query("SELECT SUM(quantity) as total FROM batches WHERE status = 'active'");
        $totalStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // Thuốc sắp hết (< 10)
        $stmt = $db->query("
            SELECT m.medicine_name, SUM(b.quantity) as total
            FROM medicines m
            LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
            GROUP BY m.medicine_id, m.medicine_name
            HAVING total < 10 AND total > 0
            ORDER BY total ASC
            LIMIT 5
        ");
        $lowStock = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = "📦 <strong>TÌNH TRẠNG TỒN KHO</strong>\n\n";
        $response .= "• Tổng số loại thuốc: <strong>" . number_format($totalMedicines) . "</strong>\n";
        $response .= "• Tổng số lượng tồn: <strong>" . number_format($totalStock) . "</strong>\n\n";
        
        if (!empty($lowStock)) {
            $response .= "⚠️ <strong>Thuốc sắp hết:</strong>\n";
            foreach ($lowStock as $item) {
                $response .= "• " . htmlspecialchars($item['medicine_name']) . ": <span class='text-danger'>" . $item['total'] . "</span>\n";
            }
        } else {
            $response .= "✅ Tất cả thuốc đều còn đủ hàng!";
        }
        
        return $response;
    } catch (Exception $e) {
        return "❌ Lỗi khi lấy thông tin tồn kho: " . $e->getMessage();
    }
}

/**
 * Lấy thông tin thuốc hết hạn
 */
function getThuocHetHanInfo($db) {
    try {
        // Thuốc sắp hết hạn (30 ngày)
        $stmt = $db->query("
            SELECT m.medicine_name, b.batch_number, b.expiry_date, 
                   DATEDIFF(b.expiry_date, CURDATE()) as days_left
            FROM batches b
            JOIN medicines m ON b.medicine_id = m.medicine_id
            WHERE b.status = 'active' 
              AND b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
              AND b.expiry_date >= CURDATE()
            ORDER BY b.expiry_date ASC
            LIMIT 10
        ");
        $expiring = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Thuốc đã hết hạn
        $stmt = $db->query("
            SELECT COUNT(*) as total
            FROM batches
            WHERE expiry_date < CURDATE() AND status != 'expired'
        ");
        $expired = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        $response = "⏰ <strong>THUỐC HẾT HẠN</strong>\n\n";
        
        if ($expired > 0) {
            $response .= "❌ <strong>" . $expired . "</strong> lô thuốc đã hết hạn!\n\n";
        }
        
        if (!empty($expiring)) {
            $response .= "⚠️ <strong>Sắp hết hạn (30 ngày):</strong>\n";
            foreach ($expiring as $item) {
                $response .= "• " . htmlspecialchars($item['medicine_name']);
                $response .= " - Lô " . htmlspecialchars($item['batch_number']);
                $response .= " (<span class='text-warning'>" . $item['days_left'] . " ngày</span>)\n";
            }
        } else {
            $response .= "✅ Không có thuốc nào sắp hết hạn trong 30 ngày tới!";
        }
        
        return $response;
    } catch (Exception $e) {
        return "❌ Lỗi khi lấy thông tin hết hạn: " . $e->getMessage();
    }
}

/**
 * Lấy thông tin doanh thu
 */
function getDoanhThuInfo($db) {
    try {
        // Doanh thu hôm nay
        $stmt = $db->query("
            SELECT COUNT(*) as total_orders, 
                   COALESCE(SUM(final_amount), 0) as total_revenue
            FROM invoices
            WHERE DATE(created_at) = CURDATE()
              AND payment_method IS NOT NULL
        ");
        $today = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Doanh thu tháng này
        $stmt = $db->query("
            SELECT COUNT(*) as total_orders,
                   COALESCE(SUM(final_amount), 0) as total_revenue
            FROM invoices
            WHERE MONTH(created_at) = MONTH(CURDATE())
              AND YEAR(created_at) = YEAR(CURDATE())
              AND payment_method IS NOT NULL
        ");
        $month = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $response = "💰 <strong>DOANH THU</strong>\n\n";
        $response .= "📅 <strong>Hôm nay:</strong>\n";
        $response .= "• Số đơn: <strong>" . number_format($today['total_orders']) . "</strong>\n";
        $response .= "• Doanh thu: <strong class='text-success'>" . number_format($today['total_revenue']) . "đ</strong>\n\n";
        
        $response .= "📊 <strong>Tháng này:</strong>\n";
        $response .= "• Số đơn: <strong>" . number_format($month['total_orders']) . "</strong>\n";
        $response .= "• Doanh thu: <strong class='text-success'>" . number_format($month['total_revenue']) . "đ</strong>\n";
        
        return $response;
    } catch (Exception $e) {
        return "❌ Lỗi khi lấy thông tin doanh thu: " . $e->getMessage();
    }
}

/**
 * Tìm thuốc - CẢI THIỆN HIỂN THỊ
 */
function timThuocInfo($db, $tenThuoc) {
    try {
        $stmt = $db->prepare("
            SELECT m.medicine_id, m.medicine_name, m.price, m.description,
                   COALESCE(SUM(b.quantity), 0) as total_stock,
                   c.category_name,
                   u.unit_name
            FROM medicines m
            LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
            LEFT JOIN categories c ON m.category_id = c.category_id
            LEFT JOIN units u ON m.unit_id = u.unit_id
            WHERE m.medicine_name LIKE ?
            GROUP BY m.medicine_id, m.medicine_name, m.price, m.description, c.category_name, u.unit_name
            LIMIT 5
        ");
        $stmt->execute(['%' . $tenThuoc . '%']);
        $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($medicines)) {
            return "❌ Không tìm thấy thuốc <strong>\"" . htmlspecialchars($tenThuoc) . "\"</strong> trong kho.\n\n" .
                   "💡 <strong>Gợi ý:</strong>\n" .
                   "• Kiểm tra lại chính tả\n" .
                   "• Thử tìm với tên ngắn gọn hơn\n" .
                   "• Hỏi tôi: \"Kiểm tra tồn kho\" để xem tất cả thuốc";
        }
        
        $response = "🔍 <strong>KẾT QUẢ TÌM KIẾM: \"" . htmlspecialchars($tenThuoc) . "\"</strong>\n\n";
        $response .= "Tìm thấy <strong>" . count($medicines) . "</strong> kết quả:\n\n";
        
        foreach ($medicines as $med) {
            $stockStatus = $med['total_stock'] > 0 ? 
                "<span class='text-success'>✅ Còn hàng</span>" : 
                "<span class='text-danger'>❌ Hết hàng</span>";
            
            $response .= "💊 <strong>" . htmlspecialchars($med['medicine_name']) . "</strong>\n";
            $response .= "├─ Giá: <strong class='text-primary'>" . number_format($med['price']) . "đ</strong>";
            if ($med['unit_name']) {
                $response .= " / " . htmlspecialchars($med['unit_name']);
            }
            $response .= "\n";
            $response .= "├─ Tồn kho: <strong>" . number_format($med['total_stock']) . "</strong> " . $stockStatus . "\n";
            
            if ($med['category_name']) {
                $response .= "├─ Danh mục: " . htmlspecialchars($med['category_name']) . "\n";
            }
            
            if ($med['description']) {
                $desc = htmlspecialchars($med['description']);
                if (strlen($desc) > 100) {
                    $desc = substr($desc, 0, 100) . '...';
                }
                $response .= "└─ Mô tả: <em>" . $desc . "</em>\n";
            } else {
                $response .= "└─ <em>Chưa có mô tả</em>\n";
            }
            
            $response .= "\n";
        }
        
        $response .= "💡 <strong>Bạn muốn:</strong>\n";
        $response .= "• Mua thuốc này? → Nói: \"Kê đơn thuốc\"\n";
        $response .= "• Xem chi tiết? → Vào menu <strong>Quản lý thuốc</strong>\n";
        $response .= "• Tìm thuốc khác? → Gõ tên thuốc cần tìm";
        
        return $response;
    } catch (Exception $e) {
        return "❌ Lỗi khi tìm thuốc: " . $e->getMessage();
    }
}

/**
 * Trích xuất tên thuốc từ câu hỏi - THÔNG MINH HƠN
 */
function extractMedicineNameSmart($message) {
    $message = trim($message);
    
    // Loại bỏ các từ khóa phổ biến
    $removeWords = [
        'tìm thuốc', 'có thuốc', 'thuốc', 'kiểm tra', 'tồn kho', 'còn', 'không', 
        'cho tôi', 'cho mình', 'giúp tôi', 'xem', 'có', 'bao nhiêu', 'gì',
        'nào', 'à', 'nhé', 'đi', 'hả', 'không', 'chưa', 'rồi', 'được'
    ];
    
    $cleanMessage = $message;
    foreach ($removeWords as $word) {
        $cleanMessage = preg_replace('/\b' . preg_quote($word, '/') . '\b/iu', ' ', $cleanMessage);
    }
    
    // Loại bỏ khoảng trắng thừa
    $cleanMessage = preg_replace('/\s+/', ' ', $cleanMessage);
    $cleanMessage = trim($cleanMessage);
    
    // Nếu còn lại ít nhất 2 ký tự -> đó là tên thuốc
    if (strlen($cleanMessage) >= 2) {
        return $cleanMessage;
    }
    
    // Fallback: tìm pattern "thuốc X", "tìm X", "có X"
    if (preg_match('/(thuốc|tìm|có|kiểm tra|tồn kho)\s+([a-zA-Z0-9\s]+)/iu', $message, $matches)) {
        $name = trim($matches[2]);
        // Loại bỏ các từ không cần thiết ở cuối
        $name = preg_replace('/\s+(không|à|nhé|đi|hả|chưa|rồi|được|cho tôi|cho mình)$/iu', '', $name);
        if (strlen($name) >= 2) {
            return $name;
        }
    }
    
    return null;
}

/**
 * Trích xuất tên thuốc từ câu hỏi - CŨ (giữ lại để tương thích)
 */
function extractMedicineName($message) {
    return extractMedicineNameSmart($message);
}

/**
 * Hướng dẫn sử dụng
 */
function getHuongDan() {
    return "📖 <strong>HƯỚNG DẪN SỬ DỤNG</strong>\n\n" .
           "Bạn có thể hỏi tôi:\n\n" .
           "📦 <strong>Tồn kho:</strong>\n" .
           "• \"Kiểm tra tồn kho\"\n" .
           "• \"Còn bao nhiêu thuốc?\"\n\n" .
           "⏰ <strong>Hết hạn:</strong>\n" .
           "• \"Thuốc nào sắp hết hạn?\"\n" .
           "• \"Kiểm tra hạn sử dụng\"\n\n" .
           "💰 <strong>Doanh thu:</strong>\n" .
           "• \"Doanh thu hôm nay\"\n" .
           "• \"Bán được bao nhiêu?\"\n\n" .
           "🔍 <strong>Tìm thuốc:</strong>\n" .
           "• \"Tìm thuốc Paracetamol\"\n" .
           "• \"Có thuốc Vitamin C không?\"\n\n" .
           "💊 <strong>Gợi ý đơn thuốc:</strong>\n" .
           "• \"Tôi bị đau đầu\"\n" .
           "• \"Bị sốt phải uống thuốc gì?\"\n" .
           "• \"Thuốc trị ho\"\n" .
           "• \"Bị cảm cúm\"\n\n" .
           "📝 <strong>Kê đơn:</strong>\n" .
           "• \"Kê đơn thuốc\"\n" .
           "• \"Tạo đơn thuốc\"\n\n" .
           "Hãy thử hỏi tôi nhé! 🚀";
}

/**
 * Gợi ý đơn thuốc theo triệu chứng
 */
function goiYDonThuoc($db, $trieuChung) {
    try {
        $donThuoc = [];
        
        switch ($trieuChung) {
            case 'đau đầu':
                $donThuoc = [
                    'title' => '💊 ĐƠN THUỐC CHO ĐAU ĐẦU',
                    'medicines' => ['Paracetamol', 'Ibuprofen', 'Aspirin'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Uống sau khi ăn\n" .
                               "• Không uống quá 3 lần/ngày\n" .
                               "• Nếu đau kéo dài > 3 ngày, hãy đến bác sĩ"
                ];
                break;
                
            case 'sốt':
                $donThuoc = [
                    'title' => '🌡️ ĐƠN THUỐC HẠ SỐT',
                    'medicines' => ['Paracetamol', 'Ibuprofen'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Uống khi sốt > 38.5°C\n" .
                               "• Cách nhau 4-6 giờ\n" .
                               "• Uống nhiều nước\n" .
                               "• Nếu sốt > 3 ngày, đến bác sĩ"
                ];
                break;
                
            case 'ho':
                $donThuoc = [
                    'title' => '🤧 ĐƠN THUỐC TRỊ HO',
                    'medicines' => ['Bromhexine', 'Ambroxol', 'Dextromethorphan'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Uống sau ăn\n" .
                               "• Uống nhiều nước ấm\n" .
                               "• Tránh đồ lạnh\n" .
                               "• Nếu ho ra máu, đến bác sĩ ngay"
                ];
                break;
                
            case 'cảm cúm':
                $donThuoc = [
                    'title' => '🤒 ĐƠN THUỐC TRỊ CẢM CÚM',
                    'medicines' => ['Paracetamol', 'Vitamin C', 'Cetirizine'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Nghỉ ngơi nhiều\n" .
                               "• Uống nhiều nước\n" .
                               "• Ăn nhẹ, dễ tiêu\n" .
                               "• Nếu không khỏi sau 5 ngày, đến bác sĩ"
                ];
                break;
                
            case 'đau bụng':
                $donThuoc = [
                    'title' => '🤕 ĐƠN THUỐC TRỊ ĐAU BỤNG',
                    'medicines' => ['Buscopan', 'Smecta', 'Omeprazole'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Ăn nhẹ, tránh cay nóng\n" .
                               "• Không ăn quá no\n" .
                               "• Uống trước ăn 30 phút\n" .
                               "• Nếu đau dữ dội, đến bác sĩ ngay"
                ];
                break;
                
            case 'dị ứng':
                $donThuoc = [
                    'title' => '🤧 ĐƠN THUỐC TRỊ DỊ ỨNG',
                    'medicines' => ['Cetirizine', 'Loratadine', 'Chlorpheniramine'],
                    'advice' => "⚠️ <strong>Lưu ý:</strong>\n" .
                               "• Uống 1 lần/ngày\n" .
                               "• Có thể gây buồn ngủ\n" .
                               "• Tránh tiếp xúc với dị nguyên\n" .
                               "• Nếu khó thở, đến bác sĩ ngay"
                ];
                break;
                
            default:
                return "❌ Xin lỗi, tôi chưa có thông tin về triệu chứng này.";
        }
        
        // Tìm thuốc trong database
        $response = "<strong>" . $donThuoc['title'] . "</strong>\n\n";
        $response .= "📋 <strong>Đơn thuốc gợi ý:</strong>\n\n";
        
        $found = 0;
        foreach ($donThuoc['medicines'] as $medName) {
            $stmt = $db->prepare("
                SELECT m.medicine_name, m.price, 
                       COALESCE(SUM(b.quantity), 0) as stock
                FROM medicines m
                LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                WHERE m.medicine_name LIKE ?
                GROUP BY m.medicine_id, m.medicine_name, m.price
                LIMIT 1
            ");
            $stmt->execute(['%' . $medName . '%']);
            $med = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($med) {
                $found++;
                $stockStatus = $med['stock'] > 0 ? "✅ Còn hàng (" . $med['stock'] . ")" : "❌ Hết hàng";
                $response .= "<strong>" . $found . ". " . htmlspecialchars($med['medicine_name']) . "</strong>\n";
                $response .= "   • Giá: <strong>" . number_format($med['price']) . "đ</strong>\n";
                $response .= "   • Tình trạng: " . $stockStatus . "\n\n";
            }
        }
        
        if ($found == 0) {
            $response .= "❌ Không tìm thấy thuốc phù hợp trong kho.\n\n";
        }
        
        $response .= $donThuoc['advice'] . "\n\n";
        $response .= "💡 <strong>Bạn muốn tạo đơn thuốc?</strong>\n";
        $response .= "Hãy nói: \"Kê đơn thuốc\" để tôi hướng dẫn!";
        
        return $response;
        
    } catch (Exception $e) {
        return "❌ Lỗi khi gợi ý đơn thuốc: " . $e->getMessage();
    }
}

/**
 * Hướng dẫn kê đơn thuốc
 */
function huongDanKeDon() {
    return "📝 <strong>HƯỚNG DẪN TẠO ĐƠN THUỐC</strong>\n\n" .
           "Để tạo đơn thuốc cho khách hàng:\n\n" .
           "<strong>🎯 Cách 1: Tạo đơn trực tiếp</strong>\n" .
           "1. Click vào menu <strong>\"Bán hàng\"</strong> bên trái\n" .
           "2. Hoặc <a href='index.php?page=sales' class='btn btn-sm btn-primary'>👉 Click vào đây để mở trang Bán hàng</a>\n" .
           "3. Tìm và chọn thuốc cần bán\n" .
           "4. Nhập số lượng\n" .
           "5. Thêm thông tin khách hàng (nếu có)\n" .
           "6. Chọn phương thức thanh toán\n" .
           "7. Click \"Thanh toán\" để hoàn tất\n\n" .
           "<strong>💡 Cách 2: Hỏi tôi trước</strong>\n" .
           "Bạn có thể hỏi tôi:\n" .
           "• \"Tìm thuốc Paracetamol\" → Tôi sẽ cho biết giá và tồn kho\n" .
           "• \"Tôi bị đau đầu\" → Tôi sẽ gợi ý đơn thuốc phù hợp\n" .
           "• \"Thuốc trị ho\" → Tôi sẽ tìm các loại thuốc ho\n\n" .
           "<strong>🔍 Các triệu chứng tôi có thể tư vấn:</strong>\n" .
           "• Đau đầu, nhức đầu\n" .
           "• Sốt, nóng người\n" .
           "• Ho, khàn tiếng\n" .
           "• Cảm cúm, cảm lạnh\n" .
           "• Đau bụng, đau dạ dày\n" .
           "• Dị ứng, ngứa\n\n" .
           "💬 <strong>Hãy thử hỏi tôi:</strong> \"Tôi bị sốt\" hoặc \"Tìm thuốc Vitamin C\"";
}

/**
 * Hướng dẫn bán hàng
 */
function huongDanBanHang() {
    return "🛒 <strong>HƯỚNG DẪN BÁN HÀNG</strong>\n\n" .
           "<strong>Các bước bán thuốc:</strong>\n\n" .
           "1️⃣ <strong>Mở trang Bán hàng</strong>\n" .
           "   • Click menu \"Bán hàng\" bên trái\n" .
           "   • Hoặc <a href='index.php?page=sales' class='btn btn-sm btn-primary'>👉 Click vào đây</a>\n\n" .
           "2️⃣ <strong>Tìm và chọn thuốc</strong>\n" .
           "   • Gõ tên thuốc vào ô tìm kiếm\n" .
           "   • Hoặc quét mã QR (nếu có)\n" .
           "   • Click \"Thêm vào giỏ\"\n\n" .
           "3️⃣ <strong>Nhập số lượng</strong>\n" .
           "   • Điều chỉnh số lượng cần bán\n" .
           "   • Hệ thống tự động tính tiền\n\n" .
           "4️⃣ <strong>Thông tin khách hàng</strong>\n" .
           "   • Nhập tên và SĐT (không bắt buộc)\n" .
           "   • Hoặc chọn từ danh sách khách hàng cũ\n\n" .
           "5️⃣ <strong>Thanh toán</strong>\n" .
           "   • Chọn: Tiền mặt / Chuyển khoản / Thẻ\n" .
           "   • Nhập số tiền khách đưa\n" .
           "   • Click \"Thanh toán\"\n\n" .
           "6️⃣ <strong>In hóa đơn</strong>\n" .
           "   • Hệ thống tự động tạo hóa đơn\n" .
           "   • Click \"In hóa đơn\" nếu cần\n\n" .
           "💡 <strong>Mẹo:</strong>\n" .
           "• Hỏi tôi \"Tìm thuốc [tên]\" để kiểm tra giá trước\n" .
           "• Hỏi \"Tồn kho\" để xem thuốc còn hàng\n" .
           "• Hỏi triệu chứng để tôi gợi ý đơn thuốc\n\n" .
           "Bạn cần hỗ trợ gì thêm không? 😊";
}


/**
 * Xử lý câu hỏi phân tích/thống kê
 */
function handleAnalyticsQuery($message, $db) {
    $message = mb_strtolower($message, 'UTF-8');
    
    try {
        // Thuốc đắt nhất
        if (preg_match('/(đắt|cao|giá cao|expensive)/i', $message)) {
            $stmt = $db->query("
                SELECT m.medicine_name, m.price, 
                       COALESCE(SUM(b.quantity), 0) as stock,
                       c.category_name
                FROM medicines m
                LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                LEFT JOIN categories c ON m.category_id = c.category_id
                GROUP BY m.medicine_id, m.medicine_name, m.price, c.category_name
                ORDER BY m.price DESC
                LIMIT 10
            ");
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($results)) {
                return "❌ Không có dữ liệu thuốc trong hệ thống.";
            }
            
            $response = "💰 <strong>TOP 10 THUỐC ĐẮT NHẤT TRONG KHO</strong>\n\n";
            $rank = 1;
            foreach ($results as $med) {
                $medal = $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank - 1] : $rank . '.';
                $response .= $medal . " <strong>" . htmlspecialchars($med['medicine_name']) . "</strong>\n";
                $response .= "   💵 Giá: <strong class='text-danger'>" . number_format($med['price']) . "đ</strong>\n";
                $response .= "   📦 Tồn kho: " . number_format($med['stock']) . "\n";
                if ($med['category_name']) {
                    $response .= "   🏷️ Danh mục: " . htmlspecialchars($med['category_name']) . "\n";
                }
                $response .= "\n";
                $rank++;
            }
            
            return $response;
        }
        
        // Thuốc rẻ nhất
        if (preg_match('/(rẻ|thấp|giá thấp|cheap)/i', $message)) {
            $stmt = $db->query("
                SELECT m.medicine_name, m.price,
                       COALESCE(SUM(b.quantity), 0) as stock,
                       c.category_name
                FROM medicines m
                LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                LEFT JOIN categories c ON m.category_id = c.category_id
                WHERE m.price > 0
                GROUP BY m.medicine_id, m.medicine_name, m.price, c.category_name
                ORDER BY m.price ASC
                LIMIT 10
            ");
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($results)) {
                return "❌ Không có dữ liệu thuốc trong hệ thống.";
            }
            
            $response = "💵 <strong>TOP 10 THUỐC RẺ NHẤT TRONG KHO</strong>\n\n";
            $rank = 1;
            foreach ($results as $med) {
                $medal = $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank - 1] : $rank . '.';
                $response .= $medal . " <strong>" . htmlspecialchars($med['medicine_name']) . "</strong>\n";
                $response .= "   💵 Giá: <strong class='text-success'>" . number_format($med['price']) . "đ</strong>\n";
                $response .= "   📦 Tồn kho: " . number_format($med['stock']) . "\n";
                if ($med['category_name']) {
                    $response .= "   🏷️ Danh mục: " . htmlspecialchars($med['category_name']) . "\n";
                }
                $response .= "\n";
                $rank++;
            }
            
            return $response;
        }
        
        // Thuốc tồn kho nhiều nhất
        if (preg_match('/(tồn.*nhiều|nhiều.*tồn|stock.*most)/i', $message)) {
            $stmt = $db->query("
                SELECT m.medicine_name, m.price,
                       COALESCE(SUM(b.quantity), 0) as stock,
                       c.category_name
                FROM medicines m
                LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                LEFT JOIN categories c ON m.category_id = c.category_id
                GROUP BY m.medicine_id, m.medicine_name, m.price, c.category_name
                HAVING stock > 0
                ORDER BY stock DESC
                LIMIT 10
            ");
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($results)) {
                return "❌ Không có thuốc nào trong kho.";
            }
            
            $response = "📦 <strong>TOP 10 THUỐC TỒN KHO NHIỀU NHẤT</strong>\n\n";
            $rank = 1;
            foreach ($results as $med) {
                $medal = $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank - 1] : $rank . '.';
                $response .= $medal . " <strong>" . htmlspecialchars($med['medicine_name']) . "</strong>\n";
                $response .= "   📦 Tồn kho: <strong class='text-primary'>" . number_format($med['stock']) . "</strong>\n";
                $response .= "   💵 Giá: " . number_format($med['price']) . "đ\n";
                if ($med['category_name']) {
                    $response .= "   🏷️ Danh mục: " . htmlspecialchars($med['category_name']) . "\n";
                }
                $response .= "\n";
                $rank++;
            }
            
            return $response;
        }
        
        // Mặc định: top thuốc đắt nhất
        return handleAnalyticsQuery('đắt nhất', $db);
        
    } catch (Exception $e) {
        return "❌ Lỗi khi phân tích dữ liệu: " . $e->getMessage();
    }
}


/**
 * Cơ sở kiến thức y tế - Trả lời câu hỏi về thuốc
 */
function getKnowledgeBase($question) {
    $question = mb_strtolower($question, 'UTF-8');
    
    // Vitamin C
    if (preg_match('/(vitamin c|acid ascorbic)/i', $question)) {
        return "💊 <strong>VITAMIN C (ACID ASCORBIC)</strong>\n\n" .
               "<strong>🎯 Tác dụng chính:</strong>\n" .
               "• <strong>Tăng cường miễn dịch:</strong> Giúp cơ thể chống lại vi khuẩn, virus\n" .
               "• <strong>Chống oxy hóa:</strong> Bảo vệ tế bào khỏi tổn thương\n" .
               "• <strong>Sản xuất collagen:</strong> Giúp da khỏe, vết thương lành nhanh\n" .
               "• <strong>Hấp thu sắt:</strong> Giúp cơ thể hấp thu sắt tốt hơn\n" .
               "• <strong>Giảm mệt mỏi:</strong> Tăng năng lượng, giảm stress\n\n" .
               "<strong>💊 Liều dùng:</strong>\n" .
               "• Người lớn: 75-90mg/ngày\n" .
               "• Có thể dùng đến 2000mg/ngày khi cần\n" .
               "• Uống sau ăn để tránh kích ứng dạ dày\n\n" .
               "<strong>⚠️ Lưu ý:</strong>\n" .
               "• Dùng quá liều có thể gây tiêu chảy\n" .
               "• Người sỏi thận nên hạn chế\n" .
               "• Bảo quản nơi khô ráo, tránh ánh sáng\n\n" .
               "💡 Bạn muốn tìm Vitamin C trong kho? Hỏi: \"Tìm vitamin c\"";
    }
    
    // Paracetamol
    if (preg_match('/(paracetamol|acetaminophen)/i', $question)) {
        return "💊 <strong>PARACETAMOL (ACETAMINOPHEN)</strong>\n\n" .
               "<strong>🎯 Tác dụng:</strong>\n" .
               "• <strong>Hạ sốt:</strong> Giảm nhiệt độ cơ thể khi sốt\n" .
               "• <strong>Giảm đau:</strong> Đau đầu, đau răng, đau cơ, đau khớp\n" .
               "• <strong>An toàn:</strong> Ít tác dụng phụ hơn các thuốc khác\n\n" .
               "<strong>💊 Liều dùng:</strong>\n" .
               "• Người lớn: 500-1000mg mỗi lần\n" .
               "• Cách nhau 4-6 giờ\n" .
               "• Tối đa 4000mg/ngày\n" .
               "• Uống sau ăn\n\n" .
               "<strong>⚠️ Cảnh báo:</strong>\n" .
               "• KHÔNG dùng quá liều - gây tổn thương gan\n" .
               "• Người bệnh gan, thận cần thận trọng\n" .
               "• Không uống rượu khi dùng thuốc\n\n" .
               "💡 Tìm Paracetamol trong kho? Hỏi: \"Tìm paracetamol\"";
    }
    
    // Kháng sinh
    if (preg_match('/(kháng sinh|antibiotic|amoxicillin)/i', $question)) {
        return "💊 <strong>KHÁNG SINH (ANTIBIOTICS)</strong>\n\n" .
               "<strong>🎯 Kháng sinh là gì?</strong>\n" .
               "Thuốc dùng để diệt vi khuẩn gây bệnh. KHÔNG có tác dụng với virus (cảm cúm, COVID).\n\n" .
               "<strong>✅ Nguyên tắc sử dụng ĐÚNG:</strong>\n" .
               "1. <strong>Chỉ dùng khi bác sĩ kê đơn</strong>\n" .
               "2. <strong>Uống đủ liều, đủ ngày:</strong> Không tự ý ngừng khi thấy khỏe\n" .
               "3. <strong>Đúng giờ:</strong> Cách đều các liều trong ngày\n" .
               "4. <strong>Không chia sẻ:</strong> Mỗi người một bệnh khác nhau\n\n" .
               "<strong>❌ Hậu quả dùng SAI:</strong>\n" .
               "• Vi khuẩn kháng thuốc\n" .
               "• Bệnh khó chữa hơn\n" .
               "• Tốn kém, nguy hiểm\n\n" .
               "<strong>🔍 Các loại kháng sinh phổ biến:</strong>\n" .
               "• Amoxicillin: Nhiễm trùng đường hô hấp\n" .
               "• Azithromycin: Viêm họng, viêm phổi\n" .
               "• Ciprofloxacin: Nhiễm trùng đường tiết niệu\n\n" .
               "⚠️ <strong>Nhớ:</strong> Kháng sinh PHẢI có đơn bác sĩ!";
    }
    
    return null;
}

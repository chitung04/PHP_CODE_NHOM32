-- Nâng cấp hệ thống chat: Thêm quản lý cuộc trò chuyện

-- Bảng cuộc trò chuyện
CREATE TABLE IF NOT EXISTS chat_conversations (
    conversation_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) DEFAULT 'Cuộc trò chuyện mới',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_active (user_id, is_active),
    INDEX idx_updated (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cập nhật bảng chat_history: Thêm conversation_id
ALTER TABLE chat_history 
ADD COLUMN conversation_id INT NULL AFTER user_id,
ADD FOREIGN KEY (conversation_id) REFERENCES chat_conversations(conversation_id) ON DELETE CASCADE;

-- Tạo index cho conversation_id
ALTER TABLE chat_history 
ADD INDEX idx_conversation (conversation_id, created_at);

-- Tạo cuộc trò chuyện mặc định cho các chat cũ (nếu có)
INSERT INTO chat_conversations (user_id, title, created_at, updated_at)
SELECT DISTINCT user_id, 'Cuộc trò chuyện cũ', MIN(created_at), MAX(created_at)
FROM chat_history
WHERE conversation_id IS NULL
GROUP BY user_id;

-- Gán conversation_id cho các chat cũ
UPDATE chat_history ch
JOIN chat_conversations cc ON ch.user_id = cc.user_id
SET ch.conversation_id = cc.conversation_id
WHERE ch.conversation_id IS NULL;

/**
 * DuoPharma Chat
 * Trợ lý hỗ trợ quản lý hệ thống
 */

class DuoPharmaAI {
    constructor() {
        this.widget = null;
        this.button = null;
        this.window = null;
        this.messagesContainer = null;
        this.input = null;
        this.isDragging = false;
        this.hasMoved = false;
        this.mouseDownTime = 0;
        this.mouseDownX = 0;
        this.mouseDownY = 0;
        this.startX = 0;
        this.startY = 0;
        
        this.init();
    }
    
    init() {
        console.log('💬 Creating widget...');
        this.createWidget();
        console.log('💬 Attaching event listeners...');
        this.attachEventListeners();
        console.log('💬 Loading chat history...');
        this.loadChatHistory();
        console.log('💬 Showing welcome message...');
        this.showWelcomeMessage();
        console.log('✅ Chat ready!');
    }
    
    createWidget() {
        const widgetHTML = `
            <div id="ai-chatbot-widget">
                <div id="ai-chatbot-button" class="pulse-animation">
                    <span class="ai-icon">💬</span>
                    <span class="notification-badge">Chat</span>
                </div>
                
                <div id="ai-chatbot-window" style="display: none;">
                    <div class="ai-chatbot-header">
                        <div class="ai-header-left">
                            <div class="ai-avatar pulse-slow">💬</div>
                            <div class="ai-info">
                                <h5>DuoPharma Chat</h5>
                                <div class="ai-status">
                                    <span class="status-dot"></span>
                                    <span>Đang hoạt động</span>
                                </div>
                            </div>
                        </div>
                        <div class="ai-header-right">
                            <button id="ai-minimize-btn" title="Thu nhỏ">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <button id="ai-close-btn" title="Đóng">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="ai-quick-actions">
                        <button class="quick-btn" data-action="inventory">📦 Kiểm tra tồn kho</button>
                        <button class="quick-btn" data-action="expiry">⏰ Thuốc sắp hết hạn</button>
                        <button class="quick-btn" data-action="sales">💰 Doanh thu hôm nay</button>
                        <button class="quick-btn" data-action="history">📜 Lịch sử chat</button>
                        <button class="quick-btn" data-action="help">❓ Hướng dẫn</button>
                    </div>
                    
                    <div class="ai-chatbot-messages" id="ai-messages">
                        <!-- Messages will be added here -->
                    </div>
                    
                    <div id="ai-typing" class="ai-typing" style="display: none;">
                        <div class="typing-avatar">🤖</div>
                        <div class="typing-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    
                    <div class="ai-chatbot-input">
                        <button class="voice-btn" id="voice-btn" title="Ghi âm">
                            <i class="bi bi-mic-fill"></i>
                        </button>
                        <input type="text" id="ai-input" placeholder="Hỏi AI về bất cứ điều gì..." autocomplete="off">
                        <button class="send-btn" id="send-btn">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        console.log('📝 Inserting widget HTML...');
        document.body.insertAdjacentHTML('beforeend', widgetHTML);
        
        this.widget = document.getElementById('ai-chatbot-widget');
        this.button = document.getElementById('ai-chatbot-button');
        this.window = document.getElementById('ai-chatbot-window');
        this.messagesContainer = document.getElementById('ai-messages');
        this.input = document.getElementById('ai-input');
        
        console.log('✅ Widget created:', {
            widget: !!this.widget,
            button: !!this.button,
            window: !!this.window,
            messages: !!this.messagesContainer,
            input: !!this.input
        });
    }
    
    attachEventListeners() {
        // Draggable button - mousedown/mousemove/mouseup
        this.button.addEventListener('mousedown', this.dragStart.bind(this));
        document.addEventListener('mousemove', this.drag.bind(this));
        document.addEventListener('mouseup', this.dragEnd.bind(this));
        
        // Touch events for mobile
        this.button.addEventListener('touchstart', this.dragStart.bind(this));
        document.addEventListener('touchmove', this.drag.bind(this));
        document.addEventListener('touchend', this.dragEnd.bind(this));
        
        // Close/Minimize buttons
        document.getElementById('ai-close-btn').addEventListener('click', () => {
            this.closeWindow();
        });
        
        document.getElementById('ai-minimize-btn').addEventListener('click', () => {
            this.closeWindow();
        });
        
        // Send message
        document.getElementById('send-btn').addEventListener('click', () => {
            this.sendMessage();
        });
        
        this.input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });
        
        // Quick actions
        document.querySelectorAll('.quick-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const action = e.target.closest('.quick-btn').dataset.action;
                this.handleQuickAction(action);
            });
        });
        
        // Voice button (placeholder)
        document.getElementById('voice-btn').addEventListener('click', () => {
            this.addMessage('ai', 'Tính năng ghi âm đang được phát triển! 🎤');
        });
    }
    
    dragStart(e) {
        if (e.target === this.button || e.target.closest('#ai-chatbot-button')) {
            this.mouseDownTime = Date.now();
            
            if (e.type === 'touchstart') {
                this.mouseDownX = e.touches[0].clientX;
                this.mouseDownY = e.touches[0].clientY;
            } else {
                this.mouseDownX = e.clientX;
                this.mouseDownY = e.clientY;
            }
            
            // Get current position
            const rect = this.widget.getBoundingClientRect();
            this.startX = rect.left;
            this.startY = rect.top;
            
            this.hasMoved = false;
        }
    }
    
    drag(e) {
        if (this.mouseDownTime > 0) {
            let currentMouseX, currentMouseY;
            
            if (e.type === 'touchmove') {
                currentMouseX = e.touches[0].clientX;
                currentMouseY = e.touches[0].clientY;
            } else {
                currentMouseX = e.clientX;
                currentMouseY = e.clientY;
            }
            
            // Calculate distance moved
            const deltaX = currentMouseX - this.mouseDownX;
            const deltaY = currentMouseY - this.mouseDownY;
            const distance = Math.sqrt(deltaX * deltaX + deltaY * deltaY);
            
            // If moved more than 5px, start dragging
            if (distance > 5) {
                if (!this.isDragging) {
                    console.log('🎯 Start dragging...');
                    this.isDragging = true;
                    this.button.style.cursor = 'grabbing';
                    // Change to absolute positioning for dragging
                    this.widget.style.position = 'fixed';
                }
                
                this.hasMoved = true;
                e.preventDefault();
                
                // Calculate new position
                const newX = this.startX + deltaX;
                const newY = this.startY + deltaY;
                
                // Keep within viewport bounds
                const maxX = window.innerWidth - this.widget.offsetWidth;
                const maxY = window.innerHeight - this.widget.offsetHeight;
                
                const boundedX = Math.max(0, Math.min(newX, maxX));
                const boundedY = Math.max(0, Math.min(newY, maxY));
                
                // Update position using left/top instead of transform
                this.widget.style.left = boundedX + 'px';
                this.widget.style.top = boundedY + 'px';
                this.widget.style.right = 'auto';
                this.widget.style.bottom = 'auto';
            }
        }
    }
    
    dragEnd(e) {
        if (this.mouseDownTime > 0) {
            const mouseUpTime = Date.now();
            const holdDuration = mouseUpTime - this.mouseDownTime;
            
            // If didn't move and was a quick click (< 200ms), toggle window
            if (!this.hasMoved && holdDuration < 200) {
                console.log('👆 Click detected - toggle window');
                this.toggleWindow();
            } else if (this.isDragging) {
                console.log('✅ Drag completed');
            }
            
            // Reset states
            this.isDragging = false;
            this.hasMoved = false;
            this.mouseDownTime = 0;
            this.button.style.cursor = 'move';
        }
    }
    
    setTranslate(xPos, yPos, el) {
        // Not used anymore, kept for compatibility
    }
    
    toggleWindow() {
        if (this.window.style.display === 'none') {
            this.openWindow();
        } else {
            this.closeWindow();
        }
    }
    
    openWindow() {
        this.window.style.display = 'flex';
        this.button.classList.add('pulse-once');
        this.input.focus();
        
        // Remove pulse animation when opened
        this.button.classList.remove('pulse-animation');
    }
    
    closeWindow() {
        this.window.style.display = 'none';
        this.button.classList.add('pulse-animation');
    }
    
    showWelcomeMessage() {
        // Chỉ hiển thị welcome nếu chưa có lịch sử
        if (this.messagesContainer.children.length === 0) {
            setTimeout(() => {
                this.addMessage('ai', `Xin chào! 👋 Tôi là <strong>DuoPharma Chat</strong>, trợ lý của bạn.

Tôi có thể giúp bạn:
• 📊 Tra cứu thông tin thuốc, tồn kho
• 💰 Thống kê doanh thu, báo cáo
• ⏰ Cảnh báo thuốc hết hạn
• 📦 Quản lý lô thuốc, nhập kho
• 👥 Quản lý người dùng, nhà cung cấp
• ❓ Hướng dẫn sử dụng hệ thống

Hãy hỏi tôi bất cứ điều gì! 🚀`);
            }, 1000);
        }
    }
    
    addMessage(type, content, scroll = true) {
        const messageHTML = `
            <div class="ai-message ${type === 'user' ? 'user-message' : ''}">
                <div class="message-avatar ${type === 'user' ? 'user-avatar' : ''}">
                    ${type === 'user' ? '👤' : '💬'}
                </div>
                <div class="message-content">
                    ${content}
                </div>
            </div>
        `;
        
        this.messagesContainer.insertAdjacentHTML('beforeend', messageHTML);
        if (scroll) {
            this.scrollToBottom();
        }
    }
    
    showTyping() {
        document.getElementById('ai-typing').style.display = 'flex';
        this.scrollToBottom();
    }
    
    hideTyping() {
        document.getElementById('ai-typing').style.display = 'none';
    }
    
    scrollToBottom() {
        this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
    }
    
    async sendMessage() {
        const message = this.input.value.trim();
        
        if (!message) return;
        
        // Add user message
        this.addMessage('user', message);
        this.input.value = '';
        
        // Show typing indicator
        this.showTyping();
        
        try {
            // Send to AI backend - use BASE_URL
            const baseUrl = window.BASE_URL || '';
            const url = baseUrl + '/ajax/ai_chatbot.php';
            console.log('🔗 Calling URL:', url);
            
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    message: message
                })
            });
            
            // Check if response is ok
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            // Get response text first
            const responseText = await response.text();
            console.log('Response text:', responseText);
            
            // Try to parse as JSON
            let data;
            try {
                data = JSON.parse(responseText);
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response was:', responseText);
                throw new Error('Server trả về dữ liệu không hợp lệ. Kiểm tra Console để xem chi tiết.');
            }
            
            // Hide typing
            this.hideTyping();
            
            if (data.success) {
                this.addMessage('ai', data.response);
            } else {
                this.addMessage('ai', '❌ ' + (data.response || 'Đã có lỗi xảy ra'));
            }
        } catch (error) {
            this.hideTyping();
            console.error('AI Error:', error);
            this.addMessage('ai', '❌ ' + error.message);
        }
    }
    
    handleQuickAction(action) {
        const actions = {
            'inventory': 'Cho tôi xem tình trạng tồn kho hiện tại',
            'expiry': 'Có thuốc nào sắp hết hạn không?',
            'sales': 'Doanh thu hôm nay là bao nhiêu?',
            'history': null, // Xử lý riêng
            'help': 'Hướng dẫn tôi sử dụng hệ thống'
        };
        
        if (action === 'history') {
            this.showChatHistory();
            return;
        }
        
        this.input.value = actions[action];
        this.sendMessage();
    }
    
    async loadChatHistory() {
        try {
            const baseUrl = window.BASE_URL || '';
            const response = await fetch(baseUrl + '/ajax/get_chat_history.php?limit=10');
            
            if (!response.ok) return;
            
            const data = await response.json();
            
            if (data.success && data.history && data.history.length > 0) {
                // Xóa welcome message cũ
                this.messagesContainer.innerHTML = '';
                
                // Hiển thị lịch sử
                data.history.forEach(chat => {
                    this.addMessage('user', chat.message, false);
                    this.addMessage('ai', chat.response, false);
                });
            }
        } catch (error) {
            console.log('Could not load chat history:', error);
        }
    }
    
    showChatHistory() {
        this.addMessage('ai', `📜 <strong>LỊCH SỬ CHAT</strong>

Lịch sử 10 cuộc trò chuyện gần nhất đã được tải khi bạn mở chatbot.

💡 <strong>Mẹo:</strong>
• Lịch sử được lưu tự động
• Mỗi lần mở chatbot sẽ hiển thị lại
• Bạn có thể tiếp tục hỏi bất cứ lúc nào!

Bạn muốn hỏi gì tiếp không? 😊`);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('💬 Chat: Initializing...');
    try {
        window.duoPharmaAI = new DuoPharmaAI();
        console.log('✅ Chat: Initialized successfully!');
    } catch (error) {
        console.error('❌ Chat: Initialization failed!', error);
    }
});

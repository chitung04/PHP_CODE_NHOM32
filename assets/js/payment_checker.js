/**
 * Payment Status Checker
 * Tự động kiểm tra trạng thái thanh toán mỗi 3 giây
 */

let paymentCheckInterval = null;
let paymentCheckCount = 0;
const MAX_CHECK_COUNT = 200; // 200 lần x 3 giây = 10 phút

/**
 * Bắt đầu kiểm tra thanh toán
 */
function startPaymentCheck(invoiceId) {
    console.log('Bắt đầu kiểm tra thanh toán cho invoice:', invoiceId);
    
    // Hiển thị thông báo đang chờ
    showPaymentWaiting();
    
    // Reset counter
    paymentCheckCount = 0;
    
    // Dừng interval cũ nếu có
    if (paymentCheckInterval) {
        clearInterval(paymentCheckInterval);
    }
    
    // Kiểm tra ngay lần đầu
    checkPaymentStatus(invoiceId);
    
    // Kiểm tra mỗi 3 giây
    paymentCheckInterval = setInterval(function() {
        paymentCheckCount++;
        
        if (paymentCheckCount >= MAX_CHECK_COUNT) {
            // Timeout sau 10 phút
            stopPaymentCheck();
            showPaymentTimeout();
            return;
        }
        
        checkPaymentStatus(invoiceId);
    }, 3000);
}

/**
 * Dừng kiểm tra thanh toán
 */
function stopPaymentCheck() {
    if (paymentCheckInterval) {
        clearInterval(paymentCheckInterval);
        paymentCheckInterval = null;
    }
    paymentCheckCount = 0;
}

/**
 * Kiểm tra trạng thái thanh toán qua AJAX
 */
function checkPaymentStatus(invoiceId) {
    fetch('ajax/check_payment_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'invoice_id=' + invoiceId
    })
    .then(response => response.json())
    .then(data => {
        console.log('Payment check response:', data);
        
        if (data.success && data.paid) {
            // Thanh toán thành công!
            stopPaymentCheck();
            showPaymentSuccess(data);
            
            // Chuyển hướng sau 2 giây
            setTimeout(function() {
                window.location.href = 'index.php?page=invoices&action=view&id=' + invoiceId;
            }, 2000);
        } else {
            // Cập nhật thông báo đang chờ
            updatePaymentWaiting(paymentCheckCount);
        }
    })
    .catch(error => {
        console.error('Payment check error:', error);
    });
}

/**
 * Hiển thị thông báo đang chờ thanh toán
 */
function showPaymentWaiting() {
    const container = document.getElementById('payment-status-container');
    if (!container) return;
    
    container.innerHTML = `
        <div class="alert alert-info text-center" id="payment-waiting-alert">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Đang chờ...</span>
            </div>
            <h5><i class="bi bi-clock-history me-2"></i>Đang chờ thanh toán...</h5>
            <p class="mb-0">Vui lòng quét mã QR và chuyển khoản. Hệ thống sẽ tự động xác nhận.</p>
            <small class="text-muted" id="payment-check-counter">Đã kiểm tra: 0 lần</small>
        </div>
    `;
}

/**
 * Cập nhật số lần kiểm tra
 */
function updatePaymentWaiting(count) {
    const counter = document.getElementById('payment-check-counter');
    if (counter) {
        const seconds = count * 3;
        counter.textContent = `Đã kiểm tra: ${count} lần (${seconds} giây)`;
    }
}

/**
 * Hiển thị thông báo thanh toán thành công
 */
function showPaymentSuccess(data) {
    const container = document.getElementById('payment-status-container');
    if (!container) return;
    
    // Hiệu ứng confetti (optional)
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
    
    container.innerHTML = `
        <div class="alert alert-success text-center animate__animated animate__bounceIn">
            <div class="mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-success mb-3">
                <i class="bi bi-check-circle me-2"></i>✅ ĐÃ NHẬN TIỀN!
            </h4>
            <h5 class="mb-3">Thanh toán thành công!</h5>
            <p class="mb-2"><strong>Số tiền:</strong> ${formatNumber(data.amount_paid)}đ</p>
            <p class="mb-3"><strong>Phương thức:</strong> ${getPaymentMethodName(data.payment_method)}</p>
            <div class="spinner-border spinner-border-sm text-success me-2" role="status"></div>
            <small class="text-muted">Đang chuyển hướng đến hóa đơn...</small>
        </div>
    `;
}

/**
 * Hiển thị thông báo timeout
 */
function showPaymentTimeout() {
    const container = document.getElementById('payment-status-container');
    if (!container) return;
    
    container.innerHTML = `
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Hết thời gian chờ</h5>
            <p>Chưa nhận được xác nhận thanh toán. Vui lòng kiểm tra lại hoặc liên hệ nhân viên.</p>
            <button class="btn btn-primary" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-2"></i>Kiểm tra lại
            </button>
        </div>
    `;
}

/**
 * Format số tiền
 */
function formatNumber(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}

/**
 * Lấy tên phương thức thanh toán
 */
function getPaymentMethodName(method) {
    const methods = {
        'cash': 'Tiền mặt',
        'bank_transfer': 'Chuyển khoản',
        'payos': 'PayOS - Chuyển khoản tự động'
    };
    return methods[method] || method;
}

// Export functions
window.startPaymentCheck = startPaymentCheck;
window.stopPaymentCheck = stopPaymentCheck;

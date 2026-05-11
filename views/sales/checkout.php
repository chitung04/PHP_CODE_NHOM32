<?php
if (!defined('DB_HOST')) {
    die('Direct access not permitted');
}

$pageTitle = $pageTitle ?? 'Thanh toán';
require_once 'views/layouts/header.php';
?>

<div class="container-fluid checkout-page">
    <style>
        /* Màu trắng sữa cho trang checkout */
        .checkout-page .card {
            background: #fffef9 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: 1px solid #e0e0e0 !important;
        }
        
        .checkout-page .card-body {
            background: #fffef9 !important;
        }
        
        .checkout-page .table {
            background: #ffffff !important;
            backdrop-filter: none !important;
        }
        
        .checkout-page .table thead th {
            background: #f8f9fa !important;
            backdrop-filter: none !important;
        }
        
        .checkout-page .table tbody tr {
            background: #ffffff !important;
        }
        
        .checkout-page .payment-method-card {
            background: #ffffff !important;
            backdrop-filter: none !important;
        }
        
        /* QR Code container responsive */
        @media (max-width: 767px) {
            .checkout-page .order-md-2 {
                order: 1 !important;
            }
            .checkout-page .order-md-1 {
                order: 2 !important;
            }
        }
        
        /* Fix quick amount buttons overflow */
        #quickAmountButtons {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 100%;
        }
        
        #quickAmountButtons .btn {
            flex: 0 0 auto;
            white-space: nowrap;
            font-size: 0.875rem;
            padding: 0.25rem 0.75rem;
        }
        
        /* Responsive cho mobile */
        @media (max-width: 576px) {
            #quickAmountButtons .btn {
                font-size: 0.75rem;
                padding: 0.2rem 0.5rem;
            }
        }
    </style>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-cash-register"></i> Thanh toán đơn hàng
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Thông tin đơn hàng -->
                    <div class="invoice-info mb-4">
                        <h5>Đơn hàng: <?= htmlspecialchars($invoice['invoice_number']) ?></h5>
                        <p class="text-muted">Ngày: <?= $invoice['created_at'] ? date('d/m/Y H:i', strtotime($invoice['created_at'])) : '-' ?></p>
                    </div>

                    <!-- Chi tiết sản phẩm -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên thuốc</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $stt = 1;
                                foreach ($details as $item): 
                                ?>
                                <tr>
                                    <td><?= $stt++ ?></td>
                                    <td><?= htmlspecialchars($item['medicine_name']) ?></td>
                                    <td><?= number_format($item['unit_price'], 0, ',', '.') ?>đ</td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Tổng tiền:</strong></td>
                                    <td><strong><?= number_format($invoice['total_amount'], 0, ',', '.') ?>đ</strong></td>
                                </tr>
                                <?php if ($invoice['discount'] > 0): ?>
                                <tr>
                                    <td colspan="4" class="text-end">Chiết khấu:</td>
                                    <td class="text-danger">-<?= number_format($invoice['discount'], 0, ',', '.') ?>đ</td>
                                </tr>
                                <?php endif; ?>
                                <tr class="table-success">
                                    <td colspan="4" class="text-end"><strong>Thành tiền:</strong></td>
                                    <td><strong class="text-success"><?= number_format($invoice['final_amount'], 0, ',', '.') ?>đ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Form thanh toán -->
                    <form id="paymentForm" method="POST" action="index.php?page=sales&action=complete">
                        <input type="hidden" name="invoice_id" value="<?= $invoice['invoice_id'] ?>">
                        
                        <!-- Chọn hình thức thanh toán -->
                        <div class="mb-4">
                            <h5 class="mb-3">Chọn hình thức thanh toán:</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="payment-method-card" onclick="selectPaymentMethod('cash', this)">
                                        <input type="radio" name="payment_method" id="payment_cash" value="cash" checked>
                                        <label for="payment_cash" class="payment-label">
                                            <i class="fas fa-money-bill-wave fa-3x text-success mb-2"></i>
                                            <h5>Tiền mặt</h5>
                                            <p class="text-muted">Thanh toán trực tiếp</p>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="payment-method-card" onclick="selectPaymentMethod('bank_transfer', this)">
                                        <input type="radio" name="payment_method" id="payment_bank" value="bank_transfer">
                                        <label for="payment_bank" class="payment-label">
                                            <i class="fas fa-qrcode fa-3x text-primary mb-2"></i>
                                            <h5>Chuyển khoản</h5>
                                            <p class="text-muted">Quét mã QR ngân hàng</p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Thanh toán tiền mặt -->
                        <div id="cashPaymentSection" class="payment-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Số tiền cần thanh toán:</label>
                                        <input type="text" class="form-control form-control-lg text-end" 
                                               value="<?= number_format($invoice['final_amount'], 0, ',', '.') ?>đ" 
                                               readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Số tiền khách đưa: <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control form-control-lg text-end" 
                                               id="amountPaid" name="amount_paid" 
                                               min="0"
                                               step="1"
                                               placeholder="Nhập số tiền"
                                               required>
                                        <div class="mt-2">
                                            <small class="text-muted">Gợi ý:</small>
                                            <div class="btn-group btn-group-sm" role="group" id="quickAmountButtons">
                                                <!-- Buttons will be generated by JavaScript -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info" id="changeDisplay" style="display: none;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h5 class="mb-0">
                                                    <i class="fas fa-hand-holding-usd"></i> 
                                                    <span id="changeLabel">Tiền thừa trả khách:</span>
                                                </h5>
                                            </div>
                                            <div>
                                                <h4 class="mb-0">
                                                    <strong id="changeAmount">0đ</strong>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Thanh toán chuyển khoản -->
                        <div id="bankTransferSection" class="payment-section" style="display: none;">
                            <div class="row">
                                <!-- Mã QR bên phải -->
                                <div class="col-md-6 order-md-2 mb-4">
                                    <div class="qr-code-container d-flex justify-content-end">
                                        <div id="bankQRCode" class="border p-4 bg-white rounded shadow-sm" style="background: #fffef9 !important; max-width: 450px;">
                                            <!-- Logo ngân hàng -->
                                            <div class="d-flex justify-content-center align-items-center mb-3">
                                                <div class="me-3">
                                                    <span style="color: #ED1C24; font-weight: bold; font-size: 28px;">VIETQR</span>
                                                </div>
                                                <div>
                                                    <span style="color: #0066B3; font-weight: bold; font-size: 28px;">MB</span>
                                                </div>
                                            </div>
                                            
                                            <!-- QR Code Image với số tiền -->
                                            <div class="qr-image mb-3">
                                                <?php
                                                // Tạo QR Code VietQR với số tiền - Format mới
                                                $bankCode = 'MB';
                                                $accountNumber = '0398266899';
                                                $accountName = 'DO CHI TUNG';
                                                $amount = (int)$invoice['final_amount'];
                                                $description = $invoice['invoice_number'];
                                                
                                                // URL VietQR chuẩn với template print
                                                $qrUrl = sprintf(
                                                    'https://img.vietqr.io/image/%s-%s-print.jpg?amount=%d&addInfo=%s&accountName=%s',
                                                    $bankCode,
                                                    $accountNumber,
                                                    $amount,
                                                    urlencode($description),
                                                    urlencode($accountName)
                                                );
                                                ?>
                                                <div class="text-center mb-3">
                                                    <div class="badge bg-success mb-2" style="font-size: 18px; padding: 12px 24px;">
                                                        Số tiền: <strong><?= number_format($amount, 0, ',', '.') ?>đ</strong>
                                                    </div>
                                                </div>
                                                
                                                <img src="<?= $qrUrl ?>" 
                                                     alt="QR Code Chuyển khoản" 
                                                     class="qr-code-image"
                                                     style="width: 100%; max-width: 380px; height: auto; border: 4px solid #ddd; border-radius: 12px; display: block; margin: 0 auto;"
                                                     onload="console.log('QR loaded successfully');"
                                                     onerror="console.error('QR load failed:', this.src); alert('QR Code không tải được!');">
                                                
                                                <!-- Nút tải lại QR -->
                                                <div class="text-center mt-3">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.querySelector('.qr-code-image').src = document.querySelector('.qr-code-image').src + '&t=' + Date.now()">
                                                        <i class="bi bi-arrow-clockwise"></i> Tải lại QR
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Logo VietQR services -->
                                            <div class="d-flex justify-content-center align-items-center mt-3 gap-2">
                                                <small class="text-muted">
                                                    <span style="color: #ED1C24; font-weight: bold;">VietQR</span>Pay | 
                                                    <span style="color: #ED1C24; font-weight: bold;">VietQR</span>Global | 
                                                    <span style="color: #0066B3; font-weight: bold;">napas 24/7</span>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Thông tin bên trái/dưới -->
                                <div class="col-md-6 order-md-1">
                                    <!-- Thông tin tài khoản -->
                                    <div class="card mb-3" style="background: #fffef9 !important; border: 1px solid #e0e0e0;">
                                        <div class="card-header" style="background: #f8f9fa !important;">
                                            <h6 class="mb-0"><i class="bi bi-bank me-2"></i>Thông tin chuyển khoản</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless mb-0">
                                                <tr>
                                                    <td width="150"><strong>Ngân hàng:</strong></td>
                                                    <td><span style="color: #0066B3; font-weight: bold;">MB Bank</span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Chủ tài khoản:</strong></td>
                                                    <td><strong>DO CHI TUNG</strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Số điện thoại:</strong></td>
                                                    <td>0398266899</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Số tiền:</strong></td>
                                                    <td><span class="text-success fw-bold"><?= number_format($amount, 0, ',', '.') ?>đ</span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Nội dung:</strong></td>
                                                    <td><code><?= htmlspecialchars($description) ?></code></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <!-- Xác nhận thanh toán -->
                                    <div class="alert alert-success" id="manual-confirm-section" style="background: #d1f2eb !important; border: 1px solid #a3e4d7;">
                                        <h6><i class="bi bi-check-circle-fill me-2"></i>Xác nhận thanh toán</h6>
                                        <p class="mb-3">Sau khi kiểm tra và xác nhận đã nhận được tiền chuyển khoản, click nút bên dưới.</p>
                                        
                                        <div class="text-center">
                                            <button type="button" class="btn btn-success btn-lg" id="confirmBankBtn" onclick="confirmBankTransferManual()">
                                                <i class="bi bi-check-circle me-2"></i>Đã thanh toán
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4" id="payment-buttons">
                            <a href="index.php?page=sales" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            <!-- Nút chỉ hiện khi thanh toán tiền mặt -->
                            <button type="submit" class="btn btn-success btn-lg" id="completePaymentBtn" style="display: none;">
                                <i class="fas fa-check-circle"></i> Hoàn tất thanh toán
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar thông tin -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <label>Nhân viên:</label>
                        <p><?= htmlspecialchars($_SESSION['full_name']) ?></p>
                    </div>
                    <div class="info-item">
                        <label>Thời gian:</label>
                        <p><?= date('d/m/Y H:i:s') ?></p>
                    </div>
                    <div class="info-item">
                        <label>Số lượng sản phẩm:</label>
                        <p><?= count($details) ?> mặt hàng</p>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-warning">
                    <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Lưu ý</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Kiểm tra kỹ thông tin trước khi hoàn tất</li>
                        <li>Sau khi thanh toán, tồn kho sẽ được cập nhật tự động</li>
                        <li>Hóa đơn có thể in lại sau khi hoàn tất</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-method-card {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    height: 100%;
}

.payment-method-card:hover {
    border-color: #007bff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.payment-method-card.active {
    border-color: #007bff;
    background-color: #e7f3ff;
}

.payment-method-card input[type="radio"] {
    display: none;
}

.payment-label {
    cursor: pointer;
    margin: 0;
    width: 100%;
}

.qr-code-container {
    margin: 20px 0;
}

.info-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-item label {
    font-weight: bold;
    color: #666;
    margin-bottom: 5px;
}

.info-item p {
    margin: 0;
    font-size: 1.1em;
}

/* Ensure buttons are clickable */
#completePaymentBtn {
    position: relative;
    z-index: 10;
    pointer-events: auto !important;
}

#completePaymentBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Fix form elements */
#paymentForm {
    position: relative;
    z-index: 5;
}

.payment-method-card {
    position: relative;
    z-index: 6;
}

/* FORCE hiển thị nút xác nhận - KHÔNG BAO GIỜ ẨN */
#manual-confirm-section {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}

#confirmBankBtn {
    display: inline-block !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

#confirmBankBtn:disabled {
    opacity: 0.6 !important;
    cursor: not-allowed !important;
}
</style>

<script>
const finalAmount = <?= $invoice['final_amount'] ?>;
const invoiceId = <?= $invoice['invoice_id'] ?>;

// Chọn hình thức thanh toán
function selectPaymentMethod(method, element) {
    console.log('Selecting payment method:', method);
    
    // Update radio buttons
    document.getElementById('payment_cash').checked = (method === 'cash');
    document.getElementById('payment_bank').checked = (method === 'bank_transfer');
    
    // Update card styles
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('active');
    });
    
    // Add active class to clicked element
    if (element) {
        element.classList.add('active');
    } else {
        // Fallback: find the correct card
        const targetCard = method === 'cash' ? 
            document.querySelector('.payment-method-card:first-child') :
            document.querySelector('.payment-method-card:last-child');
        if (targetCard) targetCard.classList.add('active');
    }
    
    // Show/hide sections
    const cashSection = document.getElementById('cashPaymentSection');
    const bankSection = document.getElementById('bankTransferSection');
    const amountPaidInput = document.getElementById('amountPaid');
    const confirmBankCheckbox = document.getElementById('confirmBankTransfer');
    const completeBtn = document.getElementById('completePaymentBtn');
    
    if (method === 'cash') {
        cashSection.style.display = 'block';
        bankSection.style.display = 'none';
        amountPaidInput.required = true;
        amountPaidInput.value = ''; // Clear value for manual input
        
        // Hiện nút hoàn tất cho tiền mặt
        if (completeBtn) completeBtn.style.display = 'inline-block';
    } else {
        cashSection.style.display = 'none';
        bankSection.style.display = 'block';
        amountPaidInput.required = false;
        
        // Ẩn nút hoàn tất cho chuyển khoản (xác nhận thủ công)
        if (completeBtn) completeBtn.style.display = 'none';
        
        // Set amount_paid = final_amount cho bank transfer
        amountPaidInput.value = finalAmount;
        
        console.log('Đã chọn chuyển khoản - nút "Đã thanh toán" sẽ hiển thị');
    }
}

// Tính tiền thừa
document.getElementById('amountPaid')?.addEventListener('input', function() {
    const amountPaid = parseFloat(this.value) || 0;
    const change = amountPaid - finalAmount;
    
    const changeDisplay = document.getElementById('changeDisplay');
    const changeAmount = document.getElementById('changeAmount');
    const changeLabel = document.getElementById('changeLabel');
    
    if (amountPaid > 0) {
        if (change >= 0) {
            changeLabel.innerHTML = '<i class="fas fa-hand-holding-usd"></i> Tiền thừa trả khách:';
            changeAmount.textContent = new Intl.NumberFormat('vi-VN').format(change) + 'đ';
            changeDisplay.style.display = 'block';
            changeDisplay.classList.remove('alert-danger', 'alert-warning');
            changeDisplay.classList.add('alert-info');
        } else {
            const shortage = Math.abs(change);
            changeLabel.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Còn thiếu:';
            changeAmount.textContent = new Intl.NumberFormat('vi-VN').format(shortage) + 'đ';
            changeDisplay.style.display = 'block';
            changeDisplay.classList.remove('alert-info', 'alert-warning');
            changeDisplay.classList.add('alert-danger');
        }
    } else {
        changeDisplay.style.display = 'none';
    }
});

// Validate form trước khi submit
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    console.log('Form submit triggered');
    
    const paymentMethodElement = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethodElement) {
        e.preventDefault();
        alert('Vui lòng chọn hình thức thanh toán!');
        return false;
    }
    
    const paymentMethod = paymentMethodElement.value;
    console.log('Payment method:', paymentMethod);
    
    if (paymentMethod === 'cash') {
        const amountPaidInput = document.getElementById('amountPaid');
        const amountPaid = parseFloat(amountPaidInput.value) || 0;
        
        console.log('Amount paid:', amountPaid, 'Final amount:', finalAmount);
        
        if (amountPaid <= 0) {
            e.preventDefault();
            alert('Vui lòng nhập số tiền khách đưa!');
            amountPaidInput.focus();
            return false;
        }
        
        if (amountPaid < finalAmount) {
            const shortage = finalAmount - amountPaid;
            const confirmMsg = 'Số tiền khách đưa còn thiếu ' + new Intl.NumberFormat('vi-VN').format(shortage) + 'đ.\n\nBạn có chắc muốn tiếp tục?';
            if (!confirm(confirmMsg)) {
                e.preventDefault();
                amountPaidInput.focus();
                return false;
            }
        }
    } else if (paymentMethod === 'bank_transfer') {
        // Set amount_paid = final_amount cho bank transfer
        document.getElementById('amountPaid').value = finalAmount;
        
        // Không cần confirm cho bank transfer (tự động)
    }
    
    // Confirm trước khi hoàn tất
    const confirmMessage = paymentMethod === 'cash' ? 
        'Xác nhận hoàn tất thanh toán bằng tiền mặt?' :
        'Xác nhận hoàn tất thanh toán bằng chuyển khoản?';
        
    if (!confirm(confirmMessage)) {
        e.preventDefault();
        return false;
    }
    
    // Disable submit button để tránh double submit
    const submitBtn = document.getElementById('completePaymentBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
    
    console.log('Form validation passed, submitting...');
    return true;
});

// Set active cho payment method đầu tiên khi trang load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing payment method');
    
    // Set active cho cash payment (default)
    selectPaymentMethod('cash', document.querySelector('.payment-method-card:first-child'));
    
    // Tạo các nút gợi ý số tiền
    generateQuickAmountButtons();
    
    // Hiện nút hoàn tất cho tiền mặt (mặc định)
    document.getElementById('completePaymentBtn').style.display = 'inline-block';
    
    console.log('Payment form initialized');
    
    // DEBUG: Bảo vệ nút "Đã thanh toán" khỏi bị ẩn
    setInterval(function() {
        const btn = document.getElementById('confirmBankBtn');
        const section = document.getElementById('manual-confirm-section');
        
        if (btn) {
            const btnDisplay = window.getComputedStyle(btn).display;
            const btnOpacity = window.getComputedStyle(btn).opacity;
            const btnVisibility = window.getComputedStyle(btn).visibility;
            
            if (btnDisplay === 'none' || btnOpacity === '0' || btnVisibility === 'hidden') {
                console.warn('⚠️ NÚT BỊ ẨN! Display:', btnDisplay, 'Opacity:', btnOpacity, 'Visibility:', btnVisibility);
                btn.style.setProperty('display', 'inline-block', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.style.setProperty('visibility', 'visible', 'important');
                console.log('✅ Đã force hiển thị lại nút');
            }
        }
        
        if (section) {
            const sectionDisplay = window.getComputedStyle(section).display;
            if (sectionDisplay === 'none') {
                console.warn('⚠️ SECTION BỊ ẨN!');
                section.style.setProperty('display', 'block', 'important');
            }
        }
    }, 500); // Kiểm tra mỗi 0.5 giây
});

// Tạo các nút gợi ý số tiền
function generateQuickAmountButtons() {
    const container = document.getElementById('quickAmountButtons');
    if (!container) return;
    
    // Làm tròn lên đến bội số của 10,000
    const roundedAmount = Math.ceil(finalAmount / 10000) * 10000;
    
    // Tạo các mức tiền gợi ý
    const suggestions = [
        finalAmount, // Số tiền chính xác
        roundedAmount, // Làm tròn lên 10k
        roundedAmount + 10000, // +10k
        roundedAmount + 20000, // +20k
        roundedAmount + 50000, // +50k
    ];
    
    // Loại bỏ trùng lặp và sắp xếp
    const uniqueSuggestions = [...new Set(suggestions)].sort((a, b) => a - b);
    
    // Tạo buttons
    container.innerHTML = '';
    uniqueSuggestions.forEach(amount => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-primary btn-sm me-1 mb-1';
        btn.style.whiteSpace = 'nowrap';
        btn.textContent = new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
        btn.onclick = function() {
            document.getElementById('amountPaid').value = amount;
            document.getElementById('amountPaid').dispatchEvent(new Event('input'));
        };
        container.appendChild(btn);
    });
}

// Xác nhận chuyển khoản thủ công
function confirmBankTransferManual() {
    const btn = document.getElementById('confirmBankBtn');
    if (!btn) {
        alert('Không tìm thấy nút xác nhận!');
        return;
    }
    
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang xử lý...';
    
    // Gọi API hoàn tất thanh toán
    fetch('ajax/confirm_payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'invoice_id=' + invoiceId + '&amount=' + finalAmount
    })
    .then(response => {
        // Đọc response as text trước để debug
        return response.text().then(text => {
            console.log('Raw response:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response text:', text);
                throw new Error('Server trả về không phải JSON: ' + text.substring(0, 100));
            }
        });
    })
    .then(data => {
        console.log('Confirm bank transfer response:', data);
        
        if (data.success) {
            // Hiển thị thông báo thành công
            btn.className = 'btn btn-success btn-lg';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>✅ Thành công!';
            
            // Chuyển hướng ngay lập tức
            window.location.href = 'index.php?page=invoices&action=view&id=' + invoiceId;
        } else {
            alert('❌ Lỗi: ' + data.message);
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    })
    .catch(error => {
        console.error('Confirm bank transfer error:', error);
        alert('❌ Lỗi: ' + error.message);
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}

// Test kiểm tra thanh toán thủ công
function testPaymentCheck() {
    console.log('Testing payment check for invoice:', invoiceId);
    
    fetch('ajax/check_payment_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'invoice_id=' + invoiceId
    })
    .then(response => response.json())
    .then(data => {
        console.log('Test payment check response:', data);
        alert('Kết quả kiểm tra:\n\n' + JSON.stringify(data, null, 2));
        
        if (data.success && data.paid) {
            showPaymentSuccess(data);
            setTimeout(function() {
                window.location.href = 'index.php?page=invoices&action=view&id=' + invoiceId;
            }, 2000);
        }
    })
    .catch(error => {
        console.error('Test payment check error:', error);
        alert('Lỗi: ' + error.message);
    });
}

// Tạo PayOS Payment Link
function createPayOSPayment() {
    const btn = document.getElementById('createPayOSPaymentBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang tạo...';
    
    fetch('ajax/create_payos_payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'invoice_id=' + invoiceId
    })
    .then(response => response.json())
    .then(data => {
        console.log('Create PayOS payment response:', data);
        
        if (data.success) {
            // Ẩn nút tạo
            document.getElementById('create-payment-section').style.display = 'none';
            
            // Hiển thị QR code và link
            const container = document.getElementById('payos-qr-container');
            container.style.display = 'block';
            container.innerHTML = `
                <div class="text-center">
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Đã tạo link thanh toán thành công!</strong>
                    </div>
                    
                    ${data.qr_code ? `
                        <div class="mb-3">
                            <h5>Quét mã QR để thanh toán:</h5>
                            <img src="${data.qr_code}" alt="PayOS QR Code" 
                                 style="width: 300px; height: auto; border: 3px solid #ddd; border-radius: 8px;">
                        </div>
                    ` : ''}
                    
                    <div class="mb-3">
                        <h5>Hoặc click link bên dưới:</h5>
                        <a href="${data.payment_url}" target="_blank" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Mở trang thanh toán
                        </a>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Sau khi thanh toán xong, click nút "Xác nhận đã nhận tiền" bên dưới!
                    </div>
                </div>
            `;
            
            // KHÔNG tự động kiểm tra - dùng xác nhận thủ công
        } else {
            alert('Lỗi: ' + data.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-qr-code-scan me-2"></i>Tạo QR PayOS';
        }
    })
    .catch(error => {
        console.error('Create PayOS payment error:', error);
        alert('Lỗi: ' + error.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-qr-code-scan me-2"></i>Tạo QR PayOS';
    });
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>

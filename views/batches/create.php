<?php require_once 'views/layouts/header.php'; ?>

<div class="mb-4">
    <h2><i class="bi bi-plus-circle me-2"></i>Nhập lô thuốc mới</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="index.php?page=batches&action=store">
                    <div class="mb-3">
                        <label class="form-label">Thuốc <span class="text-danger">*</span></label>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" id="barcodeQuickSearch" placeholder="Nhập mã barcode để tìm nhanh (VD: 300184031023)">
                            <button type="button" class="btn btn-primary" onclick="quickSearchByBarcode()">
                                <i class="bi bi-search me-1"></i>Tìm theo mã
                            </button>
                        </div>
                        <div class="input-group">
                            <select class="form-select" name="medicine_id" id="medicineSelect" required>
                                <option value="">-- Chọn thuốc --</option>
                                <?php foreach ($medicines as $medicine): ?>
                                    <option value="<?php echo $medicine['medicine_id']; ?>">
                                        <?php echo htmlspecialchars($medicine['medicine_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#barcodeScannerModalBatch" title="Quét mã Barcode/QR">
                                <i class="bi bi-upc-scan me-1"></i>Quét mã
                            </button>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                                <i class="bi bi-plus-circle me-1"></i>Thêm thuốc mới
                            </button>
                        </div>
                        <small class="text-muted">Nhập mã barcode ở trên để tìm nhanh, hoặc quét mã, hoặc chọn từ danh sách</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nhà cung cấp</label>
                        <select class="form-select" name="supplier_id">
                            <option value="">-- Chọn nhà cung cấp --</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?php echo $supplier['supplier_id']; ?>">
                                    <?php echo htmlspecialchars($supplier['supplier_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Số lượng <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="quantity" required min="1">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ngày nhập <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="import_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hạn sử dụng <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="expiry_date" required>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Lưu lô thuốc
                        </button>
                        <a href="index.php?page=batches" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Thêm Thuốc Mới -->
<div class="modal fade" id="addMedicineModal" tabindex="-1" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addMedicineModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Thêm thuốc mới
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addMedicineForm">
                    <div class="mb-3">
                        <label class="form-label">Tên thuốc <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="newMedicineName" name="medicine_name" 
                               placeholder="Nhập tên thuốc" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Danh mục</label>
                            <select class="form-select" id="newMedicineCategory" name="category_id">
                                <option value="">-- Chọn danh mục --</option>
                                <?php 
                                require_once 'models/Category.php';
                                $categoryModel = new Category();
                                $categories = $categoryModel->getAll();
                                foreach ($categories as $category): 
                                ?>
                                    <option value="<?php echo $category['category_id']; ?>">
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Đơn vị tính</label>
                            <select class="form-select" id="newMedicineUnit" name="unit_id">
                                <option value="">-- Chọn đơn vị --</option>
                                <?php 
                                require_once 'models/Unit.php';
                                $unitModel = new Unit();
                                $units = $unitModel->getAll();
                                foreach ($units as $unit): 
                                ?>
                                    <option value="<?php echo $unit['unit_id']; ?>">
                                        <?php echo htmlspecialchars($unit['unit_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="newMedicinePrice" name="price" 
                               placeholder="Nhập giá bán" required min="0" step="1000">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea class="form-control" id="newMedicineDescription" name="description" 
                                  rows="3" placeholder="Nhập mô tả về thuốc (tùy chọn)"></textarea>
                    </div>
                </form>
                
                <div id="medicineFormMessage"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Hủy
                </button>
                <button type="button" class="btn btn-primary" id="saveMedicineBtn">
                    <i class="bi bi-check-circle me-1"></i>Lưu thuốc
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Xử lý thêm thuốc mới qua AJAX
document.getElementById('saveMedicineBtn').addEventListener('click', function() {
    const form = document.getElementById('addMedicineForm');
    const formData = new FormData(form);
    const messageDiv = document.getElementById('medicineFormMessage');
    const saveBtn = this;
    
    // Validate
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    // Disable button
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Đang lưu...';
    
    // Gửi AJAX request
    fetch('ajax/create_medicine.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hiển thị thông báo thành công
            messageDiv.innerHTML = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    Thêm thuốc thành công!
                </div>
            `;
            
            // Thêm thuốc mới vào dropdown
            const select = document.getElementById('medicineSelect');
            const option = document.createElement('option');
            option.value = data.medicine_id;
            option.text = formData.get('medicine_name');
            option.selected = true;
            select.add(option);
            
            // Đóng modal sau 1 giây
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('addMedicineModal'));
                modal.hide();
                
                // Reset form
                form.reset();
                messageDiv.innerHTML = '';
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lưu thuốc';
            }, 1000);
            
        } else {
            messageDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${data.message || 'Có lỗi xảy ra khi thêm thuốc'}
                </div>
            `;
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lưu thuốc';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        messageDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Lỗi kết nối. Vui lòng thử lại.
            </div>
        `;
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lưu thuốc';
    });
});

// Reset message khi đóng modal
document.getElementById('addMedicineModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('addMedicineForm').reset();
    document.getElementById('medicineFormMessage').innerHTML = '';
    const saveBtn = document.getElementById('saveMedicineBtn');
    saveBtn.disabled = false;
    saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lưu thuốc';
});
</script>

<!-- Barcode Scanner Modal for Batch -->
<div class="modal fade" id="barcodeScannerModalBatch" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📷 Quét mã Barcode/QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="scanner-container-batch" style="width: 100%; max-width: 600px; margin: 0 auto; display: flex; flex-direction: column; align-items: center;">
                    <div id="reader-batch" style="width: 100%; border: 2px solid #ffc107; border-radius: 10px; overflow: hidden;"></div>
                </div>
                <div class="alert alert-info mt-3 text-center">
                    <i class="bi bi-info-circle"></i> Đưa mã barcode vào CHÍNH GIỮA khung trắng. Giữ ngang, không nghiêng.
                </div>
                
                <!-- Thêm ô nhập thủ công -->
                <div class="mt-3">
                    <div class="text-center mb-2">
                        <small class="text-muted">Hoặc nhập mã thủ công nếu không quét được:</small>
                    </div>
                    <div class="input-group">
                        <input type="text" class="form-control" id="manualBarcodeInput" placeholder="Nhập mã barcode (VD: 8934567890123)">
                        <button class="btn btn-primary" type="button" onclick="searchManualBarcode()">
                            <i class="bi bi-search"></i> Tìm
                        </button>
                    </div>
                </div>
                
                <div id="scan-result-batch" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Không lật camera - hiển thị tự nhiên */
    #reader-batch video {
        /* Bỏ transform để camera hiển thị đúng */
    }
</style>

<!-- Include Html5-QRCode Library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScannerBatch = null;

// Mở scanner khi modal hiển thị
document.getElementById('barcodeScannerModalBatch').addEventListener('shown.bs.modal', function () {
    startScannerBatch();
});

// Dừng scanner khi modal đóng
document.getElementById('barcodeScannerModalBatch').addEventListener('hidden.bs.modal', function () {
    stopScannerBatch();
});

function startScannerBatch() {
    if (html5QrcodeScannerBatch) {
        return; // Already running
    }

    html5QrcodeScannerBatch = new Html5QrcodeScanner(
        "reader-batch",
        { 
            fps: 10,
            qrbox: { width: 300, height: 300 },  // Tăng lên 300x300
            formatsToSupport: [
                Html5QrcodeSupportedFormats.QR_CODE,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E
            ]
        },
        false
    );

    html5QrcodeScannerBatch.render(onScanSuccessBatch, onScanErrorBatch);
}

function stopScannerBatch() {
    if (html5QrcodeScannerBatch) {
        html5QrcodeScannerBatch.clear().catch(error => {
            console.error("Failed to clear scanner:", error);
        });
        html5QrcodeScannerBatch = null;
    }
}

function onScanSuccessBatch(decodedText, decodedResult) {
    console.log(`Scan result: ${decodedText}`, decodedResult);
    
    // Phát âm thanh "bíp" khi quét thành công
    playBeepSound();
    
    // Hiển thị kết quả
    document.getElementById('scan-result-batch').innerHTML = `
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> Đã quét thành công: <strong>${decodedText}</strong>
        </div>
    `;

    // Tìm thuốc theo barcode
    searchMedicineByBarcodeBatch(decodedText);

    // Đóng modal sau 1 giây
    setTimeout(() => {
        bootstrap.Modal.getInstance(document.getElementById('barcodeScannerModalBatch')).hide();
    }, 1000);
}

function onScanErrorBatch(errorMessage) {
    // Không hiển thị lỗi liên tục (quá nhiễu)
}

function searchMedicineByBarcodeBatch(barcode) {
    // Gọi API tìm thuốc theo barcode
    fetch('ajax/search_medicine_by_barcode.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ barcode: barcode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.medicine) {
            // Chọn thuốc trong dropdown
            const select = document.getElementById('medicineSelect');
            const option = Array.from(select.options).find(opt => opt.value == data.medicine.medicine_id);
            
            if (option) {
                select.value = data.medicine.medicine_id;
                showNotificationBatch('success', `Đã chọn thuốc: ${data.medicine.medicine_name}`);
            } else {
                showNotificationBatch('warning', `Tìm thấy thuốc nhưng không có trong danh sách: ${data.medicine.medicine_name}`);
            }
        } else {
            showNotificationBatch('error', 'Không tìm thấy thuốc với mã này');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotificationBatch('error', 'Lỗi khi tìm thuốc');
    });
}

function showNotificationBatch(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : (type === 'warning' ? 'alert-warning' : 'alert-danger');
    const icon = type === 'success' ? 'check-circle' : (type === 'warning' ? 'exclamation-triangle' : 'x-circle');
    
    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        <i class="bi bi-${icon}"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Hàm phát âm thanh "bíp" khi quét thành công
function playBeepSound() {
    // Tạo âm thanh bằng Web Audio API
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    // Cấu hình âm thanh "bíp"
    oscillator.frequency.value = 1000; // Tần số 1000Hz (âm cao)
    oscillator.type = 'sine'; // Dạng sóng sin (âm mượt)
    
    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime); // Âm lượng 30%
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1); // Giảm dần
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.1); // Kéo dài 0.1 giây
}

// Hàm tìm kiếm thủ công
function searchManualBarcode() {
    const input = document.getElementById('manualBarcodeInput');
    const barcode = input.value.trim();
    
    if (!barcode) {
        showNotificationBatch('error', 'Vui lòng nhập mã barcode');
        return;
    }
    
    // Hiển thị đang tìm
    document.getElementById('scan-result-batch').innerHTML = `
        <div class="alert alert-info">
            <i class="bi bi-hourglass-split"></i> Đang tìm thuốc...
        </div>
    `;
    
    // Gọi API tìm thuốc
    searchMedicineByBarcodeBatch(barcode);
    
    // Đóng modal sau khi tìm thấy
    setTimeout(() => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('barcodeScannerModalBatch'));
        if (modal) {
            modal.hide();
        }
    }, 1500);
}

// Cho phép nhấn Enter để tìm
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('manualBarcodeInput');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchManualBarcode();
            }
        });
    }
    
    // Cho phép Enter ở ô tìm nhanh
    const quickInput = document.getElementById('barcodeQuickSearch');
    if (quickInput) {
        quickInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                quickSearchByBarcode();
            }
        });
    }
});

// Hàm tìm nhanh theo barcode (không cần mở modal)
function quickSearchByBarcode() {
    const input = document.getElementById('barcodeQuickSearch');
    const barcode = input.value.trim();
    
    if (!barcode) {
        alert('Vui lòng nhập mã barcode');
        return;
    }
    
    // Gọi API tìm thuốc
    fetch('ajax/search_medicine_by_barcode.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ barcode: barcode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.medicine) {
            // Chọn thuốc trong dropdown
            const select = document.getElementById('medicineSelect');
            const option = Array.from(select.options).find(opt => opt.value == data.medicine.medicine_id);
            
            if (option) {
                select.value = data.medicine.medicine_id;
                
                // Hiển thị thông báo
                const notification = document.createElement('div');
                notification.className = 'alert alert-success alert-dismissible fade show';
                notification.innerHTML = `
                    <i class="bi bi-check-circle"></i> Đã tìm thấy: <strong>${data.medicine.medicine_name}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                input.parentElement.parentElement.insertAdjacentElement('afterend', notification);
                
                // Xóa thông báo sau 3 giây
                setTimeout(() => notification.remove(), 3000);
                
                // Xóa ô input
                input.value = '';
            } else {
                alert('Tìm thấy thuốc nhưng không có trong danh sách');
            }
        } else {
            alert('Không tìm thấy thuốc với mã: ' + barcode);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Lỗi khi tìm thuốc');
    });
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>

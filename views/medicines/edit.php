<?php require_once 'views/layouts/header.php'; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=medicines">Quản lý thuốc</a></li>
            <li class="breadcrumb-item active">Sửa thông tin thuốc</li>
        </ol>
    </nav>
    <h2><i class="bi bi-pencil me-2"></i>Sửa thông tin thuốc</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin thuốc</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?page=medicines&action=update">
                    <input type="hidden" name="medicine_id" value="<?php echo $medicine['medicine_id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên thuốc <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="medicine_name" required
                               value="<?php echo htmlspecialchars($medicine['medicine_name']); ?>"
                               placeholder="Nhập tên thuốc">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mã Barcode/QR Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="barcode" id="barcodeInputEdit" maxlength="100"
                                   value="<?php echo htmlspecialchars($medicine['barcode'] ?? ''); ?>"
                                   placeholder="Nhập mã barcode (VD: 8934567890123)">
                            <button class="btn btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#barcodeScannerMedicineModalEdit">
                                <i class="bi bi-upc-scan me-1"></i>Quét mã
                            </button>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Mã barcode giúp quét nhanh khi bán hàng. Hỗ trợ: EAN-13, EAN-8, CODE-128, QR Code...
                        </small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Danh mục</label>
                            <select class="form-select" name="category_id">
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>"
                                            <?php echo ($medicine['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Đơn vị tính</label>
                            <select class="form-select" name="unit_id">
                                <option value="">-- Chọn đơn vị --</option>
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?php echo $unit['unit_id']; ?>"
                                            <?php echo ($medicine['unit_id'] == $unit['unit_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($unit['unit_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="price" required min="0" step="1000"
                               value="<?php echo $medicine['price']; ?>"
                               placeholder="Nhập giá bán">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea class="form-control" name="description" rows="4"
                                  placeholder="Nhập mô tả về thuốc (tùy chọn)"><?php echo htmlspecialchars($medicine['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <?php if (!empty($medicine['qr_code'])): ?>
                        <div class="mb-3">
                            <label class="form-label">Mã QR</label>
                            <div class="alert alert-info">
                                <i class="bi bi-qr-code me-2"></i>
                                <strong><?php echo htmlspecialchars($medicine['qr_code']); ?></strong>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Cập nhật
                        </button>
                        <a href="index.php?page=medicines" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-info-circle me-2"></i>Thông tin</h6>
                <ul class="small mb-0">
                    <li><strong>ID:</strong> <?php echo $medicine['medicine_id']; ?></li>
                    <li><strong>Ngày tạo:</strong> <?php echo $medicine['created_at'] ? date('d/m/Y H:i', strtotime($medicine['created_at'])) : '-'; ?></li>
                    <?php if (!empty($medicine['qr_code'])): ?>
                        <li><strong>Mã QR:</strong> <?php echo htmlspecialchars($medicine['qr_code']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        
        <div class="card bg-light mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="bi bi-exclamation-triangle me-2"></i>Lưu ý</h6>
                <ul class="small mb-0">
                    <li>Thay đổi giá bán sẽ không ảnh hưởng đến hóa đơn đã tạo</li>
                    <li>Không thể xóa thuốc đã có trong hóa đơn</li>
                    <li>Mã QR không thể thay đổi sau khi tạo</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Barcode Scanner Modal for Medicine Edit Form -->
<div class="modal fade" id="barcodeScannerMedicineModalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-upc-scan"></i> Quét mã Barcode/QR Code
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <video id="videoMedicineEdit" autoplay playsinline style="width: 100%; max-width: 600px; border: 3px solid #28a745; border-radius: 10px;"></video>
                </div>
                
                <div id="scanResultMedicineEdit" class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Camera sẽ tự động bật. Đưa mã vào khung hình.
                </div>

                <div class="alert alert-warning">
                    <h6 class="alert-heading"><i class="bi bi-lightbulb"></i> Mẹo quét:</h6>
                    <ul class="mb-0 small">
                        <li>📏 Khoảng cách: 15-25cm</li>
                        <li>📐 Giữ mã nằm ngang</li>
                        <li>💡 Đủ ánh sáng</li>
                        <li>🤚 Giữ chắc tay 2-3 giây</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ZXing Library -->
<script src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>

<script>
let codeReaderMedicineEdit = null;
let lastScanMedicineEdit = '';
let lastScanTimeMedicineEdit = 0;

document.getElementById('barcodeScannerMedicineModalEdit').addEventListener('shown.bs.modal', function () {
    startScannerMedicineEdit();
});

document.getElementById('barcodeScannerMedicineModalEdit').addEventListener('hidden.bs.modal', function () {
    stopScannerMedicineEdit();
});

async function startScannerMedicineEdit() {
    if (codeReaderMedicineEdit) {
        return;
    }

    try {
        codeReaderMedicineEdit = new ZXing.BrowserMultiFormatReader();
        
        const videoInputDevices = await codeReaderMedicineEdit.listVideoInputDevices();
        
        if (videoInputDevices.length === 0) {
            document.getElementById('scanResultMedicineEdit').innerHTML = `
                <i class="bi bi-x-circle"></i> Không tìm thấy camera!
            `;
            document.getElementById('scanResultMedicineEdit').className = 'alert alert-danger';
            return;
        }

        const selectedDeviceId = videoInputDevices.length > 1 
            ? videoInputDevices[1].deviceId 
            : videoInputDevices[0].deviceId;

        document.getElementById('scanResultMedicineEdit').innerHTML = `
            <i class="bi bi-camera-video"></i> Đang quét... Đưa mã vào khung hình
        `;
        document.getElementById('scanResultMedicineEdit').className = 'alert alert-primary';

        codeReaderMedicineEdit.decodeFromVideoDevice(selectedDeviceId, 'videoMedicineEdit', (result, err) => {
            if (result) {
                const now = Date.now();
                const code = result.text;
                
                if (code !== lastScanMedicineEdit || (now - lastScanTimeMedicineEdit) > 2000) {
                    lastScanMedicineEdit = code;
                    lastScanTimeMedicineEdit = now;
                    
                    onScanSuccessMedicineEdit(code, result.format);
                }
            }
            
            if (err && !(err instanceof ZXing.NotFoundException)) {
                console.error('Scan error:', err);
            }
        });

    } catch (err) {
        console.error('Error starting scanner:', err);
        document.getElementById('scanResultMedicineEdit').innerHTML = `
            <i class="bi bi-x-circle"></i> Lỗi: ${err.message}
        `;
        document.getElementById('scanResultMedicineEdit').className = 'alert alert-danger';
    }
}

function stopScannerMedicineEdit() {
    if (codeReaderMedicineEdit) {
        codeReaderMedicineEdit.reset();
        codeReaderMedicineEdit = null;
    }
    
    lastScanMedicineEdit = '';
    lastScanTimeMedicineEdit = 0;
}

function onScanSuccessMedicineEdit(decodedText, format) {
    console.log(`✅ Scan SUCCESS: ${decodedText}, Format: ${format}`);
    
    // Phát âm thanh
    playBeepSoundMedicineEdit();
    
    // Điền vào ô barcode
    document.getElementById('barcodeInputEdit').value = decodedText;
    
    // Hiển thị kết quả
    document.getElementById('scanResultMedicineEdit').innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success me-3" style="font-size: 2.5rem;"></i>
            <div>
                <h6 class="mb-1">✅ Quét thành công!</h6>
                <p class="mb-1"><strong>Mã:</strong> <code style="font-size: 1.2rem;">${decodedText}</code></p>
                <p class="mb-0"><strong>Định dạng:</strong> <span class="badge bg-success">${format}</span></p>
            </div>
        </div>
    `;
    document.getElementById('scanResultMedicineEdit').className = 'alert alert-success';

    // Đóng modal sau 1 giây
    setTimeout(() => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('barcodeScannerMedicineModalEdit'));
        if (modal) {
            modal.hide();
        }
    }, 1000);
}

function playBeepSoundMedicineEdit() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 1500;
        oscillator.type = 'square';
        
        gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.2);
    } catch (e) {
        console.log('Cannot play beep sound:', e);
    }
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>

<!-- Barcode/QR Scanner Modal - ZXing Version (Mạnh hơn) -->
<div class="modal fade" id="barcodeScannerModalZxing" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background: transparent; border: none;">
            <!-- Nút đóng ở góc trên phải -->
            <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" 
                    style="top: 20px; right: 20px; z-index: 1060; background: white; opacity: 1; width: 50px; height: 50px; border-radius: 50%; box-shadow: 0 4px 15px rgba(0,0,0,0.3);"></button>
            
            <div class="modal-body p-0" style="position: relative; height: 100vh; overflow: hidden;">
                <!-- Video fullscreen làm nền -->
                <video id="videoZxing" autoplay playsinline 
                       style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;"></video>
                
                <!-- Overlay tối xung quanh khung quét - ĐIỀU CHỈNH THEO KHUNG MỚI -->
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10;">
                    <!-- Top overlay -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: calc(50% - min(40vw, 250px)); background: rgba(0,0,0,0.7);"></div>
                    
                    <!-- Left overlay -->
                    <div style="position: absolute; top: calc(50% - min(40vw, 250px)); left: 0; width: calc(50% - min(40vw, 250px)); height: min(80vw, 500px); background: rgba(0,0,0,0.7);"></div>
                    
                    <!-- Right overlay -->
                    <div style="position: absolute; top: calc(50% - min(40vw, 250px)); right: 0; width: calc(50% - min(40vw, 250px)); height: min(80vw, 500px); background: rgba(0,0,0,0.7);"></div>
                    
                    <!-- Bottom overlay -->
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: calc(50% - min(40vw, 250px)); background: rgba(0,0,0,0.7);"></div>
                </div>
                
                <!-- Khung quét ở giữa màn hình - TO HƠN -->
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: min(80vw, 500px); height: min(80vw, 500px); z-index: 20;">
                    <!-- 4 góc của khung quét (animated) -->
                    <div class="scan-corner scan-corner-tl"></div>
                    <div class="scan-corner scan-corner-tr"></div>
                    <div class="scan-corner scan-corner-bl"></div>
                    <div class="scan-corner scan-corner-br"></div>
                    
                    <!-- Đường quét ngang (animated) -->
                    <div class="scan-line"></div>
                </div>
                
                <!-- Text hướng dẫn phía trên khung -->
                <div style="position: absolute; top: calc(50% - min(40vw, 280px)); left: 50%; transform: translateX(-50%); z-index: 30; text-align: center; width: 100%;">
                    <h3 class="text-white mb-2" style="text-shadow: 0 2px 10px rgba(0,0,0,0.8); font-size: clamp(1.2rem, 4vw, 1.8rem);">
                        <i class="bi bi-upc-scan"></i> Quét mã sản phẩm
                    </h3>
                    <p class="text-white mb-0" style="text-shadow: 0 2px 10px rgba(0,0,0,0.8); font-size: clamp(0.9rem, 3vw, 1.1rem);">
                        Đưa mã vào khung hình
                    </p>
                </div>
                
                <!-- Kết quả quét (ẩn mặc định) -->
                <div id="scanResultZxing" style="position: absolute; bottom: 150px; left: 50%; transform: translateX(-50%); z-index: 30; width: 90%; max-width: 500px; display: none;">
                    <!-- Sẽ được điền bằng JavaScript -->
                </div>
                
                <!-- Nút đóng ở dưới -->
                <div style="position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%); z-index: 30;">
                    <button type="button" class="btn btn-light btn-lg" data-bs-dismiss="modal" 
                            style="font-size: 1.1rem; padding: 0.8rem 2.5rem; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); font-weight: 600;">
                        <i class="bi bi-x-circle me-2"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Góc khung quét - TO HƠN */
.scan-corner {
    position: absolute;
    width: 80px;
    height: 80px;
    border: 5px solid #00ff00;
    box-shadow: 0 0 25px rgba(0, 255, 0, 0.8);
}

.scan-corner-tl {
    top: 0;
    left: 0;
    border-right: none;
    border-bottom: none;
    border-top-left-radius: 10px;
    animation: pulse-corner 2s ease-in-out infinite;
}

.scan-corner-tr {
    top: 0;
    right: 0;
    border-left: none;
    border-bottom: none;
    border-top-right-radius: 10px;
    animation: pulse-corner 2s ease-in-out infinite 0.5s;
}

.scan-corner-bl {
    bottom: 0;
    left: 0;
    border-right: none;
    border-top: none;
    border-bottom-left-radius: 10px;
    animation: pulse-corner 2s ease-in-out infinite 1s;
}

.scan-corner-br {
    bottom: 0;
    right: 0;
    border-left: none;
    border-top: none;
    border-bottom-right-radius: 10px;
    animation: pulse-corner 2s ease-in-out infinite 1.5s;
}

/* Đường quét ngang */
.scan-line {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, #00ff00, transparent);
    box-shadow: 0 0 10px rgba(0, 255, 0, 0.8);
    animation: scan-animation 2s linear infinite;
}

@keyframes scan-animation {
    0% {
        top: 0;
    }
    50% {
        top: 100%;
    }
    100% {
        top: 0;
    }
}

@keyframes pulse-corner {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.6;
        transform: scale(1.05);
    }
}
</style>

<!-- Include ZXing Library -->
<script src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>

<script>
let codeReaderZxing = null;
let lastScanZxing = '';
let lastScanTimeZxing = 0;

// Mở scanner khi modal hiển thị
document.getElementById('barcodeScannerModalZxing').addEventListener('shown.bs.modal', function () {
    // Reset kết quả
    document.getElementById('scanResultZxing').style.display = 'none';
    document.getElementById('scanResultZxing').innerHTML = '';
    
    startScannerZxing();
});

// Dừng scanner khi modal đóng
document.getElementById('barcodeScannerModalZxing').addEventListener('hidden.bs.modal', function () {
    stopScannerZxing();
});

async function startScannerZxing() {
    if (codeReaderZxing) {
        return; // Already running
    }

    try {
        // Tạo ZXing reader với cấu hình tối ưu nhất
        const hints = new Map();
        const formats = [
            ZXing.BarcodeFormat.QR_CODE,
            ZXing.BarcodeFormat.EAN_13,
            ZXing.BarcodeFormat.EAN_8,
            ZXing.BarcodeFormat.CODE_128,
            ZXing.BarcodeFormat.CODE_39,
            ZXing.BarcodeFormat.CODE_93,
            ZXing.BarcodeFormat.UPC_A,
            ZXing.BarcodeFormat.UPC_E,
            ZXing.BarcodeFormat.ITF,
            ZXing.BarcodeFormat.CODABAR,
            ZXing.BarcodeFormat.DATA_MATRIX,
            ZXing.BarcodeFormat.PDF_417
        ];
        
        hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, formats);
        hints.set(ZXing.DecodeHintType.TRY_HARDER, true); // Cố gắng hết sức
        hints.set(ZXing.DecodeHintType.PURE_BARCODE, false); // Không yêu cầu mã hoàn hảo
        
        codeReaderZxing = new ZXing.BrowserMultiFormatReader(hints);
        
        const videoInputDevices = await codeReaderZxing.listVideoInputDevices();
        
        if (videoInputDevices.length === 0) {
            document.getElementById('scanResultZxing').innerHTML = `
                <i class="bi bi-x-circle"></i> Không tìm thấy camera!
            `;
            document.getElementById('scanResultZxing').className = 'alert alert-danger';
            return;
        }

        console.log('📷 Cameras found:', videoInputDevices);
        
        // Ưu tiên camera sau (thường là camera chính)
        const selectedDeviceId = videoInputDevices.length > 1 
            ? videoInputDevices[1].deviceId 
            : videoInputDevices[0].deviceId;

        document.getElementById('scanResultZxing').innerHTML = `
            <i class="bi bi-camera-video"></i> Đang quét... Đưa mã vào khung hình
        `;
        document.getElementById('scanResultZxing').className = 'alert alert-primary';

        // Cấu hình video với độ phân giải cao
        const constraints = {
            video: {
                deviceId: selectedDeviceId,
                width: { ideal: 1920 },
                height: { ideal: 1080 },
                facingMode: 'environment' // Camera sau
            }
        };

        // Bắt đầu quét với timeBetweenScansMillis = 100ms (quét 10 lần/giây)
        codeReaderZxing.timeBetweenScansMillis = 100;
        
        codeReaderZxing.decodeFromConstraints(constraints, 'videoZxing', (result, err) => {
            if (result) {
                const now = Date.now();
                const code = result.text;
                
                // Tránh quét trùng trong 1.5 giây (giảm từ 2 giây)
                if (code !== lastScanZxing || (now - lastScanTimeZxing) > 1500) {
                    lastScanZxing = code;
                    lastScanTimeZxing = now;
                    
                    onScanSuccessZxing(code, result.format);
                }
            }
            
            if (err && !(err instanceof ZXing.NotFoundException)) {
                console.error('Scan error:', err);
            }
        });

    } catch (err) {
        console.error('Error starting scanner:', err);
        document.getElementById('scanResultZxing').innerHTML = `
            <i class="bi bi-x-circle"></i> Lỗi: ${err.message}
        `;
        document.getElementById('scanResultZxing').className = 'alert alert-danger';
    }
}

function stopScannerZxing() {
    if (codeReaderZxing) {
        codeReaderZxing.reset();
        codeReaderZxing = null;
    }
    
    lastScanZxing = '';
    lastScanTimeZxing = 0;
}

function onScanSuccessZxing(decodedText, format) {
    console.log(`✅ ZXing Scan SUCCESS: ${decodedText}, Format: ${format}`);
    
    // Phát âm thanh "bíp"
    playBeepSoundZxing();
    
    // Hiển thị kết quả ngắn gọn
    const resultDiv = document.getElementById('scanResultZxing');
    resultDiv.style.display = 'block';
    resultDiv.className = 'alert alert-success';
    resultDiv.style.background = 'rgba(40, 167, 69, 0.95)';
    resultDiv.style.color = 'white';
    resultDiv.style.fontSize = '1.1rem';
    resultDiv.style.borderRadius = '15px';
    resultDiv.innerHTML = `
        <div class="text-center">
            <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem;"></i>
            <strong>Quét thành công!</strong>
            <div class="mt-2"><code style="background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 10px; color: white; font-size: 1.2rem;">${decodedText}</code></div>
        </div>
    `;

    // Tìm thuốc theo barcode
    searchMedicineByBarcodeZxing(decodedText);
}

function searchMedicineByBarcodeZxing(barcode) {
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
            // Đóng scanner modal trước
            const scannerModal = bootstrap.Modal.getInstance(document.getElementById('barcodeScannerModalZxing'));
            if (scannerModal) {
                scannerModal.hide();
            }
            
            // Đợi scanner modal đóng xong rồi mới hiển thị modal sản phẩm
            setTimeout(() => {
                showScannedMedicineModal(data.medicine);
            }, 500);
        } else {
            // Không tìm thấy thuốc → Hiện modal thêm thuốc mới
            showQuickAddMedicineModal(barcode);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotificationZxing('error', '❌ Lỗi khi tìm thuốc');
    });
}

function showNotificationZxing(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'check-circle' : 'x-circle';
    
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

function playBeepSoundZxing() {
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

// Hiện modal thêm thuốc mới nhanh
function showQuickAddMedicineModal(barcode) {
    // Điền barcode vào modal
    document.getElementById('quickAddBarcode').value = barcode;
    document.getElementById('quickAddBarcodeDisplay').textContent = barcode;
    
    // Reset form
    document.getElementById('quickAddMedicineName').value = '';
    document.getElementById('quickAddPrice').value = '';
    
    // Đóng scanner modal
    const scannerModal = bootstrap.Modal.getInstance(document.getElementById('barcodeScannerModalZxing'));
    if (scannerModal) {
        scannerModal.hide();
    }
    
    // Hiện modal thêm thuốc
    setTimeout(() => {
        const quickAddModal = new bootstrap.Modal(document.getElementById('quickAddMedicineModal'));
        quickAddModal.show();
    }, 500);
}

// Cleanup khi rời trang
window.addEventListener('beforeunload', () => {
    if (codeReaderZxing) {
        codeReaderZxing.reset();
    }
});
</script>

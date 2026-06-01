<!-- Barcode/QR Scanner Modal - Html5-QRCode -->
<div class="modal fade" id="barcodeScannerModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background: rgba(0, 0, 0, 0.95); border: none;">
            <!-- Header cố định ở trên -->
            <div class="modal-header border-0" style="background: transparent; position: absolute; top: 0; left: 0; right: 0; z-index: 1050;">
                <h4 class="modal-title text-white w-100 text-center">
                    <i class="bi bi-upc-scan"></i> Quét mã Barcode/QR Code
                    <span class="badge bg-info text-dark ms-2">Html5-QRCode</span>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" 
                        style="font-size: 1.5rem; opacity: 0.9;"></button>
            </div>
            
            <div class="modal-body d-flex flex-column align-items-center justify-content-center" style="padding: 80px 20px 20px 20px;">
                <!-- Scanner ở giữa màn hình -->
                <div id="scanner-container" style="width: 90%; max-width: 700px; margin-bottom: 1rem;">
                    <div id="reader" style="width: 100%; border: 5px solid #ffc107; border-radius: 15px; overflow: hidden; box-shadow: 0 0 50px rgba(255, 193, 7, 0.8);"></div>
                </div>
                
                <!-- Kết quả quét -->
                <div id="scan-result" style="max-width: 700px; width: 90%;"></div>
                
                <!-- Mẹo quét -->
                <div class="alert alert-warning" style="max-width: 700px; width: 90%; background: rgba(255, 243, 205, 0.95); font-size: 0.9rem;">
                    <h6 class="alert-heading mb-2"><i class="bi bi-lightbulb"></i> Mẹo quét hiệu quả:</h6>
                    <ul class="mb-0 small">
                        <li>💡 Ánh sáng đủ sáng</li>
                        <li>📏 Khoảng cách 15-20cm</li>
                        <li>🎯 Đặt mã song song với màn hình</li>
                        <li>🤚 Giữ chắc, chờ 1-2 giây</li>
                    </ul>
                </div>

                <!-- Nút đóng to ở dưới -->
                <div class="text-center mt-2">
                    <button type="button" class="btn btn-danger btn-lg" data-bs-dismiss="modal" style="font-size: 1.2rem; padding: 0.7rem 2rem; opacity: 0.95;">
                        <i class="bi bi-x-circle me-2"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Html5-QRCode Library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScanner = null;

// Mở scanner khi modal hiển thị
document.getElementById('barcodeScannerModal').addEventListener('shown.bs.modal', function () {
    startScanner();
});

// Dừng scanner khi modal đóng
document.getElementById('barcodeScannerModal').addEventListener('hidden.bs.modal', function () {
    stopScanner();
});

function startScanner() {
    if (html5QrcodeScanner) {
        return; // Already running
    }

    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 20,  // Tăng FPS lên 20 để quét nhanh hơn
            qrbox: { width: 250, height: 150 },  // Khung chữ nhật phù hợp với barcode
            aspectRatio: 1.777778,  // Tỷ lệ 16:9
            disableFlip: false,  // Cho phép lật ảnh
            rememberLastUsedCamera: true,  // Nhớ camera đã dùng
            showTorchButtonIfSupported: true,  // Hiện nút đèn flash nếu có
            formatsToSupport: [
                Html5QrcodeSupportedFormats.QR_CODE,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E
            ],
            // Cấu hình nâng cao
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true  // Dùng API nhận diện barcode của trình duyệt
            }
        },
        false
    );

    html5QrcodeScanner.render(onScanSuccess, onScanError);
    
    // Hiển thị hướng dẫn
    console.log('📷 Scanner đã khởi động!');
    console.log('💡 Mẹo: Giữ mã cách camera 15-20cm, đủ ánh sáng');
}

function stopScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().catch(error => {
            console.error("Failed to clear scanner:", error);
        });
        html5QrcodeScanner = null;
    }
}

function onScanSuccess(decodedText, decodedResult) {
    console.log(`Scan result: ${decodedText}`, decodedResult);
    
    // Phát âm thanh "bíp" khi quét thành công
    playBeepSound();
    
    // Hiển thị kết quả
    document.getElementById('scan-result').innerHTML = `
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> Đã quét thành công: <strong>${decodedText}</strong>
        </div>
    `;

    // Tìm thuốc theo barcode
    searchMedicineByBarcode(decodedText);

    // Đóng modal sau 1 giây
    setTimeout(() => {
        bootstrap.Modal.getInstance(document.getElementById('barcodeScannerModal')).hide();
    }, 1000);
}

function onScanError(errorMessage) {
    // Không hiển thị lỗi liên tục (quá nhiễu)
    // console.log(`Scan error: ${errorMessage}`);
}

function searchMedicineByBarcode(barcode) {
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
            // Hiển thị modal sản phẩm với tùy chọn số lượng
            showScannedMedicineModal(data.medicine);
        } else {
            // Không tìm thấy thuốc → Hiện modal thêm thuốc mới
            if (typeof showQuickAddMedicineModal === 'function') {
                showQuickAddMedicineModal(barcode);
            } else {
                showNotification('error', 'Không tìm thấy thuốc với mã này');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Lỗi khi tìm thuốc');
    });
}

function fillMedicineInfo(medicine) {
    // Điền vào ô tìm kiếm (tùy theo cấu trúc form của bạn)
    const searchInput = document.querySelector('input[name="search_medicine"]');
    if (searchInput) {
        searchInput.value = medicine.medicine_name;
        // Trigger search event
        searchInput.dispatchEvent(new Event('input'));
    }
}

function showNotification(type, message) {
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
</script>

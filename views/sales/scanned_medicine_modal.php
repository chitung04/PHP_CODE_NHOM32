<!-- Modal hiển thị sản phẩm sau khi quét mã -->
<div class="modal fade" id="scannedMedicineModal" tabindex="-1" data-bs-backdrop="static" style="z-index: 1070;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="max-height: 90vh;">
        <div class="modal-content" style="box-shadow: 0 0 50px rgba(0,0,0,0.5); max-height: 90vh;">
            <div class="modal-header bg-success text-white" style="flex-shrink: 0; cursor: move; user-select: none;">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>Tìm thấy sản phẩm
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem; overflow-y: auto; max-height: calc(90vh - 140px);">
                <div class="text-center mb-3">
                    <i class="bi bi-capsule-pill text-success" style="font-size: 3rem;"></i>
                </div>
                
                <div class="card border-success mb-3" style="border-width: 2px;">
                    <div class="card-body" style="padding: 1.2rem;">
                        <h4 class="card-title text-success mb-3 text-center" id="scannedMedicineName">-</h4>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong class="text-muted">Mã Barcode:</strong>
                            </div>
                            <div class="col-6 text-end">
                                <code class="fs-6" id="scannedMedicineBarcode">-</code>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong class="text-muted">Danh mục:</strong>
                            </div>
                            <div class="col-6 text-end">
                                <span class="badge bg-info" id="scannedMedicineCategory">-</span>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong class="text-muted">Đơn vị:</strong>
                            </div>
                            <div class="col-6 text-end">
                                <strong class="fs-6" id="scannedMedicineUnit">-</strong>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6">
                                <strong class="text-muted">Giá bán:</strong>
                            </div>
                            <div class="col-6 text-end">
                                <strong class="text-success fs-5" id="scannedMedicinePrice">-</strong>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <strong class="text-muted">Tồn kho:</strong>
                            </div>
                            <div class="col-6 text-end">
                                <span class="badge bg-primary fs-6" id="scannedMedicineStock">-</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fs-6"><strong>Số lượng <span class="text-danger">*</span></strong></label>
                    <div class="input-group input-group-lg">
                        <button class="btn btn-outline-secondary" type="button" id="decreaseQtyBtn" style="font-size: 1.3rem; padding: 0.5rem 1.2rem;">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <input type="number" class="form-control text-center" id="scannedMedicineQuantity" 
                               value="1" min="1" style="font-size: 1.8rem; font-weight: bold;">
                        <button class="btn btn-outline-secondary" type="button" id="increaseQtyBtn" style="font-size: 1.3rem; padding: 0.5rem 1.2rem;">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> Tồn kho: <span id="scannedMedicineStockText">-</span>
                    </small>
                </div>
                
                <div class="alert alert-info mb-0" style="padding: 1.2rem; background: #e7f3ff;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-6"><strong>Thành tiền:</strong></span>
                        <span class="fs-4 text-success fw-bold" id="scannedMedicineTotalPrice">0đ</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="padding: 1rem; flex-shrink: 0;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Hủy
                </button>
                <button type="button" class="btn btn-success btn-lg" id="addScannedMedicineBtn" style="padding: 0.6rem 1.5rem;">
                    <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ hàng
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Biến lưu thông tin thuốc đã quét
let scannedMedicineData = null;

// Hiển thị modal sản phẩm đã quét
function showScannedMedicineModal(medicine) {
    scannedMedicineData = medicine;
    
    // Điền thông tin vào modal
    document.getElementById('scannedMedicineName').textContent = medicine.medicine_name;
    document.getElementById('scannedMedicineBarcode').textContent = medicine.barcode || '-';
    document.getElementById('scannedMedicineCategory').textContent = medicine.category_name || 'Chưa phân loại';
    document.getElementById('scannedMedicineUnit').textContent = medicine.unit_name || 'Viên';
    document.getElementById('scannedMedicinePrice').textContent = formatNumber(medicine.price) + 'đ';
    document.getElementById('scannedMedicineStock').textContent = medicine.total_stock;
    document.getElementById('scannedMedicineStockText').textContent = medicine.total_stock + ' ' + (medicine.unit_name || 'Viên');
    
    // Reset số lượng về 1
    const qtyInput = document.getElementById('scannedMedicineQuantity');
    qtyInput.value = 1;
    qtyInput.max = medicine.total_stock;
    
    // Cập nhật thành tiền
    updateScannedMedicineTotalPrice();
    
    // Hiển thị modal
    const modal = new bootstrap.Modal(document.getElementById('scannedMedicineModal'));
    modal.show();
}

// Cập nhật thành tiền
function updateScannedMedicineTotalPrice() {
    if (!scannedMedicineData) return;
    
    const quantity = parseInt(document.getElementById('scannedMedicineQuantity').value) || 0;
    const price = parseFloat(scannedMedicineData.price) || 0;
    const total = quantity * price;
    
    document.getElementById('scannedMedicineTotalPrice').textContent = formatNumber(total) + 'đ';
}

// Nút giảm số lượng
document.getElementById('decreaseQtyBtn').addEventListener('click', function() {
    const input = document.getElementById('scannedMedicineQuantity');
    const currentValue = parseInt(input.value) || 1;
    if (currentValue > 1) {
        input.value = currentValue - 1;
        updateScannedMedicineTotalPrice();
    }
});

// Nút tăng số lượng
document.getElementById('increaseQtyBtn').addEventListener('click', function() {
    const input = document.getElementById('scannedMedicineQuantity');
    const currentValue = parseInt(input.value) || 1;
    const maxValue = parseInt(input.max) || 999;
    if (currentValue < maxValue) {
        input.value = currentValue + 1;
        updateScannedMedicineTotalPrice();
    }
});

// Thay đổi số lượng thủ công
document.getElementById('scannedMedicineQuantity').addEventListener('input', function() {
    const maxValue = parseInt(this.max) || 999;
    let value = parseInt(this.value) || 1;
    
    if (value < 1) {
        this.value = 1;
    } else if (value > maxValue) {
        this.value = maxValue;
        alert('Số lượng không được vượt quá tồn kho (' + maxValue + ')');
    }
    
    updateScannedMedicineTotalPrice();
});

// Nút thêm vào giỏ hàng
document.getElementById('addScannedMedicineBtn').addEventListener('click', function() {
    if (!scannedMedicineData) {
        alert('Không có thông tin sản phẩm');
        return;
    }
    
    const quantity = parseInt(document.getElementById('scannedMedicineQuantity').value) || 1;
    const maxStock = parseInt(scannedMedicineData.total_stock) || 0;
    
    if (quantity < 1) {
        alert('Số lượng phải lớn hơn 0');
        return;
    }
    
    if (quantity > maxStock) {
        alert('Số lượng vượt quá tồn kho (' + maxStock + ')');
        return;
    }
    
    // Kiểm tra xem đang ở modal "Tạo đơn hàng" hay trang chính
    const isInModal = document.getElementById('modalMedicineList') !== null;
    
    if (isInModal) {
        // Thêm vào modal cart
        addToModalCartFromScanner(scannedMedicineData, quantity);
    } else {
        // Thêm vào đơn hàng hiện tại (nếu có)
        addToCurrentInvoiceFromScanner(scannedMedicineData, quantity);
    }
    
    // Đóng modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('scannedMedicineModal'));
    if (modal) {
        modal.hide();
    }
    
    // Hiển thị thông báo
    showNotificationZxing('success', `✅ Đã thêm ${quantity} ${scannedMedicineData.unit_name || 'Viên'} ${scannedMedicineData.medicine_name} vào giỏ hàng`);
});

// Thêm vào modal cart (khi đang trong modal tạo đơn hàng)
function addToModalCartFromScanner(medicine, quantity) {
    // Kiểm tra xem thuốc đã có trong cart chưa
    const existingItem = modalCartItems.find(item => item.id == medicine.medicine_id);
    
    if (existingItem) {
        // Tăng số lượng
        const newQuantity = existingItem.quantity + quantity;
        if (newQuantity > medicine.total_stock) {
            alert('Tổng số lượng vượt quá tồn kho (' + medicine.total_stock + ')');
            return;
        }
        existingItem.quantity = newQuantity;
    } else {
        // Thêm mới
        modalCartItems.push({
            id: medicine.medicine_id,
            name: medicine.medicine_name,
            price: parseFloat(medicine.price),
            quantity: quantity,
            unit: medicine.unit_name || 'Viên',
            inventory: parseInt(medicine.total_stock)
        });
    }
    
    // Cập nhật hiển thị
    if (typeof updateModalCart === 'function') {
        updateModalCart();
    }
}

// Thêm vào đơn hàng hiện tại (khi ở trang bán hàng chính)
function addToCurrentInvoiceFromScanner(medicine, quantity) {
    console.log('Adding to current invoice:', medicine, quantity);
    
    // Hiển thị loading
    const btn = document.getElementById('addScannedMedicineBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang thêm...';
    }
    
    // Gọi API thêm vào đơn hàng hiện tại
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'medicine_id=' + encodeURIComponent(medicine.medicine_id) + '&quantity=' + encodeURIComponent(quantity)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Add to cart response:', data);
        if (data.success) {
            // Hiển thị thông báo thành công
            showNotificationZxing('success', `✅ Đã thêm ${quantity} ${medicine.unit_name || 'Viên'} ${medicine.medicine_name} vào đơn hàng`);
            
            // Reload trang sau 500ms để cập nhật giỏ hàng
            setTimeout(() => {
                location.reload();
            }, 500);
        } else {
            alert('❌ ' + (data.message || 'Không thể thêm sản phẩm'));
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ hàng';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Lỗi kết nối. Vui lòng thử lại.');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ hàng';
        }
    });
}

// Helper function format number
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Make the modal draggable
function initScannedMedicineModalDrag() {
    const modalElement = document.getElementById('scannedMedicineModal');
    if (!modalElement) return;
    
    const modalDialog = modalElement.querySelector('.modal-dialog');
    const modalContent = modalElement.querySelector('.modal-content');
    if (!modalDialog || !modalContent) return;
    
    let isDragging = false;
    let startX = 0;
    let startY = 0;
    let currentX = 0;
    let currentY = 0;
    
    // Reset position when modal is shown or hidden
    modalElement.addEventListener('show.bs.modal', function() {
        currentX = 0;
        currentY = 0;
        modalDialog.style.transform = 'none';
        modalDialog.style.transition = ''; // Restore default transition
    });
    
    modalContent.addEventListener('mousedown', dragStart);
    modalContent.addEventListener('touchstart', dragStart, { passive: true });
    
    function dragStart(e) {
        // Prevent dragging if clicking on interactive elements like close button, inputs, selects, textareas, links, or buttons
        if (
            e.target.closest('.btn-close') || 
            e.target.closest('input') || 
            e.target.closest('button') || 
            e.target.closest('select') || 
            e.target.closest('textarea') || 
            e.target.closest('a')
        ) return;
        
        isDragging = true;
        
        // Disable transitions temporarily during drag for a extremely responsive, fluid feel
        modalDialog.style.transition = 'none';
        document.body.style.userSelect = 'none'; // Prevent selecting text during drag
        
        const clientX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
        const clientY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;
        
        startX = clientX - currentX;
        startY = clientY - currentY;
        
        document.addEventListener('mousemove', drag);
        document.addEventListener('touchmove', drag, { passive: false });
        
        document.addEventListener('mouseup', dragEnd);
        document.addEventListener('touchend', dragEnd);
    }
    
    function drag(e) {
        if (!isDragging) return;
        
        // Prevent default touch scrolling when dragging
        if (e.type === 'touchmove') {
            e.preventDefault();
        }
        
        const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
        const clientY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;
        
        currentX = clientX - startX;
        currentY = clientY - startY;
        
        modalDialog.style.transform = `translate(${currentX}px, ${currentY}px)`;
    }
    
    function dragEnd() {
        isDragging = false;
        document.body.style.userSelect = ''; // Restore text selection
        document.removeEventListener('mousemove', drag);
        document.removeEventListener('touchmove', drag);
        document.removeEventListener('mouseup', dragEnd);
        document.removeEventListener('touchend', dragEnd);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScannedMedicineModalDrag);
} else {
    initScannedMedicineModalDrag();
}
</script>

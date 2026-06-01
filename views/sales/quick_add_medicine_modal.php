<!-- Quick Add Medicine Modal -->
<div class="modal fade" id="quickAddMedicineModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning" style="cursor: move; user-select: none;">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>Thuốc chưa có - Thêm mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <strong><i class="bi bi-info-circle"></i> Mã: <span id="quickAddBarcodeDisplay" class="text-primary"></span></strong> chưa có trong hệ thống.
                </div>

                <form id="quickAddMedicineForm">
                    <input type="hidden" id="quickAddBarcode" name="barcode">
                    
                    <h6 class="border-bottom pb-2 mb-3"><i class="bi bi-capsule me-2"></i>Thông tin thuốc</h6>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label"><strong>Tên thuốc <span class="text-danger">*</span></strong></label>
                            <input type="text" class="form-control" id="quickAddMedicineName" name="medicine_name" required
                                   placeholder="VD: Paracetamol 500mg">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><strong>Giá bán (VNĐ) <span class="text-danger">*</span></strong></label>
                            <input type="number" class="form-control" id="quickAddPrice" name="price" required min="0" step="1000"
                                   placeholder="VD: 5000">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Danh mục</label>
                            <select class="form-select" name="category_id" id="quickAddCategory">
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
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Đơn vị tính</label>
                            <select class="form-select" name="unit_id" id="quickAddUnit">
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

                    <h6 class="border-bottom pb-2 mb-3 mt-3"><i class="bi bi-box-seam me-2"></i>Thông tin lô nhập kho</h6>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label"><strong>Số lượng <span class="text-danger">*</span></strong></label>
                            <input type="number" class="form-control" id="quickAddQuantity" name="quantity" required min="1" value="100"
                                   placeholder="VD: 100">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Số lô</label>
                            <input type="text" class="form-control" id="quickAddBatchNumber" name="batch_number" maxlength="50"
                                   placeholder="Tự động tạo nếu để trống">
                            <small class="text-muted">Để trống sẽ tự động tạo</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label"><strong>Hạn sử dụng <span class="text-danger">*</span></strong></label>
                            <input type="date" class="form-control" id="quickAddExpiryDate" name="expiry_date" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="description" id="quickAddDescription" rows="2"
                                  placeholder="Ghi chú về thuốc hoặc lô nhập..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Hủy
                </button>
                <button type="button" class="btn btn-success btn-lg" id="quickAddSaveBtn">
                    <i class="bi bi-save me-1"></i>Lưu và thêm vào đơn hàng
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('quickAddSaveBtn').addEventListener('click', function() {
    const form = document.getElementById('quickAddMedicineForm');
    
    // Validate
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    // Disable button
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang lưu...';
    
    // Gọi API thêm thuốc
    fetch('ajax/quick_add_medicine_simple.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            // Thành công
            showNotificationZxing('success', `✅ Đã lưu thuốc: ${data.medicine_name}`);
            
            // Đóng modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('quickAddMedicineModal'));
            modal.hide();
            
            // Thêm thuốc vào giỏ hàng ngay lập tức
            addNewMedicineToCart(result.medicine_id, data.medicine_name, data.price, data.quantity);
            
        } else {
            // Lỗi
            alert('Lỗi: ' + result.message);
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-save me-1"></i>Lưu và thêm vào đơn hàng';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Lỗi khi thêm thuốc: ' + error.message);
        this.disabled = false;
        this.innerHTML = '<i class="bi bi-save me-1"></i>Lưu và thêm vào đơn hàng';
    });
});

// Hàm thêm thuốc mới vào giỏ hàng
function addNewMedicineToCart(medicineId, medicineName, price, availableStock) {
    // Kiểm tra xem đang ở modal "Tạo đơn hàng" hay trang chính
    const isInModal = document.getElementById('modalMedicineList') !== null;
    
    if (isInModal) {
        // Thêm vào modal cart
        addToModalCart(medicineId, medicineName, price, availableStock);
    } else {
        // Reload trang để cập nhật danh sách thuốc
        setTimeout(() => {
            location.reload();
        }, 1000);
    }
}

// Hàm thêm vào modal cart (giống như khi click nút "Thêm" trong modal)
function addToModalCart(medicineId, medicineName, price, availableStock) {
    const quantity = 1; // Mặc định thêm 1
    
    // Kiểm tra xem thuốc đã có trong cart chưa
    const existingItem = modalCartItems.find(item => item.id == medicineId);
    
    if (existingItem) {
        // Tăng số lượng
        existingItem.quantity += quantity;
    } else {
        // Thêm mới
        modalCartItems.push({
            id: medicineId,
            name: medicineName,
            price: parseFloat(price),
            quantity: quantity,
            unit: 'Viên',
            inventory: parseInt(availableStock)
        });
    }
    
    // Cập nhật hiển thị
    updateModalCart();
    
    // Hiển thị thông báo
    showNotificationZxing('success', `✅ Đã thêm "${medicineName}" vào đơn hàng`);
}

// Make the modal draggable
function initQuickAddMedicineModalDrag() {
    const modalElement = document.getElementById('quickAddMedicineModal');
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
    document.addEventListener('DOMContentLoaded', initQuickAddMedicineModalDrag);
} else {
    initQuickAddMedicineModalDrag();
}
</script>

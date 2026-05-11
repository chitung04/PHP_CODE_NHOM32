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
                        <div class="input-group">
                            <select class="form-select" name="medicine_id" id="medicineSelect" required>
                                <option value="">-- Chọn thuốc --</option>
                                <?php foreach ($medicines as $medicine): ?>
                                    <option value="<?php echo $medicine['medicine_id']; ?>">
                                        <?php echo htmlspecialchars($medicine['medicine_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                                <i class="bi bi-plus-circle me-1"></i>Thêm thuốc mới
                            </button>
                        </div>
                        <small class="text-muted">Nếu thuốc chưa có trong danh sách, nhấn "Thêm thuốc mới"</small>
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

<?php require_once 'views/layouts/footer.php'; ?>

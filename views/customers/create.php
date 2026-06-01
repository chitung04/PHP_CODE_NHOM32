<?php
/**
 * Form thêm khách hàng mới
 */
require_once 'views/layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Thêm khách hàng mới
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="index.php?page=customers" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại
                    </a>
                </div>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Thông tin khách hàng</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="index.php?page=customers&action=store" id="customerForm">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="full_name" class="form-label">
                                            Họ và tên <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="full_name" 
                                               name="full_name" 
                                               required
                                               maxlength="100"
                                               placeholder="Nhập họ tên khách hàng"
                                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">
                                            Số điện thoại <span class="text-danger">*</span>
                                        </label>
                                        <input type="tel" 
                                               class="form-control" 
                                               id="phone" 
                                               name="phone" 
                                               required
                                               pattern="[0-9]{10,11}"
                                               maxlength="11"
                                               placeholder="Nhập số điện thoại (10-11 số)"
                                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                        <div class="form-text">Ví dụ: 0912345678</div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" 
                                               class="form-control" 
                                               id="email" 
                                               name="email"
                                               maxlength="100"
                                               placeholder="Nhập email (không bắt buộc)"
                                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="date_of_birth" class="form-label">Ngày sinh</label>
                                        <input type="date" 
                                               class="form-control" 
                                               id="date_of_birth" 
                                               name="date_of_birth"
                                               max="<?= date('Y-m-d') ?>"
                                               value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Địa chỉ</label>
                                    <textarea class="form-control" 
                                              id="address" 
                                              name="address" 
                                              rows="2"
                                              maxlength="500"
                                              placeholder="Nhập địa chỉ (không bắt buộc)"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Ghi chú</label>
                                    <textarea class="form-control" 
                                              id="notes" 
                                              name="notes" 
                                              rows="3"
                                              maxlength="1000"
                                              placeholder="Ghi chú thêm về khách hàng (không bắt buộc)"><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Lưu ý:</strong> Các trường có dấu <span class="text-danger">*</span> là bắt buộc.
                                    Số điện thoại phải là duy nhất trong hệ thống.
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?page=customers" class="btn btn-secondary">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Hủy
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i>
                                        Lưu khách hàng
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-question-circle"></i>
                                Hướng dẫn
                            </h5>
                        </div>
                        <div class="card-body">
                            <h6>Thông tin bắt buộc:</h6>
                            <ul>
                                <li><strong>Họ tên:</strong> Tên đầy đủ của khách hàng</li>
                                <li><strong>Số điện thoại:</strong> Phải là 10-11 chữ số và chưa tồn tại trong hệ thống</li>
                            </ul>
                            
                            <h6 class="mt-3">Thông tin tùy chọn:</h6>
                            <ul>
                                <li>Email</li>
                                <li>Ngày sinh</li>
                                <li>Địa chỉ</li>
                                <li>Ghi chú</li>
                            </ul>
                            
                            <div class="alert alert-warning mt-3">
                                <i class="bi bi-exclamation-triangle"></i>
                                <small>Hệ thống sẽ tự động kiểm tra số điện thoại trùng lặp khi lưu.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Validate form trước khi submit
document.getElementById('customerForm').addEventListener('submit', function(e) {
    const phone = document.getElementById('phone').value;
    const phonePattern = /^[0-9]{10,11}$/;
    
    if (!phonePattern.test(phone)) {
        e.preventDefault();
        alert('Số điện thoại phải là 10-11 chữ số!');
        document.getElementById('phone').focus();
        return false;
    }
});

// Chỉ cho phép nhập số vào trường số điện thoại
document.getElementById('phone').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>

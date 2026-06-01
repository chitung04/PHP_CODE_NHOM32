<?php
/**
 * Chi tiết thông tin khách hàng
 */
require_once 'views/layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="bi bi-person-circle me-2"></i>
                    Chi tiết khách hàng
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <?php if (isManager()): ?>
                    <div class="btn-group me-2">
                        <a href="index.php?page=customers&action=edit&id=<?= $customer['customer_id'] ?>" 
                           class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i>
                            Sửa thông tin
                        </a>
                        <a href="index.php?page=customers&action=delete&id=<?= $customer['customer_id'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng <?= htmlspecialchars($customer['full_name']) ?>?\n\nLưu ý: Nếu khách hàng có lịch sử mua hàng, thông tin sẽ được vô hiệu hóa thay vì xóa hoàn toàn.')">
                            <i class="bi bi-trash me-1"></i>
                            Xóa
                        </a>
                    </div>
                    <?php endif; ?>
                    <a href="index.php?page=customers" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại
                    </a>
                </div>
            </div>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <div class="row">
                <!-- Thông tin cơ bản -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-person-badge"></i>
                                Thông tin cơ bản
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">ID khách hàng:</th>
                                    <td><span class="badge bg-secondary">#<?= $customer['customer_id'] ?></span></td>
                                </tr>
                                <tr>
                                    <th>Họ và tên:</th>
                                    <td><strong class="fs-5"><?= htmlspecialchars($customer['full_name']) ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Số điện thoại:</th>
                                    <td>
                                        <i class="bi bi-telephone-fill text-primary"></i>
                                        <strong><?= htmlspecialchars($customer['phone']) ?></strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        <?php if ($customer['email']): ?>
                                            <i class="bi bi-envelope-fill text-info"></i>
                                            <?= htmlspecialchars($customer['email']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Chưa cập nhật</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Ngày sinh:</th>
                                    <td>
                                        <?php if ($customer['date_of_birth']): ?>
                                            <i class="bi bi-calendar-event"></i>
                                            <?= date('d/m/Y', strtotime($customer['date_of_birth'])) ?>
                                            <small class="text-muted">
                                                (<?= floor((time() - strtotime($customer['date_of_birth'])) / (365*24*60*60)) ?> tuổi)
                                            </small>
                                        <?php else: ?>
                                            <span class="text-muted">Chưa cập nhật</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Địa chỉ:</th>
                                    <td>
                                        <?php if ($customer['address']): ?>
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                            <?= nl2br(htmlspecialchars($customer['address'])) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Chưa cập nhật</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php if ($customer['notes']): ?>
                                <tr>
                                    <th>Ghi chú:</th>
                                    <td>
                                        <i class="bi bi-sticky"></i>
                                        <?= nl2br(htmlspecialchars($customer['notes'])) ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Thống kê -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-graph-up"></i>
                                Thống kê mua hàng
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h3 class="text-primary mb-0"><?= count($purchaseHistory) ?></h3>
                                            <small class="text-muted">Đơn hàng</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h3 class="text-success mb-0"><?= number_format($totalSpent) ?>đ</h3>
                                            <small class="text-muted">Tổng chi tiêu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <th>Ngày tạo:</th>
                                    <td>
                                        <i class="bi bi-calendar-plus"></i>
                                        <?= date('d/m/Y H:i', strtotime($customer['created_at'])) ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Người tạo:</th>
                                    <td>
                                        <i class="bi bi-person"></i>
                                        <?= htmlspecialchars($customer['created_by_name'] ?? 'N/A') ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Cập nhật lần cuối:</th>
                                    <td>
                                        <i class="bi bi-clock-history"></i>
                                        <?= $customer['updated_at'] ? date('d/m/Y H:i', strtotime($customer['updated_at'])) : 'Chưa cập nhật' ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Trạng thái:</th>
                                    <td>
                                        <?php if ($customer['is_active']): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Đang hoạt động
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-x-circle"></i> Đã vô hiệu hóa
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Lịch sử mua hàng -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i>
                        Lịch sử mua hàng (<?= count($purchaseHistory) ?> đơn gần nhất)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($purchaseHistory)): ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle me-2"></i>
                            Khách hàng chưa có lịch sử mua hàng
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mã hóa đơn</th>
                                        <th>Ngày mua</th>
                                        <th>Nhân viên</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($purchaseHistory as $invoice): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($invoice['invoice_code'] ?? 'N/A') ?></strong>
                                        </td>
                                        <td>
                                            <small><?= date('d/m/Y H:i', strtotime($invoice['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <small><?= htmlspecialchars($invoice['staff_name'] ?? 'N/A') ?></small>
                                        </td>
                                        <td>
                                            <strong class="text-success"><?= number_format($invoice['total_amount'] ?? 0) ?>đ</strong>
                                        </td>
                                        <td>
                                            <?php 
                                            // Kiểm tra đã thanh toán: có payment_method hoặc payment_status = 'paid'
                                            $isPaid = !empty($invoice['payment_method']) || ($invoice['payment_status'] ?? '') === 'paid';
                                            ?>
                                            <?php if ($isPaid): ?>
                                                <span class="badge bg-success">Đã thanh toán</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Chưa thanh toán</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="index.php?page=invoices&action=view&id=<?= $invoice['invoice_id'] ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Xem
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>

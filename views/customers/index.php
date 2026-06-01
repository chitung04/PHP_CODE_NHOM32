<?php
/**
 * Danh sách khách hàng
 */
require_once 'views/layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="bi bi-people-fill me-2"></i>
                    Quản lý khách hàng
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="index.php?page=customers&action=create" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Thêm khách hàng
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
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <!-- Thống kê -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-people"></i>
                                Tổng khách hàng
                            </h5>
                            <h2 class="mb-0"><?= number_format($totalCustomers) ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tìm kiếm -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="index.php" class="row g-3">
                        <input type="hidden" name="page" value="customers">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" 
                                       class="form-control" 
                                       name="search" 
                                       placeholder="Tìm kiếm theo tên, số điện thoại hoặc email..."
                                       value="<?= htmlspecialchars($keyword ?? '') ?>"
                                       autofocus>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-1"></i>
                                Tìm kiếm
                            </button>
                        </div>
                        <?php if (!empty($keyword)): ?>
                        <div class="col-12">
                            <a href="index.php?page=customers" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Xóa bộ lọc
                            </a>
                            <span class="text-muted ms-2">
                                Tìm thấy <?= count($customers) ?> kết quả cho "<?= htmlspecialchars($keyword) ?>"
                            </span>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            
            <!-- Danh sách khách hàng -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Danh sách khách hàng</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($customers)): ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle me-2"></i>
                            <?php if (!empty($keyword)): ?>
                                Không tìm thấy khách hàng nào phù hợp với từ khóa "<?= htmlspecialchars($keyword) ?>"
                            <?php else: ?>
                                Chưa có khách hàng nào. Hãy thêm khách hàng mới!
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Họ tên</th>
                                        <th>Số điện thoại</th>
                                        <th>Email</th>
                                        <th>Địa chỉ</th>
                                        <th>Ngày tạo</th>
                                        <th>Người tạo</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($customers as $customer): ?>
                                    <tr>
                                        <td><?= $customer['customer_id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($customer['full_name']) ?></strong>
                                        </td>
                                        <td>
                                            <i class="bi bi-telephone"></i>
                                            <?= htmlspecialchars($customer['phone']) ?>
                                        </td>
                                        <td>
                                            <?php if ($customer['email']): ?>
                                                <i class="bi bi-envelope"></i>
                                                <?= htmlspecialchars($customer['email']) ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($customer['address']): ?>
                                                <?= htmlspecialchars(mb_substr($customer['address'], 0, 30)) ?>
                                                <?= mb_strlen($customer['address']) > 30 ? '...' : '' ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($customer['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small><?= htmlspecialchars($customer['created_by_name'] ?? 'N/A') ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="index.php?page=customers&action=view&id=<?= $customer['customer_id'] ?>" 
                                                   class="btn btn-info"
                                                   title="Xem chi tiết">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <?php if (isManager()): ?>
                                                <a href="index.php?page=customers&action=edit&id=<?= $customer['customer_id'] ?>" 
                                                   class="btn btn-warning"
                                                   title="Sửa">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="index.php?page=customers&action=delete&id=<?= $customer['customer_id'] ?>" 
                                                   class="btn btn-danger"
                                                   title="Xóa"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng <?= htmlspecialchars($customer['full_name']) ?>?\n\nLưu ý: Nếu khách hàng có lịch sử mua hàng, thông tin sẽ được vô hiệu hóa thay vì xóa hoàn toàn.')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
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

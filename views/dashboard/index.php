<?php 
require_once 'views/layouts/header.php';

// Load models để lấy thống kê
require_once 'models/Medicine.php';
require_once 'models/Batch.php';
require_once 'models/Invoice.php';
require_once 'models/Notification.php';

$medicineModel = new Medicine();
$batchModel = new Batch();
$invoiceModel = new Invoice();
$notificationModel = new Notification();

// Lấy thống kê
$totalMedicines = count($medicineModel->getAll());
$todayInvoices = count($invoiceModel->getByDateRange(date('Y-m-d'), date('Y-m-d')));
$expiringBatches = count($batchModel->getExpiringBatches(30));

// Đếm thuốc sắp hết hàng
$lowStockCount = 0;
$medicines = $medicineModel->getAll();
foreach ($medicines as $medicine) {
    $inventory = $medicineModel->getTotalInventory($medicine['medicine_id']);
    if ($inventory < 10) {
        $lowStockCount++;
    }
}

// Lấy doanh thu hôm nay
$todayRevenue = $invoiceModel->getTotalRevenue(date('Y-m-d'), date('Y-m-d'));
?>

<div class="container-fluid px-0">
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card">
                <h2>
                    <i class="bi bi-emoji-smile me-2"></i>
                    Xin chào, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
                </h2>
                <p class="mb-0">Chào mừng bạn đến với DUO PHARMA</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="index.php?page=medicines" class="text-decoration-none">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-capsule stat-icon text-primary"></i>
                        <h3 class="mt-3"><?= number_format($totalMedicines) ?></h3>
                        <p class="text-muted mb-0">Tổng số thuốc</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="index.php?page=invoices" class="text-decoration-none">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-receipt stat-icon text-success"></i>
                        <h3 class="mt-3"><?= number_format($todayInvoices) ?></h3>
                        <p class="text-muted mb-0">Hóa đơn hôm nay</p>
                        <small class="text-success"><?= number_format($todayRevenue) ?> đ</small>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="index.php?page=reports&action=expiry" class="text-decoration-none">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-exclamation-triangle stat-icon text-warning"></i>
                        <h3 class="mt-3"><?= number_format($expiringBatches) ?></h3>
                        <p class="text-muted mb-0">Lô sắp hết hạn</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="index.php?page=medicines" class="text-decoration-none">
                <div class="card stat-card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam stat-icon text-danger"></i>
                        <h3 class="mt-3"><?= number_format($lowStockCount) ?></h3>
                        <p class="text-muted mb-0">Thuốc sắp hết hàng</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-charge me-2"></i>
                        Thao tác nhanh
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="index.php?page=sales" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-cart-plus d-block fs-3 mb-2"></i>
                                Bán hàng
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="index.php?page=medicines" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-search d-block fs-3 mb-2"></i>
                                Tra cứu thuốc
                            </a>
                        </div>
                        <?php if (isManager()): ?>
                        <div class="col-md-3">
                            <a href="index.php?page=batches&action=create" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-box-seam d-block fs-3 mb-2"></i>
                                Nhập kho
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="index.php?page=reports&action=sales" class="btn btn-outline-warning w-100 py-3">
                                <i class="bi bi-bar-chart d-block fs-3 mb-2"></i>
                                Báo cáo
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (isManager()): ?>
                        <div class="col-md-3">
                            <a href="view_audit_logs.php" class="btn btn-outline-secondary w-100 py-3">
                                <i class="bi bi-journal-text d-block fs-3 mb-2"></i>
                                Nhật ký hệ thống
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (isManager()): ?>
    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Hóa đơn gần đây
                    </h5>
                </div>
                <div class="card-body">
                    <?php 
                    $recentInvoices = $invoiceModel->getAll();
                    $recentInvoices = array_slice($recentInvoices, 0, 5);
                    ?>
                    <?php if (empty($recentInvoices)): ?>
                        <p class="text-muted text-center">Chưa có hóa đơn nào</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentInvoices as $invoice): ?>
                                <a href="index.php?page=sales&action=invoice&id=<?= $invoice['invoice_id'] ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?= htmlspecialchars($invoice['invoice_number']) ?></h6>
                                        <small><?= $invoice['created_at'] ? date('d/m/Y H:i', strtotime($invoice['created_at'])) : '-' ?></small>
                                    </div>
                                    <p class="mb-1">
                                        <small>Nhân viên: <?= htmlspecialchars($invoice['staff_name']) ?></small>
                                    </p>
                                    <small class="text-success"><?= number_format($invoice['final_amount']) ?> đ</small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bell me-2"></i>
                        Cảnh báo
                    </h5>
                </div>
                <div class="card-body">
                    <?php 
                    $notifications = $notificationModel->getUnread(10);
                    ?>
                    <?php if (empty($notifications)): ?>
                        <p class="text-muted text-center">Không có cảnh báo nào</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($notifications as $notif): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            <?php if ($notif['type'] === 'low_stock'): ?>
                                                <i class="bi bi-box-seam text-danger"></i>
                                            <?php else: ?>
                                                <i class="bi bi-exclamation-triangle text-warning"></i>
                                            <?php endif; ?>
                                            <?= $notif['type'] === 'low_stock' ? 'Sắp hết hàng' : 'Sắp hết hạn' ?>
                                        </h6>
                                        <small><?= $notif['created_at'] ? date('d/m/Y', strtotime($notif['created_at'])) : '-' ?></small>
                                    </div>
                                    <p class="mb-0"><small><?= htmlspecialchars($notif['message']) ?></small></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.welcome-card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    color: #1f2937;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.5);
}

.welcome-card h2 {
    color: #1e40af;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(255, 255, 255, 0.9);
}

.welcome-card p {
    color: #1f2937;
    font-size: 1.1rem;
    font-weight: 500;
    text-shadow: 0 2px 4px rgba(255, 255, 255, 0.9);
}

.stat-card {
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    cursor: pointer;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    min-height: 160px;
    display: flex;
    align-items: center;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    background: rgba(255, 255, 255, 0.45);
}

.stat-card .card-body {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100%;
    padding: 1.5rem;
}

.stat-icon {
    font-size: 3rem;
    opacity: 0.95;
    margin-bottom: 1rem;
    filter: drop-shadow(0 2px 4px rgba(255, 255, 255, 0.5));
}

.stat-card h3 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0.5rem 0;
    text-shadow: 0 2px 4px rgba(255, 255, 255, 0.9);
}

.stat-card p {
    margin-bottom: 0.25rem;
    font-weight: 600;
    text-shadow: 0 1px 3px rgba(255, 255, 255, 0.9);
}

.stat-card small {
    font-weight: 600;
    text-shadow: 0 1px 3px rgba(255, 255, 255, 0.9);
}

a.text-decoration-none .stat-card {
    color: inherit;
}

a.text-decoration-none:hover .stat-card {
    text-decoration: none;
}

/* Làm mờ các card khác */
.card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.5);
}

.card-header.bg-white {
    background: rgba(255, 255, 255, 0.15) !important;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.card-header h5 {
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(255, 255, 255, 0.9);
}

.list-group-item {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(0, 0, 0, 0.05);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.list-group-item:hover {
    background: rgba(255, 255, 255, 0.35);
}

.list-group-item h6,
.list-group-item p,
.list-group-item small {
    text-shadow: 0 1px 3px rgba(255, 255, 255, 0.8);
}

.btn-outline-primary,
.btn-outline-success,
.btn-outline-info,
.btn-outline-warning,
.btn-outline-secondary {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-width: 2px;
    font-weight: 600;
}

.btn-outline-primary:hover,
.btn-outline-success:hover,
.btn-outline-info:hover,
.btn-outline-warning:hover,
.btn-outline-secondary:hover {
    background: rgba(255, 255, 255, 0.4);
}

.btn-outline-primary i,
.btn-outline-success i,
.btn-outline-info i,
.btn-outline-warning i,
.btn-outline-secondary i {
    filter: drop-shadow(0 2px 4px rgba(255, 255, 255, 0.5));
}

/* Giữ màu đậm cho nút thao tác nhanh trong dashboard */
.card .btn-outline-primary,
.card .btn-outline-success,
.card .btn-outline-info,
.card .btn-outline-warning,
.card .btn-outline-secondary {
    background: white !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

.card .btn-outline-primary:hover {
    background: #0d6efd !important;
    color: white !important;
}

.card .btn-outline-success:hover {
    background: #198754 !important;
    color: white !important;
}

.card .btn-outline-info:hover {
    background: #0dcaf0 !important;
    color: white !important;
}

.card .btn-outline-warning:hover {
    background: #ffc107 !important;
    color: #000 !important;
}

.card .btn-outline-secondary:hover {
    background: #6c757d !important;
    color: white !important;
}
</style>

<?php require_once 'views/layouts/footer.php'; ?>

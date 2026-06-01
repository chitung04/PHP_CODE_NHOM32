<?php require_once 'views/layouts/header.php'; ?>

<div class="mb-4">
    <h2><i class="bi bi-upc-scan me-2"></i>Quản lý mã Barcode</h2>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Thông tin</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <h3 class="text-primary mb-0"><?php echo count($medicines); ?></h3>
                            <small class="text-muted">Tổng số thuốc</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-success text-white rounded">
                            <h3 class="mb-0"><?php echo $withBarcode; ?></h3>
                            <small>Đã có barcode</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-warning text-dark rounded">
                            <h3 class="mb-0"><?php echo $withoutBarcode; ?></h3>
                            <small>Chưa có barcode</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Hành động</h5>
                </div>
            </div>
            <div class="card-body">
                <button class="btn btn-success btn-lg me-2" onclick="generateAllBarcodes()">
                    <i class="bi bi-magic me-2"></i>Tạo barcode cho tất cả thuốc
                </button>
                <button class="btn btn-primary btn-lg me-2" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>In tất cả barcode
                </button>
                <a href="index.php?page=medicines" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Danh sách thuốc và mã Barcode</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="medicineTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên thuốc</th>
                                <th>Barcode</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicines as $med): ?>
                            <tr>
                                <td><?php echo $med['medicine_id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($med['medicine_name']); ?></strong>
                                    <?php if (!empty($med['category_name'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($med['category_name']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($med['barcode'])): ?>
                                        <code class="fs-5"><?php echo htmlspecialchars($med['barcode']); ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa có</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($med['barcode'])): ?>
                                        <span class="badge bg-success">✅ Có mã</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">⚠️ Chưa có</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($med['barcode'])): ?>
                                        <button class="btn btn-sm btn-primary" onclick="printSingleBarcode(<?php echo $med['medicine_id']; ?>, '<?php echo htmlspecialchars($med['medicine_name']); ?>', '<?php echo $med['barcode']; ?>')">
                                            <i class="bi bi-printer"></i> In
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-success" onclick="generateSingleBarcode(<?php echo $med['medicine_id']; ?>)">
                                            <i class="bi bi-magic"></i> Tạo mã
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Area (ẩn trên màn hình, chỉ hiện khi in) -->
<div id="printArea" style="display: none;">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printArea, #printArea * {
                visibility: visible;
            }
            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .barcode-item {
                page-break-inside: avoid;
                border: 1px dashed #ccc;
                padding: 10px;
                margin: 10px;
                display: inline-block;
                width: 200px;
                text-align: center;
            }
        }
    </style>
    <div id="printContent"></div>
</div>

<script>
// Tạo barcode cho tất cả thuốc
function generateAllBarcodes() {
    if (!confirm('Bạn có chắc muốn tạo barcode cho TẤT CẢ thuốc chưa có mã?\n\nHệ thống sẽ tự động tạo mã theo format: 893 + ID thuốc')) {
        return;
    }
    
    // Hiển thị loading
    const btn = event.target;
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang tạo...';
    
    // Gọi API
    fetch('ajax/generate_all_barcodes.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Đã tạo barcode cho ' + data.count + ' thuốc!');
            location.reload();
        } else {
            alert('❌ Lỗi: ' + data.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-magic me-2"></i>Tạo barcode cho tất cả thuốc';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Lỗi kết nối');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-magic me-2"></i>Tạo barcode cho tất cả thuốc';
    });
}

// Tạo barcode cho 1 thuốc
function generateSingleBarcode(medicineId) {
    fetch('ajax/generate_single_barcode.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ medicine_id: medicineId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Đã tạo barcode: ' + data.barcode);
            location.reload();
        } else {
            alert('❌ Lỗi: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Lỗi kết nối');
    });
}

// In barcode của 1 thuốc
function printSingleBarcode(id, name, barcode) {
    const printContent = document.getElementById('printContent');
    printContent.innerHTML = `
        <div class="barcode-item">
            <h4>${name}</h4>
            <p style="font-size: 24px; font-family: monospace; letter-spacing: 2px;">${barcode}</p>
            <p><small>ID: ${id}</small></p>
        </div>
    `;
    window.print();
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>

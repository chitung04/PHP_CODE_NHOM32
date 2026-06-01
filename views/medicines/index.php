<?php 
require_once 'views/layouts/header.php'; 
require_once 'helpers/secure_session.php';
require_once 'helpers/url_helper.php';

// Kiểm tra xem QR code có thể hoạt động không
$qrCodeEnabled = canQRCodeWork();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <?php if (isManager()): ?>
        <h2><i class="bi bi-capsule me-2"></i>Quản lý thuốc</h2>
    <?php else: ?>
        <h2><i class="bi bi-search me-2"></i>Tra cứu thuốc</h2>
        <div class="text-muted">
            <i class="bi bi-info-circle me-1"></i>Tìm kiếm thông tin thuốc và kiểm tra tồn kho
        </div>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-12">
                <?php if (isManager()): ?>
                    <h5 class="mb-3">Danh sách thuốc</h5>
                <?php else: ?>
                    <h5 class="mb-3">Tìm kiếm thuốc</h5>
                <?php endif; ?>
                
                <!-- Bộ lọc nâng cao -->
                <div class="row g-2">
                    <!-- Tìm kiếm -->
                    <div class="col-md-4">
                        <div class="search-container position-relative">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="searchInput" 
                                       placeholder="Nhập tên thuốc để tìm kiếm..." autocomplete="off">
                            </div>
                            <div id="searchSuggestions" class="position-absolute w-100 bg-white border rounded shadow-sm" 
                                 style="top: 100%; z-index: 1000; display: none; max-height: 300px; overflow-y: auto;">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lọc theo danh mục -->
                    <div class="col-md-2">
                        <select class="form-select" id="filterCategory">
                            <option value="">Tất cả danh mục</option>
                            <?php
                            $db = Database::getInstance();
                            require_once 'helpers/pharmacy.php';
                            $pharmacyId = requirePharmacyId();
                            
                            $categoriesRaw = $db->query("
                                SELECT DISTINCT c.category_id, c.category_name 
                                FROM categories c
                                INNER JOIN medicines m ON c.category_id = m.category_id
                                WHERE c.pharmacy_id = ? AND m.pharmacy_id = ?
                                ORDER BY c.category_name ASC
                            ", [$pharmacyId, $pharmacyId])->fetchAll();
                            
                            $categories = [];
                            $seenNames = [];
                            foreach ($categoriesRaw as $cat) {
                                $name = trim($cat['category_name']);
                                if (!in_array($name, $seenNames)) {
                                    $seenNames[] = $name;
                                    $categories[] = $cat;
                                }
                            }
                            
                            foreach ($categories as $cat):
                            ?>
                                <option value="<?php echo $cat['category_id']; ?>">
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Lọc theo đơn vị -->
                    <div class="col-md-2">
                        <select class="form-select" id="filterUnit">
                            <option value="">Tất cả đơn vị</option>
                            <?php
                            $unitsRaw = $db->query("
                                SELECT DISTINCT u.unit_id, u.unit_name 
                                FROM units u
                                INNER JOIN medicines m ON u.unit_id = m.unit_id
                                WHERE u.pharmacy_id = ? AND m.pharmacy_id = ?
                                ORDER BY u.unit_name ASC
                            ", [$pharmacyId, $pharmacyId])->fetchAll();
                            
                            $units = [];
                            $seenUnits = [];
                            foreach ($unitsRaw as $unit) {
                                $name = trim($unit['unit_name']);
                                if (!in_array($name, $seenUnits)) {
                                    $seenUnits[] = $name;
                                    $units[] = $unit;
                                }
                            }
                            
                            foreach ($units as $unit):
                            ?>
                                <option value="<?php echo $unit['unit_id']; ?>">
                                    <?php echo htmlspecialchars($unit['unit_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Lọc theo tồn kho -->
                    <div class="col-md-2">
                        <select class="form-select" id="filterStock">
                            <option value="">Tất cả tồn kho</option>
                            <option value="in_stock">Còn hàng (>0)</option>
                            <option value="low_stock">Sắp hết (<10)</option>
                            <option value="out_of_stock">Hết hàng (=0)</option>
                        </select>
                    </div>
                    
                    <!-- Nút Lọc -->
                    <div class="col-md-1">
                        <button class="btn btn-primary w-100" id="applyFiltersBtn">
                            <i class="bi bi-funnel me-1"></i>Lọc
                        </button>
                    </div>
                    
                    <!-- Nút reset -->
                    <div class="col-md-1">
                        <button class="btn btn-outline-secondary w-100" id="resetFilters">
                            <i class="bi bi-arrow-clockwise me-1"></i>Đặt lại
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="medicinesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên thuốc</th>
                        <th>Barcode</th>
                        <th>Danh mục</th>
                        <th>Đơn vị</th>
                        <th>Giá bán</th>
                        <th>Tồn kho</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($medicines)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Chưa có thuốc nào
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $stt = 1; foreach ($medicines as $medicine): ?>
                            <tr data-category-id="<?php echo $medicine['category_id'] ?? ''; ?>" 
                                data-unit-id="<?php echo $medicine['unit_id'] ?? ''; ?>"
                                data-inventory="<?php echo $medicine['inventory'] ?? 0; ?>">
                                <td><?php echo $stt++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($medicine['medicine_name']); ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($medicine['barcode'])): ?>
                                        <code class="text-dark"><?php echo htmlspecialchars($medicine['barcode']); ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($medicine['category_name']): ?>
                                        <span class="badge bg-info">
                                            <?php echo htmlspecialchars($medicine['category_name']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($medicine['unit_name'] ?? '-'); ?></td>
                                <td>
                                    <strong class="text-success">
                                        <?php echo number_format($medicine['price'], 0, ',', '.'); ?>đ
                                    </strong>
                                </td>
                                <td>
                                    <?php 
                                    $inventory = $medicine['inventory'];
                                    $badgeClass = $inventory < LOW_STOCK_THRESHOLD ? 'bg-danger' : 'bg-success';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo $inventory; ?> <?php echo htmlspecialchars($medicine['unit_name'] ?? ''); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-success add-to-cart" 
                                                data-id="<?php echo $medicine['medicine_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($medicine['medicine_name']); ?>"
                                                title="Thêm vào đơn hàng">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                        <a href="index.php?page=medicines&action=view&id=<?php echo $medicine['medicine_id']; ?>" 
                                           class="btn btn-outline-info" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (isManager()): ?>
                                            <a href="index.php?page=medicines&action=edit&id=<?php echo $medicine['medicine_id']; ?>" 
                                               class="btn btn-outline-primary" title="Sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?page=medicines&action=delete&id=<?php echo $medicine['medicine_id']; ?>" 
                                               class="btn btn-outline-danger" title="Xóa"
                                               onclick="return confirmDelete('Bạn có chắc chắn muốn xóa thuốc này? Thuốc sẽ được ẩn để giữ lịch sử giao dịch.')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
console.log('Medicine search loaded');

let searchTimeout;

// Simple table search function
function searchTable(keyword) {
    console.log('Searching table for:', keyword);
    
    const table = document.getElementById('medicinesTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    let visibleCount = 0;
    let firstVisibleRow = null;
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const text = row.textContent || row.innerText;
        
        if (keyword === '' || text.toLowerCase().indexOf(keyword.toLowerCase()) > -1) {
            row.style.display = '';
            visibleCount++;
            
            // Remember first visible row for auto-scroll
            if (!firstVisibleRow) {
                firstVisibleRow = row;
            }
        } else {
            row.style.display = 'none';
        }
    }
    
    console.log('Found', visibleCount, 'matching rows');
    
    // Auto-scroll to first result if searching and found results
    if (keyword && visibleCount > 0 && firstVisibleRow) {
        setTimeout(() => {
            firstVisibleRow.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
            // Highlight the first result briefly
            firstVisibleRow.style.backgroundColor = '#e3f2fd';
            setTimeout(() => {
                firstVisibleRow.style.backgroundColor = '';
            }, 2000);
        }, 100);
    }
    
    // Show message if no results
    if (visibleCount === 0 && keyword !== '') {
        showNoResultsMessage();
    } else if (keyword === '') {
        hideNoResultsMessage();
    }
}

// Show no results message
function showNoResultsMessage() {
    const tbody = document.querySelector('#medicinesTable tbody');
    if (!document.getElementById('no-results-row')) {
        const noResultsRow = document.createElement('tr');
        noResultsRow.id = 'no-results-row';
        noResultsRow.innerHTML = `
            <td colspan="8" class="text-center text-muted py-4">
                <i class="bi bi-search fs-1 d-block mb-2"></i>
                Không tìm thấy thuốc nào phù hợp
            </td>
        `;
        tbody.appendChild(noResultsRow);
    }
}

// Hide no results message
function hideNoResultsMessage() {
    const noResultsRow = document.getElementById('no-results-row');
    if (noResultsRow) {
        noResultsRow.remove();
    }
}

// AJAX search for suggestions using fetch (same as sales page)
function searchSuggestions(keyword) {
    if (keyword.length < 2) {
        document.getElementById('searchSuggestions').style.display = 'none';
        return;
    }
    
    console.log('Getting suggestions for:', keyword);
    
    fetch('ajax/search_medicine.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'keyword=' + encodeURIComponent(keyword)
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Suggestions response:', data);
        
        if (data.success && data.medicines && data.medicines.length > 0) {
            let html = '';
            data.medicines.slice(0, 5).forEach(function(medicine) { // Limit to 5 suggestions
                const inventory = medicine.inventory || 0;
                const stockClass = inventory < 10 ? 'text-danger' : 'text-success';
                
                html += `
                    <div class="suggestion-item p-2 border-bottom" style="cursor: pointer;" 
                         data-name="${medicine.medicine_name}">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>${medicine.medicine_name}</strong>
                                <br><small class="text-muted">${medicine.category_name || 'Chưa phân loại'}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-primary">${new Intl.NumberFormat('vi-VN').format(medicine.price)}đ</div>
                                <small class="${stockClass}">Tồn: ${inventory}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('searchSuggestions').innerHTML = html;
            document.getElementById('searchSuggestions').style.display = 'block';
            console.log('Suggestions displayed');
        } else {
            document.getElementById('searchSuggestions').innerHTML = '<div class="p-2 text-muted text-center">Không tìm thấy gợi ý</div>';
            document.getElementById('searchSuggestions').style.display = 'block';
            console.log('No suggestions found');
        }
    })
    .catch(error => {
        console.error('Search error:', error);
        document.getElementById('searchSuggestions').style.display = 'none';
    });
}

// ============ CODE CŨ - KHÔNG DÙNG NỮA ============
// Các hàm này được thay thế bằng applySalesFilters() ở dưới
// Để tránh conflict, ta comment lại event listeners cũ

// // Search input event
// document.getElementById('searchInput').addEventListener('input', function() {
//     const keyword = this.value.trim();
//     console.log('Input changed to:', keyword);
//     
//     clearTimeout(searchTimeout);
//     
//     // Always search table immediately
//     searchTable(keyword);
//     
//     // Show suggestions if keyword is long enough
//     if (keyword.length >= 2) {
//         searchTimeout = setTimeout(() => searchSuggestions(keyword), 300);
//     } else {
//         document.getElementById('searchSuggestions').style.display = 'none';
//     }
// });

// // Search button click
// document.getElementById('searchButton').addEventListener('click', function() {
//     const keyword = document.getElementById('searchInput').value.trim();
//     console.log('Search button clicked with:', keyword);
//     searchTable(keyword);
//     document.getElementById('searchSuggestions').style.display = 'none';
// });

// // Enter key search
// document.getElementById('searchInput').addEventListener('keypress', function(e) {
//     if (e.key === 'Enter') {
//         const keyword = this.value.trim();
//         console.log('Enter pressed with:', keyword);
//         searchTable(keyword);
//         document.getElementById('searchSuggestions').style.display = 'none';
//     }
// });

// ============ HẾT CODE CŨ ============

// Click on suggestion
document.addEventListener('click', function(e) {
    if (e.target.closest('#searchSuggestions .suggestion-item')) {
        const item = e.target.closest('.suggestion-item');
        const name = item.getAttribute('data-name');
        document.getElementById('searchInput').value = name;
        document.getElementById('searchSuggestions').style.display = 'none';
        searchTable(name);
    }
    
    // Hide suggestions when clicking outside
    if (!e.target.closest('.search-container')) {
        document.getElementById('searchSuggestions').style.display = 'none';
    }
});

// Test QR Code function
function testQRCode(qrCode) {
    console.log('Testing QR Code:', qrCode);
    
    // Tạo URL để test QR code
    const testUrl = 'public_medicine_info.php?qr=' + encodeURIComponent(qrCode);
    
    // Mở trong tab mới
    window.open(testUrl, '_blank');
}

// View Medicine Info function
function viewMedicineInfo(qrCode) {
    console.log('Viewing medicine info for:', qrCode);
    
    // Tạo URL xem thông tin thuốc
    const medicineUrl = 'public_medicine_info.php?qr=' + encodeURIComponent(qrCode);
    
    // Mở trong tab mới
    window.open(medicineUrl, '_blank');
}

// Add to cart functionality using fetch
document.addEventListener('click', function(e) {
    if (e.target.closest('.add-to-cart')) {
        const btn = e.target.closest('.add-to-cart');
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        
        if (!confirm('Thêm "' + name + '" vào đơn hàng?')) {
            return;
        }
        
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        
        fetch('ajax/add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'medicine_id=' + encodeURIComponent(id) + '&quantity=1'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Đã thêm vào đơn hàng!\nVào trang "Bán hàng" để xem chi tiết.');
                btn.innerHTML = '<i class="bi bi-check"></i>';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
            } else {
                alert('❌ ' + (data.message || 'Không thể thêm sản phẩm'));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-plus"></i>';
            }
        })
        .catch(error => {
            console.error('Add to cart error:', error);
            alert('❌ Lỗi kết nối. Vui lòng thử lại.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-plus"></i>';
        });
    }
});

console.log('Medicine search script ready');

// ===== BỘ LỌC NÂNG CAO ĐƯỢC HỢP NHẤT =====
// Đợi DOM load xong
document.addEventListener('DOMContentLoaded', function() {
    const filterCategory = document.getElementById('filterCategory');
    const filterUnit = document.getElementById('filterUnit');
    const filterStock = document.getElementById('filterStock');
    const applyFiltersBtn = document.getElementById('applyFiltersBtn');
    const resetFiltersBtn = document.getElementById('resetFilters');
    const searchInput = document.getElementById('searchInput');
    
    if (!filterCategory || !filterUnit || !filterStock || !applyFiltersBtn || !resetFiltersBtn || !searchInput) {
        console.error('Không tìm thấy các phần tử filter!', {
            filterCategory, filterUnit, filterStock, applyFiltersBtn, resetFiltersBtn, searchInput
        });
        return;
    }
    
    console.log('✅ Bộ lọc nâng cao đã được kích hoạt!');

    // Hàm lọc table - HỢP NHẤT tất cả bộ lọc
    function applyAllFilters() {
        const searchKeyword = searchInput.value.toLowerCase().trim();
        const categoryValue = filterCategory.value;
        const unitValue = filterUnit.value;
        const stockValue = filterStock.value;
        
        console.log('🔍 Applying ALL filters:', {searchKeyword, categoryValue, unitValue, stockValue});
        
        const rows = document.querySelectorAll('#medicinesTable tbody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            // Skip if no cells - invalid row
            if (!row.cells || row.cells.length === 0) {
                return;
            }
            
            // Skip if this is the "no medicines" row or no-result-row
            if (row.cells.length === 1 && (row.cells[0].colSpan === 8 || row.className.includes('no-result-row'))) {
                row.style.display = 'none';
                return;
            }
            
            let showRow = true;
            
            // Lọc theo tìm kiếm (kiểm tra tên thuốc và barcode)
            if (searchKeyword && showRow) {
                const medicineName = row.cells[1]?.textContent.toLowerCase() || '';
                const barcode = row.cells[2]?.textContent.toLowerCase() || '';
                if (!medicineName.includes(searchKeyword) && !barcode.includes(searchKeyword)) {
                    showRow = false;
                }
            }
            
            // Lọc theo danh mục
            if (categoryValue && showRow) {
                const rowCategoryId = row.getAttribute('data-category-id');
                if (rowCategoryId !== categoryValue) {
                    showRow = false;
                }
            }
            
            // Lọc theo đơn vị
            if (unitValue && showRow) {
                const rowUnitId = row.getAttribute('data-unit-id');
                if (rowUnitId !== unitValue) {
                    showRow = false;
                }
            }
            
            // Lọc theo tồn kho
            if (stockValue && showRow) {
                const inventory = parseInt(row.getAttribute('data-inventory') || 0);
                
                if (stockValue === 'in_stock') {
                    // Còn hàng (>0)
                    if (inventory <= 0) {
                        showRow = false;
                    }
                } else if (stockValue === 'low_stock') {
                    // Sắp hết (<10)
                    if (inventory >= 10 || inventory <= 0) {
                        showRow = false;
                    }
                } else if (stockValue === 'out_of_stock') {
                    // Hết hàng (=0)
                    if (inventory !== 0) {
                        showRow = false;
                    }
                }
            }
            
            // Hiển thị/ẩn row
            row.style.display = showRow ? '' : 'none';
            if (showRow) visibleCount++;
        });
        
        // Hiển thị thông báo nếu không có kết quả
        const tbody = document.querySelector('#medicinesTable tbody');
        let noResultRow = tbody?.querySelector('.no-result-row');
        
        if (visibleCount === 0) {
            if (!noResultRow) {
                noResultRow = document.createElement('tr');
                noResultRow.className = 'no-result-row';
                noResultRow.innerHTML = `
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="mt-2 text-muted">Không tìm thấy thuốc phù hợp với bộ lọc</p>
                    </td>
                `;
                tbody.appendChild(noResultRow);
            }
        } else if (noResultRow) {
            noResultRow.remove();
        }
        
        console.log(`✅ Filtered Results: ${visibleCount} rows visible`);
    }

    // Gắn sự kiện cho nút LỌC (chỉ khi ấn nút thì lọc)
    applyFiltersBtn.addEventListener('click', function() {
        console.log('🔘 Filter button clicked');
        applyAllFilters();
    });

    // Nút reset
    resetFiltersBtn.addEventListener('click', function() {
        console.log('🔄 Reset all filters');
        searchInput.value = '';
        filterCategory.value = '';
        filterUnit.value = '';
        filterStock.value = '';
        
        // Reset table display
        const rows = document.querySelectorAll('#medicinesTable tbody tr');
        rows.forEach(row => {
            row.style.display = '';
        });
        
        // Remove no result message
        const noResultRow = document.querySelector('#medicinesTable tbody .no-result-row');
        if (noResultRow) {
            noResultRow.remove();
        }
        
        // Hide suggestions
        const suggestions = document.getElementById('searchSuggestions');
        if (suggestions) {
            suggestions.style.display = 'none';
        }
        
        console.log('✅ All filters reset');
    });

    console.log('🎯 Bộ lọc nâng cao - Nhấn nút LỌC để áp dụng!');
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>

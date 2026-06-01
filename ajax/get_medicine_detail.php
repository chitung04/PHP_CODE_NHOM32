<?php
/**
 * AJAX endpoint để lấy chi tiết thuốc
 */

session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Medicine.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../helpers/pharmacy.php';

header('Content-Type: application/json');

try {
    // Kiểm tra đăng nhập
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Vui lòng đăng nhập');
    }
    
    // Kiểm tra pharmacy_id (nếu có helper)
    if (function_exists('getCurrentPharmacyId')) {
        $pharmacyId = getCurrentPharmacyId();
        if (!$pharmacyId) {
            // Nếu không có pharmacy_id, bỏ qua kiểm tra này
            $pharmacyId = null;
        }
    } else {
        $pharmacyId = null;
    }
    
    if (!isset($_POST['medicine_id']) || !is_numeric($_POST['medicine_id'])) {
        throw new Exception('ID thuốc không hợp lệ');
    }
    
    $medicineId = (int)$_POST['medicine_id'];
    $medicineModel = new Medicine();
    
    // Lấy thông tin thuốc
    $medicine = $medicineModel->getById($medicineId);
    if (!$medicine) {
        throw new Exception('Không tìm thấy thuốc');
    }
    
    // Kiểm tra thuốc có thuộc pharmacy này không (nếu có pharmacy_id)
    if ($pharmacyId && isset($medicine['pharmacy_id']) && $medicine['pharmacy_id'] != $pharmacyId) {
        throw new Exception('Không có quyền xem thuốc này');
    }
    
    // Lấy tổng tồn kho
    $totalInventory = $medicineModel->getTotalInventory($medicineId);
    
    // Lấy thông tin các lô thuốc
    $db = Database::getInstance();
    $sql = "SELECT b.*, s.supplier_name,
                   DATEDIFF(b.expiry_date, CURDATE()) as days_to_expiry
            FROM batches b
            LEFT JOIN suppliers s ON b.supplier_id = s.supplier_id
            WHERE b.medicine_id = ? AND b.status = 'active' AND b.quantity > 0
            ORDER BY b.expiry_date ASC";
    $stmt = $db->query($sql, [$medicineId]);
    $batches = $stmt->fetchAll();
    
    // Lấy lịch sử bán hàng gần đây
    if ($pharmacyId) {
        $sql = "SELECT id.*, i.invoice_number, i.created_at
                FROM invoice_details id
                JOIN invoices i ON id.invoice_id = i.invoice_id
                WHERE id.medicine_id = ? AND i.pharmacy_id = ?
                ORDER BY i.created_at DESC
                LIMIT 10";
        $stmt = $db->query($sql, [$medicineId, $pharmacyId]);
    } else {
        $sql = "SELECT id.*, i.invoice_number, i.created_at
                FROM invoice_details id
                JOIN invoices i ON id.invoice_id = i.invoice_id
                WHERE id.medicine_id = ?
                ORDER BY i.created_at DESC
                LIMIT 10";
        $stmt = $db->query($sql, [$medicineId]);
    }
    $salesHistory = $stmt->fetchAll();
    
    // Tính toán thống kê
    $totalSold = 0;
    $totalRevenue = 0;
    if (!empty($salesHistory)) {
        $totalSold = array_sum(array_column($salesHistory, 'quantity'));
        $totalRevenue = array_sum(array_column($salesHistory, 'subtotal'));
    }
    
    echo json_encode([
        'success' => true,
        'medicine' => $medicine,
        'totalInventory' => $totalInventory,
        'batches' => $batches,
        'salesHistory' => $salesHistory,
        'statistics' => [
            'totalSold' => $totalSold,
            'totalRevenue' => $totalRevenue
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Error in get_medicine_detail.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}
?>
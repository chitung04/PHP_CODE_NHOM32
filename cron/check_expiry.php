<?php
/**
 * Cron Job: Kiểm tra thuốc sắp hết hạn và tồn kho thấp
 * 
 * Chạy tự động mỗi ngày lúc 00:00
 * Tạo thông báo tự động cho quản lý
 * 
 * Cách chạy thủ công:
 * php cron/check_expiry.php
 */

// Đường dẫn tuyệt đối
$basePath = dirname(__DIR__);
require_once $basePath . '/config/config.php';
require_once $basePath . '/config/database.php';
require_once $basePath . '/models/Notification.php';
require_once $basePath . '/models/Batch.php';

// Log bắt đầu
$logFile = $basePath . '/logs/cron.log';
$startTime = date('Y-m-d H:i:s');
logMessage("=== CRON JOB STARTED: $startTime ===");

try {
    $db = Database::getInstance();
    
    // 1. Kiểm tra và cập nhật trạng thái lô thuốc đã hết hạn
    logMessage("Checking expired batches...");
    $expiredSql = "UPDATE batches 
                   SET status = 'expired' 
                   WHERE status = 'active' 
                   AND expiry_date < CURDATE()";
    $expiredCount = $db->execute($expiredSql);
    logMessage("Updated $expiredCount expired batches to 'expired' status");
    
    // 2. Lấy danh sách tất cả pharmacy_id
    $pharmacySql = "SELECT DISTINCT pharmacy_id FROM medicines WHERE pharmacy_id IS NOT NULL";
    $pharmacyStmt = $db->query($pharmacySql);
    $pharmacies = $pharmacyStmt->fetchAll();
    
    logMessage("Found " . count($pharmacies) . " pharmacies to check");
    
    foreach ($pharmacies as $pharmacy) {
        $pharmacyId = $pharmacy['pharmacy_id'];
        logMessage("Processing pharmacy_id: $pharmacyId");
        
        // 3. Kiểm tra thuốc sắp hết hạn (< 30 ngày)
        logMessage("  Checking expiring medicines...");
        $expiringSql = "SELECT b.batch_id, b.expiry_date, m.medicine_name, b.batch_number,
                        DATEDIFF(b.expiry_date, CURDATE()) as days_left
                        FROM batches b
                        JOIN medicines m ON b.medicine_id = m.medicine_id
                        WHERE b.pharmacy_id = ?
                        AND b.status = 'active' 
                        AND DATEDIFF(b.expiry_date, CURDATE()) <= ?
                        AND DATEDIFF(b.expiry_date, CURDATE()) > 0";
        
        $expiringStmt = $db->query($expiringSql, [$pharmacyId, EXPIRY_WARNING_DAYS]);
        $expiringBatches = $expiringStmt->fetchAll();
        
        logMessage("  Found " . count($expiringBatches) . " expiring batches");
        
        foreach ($expiringBatches as $batch) {
            // Kiểm tra xem đã có thông báo chưa
            $checkSql = "SELECT COUNT(*) as count FROM notifications 
                        WHERE pharmacy_id = ?
                        AND type = 'expiry_warning' 
                        AND reference_id = ? 
                        AND is_read = 0";
            $checkStmt = $db->query($checkSql, [$pharmacyId, $batch['batch_id']]);
            $exists = $checkStmt->fetch();
            
            if ($exists['count'] == 0) {
                $expiryDate = date('d/m/Y', strtotime($batch['expiry_date']));
                $message = "Lô thuốc {$batch['medicine_name']} (Lô: {$batch['batch_number']}) sắp hết hạn (hết hạn: {$expiryDate})";
                
                $insertSql = "INSERT INTO notifications (pharmacy_id, type, message, reference_id) 
                             VALUES (?, 'expiry_warning', ?, ?)";
                $db->execute($insertSql, [$pharmacyId, $message, $batch['batch_id']]);
                
                logMessage("  Created expiry notification for batch: {$batch['batch_number']}");
            }
        }
        
        // 4. Kiểm tra thuốc tồn kho thấp (< 10 đơn vị)
        logMessage("  Checking low stock medicines...");
        $lowStockSql = "SELECT m.medicine_id, m.medicine_name, u.unit_name,
                        COALESCE(SUM(b.quantity), 0) as total_stock
                        FROM medicines m
                        LEFT JOIN batches b ON m.medicine_id = b.medicine_id AND b.status = 'active'
                        LEFT JOIN units u ON m.unit_id = u.unit_id
                        WHERE m.pharmacy_id = ?
                        GROUP BY m.medicine_id, m.medicine_name, u.unit_name
                        HAVING total_stock < ?";
        
        $lowStockStmt = $db->query($lowStockSql, [$pharmacyId, LOW_STOCK_THRESHOLD]);
        $lowStockMedicines = $lowStockStmt->fetchAll();
        
        logMessage("  Found " . count($lowStockMedicines) . " low stock medicines");
        
        foreach ($lowStockMedicines as $medicine) {
            // Kiểm tra xem đã có thông báo chưa
            $checkSql = "SELECT COUNT(*) as count FROM notifications 
                        WHERE pharmacy_id = ?
                        AND type = 'low_stock' 
                        AND reference_id = ? 
                        AND is_read = 0";
            $checkStmt = $db->query($checkSql, [$pharmacyId, $medicine['medicine_id']]);
            $exists = $checkStmt->fetch();
            
            if ($exists['count'] == 0) {
                $message = "Thuốc {$medicine['medicine_name']} sắp hết hàng (còn {$medicine['total_stock']} {$medicine['unit_name']})";
                
                $insertSql = "INSERT INTO notifications (pharmacy_id, type, message, reference_id) 
                             VALUES (?, 'low_stock', ?, ?)";
                $db->execute($insertSql, [$pharmacyId, $message, $medicine['medicine_id']]);
                
                logMessage("  Created low stock notification for medicine: {$medicine['medicine_name']}");
            }
        }
    }
    
    // 5. Xóa thông báo cũ đã đọc (> 30 ngày)
    logMessage("Cleaning old read notifications...");
    $cleanupSql = "DELETE FROM notifications 
                   WHERE is_read = 1 
                   AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)";
    $cleanupCount = $db->execute($cleanupSql);
    logMessage("Deleted $cleanupCount old read notifications");
    
    $endTime = date('Y-m-d H:i:s');
    logMessage("=== CRON JOB COMPLETED: $endTime ===\n");
    
} catch (Exception $e) {
    logMessage("ERROR: " . $e->getMessage());
    logMessage("=== CRON JOB FAILED ===\n");
    exit(1);
}

/**
 * Ghi log
 */
function logMessage($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $message\n";
    
    // Ghi vào file
    file_put_contents($logFile, $logEntry, FILE_APPEND);
    
    // In ra console (khi chạy thủ công)
    echo $logEntry;
}

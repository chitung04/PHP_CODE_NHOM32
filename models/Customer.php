<?php
/**
 * Customer Model
 * Quản lý thông tin khách hàng
 */
require_once 'BaseModel.php';

class Customer extends BaseModel {
    protected $table = 'customers';
    protected $primaryKey = 'customer_id';
    
    /**
     * Tạo bảng customers nếu chưa tồn tại
     */
    public function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS customers (
            customer_id INT PRIMARY KEY AUTO_INCREMENT,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL UNIQUE,
            email VARCHAR(100),
            address TEXT,
            date_of_birth DATE,
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_by INT,
            is_active TINYINT(1) DEFAULT 1,
            FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
            INDEX idx_phone (phone),
            INDEX idx_full_name (full_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $this->db->exec($sql);
            return true;
        } catch (PDOException $e) {
            error_log("Error creating customers table: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Kiểm tra số điện thoại đã tồn tại chưa
     */
    public function phoneExists($phone, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE phone = ?";
        $params = [$phone];
        
        if ($excludeId) {
            $sql .= " AND {$this->primaryKey} != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['count'] > 0;
    }
    
    /**
     * Tìm kiếm khách hàng theo tên hoặc số điện thoại
     */
    public function search($keyword) {
        $sql = "SELECT c.*, u.full_name as created_by_name 
                FROM {$this->table} c
                LEFT JOIN users u ON c.created_by = u.user_id
                WHERE c.is_active = 1 
                AND (c.full_name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?)
                ORDER BY c.created_at DESC";
        
        $searchTerm = "%{$keyword}%";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Lấy tất cả khách hàng kèm thông tin người tạo
     */
    public function getAllWithCreator($activeOnly = true) {
        $sql = "SELECT c.*, u.full_name as created_by_name 
                FROM {$this->table} c
                LEFT JOIN users u ON c.created_by = u.user_id";
        
        if ($activeOnly) {
            $sql .= " WHERE c.is_active = 1";
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Lấy thông tin khách hàng theo ID kèm người tạo
     */
    public function getByIdWithCreator($id) {
        $sql = "SELECT c.*, u.full_name as created_by_name 
                FROM {$this->table} c
                LEFT JOIN users u ON c.created_by = u.user_id
                WHERE c.{$this->primaryKey} = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Lấy khách hàng theo số điện thoại
     */
    public function getByPhone($phone) {
        return $this->findOne("phone = ?", [$phone]);
    }
    
    /**
     * Đếm tổng số khách hàng
     */
    public function countActive() {
        return $this->count("is_active = 1");
    }
    
    /**
     * Vô hiệu hóa khách hàng (soft delete)
     */
    public function deactivate($id) {
        return $this->update($id, ['is_active' => 0]);
    }
    
    /**
     * Kích hoạt lại khách hàng
     */
    public function activate($id) {
        return $this->update($id, ['is_active' => 1]);
    }
    
    /**
     * Lấy lịch sử mua hàng của khách hàng
     */
    public function getPurchaseHistory($customerId, $limit = 10) {
        $sql = "SELECT i.*, u.full_name as staff_name
                FROM invoices i
                LEFT JOIN users u ON i.user_id = u.user_id
                WHERE i.customer_id = ?
                ORDER BY i.created_at DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId, $limit]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Thống kê tổng chi tiêu của khách hàng
     */
    public function getTotalSpent($customerId) {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) as total_spent
                FROM invoices
                WHERE customer_id = ? AND payment_status = 'paid'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId]);
        $result = $stmt->fetch();
        
        return $result['total_spent'];
    }
}

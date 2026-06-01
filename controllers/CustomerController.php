<?php
/**
 * Customer Controller
 * Xử lý các chức năng quản lý khách hàng
 */
require_once 'models/Customer.php';
require_once 'helpers/audit.php';

class CustomerController {
    private $customerModel;
    
    public function __construct() {
        $this->customerModel = new Customer();
        // Tạo bảng nếu chưa tồn tại
        $this->customerModel->createTable();
    }
    
    /**
     * Hiển thị danh sách khách hàng
     */
    public function index() {
        try {
            // Xử lý tìm kiếm
            $keyword = $_GET['search'] ?? '';
            
            if (!empty($keyword)) {
                $customers = $this->customerModel->search($keyword);
            } else {
                $customers = $this->customerModel->getAllWithCreator();
            }
            
            // Lấy thống kê
            $totalCustomers = $this->customerModel->countActive();
            
            require_once 'views/customers/index.php';
        } catch (Exception $e) {
            error_log("Error in CustomerController::index - " . $e->getMessage());
            $_SESSION['error'] = "Lỗi khi tải danh sách khách hàng: " . $e->getMessage();
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
    
    /**
     * Hiển thị form thêm khách hàng mới
     */
    public function create() {
        require_once 'views/customers/create.php';
    }
    
    /**
     * Xử lý thêm khách hàng mới
     */
    public function store() {
        try {
            // Kiểm tra method POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method");
            }
            
            // Lấy dữ liệu từ form
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $dateOfBirth = $_POST['date_of_birth'] ?? null;
            $notes = trim($_POST['notes'] ?? '');
            
            // Validate dữ liệu bắt buộc
            if (empty($fullName)) {
                throw new Exception("Vui lòng nhập họ tên khách hàng");
            }
            
            if (empty($phone)) {
                throw new Exception("Vui lòng nhập số điện thoại");
            }
            
            // Validate định dạng số điện thoại (10-11 số)
            if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
                throw new Exception("Số điện thoại không hợp lệ (phải là 10-11 chữ số)");
            }
            
            // Validate email nếu có
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email không hợp lệ");
            }
            
            // Kiểm tra số điện thoại đã tồn tại chưa
            if ($this->customerModel->phoneExists($phone)) {
                throw new Exception("Số điện thoại đã tồn tại trong hệ thống. Vui lòng nhập số khác.");
            }
            
            // Chuẩn bị dữ liệu
            $data = [
                'full_name' => $fullName,
                'phone' => $phone,
                'email' => !empty($email) ? $email : null,
                'address' => !empty($address) ? $address : null,
                'date_of_birth' => !empty($dateOfBirth) ? $dateOfBirth : null,
                'notes' => !empty($notes) ? $notes : null,
                'created_by' => $_SESSION['user_id']
            ];
            
            // Lưu vào database
            $customerId = $this->customerModel->create($data);
            
            if ($customerId) {
                // Ghi log audit
                auditCreate('customers', $customerId, [
                    'full_name' => $fullName,
                    'phone' => $phone
                ]);
                
                $_SESSION['success'] = "Thêm khách hàng thành công!";
                header('Location: index.php?page=customers');
                exit;
            } else {
                throw new Exception("Không thể lưu thông tin khách hàng");
            }
            
        } catch (PDOException $e) {
            error_log("Database error in CustomerController::store - " . $e->getMessage());
            $_SESSION['error'] = "Lỗi kết nối cơ sở dữ liệu. Vui lòng thử lại sau.";
            header('Location: index.php?page=customers&action=create');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=customers&action=create');
            exit;
        }
    }
    
    /**
     * Hiển thị chi tiết khách hàng
     */
    public function view() {
        try {
            $id = $_GET['id'] ?? 0;
            
            if (!$id) {
                throw new Exception("ID khách hàng không hợp lệ");
            }
            
            $customer = $this->customerModel->getByIdWithCreator($id);
            
            if (!$customer) {
                throw new Exception("Không tìm thấy khách hàng");
            }
            
            // Lấy lịch sử mua hàng
            $purchaseHistory = $this->customerModel->getPurchaseHistory($id);
            $totalSpent = $this->customerModel->getTotalSpent($id);
            
            require_once 'views/customers/view.php';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=customers');
            exit;
        }
    }
    
    /**
     * Hiển thị form sửa thông tin khách hàng
     */
    public function edit() {
        try {
            // Chỉ quản lý mới được sửa
            if (!isManager()) {
                throw new Exception("Bạn không có quyền sửa thông tin khách hàng");
            }
            
            $id = $_GET['id'] ?? 0;
            
            if (!$id) {
                throw new Exception("ID khách hàng không hợp lệ");
            }
            
            $customer = $this->customerModel->getById($id);
            
            if (!$customer) {
                throw new Exception("Không tìm thấy khách hàng");
            }
            
            require_once 'views/customers/edit.php';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?page=customers');
            exit;
        }
    }
    
    /**
     * Xử lý cập nhật thông tin khách hàng
     */
    public function update() {
        try {
            // Chỉ quản lý mới được sửa
            if (!isManager()) {
                throw new Exception("Bạn không có quyền sửa thông tin khách hàng");
            }
            
            // Kiểm tra method POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Invalid request method");
            }
            
            $id = $_POST['customer_id'] ?? 0;
            
            if (!$id) {
                throw new Exception("ID khách hàng không hợp lệ");
            }
            
            // Kiểm tra khách hàng tồn tại
            $existingCustomer = $this->customerModel->getById($id);
            if (!$existingCustomer) {
                throw new Exception("Không tìm thấy khách hàng cần sửa");
            }
            
            // Lấy dữ liệu từ form
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $dateOfBirth = $_POST['date_of_birth'] ?? null;
            $notes = trim($_POST['notes'] ?? '');
            
            // Validate dữ liệu bắt buộc
            if (empty($fullName)) {
                throw new Exception("Vui lòng nhập họ tên khách hàng");
            }
            
            if (empty($phone)) {
                throw new Exception("Vui lòng nhập số điện thoại");
            }
            
            // Validate định dạng số điện thoại
            if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
                throw new Exception("Số điện thoại không hợp lệ (phải là 10-11 chữ số)");
            }
            
            // Validate email nếu có
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email không hợp lệ");
            }
            
            // Kiểm tra số điện thoại trùng với khách hàng khác
            if ($this->customerModel->phoneExists($phone, $id)) {
                throw new Exception("Số điện thoại đã được sử dụng bởi khách hàng khác. Vui lòng nhập số khác.");
            }
            
            // Chuẩn bị dữ liệu
            $data = [
                'full_name' => $fullName,
                'phone' => $phone,
                'email' => !empty($email) ? $email : null,
                'address' => !empty($address) ? $address : null,
                'date_of_birth' => !empty($dateOfBirth) ? $dateOfBirth : null,
                'notes' => !empty($notes) ? $notes : null
            ];
            
            // Cập nhật database
            $result = $this->customerModel->update($id, $data);
            
            if ($result) {
                // Ghi log audit
                auditUpdate('customers', $id, $existingCustomer, [
                    'full_name' => $fullName,
                    'phone' => $phone
                ]);
                
                $_SESSION['success'] = "Cập nhật thông tin khách hàng thành công!";
                header('Location: index.php?page=customers&action=view&id=' . $id);
                exit;
            } else {
                throw new Exception("Không thể cập nhật thông tin khách hàng");
            }
            
        } catch (PDOException $e) {
            error_log("Database error in CustomerController::update - " . $e->getMessage());
            $_SESSION['error'] = "Lỗi kết nối cơ sở dữ liệu. Vui lòng thử lại sau.";
            $id = $_POST['customer_id'] ?? 0;
            header('Location: index.php?page=customers&action=edit&id=' . $id);
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $id = $_POST['customer_id'] ?? 0;
            header('Location: index.php?page=customers&action=edit&id=' . $id);
            exit;
        }
    }
    
    /**
     * Xử lý xóa khách hàng
     */
    public function delete() {
        try {
            // Chỉ quản lý mới được xóa
            if (!isManager()) {
                throw new Exception("Bạn không có quyền xóa khách hàng");
            }
            
            $id = $_GET['id'] ?? 0;
            
            if (!$id) {
                throw new Exception("ID khách hàng không hợp lệ");
            }
            
            // Kiểm tra khách hàng tồn tại
            $customer = $this->customerModel->getById($id);
            if (!$customer) {
                throw new Exception("Không tìm thấy khách hàng cần xóa");
            }
            
            // Kiểm tra khách hàng có lịch sử hóa đơn không
            $purchaseHistory = $this->customerModel->getPurchaseHistory($id, 1);
            
            if (!empty($purchaseHistory)) {
                // Nếu có lịch sử, chỉ vô hiệu hóa (soft delete)
                $result = $this->customerModel->deactivate($id);
                $message = "Khách hàng có lịch sử mua hàng nên đã được vô hiệu hóa thay vì xóa hoàn toàn.";
            } else {
                // Nếu không có lịch sử, xóa hoàn toàn
                $result = $this->customerModel->delete($id);
                $message = "Xóa khách hàng thành công!";
            }
            
            if ($result) {
                // Ghi log audit
                auditDelete('customers', $id, [
                    'full_name' => $customer['full_name'],
                    'phone' => $customer['phone']
                ]);
                
                $_SESSION['success'] = $message;
            } else {
                throw new Exception("Không thể xóa khách hàng");
            }
            
        } catch (PDOException $e) {
            error_log("Database error in CustomerController::delete - " . $e->getMessage());
            $_SESSION['error'] = "Lỗi kết nối cơ sở dữ liệu. Vui lòng thử lại sau.";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?page=customers');
        exit;
    }
}

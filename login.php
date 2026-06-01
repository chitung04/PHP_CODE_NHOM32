<?php
// ĐĂNG NHẬP - DUO PHARMA
ob_start();
session_start();

$error = '';

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Kiểm tra đơn giản
    if (($username === 'admin' || $username === 'nhanvien1' || $username === 'nhanvien2') && $password === '123456') {
        // Tạo session
        $_SESSION['user_id'] = ($username === 'admin') ? 1 : (($username === 'nhanvien1') ? 2 : 3);
        $_SESSION['username'] = $username;
        $_SESSION['full_name'] = ($username === 'admin') ? 'Quản lý' : (($username === 'nhanvien1') ? 'Nhân viên 1' : 'Nhân viên 2');
        $_SESSION['role'] = ($username === 'admin') ? 'manager' : 'staff';
        $_SESSION['pharmacy_id'] = 1;
        $_SESSION['is_root_admin'] = 0;
        
        // Chuyển hướng
        header('Location: index.php?page=dashboard');
        exit;
    } else {
        $error = 'Tên đăng nhập hoặc mật khẩu không đúng';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - DUO PHARMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('assets/images/bìa2.png') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(100, 130, 180, 0.75);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .login-container {
            position: relative;
            z-index: 1;
            max-width: 420px;
            width: 100%;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            color: white;
            padding: 35px 30px;
            text-align: center;
        }
        
        .logo-container {
            background: white;
            width: 80px;
            height: 80px;
            border-radius: 16px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        .logo-container img {
            max-width: 55px;
            max-height: 55px;
        }
        
        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        
        .login-header p {
            font-size: 0.9rem;
            opacity: 0.95;
            font-weight: 400;
        }
        
        .login-body {
            padding: 30px;
            background: white;
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .input-group {
            margin-bottom: 18px;
        }
        
        .input-group-text {
            background: white;
            border: 1px solid #ddd;
            border-right: none;
            color: #4A90E2;
            padding: 10px 12px;
        }
        
        .form-control {
            border: 1px solid #ddd;
            border-left: none;
            padding: 10px 15px;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: #4A90E2;
            box-shadow: none;
            outline: none;
        }
        
        .input-group:focus-within .input-group-text {
            border-color: #4A90E2;
        }
        
        .btn-toggle-password {
            border: 1px solid #ddd;
            border-left: none;
            background: white;
            color: #666;
            padding: 10px 12px;
        }
        
        .btn-toggle-password:hover {
            background: #f8f9fa;
            color: #4A90E2;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 10px 12px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .alert-danger {
            background: #fee;
            color: #c33;
        }
        
        .register-link {
            text-align: center;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #eee;
        }
        
        .register-link a {
            color: #4A90E2;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 15px;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            font-size: 0.85rem;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-card {
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <img src="assets/images/logo.png" alt="DUO PHARMA">
                </div>
                <h1>DUO PHARMA</h1>
                <p>Đăng nhập để tiếp tục</p>
            </div>
            
            <div class="login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" class="form-control" name="username" 
                                   placeholder="Nhập tên đăng nhập" required autofocus
                                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" class="form-control" name="password" 
                                   placeholder="Nhập mật khẩu" required id="password">
                            <button class="btn btn-toggle-password" type="button" id="togglePassword">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Đăng nhập
                    </button>
                </form>
                
                <div class="register-link">
                    <small class="text-muted">
                        Chưa có tài khoản? 
                        <a href="index.php?page=auth&action=register">Đăng ký ngay</a>
                    </small>
                </div>
            </div>
        </div>
        
        <div class="footer-text">
            <small>&copy; 2026 DUO PHARMA - Pharmacy Management System</small>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });
    </script>
</body>
</html>

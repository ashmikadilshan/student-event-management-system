<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .login-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #e4e6efff 0%, #e1dbe7ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            background: white;
            animation: slideUp 0.5s ease-out;
        }
        .login-header {
            background: linear-gradient(135deg, #86a3deff 0%, #83699dff 100%);
            color: whit;
            padding: 40px 30px;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }
        .login-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: inline-block;
            animation: pulse 2s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="login-header">
                    <div class="login-icon">👤</div>
                    <h2 class="mb-2">Student Login</h2>
                    <p class="mb-0">Access your account</p>
                </div>
                <div class="card-body p-5">
                        
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?php 
                                echo $_SESSION['error']; 
                                unset($_SESSION['error']);
                                ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <?php 
                                echo $_SESSION['success']; 
                                unset($_SESSION['success']);
                                ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="php/login_user.php" method="POST" id="loginForm">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <strong>📧 Email Address</strong>
                                </label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <strong>🔑 Password</strong>
                                </label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                <div class="invalid-feedback">Please enter your password.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <strong>🔓 Login</strong>
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-2">Don't have an account?</p>
                            <a href="register.php" class="btn btn-outline-primary btn-sm mb-3">📝 Register here</a>
                        </div>

                        <div class="divider text-center mb-4">
                            <small class="text-muted">Or</small>
                        </div>

                        <a href="admin_login.php" class="btn btn-outline-secondary w-100 btn-sm mb-3">
                            🔐 Admin Login
                        </a>
                        <a href="index.php" class="btn btn-light w-100 btn-sm">
                            🏠 Back to Home
                        </a>

                        <div class="mt-4 p-3 bg-light rounded border-start border-primary border-5">
                            <small><strong>💡 Demo Credentials:</strong><br>
                            📧 <code>john@student.lk</code><br>
                            🔑 <code>123456</code></small>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/validate.js"></script>
</body>
</html>
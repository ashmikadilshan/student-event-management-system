<?php
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: admin/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="admin-login-container">
        <div class="col-md-5">
            <div class="card admin-card">
                <div class="admin-header">
                    <div class="admin-icon">🔐</div>
                    <h2 class="mb-0">Admin Login</h2>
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

                    <form action="php/login_user.php" method="POST" id="adminLoginForm">
                        <input type="hidden" name="admin_login" value="1">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <strong>Email Address</strong>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">📧</span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter admin email" required>
                            </div>
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <strong>Password</strong>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">🔒</span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            </div>
                            <div class="invalid-feedback">Please enter your password.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <strong>🔓 Login as Admin</strong>
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-3">
                            <a href="login.php" class="text-decoration-none">← Regular User Login</a>
                        </p>
                        <a href="index.php" class="text-muted text-decoration-none">Back to Home</a>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded border-left-danger">
                        <small><strong>ℹ️ Admin Credentials:</strong><br>
                        <strong>Email:</strong> admin@uni.lk<br>
                        <strong>Password:</strong> Admin@123</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/validate.js"></script>
</body>
</html>

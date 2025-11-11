<?php
// Admin Setup Script - Run this once to create admin account
session_start();
require_once 'php/db_connect.php';

// Admin credentials
$admin_email = 'admin@uni.lk';
$admin_password = 'Admin@123';
$admin_name = 'System Administrator';

try {
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$admin_email]);
    $existing_admin = $stmt->fetch();

    if ($existing_admin) {
        // Update existing admin password
        $hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, name = ? WHERE email = ? AND role = 'admin'");
        $stmt->execute([$hashed_password, $admin_name, $admin_email]);
        $message = "✅ Admin account updated successfully!";
        $status = "success";
    } else {
        // Create new admin account
        $hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$admin_name, $admin_email, $hashed_password]);
        $message = "✅ Admin account created successfully!";
        $status = "success";
    }

} catch (PDOException $e) {
    $message = "❌ Database Error: " . $e->getMessage();
    $status = "error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .setup-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            background: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card setup-card">
                    <div class="card-body p-5 text-center">
                        <h2 class="mb-4">🔧 Admin Account Setup</h2>
                        
                        <?php if ($status === 'success'): ?>
                            <div class="alert alert-success" role="alert">
                                <h4 class="alert-heading"><?php echo $message; ?></h4>
                                <hr>
                                <p class="mb-0"><strong>Admin Credentials:</strong></p>
                                <p class="mb-1"><strong>Email:</strong> admin@uni.lk</p>
                                <p class="mb-3"><strong>Password:</strong> Admin@123</p>
                                <a href="admin_login.php" class="btn btn-success btn-lg">Go to Admin Login</a>
                                <br><br>
                                <small class="text-muted">Keep these credentials safe and change the password after first login.</small>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger" role="alert">
                                <h4 class="alert-heading"><?php echo $message; ?></h4>
                            </div>
                        <?php endif; ?>

                        <hr>
                        <small class="text-muted">
                            <p>This page sets up the admin account. You can visit this page anytime to reset the admin password.</p>
                            <p>⚠️ Default credentials shown above should be changed after first login for security.</p>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

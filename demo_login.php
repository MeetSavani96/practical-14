<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin Dashboard (Demo)</title>
    <link rel="stylesheet" href="css/basic_style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config_sqlite.php';
    
    // Redirect if already logged in
    if ($userAuth->isLoggedIn()) {
        header('Location: demo.php');
        exit;
    }
    
    $error = '';
    $success = '';
    
    // Handle login form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            if ($userAuth->login($username, $password)) {
                header('Location: demo.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
    
    // Handle success messages
    if (isset($_GET['success'])) {
        switch ($_GET['success']) {
            case 'logout':
                $success = 'You have been logged out successfully.';
                break;
        }
    }
    ?>

    <div class="container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="welcome-title">
                <i class="fas fa-rocket"></i>
                Welcome to Practice 14!
            </div>
            <div class="welcome-subtitle">
                Modern Admin Dashboard with Role-Based Access Control
            </div>
        </div>

        <!-- Login Card -->
        <div class="card" style="max-width: 500px; margin: 2rem auto;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: #374151; font-family: 'Space Grotesk', sans-serif; font-size: 2rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-shield-alt" style="color: #667eea; margin-right: 0.5rem;"></i>
                    Admin Login
                </h1>
                <p style="color: #6b7280; font-size: 1.1rem;">Sign in to access the dashboard</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i>
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Enter your username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>

            <!-- Demo Credentials -->
            <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(102, 126, 234, 0.1); border-radius: 16px; border: 2px solid rgba(102, 126, 234, 0.2);">
                <h3 style="color: #374151; margin-bottom: 1rem; font-size: 1.2rem;">
                    <i class="fas fa-key" style="color: #667eea; margin-right: 0.5rem;"></i>
                    Demo Accounts
                </h3>
                <div style="display: grid; gap: 0.75rem; font-size: 0.9rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                        <span><strong>superadmin</strong> / Super@123</span>
                        <span class="badge badge-new">Super Admin</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                        <span><strong>admin</strong> / Admin@123</span>
                        <span class="badge badge-popular">Admin</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                        <span><strong>moderator</strong> / Mod@123</span>
                        <span class="badge badge-featured">Moderator</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Overview -->
        <div class="quick-start-grid">
            <div class="quick-start-card">
                <div class="quick-start-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="quick-start-title">User Management</div>
                <div class="quick-start-description">
                    Manage users, roles, and permissions with real-time updates and search functionality.
                </div>
            </div>

            <div class="quick-start-card">
                <div class="quick-start-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="quick-start-title">Dashboard Analytics</div>
                <div class="quick-start-description">
                    View comprehensive statistics, user activity, and system performance metrics.
                </div>
            </div>

            <div class="quick-start-card">
                <div class="quick-start-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="quick-start-title">Security Features</div>
                <div class="quick-start-description">
                    Role-based access control, session management, and activity logging for security.
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus username field
            document.getElementById('username').focus();
            
            // Add loading state to form submission
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            form.addEventListener('submit', function() {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>

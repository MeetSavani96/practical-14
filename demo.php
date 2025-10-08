<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Practice 14 Demo</title>
    <link rel="stylesheet" href="css/basic_style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config_sqlite.php';
    
    // Require login
    if (!$userAuth->isLoggedIn()) {
        header('Location: demo_login.php');
        exit;
    }
    
    $currentUser = $userAuth->getCurrentUser();
    $dashboardStats = $adminManager->getDashboardStats();
    $users = $adminManager->getUsers('', 10, 0);
    
    // Handle AJAX requests
    if (isset($_POST['action'])) {
        header('Content-Type: application/json');
        
        switch ($_POST['action']) {
            case 'update_status':
                $userId = (int)$_POST['user_id'];
                $status = $_POST['status'];
                $success = $adminManager->updateUserStatus($userId, $status);
                echo json_encode(['success' => $success]);
                exit;
                
            case 'delete_user':
                $userId = (int)$_POST['user_id'];
                $success = $adminManager->deleteUser($userId);
                echo json_encode(['success' => $success]);
                exit;
        }
    }
    ?>

    <div class="container">
        <!-- Header Section -->
        <header class="header fade-in">
            <div class="header-content">
                <div>
                    <h1>
                        <i class="fas fa-tachometer-alt"></i>
                        Admin Dashboard
                    </h1>
                    <p>Welcome back, <?php echo htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']); ?>!</p>
                </div>
                
                <nav class="nav-menu">
                    <a href="demo.php" class="nav-item active">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                    <a href="#users" class="nav-item" onclick="scrollToSection('users')">
                        <i class="fas fa-users"></i>
                        Users
                    </a>
                    <a href="demo_login.php?success=logout" class="nav-item" onclick="return confirm('Are you sure you want to logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </nav>
            </div>
        </header>

        <!-- Welcome Banner for Demo -->
        <div class="welcome-banner">
            <div class="welcome-title">
                🎉 Practice 14 Demo Active!
            </div>
            <div class="welcome-subtitle">
                You're now logged in as <strong><?php echo ucfirst($currentUser['role']); ?></strong> - Explore all the features below
            </div>
            <div class="welcome-actions">
                <button class="btn btn-secondary" onclick="scrollToSection('stats')">
                    <i class="fas fa-chart-bar"></i>
                    View Statistics
                </button>
                <button class="btn btn-primary" onclick="scrollToSection('users')">
                    <i class="fas fa-users"></i>
                    Manage Users
                </button>
            </div>
        </div>

        <!-- Dashboard Statistics -->
        <section id="stats" class="stats-grid fade-in">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card-number"><?php echo $dashboardStats['total_users']; ?></div>
                <div class="stat-card-label">Total Users</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-card-number"><?php echo $dashboardStats['active_users']; ?></div>
                <div class="stat-card-label">Active Users</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-card-number"><?php echo $dashboardStats['admin_users']; ?></div>
                <div class="stat-card-label">Admin Users</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-card-number"><?php echo $dashboardStats['recent_logins']; ?></div>
                <div class="stat-card-label">Recent Logins</div>
            </div>
        </section>

        <!-- User Management Section -->
        <section id="users" class="card fade-in">
            <h2 style="color: #374151; margin-bottom: 2rem; font-family: 'Space Grotesk', sans-serif;">
                <i class="fas fa-users" style="color: #667eea; margin-right: 0.5rem;"></i>
                User Management
            </h2>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: rgba(255, 255, 255, 0.7); border-radius: 12px; overflow: hidden;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">User</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Email</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Role</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Status</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid #e5e7eb; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='rgba(102, 126, 234, 0.05)'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 1rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                        <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #374151;"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
                                        <div style="font-size: 0.85rem; color: #6b7280;">@<?php echo htmlspecialchars($user['username']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 1rem; color: #374151;"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="padding: 1rem;">
                                <span class="badge badge-<?php echo $user['role'] === 'super_admin' ? 'new' : ($user['role'] === 'admin' ? 'popular' : 'featured'); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <select onchange="updateUserStatus(<?php echo $user['id']; ?>, this.value)" style="padding: 0.5rem; border: 2px solid #e5e7eb; border-radius: 8px; background: white; color: #374151; font-weight: 500;">
                                    <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="display: flex; gap: 0.5rem;">
                                    <button onclick="editUser(<?php echo $user['id']; ?>)" class="btn btn-sm btn-secondary tooltip" data-tooltip="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($user['id'] !== $currentUser['id']): ?>
                                    <button onclick="deleteUser(<?php echo $user['id']; ?>)" class="btn btn-sm btn-danger tooltip" data-tooltip="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Progress Section -->
        <div class="progress-container fade-in">
            <div class="progress-title">
                <i class="fas fa-tasks"></i>
                Demo Progress
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: 100%;"></div>
            </div>
            <p style="color: #6b7280; margin: 0;">🎉 All features loaded successfully! You can now test the user management functionality.</p>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button class="fab tooltip" data-tooltip="Help & Info" onclick="showHelp()">
        <i class="fas fa-question"></i>
    </button>

    <script>
        // Smooth scrolling
        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Update user status
        function updateUserStatus(userId, status) {
            fetch('demo.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update_status&user_id=${userId}&status=${status}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('User status updated successfully!', 'success');
                } else {
                    showNotification('Failed to update user status.', 'error');
                }
            });
        }

        // Delete user
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                fetch('demo.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=delete_user&user_id=${userId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('User deleted successfully!', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showNotification('Failed to delete user.', 'error');
                    }
                });
            }
        }

        // Edit user (placeholder)
        function editUser(userId) {
            showNotification('Edit functionality would open a modal here!', 'info');
        }

        // Show help
        function showHelp() {
            alert(`Practice 14 Demo Features:

✅ Role-based dashboard access
✅ Real-time user statistics  
✅ Dynamic user management
✅ Status updates (Active/Inactive/Suspended)
✅ User deletion with confirmation
✅ Modern responsive design
✅ SQLite database (no server required)

Try changing user statuses or deleting users to see the functionality in action!`);
        }

        // Notification system
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type}`;
            notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'info'}-circle"></i> ${message}`;
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '10000';
            notification.style.minWidth = '300px';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Add fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.fade-in');
            elements.forEach((el, index) => {
                el.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>
</body>
</html>

<?php
// Handle logout
if (isset($_GET['success']) && $_GET['success'] === 'logout') {
    $userAuth->logout();
    header('Location: demo_login.php?success=logout');
    exit;
}
?>

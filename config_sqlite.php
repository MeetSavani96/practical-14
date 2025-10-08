<?php
/**
 * Practice 14 - Admin Dashboard Configuration (SQLite Version)
 * Quick demo version using SQLite - no MySQL server required
 */

// SQLite database file
define('DB_FILE', __DIR__ . '/prac14_admin.db');

// Security constants
define('HASH_COST', 12);
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 900); // 15 minutes

// User roles
define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_ADMIN', 'admin');
define('ROLE_MODERATOR', 'moderator');
define('ROLE_USER', 'user');

// User status
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_SUSPENDED', 'suspended');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * SQLite Database Connection Class
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $this->connect();
        $this->setupTables();
        $this->insertSampleData();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function connect() {
        try {
            $this->connection = new PDO(
                "sqlite:" . DB_FILE,
                null,
                null,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    private function setupTables() {
        // Users table
        $usersTable = "
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                first_name VARCHAR(50) NOT NULL,
                last_name VARCHAR(50) NOT NULL,
                role VARCHAR(20) DEFAULT 'user',
                status VARCHAR(20) DEFAULT 'active',
                last_login DATETIME NULL,
                login_attempts INTEGER DEFAULT 0,
                locked_until DATETIME NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )";
        
        // User sessions table
        $sessionsTable = "
            CREATE TABLE IF NOT EXISTS user_sessions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                session_id VARCHAR(128) UNIQUE NOT NULL,
                ip_address VARCHAR(45) NOT NULL,
                user_agent TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )";
        
        // Activity log table
        $activityTable = "
            CREATE TABLE IF NOT EXISTS activity_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                action VARCHAR(100) NOT NULL,
                description TEXT NOT NULL,
                ip_address VARCHAR(45) NOT NULL,
                user_agent TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )";
        
        $this->connection->exec($usersTable);
        $this->connection->exec($sessionsTable);
        $this->connection->exec($activityTable);
    }
    
    private function insertSampleData() {
        // Check if users already exist
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM users WHERE role IN ('super_admin', 'admin', 'moderator')");
        $stmt->execute();
        
        if ($stmt->fetchColumn() > 0) {
            return; // Sample data already exists
        }
        
        // Create sample admin users
        $users = [
            [
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'password' => password_hash('Super@123', PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'role' => 'super_admin'
            ],
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                'first_name' => 'Admin',
                'last_name' => 'User',
                'role' => 'admin'
            ],
            [
                'username' => 'moderator',
                'email' => 'moderator@example.com',
                'password' => password_hash('Mod@123', PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                'first_name' => 'Moderator',
                'last_name' => 'User',
                'role' => 'moderator'
            ],
            [
                'username' => 'john_doe',
                'email' => 'john@example.com',
                'password' => password_hash('User@123', PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'role' => 'user'
            ],
            [
                'username' => 'jane_smith',
                'email' => 'jane@example.com',
                'password' => password_hash('User@123', PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'role' => 'user'
            ]
        ];
        
        $sql = "INSERT INTO users (username, email, password_hash, first_name, last_name, role) 
                VALUES (:username, :email, :password, :first_name, :last_name, :role)";
        $stmt = $this->connection->prepare($sql);
        
        foreach ($users as $user) {
            $stmt->execute([
                ':username' => $user['username'],
                ':email' => $user['email'],
                ':password' => $user['password'],
                ':first_name' => $user['first_name'],
                ':last_name' => $user['last_name'],
                ':role' => $user['role']
            ]);
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

/**
 * User Authentication Class
 */
class UserAuth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function login($username, $password) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['login_time'] = time();
                
                // Update last login
                $updateStmt = $this->db->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    
    public function hasRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
}

/**
 * Admin Manager Class
 */
class AdminManager {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getDashboardStats() {
        $stats = [];
        
        // Total users
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $stmt->fetch()['count'];
        
        // Active users
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
        $stats['active_users'] = $stmt->fetch()['count'];
        
        // Admins
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role IN ('super_admin', 'admin')");
        $stats['admin_users'] = $stmt->fetch()['count'];
        
        // Recent logins (last 24 hours)
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE last_login >= datetime('now', '-1 day')");
        $stats['recent_logins'] = $stmt->fetch()['count'];
        
        return $stats;
    }
    
    public function getUsers($search = '', $limit = 20, $offset = 0) {
        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (username LIKE ? OR email LIKE ? OR first_name LIKE ? OR last_name LIKE ?)";
            $searchTerm = "%$search%";
            $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function updateUserStatus($userId, $status) {
        $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $userId]);
    }
    
    public function deleteUser($userId) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$userId]);
    }
    
    public function getActivityLog($limit = 50) {
        $sql = "SELECT a.*, u.username FROM activity_log a 
                LEFT JOIN users u ON a.user_id = u.id 
                ORDER BY a.created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}

/**
 * Security Utility Class
 */
class SecurityUtil {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    public static function sanitizeInput($input, $type = 'string') {
        switch ($type) {
            case 'email':
                return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'string':
            default:
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        }
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validatePassword($password) {
        return strlen($password) >= 8 &&
               preg_match('/[A-Z]/', $password) &&
               preg_match('/[a-z]/', $password) &&
               preg_match('/\d/', $password) &&
               preg_match('/[^A-Za-z0-9]/', $password);
    }
    
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_tokens'])) {
            $_SESSION['csrf_tokens'] = [];
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_tokens'][] = $token;
        
        // Keep only last 10 tokens
        if (count($_SESSION['csrf_tokens']) > 10) {
            array_shift($_SESSION['csrf_tokens']);
        }
        
        return $token;
    }
    
    public static function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
            return false;
        }
        
        $index = array_search($token, $_SESSION['csrf_tokens']);
        if ($index !== false) {
            // Remove used token
            unset($_SESSION['csrf_tokens'][$index]);
            $_SESSION['csrf_tokens'] = array_values($_SESSION['csrf_tokens']);
            return true;
        }
        
        return false;
    }
    
    public function logActivity($userId, $adminId, $actionType, $description, $targetUserId = null) {
        $query = "
            INSERT INTO activity_log (user_id, admin_id, action_type, description, target_user_id, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            $userId,
            $adminId,
            $actionType,
            $description,
            $targetUserId,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    }
}

// Initialize classes
$database = Database::getInstance();
$userAuth = new UserAuth();
$adminManager = new AdminManager();
$securityUtil = new SecurityUtil($database);
?>

<?php
/**
 * Admin Authentication Service
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Manages admin authentication, session regeneration,
 * brute-force rate limiting (Hostinger-safe), and role authorization.
 */

namespace App\Services;

use App\Config\Database;
use Exception;
use PDO;

class AuthService
{
    private const SESSION_KEY = 'shuddho_admin_user';
    private const RATE_LIMIT_FILE = '/storage/cache/admin_rate_limits.json';

    /**
     * Authenticate admin credentials with brute force protection
     * 
     * @param string $identifier Email or username
     * @param string $password Clear text password
     * @return array [success => bool, message => string, user => array|null]
     */
    public static function attempt(string $identifier, string $password): array
    {
        $identifier = trim($identifier);
        $ip = self::getClientIp();

        // 1. Rate Limit Check
        $rateLimit = self::checkRateLimit($ip);
        if (!$rateLimit['allowed']) {
            return [
                'success' => false,
                'message' => "Too many failed login attempts. Please wait {$rateLimit['retry_after_minutes']} minute(s) before trying again.",
                'user' => null
            ];
        }

        if (empty($identifier) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Please provide both username/email and password.',
                'user' => null
            ];
        }

        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT id, name, email, password_hash, role, status, last_login_at, last_login_ip 
                FROM admins 
                WHERE email = :identifier OR name = :identifier 
                LIMIT 1
            ");
            $stmt->execute([':identifier' => $identifier]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin || !password_verify($password, $admin['password_hash'])) {
                self::recordFailedAttempt($ip);
                return [
                    'success' => false,
                    'message' => 'Invalid login credentials.',
                    'user' => null
                ];
            }

            // Check admin status
            if ($admin['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Your account is suspended or inactive. Please contact system administrator.',
                    'user' => null
                ];
            }

            // Successful login: Clear rate limits for this IP
            self::clearRateLimit($ip);

            // Regenerate session ID to prevent session fixation attacks
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            session_regenerate_id(true);

            // Update last login timestamp and IP
            try {
                $updateStmt = $pdo->prepare("
                    UPDATE admins 
                    SET last_login_at = NOW(), last_login_ip = :ip 
                    WHERE id = :id
                ");
                $updateStmt->execute([':ip' => $ip, ':id' => $admin['id']]);
            } catch (Exception $e) {
                // Non-critical, ignore update failure
            }

            // Store minimal session data (never store password hash in session)
            $sessionData = [
                'id' => (int)$admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
                'logged_in_at' => time()
            ];

            $_SESSION[self::SESSION_KEY] = $sessionData;

            return [
                'success' => true,
                'message' => 'Login successful.',
                'user' => $sessionData
            ];

        } catch (Exception $e) {
            error_log("Admin auth error: " . $e->getMessage());

            // If database is not yet connected on initial setup, provide safe notice
            return [
                'success' => false,
                'message' => 'Database connection failed. Please verify your database settings in config/config.php.',
                'user' => null
            ];
        }
    }

    /**
     * Ensure session is started if headers not yet sent
     */
    private static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }
    }

    /**
     * Check if currently authenticated
     */
    public static function check(): bool
    {
        self::ensureSession();

        return !empty($_SESSION[self::SESSION_KEY]['id']);
    }

    /**
     * Get current authenticated admin user
     */
    public static function user(): ?array
    {
        self::ensureSession();

        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /**
     * Check if current admin has one of the specified roles
     * 
     * @param string|array $roles 'super_admin' or ['super_admin', 'admin']
     */
    public static function hasRole($roles): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        $roles = (array)$roles;
        return in_array($user['role'], $roles, true);
    }

    /**
     * Determine permissions based on role hierarchy
     */
    public static function can(string $action): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        $role = $user['role'];

        // Super Admin can do everything
        if ($role === 'super_admin') {
            return true;
        }

        // Admin permissions
        if ($role === 'admin') {
            // Admin can do almost everything except modifying other admins or critical system configs
            $restrictedForAdmin = ['manage_admins', 'system_backup', 'delete_database'];
            return !in_array($action, $restrictedForAdmin, true);
        }

        // Manager permissions (Operational only)
        if ($role === 'manager') {
            $allowedForManager = ['view_dashboard', 'manage_orders', 'view_products', 'update_order_status'];
            return in_array($action, $allowedForManager, true);
        }

        return false;
    }

    /**
     * Log out admin and destroy session securely
     */
    public static function logout(): void
    {
        self::ensureSession();

        unset($_SESSION[self::SESSION_KEY]);
        unset($_SESSION['_flash']);

        // Destroy session data and clear cookie
        $_SESSION = [];
        if (!headers_sent()) {
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }
            if (session_status() === PHP_SESSION_ACTIVE) {
                @session_regenerate_id(true);
            }
        }
    }

    /**
     * Check brute force attempts for the client IP
     */
    private static function checkRateLimit(string $ip): array
    {
        $filePath = dirname(__DIR__, 2) . self::RATE_LIMIT_FILE;
        if (!file_exists($filePath)) {
            return ['allowed' => true, 'retry_after_minutes' => 0];
        }

        $data = json_decode((string)file_get_contents($filePath), true);
        if (!is_array($data) || !isset($data[$ip])) {
            return ['allowed' => true, 'retry_after_minutes' => 0];
        }

        $record = $data[$ip];
        $maxAttempts = (int)config('security.max_login_attempts', 5);
        $lockoutSeconds = (int)config('security.lockout_time_seconds', 900); // 15 mins

        if ($record['attempts'] >= $maxAttempts) {
            $elapsed = time() - $record['last_attempt'];
            if ($elapsed < $lockoutSeconds) {
                $remaining = ceil(($lockoutSeconds - $elapsed) / 60);
                return ['allowed' => false, 'retry_after_minutes' => max(1, $remaining)];
            } else {
                // Lockout expired, reset counter
                self::clearRateLimit($ip);
            }
        }

        return ['allowed' => true, 'retry_after_minutes' => 0];
    }

    /**
     * Record a failed attempt
     */
    private static function recordFailedAttempt(string $ip): void
    {
        $filePath = dirname(__DIR__, 2) . self::RATE_LIMIT_FILE;
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $data = [];
        if (file_exists($filePath)) {
            $data = json_decode((string)file_get_contents($filePath), true) ?: [];
        }

        $now = time();
        if (isset($data[$ip])) {
            $data[$ip]['attempts'] += 1;
            $data[$ip]['last_attempt'] = $now;
        } else {
            $data[$ip] = [
                'attempts' => 1,
                'last_attempt' => $now
            ];
        }

        // Clean up entries older than 24 hours to keep file tiny
        foreach ($data as $k => $v) {
            if (($now - $v['last_attempt']) > 86400) {
                unset($data[$k]);
            }
        }

        @file_put_contents($filePath, json_encode($data), LOCK_EX);
    }

    /**
     * Clear failed attempts upon successful login
     */
    private static function clearRateLimit(string $ip): void
    {
        $filePath = dirname(__DIR__, 2) . self::RATE_LIMIT_FILE;
        if (!file_exists($filePath)) {
            return;
        }

        $data = json_decode((string)file_get_contents($filePath), true);
        if (is_array($data) && isset($data[$ip])) {
            unset($data[$ip]);
            @file_put_contents($filePath, json_encode($data), LOCK_EX);
        }
    }

    /**
     * Get reliable client IP address
     */
    public static function getClientIp(): string
    {
        $keys = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',  // Proxy / Load Balancer
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR'
        ];

        foreach ($keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ipList = explode(',', $_SERVER[$key]);
                $ip = trim($ipList[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
}

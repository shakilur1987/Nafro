<?php
/**
 * Application Bootstrap
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Initializes:
 * 1. PSR-4 compliant autoloader
 * 2. Secure sessions
 * 3. Configuration & Database Factory
 * 4. Global error and exception handling
 * 5. CSRF defense
 */

// Define Base Paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('UPLOADS_PATH', BASE_PATH . '/uploads');

// 1. PSR-4 Lightweight Class Autoloader
spl_autoload_register(function ($class) {
    $prefixApp = 'App\\';
    if (str_starts_with($class, $prefixApp)) {
        $relative = substr($class, strlen($prefixApp));
        
        // Special case: App\Config\ maps to config/
        if (str_starts_with($relative, 'Config\\')) {
            $classFile = CONFIG_PATH . '/' . lcfirst(substr($relative, 7)) . '.php';
            if (file_exists($classFile)) {
                require_once $classFile;
                return;
            }
        }

        $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// 2. Load Global Helpers
$helpersFile = APP_PATH . '/Helpers/functions.php';
if (file_exists($helpersFile)) {
    require_once $helpersFile;
}

// 3. Load Application Configuration
$config = config();
define('APP_DEBUG', (bool)($config['app_debug'] ?? false));
define('APP_ENV', (string)($config['app_env'] ?? 'production'));

// Set Timezone
date_default_timezone_set($config['timezone'] ?? 'Asia/Dhaka');

// 4. Register Custom Error and Exception Handler
\App\Services\ErrorHandler::register(APP_DEBUG, STORAGE_PATH . '/logs');

// 5. Initialize Database Factory Settings
if (!empty($config['db'])) {
    \App\Config\Database::init($config['db']);
}

// 6. Start Secure Session
if (session_status() === PHP_SESSION_NONE) {
    $sessionConfig = $config['session'] ?? [];
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

    session_set_cookie_params([
        'lifetime' => $sessionConfig['lifetime'] ?? 604800,
        'path' => $sessionConfig['path'] ?? '/',
        'domain' => $sessionConfig['domain'] ?? '',
        'secure' => $isHttps || ($sessionConfig['secure'] ?? false),
        'httponly' => $sessionConfig['httponly'] ?? true,
        'samesite' => $sessionConfig['samesite'] ?? 'Lax',
    ]);

    session_name($sessionConfig['name'] ?? 'SHUDDHO_SESSID');
    session_start();
}

// 7. Verify CSRF Token on state-modifying requests
\App\Middleware\CsrfMiddleware::handle();

return $config;

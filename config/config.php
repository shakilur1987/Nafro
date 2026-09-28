<?php
/**
 * Active Application Configuration
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * In production on Hostinger:
 * Edit these settings or set up your DB credentials.
 */

$exampleConfigPath = __DIR__ . '/config.example.php';
$baseConfig = file_exists($exampleConfigPath) ? require $exampleConfigPath : [];

// Environment variable overrides (if using Apache SetEnv or cPanel environment)
$dbHost = getenv('DB_HOST') ?: ($baseConfig['db']['host'] ?? 'localhost');
$dbPort = getenv('DB_PORT') ? (int)getenv('DB_PORT') : ($baseConfig['db']['port'] ?? 3306);
$dbName = getenv('DB_DATABASE') ?: ($baseConfig['db']['database'] ?? 'shuddho_ecommerce');
$dbUser = getenv('DB_USERNAME') ?: ($baseConfig['db']['username'] ?? 'root');
$dbPass = getenv('DB_PASSWORD') ?: ($baseConfig['db']['password'] ?? '');

$appEnv = getenv('APP_ENV') ?: ($baseConfig['app_env'] ?? 'development');
$appDebug = getenv('APP_DEBUG') !== false ? filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN) : ($appEnv === 'development');
$appUrl = getenv('APP_URL') ?: ($baseConfig['app_url'] ?? 'http://localhost');

$config = array_merge($baseConfig, [
    'app_env' => $appEnv,
    'app_debug' => $appDebug,
    'app_url' => rtrim($appUrl, '/'),
    'db' => [
        'host' => $dbHost,
        'port' => $dbPort,
        'database' => $dbName,
        'username' => $dbUser,
        'password' => $dbPass,
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    ]
]);

return $config;

<?php
/**
 * Database Singleton Connection Factory (PDO)
 * Ensures single connection per lifecycle, robust error handling,
 * and security parameters for MySQL/MariaDB on Hostinger.
 */

namespace App\Config;

use PDO;
use PDOException;
use Exception;

class Database
{
    private static ?PDO $instance = null;
    private static array $config = [];

    /**
     * Initialize connection settings
     */
    public static function init(array $config): void
    {
        self::$config = $config;
    }

    /**
     * Get the PDO database connection singleton
     * 
     * @return PDO
     * @throws Exception
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            if (empty(self::$config)) {
                $configFile = dirname(__DIR__) . '/config/config.php';
                if (file_exists($configFile)) {
                    $loaded = require $configFile;
                    self::$config = $loaded['db'] ?? [];
                }
            }

            $host = self::$config['host'] ?? 'localhost';
            $port = self::$config['port'] ?? 3306;
            $dbname = self::$config['database'] ?? '';
            $user = self::$config['username'] ?? '';
            $pass = self::$config['password'] ?? '';
            $charset = self::$config['charset'] ?? 'utf8mb4';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

            $options = self::$config['options'] ?? [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // In production, avoid leaking credentials or server details
                $errorMessage = "Database Connection Error: " . $e->getMessage();
                error_log($errorMessage);
                
                $isDebug = defined('APP_DEBUG') ? APP_DEBUG : false;
                if ($isDebug) {
                    throw new Exception("Database Connection Failed: " . $e->getMessage(), (int)$e->getCode());
                } else {
                    throw new Exception("A database error occurred. Please verify your database configuration.", 500);
                }
            }
        }

        return self::$instance;
    }

    /**
     * Test connection without throwing uncaught exceptions
     */
    public static function testConnection(): array
    {
        try {
            $pdo = self::getConnection();
            $stmt = $pdo->query('SELECT 1');
            return [
                'success' => true,
                'message' => 'Database connection successful.',
                'server_version' => $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Prevent cloning of singleton
     */
    private function __clone() {}

    /**
     * Prevent unserialize
     */
    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}

<?php
/**
 * Error & Exception Handler
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Safely captures PHP warnings, notices, fatal errors, and uncaught exceptions.
 * Logs full details to storage/logs/app.log and displays safe output to visitors.
 */

namespace App\Services;

use Throwable;
use ErrorException;

class ErrorHandler
{
    private static string $logPath = '';
    private static bool $debug = false;

    /**
     * Register global PHP error and exception handlers
     */
    public static function register(bool $debug = false, ?string $logDir = null): void
    {
        self::$debug = $debug;
        self::$logPath = ($logDir ?: dirname(__DIR__, 2) . '/storage/logs') . '/app.log';

        // Ensure log directory exists
        $dir = dirname(self::$logPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        // Set PHP reporting
        if (self::$debug) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
        } else {
            error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
            ini_set('display_errors', '0');
        }
        ini_set('log_errors', '1');
        ini_set('error_log', self::$logPath);

        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Convert PHP standard errors to ErrorException
     */
    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            // This error code is not included in error_reporting
            return false;
        }

        throw new ErrorException($message, 0, $severity, $file, $line);
    }

    /**
     * Handle uncaught exceptions
     */
    public static function handleException(Throwable $e): void
    {
        self::logException($e);

        $statusCode = 500;
        if (is_numeric($e->getCode()) && $e->getCode() >= 400 && $e->getCode() < 600) {
            $statusCode = (int)$e->getCode();
        }

        if (!headers_sent()) {
            http_response_code($statusCode);
        }

        // Check if request expects JSON
        $isJson = (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
            || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/'));

        if ($isJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => self::$debug ? $e->getMessage() : 'An internal server error occurred.',
                'trace' => self::$debug ? explode("\n", $e->getTraceAsString()) : null,
            ]);
            exit;
        }

        // HTML Error Page
        self::renderErrorPage($e, $statusCode);
        exit;
    }

    /**
     * Handle fatal errors during shutdown
     */
    public static function handleShutdown(): void
    {
        $error = error_get_last();
        if ($error !== null && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
            $exception = new ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']);
            self::handleException($exception);
        }
    }

    /**
     * Append error message to storage/logs/app.log
     */
    public static function logException(Throwable $e): void
    {
        $date = date('Y-m-d H:i:s');
        $message = sprintf(
            "[%s] %s: %s in %s:%d\nStack trace:\n%s\n----------------------------------------\n",
            $date,
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );

        @file_put_contents(self::$logPath, $message, FILE_APPEND | LOCK_EX);
    }

    /**
     * Render user-friendly HTML error page
     */
    private static function renderErrorPage(Throwable $e, int $statusCode): void
    {
        $title = $statusCode === 404 ? '404 - Page Not Found' : '500 - Server Error';
        $subtext = $statusCode === 404 
            ? 'The requested organic food page or item could not be found.' 
            : 'We encountered an unexpected error. Our team has been notified.';

        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($title) ?></title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                    background-color: #f7f9f6;
                    color: #1f2937;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                    margin: 0;
                    padding: 20px;
                    box-sizing: border-box;
                }
                .error-card {
                    background: #ffffff;
                    border-radius: 12px;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
                    max-width: 580px;
                    width: 100%;
                    padding: 40px 32px;
                    text-align: center;
                    border-top: 5px solid #16a34a;
                }
                .badge {
                    display: inline-block;
                    background: #eef8f1;
                    color: #15803d;
                    font-size: 14px;
                    font-weight: 600;
                    padding: 4px 12px;
                    border-radius: 20px;
                    margin-bottom: 16px;
                }
                h1 {
                    font-size: 26px;
                    margin: 0 0 12px;
                    color: #111827;
                }
                p {
                    font-size: 15px;
                    line-height: 1.6;
                    color: #4b5563;
                    margin: 0 0 24px;
                }
                .btn {
                    display: inline-block;
                    background: #16a34a;
                    color: #ffffff;
                    text-decoration: none;
                    font-weight: 600;
                    padding: 12px 28px;
                    border-radius: 8px;
                    transition: background 0.2s ease;
                }
                .btn:hover {
                    background: #15803d;
                }
                .debug-info {
                    margin-top: 30px;
                    text-align: left;
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    padding: 16px;
                    font-size: 13px;
                    overflow-x: auto;
                }
                .debug-info pre {
                    margin: 0;
                    white-space: pre-wrap;
                    word-break: break-all;
                }
            </style>
        </head>
        <body>
            <div class="error-card">
                <span class="badge">Shuddho Bazar</span>
                <h1><?= htmlspecialchars($title) ?></h1>
                <p><?= htmlspecialchars($subtext) ?></p>
                <a href="/" class="btn">Return to Homepage</a>

                <?php if (self::$debug): ?>
                    <div class="debug-info">
                        <strong>Developer Trace (Debug Mode Enabled):</strong>
                        <p style="color: #dc2626; margin: 8px 0;"><?= htmlspecialchars($e->getMessage()) ?></p>
                        <small style="color: #64748b;"><?= htmlspecialchars($e->getFile()) ?> : <?= $e->getLine() ?></small>
                        <pre><?= htmlspecialchars($e->getTraceAsString()) ?></pre>
                    </div>
                <?php endif; ?>
            </div>
        </body>
        </html>
        <?php
    }
}

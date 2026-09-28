<?php
/**
 * CSRF Protection Middleware
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Intercepts POST/PUT/DELETE requests and verifies CSRF token.
 * Prevents Cross-Site Request Forgery attacks across checkout, admin, and forms.
 */

namespace App\Middleware;

use Exception;

class CsrfMiddleware
{
    /**
     * Paths excluded from CSRF (e.g. external payment callbacks if needed)
     */
    private static array $except = [
        // External payment webhooks if configured in future phases
    ];

    /**
     * Execute the CSRF check on the incoming request
     * 
     * @throws Exception
     */
    public static function handle(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Only state-altering methods require CSRF validation
        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

            foreach (self::$except as $pattern) {
                if ($pattern === $uri || (str_ends_with($pattern, '*') && str_starts_with($uri, rtrim($pattern, '*')))) {
                    return;
                }
            }

            // Retrieve token from form field or headers
            $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

            if (!function_exists('verify_csrf_token') || !verify_csrf_token($token)) {
                $isJson = (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
                    || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                    || (str_starts_with($uri, '/api/'));

                if ($isJson) {
                    json_response([
                        'success' => false,
                        'message' => 'CSRF verification failed or token expired. Please refresh the page.'
                    ], 419);
                }

                throw new Exception('CSRF Token Mismatch. Your session may have expired. Please go back, refresh the page, and try again.', 419);
            }
        }
    }
}

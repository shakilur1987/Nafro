<?php
/**
 * Global Helper Functions
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Provides essential utility functions:
 * - CSRF token generation & validation
 * - XSS escaping
 * - URL & Asset resolution (Hostinger subfolder safe)
 * - Currency formatting (Bangladeshi Taka ৳)
 * - Session & flash messaging
 * - Input sanitization & query params
 */

if (!function_exists('config')) {
    /**
     * Get a configuration value using dot notation
     * 
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function config(?string $key = null, $default = null)
    {
        static $config = null;
        if ($config === null) {
            $configFile = dirname(__DIR__, 2) . '/config/config.php';
            if (file_exists($configFile)) {
                $config = require $configFile;
            } else {
                $config = [];
            }
        }

        if ($key === null) {
            return $config;
        }

        $parts = explode('.', $key);
        $current = $config;

        foreach ($parts as $part) {
            if (!is_array($current) || !array_key_exists($part, $current)) {
                return $default;
            }
            $current = $current[$part];
        }

        return $current;
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML entities to prevent XSS attacks
     * 
     * @param mixed $value
     * @return string
     */
    function e($value): string
    {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get or generate the current CSRF token
     * 
     * @return string
     */
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Render an HTML hidden input containing the CSRF token
     * 
     * @return string
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    /**
     * Verify whether the submitted CSRF token matches the session token
     * 
     * @param string|null $token
     * @return bool
     */
    function verify_csrf_token(?string $token = null): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $sessionToken = $_SESSION['_csrf_token'] ?? null;
        if (!$sessionToken) {
            return false;
        }

        if ($token === null) {
            $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        }

        if (!$token || !is_string($token)) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }
}

if (!function_exists('base_url')) {
    /**
     * Determine the dynamic base URL of the application
     * Compatible with Hostinger subfolders, subdomains, and root domains
     * 
     * @param string $path
     * @return string
     */
    function base_url(string $path = ''): string
    {
        $configured = config('app_url');
        if (!empty($configured) && $configured !== 'http://localhost' && filter_var($configured, FILTER_VALIDATE_URL)) {
            $base = rtrim($configured, '/');
        } else {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $script = $_SERVER['SCRIPT_NAME'] ?? '';
            $subfolder = rtrim(dirname($script), '/\\');
            $base = $protocol . $host . ($subfolder ? $subfolder : '');
        }

        $path = ltrim($path, '/');
        return $path ? "{$base}/{$path}" : $base;
    }
}

if (!function_exists('asset')) {
    /**
     * Generate an absolute asset URL with optional cache busting
     * 
     * @param string $path
     * @param bool $versioned
     * @return string
     */
    function asset(string $path, bool $versioned = false): string
    {
        $url = base_url('assets/' . ltrim($path, '/'));
        if ($versioned) {
            $fullPath = dirname(__DIR__, 2) . '/assets/' . ltrim($path, '/');
            if (file_exists($fullPath)) {
                $url .= '?v=' . filemtime($fullPath);
            }
        }
        return $url;
    }
}

if (!function_exists('upload_url')) {
    /**
     * Generate URL for uploaded files
     * 
     * @param string|null $path
     * @param string $defaultPlaceholder
     * @return string
     */
    function upload_url(?string $path, string $defaultPlaceholder = 'assets/images/placeholder.webp'): string
    {
        if (empty($path)) {
            return base_url($defaultPlaceholder);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return base_url('uploads/' . ltrim($path, '/'));
    }
}

if (!function_exists('format_bdt')) {
    /**
     * Format a currency amount in Bangladeshi Taka
     * e.g., ৳ 1,250.00 or ৳ 1,250
     * 
     * @param float|int|string|null $amount
     * @param bool $showDecimals
     * @return string
     */
    function format_bdt($amount, bool $showDecimals = false): string
    {
        $numeric = (float)($amount ?? 0);
        $symbol = config('currency_symbol', '৳');
        $decimals = $showDecimals ? 2 : 0;
        return $symbol . ' ' . number_format($numeric, $decimals, '.', ',');
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to another URL and terminate execution
     * 
     * @param string $url
     * @param int $statusCode
     * @return void
     */
    function redirect(string $url, int $statusCode = 302): void
    {
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = base_url($url);
        }
        header('Location: ' . $url, true, $statusCode);
        exit;
    }
}

if (!function_exists('session_flash')) {
    /**
     * Set or retrieve a one-time flash message
     * 
     * @param string $key
     * @param mixed $message
     * @return mixed
     */
    function session_flash(string $key, $message = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }

        if (isset($_SESSION['_flash'][$key])) {
            $msg = $_SESSION['_flash'][$key];
            unset($_SESSION['_flash'][$key]);
            return $msg;
        }

        return null;
    }
}

if (!function_exists('json_response')) {
    /**
     * Send a standardized JSON HTTP response and terminate
     * 
     * @param mixed $data
     * @param int $statusCode
     * @return void
     */
    function json_response($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('slugify')) {
    /**
     * Convert string into SEO-friendly slug
     * Supports English and Bengali words, converting spaces and punctuation into clean dashes
     * 
     * @param string $text
     * @return string
     */
    function slugify(string $text): string
    {
        $text = trim($text);
        if (empty($text)) {
            return 'item-' . time();
        }

        // Common Bengali to Latin phonetic transliterations for food terms
        $bnMap = [
            'সরিষা' => 'shorisha', 'সরিষার' => 'shorishar', 'তেল' => 'oil', 'খাঁটি' => 'pure',
            'মধু' => 'honey', 'ঘি' => 'ghee', 'নারকেল' => 'coconut', 'খেজুর' => 'dates',
            'মশলা' => 'spices', 'বাদাম' => 'nuts', 'চাপড়া' => 'chapra', 'সুন্দরবন' => 'sundarban',
            'গাওয়া' => 'gowa', 'কালোজিরা' => 'kalojira', 'হলুদ' => 'turmeric', 'মরিচ' => 'chilli'
        ];
        foreach ($bnMap as $bn => $en) {
            $text = str_replace($bn, $en, $text);
        }

        // Replace non-alphanumeric unicode characters with dash
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        
        // Remove duplicate dashes
        $text = preg_replace('~-+~', '-', $text);
        
        // Trim dashes
        $text = trim($text, '-');
        
        // Convert to lowercase
        if (function_exists('mb_strtolower')) {
            $text = mb_strtolower($text, 'UTF-8');
        } else {
            $text = strtolower($text);
        }

        return empty($text) ? 'item-' . time() : $text;
    }
}

if (!function_exists('sanitize_html')) {
    /**
     * Sanitize formatted HTML descriptions to prevent stored XSS attacks
     * Allows safe formatting tags while removing javascript, event handlers, and iframes
     * 
     * @param string|null $html
     * @return string
     */
    function sanitize_html(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        // Allow basic safe formatting tags
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><h5><h6><blockquote><table><thead><tbody><tr><th><td><span><div><hr>';
        $cleaned = strip_tags($html, $allowedTags);

        // Strip dangerous attributes (e.g. onerror=, onload=, javascript:, data:)
        $cleaned = preg_replace('/\s*(?:on\w+|javascript:|data:)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned);
        $cleaned = preg_replace('/href\s*=\s*["\']\s*javascript:[^"\']*["\']/i', '', $cleaned);

        return trim($cleaned);
    }
}

if (!function_exists('sanitize_input')) {
    /**
     * Recursively sanitize input array or string
     * 
     * @param mixed $data
     * @return mixed
     */
    function sanitize_input($data)
    {
        if (is_array($data)) {
            $cleaned = [];
            foreach ($data as $key => $val) {
                $cleaned[sanitize_input($key)] = sanitize_input($val);
            }
            return $cleaned;
        }

        if (is_string($data)) {
            return trim(strip_tags($data));
        }

        return $data;
    }
}

if (!function_exists('is_post')) {
    /**
     * Check if current request is HTTP POST
     * 
     * @return bool
     */
    function is_post(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

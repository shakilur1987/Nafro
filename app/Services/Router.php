<?php
/**
 * Lightweight URL Router
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Supports:
 * - Direct matches ('/', '/shop', '/admin/login')
 * - Named parameters ('/product/{slug}', '/category/{slug}')
 * - Closures and Controller@action strings
 * - Hostinger subfolder and Apache URL rewriting support
 */

namespace App\Services;

use Exception;

class Router
{
    private static array $routes = [];
    private static $notFoundHandler = null;

    /**
     * Register a GET route
     */
    public static function get(string $path, $handler): void
    {
        self::addRoute('GET', $path, $handler);
    }

    /**
     * Register a POST route
     */
    public static function post(string $path, $handler): void
    {
        self::addRoute('POST', $path, $handler);
    }

    /**
     * Register route for multiple methods
     */
    public static function match(array $methods, string $path, $handler): void
    {
        foreach ($methods as $method) {
            self::addRoute(strtoupper($method), $path, $handler);
        }
    }

    /**
     * Add a route definition
     */
    private static function addRoute(string $method, string $path, $handler): void
    {
        $path = '/' . trim($path, '/');
        
        // Convert route pattern with {param} into regex
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $regex = '#^' . $pattern . '$#';

        self::$routes[$method][] = [
            'raw_path' => $path,
            'regex' => $regex,
            'handler' => $handler
        ];
    }

    /**
     * Set custom 404 handler
     */
    public static function setNotFoundHandler($handler): void
    {
        self::$notFoundHandler = $handler;
    }

    /**
     * Resolve the current HTTP request URI against the registered routes
     */
    public static function dispatch(?string $uri = null, ?string $method = null)
    {
        $method = $method ?: ($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $rawUri = $uri ?: ($_SERVER['REQUEST_URI'] ?? '/');

        // Extract path component (ignoring query strings)
        $path = parse_url($rawUri, PHP_URL_PATH);

        // Normalize Hostinger subfolder installation if installed in a subdirectory
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = dirname($scriptName);
        if ($baseDir !== '/' && $baseDir !== '\\' && !empty($baseDir) && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir));
        }

        $path = '/' . trim($path, '/');

        // Method override support for HTML forms (_method)
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper($_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'])) {
                $method = $override;
            }
        }

        if (isset(self::$routes[$method])) {
            foreach (self::$routes[$method] as $route) {
                if (preg_match($route['regex'], $path, $matches)) {
                    // Extract named parameters only
                    $params = [];
                    foreach ($matches as $key => $val) {
                        if (is_string($key)) {
                            $params[$key] = urldecode($val);
                        }
                    }

                    return self::executeHandler($route['handler'], $params);
                }
            }
        }

        // Route not found
        return self::handleNotFound($path);
    }

    /**
     * Execute route handler (Closure, Class@method, or callable)
     */
    private static function executeHandler($handler, array $params = [])
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, array_values($params));
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            $fullClass = str_starts_with($class, 'App\\') ? $class : 'App\\Controllers\\' . $class;

            if (!class_exists($fullClass)) {
                throw new Exception("Controller class not found: {$fullClass}", 500);
            }

            $instance = new $fullClass();

            if (!method_exists($instance, $method)) {
                throw new Exception("Method '{$method}' not found on controller '{$fullClass}'", 500);
            }

            return call_user_func_array([$instance, $method], array_values($params));
        }

        throw new Exception("Invalid route handler provided", 500);
    }

    /**
     * Handle 404 Not Found
     */
    private static function handleNotFound(string $path)
    {
        http_response_code(404);

        if (self::$notFoundHandler !== null) {
            return self::executeHandler(self::$notFoundHandler, ['path' => $path]);
        }

        throw new Exception("Page not found: " . htmlspecialchars($path), 404);
    }

    /**
     * Return all registered routes (for debugging/inspection)
     */
    public static function getRoutes(): array
    {
        return self::$routes;
    }
}

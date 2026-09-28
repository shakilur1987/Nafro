<?php
/**
 * Admin Dashboard Controller
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Middleware\AdminAuthMiddleware;
use App\Services\AuthService;
use App\Config\Database;
use Exception;
use PDO;

class DashboardController
{
    /**
     * Display the Admin Dashboard with Real-Time Statistics
     */
    public function index(): void
    {
        // Enforce Authentication
        AdminAuthMiddleware::handle();

        $currentUser = AuthService::user();

        // Initialize safe default metrics
        $stats = [
            'total_products' => 0,
            'total_orders' => 0,
            'pending_orders' => 0,
            'today_orders' => 0,
            'today_sales' => 0.00,
            'low_stock_count' => 0,
            'recent_orders' => [],
            'low_stock_items' => [],
            'db_connected' => false,
            'db_error' => null,
        ];

        try {
            $pdo = Database::getConnection();
            $stats['db_connected'] = true;

            // 1. Total Products
            $stmt = $pdo->query("SELECT COUNT(*) FROM products");
            $stats['total_products'] = (int)$stmt->fetchColumn();

            // 2. Total Orders
            $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
            $stats['total_orders'] = (int)$stmt->fetchColumn();

            // 3. Pending Orders
            $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'");
            $stats['pending_orders'] = (int)$stmt->fetchColumn();

            // 4. Today's Orders
            $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
            $stats['today_orders'] = (int)$stmt->fetchColumn();

            // 5. Today's Sales (BDT)
            $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND order_status != 'cancelled'");
            $stats['today_sales'] = (float)$stmt->fetchColumn();

            // 6. Low Stock Products (threshold <= 5 units)
            $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= 5");
            $stats['low_stock_count'] = (int)$stmt->fetchColumn();

            // 7. Recent Orders (Latest 6)
            $stmt = $pdo->query("
                SELECT id, order_number, customer_name, customer_phone, total_amount, payment_method, payment_status, order_status, created_at 
                FROM orders 
                ORDER BY created_at DESC 
                LIMIT 6
            ");
            $stats['recent_orders'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 8. Low Stock Items Preview
            $stmt = $pdo->query("
                SELECT id, name, sku, stock_quantity, regular_price 
                FROM products 
                WHERE stock_quantity <= 5 
                ORDER BY stock_quantity ASC 
                LIMIT 5
            ");
            $stats['low_stock_items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            $stats['db_connected'] = false;
            $stats['db_error'] = "Notice: Live metrics unavailable pending MySQL setup on Hostinger.";
        }

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/dashboard.php';
    }
}

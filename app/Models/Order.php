<?php
/**
 * Order Model
 * Shuddho Pure Food & Grocery E-Commerce Platform
 * 
 * Handles order creation, fetching, order items, stock adjustments,
 * and order status lifecycle.
 */

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

class Order
{
    /**
     * Generate a unique, customer-friendly Order Number
     * Format: SB-YYYYMMDD-XXXX (e.g. SB-20260927-4821)
     */
    public static function generateOrderNumber(): string
    {
        $datePrefix = date('Ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        return "SB-{$datePrefix}-{$random}";
    }

    /**
     * Create a complete order with items inside a single database transaction
     * 
     * @param array $orderData Master order details
     * @param array $items List of validated items: [{product_id, variant_id, product_name, variant_title, sku, unit_price, quantity, total_price}]
     * @return array [success => bool, order_id => int, order_number => string, error => string|null]
     */
    public static function createOrder(array $orderData, array $items): array
    {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            // 1. Generate Order Number and ensure uniqueness
            $orderNumber = !empty($orderData['order_number']) ? $orderData['order_number'] : self::generateOrderNumber();

            // 2. Insert into orders table
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number,
                    user_id,
                    customer_name,
                    customer_phone,
                    customer_email,
                    delivery_address,
                    division,
                    district,
                    upazila,
                    subtotal,
                    delivery_charge,
                    discount_amount,
                    coupon_code,
                    total_amount,
                    payment_method,
                    payment_status,
                    trx_id,
                    order_status,
                    customer_notes,
                    admin_notes,
                    ip_address,
                    user_agent,
                    created_at,
                    updated_at
                ) VALUES (
                    :order_number,
                    :user_id,
                    :customer_name,
                    :customer_phone,
                    :customer_email,
                    :delivery_address,
                    :division,
                    :district,
                    :upazila,
                    :subtotal,
                    :delivery_charge,
                    :discount_amount,
                    :coupon_code,
                    :total_amount,
                    :payment_method,
                    :payment_status,
                    :trx_id,
                    :order_status,
                    :customer_notes,
                    :admin_notes,
                    :ip_address,
                    :user_agent,
                    NOW(),
                    NOW()
                )
            ");

            $paymentStatus = ($orderData['payment_method'] ?? 'cod') === 'cod' ? 'cod' : 'pending';

            $stmt->execute([
                ':order_number'    => $orderNumber,
                ':user_id'         => !empty($orderData['user_id']) ? (int)$orderData['user_id'] : null,
                ':customer_name'   => trim($orderData['customer_name']),
                ':customer_phone'  => trim($orderData['customer_phone']),
                ':customer_email'  => !empty($orderData['customer_email']) ? trim($orderData['customer_email']) : null,
                ':delivery_address'=> trim($orderData['delivery_address']),
                ':division'        => $orderData['division'] ?? 'Dhaka',
                ':district'        => $orderData['district'] ?? 'Dhaka',
                ':upazila'         => $orderData['upazila'] ?? null,
                ':subtotal'        => (float)$orderData['subtotal'],
                ':delivery_charge' => (float)$orderData['delivery_charge'],
                ':discount_amount' => (float)($orderData['discount_amount'] ?? 0),
                ':coupon_code'     => $orderData['coupon_code'] ?? null,
                ':total_amount'    => (float)$orderData['total_amount'],
                ':payment_method'  => in_array($orderData['payment_method'] ?? 'cod', ['cod', 'bkash_personal']) ? $orderData['payment_method'] : 'cod',
                ':payment_status'  => $paymentStatus,
                ':trx_id'          => !empty($orderData['trx_id']) ? trim($orderData['trx_id']) : null,
                ':order_status'    => 'pending',
                ':customer_notes'  => !empty($orderData['customer_notes']) ? trim($orderData['customer_notes']) : null,
                ':admin_notes'     => null,
                ':ip_address'      => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ':user_agent'      => $_SERVER['HTTP_USER_AGENT'] ?? 'Storefront Web',
            ]);

            $orderId = (int)$pdo->lastInsertId();

            // 3. Insert each order item and decrement stock
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (
                    order_id,
                    product_id,
                    variant_id,
                    product_name,
                    variant_title,
                    sku,
                    unit_price,
                    quantity,
                    total_price
                ) VALUES (
                    :order_id,
                    :product_id,
                    :variant_id,
                    :product_name,
                    :variant_title,
                    :sku,
                    :unit_price,
                    :quantity,
                    :total_price
                )
            ");

            $decProductStock = $pdo->prepare("
                UPDATE products 
                SET stock_quantity = GREATEST(0, stock_quantity - :qty),
                    stock_status = CASE WHEN stock_quantity - :qty2 <= 0 THEN 'out_of_stock' ELSE stock_status END
                WHERE id = :prod_id
            ");

            $decVariantStock = $pdo->prepare("
                UPDATE product_variants 
                SET stock_quantity = GREATEST(0, stock_quantity - :qty)
                WHERE id = :var_id
            ");

            foreach ($items as $item) {
                $qty = (int)$item['quantity'];
                if ($qty <= 0) {
                    $qty = 1;
                }

                $itemStmt->execute([
                    ':order_id'      => $orderId,
                    ':product_id'    => !empty($item['product_id']) ? (int)$item['product_id'] : null,
                    ':variant_id'    => !empty($item['variant_id']) ? (int)$item['variant_id'] : null,
                    ':product_name'  => $item['product_name'],
                    ':variant_title' => $item['variant_title'] ?? null,
                    ':sku'           => $item['sku'] ?? null,
                    ':unit_price'    => (float)$item['unit_price'],
                    ':quantity'      => $qty,
                    ':total_price'   => (float)$item['total_price'],
                ]);

                // Adjust stock
                if (!empty($item['variant_id'])) {
                    $decVariantStock->execute([
                        ':qty'    => $qty,
                        ':var_id' => (int)$item['variant_id']
                    ]);
                }
                if (!empty($item['product_id'])) {
                    $decProductStock->execute([
                        ':qty'     => $qty,
                        ':qty2'    => $qty,
                        ':prod_id' => (int)$item['product_id']
                    ]);
                }
            }

            $pdo->commit();

            return [
                'success'      => true,
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'total_amount' => (float)$orderData['total_amount'],
                'error'        => null,
            ];

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Order creation failed: ' . $e->getMessage());
            return [
                'success'      => false,
                'order_id'     => null,
                'order_number' => null,
                'error'        => $e->getMessage(),
            ];
        }
    }

    /**
     * Find order by unique Order Number
     */
    public static function findByOrderNumber(string $orderNumber): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = :order_number LIMIT 1");
        $stmt->execute([':order_number' => trim($orderNumber)]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        // Fetch items
        $itemsStmt = $pdo->prepare("
            SELECT oi.*, p.slug AS product_slug,
                   (
                       SELECT image_path 
                       FROM product_images 
                       WHERE product_id = oi.product_id 
                       ORDER BY is_thumbnail DESC, sort_order ASC, id ASC 
                       LIMIT 1
                   ) AS thumbnail_path
            FROM order_items oi
            LEFT JOIN products p ON p.id = oi.product_id
            WHERE oi.order_id = :order_id
            ORDER BY oi.id ASC
        ");
        $itemsStmt->execute([':order_id' => $order['id']]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    }

    /**
     * Find order by ID
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $itemsStmt = $pdo->prepare("
            SELECT oi.*, p.slug AS product_slug
            FROM order_items oi
            LEFT JOIN products p ON p.id = oi.product_id
            WHERE oi.order_id = :order_id
            ORDER BY oi.id ASC
        ");
        $itemsStmt->execute([':order_id' => $order['id']]);
        $order['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    }

    /**
     * Get recent orders for admin or summary
     */
    public static function getRecent(int $limit = 10): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT o.*, 
                   (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) AS items_count
            FROM orders o
            ORDER BY o.id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

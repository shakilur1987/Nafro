<?php
/**
 * Order Model
 * NafroBD E-Commerce Platform
 * 
 * Handles order creation with row locking (SELECT ... FOR UPDATE),
 * cryptographic order token generation, stock integrity protection,
 * and order status lifecycle.
 */

namespace App\Models;

use App\Config\Database;
use App\Services\CartService;
use PDO;
use Exception;

class Order
{
    /**
     * Generate a cryptographically secure 64-character public order token
     * Used for secure public order confirmation pages without exposing sequence IDs
     */
    public static function generateOrderToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Generate a unique, customer-friendly Order Number
     * Format: NAF-YYYYMMDD-XXXX (e.g. NAF-20260929-4821)
     */
    public static function generateOrderNumber(): string
    {
        $datePrefix = date('Ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        return "NAF-{$datePrefix}-{$random}";
    }

    /**
     * Create a complete order with items inside a single database transaction
     * with row-level locking (SELECT ... FOR UPDATE) to prevent overselling.
     * 
     * @param array $orderData Master customer details
     * @param array $rawItems Raw client item list [{product_id, variant_id, quantity}]
     * @return array [success => bool, order_id => int|null, order_number => string|null, order_token => string|null, total_amount => float, error => string|null]
     */
    public static function createOrder(array $orderData, array $rawItems): array
    {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            if (empty($rawItems)) {
                throw new Exception('কার্টে কোনো পণ্য নির্বাচন করা হয়নি (No items in cart).');
            }

            $validatedItems = [];
            $subtotal = 0.00;

            // Prepared statements for locking and validation
            $lockProdStmt = $pdo->prepare("
                SELECT id, name, sku, weight, unit, regular_price, discount_price, stock_quantity, status 
                FROM products 
                WHERE id = :id 
                FOR UPDATE
            ");

            $lockVarStmt = $pdo->prepare("
                SELECT id, product_id, title, sku, weight, unit, price, discount_price, stock_quantity, is_active 
                FROM product_variants 
                WHERE id = :id AND product_id = :product_id 
                FOR UPDATE
            ");

            $firstVarStmt = $pdo->prepare("
                SELECT id, product_id, title, sku, weight, unit, price, discount_price, stock_quantity, is_active 
                FROM product_variants 
                WHERE product_id = :pid AND is_active = 1 
                ORDER BY sort_order ASC, id ASC 
                LIMIT 1 
                FOR UPDATE
            ");

            foreach ($rawItems as $item) {
                $productId = !empty($item['product_id']) ? (int)$item['product_id'] : 0;
                $variantId = !empty($item['variant_id']) ? (int)$item['variant_id'] : null;
                $qty = !empty($item['quantity']) ? (int)$item['quantity'] : 1;

                if ($qty <= 0) {
                    $qty = 1;
                }

                if ($productId <= 0) {
                    throw new Exception('অকার্যকর পণ্য নির্বাচন করা হয়েছে।');
                }

                // 1. Lock master product row
                $lockProdStmt->execute([':id' => $productId]);
                $product = $lockProdStmt->fetch(PDO::FETCH_ASSOC);

                if (!$product || $product['status'] !== 'active') {
                    $pName = $product['name'] ?? "ID #{$productId}";
                    throw new Exception("দুঃখিত, '{$pName}' পণ্যটি বর্তমানে বিক্রির জন্য উপলব্ধ নেই।");
                }

                $variant = null;
                $unitPrice = 0.00;
                $availableStock = 0;
                $variantTitle = null;
                $sku = $product['sku'];

                // 2. If variant selected or product has variants, lock variant row
                if ($variantId) {
                    $lockVarStmt->execute([':id' => $variantId, ':product_id' => $productId]);
                    $variant = $lockVarStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$variant || (int)$variant['is_active'] !== 1) {
                        throw new Exception("দুঃখিত, '{$product['name']}' এর নির্বাচিত ভ্যারিয়েন্টটি পাওয়া যায়নি।");
                    }

                    $variantTitle = $variant['title'];
                    $availableStock = (int)$variant['stock_quantity'];
                    $sku = !empty($variant['sku']) ? $variant['sku'] : $sku;

                    $hasDiscount = !empty($variant['discount_price']) && (float)$variant['discount_price'] > 0 && (float)$variant['discount_price'] < (float)$variant['price'];
                    $unitPrice = $hasDiscount ? (float)$variant['discount_price'] : (float)$variant['price'];
                } else {
                    // Check if default variant exists
                    $firstVarStmt->execute([':pid' => $productId]);
                    $variant = $firstVarStmt->fetch(PDO::FETCH_ASSOC);

                    if ($variant) {
                        $variantId = (int)$variant['id'];
                        $variantTitle = $variant['title'];
                        $availableStock = (int)$variant['stock_quantity'];
                        $sku = !empty($variant['sku']) ? $variant['sku'] : $sku;

                        $hasDiscount = !empty($variant['discount_price']) && (float)$variant['discount_price'] > 0 && (float)$variant['discount_price'] < (float)$variant['price'];
                        $unitPrice = $hasDiscount ? (float)$variant['discount_price'] : (float)$variant['price'];
                    } else {
                        // Single product without variants
                        $availableStock = (int)$product['stock_quantity'];
                        $hasDiscount = !empty($product['discount_price']) && (float)$product['discount_price'] > 0 && (float)$product['discount_price'] < (float)$product['regular_price'];
                        $unitPrice = $hasDiscount ? (float)$product['discount_price'] : (float)$product['regular_price'];
                    }
                }

                // 3. Strict stock check under transaction lock
                $itemLabel = $variantTitle ? "{$product['name']} ({$variantTitle})" : $product['name'];
                if ($availableStock < $qty) {
                    if ($availableStock <= 0) {
                        throw new Exception("দুঃখিত, '{$itemLabel}' বর্তমানে স্টক আউট হয়ে গেছে।");
                    } else {
                        throw new Exception("দুঃখিত, '{$itemLabel}' এর মাত্র {$availableStock} টি স্টকে রয়েছে। অনুগ্রহ করে পরিমাণ পরিবর্তন করুন।");
                    }
                }

                $lineTotal = round($unitPrice * $qty, 2);
                $subtotal += $lineTotal;

                $validatedItems[] = [
                    'product_id'    => $productId,
                    'variant_id'    => $variantId,
                    'product_name'  => $product['name'],
                    'variant_title' => $variantTitle,
                    'sku'           => $sku,
                    'unit_price'    => $unitPrice,
                    'quantity'      => $qty,
                    'total_price'   => $lineTotal,
                ];
            }

            // 4. Calculate final delivery charge & grand total server-side
            $deliveryZone = ($orderData['delivery_zone'] ?? 'inside_dhaka') === 'outside_dhaka' ? 'outside_dhaka' : 'inside_dhaka';
            $deliveryCharge = CartService::getDeliveryCharge($subtotal, $deliveryZone);
            $discountAmount = 0.00;
            $grandTotal = round($subtotal + $deliveryCharge - $discountAmount, 2);

            // 5. Generate secure order number & cryptographic token
            $orderNumber = !empty($orderData['order_number']) ? $orderData['order_number'] : self::generateOrderNumber();
            $orderToken = !empty($orderData['order_token']) ? $orderData['order_token'] : self::generateOrderToken();

            // 6. Insert into orders table
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number,
                    order_token,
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
                    :order_token,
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

            $paymentMethod = in_array($orderData['payment_method'] ?? 'cod', ['cod', 'bkash_personal']) ? $orderData['payment_method'] : 'cod';
            $paymentStatus = $paymentMethod === 'cod' ? 'cod' : 'pending';

            $stmt->execute([
                ':order_number'    => $orderNumber,
                ':order_token'     => $orderToken,
                ':user_id'         => !empty($orderData['user_id']) ? (int)$orderData['user_id'] : null,
                ':customer_name'   => trim($orderData['customer_name']),
                ':customer_phone'  => trim($orderData['customer_phone']),
                ':customer_email'  => !empty($orderData['customer_email']) ? trim($orderData['customer_email']) : null,
                ':delivery_address'=> trim($orderData['delivery_address']),
                ':division'        => $orderData['division'] ?? ($deliveryZone === 'inside_dhaka' ? 'Dhaka' : 'Outside Dhaka'),
                ':district'        => $orderData['district'] ?? ($deliveryZone === 'inside_dhaka' ? 'Dhaka City' : 'District'),
                ':upazila'         => $orderData['upazila'] ?? null,
                ':subtotal'        => $subtotal,
                ':delivery_charge' => $deliveryCharge,
                ':discount_amount' => $discountAmount,
                ':coupon_code'     => $orderData['coupon_code'] ?? null,
                ':total_amount'    => $grandTotal,
                ':payment_method'  => $paymentMethod,
                ':payment_status'  => $paymentStatus,
                ':trx_id'          => !empty($orderData['trx_id']) ? trim($orderData['trx_id']) : null,
                ':order_status'    => 'pending',
                ':customer_notes'  => !empty($orderData['customer_notes']) ? trim($orderData['customer_notes']) : null,
                ':admin_notes'     => null,
                ':ip_address'      => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ':user_agent'      => $_SERVER['HTTP_USER_AGENT'] ?? 'NafroBD Storefront',
            ]);

            $orderId = (int)$pdo->lastInsertId();

            // 7. Insert order items and decrement stock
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

            foreach ($validatedItems as $vItem) {
                $itemStmt->execute([
                    ':order_id'      => $orderId,
                    ':product_id'    => $vItem['product_id'],
                    ':variant_id'    => $vItem['variant_id'],
                    ':product_name'  => $vItem['product_name'],
                    ':variant_title' => $vItem['variant_title'],
                    ':sku'           => $vItem['sku'],
                    ':unit_price'    => $vItem['unit_price'],
                    ':quantity'      => $vItem['quantity'],
                    ':total_price'   => $vItem['total_price'],
                ]);

                // Decrement stock
                if (!empty($vItem['variant_id'])) {
                    $decVariantStock->execute([
                        ':qty'    => $vItem['quantity'],
                        ':var_id' => $vItem['variant_id']
                    ]);
                }
                if (!empty($vItem['product_id'])) {
                    $decProductStock->execute([
                        ':qty'     => $vItem['quantity'],
                        ':qty2'    => $vItem['quantity'],
                        ':prod_id' => $vItem['product_id']
                    ]);
                }
            }

            $pdo->commit();

            return [
                'success'      => true,
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'order_token'  => $orderToken,
                'total_amount' => $grandTotal,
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
                'order_token'  => null,
                'total_amount' => 0.00,
                'error'        => $e->getMessage(),
            ];
        }
    }

    /**
     * Find order by secure cryptographic token (Primary public customer lookup)
     */
    public static function findByToken(string $token): ?array
    {
        $token = trim($token);
        if (empty($token) || strlen($token) < 16) {
            return null;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_token = :token LIMIT 1");
        $stmt->execute([':token' => $token]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        // Fetch order items with thumbnail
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
     * Find order by Order Number (Internal admin/service lookup)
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
     * Get recent orders for admin dashboard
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

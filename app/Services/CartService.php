<?php
/**
 * Cart & Order Validation Service
 * NafroBD E-Commerce Platform
 * 
 * Enforces strict server-side validation:
 * - Never trusts client-side prices, stock levels, or delivery charges
 * - Always reads products, variants, and delivery rates directly from MySQL / Settings
 * - Computes exact subtotals, dynamic delivery charges, and grand totals
 * - Validates Bangladeshi phone numbers (01XXXXXXXXX) and delivery details
 */

namespace App\Services;

use App\Config\Database;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use PDO;
use Exception;

class CartService
{
    /**
     * Get dynamic delivery rate settings from the database settings system
     */
    public static function getDeliverySettings(): array
    {
        $insideDhaka = (float)SeoService::getSetting('delivery_charge_inside_dhaka', config('shipping.delivery_charge_inside_dhaka', 60.00));
        $outsideDhaka = (float)SeoService::getSetting('delivery_charge_outside_dhaka', config('shipping.delivery_charge_outside_dhaka', 120.00));
        $freeShippingMin = (float)SeoService::getSetting('free_shipping_min_order', config('shipping.free_delivery_min_amount', 1500.00));

        return [
            'inside_dhaka'      => $insideDhaka > 0 ? $insideDhaka : 60.00,
            'outside_dhaka'     => $outsideDhaka > 0 ? $outsideDhaka : 120.00,
            'free_shipping_min' => $freeShippingMin > 0 ? $freeShippingMin : 1500.00,
        ];
    }

    /**
     * Compute delivery charge based on subtotal and zone from dynamic settings
     */
    public static function getDeliveryCharge(float $subtotal, string $zone): float
    {
        $rates = self::getDeliverySettings();

        // Free delivery rule if subtotal qualifies
        if ($subtotal >= $rates['free_shipping_min'] && $subtotal > 0) {
            return 0.00;
        }

        if ($zone === 'outside_dhaka') {
            return $rates['outside_dhaka'];
        }

        return $rates['inside_dhaka'];
    }

    /**
     * Validate and hydrate an array of raw cart items from client storage
     * 
     * @param array $rawItems e.g. [['product_id' => 1, 'variant_id' => 2, 'quantity' => 1]]
     * @param string $deliveryZone 'inside_dhaka' | 'outside_dhaka'
     * @return array [items => array, subtotal => float, delivery_charge => float, total => float, errors => array, is_valid => bool]
     */
    public static function validateCart(array $rawItems, string $deliveryZone = 'inside_dhaka'): array
    {
        $pdo = Database::getConnection();
        $validatedItems = [];
        $errors = [];
        $subtotal = 0.00;

        foreach ($rawItems as $item) {
            $productId = !empty($item['product_id']) ? (int)$item['product_id'] : 0;
            $variantId = !empty($item['variant_id']) ? (int)$item['variant_id'] : null;
            $qty = !empty($item['quantity']) ? (int)$item['quantity'] : 1;

            if ($qty < 1) {
                $qty = 1;
            }

            if ($productId <= 0) {
                $errors[] = "অকার্যকর পণ্য আইডি (Invalid product ID).";
                continue;
            }

            // Fetch product directly from DB
            $pStmt = $pdo->prepare("
                SELECT p.*, b.name AS brand_name, c.name AS category_name,
                       (
                           SELECT image_path 
                           FROM product_images 
                           WHERE product_id = p.id 
                           ORDER BY is_thumbnail DESC, sort_order ASC, id ASC 
                           LIMIT 1
                       ) AS thumbnail_path
                FROM products p
                LEFT JOIN brands b ON b.id = p.brand_id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.id = :id AND p.status = 'active'
                LIMIT 1
            ");
            $pStmt->execute([':id' => $productId]);
            $product = $pStmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $errors[] = "পণ্যটি বর্তমানে বিক্রির জন্য উপলব্ধ নেই (পণ্য আইডি #{$productId})।";
                continue;
            }

            $variant = null;
            $unitPrice = 0.00;
            $regularPrice = 0.00;
            $availableStock = (int)$product['stock_quantity'];
            $variantTitle = null;
            $sku = $product['sku'] ?? null;
            $weightInfo = trim(($product['weight'] ?? '') . ' ' . ($product['unit'] ?? ''));

            // Check variant if selected
            if ($variantId) {
                $vStmt = $pdo->prepare("
                    SELECT * FROM product_variants 
                    WHERE id = :id AND product_id = :product_id AND is_active = 1 
                    LIMIT 1
                ");
                $vStmt->execute([':id' => $variantId, ':product_id' => $productId]);
                $variant = $vStmt->fetch(PDO::FETCH_ASSOC);

                if (!$variant) {
                    $errors[] = "'{$product['name']}' এর নির্বাচিত প্যাকেজিং ভ্যারিয়েন্টটি পাওয়া যায়নি।";
                    continue;
                }

                $variantTitle = $variant['title'];
                $availableStock = (int)$variant['stock_quantity'];
                $sku = !empty($variant['sku']) ? $variant['sku'] : $sku;
                $weightInfo = trim(($variant['weight'] ?? '') . ' ' . ($variant['unit'] ?? ''));

                $hasDiscount = !empty($variant['discount_price']) && (float)$variant['discount_price'] > 0 && (float)$variant['discount_price'] < (float)$variant['price'];
                $unitPrice = $hasDiscount ? (float)$variant['discount_price'] : (float)$variant['price'];
                $regularPrice = (float)$variant['price'];
            } else {
                // If product has variations, pick the first active default variant
                $countVarStmt = $pdo->prepare("SELECT COUNT(*) FROM product_variants WHERE product_id = :pid AND is_active = 1");
                $countVarStmt->execute([':pid' => $productId]);
                $hasVariants = (int)$countVarStmt->fetchColumn() > 0;

                if ($hasVariants) {
                    $firstVarStmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = :pid AND is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 1");
                    $firstVarStmt->execute([':pid' => $productId]);
                    $variant = $firstVarStmt->fetch(PDO::FETCH_ASSOC);

                    if ($variant) {
                        $variantId = (int)$variant['id'];
                        $variantTitle = $variant['title'];
                        $availableStock = (int)$variant['stock_quantity'];
                        $sku = !empty($variant['sku']) ? $variant['sku'] : $sku;
                        $weightInfo = trim(($variant['weight'] ?? '') . ' ' . ($variant['unit'] ?? ''));

                        $hasDiscount = !empty($variant['discount_price']) && (float)$variant['discount_price'] > 0 && (float)$variant['discount_price'] < (float)$variant['price'];
                        $unitPrice = $hasDiscount ? (float)$variant['discount_price'] : (float)$variant['price'];
                        $regularPrice = (float)$variant['price'];
                    }
                }

                if (!$variant) {
                    $hasDiscount = !empty($product['discount_price']) && (float)$product['discount_price'] > 0 && (float)$product['discount_price'] < (float)$product['regular_price'];
                    $unitPrice = $hasDiscount ? (float)$product['discount_price'] : (float)$product['regular_price'];
                    $regularPrice = (float)$product['regular_price'];
                }
            }

            // Stock check
            if ($availableStock <= 0) {
                $itemLabel = $variantTitle ? "{$product['name']} ({$variantTitle})" : $product['name'];
                $errors[] = "'{$itemLabel}' বর্তমানে স্টক আউট হয়ে গেছে।";
                continue;
            }

            if ($qty > $availableStock) {
                $qty = $availableStock;
                $itemLabel = $variantTitle ? "{$product['name']} ({$variantTitle})" : $product['name'];
                $errors[] = "'{$itemLabel}' এর মাত্র {$availableStock} টি স্টকে থাকায় পরিমাণ সমন্বয় করা হয়েছে।";
            }

            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;

            $thumb = !empty($product['thumbnail_path']) ? upload_url($product['thumbnail_path']) : asset('images/product-placeholder.png');

            $validatedItems[] = [
                'product_id'      => $productId,
                'variant_id'      => $variantId,
                'product_name'    => $product['name'],
                'variant_title'   => $variantTitle,
                'sku'             => $sku,
                'weight'          => $weightInfo,
                'unit_price'      => $unitPrice,
                'regular_price'   => $regularPrice,
                'quantity'        => $qty,
                'available_stock' => $availableStock,
                'total_price'     => $lineTotal,
                'thumbnail_url'   => $thumb,
                'product_url'     => base_url('/product/' . urlencode($product['slug'])),
            ];
        }

        // Calculate delivery charge from settings
        $deliveryCharge = self::getDeliveryCharge($subtotal, $deliveryZone);
        $total = round($subtotal + $deliveryCharge, 2);

        return [
            'is_valid'        => empty($errors) && !empty($validatedItems),
            'items'           => $validatedItems,
            'items_count'     => count($validatedItems),
            'total_quantity'  => array_sum(array_column($validatedItems, 'quantity')),
            'subtotal'        => $subtotal,
            'delivery_zone'   => $deliveryZone,
            'delivery_charge' => $deliveryCharge,
            'discount_amount' => 0.00,
            'total'           => $total,
            'errors'          => $errors,
        ];
    }

    /**
     * Normalize and validate Bangladeshi phone number
     * Accepts: 01700000000, +8801700000000, 8801700000000, 017-0000-0000, etc.
     * Returns 11-digit format e.g. 01700000000 or null if invalid
     */
    public static function validateBangladeshiPhone(string $phone): ?string
    {
        $clean = preg_replace('/[\s\-\(\)]+/', '', $phone);

        if (str_starts_with($clean, '+88')) {
            $clean = substr($clean, 3);
        } elseif (str_starts_with($clean, '88') && strlen($clean) === 13) {
            $clean = substr($clean, 2);
        }

        if (preg_match('/^01[3-9]\d{8}$/', $clean)) {
            return $clean;
        }

        return null;
    }

    /**
     * Process and place an order (used by both Quick Order and standard Cart Checkout)
     * All database locking and stock validation happens atomically inside Order::createOrder
     * 
     * @param array $customerDetails [customer_name, customer_phone, delivery_address, delivery_zone, customer_email, customer_notes, payment_method]
     * @param array $rawItems Array of items [{product_id, variant_id, quantity}]
     * @return array [success => bool, order_number => string|null, order_token => string|null, order_id => int|null, total_amount => float, errors => array]
     */
    public static function processOrder(array $customerDetails, array $rawItems): array
    {
        $errors = [];

        // 1. Validate Customer Name
        $name = trim($customerDetails['customer_name'] ?? '');
        if (mb_strlen($name) < 2) {
            $errors[] = 'দয়া করে আপনার পূর্ণ নাম লিখুন (Please enter your full name).';
        }

        // 2. Validate Bangladeshi Phone
        $phoneInput = trim($customerDetails['customer_phone'] ?? '');
        $validatedPhone = self::validateBangladeshiPhone($phoneInput);
        if (!$validatedPhone) {
            $errors[] = 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 01712345678 বা 01553777879)।';
        }

        // 3. Validate Delivery Address
        $address = trim($customerDetails['delivery_address'] ?? '');
        if (mb_strlen($address) < 6) {
            $errors[] = 'দয়া করে বিস্তারিত সঠিক ঠিকানা লিখুন (যেমন: বাড়ি/রোড/এলাকা/উপজেলা)।';
        }

        // 4. Delivery Zone
        $zone = ($customerDetails['delivery_zone'] ?? 'inside_dhaka') === 'outside_dhaka' ? 'outside_dhaka' : 'inside_dhaka';
        $division = $zone === 'inside_dhaka' ? 'Dhaka' : ($customerDetails['division'] ?? 'Outside Dhaka');
        $district = $zone === 'inside_dhaka' ? 'Dhaka City' : ($customerDetails['district'] ?? 'District');

        // 5. Payment Method
        $paymentMethod = in_array($customerDetails['payment_method'] ?? 'cod', ['cod', 'bkash_personal']) ? $customerDetails['payment_method'] : 'cod';

        // 6. Basic raw items check
        if (empty($rawItems)) {
            $errors[] = 'কার্টে কোনো পণ্য নির্বাচন করা হয়নি।';
        }

        if (!empty($errors)) {
            return [
                'success'      => false,
                'order_number' => null,
                'order_token'  => null,
                'order_id'     => null,
                'total_amount' => 0.00,
                'errors'       => $errors,
            ];
        }

        // 7. Assemble Master Order data
        $orderData = [
            'customer_name'   => $name,
            'customer_phone'  => $validatedPhone,
            'customer_email'  => !empty($customerDetails['customer_email']) ? trim($customerDetails['customer_email']) : null,
            'delivery_address'=> $address,
            'delivery_zone'   => $zone,
            'division'        => $division,
            'district'        => $district,
            'upazila'         => $customerDetails['upazila'] ?? null,
            'payment_method'  => $paymentMethod,
            'customer_notes'  => !empty($customerDetails['customer_notes']) ? trim($customerDetails['customer_notes']) : null,
        ];

        // 8. Execute Database insertion & row locking inside transactional Order::createOrder
        $result = Order::createOrder($orderData, $rawItems);

        if (!$result['success']) {
            return [
                'success'      => false,
                'order_number' => null,
                'order_token'  => null,
                'order_id'     => null,
                'total_amount' => 0.00,
                'errors'       => [$result['error'] ?? 'অর্ডার প্রক্রিয়াকরণে ত্রুটি হয়েছে।'],
            ];
        }

        return [
            'success'      => true,
            'order_number' => $result['order_number'],
            'order_token'  => $result['order_token'],
            'order_id'     => $result['order_id'],
            'total_amount' => $result['total_amount'],
            'errors'       => [],
        ];
    }
}

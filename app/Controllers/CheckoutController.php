<?php
/**
 * Checkout & Quick Order Controller
 * Shuddho Pure Food & Grocery E-Commerce Platform
 */

namespace App\Controllers;

use App\Services\CartService;
use App\Services\SeoService;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;

class CheckoutController
{
    /**
     * Render the One-Page Checkout
     * GET /checkout
     */
    public function index(): void
    {
        $seo = [
            'meta_title'       => 'নিরাপদ চেকআউট - ' . SeoService::getSetting('site_name', 'Shuddho Bazar'),
            'meta_description' => 'সহজে ও নিরাপদে ক্যাশ অন ডেলিভারিতে অর্ডার সম্পন্ন করুন।',
            'canonical_url'    => base_url('/checkout'),
            'og_title'         => 'চেকআউট | Shuddho Bazar',
            'og_description'   => 'খাঁটি ও স্বাস্থ্যকর খাবার কেনার এক-পাতার সহজ চেকআউট',
            'og_image'         => asset('images/logo.png'),
            'noindex'          => true,
        ];

        // Check if this is a direct buy-now query
        $buyNowItem = null;
        if (!empty($_GET['buy_now']) && !empty($_GET['product_id'])) {
            $productId = (int)$_GET['product_id'];
            $variantId = !empty($_GET['variant_id']) ? (int)$_GET['variant_id'] : null;
            $qty = !empty($_GET['qty']) ? (int)$_GET['qty'] : 1;

            $validation = CartService::validateCart([
                [
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'quantity'   => $qty,
                ]
            ]);

            if ($validation['is_valid'] && !empty($validation['items'])) {
                $buyNowItem = $validation['items'][0];
            }
        }

        require dirname(__DIR__, 2) . '/views/storefront/checkout.php';
    }

    /**
     * Process checkout submission
     * POST /checkout
     */
    public function process(): void
    {
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json'))
            || (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json'));

        // Read payload either from JSON or $_POST
        $rawInput = file_get_contents('php://input');
        $jsonData = json_decode($rawInput, true);

        $data = is_array($jsonData) ? $jsonData : $_POST;

        // CSRF verification for form submissions
        if (!$isAjax || isset($data['_token'])) {
            if (!verify_csrf_token($data['_token'] ?? null)) {
                if ($isAjax) {
                    json_response([
                        'success' => false,
                        'errors'  => ['নিরাপত্তা সেশন মেয়াদোত্তীর্ণ হয়েছে। দয়া করে পেজটি রিফ্রেশ করে পুনরায় চেষ্টা করুন। (CSRF expired)'],
                    ], 419);
                }
                session_flash('error', 'নিরাপত্তা সেশন মেয়াদোত্তীর্ণ হয়েছে। পুনরায় চেষ্টা করুন।');
                redirect('/checkout');
            }
        }

        $customerDetails = [
            'customer_name'    => $data['customer_name'] ?? '',
            'customer_phone'   => $data['customer_phone'] ?? '',
            'delivery_address' => $data['delivery_address'] ?? '',
            'delivery_zone'    => $data['delivery_zone'] ?? 'inside_dhaka',
            'division'         => $data['division'] ?? 'Dhaka',
            'district'         => $data['district'] ?? 'Dhaka City',
            'customer_email'   => $data['customer_email'] ?? null,
            'payment_method'   => $data['payment_method'] ?? 'cod',
            'customer_notes'   => $data['customer_notes'] ?? null,
        ];

        // Parse items
        $items = [];
        if (isset($data['items']) && is_array($data['items'])) {
            $items = $data['items'];
        } elseif (isset($data['cart_items_json'])) {
            $decoded = json_decode($data['cart_items_json'], true);
            if (is_array($decoded)) {
                $items = $decoded;
            }
        }

        // Direct single item order fallback (if form passed product_id)
        if (empty($items) && !empty($data['product_id'])) {
            $items = [
                [
                    'product_id' => (int)$data['product_id'],
                    'variant_id' => !empty($data['variant_id']) ? (int)$data['variant_id'] : null,
                    'quantity'   => !empty($data['quantity']) ? (int)$data['quantity'] : 1,
                ]
            ];
        }

        $result = CartService::processOrder($customerDetails, $items);

        if (!$result['success']) {
            if ($isAjax) {
                json_response([
                    'success' => false,
                    'errors'  => $result['errors'],
                ], 422);
            }
            session_flash('error', implode('<br>', $result['errors']));
            session_flash('old', $customerDetails);
            redirect('/checkout');
        }

        // Success: redirect to confirmation
        $successUrl = base_url('/order-success/' . urlencode($result['order_number']));

        if ($isAjax) {
            json_response([
                'success'      => true,
                'order_number' => $result['order_number'],
                'order_id'     => $result['order_id'],
                'total_amount' => $result['total_amount'],
                'redirect_url' => $successUrl,
            ]);
        }

        redirect($successUrl);
    }

    /**
     * API: 1-Click Quick Order
     * POST /api/quick-order
     */
    public function quickOrder(): void
    {
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);

        if (!is_array($data)) {
            $data = $_POST;
        }

        $customerDetails = [
            'customer_name'    => $data['customer_name'] ?? '',
            'customer_phone'   => $data['customer_phone'] ?? '',
            'delivery_address' => $data['delivery_address'] ?? '',
            'delivery_zone'    => $data['delivery_zone'] ?? 'inside_dhaka',
            'payment_method'   => $data['payment_method'] ?? 'cod',
            'customer_notes'   => $data['customer_notes'] ?? null,
        ];

        $productId = !empty($data['product_id']) ? (int)$data['product_id'] : 0;
        $variantId = !empty($data['variant_id']) ? (int)$data['variant_id'] : null;
        $quantity = !empty($data['quantity']) ? (int)$data['quantity'] : 1;

        if ($productId <= 0) {
            json_response([
                'success' => false,
                'errors'  => ['অনুগ্রহ করে একটি সঠিক পণ্য নির্বাচন করুন।'],
            ], 422);
        }

        $items = [
            [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity'   => $quantity,
            ]
        ];

        $result = CartService::processOrder($customerDetails, $items);

        if (!$result['success']) {
            json_response([
                'success' => false,
                'errors'  => $result['errors'],
            ], 422);
        }

        $successUrl = base_url('/order-success/' . urlencode($result['order_number']));

        json_response([
            'success'      => true,
            'order_number' => $result['order_number'],
            'order_id'     => $result['order_id'],
            'total_amount' => $result['total_amount'],
            'redirect_url' => $successUrl,
        ]);
    }

    /**
     * Order Confirmation Page
     * GET /order-success/{order_number}
     */
    public function success(array $params = []): void
    {
        $orderNumber = $params['order_number'] ?? $_GET['order'] ?? '';

        if (empty($orderNumber)) {
            redirect('/');
        }

        $order = Order::findByOrderNumber($orderNumber);

        if (!$order) {
            http_response_code(404);
            echo "<h1>অর্ডার পাওয়া যায়নি</h1><p>অর্ডার নম্বর <code>" . e($orderNumber) . "</code> সংক্রান্ত কোনো তথ্য খুঁজে পাওয়া যায়নি।</p><p><a href='" . base_url('/') . "'>হোমপেজে ফিরে যান</a></p>";
            return;
        }

        $seo = [
            'meta_title'       => 'অর্ডার সফলভাবে সম্পন্ন হয়েছে - ' . e($order['order_number']),
            'meta_description' => 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। ধন্যবাদ!',
            'canonical_url'    => base_url('/order-success/' . urlencode($order['order_number'])),
            'noindex'          => true,
        ];

        require dirname(__DIR__, 2) . '/views/storefront/order-success.php';
    }
}

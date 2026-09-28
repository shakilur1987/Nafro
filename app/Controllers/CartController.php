<?php
/**
 * Cart Controller
 * Shuddho Pure Food & Grocery E-Commerce Platform
 */

namespace App\Controllers;

use App\Services\CartService;
use App\Services\SeoService;

class CartController
{
    /**
     * Render the customer cart page
     * GET /cart
     */
    public function index(): void
    {
        $seo = [
            'meta_title'       => 'আপনার শপিং কার্ট - ' . SeoService::getSetting('site_name', 'Shuddho Bazar'),
            'meta_description' => 'আপনার পছন্দের খাঁটি খাবার ও মুদি পণ্যের শপিং কার্ট পর্যালোচনা করুন ও সহজে অর্ডার সম্পন্ন করুন।',
            'canonical_url'    => base_url('/cart'),
            'og_title'         => 'শপিং কার্ট | Shuddho Bazar',
            'og_description'   => 'খাঁটি দেশি পণ্যের শপিং কার্ট',
            'og_image'         => asset('images/logo.png'),
            'noindex'          => true, // Prevent search engines from indexing user cart
        ];

        require dirname(__DIR__, 2) . '/views/storefront/cart.php';
    }

    /**
     * API: Validate raw client cart items against server MySQL database
     * POST /api/cart/validate
     */
    public function validateApi(): void
    {
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);

        if (!is_array($data)) {
            $data = $_POST;
        }

        $items = $data['items'] ?? [];
        $zone = $data['delivery_zone'] ?? 'inside_dhaka';

        if (!is_array($items)) {
            json_response([
                'success' => false,
                'message' => 'Invalid items array provided',
            ], 400);
        }

        $result = CartService::validateCart($items, $zone);

        json_response([
            'success'         => true,
            'is_valid'        => $result['is_valid'],
            'items'           => $result['items'],
            'items_count'     => $result['items_count'],
            'total_quantity'  => $result['total_quantity'],
            'subtotal'        => $result['subtotal'],
            'delivery_zone'   => $result['delivery_zone'],
            'delivery_charge' => $result['delivery_charge'],
            'discount_amount' => $result['discount_amount'],
            'total'           => $result['total'],
            'errors'          => $result['errors'],
        ]);
    }
}

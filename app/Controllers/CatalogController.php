<?php
/**
 * Public Catalog & SEO Controller
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 * 
 * Handles public SEO-friendly endpoints:
 * - /product/{slug}
 * - /category/{slug}
 * - /brand/{slug}
 * - /sitemap.xml
 * - /robots.txt
 */

namespace App\Controllers;

use App\Config\Database;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Services\SeoService;
use PDO;

class CatalogController
{
    /**
     * Public Homepage
     * URL: /
     */
    public function home(): void
    {
        $seoData = SeoService::forHome();

        // 1. Featured Categories (active only, with icon & item counts)
        $categories = Category::all(true);

        // 2. Featured Products (is_featured = 1)
        $featuredProducts = Product::getFeatured(8);

        // 3. Best Seller Products (is_best_seller = 1)
        $bestSellers = Product::getBestSellers(8);

        // 4. Special Offers / Discounted Items
        $specialOffers = Product::getSpecialOffers(8);

        // 5. New Arrivals (is_new = 1)
        $newArrivals = Product::getNewArrivals(8);

        // 6. Trusted Brands
        $brands = Brand::all(true);

        require dirname(__DIR__, 2) . '/views/storefront/home.php';
    }

    /**
     * Public Shop / Catalog Page
     * URL: /shop
     */
    public function shop(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'category' => $_GET['category'] ?? null,
            'brand' => $_GET['brand'] ?? null,
            'sort' => $_GET['sort'] ?? 'default',
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'in_stock' => !empty($_GET['in_stock']) ? 1 : 0,
            'q' => $_GET['q'] ?? null,
        ];

        $catalog = Product::filterCatalog($filters, $page, 16);
        $categories = Category::all(true);
        $brands = Brand::all(true);
        $seoData = SeoService::forShop($filters);

        require dirname(__DIR__, 2) . '/views/storefront/shop.php';
    }

    /**
     * Public Search Results Page
     * URL: /search?q=...
     */
    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));

        $filters = [
            'q' => $query,
            'category' => $_GET['category'] ?? null,
            'sort' => $_GET['sort'] ?? 'default',
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'in_stock' => !empty($_GET['in_stock']) ? 1 : 0,
        ];

        $catalog = Product::filterCatalog($filters, $page, 16);
        $categories = Category::all(true);
        $brands = Brand::all(true);
        $seoData = SeoService::forSearch($query);

        require dirname(__DIR__, 2) . '/views/storefront/search.php';
    }

    /**
     * Public Search Suggestions API (JSON)
     * URL: /api/search-suggestions?q=...
     */
    public function searchSuggestions(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $query = trim($_GET['q'] ?? '');
        if (mb_strlen($query) < 1) {
            echo json_encode(['suggestions' => []]);
            exit;
        }

        $items = Product::searchSuggestions($query, 6);
        $suggestions = [];
        foreach ($items as $item) {
            $suggestions[] = [
                'id' => (int)$item['id'],
                'name' => $item['name'],
                'slug' => $item['slug'],
                'url' => base_url('/product/' . urlencode($item['slug'])),
                'price' => (float)($item['discount_price'] ?? $item['regular_price']),
                'regular_price' => (float)$item['regular_price'],
                'discount_price' => $item['discount_price'] ? (float)$item['discount_price'] : null,
                'weight' => $item['weight'] ? $item['weight'] . ' ' . ($item['unit'] ?? '') : null,
                'category_name' => $item['category_name'] ?? null,
                'thumbnail' => !empty($item['thumbnail_path']) ? upload_url($item['thumbnail_path']) : null
            ];
        }

        echo json_encode(['suggestions' => $suggestions]);
        exit;
    }

    /**
     * Public Product Page
     * URL: /product/{slug}
     */
    public function product(string $slug): void
    {
        $cleanSlug = trim($slug);
        $product = Product::findBySlug($cleanSlug);

        // Allow previewing active products, or draft/inactive if admin logged in
        $isAdmin = !empty($_SESSION['admin_logged_in']);
        if (!$product || (!$isAdmin && ($product['status'] ?? '') !== 'active')) {
            http_response_code(404);
            $seoData = [
                'title' => 'Product Not Found | Shuddho Bazar',
                'description' => 'The requested product is no longer available.',
                'canonical' => SeoService::canonicalUrl('/product/' . urlencode($cleanSlug)),
                'robots' => 'noindex, nofollow'
            ];
            $this->renderNotFound('Product Not Found', 'The product you are looking for has been moved, unlisted, or does not exist.', $seoData);
            return;
        }

        // Generate comprehensive SEO metadata, canonical, OpenGraph, Twitter, and Schema.org JSON-LD
        $seoData = SeoService::forProduct($product);

        // Fetch related products in the same category
        $relatedProducts = [];
        if (!empty($product['category_id'])) {
            try {
                $pdo = Database::getConnection();
                $stmt = $pdo->prepare("
                    SELECT p.id, p.name, p.slug, p.regular_price, p.discount_price, p.weight, p.unit, pi.image_path
                    FROM products p
                    LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_thumbnail = 1
                    WHERE p.category_id = :cat_id AND p.id != :prod_id AND p.status = 'active'
                    ORDER BY p.id DESC
                    LIMIT 4
                ");
                $stmt->execute([
                    ':cat_id' => $product['category_id'],
                    ':prod_id' => $product['id']
                ]);
                $relatedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\Exception $e) {
                $relatedProducts = [];
            }
        }

        require dirname(__DIR__, 2) . '/views/catalog/product.php';
    }

    /**
     * Public Category Page
     * URL: /category/{slug}
     */
    public function category(string $slug): void
    {
        $cleanSlug = trim($slug);
        $category = Category::findBySlug($cleanSlug);

        if (!$category || (int)($category['is_active'] ?? 1) !== 1) {
            http_response_code(404);
            $seoData = [
                'title' => 'Category Not Found | Shuddho Bazar',
                'description' => 'The requested category does not exist.',
                'canonical' => SeoService::canonicalUrl('/category/' . urlencode($cleanSlug)),
                'robots' => 'noindex, nofollow'
            ];
            $this->renderNotFound('Category Not Found', 'The category you are looking for does not exist or is currently inactive.', $seoData);
            return;
        }

        // Generate category SEO
        $seoData = SeoService::forCategory($category);

        // Fetch active products in this category
        $products = [];
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, pi.image_path, b.name AS brand_name
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_thumbnail = 1
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE p.category_id = :cat_id AND p.status = 'active'
                ORDER BY p.is_featured DESC, p.id DESC
            ");
            $stmt->execute([':cat_id' => $category['id']]);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            $products = [];
        }

        // Add ItemList Schema.org structured data for this collection
        if (!empty($products)) {
            $itemListElements = [];
            $pos = 1;
            foreach ($products as $p) {
                $itemListElements[] = [
                    '@type' => 'ListItem',
                    'position' => $pos,
                    'url' => SeoService::canonicalUrl("/product/{$p['slug']}"),
                    'name' => $p['name']
                ];
                $pos++;
            }
            $seoData['schemas'][] = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => $category['name'],
                'itemListElement' => $itemListElements
            ];
        }

        require dirname(__DIR__, 2) . '/views/catalog/category.php';
    }

    /**
     * Public Brand Page
     * URL: /brand/{slug}
     */
    public function brand(string $slug): void
    {
        $cleanSlug = trim($slug);
        $brand = Brand::findBySlug($cleanSlug);

        if (!$brand || (int)($brand['is_active'] ?? 1) !== 1) {
            http_response_code(404);
            $seoData = [
                'title' => 'Brand Not Found | Shuddho Bazar',
                'description' => 'The requested brand does not exist.',
                'canonical' => SeoService::canonicalUrl('/brand/' . urlencode($cleanSlug)),
                'robots' => 'noindex, nofollow'
            ];
            $this->renderNotFound('Brand Not Found', 'The brand you are looking for does not exist or is currently inactive.', $seoData);
            return;
        }

        // Generate brand SEO
        $seoData = SeoService::forBrand($brand);

        // Fetch active products for this brand
        $products = [];
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, pi.image_path, c.name AS category_name
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_thumbnail = 1
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.brand_id = :brand_id AND p.status = 'active'
                ORDER BY p.is_featured DESC, p.id DESC
            ");
            $stmt->execute([':brand_id' => $brand['id']]);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            $products = [];
        }

        require dirname(__DIR__, 2) . '/views/catalog/brand.php';
    }

    /**
     * Dynamic XML Sitemap Endpoint
     * URL: /sitemap.xml
     */
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        header('X-Robots-Tag: noindex, follow');
        echo SeoService::generateSitemapXml();
        exit;
    }

    /**
     * Dynamic robots.txt Endpoint
     * URL: /robots.txt
     */
    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo SeoService::generateRobotsTxt();
        exit;
    }

    /**
     * Helper to render standardized 404 page with proper meta
     */
    private function renderNotFound(string $title, string $message, array $seoData): void
    {
        require dirname(__DIR__, 2) . '/views/catalog/404.php';
    }
}

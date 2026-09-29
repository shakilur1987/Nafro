<?php
/**
 * Centralized SEO & Structured Data Service
 * NafroBD E-Commerce Platform
 * 
 * Provides:
 * - Dynamic Title & Meta Description generation with safe fallbacks
 * - Absolute, query-clean Canonical URLs
 * - Open Graph & Twitter/X Social Card generation
 * - Schema.org JSON-LD: Product (with packaging variation offers), Organization, WebSite, BreadcrumbList
 * - Google Search Console verification meta tag injection
 * - Google Analytics 4 (GA4) & Facebook Pixel conditional script integration
 * - Dynamic XML Sitemap generation (/sitemap.xml)
 * - Dynamic robots.txt generation (/robots.txt)
 * - Secure escaping and XSS/injection prevention
 */

namespace App\Services;

use App\Config\Database;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use PDO;
use Exception;

class SeoService
{
    private static ?array $settingsCache = null;

    /**
     * Get an SEO or System setting with in-memory caching and fallback
     */
    public static function getSetting(string $key, $default = null)
    {
        if (self::$settingsCache === null) {
            self::loadSettings();
        }

        return self::$settingsCache[$key] ?? config($key, $default);
    }

    /**
     * Retrieve all settings as key-value map
     */
    public static function getAllSettings(): array
    {
        if (self::$settingsCache === null) {
            self::loadSettings();
        }

        return self::$settingsCache;
    }

    /**
     * Load settings from database
     */
    private static function loadSettings(): void
    {
        self::$settingsCache = [];

        // Seed default fallback values
        $defaults = [
            'site_name' => 'Nafro BD',
            'site_title' => 'Nafro BD | Always Pure - Pure Food & Traditional Crafts in Bangladesh',
            'site_description' => 'Buy pure cow ghee, cold-pressed mustard oil, authentic Khejur Jhola Gur, Ayesha herbal hair oil & hand-woven shawls online in Bangladesh from Nafro BD (nafrobd.com).',
            'default_keywords' => 'nafro, nafro bd, nafro always pure, khati ghee, mustard oil, khejur gur, ayesha hair oil, woolen shawl, katan saree, bangladesh',
            'canonical_base_url' => 'https://nafrobd.com',
            'default_robots_policy' => 'index, follow',
            'default_og_image' => '',
            'google_search_console_code' => '',
            'google_analytics_id' => '',
            'facebook_pixel_id' => '',
            'organization_name' => 'Nafro BD (Always Pure)',
            'organization_logo' => '',
            'support_phone' => '01553-777879',
            'support_email' => 'info.nafrobd@gmail.com',
            'company_address' => 'Dhaka, Bangladesh (Home Delivery Across 64 Districts)',
            'facebook_page_url' => 'https://facebook.com/nafrobd',
            'instagram_url' => 'https://instagram.com/nafrobd',
            'youtube_url' => 'https://youtube.com/@nafrobd',
        ];

        self::$settingsCache = $defaults;

        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row['setting_value'] !== null && $row['setting_value'] !== '') {
                    self::$settingsCache[$row['setting_key']] = $row['setting_value'];
                }
            }
        } catch (Exception $e) {
            // DB pending or unavailable - defaults remain active
        }
    }

    /**
     * Save multiple settings into database
     */
    public static function saveSettings(array $settings): bool
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_group, setting_key, setting_value)
                VALUES (:group, :key, :value)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()
            ");

            foreach ($settings as $key => $value) {
                $group = 'general';
                if (str_starts_with($key, 'google_') || str_starts_with($key, 'facebook_') || str_starts_with($key, 'site_') || str_contains($key, 'seo') || str_contains($key, 'canonical') || str_contains($key, 'robots')) {
                    $group = 'seo';
                } elseif (str_contains($key, 'url') || str_contains($key, 'social') || str_contains($key, 'phone') || str_contains($key, 'email') || str_contains($key, 'address') || str_contains($key, 'organization')) {
                    $group = 'social';
                }

                $stmt->execute([
                    ':group' => $group,
                    ':key' => $key,
                    ':value' => $value !== null ? trim((string)$value) : null
                ]);
            }

            // Invalidate cache
            self::$settingsCache = null;
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Generate an absolute, query-clean Canonical URL
     */
    public static function canonicalUrl(string $path = ''): string
    {
        $customBase = self::getSetting('canonical_base_url');
        if (!empty($customBase) && filter_var($customBase, FILTER_VALIDATE_URL)) {
            $base = rtrim($customBase, '/');
        } else {
            $base = rtrim(base_url(), '/');
        }

        $cleanPath = '/' . ltrim(parse_url($path, PHP_URL_PATH) ?? '', '/');
        return $cleanPath === '/' ? $base : $base . $cleanPath;
    }

    /**
     * Build SEO metadata & structured data for a single Product
     */
    public static function forProduct(array $product): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');
        $brandName = !empty($product['brand_name']) ? $product['brand_name'] : $siteName;
        $categoryName = !empty($product['category_name']) ? $product['category_name'] : 'Organic Food';

        // 1. Title
        $title = !empty($product['seo_title']) 
            ? trim($product['seo_title']) 
            : "{$product['name']} - {$brandName} | {$siteName}";

        // 2. Meta Description
        if (!empty($product['seo_description'])) {
            $description = trim($product['seo_description']);
        } elseif (!empty($product['short_description'])) {
            $description = self::truncateDescription($product['short_description'], 160);
        } else {
            $description = "Order 100% pure {$product['name']} from {$brandName}. Premium quality {$categoryName} with fast Cash on Delivery in Bangladesh.";
        }

        // 3. Canonical URL
        $canonical = !empty($product['canonical_url'])
            ? self::canonicalUrl($product['canonical_url'])
            : self::canonicalUrl("/product/{$product['slug']}");

        // 4. Image
        $image = !empty($product['og_image']) ? upload_url($product['og_image']) : null;
        if (!$image) {
            if (!empty($product['thumbnail_path'])) {
                $image = upload_url($product['thumbnail_path']);
            } elseif (!empty($product['thumbnail']['image_path'])) {
                $image = upload_url($product['thumbnail']['image_path']);
            } elseif (!empty($product['images'][0]['image_path'])) {
                $image = upload_url($product['images'][0]['image_path']);
            } else {
                $defaultOg = self::getSetting('default_og_image');
                $image = !empty($defaultOg) ? upload_url($defaultOg) : asset('images/og-default.jpg');
            }
        }

        // 5. Open Graph & Twitter
        $og = [
            'type' => 'product',
            'title' => $title,
            'description' => $description,
            'url' => $canonical,
            'image' => $image,
            'site_name' => $siteName
        ];

        // 6. Robots policy
        $isActive = ($product['status'] ?? 'active') === 'active';
        $robots = $isActive ? 'index, follow' : 'noindex, nofollow';

        // 7. Schema.org Product JSON-LD
        $schema = self::buildProductSchema($product, $canonical, $image, $brandName);

        // 8. BreadcrumbList JSON-LD
        $categorySlug = !empty($product['category_slug']) ? $product['category_slug'] : slugify($categoryName);
        $breadcrumbs = [
            ['name' => 'Home', 'url' => self::canonicalUrl('/')],
            ['name' => $categoryName, 'url' => self::canonicalUrl("/category/{$categorySlug}")],
            ['name' => $product['name'], 'url' => $canonical]
        ];
        $breadcrumbSchema = self::buildBreadcrumbSchema($breadcrumbs);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og' => $og,
            'twitter_card' => 'summary_large_image',
            'schemas' => [
                $schema,
                $breadcrumbSchema
            ]
        ];
    }

    /**
     * Build SEO metadata & structured data for a Category
     */
    public static function forCategory(array $category): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');

        $title = !empty($category['meta_title'])
            ? trim($category['meta_title'])
            : "{$category['name']} - 100% Pure Collection | {$siteName}";

        if (!empty($category['meta_description'])) {
            $description = trim($category['meta_description']);
        } elseif (!empty($category['description'])) {
            $description = self::truncateDescription($category['description'], 160);
        } else {
            $description = "Explore authentic {$category['name']} at {$siteName}. Guaranteed purity, natural processing, and fast cash on delivery across Bangladesh.";
        }

        $canonical = !empty($category['canonical_url'])
            ? self::canonicalUrl($category['canonical_url'])
            : self::canonicalUrl("/category/{$category['slug']}");

        $image = !empty($category['image']) 
            ? upload_url($category['image']) 
            : (!empty(self::getSetting('default_og_image')) ? upload_url(self::getSetting('default_og_image')) : asset('images/og-default.jpg'));

        $isActive = (int)($category['is_active'] ?? 1) === 1;
        $robots = $isActive ? 'index, follow' : 'noindex, nofollow';

        $og = [
            'type' => 'website',
            'title' => $title,
            'description' => $description,
            'url' => $canonical,
            'image' => $image,
            'site_name' => $siteName
        ];

        $breadcrumbs = [
            ['name' => 'Home', 'url' => self::canonicalUrl('/')],
            ['name' => $category['name'], 'url' => $canonical]
        ];

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og' => $og,
            'twitter_card' => 'summary_large_image',
            'schemas' => [
                self::buildBreadcrumbSchema($breadcrumbs)
            ]
        ];
    }

    /**
     * Build SEO metadata & structured data for a Brand
     */
    public static function forBrand(array $brand): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');

        $title = !empty($brand['meta_title'])
            ? trim($brand['meta_title'])
            : "{$brand['name']} - Authentic Producer & Brand | {$siteName}";

        if (!empty($brand['meta_description'])) {
            $description = trim($brand['meta_description']);
        } elseif (!empty($brand['description'])) {
            $description = self::truncateDescription($brand['description'], 160);
        } else {
            $description = "Discover authentic food products from {$brand['name']} at {$siteName}. Guaranteed purity and direct sourcing in Bangladesh.";
        }

        $canonical = !empty($brand['canonical_url'])
            ? self::canonicalUrl($brand['canonical_url'])
            : self::canonicalUrl("/brand/{$brand['slug']}");

        $image = !empty($brand['logo'])
            ? upload_url($brand['logo'])
            : (!empty(self::getSetting('default_og_image')) ? upload_url(self::getSetting('default_og_image')) : asset('images/og-default.jpg'));

        $isActive = (int)($brand['is_active'] ?? 1) === 1;
        $robots = $isActive ? 'index, follow' : 'noindex, nofollow';

        $og = [
            'type' => 'website',
            'title' => $title,
            'description' => $description,
            'url' => $canonical,
            'image' => $image,
            'site_name' => $siteName
        ];

        $breadcrumbs = [
            ['name' => 'Home', 'url' => self::canonicalUrl('/')],
            ['name' => $brand['name'], 'url' => $canonical]
        ];

        $brandSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Brand',
            'name' => $brand['name'],
            'url' => $canonical,
            'description' => strip_tags($brand['description'] ?? '')
        ];
        if (!empty($brand['logo'])) {
            $brandSchema['logo'] = upload_url($brand['logo']);
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
            'og' => $og,
            'twitter_card' => 'summary_large_image',
            'schemas' => [
                self::buildBreadcrumbSchema($breadcrumbs),
                $brandSchema
            ]
        ];
    }

    /**
     * Build SEO metadata for Homepage & Site-wide default pages
     */
    public static function forHome(): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');
        $siteTitle = self::getSetting('site_title', "{$siteName} | Always Pure - Pure Food & Traditional Crafts in Bangladesh");
        $siteDescription = self::getSetting('site_description', 'Buy pure cow ghee, mustard oil, date jaggery, Ayesha herbal hair oil & hand-woven shawls online in Bangladesh from Nafro BD.');
        $canonical = self::canonicalUrl('/');
        $ogImage = !empty(self::getSetting('default_og_image')) ? upload_url(self::getSetting('default_og_image')) : asset('images/og-default.jpg');
        $robots = self::getSetting('default_robots_policy', 'index, follow');

        $og = [
            'type' => 'website',
            'title' => $siteTitle,
            'description' => $siteDescription,
            'url' => $canonical,
            'image' => $ogImage,
            'site_name' => $siteName
        ];

        return [
            'title' => $siteTitle,
            'description' => $siteDescription,
            'canonical' => $canonical,
            'robots' => $robots,
            'og' => $og,
            'twitter_card' => 'summary_large_image',
            'schemas' => [
                self::buildOrganizationSchema(),
                self::buildWebsiteSchema()
            ]
        ];
    }

    /**
     * Build SEO metadata for Shop catalog page
     */
    public static function forShop(array $filters = []): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');
        $siteTitle = "Shop Pure Food & Traditional Crafts Online | {$siteName}";
        $siteDescription = "Browse authentic pure cow ghee, cold-pressed mustard oil, date jaggery, herbal hair oil & hand-woven shawls. High quality with Cash on Delivery across Bangladesh.";
        $canonical = self::canonicalUrl('/shop');
        $ogImage = !empty(self::getSetting('default_og_image')) ? upload_url(self::getSetting('default_og_image')) : asset('images/og-default.jpg');
        $robots = self::getSetting('default_robots_policy', 'index, follow');

        $breadcrumbs = [
            ['name' => 'Home', 'url' => self::canonicalUrl('/')],
            ['name' => 'Shop All', 'url' => $canonical]
        ];

        return [
            'title' => $siteTitle,
            'description' => $siteDescription,
            'canonical' => $canonical,
            'robots' => $robots,
            'og' => [
                'type' => 'website',
                'title' => $siteTitle,
                'description' => $siteDescription,
                'url' => $canonical,
                'image' => $ogImage,
                'site_name' => $siteName
            ],
            'twitter_card' => 'summary_large_image',
            'schemas' => [
                self::buildBreadcrumbSchema($breadcrumbs)
            ]
        ];
    }

    /**
     * Build SEO metadata for Search results page
     */
    public static function forSearch(string $query): array
    {
        $siteName = self::getSetting('site_name', 'Nafro BD');
        $cleanQuery = trim($query);
        $title = !empty($cleanQuery) 
            ? "Search results for \"{$cleanQuery}\" | {$siteName}" 
            : "Search Pure Food & Grocery | {$siteName}";
        $description = "Search results for 100% authentic food and grocery products at {$siteName}.";
        $canonical = self::canonicalUrl('/search');

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => 'noindex, follow', // Standard SEO practice for search result pages to avoid duplicate crawl
            'og' => [
                'type' => 'website',
                'title' => $title,
                'description' => $description,
                'url' => $canonical,
                'site_name' => $siteName
            ],
            'twitter_card' => 'summary_large_image',
            'schemas' => []
        ];
    }

    /**
     * Build Schema.org Product JSON-LD with multi-variation offer support
     */
    private static function buildProductSchema(array $product, string $canonical, ?string $image, string $brandName): array
    {
        $currency = 'BDT';
        $stockStatus = $product['stock_status'] ?? 'in_stock';
        $stockQty = (int)($product['stock_quantity'] ?? 0);
        $inStock = ($stockStatus === 'in_stock' && $stockQty > 0);
        $availability = $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product['name'],
            'description' => strip_tags($product['short_description'] ?? $product['full_description'] ?? $product['name']),
            'sku' => $product['sku'],
            'brand' => [
                '@type' => 'Brand',
                'name' => $brandName
            ],
            'url' => $canonical
        ];

        if ($image) {
            $schema['image'] = $image;
        }

        // Variations handling: if variants exist, create individual authentic Offer objects
        $variants = !empty($product['variants']) && is_array($product['variants']) ? $product['variants'] : [];
        if (!empty($variants)) {
            $offers = [];
            foreach ($variants as $v) {
                if (empty($v['is_active']) && isset($v['is_active'])) {
                    continue;
                }
                $varPrice = !empty($v['discount_price']) ? (float)$v['discount_price'] : (float)$v['price'];
                $varInStock = ((int)($v['stock_quantity'] ?? 0)) > 0;
                $offers[] = [
                    '@type' => 'Offer',
                    'name' => $product['name'] . ' - ' . $v['title'],
                    'price' => number_format($varPrice, 2, '.', ''),
                    'priceCurrency' => $currency,
                    'availability' => $varInStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'url' => $canonical,
                    'sku' => !empty($v['sku']) ? $v['sku'] : $product['sku'] . '-' . slugify($v['title']),
                    'priceValidUntil' => date('Y-12-31')
                ];
            }

            if (!empty($offers)) {
                $schema['offers'] = $offers;
            }
        }

        // If no variant offers were added, build master offer
        if (empty($schema['offers'])) {
            $price = !empty($product['discount_price']) ? (float)$product['discount_price'] : (float)$product['regular_price'];
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => number_format($price, 2, '.', ''),
                'priceCurrency' => $currency,
                'availability' => $availability,
                'url' => $canonical,
                'priceValidUntil' => date('Y-12-31')
            ];
        }

        return $schema;
    }

    /**
     * Build Schema.org Organization JSON-LD
     */
    public static function buildOrganizationSchema(): array
    {
        $siteUrl = self::canonicalUrl('/');
        $orgName = self::getSetting('organization_name', self::getSetting('site_name', 'Nafro BD'));
        $orgLogo = self::getSetting('organization_logo');
        $phone = self::getSetting('support_phone');
        $email = self::getSetting('support_email');
        $address = self::getSetting('company_address');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $orgName,
            'url' => $siteUrl
        ];

        if (!empty($orgLogo)) {
            $schema['logo'] = upload_url($orgLogo);
        }

        if (!empty($phone) || !empty($email) || !empty($address)) {
            $contact = ['@type' => 'ContactPoint', 'contactType' => 'Customer Service'];
            if (!empty($phone)) $contact['telephone'] = $phone;
            if (!empty($email)) $contact['email'] = $email;
            if (!empty($address)) $contact['areaServed'] = 'BD';
            $schema['contactPoint'] = $contact;
        }

        // Social Profiles
        $socials = [];
        foreach (['facebook_page_url', 'instagram_url', 'youtube_url'] as $socialKey) {
            $url = self::getSetting($socialKey);
            if (!empty($url)) {
                $socials[] = $url;
            }
        }
        if (!empty($socials)) {
            $schema['sameAs'] = $socials;
        }

        return $schema;
    }

    /**
     * Build Schema.org WebSite JSON-LD
     */
    public static function buildWebsiteSchema(): array
    {
        $siteUrl = self::canonicalUrl('/');
        $siteName = self::getSetting('site_name', 'Nafro BD');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => $siteUrl,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $siteUrl . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];
    }

    /**
     * Build Schema.org BreadcrumbList JSON-LD
     */
    public static function buildBreadcrumbSchema(array $items): array
    {
        $elements = [];
        $position = 1;

        foreach ($items as $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $item['name'],
                'item' => $item['url']
            ];
            $position++;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements
        ];
    }

    /**
     * Render complete SEO <head> tags
     */
    public static function renderHead(array $seoData): void
    {
        $title = e($seoData['title'] ?? self::getSetting('site_title'));
        $description = e($seoData['description'] ?? self::getSetting('site_description'));
        $canonical = e($seoData['canonical'] ?? self::canonicalUrl('/'));
        $robots = e($seoData['robots'] ?? 'index, follow');

        echo "\n    <!-- Primary Meta Tags -->\n";
        echo "    <title>{$title}</title>\n";
        echo "    <meta name=\"description\" content=\"{$description}\">\n";
        echo "    <meta name=\"robots\" content=\"{$robots}\">\n";
        echo "    <link rel=\"canonical\" href=\"{$canonical}\">\n";

        // Open Graph
        if (!empty($seoData['og'])) {
            $og = $seoData['og'];
            echo "\n    <!-- Open Graph / Facebook -->\n";
            echo "    <meta property=\"og:type\" content=\"" . e($og['type'] ?? 'website') . "\">\n";
            echo "    <meta property=\"og:title\" content=\"" . e($og['title'] ?? $title) . "\">\n";
            echo "    <meta property=\"og:description\" content=\"" . e($og['description'] ?? $description) . "\">\n";
            echo "    <meta property=\"og:url\" content=\"" . e($og['url'] ?? $canonical) . "\">\n";
            if (!empty($og['image'])) {
                echo "    <meta property=\"og:image\" content=\"" . e($og['image']) . "\">\n";
            }
            if (!empty($og['site_name'])) {
                echo "    <meta property=\"og:site_name\" content=\"" . e($og['site_name']) . "\">\n";
            }
        }

        // Twitter / X
        $twitterCard = e($seoData['twitter_card'] ?? 'summary_large_image');
        echo "\n    <!-- Twitter / X Cards -->\n";
        echo "    <meta name=\"twitter:card\" content=\"{$twitterCard}\">\n";
        echo "    <meta name=\"twitter:title\" content=\"{$title}\">\n";
        echo "    <meta name=\"twitter:description\" content=\"{$description}\">\n";
        if (!empty($seoData['og']['image'])) {
            echo "    <meta name=\"twitter:image\" content=\"" . e($seoData['og']['image']) . "\">\n";
        }

        // Google Search Console Verification Meta Tag (only when configured)
        $gsc = self::getSetting('google_search_console_code');
        if (!empty($gsc)) {
            // Support both full meta tag string or pure verification code
            if (str_contains($gsc, 'content=')) {
                if (preg_match('/content=["\']([^"\']+)["\']/', $gsc, $matches)) {
                    $gsc = $matches[1];
                }
            }
            echo "\n    <!-- Google Search Console -->\n";
            echo "    <meta name=\"google-site-verification\" content=\"" . e($gsc) . "\">\n";
        }

        // Google Analytics 4 (only when configured)
        $ga4 = self::getSetting('google_analytics_id');
        if (!empty($ga4) && preg_match('/^G-[A-Za-z0-9]+$/', trim($ga4))) {
            $ga4Clean = e(trim($ga4));
            echo "\n    <!-- Google Analytics 4 (GA4) -->\n";
            echo "    <script async src=\"https://www.googletagmanager.com/gtag/js?id={$ga4Clean}\"></script>\n";
            echo "    <script>\n";
            echo "      window.dataLayer = window.dataLayer || [];\n";
            echo "      function gtag(){dataLayer.push(arguments);}\n";
            echo "      gtag('js', new Date());\n";
            echo "      gtag('config', '{$ga4Clean}');\n";
            echo "    </script>\n";
        }

        // Facebook Pixel (only when configured)
        $pixelId = self::getSetting('facebook_pixel_id');
        if (!empty($pixelId) && preg_match('/^[0-9]+$/', trim($pixelId))) {
            $pixelClean = e(trim($pixelId));
            echo "\n    <!-- Meta / Facebook Pixel -->\n";
            echo "    <script>\n";
            echo "      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?\n";
            echo "      n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;\n";
            echo "      n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;\n";
            echo "      t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(\n";
            echo "      window, document,'script','https://connect.facebook.net/en_US/fbevents.js');\n";
            echo "      fbq('init', '{$pixelClean}');\n";
            echo "      fbq('track', 'PageView');\n";
            echo "    </script>\n";
            echo "    <noscript><img height=\"1\" width=\"1\" style=\"display:none\" src=\"https://www.facebook.com/tr?id={$pixelClean}&ev=PageView&noscript=1\"/></noscript>\n";
        }

        // Schema.org Structured Data JSON-LD
        if (!empty($seoData['schemas']) && is_array($seoData['schemas'])) {
            echo "\n    <!-- Structured Data (Schema.org JSON-LD) -->\n";
            foreach ($seoData['schemas'] as $schemaObj) {
                if (!empty($schemaObj)) {
                    $json = json_encode(
                        $schemaObj,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
                    );
                    echo "    <script type=\"application/ld+json\">\n    {$json}\n    </script>\n";
                }
            }
        }
    }

    /**
     * Generate dynamic, valid XML Sitemap
     */
    public static function generateSitemapXml(): string
    {
        $siteUrl = self::canonicalUrl('/');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // 1. Homepage
        $xml .= "  <url>\n";
        $xml .= "    <loc>" . htmlspecialchars($siteUrl, ENT_XML1) . "</loc>\n";
        $xml .= "    <changefreq>daily</changefreq>\n";
        $xml .= "    <priority>1.0</priority>\n";
        $xml .= "  </url>\n";

        // 2. Active Categories
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SELECT slug, updated_at FROM categories WHERE is_active = 1 ORDER BY sort_order ASC");
            while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $loc = self::canonicalUrl("/category/{$cat['slug']}");
                $lastmod = !empty($cat['updated_at']) ? date('Y-m-d', strtotime($cat['updated_at'])) : date('Y-m-d');
                $xml .= "  <url>\n";
                $xml .= "    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.8</priority>\n";
                $xml .= "  </url>\n";
            }
        } catch (Exception $e) {
            // DB pending
        }

        // 3. Active Brands
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("SELECT slug, updated_at FROM brands WHERE is_active = 1 ORDER BY sort_order ASC");
            while ($b = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $loc = self::canonicalUrl("/brand/{$b['slug']}");
                $lastmod = !empty($b['updated_at']) ? date('Y-m-d', strtotime($b['updated_at'])) : date('Y-m-d');
                $xml .= "  <url>\n";
                $xml .= "    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.7</priority>\n";
                $xml .= "  </url>\n";
            }
        } catch (Exception $e) {
            // DB pending
        }

        // 4. Active Products with Image Sitemaps (excluding drafts, inactive & deleted)
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query("
                SELECT p.id, p.name, p.slug, p.updated_at, pi.image_path 
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_thumbnail = 1
                WHERE p.status = 'active'
                GROUP BY p.id
                ORDER BY p.id DESC
            ");
            while ($prod = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $loc = self::canonicalUrl("/product/{$prod['slug']}");
                $lastmod = !empty($prod['updated_at']) ? date('Y-m-d', strtotime($prod['updated_at'])) : date('Y-m-d');
                $xml .= "  <url>\n";
                $xml .= "    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>daily</changefreq>\n";
                $xml .= "    <priority>0.9</priority>\n";
                if (!empty($prod['image_path'])) {
                    $imgUrl = upload_url($prod['image_path']);
                    $xml .= "    <image:image>\n";
                    $xml .= "      <image:loc>" . htmlspecialchars($imgUrl, ENT_XML1) . "</image:loc>\n";
                    $xml .= "      <image:title>" . htmlspecialchars($prod['name'], ENT_XML1) . "</image:title>\n";
                    $xml .= "    </image:image>\n";
                }
                $xml .= "  </url>\n";
            }
        } catch (Exception $e) {
            // DB pending
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Generate dynamic robots.txt
     */
    public static function generateRobotsTxt(): string
    {
        $sitemapUrl = self::canonicalUrl('/sitemap.xml');

        $out = "User-agent: *\n";
        $out .= "Allow: /\n\n";

        // Disallow private & admin paths
        $out .= "Disallow: /admin/\n";
        $out .= "Disallow: /storage/\n";
        $out .= "Disallow: /config/\n";
        $out .= "Disallow: /app/\n";
        $out .= "Disallow: /api/\n\n";

        // Explicitly allow public assets and products/categories/brands
        $out .= "Allow: /assets/\n";
        $out .= "Allow: /uploads/\n";
        $out .= "Allow: /product/\n";
        $out .= "Allow: /category/\n";
        $out .= "Allow: /brand/\n\n";

        $out .= "Sitemap: {$sitemapUrl}\n";
        return $out;
    }

    /**
     * Helper: safely truncate text for meta description
     */
    private static function truncateDescription(string $text, int $limit = 160): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($text)));
        if (mb_strlen($clean, 'UTF-8') <= $limit) {
            return $clean;
        }

        $truncated = mb_substr($clean, 0, $limit - 3, 'UTF-8');
        $lastSpace = mb_strrpos($truncated, ' ', 0, 'UTF-8');
        if ($lastSpace !== false && $lastSpace > $limit - 30) {
            $truncated = mb_substr($truncated, 0, $lastSpace, 'UTF-8');
        }

        return $truncated . '...';
    }
}

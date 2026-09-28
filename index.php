<?php
/**
 * Public Front Controller & Application Entry Point
 * Shuddho Pure Food & Grocery E-Commerce Platform
 * Optimized for Hostinger Shared Hosting (Apache)
 */

declare(strict_types=1);

// Initialize bootstrap
$config = require_once __DIR__ . '/app/bootstrap.php';

use App\Services\Router;
use App\Config\Database;

// ============================================================
// PHASE 5: CUSTOMER STOREFRONT PUBLIC ROUTES
// ============================================================

// Customer Facing Homepage
Router::get('/', 'CatalogController@home');

// Customer Facing Shop / Catalog Browsing
Router::get('/shop', 'CatalogController@shop');

// Customer Facing Search Results
Router::get('/search', 'CatalogController@search');

// Fast Search Suggestions API (JSON)
Router::get('/api/search-suggestions', 'CatalogController@searchSuggestions');

// ============================================================
// PHASE 6: CART, QUICK ORDER & CHECKOUT ROUTES
// ============================================================

// Customer Shopping Cart Page
Router::get('/cart', 'CartController@index');

// Server-side Cart Validation & Price Hydration API (JSON)
Router::post('/api/cart/validate', 'CartController@validateApi');

// One-Page Checkout (Cart or Direct Buy Now)
Router::get('/checkout', 'CheckoutController@index');
Router::post('/checkout', 'CheckoutController@process');

// 1-Click Instant Quick Order API (JSON)
Router::post('/api/quick-order', 'CheckoutController@quickOrder');

// Order Confirmation / Thank You Page
Router::get('/order-success/{order_number}', 'CheckoutController@success');


// System Diagnostics & Health Check Route
Router::get('/system/diagnostics', function () {
    $dbStatus = Database::testConnection();
    
    // Clean responsive HTML foundation page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e(config('app_name', 'Shuddho Bazar - Pure Food & Grocery')) ?> - Phase 1 Foundation</title>
        <style>
            :root {
                --primary: #15803d;
                --primary-dark: #166534;
                --accent: #ca8a04;
                --bg: #f8fafc;
                --card: #ffffff;
                --text: #1e293b;
                --text-muted: #64748b;
                --border: #e2e8f0;
            }
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                background-color: var(--bg);
                color: var(--text);
                line-height: 1.6;
                padding: 24px 16px;
            }
            .container {
                max-width: 900px;
                margin: 0 auto;
            }
            .header {
                background: linear-gradient(135deg, #15803d 0%, #166534 100%);
                color: white;
                padding: 32px 24px;
                border-radius: 12px;
                margin-bottom: 24px;
                box-shadow: 0 4px 12px rgba(21, 128, 61, 0.15);
            }
            .header h1 { font-size: 26px; font-weight: 700; margin-bottom: 6px; }
            .header p { opacity: 0.9; font-size: 15px; }
            .badge {
                display: inline-block;
                background: rgba(255, 255, 255, 0.2);
                padding: 4px 10px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 12px;
            }
            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }
            .card {
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }
            .card h3 {
                font-size: 16px;
                color: var(--primary);
                margin-bottom: 12px;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .status-indicator {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                display: inline-block;
            }
            .status-ok { background-color: #22c55e; box-shadow: 0 0 6px #22c55e; }
            .status-warn { background-color: #f59e0b; }
            .list { list-style: none; }
            .list li {
                padding: 8px 0;
                border-bottom: 1px solid var(--border);
                font-size: 14px;
                display: flex;
                justify-content: space-between;
            }
            .list li:last-child { border-bottom: none; }
            .label { color: var(--text-muted); }
            .val { font-weight: 600; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
            .code-box {
                background: #0f172a;
                color: #e2e8f0;
                padding: 16px;
                border-radius: 8px;
                font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
                font-size: 13px;
                overflow-x: auto;
                margin-top: 12px;
            }
            .footer-note {
                text-align: center;
                color: var(--text-muted);
                font-size: 13px;
                margin-top: 24px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <span class="badge">Hostinger Shared Hosting Architecture</span>
                <h1><?= e(config('app_name')) ?></h1>
                <p>Pure Bangladeshi Food & Grocery E-Commerce Platform — Phase 1 Foundation Active</p>
            </div>

            <div class="grid">
                <div class="card">
                    <h3><span class="status-indicator status-ok"></span> Server & Runtime</h3>
                    <ul class="list">
                        <li><span class="label">PHP Version:</span> <span class="val"><?= PHP_VERSION ?></span></li>
                        <li><span class="label">Architecture:</span> <span class="val">Apache / Hostinger</span></li>
                        <li><span class="label">Environment:</span> <span class="val"><?= e(config('app_env')) ?></span></li>
                        <li><span class="label">Timezone:</span> <span class="val"><?= date_default_timezone_get() ?></span></li>
                        <li><span class="label">Currency:</span> <span class="val"><?= e(config('currency_symbol')) ?> (BDT)</span></li>
                    </ul>
                </div>

                <div class="card">
                    <h3>
                        <span class="status-indicator <?= $dbStatus['success'] ? 'status-ok' : 'status-warn' ?>"></span>
                        Database (PDO MySQL)
                    </h3>
                    <ul class="list">
                        <li><span class="label">Database Name:</span> <span class="val"><?= e(config('db.database')) ?></span></li>
                        <li><span class="label">Host / Port:</span> <span class="val"><?= e(config('db.host')) ?>:<?= (int)config('db.port') ?></span></li>
                        <li><span class="label">Charset:</span> <span class="val"><?= e(config('db.charset')) ?></span></li>
                        <li><span class="label">Connection:</span> <span class="val" style="color: <?= $dbStatus['success'] ? '#15803d' : '#b45309' ?>;"><?= $dbStatus['success'] ? 'Connected' : 'Configured (Awaiting Hostinger DB)' ?></span></li>
                    </ul>
                </div>

                <div class="card">
                    <h3><span class="status-indicator status-ok"></span> Security & CSRF</h3>
                    <ul class="list">
                        <li><span class="label">Session Handler:</span> <span class="val">Secure Cookie (SameSite=<?= e(config('session.samesite')) ?>)</span></li>
                        <li><span class="label">Session Name:</span> <span class="val"><?= e(config('session.name')) ?></span></li>
                        <li><span class="label">CSRF Protection:</span> <span class="val">Active (HMAC / Hash Equals)</span></li>
                        <li><span class="label">XSS Protection:</span> <span class="val">Active (ENT_QUOTES | UTF-8)</span></li>
                        <li><span class="label">Prepared Statements:</span> <span class="val">Strict (Emulation OFF)</span></li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <h3>Foundation Verification Routes</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 12px;">
                    Test the routing foundation and JSON API endpoint:
                </p>
                <ul class="list">
                    <li>
                        <span class="label">Health Check API:</span>
                        <a href="<?= base_url('/api/health') ?>" class="val" style="color: #15803d; text-decoration: none;">/api/health &rarr;</a>
                    </li>
                    <li>
                        <span class="label">Database Schema Status:</span>
                        <a href="<?= base_url('/api/schema-info') ?>" class="val" style="color: #15803d; text-decoration: none;">/api/schema-info &rarr;</a>
                    </li>
                </ul>
            </div>

            <div class="footer-note">
                Phase 1 Complete &bull; Ready for Phase 2: Admin Authentication & Dashboard
            </div>
        </div>
    </body>
    </html>
    <?php
});

// Foundational Route: Health Check Endpoint (JSON)
Router::get('/api/health', function () {
    $dbTest = Database::testConnection();
    
    json_response([
        'status' => 'operational',
        'phase' => 1,
        'app_name' => config('app_name'),
        'environment' => config('app_env'),
        'php_version' => PHP_VERSION,
        'timezone' => date_default_timezone_get(),
        'database_configured' => !empty(config('db.database')),
        'database_connected' => $dbTest['success'],
        'csrf_active' => !empty(csrf_token()),
        'timestamp' => date('c'),
    ]);
});

// Foundational Route: Schema Verification Info
Router::get('/api/schema-info', function () {
    $requiredTables = [
        'admins' => 'Admin users with hashed credentials & roles',
        'users' => 'Customer profiles with phone, division & district',
        'categories' => 'Food categories (Mustard oil, Honey, Ghee, Spices, etc.)',
        'brands' => 'Producer brands (Shuddho Farm Fresh, etc.)',
        'products' => 'Catalog master items with SKU, prices, stock & SEO',
        'product_variants' => 'Packaging variations (500ml, 1L, 2L, 5L, 1kg)',
        'product_images' => 'Gallery & thumbnail images',
        'orders' => 'Orders with delivery address, bKash TrxID & statuses',
        'order_items' => 'Item lines with price snapshot',
        'reviews' => 'Customer reviews with moderation status',
        'coupons' => 'Promo discount codes with usage limits',
        'settings' => 'System settings (bKash number, WhatsApp, rates)',
        'seo_settings' => 'Meta titles, descriptions, schema.org JSON-LD'
    ];

    json_response([
        'phase' => 'Phase 1: Foundation + Database + Hostinger Architecture',
        'schema_file' => 'database.sql',
        'tables_count' => count($requiredTables),
        'tables' => $requiredTables,
        'collation' => 'utf8mb4_unicode_ci',
        'engine' => 'InnoDB',
    ]);
});

// ============================================================
// PHASE 2: ADMIN AUTHENTICATION & DASHBOARD ROUTES
// ============================================================

// Admin Root - Redirects to Dashboard (Protected)
Router::get('/admin', function () {
    redirect('/admin/dashboard');
});

// Admin Login
Router::get('/admin/login', 'Admin\\AuthController@showLogin');
Router::post('/admin/login', 'Admin\\AuthController@login');

// Admin Logout
Router::get('/admin/logout', 'Admin\\AuthController@logout');
Router::post('/admin/logout', 'Admin\\AuthController@logout');

// Admin Dashboard Overview
Router::get('/admin/dashboard', 'Admin\\DashboardController@index');

// ============================================================
// PHASE 3: CATEGORY MANAGEMENT ROUTES
// ============================================================
Router::get('/admin/categories', 'Admin\\CategoryController@index');
Router::get('/admin/categories/create', 'Admin\\CategoryController@create');
Router::post('/admin/categories/create', 'Admin\\CategoryController@store');
Router::get('/admin/categories/{id}/edit', 'Admin\\CategoryController@edit');
Router::post('/admin/categories/{id}/edit', 'Admin\\CategoryController@update');
Router::post('/admin/categories/{id}/delete', 'Admin\\CategoryController@delete');
Router::post('/admin/categories/{id}/toggle', 'Admin\\CategoryController@toggleStatus');

// ============================================================
// PHASE 3: BRAND MANAGEMENT ROUTES
// ============================================================
Router::get('/admin/brands', 'Admin\\BrandController@index');
Router::get('/admin/brands/create', 'Admin\\BrandController@create');
Router::post('/admin/brands/create', 'Admin\\BrandController@store');
Router::get('/admin/brands/{id}/edit', 'Admin\\BrandController@edit');
Router::post('/admin/brands/{id}/edit', 'Admin\\BrandController@update');
Router::post('/admin/brands/{id}/delete', 'Admin\\BrandController@delete');
Router::post('/admin/brands/{id}/toggle', 'Admin\\BrandController@toggleStatus');

// ============================================================
// PHASE 3: PRODUCT MANAGEMENT & VARIATIONS ROUTES
// ============================================================
Router::get('/admin/products', 'Admin\\ProductController@index');
Router::get('/admin/products/create', 'Admin\\ProductController@create');
Router::post('/admin/products/create', 'Admin\\ProductController@store');
Router::get('/admin/products/{id}/edit', 'Admin\\ProductController@edit');
Router::post('/admin/products/{id}/edit', 'Admin\\ProductController@update');
Router::post('/admin/products/{id}/delete', 'Admin\\ProductController@delete');
Router::post('/admin/products/{id}/stock', 'Admin\\ProductController@updateStock');
Router::get('/admin/products/images/{id}/thumbnail', 'Admin\\ProductController@setThumbnail');
Router::get('/admin/products/images/{id}/delete', 'Admin\\ProductController@deleteImage');

// ============================================================
// PHASE 4: SEO, SITEMAP, ROBOTS & PUBLIC CATALOG ROUTES
// ============================================================

// Admin SEO Settings
Router::get('/admin/seo', 'Admin\\SeoController@index');
Router::post('/admin/seo', 'Admin\\SeoController@update');

// Dynamic Crawling & Verification Endpoints
Router::get('/sitemap.xml', 'CatalogController@sitemap');
Router::get('/robots.txt', 'CatalogController@robots');

// SEO-Friendly Canonical Public URLs
Router::get('/product/{slug}', 'CatalogController@product');
Router::get('/category/{slug}', 'CatalogController@category');
Router::get('/brand/{slug}', 'CatalogController@brand');

// Custom 404 Handler
Router::setNotFoundHandler(function ($params) {
    http_response_code(404);
    $path = $params['path'] ?? '';
    
    if (str_starts_with($path, '/api/')) {
        json_response([
            'success' => false,
            'error' => 'API endpoint not found',
            'path' => $path
        ], 404);
    }

    echo "<h1>404 - Page Not Found</h1><p>The path <code>" . e($path) . "</code> does not exist.</p><p><a href='/'>Return to Home</a></p>";
});

// Dispatch current HTTP request
Router::dispatch();

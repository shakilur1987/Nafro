<?php
/**
 * Global Customer Storefront Header
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
use App\Services\SeoService;

$siteName = SeoService::getSetting('site_name', 'Nafro BD');
$supportPhone = SeoService::getSetting('support_phone', '01553-777879');
?>
<!DOCTYPE html>
<html lang="bn-BD">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (isset($seoData)) { SeoService::renderHead($seoData); } ?>
    <style>
        :root {
            --primary: #15803d;
            --primary-hover: #166534;
            --primary-light: #f0fdf4;
            --primary-border: #bbf7d0;
            --accent: #ca8a04;
            --accent-light: #fefce8;
            --danger: #dc2626;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Hind Siliguri", Arial, sans-serif;
            color: var(--text-main);
            background-color: var(--bg-page);
            line-height: 1.5;
            -webkit-tap-highlight-color: transparent;
        }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 16px; }

        /* Top Notification Bar */
        .top-notice-bar {
            background: #14532d;
            color: #dcfce7;
            font-size: 12px;
            padding: 6px 0;
            text-align: center;
        }
        .top-notice-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        @media (max-width: 640px) {
            .top-notice-inner { justify-content: center; }
            .top-notice-extra { display: none; }
        }

        /* Main Header */
        .site-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }
        .header-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
        }

        /* Brand Logo */
        .brand-logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .brand-logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #15803d, #166534);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 2px 8px rgba(21,128,61,0.25);
        }
        .brand-title {
            font-size: 19px;
            font-weight: 800;
            color: #166534;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }
        .brand-tagline {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Search Bar */
        .header-search-wrap {
            flex: 1;
            max-width: 520px;
            position: relative;
        }
        .search-form {
            position: relative;
            display: flex;
            align-items: center;
        }
        .search-input {
            width: 100%;
            background: #f1f5f9;
            border: 1.5px solid #cbd5e1;
            border-radius: 9999px;
            padding: 9px 44px 9px 18px;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            transition: all 0.2s;
        }
        .search-input:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21,128,61,0.12);
        }
        .search-submit-btn {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            background: var(--primary);
            border: none;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-submit-btn:hover { background: var(--primary-hover); }

        /* Search Suggestions Dropdown */
        .search-suggestions-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            z-index: 150;
            overflow: hidden;
            display: none;
        }
        .suggestion-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover { background: var(--primary-light); }
        .suggestion-thumb {
            width: 36px;
            height: 36px;
            border-radius: 4px;
            object-fit: cover;
            background: #e2e8f0;
            flex-shrink: 0;
        }
        .suggestion-info { flex: 1; min-width: 0; }
        .suggestion-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .suggestion-meta {
            font-size: 11px;
            color: var(--primary);
            font-weight: 700;
        }

        /* Header Right Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .action-call-link {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #166534;
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
        }
        .action-call-link:hover { background: #dcfce7; }

        /* Active Customer Shopping Cart Button */
        .cart-header-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #15803d;
            color: white;
            padding: 8px 14px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
            box-shadow: 0 2px 6px rgba(21,128,61,0.25);
        }
        .cart-header-btn:hover {
            background: #166534;
            transform: translateY(-1px);
        }
        .cart-badge {
            background: #fbbf24;
            color: #78350f;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            min-width: 14px;
            text-align: center;
        }

        /* Cart Toast Notification */
        .cart-toast-wrap {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: white;
            border: 1.5px solid #86efac;
            box-shadow: 0 10px 25px -3px rgba(0,0,0,0.15), 0 4px 6px -2px rgba(0,0,0,0.05);
            border-radius: var(--radius-lg);
            padding: 16px;
            z-index: 1050;
            max-width: 320px;
            width: calc(100% - 48px);
            display: none;
            animation: toastSlideUp 0.25s ease-out;
        }
        @keyframes toastSlideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .cart-toast-header {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #15803d;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 6px;
        }
        .cart-toast-body {
            font-size: 12.5px;
            color: #475569;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        .cart-toast-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-toast-view-cart {
            flex: 1;
            background: #15803d;
            color: white;
            padding: 7px 12px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }
        .btn-toast-continue {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 7px 10px;
            border-radius: var(--radius-sm);
            font-size: 11.5px;
            cursor: pointer;
            font-weight: 600;
        }

        /* Mobile Hamburger & Menu */
        .mobile-toggle-btn {
            display: none;
            background: none;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 6px;
            cursor: pointer;
            color: var(--text-main);
        }

        /* Navigation Bar (Desktop) */
        .site-nav-bar {
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }
        .nav-items-list {
            display: flex;
            align-items: center;
            gap: 22px;
            list-style: none;
            padding: 8px 0;
            overflow-x: auto;
            white-space: nowrap;
        }
        .nav-item-link {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            padding: 4px 0;
            border-bottom: 2px solid transparent;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.15s, border-color 0.15s;
        }
        .nav-item-link:hover, .nav-item-link.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        .nav-highlight-badge {
            font-size: 10px;
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
        }

        /* Mobile Navigation Drawer */
        .mobile-drawer-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 200;
            backdrop-filter: blur(2px);
        }
        .mobile-drawer {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 280px;
            max-width: 85%;
            background: #ffffff;
            z-index: 210;
            transform: translateX(-100%);
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
        }
        .mobile-drawer.open { transform: translateX(0); }
        .drawer-header {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .drawer-close-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: var(--text-muted);
            padding: 4px;
        }
        .drawer-links {
            list-style: none;
            padding: 12px;
            flex: 1;
            overflow-y: auto;
        }
        .drawer-link-item a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            border-radius: var(--radius-sm);
        }
        .drawer-link-item a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }
        .drawer-footer {
            padding: 16px;
            border-top: 1px solid var(--border-color);
            background: #f8fafc;
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Mobile Adjustments (360px - 768px) */
        @media (max-width: 768px) {
            .mobile-toggle-btn { display: flex; align-items: center; justify-content: center; }
            .site-nav-bar { display: none; }
            .action-call-link span { display: none; }
            .header-main { padding: 10px 0; }
            .brand-tagline { display: none; }
            .brand-title { font-size: 17px; }
            .header-search-wrap { order: 3; max-width: 100%; flex-basis: 100%; margin-top: 4px; }
            .header-main { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <!-- Top Announcement Strip -->
    <div class="top-notice-bar">
        <div class="container top-notice-inner">
            <div>
                <span>🌿 Nafro (Always Pure) | খাঁটি গাওয়া ঘি, ঘানিভাঙ্গা তেল, খেজুর গুড় ও হস্তশিল্প | সারাদেশে হোম ডেলিভারি</span>
            </div>
            <div class="top-notice-extra">
                <span>হটলাইন: <strong><?= e($supportPhone) ?></strong> (সকাল ৯টা - রাত ১০টা)</span>
            </div>
        </div>
    </div>

    <!-- Sticky Main Header -->
    <header class="site-header">
        <div class="container header-main">
            <!-- Left: Mobile Menu Toggle + Logo -->
            <div style="display: flex; align-items: center; gap: 10px;">
                <button type="button" class="mobile-toggle-btn" id="mobileMenuOpen" aria-label="Open navigation menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>

                <a href="<?= base_url('/') ?>" class="brand-logo-area">
                    <div class="brand-logo-icon" style="background: linear-gradient(135deg, #15803d, #064e3b);">N</div>
                    <div>
                        <div class="brand-title"><?= e($siteName) ?> <span style="font-size: 10px; background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; font-weight: 700;">Always Pure</span></div>
                        <div class="brand-tagline">বিশুদ্ধ খাদ্যপণ্য ও ঐতিহ্যবাহী হস্তশিল্প</div>
                    </div>
                </a>
            </div>

            <!-- Center: Fast Live Search -->
            <div class="header-search-wrap">
                <form action="<?= base_url('/search') ?>" method="GET" class="search-form" id="storeSearchForm">
                    <input 
                        type="text" 
                        name="q" 
                        id="storeSearchInput"
                        class="search-input" 
                        placeholder="গাওয়া ঘি, সরিষার তেল, খেজুর গুড়, শাল বা যেকোনো পণ্য খুঁজুন..." 
                        value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>"
                        autocomplete="off"
                    >
                    <button type="submit" class="search-submit-btn" aria-label="Search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </form>

                <!-- Search Suggestions Popup -->
                <div class="search-suggestions-dropdown" id="searchSuggestionsBox">
                    <div id="suggestionsList"></div>
                </div>
            </div>

            <!-- Right: Call Order & Cart Placeholder for Phase 6 -->
            <div class="header-actions">
                <a href="https://wa.me/8801553777879" target="_blank" rel="noopener noreferrer" class="action-call-link" title="WhatsApp Order">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                    <span><?= e($supportPhone) ?></span>
                </a>

                <!-- Active Shopping Cart Button -->
                <a href="<?= base_url('/cart') ?>" class="cart-header-btn" id="headerCartBtn" title="শপিং কার্ট দেখুন">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>কার্ট</span>
                    <span class="cart-badge">০</span>
                </a>
            </div>
        </div>

        <!-- Desktop Navigation Categories -->
        <nav class="site-nav-bar">
            <div class="container">
                <ul class="nav-items-list">
                    <li><a href="<?= base_url('/') ?>" class="nav-item-link <?= empty($_SERVER['REQUEST_URI']) || $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>">হোম (Home)</a></li>
                    <li><a href="<?= base_url('/shop') ?>" class="nav-item-link <?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/shop') ? 'active' : '' ?>">সকল পণ্য (All Shop)</a></li>
                    <li><a href="<?= base_url('/category/pure-ghee') ?>" class="nav-item-link">খাঁটি গাওয়া ঘি</a></li>
                    <li><a href="<?= base_url('/category/mustard-oil') ?>" class="nav-item-link">সরিষার তেল</a></li>
                    <li><a href="<?= base_url('/category/date-jaggery') ?>" class="nav-item-link">খেজুরের গুড়</a></li>
                    <li><a href="<?= base_url('/category/hair-oil') ?>" class="nav-item-link">আয়েশা হেয়ার অয়েল</a></li>
                    <li><a href="<?= base_url('/category/traditional-shawls') ?>" class="nav-item-link">উলেন শাল</a></li>
                    <li><a href="<?= base_url('/category/natural-honey') ?>" class="nav-item-link">প্রাকৃতিক মধু</a></li>
                    <li><a href="<?= base_url('/shop?offers_only=1') ?>" class="nav-item-link"><span class="nav-highlight-badge">স্পেশাল অফার</span></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer-overlay" id="mobileDrawerOverlay"></div>
    <div class="mobile-drawer" id="mobileDrawer">
        <div class="drawer-header">
            <div style="font-weight: 700; color: var(--primary); font-size: 16px;">মেনু (Menu)</div>
            <button class="drawer-close-btn" id="mobileMenuClose">&times;</button>
        </div>
        <ul class="drawer-links">
            <li class="drawer-link-item"><a href="<?= base_url('/') ?>"><span>হোম (Home)</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/shop') ?>"><span>সকল পণ্য (Shop All)</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/cart') ?>" style="color: #15803d; font-weight: 700;"><span>🛒 শপিং কার্ট (Cart)</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/category/mustard-oil') ?>"><span>সরিষার তেল</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/category/natural-honey') ?>"><span>প্রাকৃতিক মধু</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/category/pure-ghee') ?>"><span>খাঁটি গাওয়া ঘি</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/category/organic-spices') ?>"><span>খাঁটি মশলা</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/category/premium-dates') ?>"><span>মদিনার খেজুর</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item"><a href="<?= base_url('/shop?offers_only=1') ?>"><span style="color: #b45309; font-weight: 700;">স্পেশাল অফার ও ছাড়</span> <span>&rsaquo;</span></a></li>
            <li class="drawer-link-item" style="border-top: 1px solid var(--border-color); margin-top: 8px; padding-top: 8px;">
                <a href="<?= base_url('/admin/login') ?>" style="color: var(--text-muted); font-size: 13px;"><span>এডমিন পোর্টাল (Admin)</span></a>
            </li>
        </ul>
        <div class="drawer-footer">
            <div style="margin-bottom: 4px;">অর্ডার ও সহায়তার জন্য কল করুন:</div>
            <div style="font-size: 14px; font-weight: 700; color: var(--primary);"><?= e($supportPhone) ?></div>
        </div>
    </div>

    <!-- Global Cart Add Toast Popup -->
    <div id="cartToast" class="cart-toast-wrap">
        <div class="cart-toast-header">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>কার্টে যোগ হয়েছে!</span>
        </div>
        <div class="cart-toast-body" id="cartToastMessage">
            পণ্যটি সফলভাবে আপনার শপিং কার্টে যুক্ত হয়েছে।
        </div>
        <div class="cart-toast-actions">
            <a href="<?= base_url('/cart') ?>" class="btn-toast-view-cart">কার্ট দেখুন</a>
            <button type="button" class="btn-toast-continue" onclick="dismissCartToast()">চালিয়ে যান</button>
        </div>
    </div>


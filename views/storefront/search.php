<?php
/**
 * Customer Storefront Search Results View
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require __DIR__ . '/partials/header.php';

$searchQuery = $filters['q'] ?? '';
$totalItems = $catalog['total'];
$products = $catalog['data'];
?>

<main class="container sf-search-layout">
    <nav class="sf-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>">হোম</a>
        <span class="bc-sep">/</span>
        <span class="bc-current">অনুসন্ধান ফলাফল</span>
    </nav>

    <!-- Search Query Summary Banner -->
    <div class="search-summary-card">
        <div>
            <h1 class="search-main-heading">
                <?php if ($searchQuery): ?>
                    অনুসন্ধান ফলাফল: "<span style="color: var(--primary);"><?= e($searchQuery) ?></span>"
                <?php else: ?>
                    খাঁটি খাদ্যপণ্য অনুসন্ধান করুন
                <?php endif; ?>
            </h1>
            <p style="font-size: 14px; color: var(--text-muted); margin-top: 4px;">
                মোট <strong><?= $totalItems ?></strong> টি মিল পাওয়া গেছে
            </p>
        </div>

        <!-- In-page Quick Search Refiner -->
        <form action="<?= base_url('/search') ?>" method="GET" class="search-refine-form">
            <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="অন্য কিছু খুঁজুন..." class="search-refine-input">
            <button type="submit" class="btn-refine-submit">অনুসন্ধান</button>
        </form>
    </div>

    <!-- Suggested Quick Search Chips -->
    <div class="suggested-searches-row">
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">জনপ্রিয় খোঁজ:</span>
        <a href="<?= base_url('/search?q=' . urlencode('সরিষার তেল')) ?>" class="search-chip">সরিষার তেল</a>
        <a href="<?= base_url('/search?q=' . urlencode('মধু')) ?>" class="search-chip">সুন্দরবনের মধু</a>
        <a href="<?= base_url('/search?q=' . urlencode('ঘি')) ?>" class="search-chip">খাঁটি গাওয়া ঘি</a>
        <a href="<?= base_url('/search?q=' . urlencode('নারকেল তেল')) ?>" class="search-chip">নারকেল তেল</a>
        <a href="<?= base_url('/search?q=' . urlencode('খেজুর')) ?>" class="search-chip">মদিনার খেজুর</a>
        <a href="<?= base_url('/search?q=' . urlencode('হলুদ গুঁড়া')) ?>" class="search-chip">খাঁটি মশলা</a>
    </div>

    <!-- Results Grid -->
    <?php if (!empty($products)): ?>
        <div class="search-products-grid">
            <?php foreach ($products as $p): ?>
                <?php require __DIR__ . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="search-no-results-card">
            <div style="font-size: 44px; margin-bottom: 12px;">🍃</div>
            <h2>দুঃখিত, কোনো পণ্য পাওয়া যায়নি</h2>
            <p>আপনার অনুসন্ধান <strong>"<?= e($searchQuery) ?>"</strong> এর সাথে সম্পর্কিত কোনো পণ্য খুঁজে পাওয়া যায়নি।</p>
            <div style="margin-top: 16px;">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">অনুগ্রহ করে বানান যাচাই করুন অথবা নিচের জনপ্রিয় ক্যাটাগরিগুলো থেকে বেছে নিন:</p>
                <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">
                    <a href="<?= base_url('/category/mustard-oil') ?>" class="btn-hero-secondary" style="padding: 8px 14px; font-size: 13px;">সরিষার তেল</a>
                    <a href="<?= base_url('/category/natural-honey') ?>" class="btn-hero-secondary" style="padding: 8px 14px; font-size: 13px;">প্রাকৃতিক মধু</a>
                    <a href="<?= base_url('/category/pure-ghee') ?>" class="btn-hero-secondary" style="padding: 8px 14px; font-size: 13px;">খাঁটি ঘি</a>
                    <a href="<?= base_url('/shop') ?>" class="btn-hero-primary" style="padding: 8px 14px; font-size: 13px;">সকল পণ্য দেখুন</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<style>
    .sf-search-layout { padding: 20px 16px 48px; }
    .search-summary-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 24px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .search-main-heading { font-size: 22px; font-weight: 800; color: var(--text-main); }
    .search-refine-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .search-refine-input {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 8px 12px;
        font-size: 13px;
        width: 220px;
        outline: none;
    }
    .search-refine-input:focus { border-color: var(--primary); }
    .btn-refine-submit {
        background: var(--primary);
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .suggested-searches-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .search-chip {
        background: white;
        border: 1px solid var(--border-color);
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 12px;
        color: #334155;
        transition: all 0.15s;
    }
    .search-chip:hover {
        background: var(--primary-light);
        border-color: var(--primary);
        color: var(--primary);
    }

    .search-products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1024px) { .search-products-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .search-products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }
    @media (max-width: 400px) { .search-products-grid { grid-template-columns: 1fr; } }

    .search-no-results-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 48px 24px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }
    .search-no-results-card h2 { font-size: 20px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
    .search-no-results-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
</style>

<?php require __DIR__ . '/partials/footer.php'; ?>

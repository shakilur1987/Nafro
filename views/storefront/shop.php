<?php
/**
 * Customer Storefront Shop / Catalog Browsing View
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require __DIR__ . '/partials/header.php';

$selectedCategory = $filters['category'] ?? '';
$selectedBrand = $filters['brand'] ?? '';
$selectedSort = $filters['sort'] ?? 'default';
$minPrice = $filters['min_price'] ?? '';
$maxPrice = $filters['max_price'] ?? '';
$inStockOnly = !empty($filters['in_stock']);
$searchQuery = $filters['q'] ?? '';

$currentPage = $catalog['page'];
$lastPage = $catalog['last_page'];
$totalItems = $catalog['total'];
$products = $catalog['data'];
?>

<main class="container sf-shop-layout">
    <!-- Breadcrumb Bar -->
    <nav class="sf-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>">হোম</a>
        <span class="bc-sep">/</span>
        <span class="bc-current">সকল পণ্য ক্যাটালগ</span>
    </nav>

    <!-- Shop Header -->
    <div class="shop-header-banner">
        <div>
            <h1 class="shop-heading">সকল খাঁটি খাদ্যপণ্য</h1>
            <p class="shop-subheading">প্রাকৃতিক উপায়ে প্রক্রিয়াজাত শতভাগ খাঁটি ও পুষ্টিকর বাংলাদেশি খাবার</p>
        </div>
        <div class="shop-total-count">
            মোট পণ্য: <strong><?= $totalItems ?></strong> টি
        </div>
    </div>

    <!-- Active Filter Tags (if any) -->
    <?php if ($selectedCategory || $selectedBrand || $minPrice || $maxPrice || $inStockOnly || $searchQuery): ?>
        <div class="active-filter-chips">
            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">সক্রিয় ফিল্টার:</span>
            <?php if ($searchQuery): ?>
                <span class="filter-chip">খোঁজা: "<?= e($searchQuery) ?>" <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['q' => null]))) ?>">&times;</a></span>
            <?php endif; ?>
            <?php if ($selectedCategory): ?>
                <span class="filter-chip">ক্যাটাগরি: <?= e($selectedCategory) ?> <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['category' => null]))) ?>">&times;</a></span>
            <?php endif; ?>
            <?php if ($selectedBrand): ?>
                <span class="filter-chip">ব্র্যান্ড: <?= e($selectedBrand) ?> <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['brand' => null]))) ?>">&times;</a></span>
            <?php endif; ?>
            <?php if ($inStockOnly): ?>
                <span class="filter-chip">ইন-স্টক <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['in_stock' => null]))) ?>">&times;</a></span>
            <?php endif; ?>
            <?php if ($minPrice || $maxPrice): ?>
                <span class="filter-chip">মূল্য: ৳<?= e($minPrice ?: '০') ?> - ৳<?= e($maxPrice ?: '∞') ?> <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['min_price' => null, 'max_price' => null]))) ?>">&times;</a></span>
            <?php endif; ?>
            <a href="<?= base_url('/shop') ?>" class="clear-all-link">সব মুছুন</a>
        </div>
    <?php endif; ?>

    <!-- Two-Column Layout: Sidebar Filters + Main Product Grid -->
    <div class="shop-body-grid">
        <!-- Sidebar Filter Form -->
        <aside class="shop-sidebar-filter">
            <form action="<?= base_url('/shop') ?>" method="GET" id="catalogFilterForm">
                <!-- Mobile Filter Header -->
                <div class="sidebar-header">
                    <h3>ফিল্টার (Filter)</h3>
                    <button type="submit" class="btn-apply-filter">প্রয়োগ করুন</button>
                </div>

                <!-- Hidden preservation of sort & search -->
                <?php if ($selectedSort): ?><input type="hidden" name="sort" value="<?= e($selectedSort) ?>"><?php endif; ?>
                <?php if ($searchQuery): ?><input type="hidden" name="q" value="<?= e($searchQuery) ?>"><?php endif; ?>

                <!-- Category Filter -->
                <div class="filter-block">
                    <h4 class="filter-title">ক্যাটাগরি নির্বাচন</h4>
                    <div class="filter-options-list">
                        <label class="filter-radio-item">
                            <input type="radio" name="category" value="" <?= empty($selectedCategory) ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span>সকল ক্যাটাগরি</span>
                        </label>
                        <?php foreach ($categories as $cat): ?>
                            <label class="filter-radio-item">
                                <input type="radio" name="category" value="<?= e($cat['slug']) ?>" <?= $selectedCategory === $cat['slug'] ? 'checked' : '' ?> onchange="this.form.submit()">
                                <span><?= e($cat['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Brand Filter -->
                <?php if (!empty($brands)): ?>
                    <div class="filter-block">
                        <h4 class="filter-title">ব্র্যান্ড / প্রস্তুতকারক</h4>
                        <div class="filter-options-list">
                            <label class="filter-radio-item">
                                <input type="radio" name="brand" value="" <?= empty($selectedBrand) ? 'checked' : '' ?> onchange="this.form.submit()">
                                <span>সকল ব্র্যান্ড</span>
                            </label>
                            <?php foreach ($brands as $b): ?>
                                <label class="filter-radio-item">
                                    <input type="radio" name="brand" value="<?= e($b['slug']) ?>" <?= $selectedBrand === $b['slug'] ? 'checked' : '' ?> onchange="this.form.submit()">
                                    <span><?= e($b['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Price Range Filter -->
                <div class="filter-block">
                    <h4 class="filter-title">মূল্য সীমা (টাকা)</h4>
                    <div class="price-input-row">
                        <input type="number" name="min_price" placeholder="সর্বনিম্ন" value="<?= e($minPrice) ?>" class="filter-num-input">
                        <span class="price-dash">-</span>
                        <input type="number" name="max_price" placeholder="সর্বোচ্চ" value="<?= e($maxPrice) ?>" class="filter-num-input">
                    </div>
                    <button type="submit" class="btn-price-filter-submit">মূল্য ফিল্টার করুন</button>
                </div>

                <!-- Stock Availability -->
                <div class="filter-block">
                    <h4 class="filter-title">স্টক প্রাপ্যতা</h4>
                    <label class="filter-check-item">
                        <input type="checkbox" name="in_stock" value="1" <?= $inStockOnly ? 'checked' : '' ?> onchange="this.form.submit()">
                        <span>শুধুমাত্র ইন-স্টক পণ্য</span>
                    </label>
                </div>

                <!-- Reset Link -->
                <div style="margin-top: 16px;">
                    <a href="<?= base_url('/shop') ?>" class="btn-reset-filters">সকল ফিল্টার রিসেট</a>
                </div>
            </form>
        </aside>

        <!-- Main Product Area -->
        <section class="shop-main-content">
            <!-- Sort and View Toolbar -->
            <div class="shop-toolbar">
                <div class="toolbar-results-text">
                    মোট <strong><?= $totalItems ?></strong> টি পণ্যের মধ্যে <?= count($products) ?> টি প্রদর্শিত
                </div>

                <div class="toolbar-sort-wrap">
                    <label for="sortSelector" class="sort-label">সাজান:</label>
                    <select id="sortSelector" class="sort-select" onchange="window.location.href = this.value;">
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'default']))) ?>" <?= $selectedSort === 'default' ? 'selected' : '' ?>>ডিফল্ট (ফিচার্ড প্রথম)</option>
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'best_selling']))) ?>" <?= $selectedSort === 'best_selling' ? 'selected' : '' ?>>জনপ্রিয় ও সর্বাধিক বিক্রিত</option>
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'price_low']))) ?>" <?= $selectedSort === 'price_low' ? 'selected' : '' ?>>মূল্য: কম থেকে বেশি</option>
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'price_high']))) ?>" <?= $selectedSort === 'price_high' ? 'selected' : '' ?>>মূল্য: বেশি থেকে কম</option>
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'newest']))) ?>" <?= $selectedSort === 'newest' ? 'selected' : '' ?>>নতুন সংগৃহীত পণ্য</option>
                        <option value="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['sort' => 'name_asc']))) ?>" <?= $selectedSort === 'name_asc' ? 'selected' : '' ?>>নাম (A-Z)</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (!empty($products)): ?>
                <div class="shop-products-grid">
                    <?php foreach ($products as $p): ?>
                        <?php require __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination Bar -->
                <?php if ($lastPage > 1): ?>
                    <nav class="sf-pagination" aria-label="Catalog pagination">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['page' => $currentPage - 1]))) ?>" class="page-link page-prev">&laquo; আগের পাতা</a>
                        <?php endif; ?>

                        <div class="page-numbers-wrap">
                            <?php for ($i = 1; $i <= $lastPage; $i++): ?>
                                <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['page' => $i]))) ?>" class="page-link <?= $i === $currentPage ? 'page-active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>

                        <?php if ($currentPage < $lastPage): ?>
                            <a href="<?= base_url('/shop?' . http_build_query(array_merge($filters, ['page' => $currentPage + 1]))) ?>" class="page-link page-next">পরের পাতা &raquo;</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="shop-empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>কোনো পণ্য পাওয়া যায়নি</h3>
                    <p>আপনার ফিল্টার বা অনুসন্ধানের সাথে মিল রেখে কোনো খাঁটি খাদ্যপণ্য পাওয়া যায়নি। ফিল্টার রিসেট করে পুনরায় চেষ্টা করুন।</p>
                    <a href="<?= base_url('/shop') ?>" class="btn-hero-primary" style="margin-top: 16px;">সকল পণ্য দেখুন</a>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<style>
    .sf-shop-layout { padding: 20px 16px 48px; }
    
    .sf-breadcrumb {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 16px;
    }
    .sf-breadcrumb a:hover { color: var(--primary); }
    .bc-sep { margin: 0 8px; color: #94a3b8; }
    .bc-current { color: var(--text-main); font-weight: 600; }

    .shop-header-banner {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 24px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }
    @media (max-width: 640px) {
        .shop-header-banner { flex-direction: column; align-items: flex-start; padding: 18px; }
    }
    .shop-heading {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 4px;
    }
    .shop-subheading { font-size: 14px; color: var(--text-muted); }
    .shop-total-count {
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        color: #166534;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 13px;
        white-space: nowrap;
    }

    /* Active Filter Chips */
    .active-filter-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 10px 14px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
    }
    .filter-chip {
        background: #f1f5f9;
        color: var(--text-main);
        font-size: 12px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .filter-chip a {
        color: #ef4444;
        font-weight: 800;
        font-size: 14px;
    }
    .clear-all-link {
        font-size: 12px;
        color: var(--primary);
        font-weight: 700;
        margin-left: 8px;
    }

    /* Shop Two Column Layout */
    .shop-body-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .shop-body-grid { grid-template-columns: 1fr; }
    }

    /* Sidebar Filters */
    .shop-sidebar-filter {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 20px;
    }
    .sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }
    .sidebar-header h3 { font-size: 16px; font-weight: 800; color: var(--text-main); }
    .btn-apply-filter {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .filter-block {
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }
    .filter-block:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .filter-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 10px;
    }
    .filter-options-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 220px;
        overflow-y: auto;
    }
    .filter-radio-item, .filter-check-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #334155;
        cursor: pointer;
    }
    .filter-radio-item input, .filter-check-item input {
        accent-color: var(--primary);
        cursor: pointer;
    }
    .price-input-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .filter-num-input {
        width: 100%;
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 6px 8px;
        font-size: 12px;
        color: var(--text-main);
        outline: none;
    }
    .filter-num-input:focus { border-color: var(--primary); }
    .price-dash { color: var(--text-muted); font-size: 12px; }
    .btn-price-filter-submit {
        width: 100%;
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 6px;
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-price-filter-submit:hover { background: #e2e8f0; }

    .btn-reset-filters {
        display: block;
        text-align: center;
        font-size: 12px;
        color: var(--text-muted);
        text-decoration: underline;
    }
    .btn-reset-filters:hover { color: var(--danger); }

    /* Main Content Toolbar */
    .shop-toolbar {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 12px 18px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }
    @media (max-width: 640px) {
        .shop-toolbar { flex-direction: column; align-items: stretch; gap: 10px; }
    }
    .toolbar-results-text { font-size: 13px; color: var(--text-muted); }
    .toolbar-sort-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sort-label { font-size: 13px; color: var(--text-muted); white-space: nowrap; }
    .sort-select {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 6px 12px;
        font-size: 13px;
        color: var(--text-main);
        outline: none;
        cursor: pointer;
    }
    .sort-select:focus { border-color: var(--primary); }

    /* Product Grid inside Shop */
    .shop-products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    @media (max-width: 1100px) { .shop-products-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 500px) { .shop-products-grid { grid-template-columns: 1fr; } }

    /* Pagination */
    .sf-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 36px;
        flex-wrap: wrap;
    }
    .page-numbers-wrap { display: flex; gap: 4px; }
    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        transition: all 0.15s;
    }
    .page-link:hover {
        background: var(--primary-light);
        border-color: var(--primary);
        color: var(--primary);
    }
    .page-link.page-active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    /* Empty State */
    .shop-empty-state {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 56px 20px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }
    .empty-icon { font-size: 40px; margin-bottom: 12px; }
    .shop-empty-state h3 { font-size: 18px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
    .shop-empty-state p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
</style>

<?php require __DIR__ . '/partials/footer.php'; ?>

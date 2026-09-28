<?php
/**
 * Customer Storefront Category View
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require dirname(__DIR__) . '/storefront/partials/header.php';
?>

<main class="container sf-category-layout">
    <nav class="sf-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>">হোম</a>
        <span class="bc-sep">/</span>
        <a href="<?= base_url('/shop') ?>">সকল ক্যাটাগরি</a>
        <span class="bc-sep">/</span>
        <span class="bc-current"><?= e($category['name']) ?></span>
    </nav>

    <!-- Category Hero Banner with Rich Server-Rendered Text for Crawlers & Customers -->
    <header class="category-header-banner">
        <div class="cat-banner-content">
            <span class="cat-pill-tag">খাঁটি খাদ্য ক্যাটাগরি</span>
            <h1 class="cat-main-title"><?= e($category['name']) ?></h1>
            <?php if (!empty($category['description'])): ?>
                <p class="cat-description-text"><?= nl2br(e($category['description'])) ?></p>
            <?php else: ?>
                <p class="cat-description-text">
                    শুদ্ধ বাজার থেকে সংগ্রহ করুন ১০০% নির্ভেজাল ও স্বাস্থ্যসম্মত <?= e($category['name']) ?>। কোনো প্রকার কৃত্রিম রঙ, কেমিক্যাল বা প্রিজারভেটিভ ছাড়া সরাসরি খামার ও ঐতিহ্যবাহী প্রক্রিয়ায় প্রস্তুতকৃত।
                </p>
            <?php endif; ?>
        </div>
        <div class="cat-badge-info">
            <span>ক্যাশ অন ডেলিভারি</span> &bull;
            <span>২৪-৪৮ ঘণ্টায় হোম ডেলিভারি</span>
        </div>
    </header>

    <!-- Products in this Category -->
    <section class="category-products-section">
        <div class="section-header-row">
            <div>
                <h2 class="section-title">এই ক্যাটাগরির পণ্যসমূহ</h2>
                <p class="section-subtitle">মোট <?= count($products) ?> টি পণ্য তালিকাভুক্ত রয়েছে</p>
            </div>
            <a href="<?= base_url('/shop') ?>" class="section-link-more">সব পণ্য দেখুন &rarr;</a>
        </div>

        <?php if (!empty($products)): ?>
            <div class="category-items-grid">
                <?php foreach ($products as $p): ?>
                    <?php require dirname(__DIR__) . '/storefront/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-category-card">
                <div style="font-size: 36px; margin-bottom: 8px;">🍃</div>
                <h3>এই ক্যাটাগরিতে বর্তমানে কোনো পণ্য নেই</h3>
                <p>নতুন ফ্রেশ ব্যাচের উৎপাদন প্রক্রিয়া চলছে। খুব শীঘ্রই পণ্য যুক্ত করা হবে।</p>
                <a href="<?= base_url('/shop') ?>" class="btn-hero-primary" style="margin-top: 14px;">অন্যান্য পণ্য ঘুরে দেখুন</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<style>
    .sf-category-layout { padding: 20px 16px 48px; }
    .category-header-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 32px 28px;
        margin-bottom: 32px;
    }
    @media (max-width: 640px) { .category-header-banner { padding: 20px; } }
    .cat-pill-tag {
        font-size: 11px;
        font-weight: 800;
        color: #166534;
        background: #dcfce7;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .cat-main-title {
        font-size: 26px;
        font-weight: 900;
        color: var(--text-main);
        margin-bottom: 8px;
    }
    @media (max-width: 640px) { .cat-main-title { font-size: 20px; } }
    .cat-description-text {
        font-size: 14px;
        color: #475569;
        line-height: 1.7;
        max-width: 800px;
    }
    .cat-badge-info {
        margin-top: 16px;
        font-size: 12px;
        font-weight: 600;
        color: #166534;
    }

    .category-items-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1024px) { .category-items-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .category-items-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }
    @media (max-width: 400px) { .category-items-grid { grid-template-columns: 1fr; } }

    .empty-category-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 48px 20px;
        text-align: center;
        max-width: 500px;
        margin: 0 auto;
    }
</style>

<?php require dirname(__DIR__) . '/storefront/partials/footer.php'; ?>

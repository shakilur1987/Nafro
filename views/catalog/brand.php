<?php
/**
 * Customer Storefront Brand View
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require dirname(__DIR__) . '/storefront/partials/header.php';
?>

<main class="container sf-brand-layout">
    <nav class="sf-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>">হোম</a>
        <span class="bc-sep">/</span>
        <a href="<?= base_url('/shop') ?>">সকল ব্র্যান্ড</a>
        <span class="bc-sep">/</span>
        <span class="bc-current"><?= e($brand['name']) ?></span>
    </nav>

    <!-- Brand Header -->
    <header class="brand-hero-card">
        <div class="brand-visual-wrap">
            <?php if (!empty($brand['logo'])): ?>
                <img src="<?= upload_url($brand['logo']) ?>" alt="<?= e($brand['name']) ?>">
            <?php else: ?>
                <span class="brand-initial-letter"><?= mb_substr($brand['name'], 0, 1, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>
        <div class="brand-details-wrap">
            <span class="brand-badge-pill">অরিজিনাল উৎপাদক ব্র্যান্ড</span>
            <h1 class="brand-name-title"><?= e($brand['name']) ?></h1>
            <?php if (!empty($brand['description'])): ?>
                <p class="brand-description-body"><?= nl2br(e($brand['description'])) ?></p>
            <?php else: ?>
                <p class="brand-description-body">
                    <?= e($brand['name']) ?> এর উৎপাদিত ১০০% বিশুদ্ধ ও মানসম্মত খাদ্যপণ্য। সরাসরি নিজস্ব তত্ত্বাবধানে প্রক্রিয়াজাত।
                </p>
            <?php endif; ?>
        </div>
    </header>

    <!-- Products for this Brand -->
    <section class="brand-products-section">
        <div class="section-header-row">
            <div>
                <h2 class="section-title"><?= e($brand['name']) ?> এর পণ্য তালিকা</h2>
                <p class="section-subtitle">মোট <?= count($products) ?> টি পণ্য পাওয়া গেছে</p>
            </div>
            <a href="<?= base_url('/shop') ?>" class="section-link-more">সব পণ্য দেখুন &rarr;</a>
        </div>

        <?php if (!empty($products)): ?>
            <div class="brand-items-grid">
                <?php foreach ($products as $p): ?>
                    <?php require dirname(__DIR__) . '/storefront/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-brand-card">
                <h3>এই ব্র্যান্ডের কোনো পণ্য পাওয়া যায়নি</h3>
                <p>শীঘ্রই নতুন স্টক তালিকাভুক্ত হবে।</p>
                <a href="<?= base_url('/shop') ?>" class="btn-hero-primary" style="margin-top: 14px;">অন্যান্য পণ্য ঘুরে দেখুন</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<style>
    .sf-brand-layout { padding: 20px 16px 48px; }
    .brand-hero-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 32px 28px;
        margin-bottom: 32px;
        display: flex;
        gap: 24px;
        align-items: center;
    }
    @media (max-width: 640px) { .brand-hero-card { flex-direction: column; align-items: flex-start; } }

    .brand-visual-wrap {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }
    .brand-visual-wrap img { width: 100%; height: 100%; object-fit: contain; }
    .brand-initial-letter { font-size: 32px; font-weight: 800; color: #166534; }

    .brand-badge-pill {
        font-size: 11px;
        font-weight: 800;
        color: #166534;
        background: #dcfce7;
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 6px;
    }
    .brand-name-title { font-size: 24px; font-weight: 900; color: var(--text-main); margin-bottom: 6px; }
    .brand-description-body { font-size: 14px; color: #475569; line-height: 1.6; max-width: 750px; }

    .brand-items-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1024px) { .brand-items-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .brand-items-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }
    @media (max-width: 400px) { .brand-items-grid { grid-template-columns: 1fr; } }

    .empty-brand-card {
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

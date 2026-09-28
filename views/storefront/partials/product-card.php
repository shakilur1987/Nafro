<?php
/**
 * Reusable Mobile-First Product Card Partial
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
$thumb = !empty($p['thumbnail_path']) 
    ? upload_url($p['thumbnail_path']) 
    : (!empty($p['image_path']) ? upload_url($p['image_path']) : asset('images/product-placeholder.png'));

$hasDiscount = !empty($p['discount_price']) && (float)$p['discount_price'] > 0 && (float)$p['discount_price'] < (float)$p['regular_price'];
$currentPrice = $hasDiscount ? (float)$p['discount_price'] : (float)$p['regular_price'];
$regularPrice = (float)$p['regular_price'];
$discountPercent = $hasDiscount && $regularPrice > 0 ? round((($regularPrice - $currentPrice) / $regularPrice) * 100) : 0;
$inStock = ($p['stock_status'] ?? 'in_stock') === 'in_stock' && (int)($p['stock_quantity'] ?? 1) > 0;
$productUrl = base_url('/product/' . urlencode($p['slug']));
?>
<div class="sf-product-card">
    <!-- Image & Badges Wrap -->
    <a href="<?= e($productUrl) ?>" class="card-media-wrap">
        <img src="<?= e($thumb) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="280" height="240">

        <!-- Top Badges -->
        <div class="card-badges-container">
            <?php if ($hasDiscount && $discountPercent > 0): ?>
                <span class="sf-badge badge-discount"><?= $discountPercent ?>% ছাড়</span>
            <?php endif; ?>
            <?php if (!empty($p['is_best_seller'])): ?>
                <span class="sf-badge badge-bestseller">সেরা বিক্রিত</span>
            <?php elseif (!empty($p['is_featured'])): ?>
                <span class="sf-badge badge-featured">স্পেশাল</span>
            <?php endif; ?>
        </div>

        <?php if (!$inStock): ?>
            <div class="card-out-of-stock-overlay">
                <span>স্টক শেষ</span>
            </div>
        <?php endif; ?>
    </a>

    <!-- Card Content -->
    <div class="card-content-wrap">
        <!-- Category & Brand -->
        <div class="card-meta-line">
            <?php if (!empty($p['brand_name'])): ?>
                <span class="card-brand-name"><?= e($p['brand_name']) ?></span>
            <?php elseif (!empty($p['category_name'])): ?>
                <span class="card-category-name"><?= e($p['category_name']) ?></span>
            <?php endif; ?>

            <?php if (!empty($p['weight'])): ?>
                <span class="card-weight-pill"><?= e($p['weight']) ?> <?= e($p['unit'] ?? '') ?></span>
            <?php endif; ?>
        </div>

        <!-- Product Title -->
        <h3 class="card-product-title">
            <a href="<?= e($productUrl) ?>"><?= e($p['name']) ?></a>
        </h3>

        <!-- Pricing Row -->
        <div class="card-price-container">
            <div class="price-figures">
                <span class="price-current">৳<?= number_format($currentPrice, 0) ?></span>
                <?php if ($hasDiscount): ?>
                    <span class="price-original">৳<?= number_format($regularPrice, 0) ?></span>
                <?php endif; ?>
            </div>

            <?php if ($inStock): ?>
                <span class="stock-status-dot in-stock" title="ইন স্টক"></span>
            <?php else: ?>
                <span class="stock-status-dot out-stock" title="স্টক শেষ"></span>
            <?php endif; ?>
        </div>

        <!-- Card Button / Actions -->
        <div class="card-action-bar">
            <?php if ($inStock): ?>
                <button 
                    type="button" 
                    class="btn-card-quick-order" 
                    onclick="event.preventDefault(); openQuickOrderModal({id: <?= (int)$p['id'] ?>, name: '<?= e(addslashes($p['name'])) ?>', price: <?= $currentPrice ?>, thumb: '<?= e(addslashes($thumb)) ?>', variantTitle: '<?= !empty($p['weight']) ? e(addslashes($p['weight'] . ' ' . ($p['unit'] ?? ''))) : '' ?>'})"
                    title="দ্রুত অর্ডার করুন"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                    <span>অর্ডার করুন</span>
                </button>
            <?php endif; ?>

            <a href="<?= e($productUrl) ?>" class="btn-card-action">
                <span>বিস্তারিত</span>
            </a>
        </div>
    </div>
</div>

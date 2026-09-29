<?php
/**
 * Customer Storefront Single Product Page
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require dirname(__DIR__) . '/storefront/partials/header.php';

$hasDiscount = !empty($product['discount_price']) && (float)$product['discount_price'] > 0 && (float)$product['discount_price'] < (float)$product['regular_price'];
$currentPrice = $hasDiscount ? (float)$product['discount_price'] : (float)$product['regular_price'];
$regularPrice = (float)$product['regular_price'];
$discountPercent = $hasDiscount && $regularPrice > 0 ? round((($regularPrice - $currentPrice) / $regularPrice) * 100) : 0;
$inStock = ($product['stock_status'] ?? 'in_stock') === 'in_stock' && (int)($product['stock_quantity'] ?? 1) > 0;
$supportPhone = SeoService::getSetting('support_phone', '01700000000');
$whatsappNumber = SeoService::getSetting('whatsapp_number', '8801700000000');
$mainImage = !empty($product['thumbnail']['image_path']) 
    ? upload_url($product['thumbnail']['image_path']) 
    : (!empty($product['images'][0]['image_path']) ? upload_url($product['images'][0]['image_path']) : asset('images/product-placeholder.png'));
?>

<main class="container sf-product-layout">
    <!-- Breadcrumbs with Microdata and Visual Path -->
    <nav class="sf-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>">হোম</a>
        <span class="bc-sep">/</span>
        <?php if (!empty($product['category_name'])): ?>
            <a href="<?= base_url('/category/' . urlencode($product['category_slug'] ?? '')) ?>"><?= e($product['category_name']) ?></a>
            <span class="bc-sep">/</span>
        <?php endif; ?>
        <span class="bc-current"><?= e($product['name']) ?></span>
    </nav>

    <!-- Main Product Detail Card -->
    <article class="product-detail-card">
        <div class="product-detail-grid">
            <!-- Left Column: Interactive Image Gallery -->
            <div class="product-gallery-section">
                <div class="gallery-main-frame">
                    <img id="mainProductImage" src="<?= e($mainImage) ?>" alt="<?= e($product['name']) ?>" loading="eager" width="600" height="550">
                    <?php if ($hasDiscount && $discountPercent > 0): ?>
                        <span class="gallery-discount-badge" id="productDiscountBadge"><?= $discountPercent ?>% ছাড়</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['images']) && count($product['images']) > 1): ?>
                    <div class="gallery-thumbnails-strip">
                        <?php foreach ($product['images'] as $idx => $img): ?>
                            <?php $imgUrl = upload_url($img['image_path']); ?>
                            <button type="button" class="gallery-thumb-btn <?= $idx === 0 ? 'active' : '' ?>" onclick="switchProductGalleryImage('<?= e($imgUrl) ?>', this)">
                                <img src="<?= e($imgUrl) ?>" alt="<?= e($img['alt_text'] ?? $product['name']) ?>" width="64" height="64" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Purity Badges Strip below Image -->
                <div class="gallery-purity-badges">
                    <div class="purity-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span>১০০% খাঁটি পণ্য</span>
                    </div>
                    <div class="purity-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 6v6l4 2"></path>
                        </svg>
                        <span>তাজা ঘানিভাঙ্গা</span>
                    </div>
                    <div class="purity-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>কোনো কেমিক্যাল নেই</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Product Info, Variants & Order Actions -->
            <div class="product-info-section">
                <!-- Title & Meta -->
                <h1 class="product-title-text"><?= e($product['name']) ?></h1>

                <div class="product-meta-row">
                    <span>SKU: <strong id="productSkuText" class="font-mono"><?= e($product['sku']) ?></strong></span>
                    <?php if (!empty($product['brand_name'])): ?>
                        <span>&bull; ব্র্যান্ড: <a href="<?= base_url('/brand/' . urlencode($product['brand_slug'] ?? slugify($product['brand_name']))) ?>" style="color: var(--primary); font-weight: 600;"><?= e($product['brand_name']) ?></a></span>
                    <?php endif; ?>
                    <?php if (!empty($product['category_name'])): ?>
                        <span>&bull; ক্যাটাগরি: <a href="<?= base_url('/category/' . urlencode($product['category_slug'] ?? slugify($product['category_name']))) ?>" style="color: var(--primary); font-weight: 600;"><?= e($product['category_name']) ?></a></span>
                    <?php endif; ?>
                </div>

                <!-- Price Box -->
                <div class="product-pricing-box">
                    <div class="price-display-group">
                        <span class="price-main" id="productPriceMain">৳<?= number_format($currentPrice, 0) ?></span>
                        <span class="price-del <?= !$hasDiscount ? 'hidden' : '' ?>" id="productPriceDel">৳<?= number_format($regularPrice, 0) ?></span>
                    </div>

                    <div id="productStockBadge">
                        <?php if ($inStock): ?>
                            <span class="stock-pill stock-in">ইন-স্টক (<?= (int)$product['stock_quantity'] ?> <?= e($product['unit'] ?? '') ?> মজুদ আছে)</span>
                        <?php else: ?>
                            <span class="stock-pill stock-out">স্টক সাময়িক শেষ</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Short Summary -->
                <?php if (!empty($product['short_description'])): ?>
                    <div class="product-short-summary">
                        <?= nl2br(e($product['short_description'])) ?>
                    </div>
                <?php endif; ?>

                <!-- Packaging Variation / Size Selector -->
                <?php if (!empty($product['variants']) && is_array($product['variants'])): ?>
                    <div class="product-variants-selector-box">
                        <label class="variant-label-title">সাইজ বা প্যাকেজিং নির্বাচন করুন:</label>
                        <div class="variant-pill-buttons">
                            <!-- Master Item Option -->
                            <button 
                                type="button" 
                                class="variant-btn active" 
                                onclick="selectProductVariant(this, '<?= e($product['sku']) ?>', <?= $currentPrice ?>, <?= $hasDiscount ? $regularPrice : 'null' ?>, <?= (int)$product['stock_quantity'] ?>, null, '<?= !empty($product['weight']) ? e($product['weight']) . ' ' . e($product['unit']) : 'স্ট্যান্ডার্ড প্যাক' ?>')"
                            >
                                <span class="v-title"><?= !empty($product['weight']) ? e($product['weight']) . ' ' . e($product['unit']) : 'স্ট্যান্ডার্ড প্যাক' ?></span>
                                <span class="v-price">৳<?= number_format($currentPrice, 0) ?></span>
                            </button>

                            <?php foreach ($product['variants'] as $v): ?>
                                <?php 
                                $vPrice = !empty($v['discount_price']) && (float)$v['discount_price'] > 0 ? (float)$v['discount_price'] : (float)$v['price'];
                                $vRegular = !empty($v['discount_price']) && (float)$v['discount_price'] > 0 ? (float)$v['price'] : null;
                                $vStock = (int)($v['stock_quantity'] ?? 0);
                                ?>
                                <button 
                                    type="button" 
                                    class="variant-btn" 
                                    onclick="selectProductVariant(this, '<?= e($v['sku'] ?? $product['sku']) ?>', <?= $vPrice ?>, <?= $vRegular !== null ? $vRegular : 'null' ?>, <?= $vStock ?>, <?= (int)$v['id'] ?>, '<?= e($v['title']) ?>')"
                                >
                                    <span class="v-title"><?= e($v['title']) ?></span>
                                    <span class="v-price">৳<?= number_format($vPrice, 0) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Quantity Selector Stepper -->
                <div class="product-qty-row">
                    <span class="qty-label-text">পরিমাণ (Quantity):</span>
                    <div class="product-stepper-box">
                        <button type="button" class="stepper-btn" onclick="adjustProductQty(-1)">-</button>
                        <input type="text" id="productQtyInput" value="1" readonly class="stepper-input">
                        <button type="button" class="stepper-btn" onclick="adjustProductQty(1)">+</button>
                    </div>
                </div>

                <!-- Order Action Buttons (Phase 6 Active) -->
                <div class="product-actions-group">
                    <button type="button" class="btn-order-now" id="productOrderNowBtn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                        <span>সরাসরি অর্ডার করুন (Quick Order)</span>
                    </button>

                    <button type="button" class="btn-add-cart-outline" id="productAddCartBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span>কার্টে যোগ করুন</span>
                    </button>
                </div>

                <!-- Instant Hotline & WhatsApp Ordering Options -->
                <div class="direct-contact-order-box">
                    <a href="tel:<?= e($supportPhone) ?>" class="direct-call-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span>ফোনে অর্ডার: <strong><?= e($supportPhone) ?></strong></span>
                    </a>

                    <a href="https://wa.me/<?= e($whatsappNumber) ?>?text=<?= urlencode('আসসালামু আলাইকুম, আমি শুদ্ধ বাজার থেকে ' . $product['name'] . ' অর্ডার করতে চাই।') ?>" target="_blank" rel="noopener" class="direct-wa-pill">
                        <span>💬 হোয়াটসঅ্যাপে অর্ডার</span>
                    </a>
                </div>

                <!-- Delivery & Return Information Details -->
                <div class="product-delivery-info-card">
                    <div class="del-row">
                        <div class="del-icon">🚚</div>
                        <div>
                            <strong>ক্যাশ অন ডেলিভারি:</strong>
                            <p>ঢাকা সিটিতে ২৪ ঘণ্টায় (৬০ টাকা) ও দেশের যেকোনো জেলায় ৪৮ ঘণ্টায় (১২০ টাকা)।</p>
                        </div>
                    </div>
                    <div class="del-row">
                        <div class="del-icon">🛡️</div>
                        <div>
                            <strong>১০০% খাঁটি ও সন্তুষ্টির নিশ্চয়তা:</strong>
                            <p>ডেলিভারিম্যানের সামনে পণ্য চেক করে মূল্য পরিশোধের সুযোগ। ভেজাল প্রমাণে মূল্য ফেরত।</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Full Product Details & Sourcing Description -->
    <?php if (!empty($product['full_description'])): ?>
        <section class="product-full-description-card">
            <h2 class="description-section-heading">পণ্যের বিস্তারিত বিবরণ ও পুষ্টিগুণ</h2>
            <div class="product-full-text">
                <?= nl2br(e($product['full_description'])) ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Related Products Showcase -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="related-products-section">
            <h2 class="related-section-title">একই ক্যাটাগরির আরও খাঁটি পণ্য</h2>
            <div class="related-products-grid">
                <?php foreach ($relatedProducts as $p): ?>
                    <?php require dirname(__DIR__) . '/storefront/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<style>
    .sf-product-layout { padding: 20px 16px 48px; }

    /* Product Card Grid */
    .product-detail-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 32px;
        box-shadow: var(--shadow-sm);
    }
    @media (max-width: 640px) { .product-detail-card { padding: 18px; } }

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 36px;
    }
    @media (max-width: 860px) {
        .product-detail-grid { grid-template-columns: 1fr; gap: 24px; }
    }

    /* Gallery */
    .gallery-main-frame {
        position: relative;
        width: 100%;
        height: 380px;
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 480px) { .gallery-main-frame { height: 280px; } }
    .gallery-main-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gallery-discount-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #dc2626;
        color: white;
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 4px;
    }
    .gallery-thumbnails-strip {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .gallery-thumb-btn {
        width: 64px;
        height: 64px;
        border-radius: var(--radius-sm);
        border: 2px solid var(--border-color);
        background: white;
        overflow: hidden;
        cursor: pointer;
        padding: 0;
        flex-shrink: 0;
        transition: border-color 0.15s;
    }
    .gallery-thumb-btn.active, .gallery-thumb-btn:hover { border-color: var(--primary); }
    .gallery-thumb-btn img { width: 100%; height: 100%; object-fit: cover; }

    .gallery-purity-badges {
        display: flex;
        justify-content: space-around;
        gap: 8px;
        margin-top: 16px;
        padding: 12px;
        background: var(--primary-light);
        border: 1px solid var(--primary-border);
        border-radius: var(--radius-sm);
    }
    .purity-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        color: #166534;
    }

    /* Product Info Section */
    .product-title-text {
        font-size: 24px;
        font-weight: 900;
        color: var(--text-main);
        line-height: 1.3;
        margin-bottom: 8px;
    }
    @media (max-width: 640px) { .product-title-text { font-size: 20px; } }

    .product-meta-row {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 16px;
    }

    .product-pricing-box {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .price-display-group { display: flex; align-items: baseline; gap: 10px; }
    .price-main {
        font-size: 28px;
        font-weight: 900;
        color: #166534;
    }
    .price-del {
        font-size: 16px;
        color: var(--text-muted);
        text-decoration: line-through;
    }
    .stock-pill {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .stock-in { background: #dcfce7; color: #166534; }
    .stock-out { background: #fee2e2; color: #991b1b; }

    .product-short-summary {
        font-size: 14px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border-color);
    }

    /* Variants */
    .product-variants-selector-box { margin-bottom: 20px; }
    .variant-label-title {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 8px;
    }
    .variant-pill-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .variant-btn {
        background: white;
        border: 1.5px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 8px 12px;
        text-align: left;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        flex-direction: column;
    }
    .variant-btn:hover { border-color: var(--primary); }
    .variant-btn.active {
        background: var(--primary-light);
        border-color: var(--primary);
    }
    .v-title { font-size: 13px; font-weight: 700; color: var(--text-main); }
    .v-price { font-size: 12px; color: var(--primary); font-weight: 800; margin-top: 2px; }

    /* Action Buttons */
    .product-actions-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }
    .btn-order-now {
        background: #15803d;
        color: white;
        border: none;
        border-radius: var(--radius-md);
        padding: 13px 20px;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.25);
        transition: background 0.15s;
    }
    .btn-order-now:hover { background: #166534; }
    .btn-add-cart-outline {
        background: white;
        color: #166534;
        border: 1.5px solid var(--primary);
        border-radius: var(--radius-md);
        padding: 11px 20px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.15s;
    }
    .btn-add-cart-outline:hover { background: var(--primary-light); }

    /* Direct Contact Buttons */
    .direct-contact-order-box {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 20px;
    }
    @media (max-width: 480px) { .direct-contact-order-box { grid-template-columns: 1fr; } }
    .direct-call-pill {
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        padding: 8px 10px;
        border-radius: var(--radius-sm);
        font-size: 12px;
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .direct-call-pill:hover { background: #e2e8f0; }
    .direct-wa-pill {
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 8px 10px;
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .direct-wa-pill:hover { background: #bbf7d0; }

    /* Delivery Info Card */
    .product-delivery-info-card {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 14px;
        font-size: 12px;
    }
    .del-row {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }
    .del-row:last-child { margin-bottom: 0; }
    .del-icon { font-size: 18px; }
    .del-row strong { color: var(--text-main); font-size: 13px; }
    .del-row p { color: var(--text-muted); line-height: 1.4; margin-top: 2px; }

    /* Full Description Card */
    .product-full-description-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 32px;
        margin-bottom: 32px;
    }
    .description-section-heading {
        font-size: 20px;
        font-weight: 800;
        color: var(--text-main);
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 2px solid var(--primary-border);
    }
    .product-full-text {
        font-size: 15px;
        color: #334155;
        line-height: 1.8;
    }

    /* Related Products Section */
    .related-products-section { margin-bottom: 32px; }
    .related-section-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 20px;
    }
    .related-products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1024px) { .related-products-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .related-products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }
    @media (max-width: 400px) { .related-products-grid { grid-template-columns: 1fr; } }
    /* Product Quantity Stepper */
    .product-qty-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }
    .qty-label-text {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-main);
    }
    .product-stepper-box {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        background: white;
        overflow: hidden;
    }
    .stepper-btn {
        width: 34px;
        height: 34px;
        background: #f8fafc;
        border: none;
        font-weight: 700;
        font-size: 16px;
        color: var(--text-main);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .stepper-btn:hover { background: #e2e8f0; }
    .stepper-input {
        width: 44px;
        height: 34px;
        border: none;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        outline: none;
    }
</style>

<!-- Product Page Interactive Scripts -->
<script>
    let activeProductState = {
        id: <?= (int)$product['id'] ?>,
        name: '<?= e(addslashes($product['name'])) ?>',
        thumb: '<?= !empty($galleryImages[0]['image_path']) ? upload_url($galleryImages[0]['image_path']) : asset('images/product-placeholder.png') ?>',
        variantId: null,
        variantTitle: '<?= !empty($product['weight']) ? e($product['weight']) . ' ' . e($product['unit']) : 'স্ট্যান্ডার্ড প্যাক' ?>',
        price: <?= $currentPrice ?>,
        quantity: 1,
        stock: <?= (int)$product['stock_quantity'] ?>
    };

    function switchProductGalleryImage(src, btn) {
        const mainImg = document.getElementById('mainProductImage');
        if (mainImg) {
            mainImg.src = src;
        }
        document.querySelectorAll('.gallery-thumb-btn').forEach(b => b.classList.remove('active'));
        if (btn) {
            btn.classList.add('active');
        }
    }

    function selectProductVariant(btn, sku, price, regularPrice, stock, variantId = null, variantTitle = '') {
        document.querySelectorAll('.variant-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        activeProductState.variantId = variantId;
        activeProductState.variantTitle = variantTitle;
        activeProductState.price = price;
        activeProductState.stock = stock;

        // Update SKU
        const skuElem = document.getElementById('productSkuText');
        if (skuElem) skuElem.innerText = sku;

        // Update Price
        const priceMain = document.getElementById('productPriceMain');
        if (priceMain) priceMain.innerText = '৳' + Math.round(price);

        const priceDel = document.getElementById('productPriceDel');
        if (priceDel) {
            if (regularPrice && regularPrice > price) {
                priceDel.innerText = '৳' + Math.round(regularPrice);
                priceDel.classList.remove('hidden');
            } else {
                priceDel.classList.add('hidden');
            }
        }

        // Update Stock
        const stockBadge = document.getElementById('productStockBadge');
        if (stockBadge) {
            if (stock > 0) {
                stockBadge.innerHTML = `<span class="stock-pill stock-in">ইন-স্টক (${stock} মজুদ আছে)</span>`;
            } else {
                stockBadge.innerHTML = `<span class="stock-pill stock-out">স্টক সাময়িক শেষ</span>`;
            }
        }
    }

    function adjustProductQty(delta) {
        let q = activeProductState.quantity + delta;
        if (q < 1) q = 1;
        if (activeProductState.stock > 0 && q > activeProductState.stock) {
            q = activeProductState.stock;
        }
        activeProductState.quantity = q;
        const input = document.getElementById('productQtyInput');
        if (input) input.value = q;
    }

    // Connect Quick Order & Add to Cart
    document.addEventListener('DOMContentLoaded', function() {
        const orderBtn = document.getElementById('productOrderNowBtn');
        const cartBtn = document.getElementById('productAddCartBtn');

        if (orderBtn) {
            orderBtn.addEventListener('click', function() {
                if (typeof openQuickOrderModal === 'function') {
                    openQuickOrderModal({
                        id: activeProductState.id,
                        name: activeProductState.name,
                        thumb: activeProductState.thumb,
                        variantId: activeProductState.variantId,
                        variantTitle: activeProductState.variantTitle,
                        price: activeProductState.price,
                        quantity: activeProductState.quantity
                    });
                } else {
                    // Fallback to direct checkout
                    let url = '<?= base_url('/checkout') ?>?buy_now=1&product_id=' + activeProductState.id + '&qty=' + activeProductState.quantity;
                    if (activeProductState.variantId) {
                        url += '&variant_id=' + activeProductState.variantId;
                    }
                    window.location.href = url;
                }
            });
        }

        if (cartBtn) {
            cartBtn.addEventListener('click', function() {
                const addFn = window.nafroAddToCart || window.shuddhoAddToCart;
                if (addFn) {
                    addFn({
                        product_id: activeProductState.id,
                        variant_id: activeProductState.variantId,
                        quantity: activeProductState.quantity,
                        name: activeProductState.name,
                        price: activeProductState.price,
                        thumb: activeProductState.thumb
                    });
                }
            });
        }
    });
</script>

<?php require dirname(__DIR__) . '/storefront/partials/footer.php'; ?>

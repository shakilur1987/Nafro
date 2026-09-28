<?php
/**
 * Customer Storefront Homepage View
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
require __DIR__ . '/partials/header.php';
?>

<main>
    <!-- HERO SECTION -->
    <section class="sf-hero-section">
        <div class="container sf-hero-grid">
            <div class="hero-text-content">
                <div class="hero-badge">
                    <span>🌿 Nafro BD — Always Pure | শতভাগ খাঁটি ও বিশুদ্ধ পণ্য</span>
                </div>
                <h1 class="hero-main-title">
                    খাঁটি খাদ্যপণ্য ও ঐতিহ্যবাহী <br>
                    <span class="text-gradient">হস্তশিল্পের সম্ভার</span>
                </h1>
                <p class="hero-lead-desc">
                    নাফরো পিওর গাওয়া ঘি, ঘানিভাঙ্গা সরিষার তেল, যশোরের খেজুরের ঝোলা গুড়, আয়েশা হারবাল হেয়ার অয়েল এবং আকর্ষণীয় হস্তশিল্পের ক্রুশেট শাল। সরাসরি বিশ্বস্ত সোর্স থেকে আপনার ঘরে।
                </p>
                <div class="hero-cta-group">
                    <a href="<?= base_url('/shop') ?>" class="btn-hero-primary">
                        <span>পণ্য তালিকা দেখুন</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <a href="<?= base_url('/category/pure-ghee') ?>" class="btn-hero-secondary">
                        <span>নাফরো খাঁটি গাওয়া ঘি</span>
                    </a>
                </div>
                <div class="hero-purity-guarantee">
                    <div class="guarantee-chip">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>ল্যাব টেস্টেড বিশুদ্ধতা</span>
                    </div>
                    <div class="guarantee-chip">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>ক্যাশ অন ডেলিভারি</span>
                    </div>
                    <div class="guarantee-chip">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>পণ্য দেখে মূল্য পরিশোধ</span>
                    </div>
                </div>
            </div>

            <!-- Hero Feature Banners -->
            <div class="hero-feature-cards">
                <a href="<?= base_url('/category/mustard-oil') ?>" class="hero-promo-card promo-mustard">
                    <div class="promo-content">
                        <span class="promo-tag">কাঠের ঘানি</span>
                        <h3>ঘানিভাঙ্গা সরিষার তেল</h3>
                        <p>তাজা দেশি সরিষার ঝাঁজ ও স্বাদ</p>
                        <span class="promo-link">অর্ডার করুন &rarr;</span>
                    </div>
                </a>

                <div class="hero-promo-subgrid">
                    <a href="<?= base_url('/category/natural-honey') ?>" class="hero-promo-card promo-honey">
                        <div class="promo-content">
                            <span class="promo-tag">সুন্দরবনের চাক</span>
                            <h4>প্রাকৃতিক কাঁচা মধু</h4>
                            <span class="promo-link">সংগ্রহ করুন &rarr;</span>
                        </div>
                    </a>
                    <a href="<?= base_url('/category/pure-ghee') ?>" class="hero-promo-card promo-ghee">
                        <div class="promo-content">
                            <span class="promo-tag">পাবনার গাওয়া</span>
                            <h4>খাঁটি দেশি গাভীর ঘি</h4>
                            <span class="promo-link">সংগ্রহ করুন &rarr;</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- POPULAR CATEGORIES SECTION -->
    <section class="sf-section">
        <div class="container">
            <div class="section-header-row">
                <div>
                    <h2 class="section-title">জনপ্রিয় ক্যাটাগরি</h2>
                    <p class="section-subtitle">আমাদের প্রধান প্রধান খাঁটি পণ্যসমূহ ঘুরে দেখুন</p>
                </div>
                <a href="<?= base_url('/shop') ?>" class="section-link-more">সব ক্যাটাগরি &rarr;</a>
            </div>

            <div class="categories-scroll-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('/category/' . urlencode($cat['slug'])) ?>" class="category-block-card">
                        <div class="cat-card-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 3"></path>
                            </svg>
                        </div>
                        <h4 class="cat-card-title"><?= e($cat['name']) ?></h4>
                        <span class="cat-card-arrow">&rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS SECTION -->
    <?php if (!empty($featuredProducts)): ?>
        <section class="sf-section bg-alt-light">
            <div class="container">
                <div class="section-header-row">
                    <div>
                        <span class="section-label-pill">বিশেষ সংগ্রহ</span>
                        <h2 class="section-title">ফিচার্ড ও স্পেশাল পণ্য</h2>
                        <p class="section-subtitle">গ্রাহকদের সর্বাধিক পছন্দের শতভাগ খাঁটি আইটেম</p>
                    </div>
                    <a href="<?= base_url('/shop?featured=1') ?>" class="section-link-more">সবগুলো দেখুন &rarr;</a>
                </div>

                <div class="products-showcase-grid">
                    <?php foreach ($featuredProducts as $p): ?>
                        <?php require __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- SPECIAL OFFERS / DISCOUNTED SECTION -->
    <?php if (!empty($specialOffers)): ?>
        <section class="sf-section">
            <div class="container">
                <div class="section-header-row">
                    <div>
                        <span class="section-label-pill offer-pill">সীমিত সময়ের অফার</span>
                        <h2 class="section-title">স্পেশাল ছাড় ও প্যাকেজ অফার</h2>
                        <p class="section-subtitle">বিশেষ মূল্যছাড়ে বিশুদ্ধ পুষ্টিকর খাদ্যপণ্য</p>
                    </div>
                    <a href="<?= base_url('/shop?offers_only=1') ?>" class="section-link-more">সকল অফার &rarr;</a>
                </div>

                <div class="products-showcase-grid">
                    <?php foreach ($specialOffers as $p): ?>
                        <?php require __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- BEST SELLERS SECTION -->
    <?php if (!empty($bestSellers)): ?>
        <section class="sf-section bg-alt-light">
            <div class="container">
                <div class="section-header-row">
                    <div>
                        <span class="section-label-pill">জনপ্রিয় পছন্দ</span>
                        <h2 class="section-title">সর্বাধিক বিক্রিত পণ্য</h2>
                        <p class="section-subtitle">নিয়মিত গ্রাহকদের বিশ্বস্ততার শীর্ষে যেসব পণ্য</p>
                    </div>
                    <a href="<?= base_url('/shop?sort=best_selling') ?>" class="section-link-more">সবগুলো দেখুন &rarr;</a>
                </div>

                <div class="products-showcase-grid">
                    <?php foreach ($bestSellers as $p): ?>
                        <?php require __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- NEW ARRIVALS SECTION -->
    <?php if (!empty($newArrivals)): ?>
        <section class="sf-section">
            <div class="container">
                <div class="section-header-row">
                    <div>
                        <span class="section-label-pill new-pill">নতুন সংগ্রহ</span>
                        <h2 class="section-title">নতুন যুক্ত হওয়া খাঁটি পণ্য</h2>
                        <p class="section-subtitle">তাজা ও সদ্য প্রক্রিয়াজাত বিশুদ্ধ খাদ্য তালিকা</p>
                    </div>
                    <a href="<?= base_url('/shop?sort=newest') ?>" class="section-link-more">সকল নতুন পণ্য &rarr;</a>
                </div>

                <div class="products-showcase-grid">
                    <?php foreach ($newArrivals as $p): ?>
                        <?php require __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- PURITY & SOURCING STORY SECTION -->
    <section class="sf-sourcing-story-section">
        <div class="container">
            <div class="sourcing-story-box">
                <div class="story-content">
                    <span class="story-tag">Nafro - Always Pure</span>
                    <h2>কেন নাফরো (Nafro BD) এর খাদ্যপণ্য ও হস্তশিল্প শতভাগ নির্ভেজাল?</h2>
                    <p>
                        আমরা কোনো মধ্যস্বত্বভোগী বা পাইকারি বাজার থেকে পণ্য সংগ্রহ করি না। সরিষার তেল আমরা নিজস্ব তত্ত্বাবধানে সনাতন কাঠের ঘানিতে ভাঙাই, যাতে স্বাভাবিক ঝাঁজ ও পুষ্টিগুণ অটুট থাকে। সুন্দরবনের প্রাকৃতিক মধু সংগ্রহ করা হয় দক্ষ মৌয়ালদের সরাসরি সহায়তায়, খেজুরের গুড় তৈরি হয় খাঁটি তাজা রস থেকে এবং গাওয়া ঘি তৈরি হয় চরাঞ্চলের দেশি গাভীর দুধ থেকে।
                    </p>
                    <div class="story-points">
                        <div class="story-point-item">
                            <span class="point-num">০১</span>
                            <div>
                                <strong>সরাসরি উৎস থেকে সংগ্রহ</strong>
                                <p>কৃষক ও প্রত্যন্ত অঞ্চলের খাঁটি সোর্স থেকে কাঁচামাল সংগ্রহ।</p>
                            </div>
                        </div>
                        <div class="story-point-item">
                            <span class="point-num">০২</span>
                            <div>
                                <strong>কোনো প্রিজারভেটিভ নেই</strong>
                                <p>রাসায়নিক, কৃত্রিম সুগন্ধি বা কৃত্রিম রঙ সম্পূর্ণ নিষিদ্ধ।</p>
                            </div>
                        </div>
                        <div class="story-point-item">
                            <span class="point-num">০৩</span>
                            <div>
                                <strong>নিরাপদ ফুড-গ্রেড প্যাকেজিং</strong>
                                <p>স্বাস্থ্যসম্মত কাচের জার ও প্রিমিয়াম ফুড গ্রেড ক্যানিস্টার।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CUSTOMER SATISFACTION QUOTES -->
    <section class="sf-section bg-alt-light">
        <div class="container">
            <div class="section-header-row text-center" style="display: block; text-align: center; margin-bottom: 32px;">
                <h2 class="section-title">গ্রাহকদের সন্তুষ্টি ও অভিজ্ঞতা</h2>
                <p class="section-subtitle">হাজারো পরিবারের প্রতিদিনের বিশুদ্ধ আস্থার প্রতীক</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"শুদ্ধ বাজারের ঘানিভাঙ্গা সরিষার তেল রান্নায় ব্যবহারের পর বাজারের রিফাইন্ড তেল বাদ দিয়ে দিয়েছি। আসল সরিষার ঝাঁজ ও চমৎকার গন্ধ।"</p>
                    <div class="testi-author">
                        <strong>ডা. মেহজাবিন চৌধুরী</strong>
                        <span>উত্তরা, ঢাকা</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"সুন্দরবনের খলিসা ফুলের মধুটা নিয়েছিলাম। খাঁটি কাঁচা মধুর স্বাদ ও ঘনত্ব অসাধারণ। পরিবারের সবাই নিশ্চিন্তে খাচ্ছে।"</p>
                    <div class="testi-author">
                        <strong>কাজী আশরাফুল ইসলাম</strong>
                        <span>ধানমন্ডি, ঢাকা</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"পাবনার গাওয়া ঘি-এর সুবাস পুরো ঘরকে মুগ্ধ করে দেয়। প্যাকেজিংও খুব প্রিমিয়াম ও নিরাপদ ছিল। দ্রুত ডেলিভারির জন্য ধন্যবাদ।"</p>
                    <div class="testi-author">
                        <strong>তানভীর মাহমুদ</strong>
                        <span>জিইসি, চট্টগ্রাম</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    /* Hero Section */
    .sf-hero-section {
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-bottom: 1px solid var(--border-color);
        padding: 40px 0 48px;
    }
    .sf-hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 40px;
        align-items: center;
    }
    @media (max-width: 900px) {
        .sf-hero-grid { grid-template-columns: 1fr; gap: 32px; }
        .sf-hero-section { padding: 24px 0 32px; }
    }
    .hero-badge {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 9999px;
        border: 1px solid #bbf7d0;
        margin-bottom: 16px;
    }
    .hero-main-title {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.25;
        letter-spacing: -0.02em;
        margin-bottom: 16px;
    }
    @media (max-width: 640px) { .hero-main-title { font-size: 28px; } }
    .text-gradient {
        color: #15803d;
        background: linear-gradient(135deg, #15803d 0%, #166534 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero-lead-desc {
        font-size: 16px;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 24px;
        max-width: 580px;
    }
    @media (max-width: 640px) { .hero-lead-desc { font-size: 14px; } }
    .hero-cta-group {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 28px;
    }
    .btn-hero-primary {
        background: #15803d;
        color: white;
        font-weight: 700;
        font-size: 15px;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.25);
        transition: all 0.2s;
    }
    .btn-hero-primary:hover {
        background: #166534;
        transform: translateY(-2px);
    }
    .btn-hero-secondary {
        background: #ffffff;
        color: #166534;
        font-weight: 700;
        font-size: 15px;
        padding: 12px 20px;
        border-radius: var(--radius-md);
        border: 1.5px solid #bbf7d0;
        display: inline-flex;
        align-items: center;
        transition: all 0.2s;
    }
    .btn-hero-secondary:hover { background: #f0fdf4; border-color: #15803d; }

    .hero-purity-guarantee {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .guarantee-chip {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #166534;
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid #bbf7d0;
        padding: 4px 10px;
        border-radius: 6px;
    }

    /* Hero Promo Cards (Right Side) */
    .hero-feature-cards {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .hero-promo-card {
        border-radius: var(--radius-lg);
        padding: 24px;
        color: white;
        position: relative;
        overflow: hidden;
        display: block;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .hero-promo-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
    .promo-mustard {
        background: linear-gradient(135deg, #14532d 0%, #166534 100%);
    }
    .promo-mustard h3 { font-size: 22px; font-weight: 800; margin: 6px 0 4px; }
    .promo-honey {
        background: linear-gradient(135deg, #b45309 0%, #d97706 100%);
        padding: 18px;
    }
    .promo-honey h4 { font-size: 16px; font-weight: 700; margin: 4px 0 8px; }
    .promo-ghee {
        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
        padding: 18px;
    }
    .promo-ghee h4 { font-size: 16px; font-weight: 700; margin: 4px 0 8px; }
    .hero-promo-subgrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .promo-tag {
        display: inline-block;
        font-size: 10px;
        text-transform: uppercase;
        font-weight: 800;
        background: rgba(255,255,255,0.2);
        padding: 2px 8px;
        border-radius: 4px;
    }
    .promo-link {
        font-size: 13px;
        font-weight: 700;
        display: inline-block;
        margin-top: 8px;
        opacity: 0.95;
    }

    /* Sections */
    .sf-section { padding: 48px 0; }
    @media (max-width: 640px) { .sf-section { padding: 32px 0; } }
    .bg-alt-light { background: #f8fafc; }

    .section-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 24px;
        gap: 16px;
    }
    .section-title {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    @media (max-width: 640px) { .section-title { font-size: 20px; } }
    .section-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin-top: 4px;
    }
    .section-link-more {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary);
        white-space: nowrap;
    }
    .section-link-more:hover { text-decoration: underline; }

    .section-label-pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        color: #166534;
        background: #dcfce7;
        padding: 2px 8px;
        border-radius: 4px;
        margin-bottom: 6px;
    }
    .offer-pill { color: #991b1b; background: #fee2e2; }
    .new-pill { color: #1e40af; background: #dbeafe; }

    /* Categories Horizontal Scroll / Grid */
    .categories-scroll-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(135px, 1fr));
        gap: 12px;
    }
    .category-block-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 16px 12px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.2s;
    }
    .category-block-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .cat-card-icon {
        width: 48px;
        height: 48px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
    }
    .cat-card-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.3;
    }
    .cat-card-arrow {
        font-size: 14px;
        color: var(--primary);
        margin-top: 6px;
    }

    /* Products Showcase Grid */
    .products-showcase-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    @media (max-width: 1024px) { .products-showcase-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px) { .products-showcase-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }
    @media (max-width: 380px) { .products-showcase-grid { grid-template-columns: 1fr; } }

    /* Sourcing Story Box */
    .sf-sourcing-story-section { padding: 48px 0; }
    .sourcing-story-box {
        background: linear-gradient(135deg, #14532d 0%, #166534 100%);
        color: white;
        border-radius: var(--radius-lg);
        padding: 48px 36px;
    }
    @media (max-width: 640px) { .sourcing-story-box { padding: 28px 20px; } }
    .story-tag {
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 800;
        background: rgba(255,255,255,0.2);
        padding: 4px 10px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 12px;
    }
    .story-content h2 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 16px;
        line-height: 1.3;
    }
    @media (max-width: 640px) { .story-content h2 { font-size: 22px; } }
    .story-content p {
        font-size: 15px;
        color: #dcfce7;
        line-height: 1.8;
        max-width: 800px;
        margin-bottom: 32px;
    }
    .story-points {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    @media (max-width: 768px) { .story-points { grid-template-columns: 1fr; gap: 16px; } }
    .story-point-item {
        display: flex;
        gap: 12px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        padding: 16px;
        border-radius: var(--radius-md);
    }
    .point-num {
        font-size: 20px;
        font-weight: 900;
        color: #86efac;
    }
    .story-point-item strong { display: block; font-size: 14px; margin-bottom: 4px; color: white; }
    .story-point-item p { font-size: 12px; color: #cbd5e1; line-height: 1.4; margin-bottom: 0; }

    /* Testimonials Grid */
    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    @media (max-width: 768px) { .testimonials-grid { grid-template-columns: 1fr; gap: 16px; } }
    .testimonial-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 24px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-sm);
    }
    .testi-stars { color: #f59e0b; font-size: 16px; margin-bottom: 12px; letter-spacing: 2px; }
    .testi-text { font-size: 14px; color: #334155; line-height: 1.7; margin-bottom: 16px; font-style: italic; }
    .testi-author { margin-top: auto; }
    .testi-author strong { display: block; font-size: 14px; color: #0f172a; }
    .testi-author span { font-size: 12px; color: var(--text-muted); }
</style>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
/**
 * Customer One-Page Checkout View
 * NafroBD E-Commerce Platform
 */
use App\Services\SeoService;

$siteName = SeoService::getSetting('site_name', 'Nafro BD');
$supportPhone = SeoService::getSetting('support_phone', '01553-777879');
$bkashNumber = SeoService::getSetting('bkash_personal_number', '01553777879');

$flashError = session_flash('error');
$flashOld = session_flash('old') ?? [];

require __DIR__ . '/partials/header.php';
?>

<main class="container sf-checkout-layout">
    <!-- Breadcrumb Navigation -->
    <nav class="sf-breadcrumbs" aria-label="Breadcrumb">
        <ol class="breadcrumb-list">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">হোম</a></li>
            <li class="breadcrumb-separator">&rsaquo;</li>
            <li class="breadcrumb-item"><a href="<?= base_url('/cart') ?>">কার্ট</a></li>
            <li class="breadcrumb-separator">&rsaquo;</li>
            <li class="breadcrumb-item active" aria-current="page">নিরাপদ চেকআউট</li>
        </ol>
    </nav>

    <div class="checkout-header-banner">
        <h1 class="checkout-page-title">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="color: var(--primary);">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span>নিরাপদ এক-পাতার চেকআউট (One-Page Checkout)</span>
        </h1>
        <p class="checkout-page-subtitle">কোনো অ্যাকাউন্ট খোলার ঝামেলা ছাড়াই মাত্র ১ মিনিটে অর্ডার সম্পন্ন করুন।</p>
    </div>

    <?php if (!empty($flashError)): ?>
        <div class="checkout-alert-error">
            <div style="font-weight: 700; margin-bottom: 4px;">⚠️ অর্ডারে ত্রুটি দেখা দিয়েছে:</div>
            <div><?= $flashError ?></div>
        </div>
    <?php endif; ?>

    <div id="checkoutClientError" class="checkout-alert-error" style="display: none;"></div>

    <form action="<?= base_url('/checkout') ?>" method="POST" id="checkoutOrderForm" class="checkout-form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="cart_items_json" id="cartItemsJsonInput" value="">

        <?php if (!empty($buyNowItem)): ?>
            <input type="hidden" name="buy_now" value="1">
            <input type="hidden" name="product_id" value="<?= (int)$buyNowItem['product_id'] ?>">
            <input type="hidden" name="variant_id" value="<?= !empty($buyNowItem['variant_id']) ? (int)$buyNowItem['variant_id'] : '' ?>">
            <input type="hidden" name="quantity" value="<?= (int)$buyNowItem['quantity'] ?>">
        <?php endif; ?>

        <!-- Left: Customer Information & Delivery Address -->
        <div class="checkout-left-column">
            <!-- Step 1: Customer Details -->
            <div class="checkout-box">
                <div class="box-step-header">
                    <span class="step-num-badge">১</span>
                    <h2 class="box-step-title">আপনার তথ্য ও ডেলিভারি ঠিকানা</h2>
                </div>

                <div class="form-fields-group">
                    <div class="form-group-row">
                        <label for="custName" class="form-label-req">আপনার পূর্ণ নাম (Full Name):</label>
                        <input 
                            type="text" 
                            id="custName" 
                            name="customer_name" 
                            class="input-clean" 
                            placeholder="যেমন: মোঃ কামরুল হাসান" 
                            value="<?= e($flashOld['customer_name'] ?? '') ?>" 
                            required
                        >
                    </div>

                    <div class="form-group-row">
                        <label for="custPhone" class="form-label-req">মোবাইল নম্বর (১১ ডিজিট):</label>
                        <div class="phone-input-wrap">
                            <span class="phone-flag">+88</span>
                            <input 
                                type="tel" 
                                id="custPhone" 
                                name="customer_phone" 
                                class="input-clean phone-input" 
                                placeholder="01712345678" 
                                pattern="[0-9]{11}" 
                                value="<?= e($flashOld['customer_phone'] ?? '') ?>" 
                                required
                            >
                        </div>
                        <span class="field-hint">অর্ডার নিশ্চিতকরণ ও ডেলিভারির জন্য এই নম্বরে যোগাযোগ করা হবে।</span>
                    </div>

                    <div class="form-group-row">
                        <label class="form-label-req">ডেলিভারি এরিয়া / জোন নির্বাচন করুন:</label>
                        <div class="zone-cards-group">
                            <label class="zone-card-label" id="zoneCardDhaka">
                                <input type="radio" name="delivery_zone" value="inside_dhaka" checked onchange="handleZoneChange('inside_dhaka')">
                                <div class="zone-card-content">
                                    <div class="zone-name">ঢাকা সিটির ভিতরে</div>
                                    <div class="zone-eta">ডেলিভারি ২৪-৪৮ ঘণ্টা</div>
                                    <div class="zone-rate">চার্জ: ৳৬০</div>
                                </div>
                            </label>

                            <label class="zone-card-label" id="zoneCardOutside">
                                <input type="radio" name="delivery_zone" value="outside_dhaka" onchange="handleZoneChange('outside_dhaka')">
                                <div class="zone-card-content">
                                    <div class="zone-name">ঢাকার বাইরে (সারাদেশ)</div>
                                    <div class="zone-eta">হোম ডেলিভারি ৪৮-৭২ ঘণ্টা</div>
                                    <div class="zone-rate">চার্জ: ৳১২০</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group-row" id="districtGroup" style="display: none;">
                        <label for="custDistrict" class="form-label-req">আপনার জেলা (District):</label>
                        <input 
                            type="text" 
                            id="custDistrict" 
                            name="district" 
                            class="input-clean" 
                            placeholder="যেমন: চট্টগ্রাম, রাজশাহী, সিলেট, খুলনা..." 
                            value="<?= e($flashOld['district'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group-row">
                        <label for="custAddress" class="form-label-req">সম্পূর্ণ ডেলিভারি ঠিকানা (Detailed Address):</label>
                        <textarea 
                            id="custAddress" 
                            name="delivery_address" 
                            class="textarea-clean" 
                            rows="3" 
                            placeholder="বাসা/হোল্ডিং নম্বর, রোড নম্বর, এলাকা, থানা ও পোস্টাল কোড লিখুন..." 
                            required
                        ><?= e($flashOld['delivery_address'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group-row">
                        <label for="custNotes" class="form-label-opt">ডেলিভারি নির্দেশনা বা মন্তব্য (ঐচ্ছিক):</label>
                        <input 
                            type="text" 
                            id="custNotes" 
                            name="customer_notes" 
                            class="input-clean" 
                            placeholder="যেমন: ৩টার পরে কল করবেন / গেটের সামনে রাখুন..." 
                            value="<?= e($flashOld['customer_notes'] ?? '') ?>"
                        >
                    </div>
                </div>
            </div>

            <!-- Step 2: Payment Method -->
            <div class="checkout-box" style="margin-top: 20px;">
                <div class="box-step-header">
                    <span class="step-num-badge">২</span>
                    <h2 class="box-step-title">পেমেন্ট পদ্ধতি নির্বাচন করুন</h2>
                </div>

                <div class="payment-options-group">
                    <label class="pay-method-card active" id="payMethodCodLabel">
                        <input type="radio" name="payment_method" value="cod" checked onchange="handlePaymentChange('cod')">
                        <div class="pay-method-info">
                            <div class="pay-title">
                                <strong>ক্যাশ অন ডেলিভারি (Cash on Delivery)</strong>
                                <span class="rec-badge">জনপ্রিয়</span>
                            </div>
                            <div class="pay-desc">পণ্য হাতে পেয়ে চেক করে সম্পূর্ণ মূল্য পরিশোধ করুন। কোনো অগ্রিম টাকা নেওয়া হয় না।</div>
                        </div>
                    </label>

                    <label class="pay-method-card" id="payMethodBkashLabel">
                        <input type="radio" name="payment_method" value="bkash_personal" onchange="handlePaymentChange('bkash_personal')">
                        <div class="pay-method-info">
                            <div class="pay-title">
                                <strong>বিকাশ (bKash Personal Send Money)</strong>
                            </div>
                            <div class="pay-desc">বিকাশে সরাসরি পরিশোধের সুবিধা। অর্ডার নিশ্চিতের পর আমাদের নম্বরে সেন্ড মানি করুন।</div>
                        </div>
                    </label>

                    <div id="bkashNoticeBox" class="bkash-instructions-box" style="display: none;">
                        <div style="font-weight: 700; color: #be185d; margin-bottom: 4px;">বিকাশ পার্সোনাল সেন্ড মানি নির্দেশনা:</div>
                        <div style="font-size: 13px; line-height: 1.5; color: #475569;">
                            আমাদের বিকাশ নম্বর: <strong style="color: #be185d;"><?= e($bkashNumber) ?></strong><br>
                            অর্ডারটি প্লেস করার পর উক্ত নম্বরে মোট টাকা সেন্ড মানি করে ট্রানজেকশন আইডি (TrxID) সংরক্ষণ করুন। আমাদের প্রতিনিধি ফোন করে তা ভেরিফাই করবেন।
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary & Confirmation Button -->
        <div class="checkout-right-column">
            <div class="checkout-review-card">
                <h3 class="review-card-title">অর্ডারের বিবরণ (Order Items)</h3>

                <div id="checkoutItemsList" class="checkout-items-list">
                    <?php if (!empty($buyNowItem)): ?>
                        <div class="review-item-row">
                            <img src="<?= e($buyNowItem['thumbnail_url']) ?>" alt="<?= e($buyNowItem['product_name']) ?>" class="review-item-thumb">
                            <div class="review-item-info">
                                <div class="review-item-name"><?= e($buyNowItem['product_name']) ?></div>
                                <div class="review-item-meta">
                                    <?php if (!empty($buyNowItem['variant_title'])): ?>
                                        <span class="chip-mini"><?= e($buyNowItem['variant_title']) ?></span>
                                    <?php endif; ?>
                                    <span>৳<?= number_format($buyNowItem['unit_price'], 0) ?> &times; <?= $buyNowItem['quantity'] ?></span>
                                </div>
                            </div>
                            <div class="review-item-price">
                                ৳<?= number_format($buyNowItem['total_price'], 0) ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div id="checkoutLoadingItems" style="text-align: center; padding: 20px; color: var(--text-muted); font-size: 13px;">
                            অর্ডার পর্যালোচনা করা হচ্ছে...
                        </div>
                    <?php endif; ?>
                </div>

                <div class="review-pricing-breakdown">
                    <div class="review-price-row">
                        <span>সাবটোটাল (Subtotal):</span>
                        <strong id="reviewSubtotal">
                            <?= !empty($buyNowItem) ? '৳' . number_format($buyNowItem['total_price'], 0) : '৳০' ?>
                        </strong>
                    </div>

                    <div class="review-price-row">
                        <span>ডেলিভারি চার্জ:</span>
                        <strong id="reviewDelivery">৳৬০</strong>
                    </div>

                    <div class="review-price-row" style="color: #64748b; font-size: 13px;">
                        <span>ছাড় (Discount):</span>
                        <span>৳০</span>
                    </div>

                    <hr class="review-divider">

                    <div class="review-grand-total">
                        <span>সর্বমোট প্রদেয়:</span>
                        <span class="total-big-val" id="reviewGrandTotal">
                            <?= !empty($buyNowItem) ? '৳' . number_format($buyNowItem['total_price'] + 60, 0) : '৳০' ?>
                        </span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-confirm-order-glow" id="confirmOrderSubmitBtn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span id="btnText">অর্ডার নিশ্চিত করুন (Confirm Order)</span>
                </button>

                <!-- Guarantee Pills -->
                <div class="checkout-trust-chips">
                    <div class="chip-trust">🌿 ১০০% বিশুদ্ধ খাবার</div>
                    <div class="chip-trust">🔍 ডেলিভারির সময় চেক করুন</div>
                    <div class="chip-trust">📞 সার্বক্ষণিক হটলাইন</div>
                </div>

                <div class="checkout-hotline-note">
                    জরুরি অর্ডার বা সমস্যায় কল করুন: <strong><?= e($supportPhone) ?></strong>
                </div>
            </div>
        </div>
    </form>
</main>

<style>
    .sf-checkout-layout { padding: 24px 16px 56px; }

    .checkout-header-banner { margin-bottom: 24px; }
    .checkout-page-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }
    .checkout-page-subtitle { font-size: 14px; color: var(--text-muted); }

    .checkout-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 14px 18px;
        border-radius: var(--radius-md);
        margin-bottom: 24px;
        font-size: 13.5px;
    }

    /* Checkout Form Grid */
    .checkout-form-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .checkout-form-grid { grid-template-columns: 1fr; }
    }

    /* Step Boxes */
    .checkout-box {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
    }
    @media (max-width: 640px) { .checkout-box { padding: 16px; } }

    .box-step-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }
    .step-num-badge {
        width: 30px;
        height: 30px;
        background: #15803d;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 800;
    }
    .box-step-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--text-main);
    }

    /* Form Fields */
    .form-fields-group { display: flex; flex-direction: column; gap: 16px; }
    .form-group-row { display: flex; flex-direction: column; gap: 6px; }

    .form-label-req {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-main);
    }
    .form-label-req::after { content: " *"; color: #ef4444; }

    .form-label-opt {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-main);
    }

    .input-clean, .textarea-clean {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        font-size: 14px;
        color: var(--text-main);
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        box-sizing: border-box;
    }
    .input-clean:focus, .textarea-clean:focus {
        border-color: #15803d;
        box-shadow: 0 0 0 3px rgba(21,128,61,0.12);
    }

    .phone-input-wrap {
        display: flex;
        align-items: center;
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        overflow: hidden;
    }
    .phone-flag {
        background: #f1f5f9;
        padding: 10px 12px;
        font-size: 14px;
        font-weight: 700;
        color: #475569;
        border-right: 1px solid #cbd5e1;
    }
    .phone-input {
        border: none !important;
        box-shadow: none !important;
    }
    .field-hint { font-size: 11.5px; color: #64748b; }

    /* Zone Radio Cards */
    .zone-cards-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 500px) { .zone-cards-group { grid-template-columns: 1fr; } }

    .zone-card-label {
        border: 2px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 12px;
        cursor: pointer;
        display: flex;
        gap: 10px;
        transition: all 0.2s;
        background: #f8fafc;
    }
    .zone-card-label input { accent-color: #15803d; margin-top: 3px; cursor: pointer; }
    .zone-card-label.selected, .zone-card-label:has(input:checked) {
        border-color: #15803d;
        background: #f0fdf4;
    }
    .zone-name { font-size: 13.5px; font-weight: 700; color: var(--text-main); }
    .zone-eta { font-size: 11.5px; color: #64748b; margin-top: 2px; }
    .zone-rate { font-size: 13px; font-weight: 800; color: #15803d; margin-top: 4px; }

    /* Payment Methods */
    .payment-options-group { display: flex; flex-direction: column; gap: 12px; }
    .pay-method-card {
        border: 2px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 14px;
        cursor: pointer;
        display: flex;
        gap: 12px;
        transition: all 0.2s;
        background: #f8fafc;
    }
    .pay-method-card input { accent-color: #15803d; margin-top: 3px; cursor: pointer; }
    .pay-method-card:has(input:checked) {
        border-color: #15803d;
        background: #f0fdf4;
    }
    .pay-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: var(--text-main);
        margin-bottom: 3px;
    }
    .rec-badge {
        background: #fbbf24;
        color: #78350f;
        font-size: 10.5px;
        font-weight: 800;
        padding: 1px 6px;
        border-radius: 9999px;
    }
    .pay-desc { font-size: 12px; color: #64748b; line-height: 1.4; }

    .bkash-instructions-box {
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: var(--radius-md);
        padding: 12px 16px;
        margin-top: 8px;
    }

    /* Right Review Card */
    .checkout-review-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 80px;
    }
    .review-card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 16px;
    }

    .checkout-items-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 16px;
        max-height: 280px;
        overflow-y: auto;
    }
    .review-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .review-item-thumb {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        flex-shrink: 0;
    }
    .review-item-info { flex: 1; min-width: 0; }
    .review-item-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .review-item-meta { font-size: 11.5px; color: #64748b; margin-top: 3px; }
    .chip-mini {
        background: #dcfce7;
        color: #166534;
        font-size: 10px;
        padding: 1px 5px;
        border-radius: 3px;
        font-weight: 600;
    }
    .review-item-price { font-size: 13.5px; font-weight: 700; color: #15803d; }

    .review-pricing-breakdown { margin-bottom: 20px; }
    .review-price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13.5px;
        margin-bottom: 8px;
        color: var(--text-main);
    }
    .review-divider {
        border: 0;
        border-top: 1.5px dashed var(--border-color);
        margin: 14px 0;
    }
    .review-grand-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
    }
    .total-big-val { font-size: 22px; color: #15803d; }

    .btn-confirm-order-glow {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #15803d;
        color: white;
        border: none;
        padding: 14px;
        border-radius: var(--radius-md);
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        box-shadow: 0 4px 14px rgba(21,128,61,0.3);
    }
    .btn-confirm-order-glow:hover { background: #166534; }
    .btn-confirm-order-glow:active { transform: scale(0.99); }
    .btn-confirm-order-glow:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .checkout-trust-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 16px;
        justify-content: center;
    }
    .chip-trust {
        font-size: 11px;
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 4px 8px;
        border-radius: 9999px;
        font-weight: 600;
    }

    .checkout-hotline-note {
        margin-top: 14px;
        font-size: 12px;
        color: var(--text-muted);
        text-align: center;
    }
</style>

<!-- Checkout Client Script for Synchronization & Validation -->
<script>
    let activeZone = 'inside_dhaka';
    let isBuyNow = <?= !empty($buyNowItem) ? 'true' : 'false' ?>;
    let buyNowSubtotal = <?= !empty($buyNowItem) ? (float)$buyNowItem['total_price'] : 0 ?>;

    function handleZoneChange(zone) {
        activeZone = zone;
        const districtGroup = document.getElementById('districtGroup');
        const custDistrict = document.getElementById('custDistrict');

        if (zone === 'outside_dhaka') {
            if (districtGroup) districtGroup.style.display = 'block';
            if (custDistrict) custDistrict.required = true;
        } else {
            if (districtGroup) districtGroup.style.display = 'none';
            if (custDistrict) custDistrict.required = false;
        }

        if (isBuyNow) {
            const deliveryCharge = zone === 'outside_dhaka' ? 120 : 60;
            document.getElementById('reviewDelivery').innerText = '৳' + deliveryCharge;
            document.getElementById('reviewGrandTotal').innerText = '৳' + Math.round(buyNowSubtotal + deliveryCharge);
        } else {
            recalculateCartCheckout();
        }
    }

    function handlePaymentChange(method) {
        const bkashBox = document.getElementById('bkashNoticeBox');
        if (bkashBox) {
            bkashBox.style.display = method === 'bkash_personal' ? 'block' : 'none';
        }
    }

    function recalculateCartCheckout() {
        if (isBuyNow) return;

        const cartKey = 'nafro_cart_v1';
        let rawItems = [];
        try {
            const legacy = localStorage.getItem('shuddho_cart_v1');
            if (legacy && !localStorage.getItem(cartKey)) {
                localStorage.setItem(cartKey, legacy);
                localStorage.removeItem('shuddho_cart_v1');
            }
            rawItems = JSON.parse(localStorage.getItem(cartKey) || '[]');
        } catch(e) { rawItems = []; }

        const itemsList = document.getElementById('checkoutItemsList');
        const hiddenInput = document.getElementById('cartItemsJsonInput');
        const clientError = document.getElementById('checkoutClientError');

        if (!rawItems || rawItems.length === 0) {
            if (itemsList) {
                itemsList.innerHTML = `
                    <div style="text-align: center; padding: 24px; color: var(--text-muted);">
                        আপনার কার্ট খালি। <a href="<?= base_url('/shop') ?>" style="color: var(--primary); font-weight:700;">পণ্য নির্বাচন করুন &rarr;</a>
                    </div>
                `;
            }
            document.getElementById('confirmOrderSubmitBtn').disabled = true;
            return;
        }

        if (hiddenInput) {
            hiddenInput.value = JSON.stringify(rawItems);
        }

        // Validate items with MySQL server directly
        fetch('<?= base_url('/api/cart/validate') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                items: rawItems,
                delivery_zone: activeZone
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success || !data.items || data.items.length === 0) {
                if (itemsList) {
                    itemsList.innerHTML = `<div style="text-align: center; padding: 20px; color: #ef4444;">কোনো বৈধ পণ্য পাওয়া যায়নি।</div>`;
                }
                document.getElementById('confirmOrderSubmitBtn').disabled = true;
                return;
            }

            if (data.errors && data.errors.length > 0) {
                clientError.innerHTML = data.errors.join('<br>');
                clientError.style.display = 'block';
            } else {
                clientError.style.display = 'none';
            }

            let html = '';
            data.items.forEach(it => {
                html += `
                    <div class="review-item-row">
                        <img src="${it.thumbnail_url}" alt="${it.product_name}" class="review-item-thumb">
                        <div class="review-item-info">
                            <div class="review-item-name">${it.product_name}</div>
                            <div class="review-item-meta">
                                ${it.variant_title ? `<span class="chip-mini">${it.variant_title}</span>` : ''}
                                <span>৳${Math.round(it.unit_price)} &times; ${it.quantity}</span>
                            </div>
                        </div>
                        <div class="review-item-price">৳${Math.round(it.total_price)}</div>
                    </div>
                `;
            });

            if (itemsList) itemsList.innerHTML = html;

            document.getElementById('reviewSubtotal').innerText = '৳' + Math.round(data.subtotal);
            document.getElementById('reviewDelivery').innerText = '৳' + Math.round(data.delivery_charge);
            document.getElementById('reviewGrandTotal').innerText = '৳' + Math.round(data.total);
            document.getElementById('confirmOrderSubmitBtn').disabled = false;
        })
        .catch(() => {
            // Failed fetch
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (!isBuyNow) {
            recalculateCartCheckout();
        }

        const orderForm = document.getElementById('checkoutOrderForm');
        if (orderForm) {
            orderForm.addEventListener('submit', function(e) {
                const btn = document.getElementById('confirmOrderSubmitBtn');
                const btnText = document.getElementById('btnText');
                if (btn) {
                    btn.disabled = true;
                    if (btnText) btnText.innerText = 'অর্ডার প্রক্রিয়াধীন...';
                }

                // If not buyNow, clear local cart upon successful submit
                if (!isBuyNow) {
                    try {
                        localStorage.removeItem('nafro_cart_v1');
                        localStorage.removeItem('shuddho_cart_v1');
                    } catch(err) {}
                }
            });
        }
    });
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
/**
 * Customer Shopping Cart View
 * NafroBD E-Commerce Platform
 */
use App\Services\SeoService;

$siteName = SeoService::getSetting('site_name', 'Nafro BD');
$supportPhone = SeoService::getSetting('support_phone', '01553-777879');

require __DIR__ . '/partials/header.php';
?>

<main class="container sf-cart-layout">
    <!-- Breadcrumb Navigation -->
    <nav class="sf-breadcrumbs" aria-label="Breadcrumb">
        <ol class="breadcrumb-list">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">হোম</a></li>
            <li class="breadcrumb-separator">&rsaquo;</li>
            <li class="breadcrumb-item active" aria-current="page">শপিং কার্ট</li>
        </ol>
    </nav>

    <div class="cart-page-header">
        <h1 class="cart-page-title">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="color: var(--primary);">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span>আপনার শপিং কার্ট</span>
        </h1>
        <p class="cart-page-subtitle">নির্বাচিত খাঁটি খাদ্যপণ্য পর্যালোচনা করুন ও নিরাপদে অর্ডার সম্পন্ন করুন।</p>
    </div>

    <!-- Alert / Validation Notice Container -->
    <div id="cartAlertBox" style="display: none; margin-bottom: 20px;"></div>

    <!-- Empty Cart State -->
    <div id="emptyCartView" class="empty-cart-card" style="display: none;">
        <div class="empty-cart-icon">🛒</div>
        <h2 class="empty-cart-heading">আপনার শপিং কার্টটি বর্তমানে খালি</h2>
        <p class="empty-cart-desc">আমাদের খাঁটি সরিষার তেল, সুন্দরবনের মধু, গাওয়া ঘি ও বাছাইকৃত মশলার সমাহার থেকে পছন্দের পণ্য বেছে নিন।</p>
        <a href="<?= base_url('/shop') ?>" class="btn-primary-glow">
            <span>ক্যাটালগ দেখুন ও কেনাকাটা করুন &rarr;</span>
        </a>
    </div>

    <!-- Active Cart View (Items + Summary) -->
    <div id="activeCartView" class="cart-grid-container" style="display: none;">
        <!-- Left: Cart Items Table/List -->
        <div class="cart-items-section">
            <div class="cart-table-card">
                <div class="cart-table-header">
                    <span class="col-item">পণ্য</span>
                    <span class="col-price">মূল্য</span>
                    <span class="col-qty">পরিমাণ</span>
                    <span class="col-total">মোট</span>
                    <span class="col-action">মুছুন</span>
                </div>

                <div id="cartItemsList" class="cart-items-body">
                    <!-- Hydrated via JavaScript from localStorage + Server validation -->
                </div>

                <div class="cart-table-footer">
                    <button type="button" class="btn-clear-cart" id="clearCartBtn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>কার্ট সম্পূর্ণ খালি করুন</span>
                    </button>

                    <a href="<?= base_url('/shop') ?>" class="link-continue-shopping">
                        <span>&larr; আরও পণ্য যোগ করুন</span>
                    </a>
                </div>
            </div>

            <!-- Trust Guarantee Note -->
            <div class="cart-trust-note">
                <div class="trust-mini-item">
                    <span class="mini-icon">🛡️</span>
                    <span><strong>শতভাগ খাঁটি:</strong> ডেলিভারিম্যানের সামনে দেখে মূল্য পরিশোধ করার সুযোগ।</span>
                </div>
                <div class="trust-mini-item">
                    <span class="mini-icon">⚡</span>
                    <span><strong>দ্রুত ডেলিভারি:</strong> ঢাকায় ২৪ ঘণ্টা ও ৬৪ জেলায় ৪৮ ঘণ্টায় নিশ্চিত হোম ডেলিভারি।</span>
                </div>
            </div>
        </div>

        <!-- Right: Order Calculation Summary -->
        <div class="cart-summary-section">
            <div class="summary-card">
                <h2 class="summary-card-title">অর্ডার সারাংশ (Order Summary)</h2>

                <div class="summary-line-row">
                    <span>পণ্যের মোট মূল্য (Subtotal):</span>
                    <strong id="summarySubtotal">৳০</strong>
                </div>

                <!-- Delivery Zone Selection -->
                <div class="delivery-zone-picker">
                    <label class="zone-picker-label">ডেলিভারি এলাকা নির্বাচন করুন:</label>
                    <label class="zone-radio-opt">
                        <input type="radio" name="delivery_zone" value="inside_dhaka" checked onchange="shuddhoCart.updateZone('inside_dhaka')">
                        <span class="zone-title">ঢাকা সিটির ভিতরে (Inside Dhaka)</span>
                        <span class="zone-price">৳৬০</span>
                    </label>
                    <label class="zone-radio-opt">
                        <input type="radio" name="delivery_zone" value="outside_dhaka" onchange="shuddhoCart.updateZone('outside_dhaka')">
                        <span class="zone-title">ঢাকার বাইরে / সারাদেশে (Outside Dhaka)</span>
                        <span class="zone-price">৳১২০</span>
                    </label>
                </div>

                <div class="summary-line-row">
                    <span>ডেলিভারি চার্জ:</span>
                    <strong id="summaryDelivery">৳৬০</strong>
                </div>

                <!-- Discount Placeholder for Phase 9 -->
                <div class="summary-line-row discount-row" style="color: var(--text-muted); font-size: 13px;">
                    <span>কুপন ছাড় (Discount):</span>
                    <span>৳০</span>
                </div>

                <hr class="summary-divider">

                <div class="summary-total-row">
                    <span>সর্বমোট প্রদেয় (Grand Total):</span>
                    <span class="total-highlight" id="summaryGrandTotal">৳০</span>
                </div>

                <div class="summary-actions">
                    <a href="<?= base_url('/checkout') ?>" class="btn-checkout-proceed">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>চেকআউট করুন (Proceed to Checkout)</span>
                    </a>

                    <div class="summary-phone-help">
                        ফোনে সরাসরি অর্ডারে সহায়তার জন্য কল করুন:
                        <a href="tel:<?= e($supportPhone) ?>" class="help-phone-link">📞 <?= e($supportPhone) ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .sf-cart-layout { padding: 24px 16px 56px; }

    .cart-page-header { margin-bottom: 24px; }
    .cart-page-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }
    .cart-page-subtitle { font-size: 14px; color: var(--text-muted); }

    /* Empty Cart Card */
    .empty-cart-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 56px 24px;
        text-align: center;
        max-width: 560px;
        margin: 20px auto;
        box-shadow: var(--shadow-sm);
    }
    .empty-cart-icon { font-size: 56px; margin-bottom: 16px; opacity: 0.8; }
    .empty-cart-heading { font-size: 20px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; }
    .empty-cart-desc { font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 24px; }
    .btn-primary-glow {
        display: inline-flex;
        align-items: center;
        background: #15803d;
        color: white;
        padding: 12px 24px;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: background 0.2s;
        box-shadow: 0 4px 12px rgba(21,128,61,0.25);
    }
    .btn-primary-glow:hover { background: #166534; }

    /* Active Cart Grid */
    .cart-grid-container {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .cart-grid-container { grid-template-columns: 1fr; }
    }

    /* Cart Table Card */
    .cart-table-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .cart-table-header {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 48px;
        background: #f8fafc;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        border-bottom: 1px solid var(--border-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    @media (max-width: 640px) {
        .cart-table-header { display: none; }
    }

    .cart-item-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 48px;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid var(--border-color);
        gap: 12px;
    }
    @media (max-width: 640px) {
        .cart-item-row {
            display: flex;
            flex-wrap: wrap;
            position: relative;
            padding-right: 40px;
        }
        .cart-item-row .col-item { width: 100%; margin-bottom: 8px; }
        .cart-item-row .col-price { display: none; }
        .cart-item-row .col-qty { margin-right: auto; }
        .cart-item-row .col-total { font-weight: 700; font-size: 15px; }
        .cart-item-row .col-action {
            position: absolute;
            top: 16px;
            right: 12px;
        }
    }

    .item-media-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .item-thumb-img {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        flex-shrink: 0;
    }
    .item-name-link {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        text-decoration: none;
        line-height: 1.3;
        display: block;
        margin-bottom: 3px;
    }
    .item-name-link:hover { color: var(--primary); }
    .item-variant-chip {
        display: inline-block;
        font-size: 11px;
        color: #15803d;
        background: #dcfce7;
        padding: 2px 7px;
        border-radius: 4px;
        font-weight: 600;
    }

    /* Quantity Controls */
    .qty-control-box {
        display: inline-flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: var(--radius-sm);
        background: white;
        overflow: hidden;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        background: #f8fafc;
        border: none;
        font-weight: 700;
        font-size: 15px;
        color: var(--text-main);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .qty-btn:hover { background: #e2e8f0; }
    .qty-input-field {
        width: 36px;
        height: 28px;
        border: none;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        outline: none;
    }

    .btn-remove-item {
        background: none;
        border: none;
        color: #ef4444;
        cursor: pointer;
        padding: 6px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .btn-remove-item:hover { background: #fee2e2; }

    .cart-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        background: #f8fafc;
        font-size: 13px;
    }
    .btn-clear-cart {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }
    .btn-clear-cart:hover { color: #ef4444; }
    .link-continue-shopping {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
    }

    /* Trust Guarantee Box */
    .cart-trust-note {
        display: flex;
        flex-direction: column;
        gap: 8px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 14px;
        border-radius: var(--radius-md);
        margin-top: 16px;
        font-size: 12px;
        color: #166534;
    }
    .trust-mini-item { display: flex; align-items: center; gap: 8px; }

    /* Summary Card */
    .summary-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 80px;
    }
    .summary-card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 16px;
    }
    .summary-line-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        color: var(--text-main);
        margin-bottom: 12px;
    }

    .delivery-zone-picker {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 12px;
        margin: 14px 0;
    }
    .zone-picker-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        display: block;
        margin-bottom: 8px;
    }
    .zone-radio-opt {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        cursor: pointer;
        font-size: 13px;
    }
    .zone-radio-opt input { cursor: pointer; accent-color: var(--primary); }
    .zone-title { flex: 1; font-weight: 500; }
    .zone-price { font-weight: 700; color: var(--primary); }

    .summary-divider {
        border: 0;
        border-top: 1.5px dashed var(--border-color);
        margin: 16px 0;
    }
    .summary-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 20px;
    }
    .total-highlight {
        font-size: 22px;
        color: #15803d;
    }

    .btn-checkout-proceed {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #15803d;
        color: white;
        text-decoration: none;
        padding: 14px;
        border-radius: var(--radius-md);
        font-size: 15px;
        font-weight: 700;
        transition: background 0.2s;
        box-shadow: 0 4px 12px rgba(21,128,61,0.2);
    }
    .btn-checkout-proceed:hover { background: #166534; }

    .summary-phone-help {
        margin-top: 14px;
        font-size: 12px;
        color: var(--text-muted);
        text-align: center;
        line-height: 1.5;
    }
    .help-phone-link {
        color: #15803d;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        margin-top: 2px;
    }
</style>

<!-- Cart Interactive Script for LocalStorage & Server Sync -->
<script>
    (function() {
        const CART_STORAGE_KEY = 'nafro_cart_v1';
        let currentZone = 'inside_dhaka';

        window.shuddhoCart = {
            getItems: function() {
                try {
                    const legacy = localStorage.getItem('shuddho_cart_v1');
                    if (legacy && !localStorage.getItem(CART_STORAGE_KEY)) {
                        localStorage.setItem(CART_STORAGE_KEY, legacy);
                        localStorage.removeItem('shuddho_cart_v1');
                    }
                    return JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
                } catch(e) {
                    return [];
                }
            },
            saveItems: function(items) {
                localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
                this.updateBadge();
            },
            updateBadge: function() {
                const items = this.getItems();
                const totalCount = items.reduce((acc, it) => acc + (parseInt(it.quantity) || 1), 0);
                const badges = document.querySelectorAll('.cart-badge');
                badges.forEach(b => b.innerText = totalCount.toString());
            },
            updateZone: function(zone) {
                currentZone = zone;
                this.renderCart();
            },
            removeItem: function(productId, variantId) {
                let items = this.getItems();
                items = items.filter(it => !(it.product_id == productId && it.variant_id == variantId));
                this.saveItems(items);
                this.renderCart();
            },
            updateQuantity: function(productId, variantId, qty) {
                let items = this.getItems();
                qty = parseInt(qty);
                if (qty <= 0) {
                    this.removeItem(productId, variantId);
                    return;
                }
                const existing = items.find(it => it.product_id == productId && it.variant_id == variantId);
                if (existing) {
                    existing.quantity = qty;
                }
                this.saveItems(items);
                this.renderCart();
            },
            clear: function() {
                localStorage.removeItem(CART_STORAGE_KEY);
                this.updateBadge();
                this.renderCart();
            },
            renderCart: function() {
                const emptyView = document.getElementById('emptyCartView');
                const activeView = document.getElementById('activeCartView');
                const itemsList = document.getElementById('cartItemsList');
                const alertBox = document.getElementById('cartAlertBox');

                const rawItems = this.getItems();

                if (!rawItems || rawItems.length === 0) {
                    if (emptyView) emptyView.style.display = 'block';
                    if (activeView) activeView.style.display = 'none';
                    return;
                }

                // Call server validation API to re-read real database information
                fetch('<?= base_url('/api/cart/validate') ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        items: rawItems,
                        delivery_zone: currentZone
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success || !data.items || data.items.length === 0) {
                        if (emptyView) emptyView.style.display = 'block';
                        if (activeView) activeView.style.display = 'none';
                        return;
                    }

                    if (emptyView) emptyView.style.display = 'none';
                    if (activeView) activeView.style.display = 'grid';

                    // Display errors if any (out of stock, price changes, etc.)
                    if (data.errors && data.errors.length > 0) {
                        alertBox.innerHTML = `
                            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; font-size: 13px;">
                                <strong>বিজ্ঞপ্তি:</strong>
                                <ul style="margin: 4px 0 0 16px;">
                                    ${data.errors.map(err => `<li>${err}</li>`).join('')}
                                </ul>
                            </div>
                        `;
                        alertBox.style.display = 'block';
                    } else {
                        alertBox.style.display = 'none';
                    }

                    // Render rows
                    let html = '';
                    data.items.forEach(it => {
                        html += `
                            <div class="cart-item-row">
                                <div class="col-item">
                                    <div class="item-media-wrap">
                                        <img src="${it.thumbnail_url}" alt="${it.product_name}" class="item-thumb-img">
                                        <div>
                                            <a href="${it.product_url}" class="item-name-link">${it.product_name}</a>
                                            ${it.variant_title ? `<span class="item-variant-chip">${it.variant_title}</span>` : ''}
                                            ${it.weight ? `<span style="font-size: 11px; color: #64748b; margin-left: 4px;">(${it.weight})</span>` : ''}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-price" style="font-weight: 600; color: #334155;">
                                    ৳${Math.round(it.unit_price)}
                                </div>
                                <div class="col-qty">
                                    <div class="qty-control-box">
                                        <button type="button" class="qty-btn" onclick="shuddhoCart.updateQuantity(${it.product_id}, ${it.variant_id || 'null'}, ${it.quantity - 1})">-</button>
                                        <input type="text" class="qty-input-field" value="${it.quantity}" readonly>
                                        <button type="button" class="qty-btn" onclick="shuddhoCart.updateQuantity(${it.product_id}, ${it.variant_id || 'null'}, ${it.quantity + 1})" ${it.quantity >= it.available_stock ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : ''}>+</button>
                                    </div>
                                    <div style="font-size: 10px; color: #64748b; margin-top: 2px;">মজুদ: ${it.available_stock}</div>
                                </div>
                                <div class="col-total" style="font-weight: 700; color: #15803d;">
                                    ৳${Math.round(it.total_price)}
                                </div>
                                <div class="col-action">
                                    <button type="button" class="btn-remove-item" onclick="shuddhoCart.removeItem(${it.product_id}, ${it.variant_id || 'null'})" title="পণ্যটি মুছে ফেলুন">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        `;
                    });

                    itemsList.innerHTML = html;

                    // Update summary figures
                    document.getElementById('summarySubtotal').innerText = '৳' + Math.round(data.subtotal);
                    document.getElementById('summaryDelivery').innerText = '৳' + Math.round(data.delivery_charge);
                    document.getElementById('summaryGrandTotal').innerText = '৳' + Math.round(data.total);
                })
                .catch(() => {
                    // Offline / error fallback
                });
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            shuddhoCart.updateBadge();
            shuddhoCart.renderCart();

            const clearBtn = document.getElementById('clearCartBtn');
            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    if (confirm('আপনি কি নিশ্চিত যে আপনার কার্টের সকল পণ্য খালি করতে চান?')) {
                        shuddhoCart.clear();
                    }
                });
            }
        });
    })();
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
/**
 * Global Quick Order Modal Partial
 * Shuddho Pure Food & Grocery E-Commerce Platform
 */
$supportPhone = \App\Services\SeoService::getSetting('support_phone', '01700000000');
?>

<!-- Quick Order Modal Backdrop -->
<div id="quickOrderModal" class="qo-modal-backdrop" style="display: none;">
    <div class="qo-modal-card">
        <div class="qo-modal-header">
            <div class="qo-header-title">
                <span class="qo-bolt-icon">⚡</span>
                <span>সরাসরি এক-ক্লিক অর্ডার (Quick Order)</span>
            </div>
            <button type="button" class="qo-close-btn" onclick="closeQuickOrderModal()">&times;</button>
        </div>

        <form id="quickOrderForm" onsubmit="submitQuickOrder(event)">
            <input type="hidden" name="product_id" id="qoProductId" value="">
            <input type="hidden" name="variant_id" id="qoVariantId" value="">
            <input type="hidden" name="payment_method" value="cod">

            <!-- Product Quick Summary Box -->
            <div class="qo-product-summary">
                <img src="" id="qoProductThumb" alt="Product" class="qo-thumb-img">
                <div class="qo-prod-info">
                    <div id="qoProductName" class="qo-prod-name"></div>
                    <div id="qoVariantTitle" class="qo-prod-variant"></div>
                    <div class="qo-price-line">
                        <span>মূল্য: </span>
                        <strong id="qoProductPrice" class="qo-price-val"></strong>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="qo-qty-box">
                    <button type="button" class="qo-qty-btn" onclick="changeQoQty(-1)">-</button>
                    <input type="text" id="qoQuantity" name="quantity" value="1" readonly class="qo-qty-input">
                    <button type="button" class="qo-qty-btn" onclick="changeQoQty(1)">+</button>
                </div>
            </div>

            <!-- Error message container -->
            <div id="qoErrorMsg" class="qo-alert-error" style="display: none;"></div>

            <!-- Customer Input Fields -->
            <div class="qo-fields-container">
                <div class="qo-field-group">
                    <label for="qoName" class="qo-label-req">আপনার নাম (Full Name):</label>
                    <input type="text" id="qoName" name="customer_name" class="qo-input" placeholder="যেমন: মোঃ সাকিব আহমেদ" required>
                </div>

                <div class="qo-field-group">
                    <label for="qoPhone" class="qo-label-req">মোবাইল নম্বর (১১ ডিজিট):</label>
                    <div class="qo-phone-wrap">
                        <span class="qo-phone-prefix">+88</span>
                        <input type="tel" id="qoPhone" name="customer_phone" class="qo-input qo-phone-field" placeholder="01712345678" pattern="[0-9]{11}" required>
                    </div>
                </div>

                <div class="qo-field-group">
                    <label for="qoAddress" class="qo-label-req">সম্পূর্ণ ডেলিভারি ঠিকানা (Detailed Address):</label>
                    <textarea id="qoAddress" name="delivery_address" class="qo-textarea" rows="2" placeholder="বাসা/রোড নম্বর, এলাকা, থানা/উপজেলা..." required></textarea>
                </div>

                <div class="qo-field-group">
                    <label class="qo-label-req">ডেলিভারি এরিয়া / জোন:</label>
                    <div class="qo-zone-grid">
                        <label class="qo-zone-choice active" id="qoZoneDhakaLabel">
                            <input type="radio" name="delivery_zone" value="inside_dhaka" checked onchange="updateQoZone('inside_dhaka')">
                            <span>ঢাকা সিটির ভিতরে (৬০ টাকা)</span>
                        </label>
                        <label class="qo-zone-choice" id="qoZoneOutsideLabel">
                            <input type="radio" name="delivery_zone" value="outside_dhaka" onchange="updateQoZone('outside_dhaka')">
                            <span>ঢাকার বাইরে / সারাদেশে (১২০ টাকা)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Bottom Price Breakdown -->
            <div class="qo-total-calc-box">
                <div class="qo-calc-line">
                    <span>পণ্যের মূল্য:</span>
                    <strong id="qoSubtotalDisplay">৳০</strong>
                </div>
                <div class="qo-calc-line">
                    <span>ডেলিভারি চার্জ:</span>
                    <strong id="qoDeliveryDisplay">৳৬০</strong>
                </div>
                <div class="qo-calc-grand">
                    <span>মোট বিল (ক্যাশ অন ডেলিভারি):</span>
                    <span class="qo-grand-num" id="qoGrandDisplay">৳০</span>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="qo-submit-btn" id="qoSubmitBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span id="qoBtnText">অর্ডার নিশ্চিত করুন (Confirm Order)</span>
            </button>

            <div class="qo-footer-trust">
                <span>🛡️ পণ্য হাতে পেয়ে ডেলিভারিম্যানের সামনে চেক করে মূল্য পরিশোধ করুন</span>
            </div>
        </form>
    </div>
</div>

<style>
    .qo-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }

    .qo-modal-card {
        background: white;
        border-radius: var(--radius-lg);
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2), 0 10px 10px -5px rgba(0,0,0,0.1);
        animation: qoFadeIn 0.2s ease-out;
    }

    @keyframes qoFadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }

    .qo-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        background: #15803d;
        color: white;
        border-top-left-radius: var(--radius-lg);
        border-top-right-radius: var(--radius-lg);
    }
    .qo-header-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 16px;
        font-weight: 700;
    }
    .qo-bolt-icon { font-size: 18px; }
    .qo-close-btn {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 0;
        line-height: 1;
        opacity: 0.85;
    }
    .qo-close-btn:hover { opacity: 1; }

    .qo-product-summary {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid var(--border-color);
    }
    .qo-thumb-img {
        width: 48px;
        height: 48px;
        border-radius: 6px;
        object-fit: cover;
        background: white;
        border: 1px solid #cbd5e1;
        flex-shrink: 0;
    }
    .qo-prod-info { flex: 1; min-width: 0; }
    .qo-prod-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-main);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .qo-prod-variant {
        font-size: 11.5px;
        color: #15803d;
        font-weight: 600;
    }
    .qo-price-line { font-size: 13px; color: var(--text-muted); }
    .qo-price-val { color: #15803d; font-size: 14px; }

    .qo-qty-box {
        display: inline-flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: white;
        overflow: hidden;
    }
    .qo-qty-btn {
        width: 26px;
        height: 26px;
        background: #f1f5f9;
        border: none;
        font-weight: 700;
        cursor: pointer;
    }
    .qo-qty-input {
        width: 28px;
        height: 26px;
        border: none;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        outline: none;
    }

    .qo-alert-error {
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        color: #991b1b;
        padding: 10px 16px;
        font-size: 12.5px;
        margin: 12px 20px 0;
    }

    .qo-fields-container {
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .qo-field-group { display: flex; flex-direction: column; gap: 4px; }
    .qo-label-req {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-main);
    }
    .qo-label-req::after { content: " *"; color: #ef4444; }

    .qo-input, .qo-textarea {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        color: var(--text-main);
        outline: none;
        box-sizing: border-box;
    }
    .qo-input:focus, .qo-textarea:focus {
        border-color: #15803d;
    }

    .qo-phone-wrap {
        display: flex;
        align-items: center;
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        overflow: hidden;
    }
    .qo-phone-prefix {
        background: #f1f5f9;
        padding: 8px 10px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        border-right: 1px solid #cbd5e1;
    }
    .qo-phone-field {
        border: none !important;
    }

    .qo-zone-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .qo-zone-choice {
        border: 1.5px solid #cbd5e1;
        border-radius: var(--radius-sm);
        padding: 8px;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
    }
    .qo-zone-choice input { accent-color: #15803d; }
    .qo-zone-choice:has(input:checked) {
        border-color: #15803d;
        background: #f0fdf4;
        font-weight: 700;
        color: #15803d;
    }

    .qo-total-calc-box {
        background: #f8fafc;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
        padding: 12px 20px;
    }
    .qo-calc-line {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: var(--text-main);
        margin-bottom: 4px;
    }
    .qo-calc-grand {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14.5px;
        font-weight: 800;
        margin-top: 8px;
        padding-top: 6px;
        border-top: 1px dashed #cbd5e1;
    }
    .qo-grand-num { font-size: 18px; color: #15803d; }

    .qo-submit-btn {
        margin: 16px 20px 8px;
        width: calc(100% - 40px);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #15803d;
        color: white;
        border: none;
        padding: 12px;
        border-radius: var(--radius-sm);
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s;
    }
    .qo-submit-btn:hover { background: #166534; }
    .qo-submit-btn:disabled { opacity: 0.6; cursor: not-allowed; }

    .qo-footer-trust {
        text-align: center;
        font-size: 11.5px;
        color: #166534;
        padding: 0 20px 16px;
    }
</style>

<script>
    let qoState = {
        productId: null,
        variantId: null,
        unitPrice: 0,
        quantity: 1,
        zone: 'inside_dhaka'
    };

    function openQuickOrderModal(product) {
        qoState.productId = product.id;
        qoState.variantId = product.variantId || null;
        qoState.unitPrice = product.price;
        qoState.quantity = product.quantity || 1;
        qoState.zone = 'inside_dhaka';

        document.getElementById('qoProductId').value = product.id;
        document.getElementById('qoVariantId').value = product.variantId || '';
        document.getElementById('qoProductName').innerText = product.name;
        document.getElementById('qoProductThumb').src = product.thumb;
        document.getElementById('qoVariantTitle').innerText = product.variantTitle ? `(${product.variantTitle})` : '';
        document.getElementById('qoQuantity').value = qoState.quantity;
        document.getElementById('qoProductPrice').innerText = '৳' + Math.round(product.price);
        document.getElementById('qoErrorMsg').style.display = 'none';

        updateQoCalculations();

        const modal = document.getElementById('quickOrderModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeQuickOrderModal() {
        const modal = document.getElementById('quickOrderModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    function changeQoQty(delta) {
        let newQty = qoState.quantity + delta;
        if (newQty < 1) newQty = 1;
        qoState.quantity = newQty;
        document.getElementById('qoQuantity').value = newQty;
        updateQoCalculations();
    }

    function updateQoZone(zone) {
        qoState.zone = zone;
        updateQoCalculations();
    }

    function updateQoCalculations() {
        const subtotal = qoState.unitPrice * qoState.quantity;
        const delivery = qoState.zone === 'outside_dhaka' ? 120 : 60;
        const grand = subtotal + delivery;

        document.getElementById('qoSubtotalDisplay').innerText = '৳' + Math.round(subtotal);
        document.getElementById('qoDeliveryDisplay').innerText = '৳' + delivery;
        document.getElementById('qoGrandDisplay').innerText = '৳' + Math.round(grand);
    }

    function submitQuickOrder(e) {
        e.preventDefault();

        const btn = document.getElementById('qoSubmitBtn');
        const btnText = document.getElementById('qoBtnText');
        const errorBox = document.getElementById('qoErrorMsg');

        errorBox.style.display = 'none';
        btn.disabled = true;
        btnText.innerText = 'অর্ডার গ্রহণ করা হচ্ছে...';

        const payload = {
            product_id: qoState.productId,
            variant_id: qoState.variantId,
            quantity: qoState.quantity,
            customer_name: document.getElementById('qoName').value.trim(),
            customer_phone: document.getElementById('qoPhone').value.trim(),
            delivery_address: document.getElementById('qoAddress').value.trim(),
            delivery_zone: qoState.zone,
            payment_method: 'cod'
        };

        fetch('<?= base_url('/api/quick-order') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.redirect_url) {
                // Clear any guest cart item matching or redirect immediately
                window.location.href = data.redirect_url;
            } else {
                errorBox.innerHTML = (data.errors && data.errors.length > 0) ? data.errors.join('<br>') : 'অর্ডার প্রক্রিয়াকরণে ত্রুটি হয়েছে।';
                errorBox.style.display = 'block';
                btn.disabled = false;
                btnText.innerText = 'অর্ডার নিশ্চিত করুন (Confirm Order)';
            }
        })
        .catch(() => {
            errorBox.innerText = 'সার্ভারের সাথে সংযোগ স্থাপন করা সম্ভব হয়নি। পুনরায় চেষ্টা করুন।';
            errorBox.style.display = 'block';
            btn.disabled = false;
            btnText.innerText = 'অর্ডার নিশ্চিত করুন (Confirm Order)';
        });
    }

    // Close on backdrop click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('quickOrderModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeQuickOrderModal();
                }
            });
        }
    });
</script>

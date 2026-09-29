<?php
/**
 * Order Confirmation & Success View
 * NafroBD E-Commerce Platform
 */
use App\Services\SeoService;

$siteName = SeoService::getSetting('site_name', 'Nafro BD');
$supportPhone = SeoService::getSetting('support_phone', '01553-777879');
$whatsappNumber = SeoService::getSetting('whatsapp_number', '8801553777879');
$bkashNumber = SeoService::getSetting('bkash_personal_number', '01553777879');

require __DIR__ . '/partials/header.php';
?>

<main class="container sf-success-layout">
    <!-- Success Banner Card -->
    <div class="success-hero-card">
        <div class="success-check-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>

        <h1 class="success-heading">অর্ডার সফলভাবে গ্রহণ করা হয়েছে!</h1>
        <p class="success-subheading">
            ধন্যবাদ, <strong><?= e($order['customer_name']) ?></strong>! শুদ্ধ বাজার থেকে বিশুদ্ধ খাদ্য নির্বাচন করার জন্য আমরা কৃতজ্ঞ। আমাদের প্রতিনিধি খুব শীঘ্রই ফোন করে অর্ডার কনফার্ম করবেন।
        </p>

        <!-- Order Number Badge Box -->
        <div class="order-number-box">
            <span class="order-num-label">আপনার অর্ডার আইডি (Order ID):</span>
            <div class="order-num-code">
                <span><?= e($order['order_number']) ?></span>
                <button type="button" class="btn-copy-order" onclick="copyOrderNumber('<?= e($order['order_number']) ?>')" title="কপি করুন">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                    </svg>
                    <span id="copyFeedback">কপি করুন</span>
                </button>
            </div>
            <div class="order-date-text">
                অর্ডারের সময়: <?= date('d M, Y - h:i A', strtotime($order['created_at'])) ?>
            </div>
        </div>

        <!-- Delivery & Payment Notice Banner -->
        <div class="success-timeline-card">
            <div class="timeline-point">
                <span class="point-icon">📦</span>
                <div>
                    <strong>ডেলিভারি সময়সীমা:</strong>
                    <p>
                        <?= ($order['division'] ?? '') === 'Dhaka' ? 'ঢাকা সিটিতে ২৪-৪৮ ঘণ্টার মধ্যে হোম ডেলিভারি।' : '৪৮-৭২ ঘণ্টার মধ্যে দেশের যেকোনো জেলা বা উপজেলায় নিরাপদ হোম ডেলিভারি।' ?>
                    </p>
                </div>
            </div>

            <div class="timeline-point">
                <span class="point-icon">💵</span>
                <div>
                    <strong>পেমেন্ট নির্দেশনা:</strong>
                    <?php if ($order['payment_method'] === 'bkash_personal'): ?>
                        <p style="color: #be185d;">
                            বিকাশ পার্সোনাল সেন্ড মানি নম্বর: <strong><?= e($bkashNumber) ?></strong> (রেফারেন্স: <?= e($order['order_number']) ?>)। টাকা পাঠিয়ে TrxID সংরক্ষণ করুন।
                        </p>
                    <?php else: ?>
                        <p>ক্যাশ অন ডেলিভারি (Cash on Delivery): পণ্য হাতে পেয়ে ডেলিভারিম্যানের সামনে চেক করে মোট <strong>৳<?= number_format($order['total_amount'], 0) ?></strong> পরিশোধ করবেন।</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items & Customer Details Grid -->
    <div class="success-details-grid">
        <!-- Ordered Items Table -->
        <div class="details-items-card">
            <h2 class="card-section-title">অর্ডারকৃত পণ্য তালিকা</h2>

            <div class="items-table-wrap">
                <table class="success-items-table">
                    <thead>
                        <tr>
                            <th>পণ্য</th>
                            <th>মূল্য</th>
                            <th>পরিমাণ</th>
                            <th style="text-align: right;">মোট</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="item-name-cell">
                                        <strong><?= e($item['product_name']) ?></strong>
                                        <?php if (!empty($item['variant_title'])): ?>
                                            <span class="variant-tag"><?= e($item['variant_title']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['sku'])): ?>
                                            <span style="font-size: 11px; color: #64748b;">(SKU: <?= e($item['sku']) ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>৳<?= number_format($item['unit_price'], 0) ?></td>
                                <td><?= (int)$item['quantity'] ?></td>
                                <td style="text-align: right; font-weight: 700; color: #15803d;">৳<?= number_format($item['total_price'], 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="bill-summary-list">
                <div class="bill-row">
                    <span>পণ্যের সাবটোটাল:</span>
                    <strong>৳<?= number_format($order['subtotal'], 0) ?></strong>
                </div>
                <div class="bill-row">
                    <span>ডেলিভারি চার্জ:</span>
                    <strong>৳<?= number_format($order['delivery_charge'], 0) ?></strong>
                </div>
                <?php if ((float)$order['discount_amount'] > 0): ?>
                    <div class="bill-row" style="color: #15803d;">
                        <span>ছাড় (Discount):</span>
                        <span>-৳<?= number_format($order['discount_amount'], 0) ?></span>
                    </div>
                <?php endif; ?>
                <hr class="bill-divider">
                <div class="bill-total-row">
                    <span>সর্বমোট বিল (Net Total):</span>
                    <span class="grand-total-val">৳<?= number_format($order['total_amount'], 0) ?></span>
                </div>
            </div>
        </div>

        <!-- Customer & Delivery Info Card -->
        <div class="details-customer-card">
            <h2 class="card-section-title">ডেলিভারি ও গ্রাহক তথ্য</h2>

            <div class="info-blocks-group">
                <div class="info-block">
                    <span class="info-label">গ্রাহকের নাম:</span>
                    <span class="info-val"><?= e($order['customer_name']) ?></span>
                </div>

                <div class="info-block">
                    <span class="info-label">মোবাইল নম্বর:</span>
                    <span class="info-val" style="font-weight: 700; color: #15803d;"><?= e($order['customer_phone']) ?></span>
                </div>

                <div class="info-block">
                    <span class="info-label">ডেলিভারি ঠিকানা:</span>
                    <span class="info-val"><?= nl2br(e($order['delivery_address'])) ?></span>
                </div>

                <div class="info-block">
                    <span class="info-label">এলাকা / জোন:</span>
                    <span class="info-val">
                        <?= ($order['division'] ?? '') === 'Dhaka' ? 'ঢাকা সিটির ভিতরে (Inside Dhaka)' : 'ঢাকার বাইরে / সারাদেশ (' . e($order['district'] ?? 'District') . ')' ?>
                    </span>
                </div>

                <div class="info-block">
                    <span class="info-label">পেমেন্ট মেথড:</span>
                    <span class="info-val" style="font-weight: 600;">
                        <?= $order['payment_method'] === 'bkash_personal' ? 'বিকাশ পার্সোনাল' : 'ক্যাশ অন ডেলিভারি (Cash on Delivery)' ?>
                    </span>
                </div>

                <?php if (!empty($order['customer_notes'])): ?>
                    <div class="info-block">
                        <span class="info-label">বিশেষ নির্দেশনা:</span>
                        <span class="info-val" style="font-style: italic;"><?= e($order['customer_notes']) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Customer Service Quick Contacts -->
            <div class="help-box-success">
                <div style="font-weight: 700; color: #15803d; margin-bottom: 6px;">জরুরি জিজ্ঞাসা বা অর্ডারে পরিবর্তন?</div>
                <div style="font-size: 13px; color: #475569; margin-bottom: 12px;">যেকোনো সময় আমাদের সাথে যোগাযোগ করতে পারেন:</div>
                <div class="help-actions-row">
                    <a href="tel:<?= e($supportPhone) ?>" class="btn-success-call">
                        📞 কল করুন <?= e($supportPhone) ?>
                    </a>
                    <a href="https://wa.me/<?= e($whatsappNumber) ?>?text=<?= urlencode('আসসালামু আলাইকুম, আমার অর্ডার নম্বর: ' . $order['order_number'] . ' এর ব্যাপারে জানতে চাই।') ?>" target="_blank" rel="noopener" class="btn-success-wa">
                        💬 হোয়াটসঅ্যাপে মেসেজ দিন
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="success-bottom-bar">
        <a href="<?= base_url('/shop') ?>" class="btn-shop-more">
            <span>&larr; আরও কেনাকাটা করুন (Continue Shopping)</span>
        </a>
        <a href="<?= base_url('/') ?>" class="link-home-back">
            <span>হোমপেজে ফিরে যান</span>
        </a>
    </div>
</main>

<style>
    .sf-success-layout { padding: 32px 16px 64px; }

    .success-hero-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 40px 24px;
        text-align: center;
        max-width: 760px;
        margin: 0 auto 32px;
        box-shadow: var(--shadow-sm);
    }
    .success-check-icon {
        width: 72px;
        height: 72px;
        background: #dcfce7;
        color: #15803d;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 4px 16px rgba(21,128,61,0.2);
    }
    .success-heading {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 10px;
    }
    .success-subheading {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.6;
        max-width: 620px;
        margin: 0 auto 24px;
    }

    .order-number-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: var(--radius-md);
        padding: 16px;
        display: inline-block;
        margin-bottom: 24px;
    }
    .order-num-label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px; }
    .order-num-code {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: center;
        font-size: 22px;
        font-weight: 800;
        color: #15803d;
        letter-spacing: 0.5px;
    }
    .btn-copy-order {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: white;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-copy-order:hover { background: #f1f5f9; color: var(--text-main); }
    .order-date-text { font-size: 11.5px; color: #64748b; margin-top: 6px; }

    .success-timeline-card {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: var(--radius-md);
        padding: 16px;
        text-align: left;
    }
    @media (max-width: 600px) {
        .success-timeline-card { grid-template-columns: 1fr; }
    }
    .timeline-point { display: flex; gap: 10px; font-size: 13px; color: #166534; }
    .point-icon { font-size: 20px; flex-shrink: 0; }
    .timeline-point strong { display: block; margin-bottom: 3px; font-size: 13.5px; }
    .timeline-point p { margin: 0; line-height: 1.4; color: #334155; }

    /* Grid Details */
    .success-details-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 28px;
        max-width: 980px;
        margin: 0 auto 32px;
        align-items: start;
    }
    @media (max-width: 800px) {
        .success-details-grid { grid-template-columns: 1fr; }
    }

    .details-items-card, .details-customer-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
    }
    @media (max-width: 640px) {
        .details-items-card, .details-customer-card { padding: 16px; }
    }

    .card-section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--text-main);
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 16px;
    }

    .items-table-wrap { overflow-x: auto; margin-bottom: 16px; }
    .success-items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .success-items-table th {
        text-align: left;
        padding: 8px 6px;
        background: #f8fafc;
        color: var(--text-muted);
        font-size: 11.5px;
        font-weight: 700;
        border-bottom: 1px solid var(--border-color);
    }
    .success-items-table td {
        padding: 10px 6px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .variant-tag {
        display: inline-block;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        padding: 1px 6px;
        border-radius: 3px;
        font-weight: 600;
        margin-left: 4px;
    }

    .bill-summary-list {
        background: #f8fafc;
        border-radius: var(--radius-md);
        padding: 14px;
    }
    .bill-row {
        display: flex;
        justify-content: space-between;
        font-size: 13.5px;
        margin-bottom: 8px;
        color: var(--text-main);
    }
    .bill-divider {
        border: 0;
        border-top: 1px dashed var(--border-color);
        margin: 10px 0;
    }
    .bill-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 15px;
        font-weight: 800;
    }
    .grand-total-val { font-size: 20px; color: #15803d; }

    /* Customer Info Block */
    .info-blocks-group { display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px; }
    .info-block { display: flex; flex-direction: column; gap: 2px; }
    .info-label { font-size: 11.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
    .info-val { font-size: 14px; color: var(--text-main); }

    .help-box-success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: var(--radius-md);
        padding: 16px;
    }
    .help-actions-row { display: flex; flex-direction: column; gap: 8px; }
    .btn-success-call {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #15803d;
        color: white;
        padding: 10px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }
    .btn-success-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #25d366;
        color: white;
        padding: 10px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .success-bottom-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
    }
    .btn-shop-more {
        display: inline-flex;
        align-items: center;
        background: #15803d;
        color: white;
        padding: 12px 24px;
        border-radius: 9999px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
    }
    .link-home-back {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }
    .link-home-back:hover { color: var(--primary); }
</style>

<script>
    // Copy Order Number
    function copyOrderNumber(orderNum) {
        navigator.clipboard.writeText(orderNum).then(() => {
            const fb = document.getElementById('copyFeedback');
            if (fb) {
                fb.innerText = 'কপি হয়েছে!';
                setTimeout(() => { fb.innerText = 'কপি করুন'; }, 2000);
            }
        });
    }

    // Clear client-side cart upon landing on order success
    document.addEventListener('DOMContentLoaded', function() {
        try {
            localStorage.removeItem('nafro_cart_v1');
            localStorage.removeItem('shuddho_cart_v1');
            const badges = document.querySelectorAll('.cart-badge');
            badges.forEach(b => b.innerText = '০');
        } catch(e) {}
    });
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

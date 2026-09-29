<?php
/**
 * Global Customer Storefront Footer & Frontend Scripts
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
use App\Services\SeoService;

$siteName = SeoService::getSetting('site_name', 'Nafro BD');
$supportPhone = SeoService::getSetting('support_phone', '01553-777879');
$supportEmail = SeoService::getSetting('support_email', 'info.nafrobd@gmail.com');
$companyAddress = SeoService::getSetting('company_address', 'Dhaka, Bangladesh (Home Delivery Across 64 Districts)');
?>
    <!-- Global Trust Bar -->
    <section class="storefront-trust-bar">
        <div class="container">
            <div class="trust-features-grid">
                <div class="trust-feat-item">
                    <div class="trust-feat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="trust-feat-title">১০০% নির্ভেজাল খাদ্য</div>
                        <div class="trust-feat-desc">সরাসরি কৃষক ও খাঁটি ঘানি থেকে সংগৃহীত</div>
                    </div>
                </div>

                <div class="trust-feat-item">
                    <div class="trust-feat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    </div>
                    <div>
                        <div class="trust-feat-title">সারাদেশে ডেলিভারি</div>
                        <div class="trust-feat-desc">ঢাকায় ২৪-৪৮ ঘণ্টা ও ৬৪ জেলায় হোম ডেলিভারি</div>
                    </div>
                </div>

                <div class="trust-feat-item">
                    <div class="trust-feat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                            <circle cx="12" cy="12" r="2"></circle>
                            <path d="M6 12h.01M18 12h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="trust-feat-title">ক্যাশ অন ডেলিভারি</div>
                        <div class="trust-feat-desc">পণ্য হাতে পেয়ে মূল্য পরিশোধের সুবিধা</div>
                    </div>
                </div>

                <div class="trust-feat-item">
                    <div class="trust-feat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="trust-feat-title">২৪/৭ কাস্টমার সাপোর্ট</div>
                        <div class="trust-feat-desc">যেকোনো প্রশ্ন বা অর্ডারে সার্বক্ষণিক সহায়তা</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Footer -->
    <footer class="sf-site-footer">
        <div class="container">
            <div class="footer-top-grid">
                <!-- Col 1: Brand & Sourcing Story -->
                <div class="footer-col brand-col">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <div style="width: 32px; height: 32px; background: #15803d; border-radius: 8px; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px;">N</div>
                        <span style="font-size: 18px; font-weight: 800; color: white;"><?= e($siteName) ?></span>
                    </div>
                    <p style="font-size: 13px; color: #94a3b8; line-height: 1.6; margin-bottom: 16px;">
                        নাফরো (Nafro - Always Pure) একটি বিশ্বস্ত বাংলাদেশি অর্গানিক খাদ্যপণ্য, প্রাকৃতিক ভেষজ এবং ঐতিহ্যবাহী হস্তশিল্প প্রস্তুতকারী ও পরিবেশক প্রতিষ্ঠান। খাঁটি গাওয়া ঘি, ঘানিভাঙ্গা সরিষার তেল, খেজুর গুড় ও হস্তশিল্পের আকর্ষণীয় কালেকশন।
                    </p>
                    <div class="footer-contact-mini">
                        <div>📞 হটলাইন: <strong style="color: #4ade80;"><?= e($supportPhone) ?></strong></div>
                        <div>💬 WhatsApp: <strong style="color: #4ade80;">+8801553777879</strong></div>
                        <div>✉️ ইমেইল: <span style="color: #cbd5e1;"><?= e($supportEmail) ?></span></div>
                        <div>🌐 ওয়েবসাইট: <span style="color: #cbd5e1;">https://nafrobd.com</span></div>
                        <div>📍 ঠিকানা: <span style="color: #cbd5e1;"><?= e($companyAddress) ?></span></div>
                    </div>
                </div>

                <!-- Col 2: Popular Categories -->
                <div class="footer-col">
                    <h4 class="footer-col-title">জনপ্রিয় ক্যাটাগরি</h4>
                    <ul class="footer-links-list">
                        <li><a href="<?= base_url('/category/pure-ghee') ?>">নাফরো খাঁটি গাওয়া ঘি</a></li>
                        <li><a href="<?= base_url('/category/mustard-oil') ?>">ঘানিভাঙ্গা সরিষার তেল</a></li>
                        <li><a href="<?= base_url('/category/date-jaggery') ?>">খেজুরের ঝোলা ও পাটালি গুড়</a></li>
                        <li><a href="<?= base_url('/category/hair-oil') ?>">আয়েশা হারবাল হেয়ার অয়েল</a></li>
                        <li><a href="<?= base_url('/category/traditional-shawls') ?>">হস্তশিল্পের উলেন ক্রুশেট শাল</a></li>
                        <li><a href="<?= base_url('/category/natural-honey') ?>">সুন্দরবনের প্রাকৃতিক মধু</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care & Policies -->
                <div class="footer-col">
                    <h4 class="footer-col-title">গ্রাহক সেবা ও নীতি</h4>
                    <ul class="footer-links-list">
                        <li><a href="<?= base_url('/shop') ?>">সকল পণ্যের ক্যাটালগ</a></li>
                        <li><a href="<?= base_url('/shop?offers_only=1') ?>">স্পেশাল অফার ও ছাড়</a></li>
                        <li><a href="<?= base_url('/sitemap.xml') ?>">এক্সএমএল সাইটম্যাপ (Sitemap)</a></li>
                        <li><a href="<?= base_url('/robots.txt') ?>">রোবটস ফাইল (robots.txt)</a></li>
                        <li><a href="tel:<?= e($supportPhone) ?>">ফোনে সরাসরি অর্ডার</a></li>
                        <li><a href="<?= base_url('/admin/login') ?>">অ্যাডমিন লগইন পোর্টাল</a></li>
                    </ul>
                </div>

                <!-- Col 4: Delivery & Payment Methods -->
                <div class="footer-col">
                    <h4 class="footer-col-title">পেমেন্ট ও ডেলিভারি</h4>
                    <p style="font-size: 13px; color: #94a3b8; line-height: 1.5; margin-bottom: 12px;">
                        আমরা ক্যাশ অন ডেলিভারি (Cash on Delivery) ছাড়াও বিকাশ, নগদ, রকেট এবং কার্ড পেমেন্ট সমর্থন করি।
                    </p>
                    <div class="payment-badges-row">
                        <span class="pay-badge">ক্যাশ অন ডেলিভারি</span>
                        <span class="pay-badge">bKash</span>
                        <span class="pay-badge">Nagad</span>
                        <span class="pay-badge">Rocket</span>
                        <span class="pay-badge">Visa/Master</span>
                    </div>
                    <div style="margin-top: 14px; font-size: 12px; color: #64748b;">
                        ডেলিভারি চার্জ: ঢাকা সিটিতে ৬০ টাকা, ঢাকার বাইরে ১২০ টাকা।
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Line -->
            <div class="footer-bottom-line">
                <div>
                    &copy; <?= date('Y') ?> <strong><?= e($siteName) ?></strong>. সর্বস্বত্ব সংরক্ষিত | গণপ্রজাতন্ত্রী বাংলাদেশ সরকারের নিয়ম মেনে পরিচালিত।
                </div>
                <div class="footer-meta-links">
                    <a href="<?= base_url('/sitemap.xml') ?>">XML Sitemap</a>
                    <span>&bull;</span>
                    <a href="<?= base_url('/robots.txt') ?>">robots.txt</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Storefront Styles -->
    <style>
        /* Trust Bar */
        .storefront-trust-bar {
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 32px 0;
            margin-top: 48px;
        }
        .trust-features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        @media (max-width: 900px) { .trust-features-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; } }
        @media (max-width: 500px) { .trust-features-grid { grid-template-columns: 1fr; } }
        .trust-feat-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .trust-feat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid var(--primary-border);
        }
        .trust-feat-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 2px;
        }
        .trust-feat-desc {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.3;
        }

        /* Footer */
        .sf-site-footer {
            background: #0f172a;
            color: #f8fafc;
            padding: 48px 0 20px;
        }
        .footer-top-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
            gap: 32px;
            padding-bottom: 36px;
            border-bottom: 1px solid #1e293b;
        }
        @media (max-width: 960px) { .footer-top-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .footer-top-grid { grid-template-columns: 1fr; gap: 24px; } }

        .footer-col-title {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
            position: relative;
            padding-bottom: 8px;
        }
        .footer-col-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 28px;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }
        .footer-links-list { list-style: none; space-y: 8px; }
        .footer-links-list li { margin-bottom: 8px; }
        .footer-links-list a {
            font-size: 13px;
            color: #94a3b8;
            transition: color 0.15s, transform 0.15s;
            display: inline-block;
        }
        .footer-links-list a:hover {
            color: #4ade80;
            transform: translateX(3px);
        }
        .footer-contact-mini {
            font-size: 12px;
            line-height: 1.8;
            color: #94a3b8;
        }
        .payment-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .pay-badge {
            background: #1e293b;
            color: #cbd5e1;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #334155;
        }
        .footer-bottom-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 20px;
            font-size: 12px;
            color: #64748b;
        }
        .footer-meta-links a { color: #94a3b8; margin: 0 4px; }
        .footer-meta-links a:hover { color: #ffffff; }

        /* Unified Product Card Styles */
        .sf-product-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            position: relative;
        }
        .sf-product-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-border);
        }
        .card-media-wrap {
            position: relative;
            width: 100%;
            height: 190px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        @media (max-width: 480px) { .card-media-wrap { height: 160px; } }
        .card-media-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .sf-product-card:hover .card-media-wrap img { transform: scale(1.04); }

        .card-badges-container {
            position: absolute;
            top: 8px;
            left: 8px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            z-index: 2;
        }
        .sf-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-discount { background: #dc2626; color: white; }
        .badge-bestseller { background: #15803d; color: white; }
        .badge-featured { background: #ca8a04; color: white; }

        .card-out-of-stock-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 13px;
        }

        .card-content-wrap {
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .card-meta-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .card-brand-name { font-weight: 600; text-transform: uppercase; }
        .card-weight-pill { background: #f1f5f9; padding: 1px 6px; border-radius: 4px; font-weight: 500; }
        .card-product-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 38px;
        }
        .card-product-title a:hover { color: var(--primary); }

        .card-price-container {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 10px;
        }
        .price-figures { display: flex; align-items: baseline; gap: 6px; }
        .price-current {
            font-size: 18px;
            font-weight: 800;
            color: #166534;
        }
        .price-original {
            font-size: 12px;
            color: var(--text-muted);
            text-decoration: line-through;
        }
        .stock-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .stock-status-dot.in-stock { background: #22c55e; box-shadow: 0 0 6px #22c55e; }
        .stock-status-dot.out-stock { background: #ef4444; }

        .card-action-bar {
            border-top: 1px solid #f1f5f9;
            padding-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-card-quick-order {
            flex: 1.2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            background: #15803d;
            color: white;
            border: 1px solid #15803d;
            padding: 7px 8px;
            border-radius: var(--radius-sm);
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-card-quick-order:hover {
            background: #166534;
            border-color: #166534;
        }
        .btn-card-action {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            background: #f8fafc;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            border-radius: var(--radius-sm);
            font-size: 11.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-card-action:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }
    </style>

    <!-- Lightweight Search Suggestions & Header Interactions Script -->
    <script>
        (function() {
            // Mobile Menu Drawer Controls
            const openBtn = document.getElementById('mobileMenuOpen');
            const closeBtn = document.getElementById('mobileMenuClose');
            const drawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('mobileDrawerOverlay');

            function toggleDrawer(isOpen) {
                if (drawer && overlay) {
                    if (isOpen) {
                        drawer.classList.add('open');
                        overlay.style.display = 'block';
                        document.body.style.overflow = 'hidden';
                    } else {
                        drawer.classList.remove('open');
                        overlay.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                }
            }

            if (openBtn) openBtn.addEventListener('click', () => toggleDrawer(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleDrawer(false));
            if (overlay) overlay.addEventListener('click', () => toggleDrawer(false));

            // Global Cart Management & Badge Sync
            const CART_STORAGE_KEY = 'nafro_cart_v1';

            window.nafroUpdateBadge = function() {
                try {
                    const legacy = localStorage.getItem('shuddho_cart_v1');
                    if (legacy && !localStorage.getItem(CART_STORAGE_KEY)) {
                        localStorage.setItem(CART_STORAGE_KEY, legacy);
                        localStorage.removeItem('shuddho_cart_v1');
                    }
                    const items = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
                    const count = items.reduce((acc, it) => acc + (parseInt(it.quantity) || 1), 0);
                    document.querySelectorAll('.cart-badge').forEach(b => b.innerText = count.toString());
                } catch(e) {}
            };

            window.nafroAddToCart = function(item) {
                try {
                    let items = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
                    const existing = items.find(it => it.product_id == item.product_id && it.variant_id == item.variant_id);
                    const addQty = parseInt(item.quantity) || 1;
                    if (existing) {
                        existing.quantity = (parseInt(existing.quantity) || 1) + addQty;
                    } else {
                        items.push({
                            product_id: item.product_id,
                            variant_id: item.variant_id || null,
                            quantity: addQty
                        });
                    }
                    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
                    window.nafroUpdateBadge();
                    window.showCartToast(item.name || 'পণ্য');
                } catch(e) {
                    console.error('Error adding to cart:', e);
                }
            };

            window.shuddhoAddToCart = window.nafroAddToCart;
            window.shuddhoUpdateBadge = window.nafroUpdateBadge;

            window.showCartToast = function(name) {
                const toast = document.getElementById('cartToast');
                const msg = document.getElementById('cartToastMessage');
                if (toast) {
                    if (msg) msg.innerHTML = `<strong>${name}</strong> সফলভাবে আপনার শপিং কার্টে যুক্ত হয়েছে।`;
                    toast.style.display = 'block';
                    setTimeout(() => {
                        window.dismissCartToast();
                    }, 4000);
                }
            };

            window.dismissCartToast = function() {
                const toast = document.getElementById('cartToast');
                if (toast) toast.style.display = 'none';
            };

            window.shuddhoUpdateBadge();

            // Real-time Search Suggestions
            const searchInput = document.getElementById('storeSearchInput');
            const suggestionsBox = document.getElementById('searchSuggestionsBox');
            const suggestionsList = document.getElementById('suggestionsList');
            let debounceTimer = null;

            if (searchInput && suggestionsBox && suggestionsList) {
                searchInput.addEventListener('input', function() {
                    const q = this.value.trim();
                    clearTimeout(debounceTimer);

                    if (q.length < 1) {
                        suggestionsBox.style.display = 'none';
                        suggestionsList.innerHTML = '';
                        return;
                    }

                    debounceTimer = setTimeout(function() {
                        fetch('<?= base_url('/api/search-suggestions') ?>?q=' + encodeURIComponent(q))
                            .then(res => res.json())
                            .then(data => {
                                if (data && data.suggestions && data.suggestions.length > 0) {
                                    let html = '';
                                    data.suggestions.forEach(item => {
                                        const thumb = item.thumbnail || '<?= asset('images/product-placeholder.png') ?>';
                                        html += `
                                            <a href="${item.url}" class="suggestion-item">
                                                <img src="${thumb}" alt="${item.name}" class="suggestion-thumb">
                                                <div class="suggestion-info">
                                                    <div class="suggestion-title">${item.name}</div>
                                                    <div class="suggestion-meta">৳${item.price} ${item.weight ? '&bull; ' + item.weight : ''}</div>
                                                </div>
                                            </a>
                                        `;
                                    });
                                    html += `
                                        <div style="padding: 6px 12px; background: #f8fafc; text-align: center; font-size: 11px; border-top: 1px solid #f1f5f9;">
                                            <a href="<?= base_url('/search') ?>?q=${encodeURIComponent(q)}" style="color: var(--primary); font-weight: 600;">সকল ফলাফল দেখুন &rarr;</a>
                                        </div>
                                    `;
                                    suggestionsList.innerHTML = html;
                                    suggestionsBox.style.display = 'block';
                                } else {
                                    suggestionsList.innerHTML = `
                                        <div style="padding: 12px; text-align: center; color: var(--text-muted); font-size: 12px;">
                                            "${q}" সম্পর্কিত কোনো পণ্য পাওয়া যায়নি।
                                        </div>
                                    `;
                                    suggestionsBox.style.display = 'block';
                                }
                            })
                            .catch(() => {
                                suggestionsBox.style.display = 'none';
                            });
                    }, 200);
                });

                // Close suggestions on outside click
                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                        suggestionsBox.style.display = 'none';
                    }
                });
            }
        })();
    </script>
    <!-- Global Reusable Quick Order Modal -->
    <?php require __DIR__ . '/quick-order-modal.php'; ?>
</body>
</html>

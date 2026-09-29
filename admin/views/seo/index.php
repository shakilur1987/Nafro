<?php
$pageTitle = 'SEO & Google Indexing Configuration';
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="admin-content">
    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <div><?= e($flashSuccess) ?></div>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="alert alert-danger">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div><?= e($flashError) ?></div>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-size: 13px; color: var(--text-dim);">
            Configure canonical tags, Schema.org JSON-LD, Search Console &amp; sitemaps for Google ranking
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="<?= base_url('/sitemap.xml') ?>" target="_blank" class="btn-secondary btn-sm" title="View live XML Sitemap">
                <span>View Sitemap.xml &nearr;</span>
            </a>
            <a href="<?= base_url('/robots.txt') ?>" target="_blank" class="btn-secondary btn-sm" title="View live robots.txt">
                <span>View robots.txt &nearr;</span>
            </a>
        </div>
    </div>

    <form method="POST" action="<?= base_url('/admin/seo') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            <!-- Left Column: Form Fields -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- 1. Primary Site Meta & Indexing -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">1. Site Title &amp; Primary Search Metadata</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="site_name">Brand / Site Name *</label>
                                <input type="text" id="site_name" name="site_name" value="<?= e($settings['site_name'] ?? 'Nafro BD') ?>" class="form-input" required>
                                <span class="form-hint">Used as suffix in page titles and Open Graph</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="canonical_base_url">Canonical Base URL (Domain)</label>
                                <input type="url" id="canonical_base_url" name="canonical_base_url" value="<?= e($settings['canonical_base_url'] ?? '') ?>" placeholder="https://yourdomain.com" class="form-input">
                                <span class="form-hint">Leaves empty to auto-detect from Hostinger domain</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <label class="form-label" for="site_title">Homepage SEO Title *</label>
                                <span id="siteTitleCounter" style="font-size: 11px; color: var(--text-dim);">0 / 60 chars</span>
                            </div>
                            <input type="text" id="site_title" name="site_title" value="<?= e($settings['site_title'] ?? '') ?>" class="form-input" required>
                            <span class="form-hint">Recommended length: 50-60 characters for best Google display</span>
                        </div>

                        <div class="form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <label class="form-label" for="site_description">Homepage Meta Description *</label>
                                <span id="siteDescCounter" style="font-size: 11px; color: var(--text-dim);">0 / 160 chars</span>
                            </div>
                            <textarea id="site_description" name="site_description" class="form-textarea" style="min-height: 85px;" required><?= e($settings['site_description'] ?? '') ?></textarea>
                            <span class="form-hint">Recommended length: 140-160 characters. Clearly explain mustard oil, honey, ghee and organic food offerings.</span>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="default_keywords">Default Keywords</label>
                                <input type="text" id="default_keywords" name="default_keywords" value="<?= e($settings['default_keywords'] ?? '') ?>" class="form-input" placeholder="mustard oil, pure honey, cow ghee, spices">
                                <span class="form-hint">Comma separated list</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="default_robots_policy">Default Robots Policy</label>
                                <select id="default_robots_policy" name="default_robots_policy" class="form-select" style="width: 100%;">
                                    <option value="index, follow" <?= ($settings['default_robots_policy'] ?? '') === 'index, follow' ? 'selected' : '' ?>>index, follow (Recommended)</option>
                                    <option value="noindex, follow" <?= ($settings['default_robots_policy'] ?? '') === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow (Staging)</option>
                                    <option value="noindex, nofollow" <?= ($settings['default_robots_policy'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow (Private)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Google Search Console & Tracking -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">2. Google Verification &amp; Webmaster Tracking</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label" for="google_search_console_code">Google Search Console Verification Code</label>
                            <input type="text" id="google_search_console_code" name="google_search_console_code" value="<?= e($settings['google_search_console_code'] ?? '') ?>" placeholder="e.g. google1234567890abcdef.html or meta tag code" class="form-input font-mono">
                            <span class="form-hint">Outputs &lt;meta name="google-site-verification" content="..."&gt; on public pages</span>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="google_analytics_id">Google Analytics 4 (GA4) Measurement ID</label>
                                <input type="text" id="google_analytics_id" name="google_analytics_id" value="<?= e($settings['google_analytics_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX" class="form-input font-mono">
                                <span class="form-hint">Script is loaded conditionally ONLY if a valid ID is provided</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="facebook_pixel_id">Meta / Facebook Pixel ID</label>
                                <input type="text" id="facebook_pixel_id" name="facebook_pixel_id" value="<?= e($settings['facebook_pixel_id'] ?? '') ?>" placeholder="e.g. 123456789012345" class="form-input font-mono">
                                <span class="form-hint">Loaded only if configured. Numeric ID only</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Organization Schema.org Info -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">3. Organization Structured Data (Schema.org)</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="organization_name">Legal Organization Name</label>
                                <input type="text" id="organization_name" name="organization_name" value="<?= e($settings['organization_name'] ?? '') ?>" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="support_phone">Customer Service Phone</label>
                                <input type="text" id="support_phone" name="support_phone" value="<?= e($settings['support_phone'] ?? '') ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="support_email">Official Support Email</label>
                                <input type="email" id="support_email" name="support_email" value="<?= e($settings['support_email'] ?? '') ?>" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="company_address">Registered Office Address</label>
                                <input type="text" id="company_address" name="company_address" value="<?= e($settings['company_address'] ?? '') ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Organization Logo (for Google Knowledge Graph)</label>
                            <?php if (!empty($settings['organization_logo'])): ?>
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                    <img src="<?= upload_url($settings['organization_logo']) ?>" alt="Org Logo" style="width: 50px; height: 50px; object-fit: contain; background: var(--bg-main); border: 1px solid var(--border-color); border-radius: 6px;">
                                    <span style="font-size: 11px; color: var(--text-dim);">Current logo active</span>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="organization_logo" accept="image/png,image/jpeg,image/webp" class="form-input" style="padding: 8px;">
                        </div>
                    </div>
                </div>

                <!-- 4. Social Share & Profiles -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">4. Social Card &amp; SameAs Profiles</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label">Default Open Graph Share Image (1200 x 630 px)</label>
                            <?php if (!empty($settings['default_og_image'])): ?>
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                    <img src="<?= upload_url($settings['default_og_image']) ?>" alt="Default OG" style="width: 100px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                                    <span style="font-size: 11px; color: var(--text-dim);">Current social image active</span>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="default_og_image" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 8px;">
                            <span class="form-hint">Displayed when links are shared on Facebook, WhatsApp, X/Twitter, LinkedIn</span>
                        </div>

                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label" for="facebook_page_url">Facebook URL</label>
                                <input type="url" id="facebook_page_url" name="facebook_page_url" value="<?= e($settings['facebook_page_url'] ?? '') ?>" class="form-input" placeholder="https://facebook.com/...">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="instagram_url">Instagram URL</label>
                                <input type="url" id="instagram_url" name="instagram_url" value="<?= e($settings['instagram_url'] ?? '') ?>" class="form-input" placeholder="https://instagram.com/...">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="youtube_url">YouTube URL</label>
                                <input type="url" id="youtube_url" name="youtube_url" value="<?= e($settings['youtube_url'] ?? '') ?>" class="form-input" placeholder="https://youtube.com/@...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Search Preview & Save Button -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Live Google Search Result Simulator -->
                <div class="content-card" style="position: sticky; top: 80px;">
                    <div class="card-header">
                        <h2 class="card-title">Google Search Snippet Preview</h2>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div style="background: #ffffff; color: #202124; padding: 16px; border-radius: 8px; border: 1px solid #dfe1e5; font-family: arial, sans-serif;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                <div style="width: 18px; height: 18px; border-radius: 50%; background: #15803d; color: white; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold;">
                                    NF
                                </div>
                                <div style="font-size: 12px; color: #202124; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <span id="previewSiteName"><?= e($settings['site_name'] ?? 'Nafro BD') ?></span>
                                    <span style="color: #5f6368; font-size: 11px; margin-left: 4px;" id="previewUrl">https://nafrobd.com</span>
                                </div>
                            </div>

                            <h3 id="previewTitle" style="color: #1a0dab; font-size: 18px; line-height: 1.3; margin: 4px 0 6px; font-weight: 400; cursor: pointer;">
                                <?= e($settings['site_title'] ?? 'Nafro BD | Always Pure - Pure Food & Traditional Crafts') ?>
                            </h3>

                            <p id="previewDesc" style="color: #4d5156; font-size: 13px; line-height: 1.4; margin: 0;">
                                <?= e($settings['site_description'] ?? 'Buy pure cow ghee, mustard oil, date jaggery, herbal hair oil & hand-woven shawls online from Nafro BD.') ?>
                            </p>
                        </div>

                        <div style="margin-top: 14px; font-size: 11px; color: var(--text-dim); line-height: 1.4;">
                            &bull; Real-time visual approximation of mobile/desktop Google snippet.<br>
                            &bull; Canonical tag ensures zero duplicate content penalties.
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Save SEO Settings</span>
                    </button>
                    <a href="<?= base_url('/admin/dashboard') ?>" class="btn-secondary" style="justify-content: center;">
                        Return to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('site_title');
    const descInput = document.getElementById('site_description');
    const nameInput = document.getElementById('site_name');
    const urlInput = document.getElementById('canonical_base_url');

    const previewTitle = document.getElementById('previewTitle');
    const previewDesc = document.getElementById('previewDesc');
    const previewSiteName = document.getElementById('previewSiteName');
    const previewUrl = document.getElementById('previewUrl');

    const titleCounter = document.getElementById('siteTitleCounter');
    const descCounter = document.getElementById('siteDescCounter');

    function updatePreview() {
        if (titleInput && previewTitle) {
            previewTitle.textContent = titleInput.value || 'Nafro BD | Always Pure';
            const len = titleInput.value.length;
            titleCounter.textContent = len + ' / 60 chars';
            titleCounter.style.color = (len > 60) ? '#f87171' : 'var(--text-dim)';
        }

        if (descInput && previewDesc) {
            previewDesc.textContent = descInput.value || 'Buy authentic pure food & craft products in Bangladesh from Nafro BD.';
            const len = descInput.value.length;
            descCounter.textContent = len + ' / 160 chars';
            descCounter.style.color = (len > 160) ? '#f87171' : 'var(--text-dim)';
        }

        if (nameInput && previewSiteName) {
            previewSiteName.textContent = nameInput.value || 'Nafro BD';
        }

        if (urlInput && previewUrl) {
            previewUrl.textContent = urlInput.value || 'https://nafrobd.com';
        }
    }

    if (titleInput) titleInput.addEventListener('input', updatePreview);
    if (descInput) descInput.addEventListener('input', updatePreview);
    if (nameInput) nameInput.addEventListener('input', updatePreview);
    if (urlInput) urlInput.addEventListener('input', updatePreview);

    updatePreview();
});
</script>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

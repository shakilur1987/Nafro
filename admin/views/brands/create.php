<?php
$pageTitle = 'Add New Brand';
require dirname(__DIR__) . '/layouts/header.php';
?>

<div class="admin-content">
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

    <div style="margin-bottom: 20px;">
        <a href="<?= base_url('/admin/brands') ?>" class="btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Back to Brands</span>
        </a>
    </div>

    <div class="content-card" style="max-width: 800px;">
        <div class="card-header">
            <h2 class="card-title">Brand Information</h2>
        </div>
        <div class="card-body" style="padding: 24px;">
            <form method="POST" action="<?= base_url('/admin/brands/create') ?>" enctype="multipart/form-data" class="auth-form">
                <?= csrf_field() ?>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Brand Name *</label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="e.g. Shuddho Farm Fresh" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="slug">URL Slug (Optional)</label>
                        <input type="text" id="slug" name="slug" class="form-input" placeholder="e.g. shuddho-farm-fresh (auto-generated)">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="website">Website / Official Page</label>
                        <input type="url" id="website" name="website" class="form-input" placeholder="https://example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-input" value="0">
                        <span class="form-hint">Lower numbers appear first</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Brand Description</label>
                    <textarea id="description" name="description" class="form-textarea" placeholder="Information about this supplier, producer, origin story..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="logo">Brand Logo</label>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 8px;">
                    <span class="form-hint">Square format recommended. JPG, PNG, WEBP (Max 5MB).</span>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 16px; margin-top: 8px;">
                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" value="1" checked style="accent-color: var(--primary);">
                        <span><strong>Active Brand</strong> (Visible on storefront &amp; filters)</span>
                    </label>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 12px;">
                    <button type="submit" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Save Brand</span>
                    </button>
                    <a href="<?= base_url('/admin/brands') ?>" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

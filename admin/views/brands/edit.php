<?php
$pageTitle = 'Edit Brand: ' . e($brand['name']);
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
            <h2 class="card-title">Edit Brand #<?= (int)$brand['id'] ?></h2>
        </div>
        <div class="card-body" style="padding: 24px;">
            <form method="POST" action="<?= base_url("/admin/brands/{$brand['id']}/edit") ?>" enctype="multipart/form-data" class="auth-form">
                <?= csrf_field() ?>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Brand Name *</label>
                        <input type="text" id="name" name="name" value="<?= e($brand['name']) ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="slug">URL Slug</label>
                        <input type="text" id="slug" name="slug" value="<?= e($brand['slug']) ?>" class="form-input">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="website">Website / Official Page</label>
                        <input type="url" id="website" name="website" value="<?= e($brand['website'] ?? '') ?>" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="<?= (int)$brand['sort_order'] ?>" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Brand Description</label>
                    <textarea id="description" name="description" class="form-textarea"><?= e($brand['description'] ?? '') ?></textarea>
                </div>

                <!-- Current Logo Preview -->
                <div class="form-group">
                    <label class="form-label">Brand Logo</label>
                    <?php if (!empty($brand['logo'])): ?>
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px; background: var(--bg-main); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <img src="<?= upload_url($brand['logo']) ?>" alt="Brand Logo Preview" style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;">
                            <div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">Current logo uploaded</div>
                                <label class="form-checkbox-label" style="font-size: 12px; color: #f87171;">
                                    <input type="checkbox" name="remove_logo" value="1" style="accent-color: var(--danger);">
                                    <span>Delete this logo</span>
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 8px;">
                    <span class="form-hint">Upload a new image to replace current logo</span>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 16px; margin-top: 8px;">
                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?= $brand['is_active'] ? 'checked' : '' ?> style="accent-color: var(--primary);">
                        <span><strong>Active Brand</strong> (Visible on storefront &amp; filters)</span>
                    </label>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 12px;">
                    <button type="submit" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Update Brand</span>
                    </button>
                    <a href="<?= base_url('/admin/brands') ?>" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

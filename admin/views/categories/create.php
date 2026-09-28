<?php
$pageTitle = 'Add New Category';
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
        <a href="<?= base_url('/admin/categories') ?>" class="btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Back to Categories</span>
        </a>
    </div>

    <div class="content-card" style="max-width: 800px;">
        <div class="card-header">
            <h2 class="card-title">Category Information</h2>
        </div>
        <div class="card-body" style="padding: 24px;">
            <form method="POST" action="<?= base_url('/admin/categories/create') ?>" enctype="multipart/form-data" class="auth-form">
                <?= csrf_field() ?>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Category Name *</label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="e.g. Mustard Oil (সরিষার তেল)" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="slug">URL Slug (Optional)</label>
                        <input type="text" id="slug" name="slug" class="form-input" placeholder="e.g. mustard-oil (auto-generated if empty)">
                        <span class="form-hint">Unique identifier used in URLs</span>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="parent_id">Parent Category</label>
                        <select id="parent_id" name="parent_id" class="form-select" style="width: 100%;">
                            <option value="">-- None (Top Level Category) --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-input" value="0">
                        <span class="form-hint">Lower numbers appear first</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-textarea" placeholder="Detailed description of pure food items in this category..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Category Banner / Image</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 8px;">
                    <span class="form-hint">Supported formats: JPG, PNG, WEBP (Max 5MB). Automatically resized.</span>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 16px; margin-top: 8px;">
                    <h3 style="font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 12px; text-transform: uppercase;">
                        SEO &amp; Status
                    </h3>

                    <div class="form-grid-2" style="margin-bottom: 16px;">
                        <div class="form-group">
                            <label class="form-label" for="meta_title">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" class="form-input" placeholder="Custom SEO title">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="meta_description">Meta Description</label>
                            <input type="text" id="meta_description" name="meta_description" class="form-input" placeholder="Short description for Google search results">
                        </div>
                    </div>

                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" value="1" checked style="accent-color: var(--primary);">
                        <span><strong>Active Category</strong> (Visible on storefront)</span>
                    </label>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 12px;">
                    <button type="submit" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Save Category</span>
                    </button>
                    <a href="<?= base_url('/admin/categories') ?>" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

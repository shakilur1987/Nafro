<?php
$pageTitle = 'Edit Category: ' . e($category['name']);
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
            <h2 class="card-title">Edit Category #<?= (int)$category['id'] ?></h2>
        </div>
        <div class="card-body" style="padding: 24px;">
            <form method="POST" action="<?= base_url("/admin/categories/{$category['id']}/edit") ?>" enctype="multipart/form-data" class="auth-form">
                <?= csrf_field() ?>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">Category Name *</label>
                        <input type="text" id="name" name="name" value="<?= e($category['name']) ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="slug">URL Slug</label>
                        <input type="text" id="slug" name="slug" value="<?= e($category['slug']) ?>" class="form-input">
                        <span class="form-hint">Used in URLs: /category/<?= e($category['slug']) ?></span>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="parent_id">Parent Category</label>
                        <select id="parent_id" name="parent_id" class="form-select" style="width: 100%;">
                            <option value="">-- None (Top Level Category) --</option>
                            <?php foreach ($categories as $cat): ?>
                                <?php if ($cat['id'] !== $category['id']): ?>
                                    <option value="<?= (int)$cat['id'] ?>" <?= $cat['id'] == $category['parent_id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="<?= (int)$category['sort_order'] ?>" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-textarea"><?= e($category['description'] ?? '') ?></textarea>
                </div>

                <!-- Current Image Preview & Replacement -->
                <div class="form-group">
                    <label class="form-label">Category Image</label>
                    <?php if (!empty($category['image'])): ?>
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px; background: var(--bg-main); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                            <img src="<?= upload_url($category['image']) ?>" alt="Category Preview" style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;">
                            <div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">Current image uploaded</div>
                                <label class="form-checkbox-label" style="font-size: 12px; color: #f87171;">
                                    <input type="checkbox" name="remove_image" value="1" style="accent-color: var(--danger);">
                                    <span>Delete this image</span>
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 8px;">
                    <span class="form-hint">Upload a new image to replace current image</span>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 16px; margin-top: 8px;">
                    <h3 style="font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 12px; text-transform: uppercase;">
                        SEO &amp; Status
                    </h3>

                    <div class="form-grid-2" style="margin-bottom: 16px;">
                        <div class="form-group">
                            <label class="form-label" for="meta_title">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" value="<?= e($category['meta_title'] ?? '') ?>" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="meta_description">Meta Description</label>
                            <input type="text" id="meta_description" name="meta_description" value="<?= e($category['meta_description'] ?? '') ?>" class="form-input">
                        </div>
                    </div>

                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?= $category['is_active'] ? 'checked' : '' ?> style="accent-color: var(--primary);">
                        <span><strong>Active Category</strong> (Visible on storefront)</span>
                    </label>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 12px;">
                    <button type="submit" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Update Category</span>
                    </button>
                    <a href="<?= base_url('/admin/categories') ?>" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

<?php
$pageTitle = 'Edit Product: ' . e($product['name']);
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
        <a href="<?= base_url('/admin/products') ?>" class="btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            <span>Back to Products</span>
        </a>

        <div style="display: flex; gap: 8px;">
            <form method="POST" action="<?= base_url("/admin/products/{$product['id']}/delete") ?>" onsubmit="return confirm('Are you sure you want to delete this product permanently?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn-outline-danger btn-sm">
                    Delete Product
                </button>
            </form>
        </div>
    </div>

    <form method="POST" action="<?= base_url("/admin/products/{$product['id']}/edit") ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            <!-- Left Main Column -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- 1. Basic Information -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">1. Product Information (#<?= (int)$product['id'] ?>)</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label" for="name">Product Name *</label>
                            <input type="text" id="name" name="name" value="<?= e($product['name']) ?>" class="form-input" required>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="slug">URL Slug</label>
                                <input type="text" id="slug" name="slug" value="<?= e($product['slug']) ?>" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="sku">SKU Code</label>
                                <input type="text" id="sku" name="sku" value="<?= e($product['sku']) ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="short_description">Short Summary</label>
                            <textarea id="short_description" name="short_description" class="form-textarea" style="min-height: 60px;"><?= e($product['short_description'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="full_description">Full Description &amp; Health Benefits</label>
                            <textarea id="full_description" name="full_description" class="form-textarea" style="min-height: 120px;"><?= e($product['full_description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Pricing & Inventory -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">2. Pricing &amp; Inventory</h2>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div class="form-grid-2" style="margin-bottom: 16px;">
                            <div class="form-group">
                                <label class="form-label" for="regular_price">Regular Price (৳ BDT) *</label>
                                <input type="number" step="0.01" min="0" id="regular_price" name="regular_price" value="<?= e($product['regular_price']) ?>" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="discount_price">Discount / Sale Price (৳ BDT)</label>
                                <input type="number" step="0.01" min="0" id="discount_price" name="discount_price" value="<?= e($product['discount_price'] ?? '') ?>" class="form-input">
                            </div>
                        </div>

                        <div class="form-grid-3" style="margin-bottom: 16px;">
                            <div class="form-group">
                                <label class="form-label" for="stock_quantity">Stock Quantity *</label>
                                <input type="number" min="0" id="stock_quantity" name="stock_quantity" value="<?= (int)$product['stock_quantity'] ?>" class="form-input" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="low_stock_threshold">Low Stock Alert Level</label>
                                <input type="number" min="1" id="low_stock_threshold" name="low_stock_threshold" value="<?= (int)($product['low_stock_threshold'] ?? 5) ?>" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="stock_status">Stock Status</label>
                                <select id="stock_status" name="stock_status" class="form-select" style="width: 100%;">
                                    <option value="in_stock" <?= $product['stock_status'] === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                                    <option value="out_of_stock" <?= $product['stock_status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                                    <option value="backorder" <?= $product['stock_status'] === 'backorder' ? 'selected' : '' ?>>Backorder</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="weight">Weight / Volume</label>
                                <input type="text" id="weight" name="weight" value="<?= e($product['weight'] ?? '') ?>" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="unit">Unit</label>
                                <select id="unit" name="unit" class="form-select" style="width: 100%;">
                                    <option value="liter" <?= ($product['unit'] ?? '') === 'liter' ? 'selected' : '' ?>>Liter (লিটার)</option>
                                    <option value="ml" <?= ($product['unit'] ?? '') === 'ml' ? 'selected' : '' ?>>ml (মিলি)</option>
                                    <option value="kg" <?= ($product['unit'] ?? '') === 'kg' ? 'selected' : '' ?>>kg (কেজি)</option>
                                    <option value="gm" <?= ($product['unit'] ?? '') === 'gm' ? 'selected' : '' ?>>gm (গ্রাম)</option>
                                    <option value="pcs" <?= ($product['unit'] ?? '') === 'pcs' ? 'selected' : '' ?>>Pieces (টি / পিস)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Packaging Variations -->
                <div class="content-card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">3. Packaging Variations (<?= count($product['variants']) ?>)</h2>
                            <p style="font-size: 11px; color: var(--text-dim); margin-top: 2px;">
                                Manage multi-pack sizes or bottle volumes
                            </p>
                        </div>
                        <button type="button" class="btn-secondary btn-sm" id="addVariantBtn">
                            + Add Variation
                        </button>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <div id="variantsContainer" style="display: flex; flex-direction: column; gap: 12px;">
                            <?php foreach ($product['variants'] as $idx => $v): ?>
                                <div style="background: var(--bg-main); border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 10px; align-items: center;">
                                    <input type="hidden" name="variants[<?= $idx ?>][id]" value="<?= (int)$v['id'] ?>">
                                    <div>
                                        <input type="text" name="variants[<?= $idx ?>][title]" value="<?= e($v['title']) ?>" placeholder="Size / Title" class="form-input" required style="font-size: 13px; padding: 7px 10px;">
                                    </div>
                                    <div>
                                        <input type="number" step="0.01" name="variants[<?= $idx ?>][price]" value="<?= e($v['price']) ?>" placeholder="Price ৳" class="form-input" required style="font-size: 13px; padding: 7px 10px;">
                                    </div>
                                    <div>
                                        <input type="number" step="0.01" name="variants[<?= $idx ?>][discount_price]" value="<?= e($v['discount_price'] ?? '') ?>" placeholder="Sale ৳" class="form-input" style="font-size: 13px; padding: 7px 10px;">
                                    </div>
                                    <div>
                                        <input type="number" name="variants[<?= $idx ?>][stock_quantity]" value="<?= (int)$v['stock_quantity'] ?>" placeholder="Stock" class="form-input" style="font-size: 13px; padding: 7px 10px;">
                                    </div>
                                    <div>
                                        <button type="button" class="btn-outline-danger btn-sm" onclick="this.closest('div[style*=\'grid\']').remove();">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="noVariantsMsg" style="font-size: 12px; color: var(--text-dim); text-align: center; padding: 12px; <?= !empty($product['variants']) ? 'display: none;' : '' ?>">
                            No variations defined. Click "+ Add Variation" to create bottle sizes (e.g. 500ml, 1 Liter).
                        </div>
                    </div>
                </div>

                <!-- 4. Product Gallery Images -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">4. Product Images (<?= count($product['images']) ?>)</h2>
                    </div>
                    <div class="card-body" style="padding: 20px;">
                        <?php if (!empty($product['images'])): ?>
                            <div class="gallery-grid" style="margin-bottom: 20px;">
                                <?php foreach ($product['images'] as $img): ?>
                                    <div class="gallery-card">
                                        <img src="<?= upload_url($img['image_path']) ?>" alt="Product image">
                                        <?php if ($img['is_thumbnail']): ?>
                                            <span class="gallery-card-badge">Thumbnail</span>
                                        <?php endif; ?>
                                        <div class="gallery-card-actions">
                                            <?php if (!$img['is_thumbnail']): ?>
                                                <a href="<?= base_url("/admin/products/images/{$img['id']}/thumbnail") ?>" title="Set as Primary Thumbnail" style="color: #93c5fd;">
                                                    &starf; Make Primary
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url("/admin/products/images/{$img['id']}/delete") ?>" onclick="return confirm('Remove this image?');" title="Delete Image" style="color: #f87171;">
                                                Delete
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label class="form-label">Upload Additional Images</label>
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="form-input" style="padding: 10px;">
                            <span class="form-hint">Supported formats: JPG, PNG, WEBP (Max 5MB each). Automatically optimized.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Column -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Organization & Status -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Organization</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label" for="category_id">Category *</label>
                            <select id="category_id" name="category_id" class="form-select" style="width: 100%;" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="brand_id">Brand / Producer</label>
                            <select id="brand_id" name="brand_id" class="form-select" style="width: 100%;">
                                <option value="">-- Select Brand (Optional) --</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?= (int)$b['id'] ?>" <?= $b['id'] == $product['brand_id'] ? 'selected' : '' ?>>
                                        <?= e($b['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="status">Publication Status</label>
                            <select id="status" name="status" class="form-select" style="width: 100%;">
                                <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Active (Visible)</option>
                                <option value="draft" <?= $product['status'] === 'draft' ? 'selected' : '' ?>>Draft (Hidden)</option>
                                <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="tags">Tags / Keywords</label>
                            <input type="text" id="tags" name="tags" value="<?= e($product['tags'] ?? '') ?>" class="form-input">
                        </div>
                    </div>
                </div>

                <!-- Product Badges -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Highlights &amp; Badges</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?> style="accent-color: var(--primary);">
                            <span>Featured Product</span>
                        </label>
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_best_seller" value="1" <?= $product['is_best_seller'] ? 'checked' : '' ?> style="accent-color: var(--primary);">
                            <span>Best Seller Tag</span>
                        </label>
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_new" value="1" <?= $product['is_new'] ? 'checked' : '' ?> style="accent-color: var(--primary);">
                            <span>New Arrival Badge</span>
                        </label>
                    </div>
                </div>

                <!-- SEO Meta & Google Snippet -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Search Engine Details &amp; Google Preview</h2>
                    </div>
                    <div class="card-body" style="padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                        <!-- Google Preview Box -->
                        <div style="background: #ffffff; color: #202124; padding: 14px; border-radius: 8px; border: 1px solid #dfe1e5; font-family: arial, sans-serif; font-size: 13px;">
                            <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                <div style="width: 14px; height: 14px; border-radius: 50%; background: #15803d; color: white; display: flex; align-items: center; justify-content: center; font-size: 8px; font-weight: bold;">
                                    NF
                                </div>
                                <span style="font-size: 11px; color: #5f6368;" id="productPreviewUrl"><?= base_url('/product/' . e($product['slug'])) ?></span>
                            </div>
                            <div id="productPreviewTitle" style="color: #1a0dab; font-size: 15px; line-height: 1.3; font-weight: 500; cursor: pointer;">
                                <?= e(!empty($product['seo_title']) ? $product['seo_title'] : $product['name'] . ' | Nafro BD') ?>
                            </div>
                            <div id="productPreviewDesc" style="color: #4d5156; font-size: 12px; line-height: 1.4; margin-top: 3px;">
                                <?= e(!empty($product['seo_description']) ? $product['seo_description'] : ($product['short_description'] ?? 'Pure food and craft product with fast delivery across Bangladesh.')) ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <label class="form-label" for="seo_title">SEO Title</label>
                                <span id="prodTitleCount" style="font-size: 10px; color: var(--text-dim);"><?= mb_strlen($product['seo_title'] ?? '') ?> / 60 chars</span>
                            </div>
                            <input type="text" id="seo_title" name="seo_title" value="<?= e($product['seo_title'] ?? '') ?>" class="form-input" placeholder="Title for Google">
                            <span id="prodTitleWarn" class="form-hint" style="color: var(--text-dim);">Recommended: 50-60 characters</span>
                        </div>

                        <div class="form-group">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <label class="form-label" for="seo_description">SEO Description</label>
                                <span id="prodDescCount" style="font-size: 10px; color: var(--text-dim);"><?= mb_strlen($product['seo_description'] ?? '') ?> / 160 chars</span>
                            </div>
                            <textarea id="seo_description" name="seo_description" class="form-textarea" style="min-height: 70px;"><?= e($product['seo_description'] ?? '') ?></textarea>
                            <span id="prodDescWarn" class="form-hint" style="color: var(--text-dim);">Recommended: 140-160 characters</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="canonical_url">Custom Canonical URL</label>
                            <input type="text" id="canonical_url" name="canonical_url" value="<?= e($product['canonical_url'] ?? '') ?>" class="form-input" placeholder="Optional. Defaults to /product/<?= e($product['slug']) ?>">
                            <span class="form-hint">Only specify if this product is syndicated or duplicated</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Update Product</span>
                    </button>
                    <a href="<?= base_url('/admin/products') ?>" class="btn-secondary" style="justify-content: center;">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('variantsContainer');
    const addBtn = document.getElementById('addVariantBtn');
    const noVariantsMsg = document.getElementById('noVariantsMsg');
    let variantIndex = <?= count($product['variants']) ?>;

    addBtn.addEventListener('click', function () {
        noVariantsMsg.style.display = 'none';
        const row = document.createElement('div');
        row.style.background = 'var(--bg-main)';
        row.style.border = '1px solid var(--border-color)';
        row.style.borderRadius = 'var(--radius-sm)';
        row.style.padding = '12px';
        row.style.display = 'grid';
        row.style.gridTemplateColumns = '2fr 1fr 1fr 1fr auto';
        row.style.gap = '10px';
        row.style.alignItems = 'center';

        row.innerHTML = `
            <div>
                <input type="text" name="variants[${variantIndex}][title]" placeholder="Size / Title (e.g. 500ml, 1 Liter, 2kg)" class="form-input" required style="font-size: 13px; padding: 7px 10px;">
            </div>
            <div>
                <input type="number" step="0.01" name="variants[${variantIndex}][price]" placeholder="Price ৳" class="form-input" required style="font-size: 13px; padding: 7px 10px;">
            </div>
            <div>
                <input type="number" step="0.01" name="variants[${variantIndex}][discount_price]" placeholder="Sale ৳" class="form-input" style="font-size: 13px; padding: 7px 10px;">
            </div>
            <div>
                <input type="number" name="variants[${variantIndex}][stock_quantity]" placeholder="Stock" value="10" class="form-input" style="font-size: 13px; padding: 7px 10px;">
            </div>
            <div>
                <button type="button" class="btn-outline-danger btn-sm" onclick="this.closest('div[style*=\\'grid\\']').remove();">
                    &times;
                </button>
            </div>
        `;

        container.appendChild(row);
        variantIndex++;
    });

    // Real-time SEO Preview & Recommended Character Counts
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const seoTitleInput = document.getElementById('seo_title');
    const seoDescInput = document.getElementById('seo_description');
    const shortDescInput = document.getElementById('short_description');

    const previewTitle = document.getElementById('productPreviewTitle');
    const previewUrl = document.getElementById('productPreviewUrl');
    const previewDesc = document.getElementById('productPreviewDesc');

    const titleCount = document.getElementById('prodTitleCount');
    const descCount = document.getElementById('prodDescCount');
    const titleWarn = document.getElementById('prodTitleWarn');
    const descWarn = document.getElementById('prodDescWarn');

    function updateSeoPreview() {
        const titleVal = seoTitleInput.value.trim() || (nameInput.value.trim() ? nameInput.value.trim() + ' | Nafro BD' : 'Product Title | Nafro BD');
        const slugVal = slugInput.value.trim() || 'product-slug';
        const descVal = seoDescInput.value.trim() || shortDescInput.value.trim() || 'Buy authentic pure food and traditional craft products online with fast delivery in Bangladesh.';

        if (previewTitle) previewTitle.textContent = titleVal;
        if (previewUrl) previewUrl.textContent = '<?= base_url('/product/') ?>' + slugVal;
        if (previewDesc) previewDesc.textContent = descVal;

        const tLen = seoTitleInput.value.length;
        if (titleCount) {
            titleCount.textContent = tLen + ' / 60 chars';
            titleCount.style.color = (tLen > 60) ? '#f87171' : 'var(--text-dim)';
            titleWarn.textContent = (tLen > 60) ? 'Notice: Longer than recommended 60 chars' : 'Recommended: 50-60 characters';
            titleWarn.style.color = (tLen > 60) ? '#f87171' : 'var(--text-dim)';
        }

        const dLen = seoDescInput.value.length;
        if (descCount) {
            descCount.textContent = dLen + ' / 160 chars';
            descCount.style.color = (dLen > 160) ? '#f87171' : 'var(--text-dim)';
            descWarn.textContent = (dLen > 160) ? 'Notice: Longer than recommended 160 chars' : 'Recommended: 140-160 characters';
            descWarn.style.color = (dLen > 160) ? '#f87171' : 'var(--text-dim)';
        }
    }

    if (nameInput) nameInput.addEventListener('input', updateSeoPreview);
    if (slugInput) slugInput.addEventListener('input', updateSeoPreview);
    if (seoTitleInput) seoTitleInput.addEventListener('input', updateSeoPreview);
    if (seoDescInput) seoDescInput.addEventListener('input', updateSeoPreview);
    if (shortDescInput) shortDescInput.addEventListener('input', updateSeoPreview);
});
</script>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

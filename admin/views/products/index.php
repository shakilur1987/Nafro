<?php
$pageTitle = 'Product Management';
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

    <!-- Multi-Filter & Search Bar -->
    <div class="filter-bar">
        <form method="GET" action="<?= base_url('/admin/products') ?>" class="filter-group">
            <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="Search name, SKU..." class="form-input" style="width: 200px; padding: 8px 12px;">

            <select name="category_id" class="form-select">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="brand_id" class="form-select">
                <option value="">All Brands</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= (int)$b['id'] ?>" <?= ($filters['brand_id'] ?? '') == $b['id'] ? 'selected' : '' ?>>
                        <?= e($b['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>

            <select name="stock_status" class="form-select">
                <option value="">All Stock</option>
                <option value="in_stock" <?= ($filters['stock_status'] ?? '') === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="out_of_stock" <?= ($filters['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
            </select>

            <label class="form-checkbox-label" style="font-size: 12px; color: #fde047;">
                <input type="checkbox" name="low_stock" value="1" <?= !empty($filters['low_stock']) ? 'checked' : '' ?> style="accent-color: var(--accent);">
                <span>Low Stock</span>
            </label>

            <button type="submit" class="btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <span>Filter</span>
            </button>

            <?php if (!empty($filters['search']) || !empty($filters['category_id']) || !empty($filters['brand_id']) || !empty($filters['status']) || !empty($filters['stock_status']) || !empty($filters['low_stock'])): ?>
                <a href="<?= base_url('/admin/products') ?>" class="btn-secondary btn-sm" style="color: var(--text-dim);">Reset</a>
            <?php endif; ?>
        </form>

        <div class="page-actions">
            <a href="<?= base_url('/admin/products/create') ?>" class="btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Add Product</span>
            </a>
        </div>
    </div>

    <!-- Product List Card -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">Catalog Inventory (<?= (int)$products['total'] ?> Products)</h2>
        </div>
        <div class="card-body">
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Image</th>
                            <th>Product Name</th>
                            <th>Category &amp; Brand</th>
                            <th>SKU</th>
                            <th>Price (BDT)</th>
                            <th style="text-align: center;">Stock</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: right; width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products['data'])): ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    No products found matching current filters. Click "Add Product" to add mustard oil, honey, ghee, or grocery items.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products['data'] as $p): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($p['thumbnail_path'])): ?>
                                            <img src="<?= upload_url($p['thumbnail_path']) ?>" alt="<?= e($p['name']) ?>" class="table-img">
                                        <?php else: ?>
                                            <div class="table-img-placeholder">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-main); font-size: 14px;">
                                            <a href="<?= base_url("/admin/products/{$p['id']}/edit") ?>" style="color: var(--text-main); text-decoration: none;">
                                                <?= e($p['name']) ?>
                                            </a>
                                        </div>
                                        <div style="font-size: 11px; color: var(--text-dim); margin-top: 2px; display: flex; gap: 6px;">
                                            <?php if (!empty($p['variants_count'])): ?>
                                                <span class="badge badge-info" style="font-size: 9px; padding: 1px 5px;">
                                                    <?= (int)$p['variants_count'] ?> variations
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($p['is_featured']): ?>
                                                <span class="badge badge-warning" style="font-size: 9px; padding: 1px 5px;">Featured</span>
                                            <?php endif; ?>
                                            <?php if ($p['is_best_seller']): ?>
                                                <span class="badge badge-active" style="font-size: 9px; padding: 1px 5px;">Best Seller</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 12px; color: #94a3b8;"><?= e($p['category_name'] ?? 'Uncategorized') ?></div>
                                        <?php if (!empty($p['brand_name'])): ?>
                                            <div style="font-size: 11px; color: var(--text-dim);"><?= e($p['brand_name']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <code style="font-size: 11px; color: #93c5fd; background: rgba(59, 130, 246, 0.1); padding: 2px 6px; border-radius: 4px;">
                                            <?= e($p['sku']) ?>
                                        </code>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #4ade80;">
                                            <?= format_price($p['discount_price'] ?? $p['regular_price']) ?>
                                        </div>
                                        <?php if (!empty($p['discount_price']) && $p['discount_price'] < $p['regular_price']): ?>
                                            <div style="font-size: 11px; color: var(--text-dim); text-decoration: line-through;">
                                                <?= format_price($p['regular_price']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <!-- Quick stock inline editor -->
                                        <form method="POST" action="<?= base_url("/admin/products/{$p['id']}/stock") ?>" style="display: inline-flex; align-items: center; gap: 4px;">
                                            <?= csrf_field() ?>
                                            <input type="number" name="stock_quantity" value="<?= (int)$p['stock_quantity'] ?>" style="width: 55px; padding: 3px 5px; background: var(--bg-main); border: 1px solid var(--border-color); color: var(--text-main); font-size: 12px; text-align: center; border-radius: 4px;" title="Update stock quantity">
                                            <button type="submit" style="background: none; border: none; cursor: pointer; color: var(--text-dim);" title="Save Stock">
                                                &#10003;
                                            </button>
                                        </form>

                                        <div style="margin-top: 4px;">
                                            <?php if ($p['stock_quantity'] <= 0): ?>
                                                <span class="badge badge-danger">Out of Stock</span>
                                            <?php elseif ($p['stock_quantity'] <= ($p['low_stock_threshold'] ?? 5)): ?>
                                                <span class="badge badge-warning">Low (<?= (int)$p['stock_quantity'] ?>)</span>
                                            <?php else: ?>
                                                <span class="badge badge-active"><?= (int)$p['stock_quantity'] ?> in stock</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if ($p['status'] === 'active'): ?>
                                            <span class="badge badge-active">Active</span>
                                        <?php elseif ($p['status'] === 'draft'): ?>
                                            <span class="badge badge-warning">Draft</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactive"><?= e(ucfirst($p['status'])) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                            <a href="<?= base_url("/admin/products/{$p['id']}/edit") ?>" class="btn-outline-primary btn-sm" title="Edit Product">
                                                Edit
                                            </a>
                                            <form method="POST" action="<?= base_url("/admin/products/{$p['id']}/delete") ?>" onsubmit="return confirm('Are you sure you want to delete \'<?= e(addslashes($p['name'])) ?>\'? All attached variants and images will be permanently removed.');" style="display: inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-outline-danger btn-sm" title="Delete Product">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($products['last_page'] > 1): ?>
                <div class="pagination-wrapper">
                    <div style="font-size: 12px; color: var(--text-dim);">
                        Showing page <?= $products['page'] ?> of <?= $products['last_page'] ?> (<?= $products['total'] ?> total)
                    </div>
                    <ul class="pagination">
                        <?php
                        $query = $_GET;
                        for ($i = 1; $i <= $products['last_page']; $i++):
                            $query['page'] = $i;
                            $pageUrl = base_url('/admin/products?' . http_build_query($query));
                        ?>
                            <li class="page-item <?= $i === $products['page'] ? 'active' : '' ?>">
                                <a href="<?= $pageUrl ?>" class="page-link">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>

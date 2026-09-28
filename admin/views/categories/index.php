<?php
$pageTitle = 'Category Management';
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

    <!-- Action & Search Bar -->
    <div class="filter-bar">
        <form method="GET" action="<?= base_url('/admin/categories') ?>" class="filter-group">
            <input type="text" name="search" value="<?= e($search ?? '') ?>" placeholder="Search categories..." class="form-input" style="width: 260px; padding: 8px 12px;">
            <button type="submit" class="btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <span>Search</span>
            </button>
            <?php if (!empty($search)): ?>
                <a href="<?= base_url('/admin/categories') ?>" class="btn-secondary btn-sm" style="color: var(--text-dim);">Clear</a>
            <?php endif; ?>
        </form>

        <div class="page-actions">
            <a href="<?= base_url('/admin/categories/create') ?>" class="btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Add Category</span>
            </a>
        </div>
    </div>

    <!-- Category List Card -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">All Categories (<?= (int)$categories['total'] ?>)</h2>
        </div>
        <div class="card-body">
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Image</th>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th style="text-align: center;">Products</th>
                            <th style="text-align: center;">Sort</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: right; width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories['data'])): ?>
                            <tr>
                                <td colspan="7" class="empty-state">
                                    No categories found. Click "Add Category" to create your first food category.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories['data'] as $cat): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($cat['image'])): ?>
                                            <img src="<?= upload_url($cat['image']) ?>" alt="<?= e($cat['name']) ?>" class="table-img">
                                        <?php else: ?>
                                            <div class="table-img-placeholder">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                    <polyline points="21 15 16 10 5 21"></polyline>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-main);"><?= e($cat['name']) ?></div>
                                        <?php if (!empty($cat['description'])): ?>
                                            <div style="font-size: 11px; color: var(--text-dim); max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                <?= e($cat['description']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <code style="font-size: 11px; color: #93c5fd; background: rgba(59, 130, 246, 0.1); padding: 2px 6px; border-radius: 4px;">
                                            <?= e($cat['slug']) ?>
                                        </code>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge badge-info">
                                            <?= (int)($cat['products_count'] ?? 0) ?> items
                                        </span>
                                    </td>
                                    <td style="text-align: center; color: var(--text-muted); font-size: 12px;">
                                        <?= (int)$cat['sort_order'] ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <form method="POST" action="<?= base_url("/admin/categories/{$cat['id']}/toggle") ?>" style="display: inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" style="background: none; border: none; cursor: pointer;" title="Click to toggle status">
                                                <?php if ($cat['is_active']): ?>
                                                    <span class="badge badge-active">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-inactive">Inactive</span>
                                                <?php endif; ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                            <a href="<?= base_url("/admin/categories/{$cat['id']}/edit") ?>" class="btn-outline-primary btn-sm" title="Edit Category">
                                                Edit
                                            </a>
                                            <form method="POST" action="<?= base_url("/admin/categories/{$cat['id']}/delete") ?>" onsubmit="return confirm('Are you sure you want to delete this category? Products in this category will remain, but will be uncategorized.');" style="display: inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-outline-danger btn-sm" title="Delete Category">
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
            <?php if ($categories['last_page'] > 1): ?>
                <div class="pagination-wrapper">
                    <div style="font-size: 12px; color: var(--text-dim);">
                        Showing page <?= $categories['page'] ?> of <?= $categories['last_page'] ?> (<?= $categories['total'] ?> total)
                    </div>
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $categories['last_page']; $i++): ?>
                            <li class="page-item <?= $i === $categories['page'] ? 'active' : '' ?>">
                                <a href="<?= base_url('/admin/categories?page=' . $i . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>" class="page-link">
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

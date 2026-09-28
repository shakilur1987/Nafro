<?php
$pageTitle = 'Dashboard Overview';
require __DIR__ . '/layouts/header.php';
?>

<div class="admin-content">
    <!-- Flash Messages -->
    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success alert-auto-dismiss">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div><?= e($flashSuccess) ?></div>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="alert alert-danger alert-auto-dismiss">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div><?= e($flashError) ?></div>
        </div>
    <?php endif; ?>

    <!-- Phase 2 Status Notice -->
    <div style="background: rgba(21, 128, 61, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: gap;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 8px #22c55e;"></div>
            <div style="font-size: 13px; color: #bbf7d0;">
                <strong>Phase 2 Active:</strong> Admin Authentication &amp; Live Dashboard telemetry operating on Hostinger PDO schema.
            </div>
        </div>
        <div style="font-size: 11px; color: #86efac; font-family: monospace;">
            Session ID: <?= substr(session_id(), 0, 8) ?>... (HttpOnly / SameSite)
        </div>
    </div>

    <!-- 6 Primary Statistics Cards -->
    <div class="stats-grid">
        <!-- 1. Total Products -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Products</span>
                <span class="stat-value"><?= number_format($stats['total_products']) ?></span>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
            </div>
        </div>

        <!-- 2. Total Orders -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Orders</span>
                <span class="stat-value"><?= number_format($stats['total_orders']) ?></span>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
        </div>

        <!-- 3. Pending Orders -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Pending Orders</span>
                <span class="stat-value" style="color: #fde047;"><?= number_format($stats['pending_orders']) ?></span>
            </div>
            <div class="stat-icon stat-icon-amber">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
        </div>

        <!-- 4. Today's Orders -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Today's Orders</span>
                <span class="stat-value"><?= number_format($stats['today_orders']) ?></span>
            </div>
            <div class="stat-icon stat-icon-blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
        </div>

        <!-- 5. Today's Sales -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Today's Sales</span>
                <span class="stat-value" style="color: #4ade80;"><?= format_bdt($stats['today_sales']) ?></span>
            </div>
            <div class="stat-icon stat-icon-green">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
        </div>

        <!-- 6. Low Stock Products -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Low Stock (≤5)</span>
                <span class="stat-value" style="color: <?= $stats['low_stock_count'] > 0 ? '#f87171' : 'var(--text-muted)' ?>;">
                    <?= number_format($stats['low_stock_count']) ?>
                </span>
            </div>
            <div class="stat-icon stat-icon-red">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Section (Recent Orders & Low Stock Telemetry) -->
    <div class="dashboard-grid">
        <!-- 7. Recent Orders Table -->
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Recent Customer Orders</h2>
                <span style="font-size: 11px; color: var(--text-dim);">Live Database Query</span>
            </div>
            <div class="card-body">
                <?php if (empty($stats['recent_orders'])): ?>
                    <div class="empty-state">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-dim); margin-bottom: 8px;">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <p>No customer orders placed yet.</p>
                        <span style="font-size: 11px; color: var(--text-dim);">
                            Orders created during Phase 6 &amp; 7 checkout will appear here in real-time.
                        </span>
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['recent_orders'] as $order): ?>
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 600; color: #38bdf8;">
                                            #<?= e($order['order_number']) ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 500;"><?= e($order['customer_name']) ?></div>
                                            <div style="font-size: 11px; color: var(--text-dim);"><?= e($order['customer_phone']) ?></div>
                                        </td>
                                        <td style="font-weight: 600; font-family: monospace;">
                                            <?= format_bdt($order['total_amount']) ?>
                                        </td>
                                        <td>
                                            <span style="text-transform: uppercase; font-size: 10px; font-weight: 600;">
                                                <?= e($order['payment_method']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-pill status-<?= e($order['order_status']) ?>">
                                                <?= e($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td style="font-size: 11px; color: var(--text-muted);">
                                            <?= date('M d, H:i', strtotime($order['created_at'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Low Stock Items Watchlist -->
        <div class="content-card">
            <div class="card-header">
                <h2 class="card-title">Low Stock Alert</h2>
                <span style="font-size: 11px; color: var(--text-dim);">Threshold &le; 5</span>
            </div>
            <div class="card-body">
                <?php if (empty($stats['low_stock_items'])): ?>
                    <div class="empty-state">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-light); margin-bottom: 8px;">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <p style="color: #86efac; font-weight: 500;">Inventory Healthy</p>
                        <span style="font-size: 11px; color: var(--text-dim);">
                            No products are currently under the low stock threshold.
                        </span>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['low_stock_items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500; font-size: 12px;"><?= e($item['name']) ?></div>
                                        <div style="font-size: 10px; color: var(--text-dim); font-family: monospace;">SKU: <?= e($item['sku']) ?></div>
                                    </td>
                                    <td>
                                        <span style="color: #f87171; font-weight: bold; font-family: monospace;">
                                            <?= (int)$item['stock_quantity'] ?> units
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>

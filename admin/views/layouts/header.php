<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin Dashboard') ?> - <?= e(config('app_name', 'Shuddho Bazar')) ?></title>
    <link rel="stylesheet" href="<?= asset('css/admin.css', true) ?>">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Navigation -->
        <?php require __DIR__ . '/sidebar.php'; ?>

        <!-- Mobile Drawer Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Workspace -->
        <div class="admin-main">
            <!-- Top Admin Header Bar -->
            <header class="admin-header">
                <div class="header-left">
                    <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Menu">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1 class="page-title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
                </div>

                <div class="header-right">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="user-role-badge">
                            <?= e($currentUser['role'] ?? 'Admin') ?>
                        </span>
                        <span style="font-size: 13px; font-weight: 600; color: var(--text-main);" class="d-none-sm">
                            <?= e($currentUser['name'] ?? 'Admin') ?>
                        </span>
                    </div>

                    <form action="<?= base_url('/admin/logout') ?>" method="POST" class="logout-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-logout" title="Sign out of Admin">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

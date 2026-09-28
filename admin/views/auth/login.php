<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= e(config('app_name', 'Shuddho Bazar')) ?></title>
    <link rel="stylesheet" href="<?= asset('css/admin.css', true) ?>">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-logo-badge">SB</div>
                <h1 class="auth-title">Admin Authentication</h1>
                <p class="auth-subtitle">Shuddho Food &amp; Grocery Management Portal</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div><?= e($error) ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <div><?= e($success) ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/admin/login') ?>" method="POST" class="auth-form" autocomplete="off">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username_or_email" class="form-label">Email or Username</label>
                    <input 
                        type="text" 
                        id="username_or_email" 
                        name="username_or_email" 
                        class="form-input" 
                        required 
                        autofocus 
                        placeholder="admin@shuddhobazar.com"
                        value="<?= e($_POST['username_or_email'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        required 
                        placeholder="••••••••••••"
                    >
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Secure Admin Login
                </button>
            </form>

            <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--border-color); text-align: center;">
                <p style="font-size: 11px; color: var(--text-dim);">
                    Protected by HMAC CSRF token &amp; Rate-Limiting Brute-Force Safeguard.
                </p>
                <div style="margin-top: 10px;">
                    <a href="<?= base_url('/') ?>" style="color: var(--text-muted); font-size: 12px; text-decoration: none;">
                        &larr; Return to Public Storefront
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

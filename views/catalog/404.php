<?php
/**
 * Public 404 Not Found Page with SEO Meta
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */
use App\Services\SeoService;
?>
<!DOCTYPE html>
<html lang="bn-BD">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php SeoService::renderHead($seoData); ?>
    <style>
        :root {
            --primary: #15803d;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --radius: 8px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .error-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 48px;
            max-width: 520px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .error-code {
            font-size: 64px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 16px;
        }
        .error-title { font-size: 22px; font-weight: 700; margin-bottom: 12px; }
        .error-msg { font-size: 15px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.6; }
        .btn-home {
            display: inline-block;
            background: var(--primary);
            color: #ffffff;
            padding: 10px 24px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-home:hover { background: #166534; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code">404</div>
        <h1 class="error-title"><?= e($title ?? 'Page Not Found') ?></h1>
        <p class="error-msg"><?= e($message ?? 'The page or item you requested does not exist or has been relocated.') ?></p>
        <a href="<?= base_url('/') ?>" class="btn-home">&larr; Return to Home</a>
    </div>
</body>
</html>

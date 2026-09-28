<?php
/**
 * Admin Authentication & Authorization Middleware
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Verifies that the current request has an active, valid admin session.
 * Enforces Role-Based Access Control (RBAC) across super_admin, admin, and manager.
 */

namespace App\Middleware;

use App\Services\AuthService;
use Exception;

class AdminAuthMiddleware
{
    /**
     * Enforce authentication and optional role restrictions
     * 
     * @param string|array|null $allowedRoles
     * @return bool
     * @throws Exception
     */
    public static function handle($allowedRoles = null): bool
    {
        if (!AuthService::check()) {
            if (is_post() || (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))) {
                json_response([
                    'success' => false,
                    'error' => 'Unauthenticated admin request. Please log in.'
                ], 401);
            }

            session_flash('error', 'You must log in to access the administration dashboard.');
            redirect('/admin/login');
            exit;
        }

        // Check Role-Based Access Control if specified
        if ($allowedRoles !== null) {
            $allowedRoles = (array)$allowedRoles;
            if (!AuthService::hasRole($allowedRoles)) {
                http_response_code(403);

                $currentUser = AuthService::user();
                $currentRole = $currentUser['role'] ?? 'unknown';

                ?>
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <title>403 - Forbidden Access</title>
                    <style>
                        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
                        .card { background: #1e293b; padding: 36px; border-radius: 12px; border: 1px solid #334155; max-width: 500px; text-align: center; }
                        h1 { color: #f87171; font-size: 24px; margin-bottom: 8px; }
                        p { color: #94a3b8; font-size: 14px; margin-bottom: 24px; line-height: 1.6; }
                        .btn { background: #15803d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: 600; font-size: 14px; }
                    </style>
                </head>
                <body>
                    <div class="card">
                        <h1>403 - Access Denied</h1>
                        <p>Your current role (<strong><?= htmlspecialchars($currentRole) ?></strong>) does not have authorization to access this area.</p>
                        <a href="<?= base_url('/admin/dashboard') ?>" class="btn">Return to Dashboard</a>
                    </div>
                </body>
                </html>
                <?php
                exit;
            }
        }

        return true;
    }
}

<?php
/**
 * Admin SEO & Tracking Settings Controller
 * Shuddho Pure Bangladeshi Food E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Middleware\AdminAuthMiddleware;
use App\Services\SeoService;
use App\Services\ImageUploader;
use Exception;

class SeoController
{
    public function __construct()
    {
        AdminAuthMiddleware::handle();
    }

    /**
     * Display SEO Settings Management Interface
     */
    public function index(): void
    {
        $settings = SeoService::getAllSettings();

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/seo/index.php';
    }

    /**
     * Save / Update SEO Settings
     */
    public function update(): void
    {
        $payload = [
            // General Site SEO
            'site_name' => trim($_POST['site_name'] ?? 'Shuddho Bazar'),
            'site_title' => trim($_POST['site_title'] ?? ''),
            'site_description' => trim($_POST['site_description'] ?? ''),
            'default_keywords' => trim($_POST['default_keywords'] ?? ''),
            'canonical_base_url' => trim($_POST['canonical_base_url'] ?? ''),
            'default_robots_policy' => trim($_POST['default_robots_policy'] ?? 'index, follow'),

            // Tracking & Verification
            'google_search_console_code' => trim($_POST['google_search_console_code'] ?? ''),
            'google_analytics_id' => strtoupper(trim($_POST['google_analytics_id'] ?? '')),
            'facebook_pixel_id' => trim($_POST['facebook_pixel_id'] ?? ''),

            // Organization Structured Data
            'organization_name' => trim($_POST['organization_name'] ?? ''),
            'support_phone' => trim($_POST['support_phone'] ?? ''),
            'support_email' => trim($_POST['support_email'] ?? ''),
            'company_address' => trim($_POST['company_address'] ?? ''),

            // Social Profiles
            'facebook_page_url' => trim($_POST['facebook_page_url'] ?? ''),
            'instagram_url' => trim($_POST['instagram_url'] ?? ''),
            'youtube_url' => trim($_POST['youtube_url'] ?? ''),
        ];

        // Validate GA4 ID format if provided
        if (!empty($payload['google_analytics_id'])) {
            if (!preg_match('/^G-[A-Za-z0-9]+$/', $payload['google_analytics_id'])) {
                session_flash('error', 'Google Analytics Measurement ID must be in the format G-XXXXXXXXXX.');
                redirect('/admin/seo');
                return;
            }
        }

        // Validate Facebook Pixel ID format if provided
        if (!empty($payload['facebook_pixel_id'])) {
            if (!preg_match('/^[0-9]+$/', $payload['facebook_pixel_id'])) {
                session_flash('error', 'Facebook Pixel ID must be numeric.');
                redirect('/admin/seo');
                return;
            }
        }

        // Validate Canonical URL format if provided
        if (!empty($payload['canonical_base_url'])) {
            if (!filter_var($payload['canonical_base_url'], FILTER_VALIDATE_URL)) {
                session_flash('error', 'Canonical Base URL must be a valid URL (e.g. https://yourdomain.com).');
                redirect('/admin/seo');
                return;
            }
            $payload['canonical_base_url'] = rtrim($payload['canonical_base_url'], '/');
        }

        // Handle Default OG Image Upload
        if (!empty($_FILES['default_og_image']['name'])) {
            $upload = ImageUploader::upload($_FILES['default_og_image'], 'seo', 1200, 630);
            if ($upload['success']) {
                $payload['default_og_image'] = $upload['path'];
            } else {
                session_flash('error', 'OG Image upload failed: ' . $upload['error']);
                redirect('/admin/seo');
                return;
            }
        }

        // Handle Organization Logo Upload
        if (!empty($_FILES['organization_logo']['name'])) {
            $upload = ImageUploader::upload($_FILES['organization_logo'], 'seo', 500, 500);
            if ($upload['success']) {
                $payload['organization_logo'] = $upload['path'];
            } else {
                session_flash('error', 'Logo upload failed: ' . $upload['error']);
                redirect('/admin/seo');
                return;
            }
        }

        $saved = SeoService::saveSettings($payload);

        if ($saved) {
            session_flash('success', 'SEO, social cards, and verification settings saved successfully.');
        } else {
            session_flash('error', 'Failed to save settings. Please verify database connection.');
        }

        redirect('/admin/seo');
    }
}

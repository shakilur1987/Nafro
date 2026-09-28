<?php
/**
 * Admin Brand Management Controller
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Middleware\AdminAuthMiddleware;
use App\Models\Brand;
use App\Services\ImageUploader;
use Exception;

class BrandController
{
    public function __construct()
    {
        AdminAuthMiddleware::handle();
    }

    /**
     * Display brand listing
     */
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');
        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        try {
            $brands = Brand::paginate($page, 15, $search ?: null);
        } catch (Exception $e) {
            $brands = ['data' => [], 'total' => 0, 'page' => 1, 'per_page' => 15, 'last_page' => 1];
            if (empty($flashError)) {
                $flashError = "Notice: Brands will load once MySQL is configured in config/config.php.";
            }
        }

        require dirname(__DIR__, 3) . '/admin/views/brands/index.php';
    }

    /**
     * Show form to create new brand
     */
    public function create(): void
    {
        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/brands/create.php';
    }

    /**
     * Store newly created brand
     */
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            session_flash('error', 'Brand name is required.');
            redirect('/admin/brands/create');
            return;
        }

        $logoPath = null;
        if (!empty($_FILES['logo']['name'])) {
            $upload = ImageUploader::upload($_FILES['logo'], 'brands', 600, 600);
            if ($upload['success']) {
                $logoPath = $upload['path'];
            } else {
                session_flash('error', 'Logo upload failed: ' . $upload['error']);
                redirect('/admin/brands/create');
                return;
            }
        }

        try {
            Brand::create([
                'name' => $name,
                'slug' => $slug ?: slugify($name),
                'logo' => $logoPath,
                'description' => $description,
                'website' => $website ?: null,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);

            session_flash('success', "Brand '{$name}' created successfully.");
            redirect('/admin/brands');
        } catch (Exception $e) {
            session_flash('error', 'Failed to create brand: ' . $e->getMessage());
            redirect('/admin/brands/create');
        }
    }

    /**
     * Show edit form for brand
     */
    public function edit(int $id): void
    {
        $brand = Brand::find($id);
        if (!$brand) {
            session_flash('error', 'Brand not found.');
            redirect('/admin/brands');
            return;
        }

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/brands/edit.php';
    }

    /**
     * Update existing brand
     */
    public function update(int $id): void
    {
        $brand = Brand::find($id);
        if (!$brand) {
            session_flash('error', 'Brand not found.');
            redirect('/admin/brands');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            session_flash('error', 'Brand name is required.');
            redirect("/admin/brands/{$id}/edit");
            return;
        }

        $logoPath = $brand['logo'];

        // Handle logo removal
        if (!empty($_POST['remove_logo']) && $logoPath) {
            ImageUploader::delete($logoPath);
            $logoPath = null;
        }

        // Handle new logo upload
        if (!empty($_FILES['logo']['name'])) {
            $upload = ImageUploader::upload($_FILES['logo'], 'brands', 600, 600);
            if ($upload['success']) {
                if ($logoPath) {
                    ImageUploader::delete($logoPath);
                }
                $logoPath = $upload['path'];
            } else {
                session_flash('error', 'Logo upload failed: ' . $upload['error']);
                redirect("/admin/brands/{$id}/edit");
                return;
            }
        }

        try {
            Brand::update($id, [
                'name' => $name,
                'slug' => $slug ?: slugify($name),
                'logo' => $logoPath,
                'description' => $description,
                'website' => $website ?: null,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);

            session_flash('success', "Brand '{$name}' updated successfully.");
            redirect('/admin/brands');
        } catch (Exception $e) {
            session_flash('error', 'Failed to update brand: ' . $e->getMessage());
            redirect("/admin/brands/{$id}/edit");
        }
    }

    /**
     * Delete brand
     */
    public function delete(int $id): void
    {
        $brand = Brand::find($id);
        if (!$brand) {
            session_flash('error', 'Brand not found.');
            redirect('/admin/brands');
            return;
        }

        try {
            if (!empty($brand['logo'])) {
                ImageUploader::delete($brand['logo']);
            }
            Brand::delete($id);
            session_flash('success', "Brand '{$brand['name']}' deleted successfully.");
        } catch (Exception $e) {
            session_flash('error', 'Failed to delete brand: ' . $e->getMessage());
        }

        redirect('/admin/brands');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggleStatus(int $id): void
    {
        $brand = Brand::find($id);
        if ($brand) {
            $newStatus = $brand['is_active'] ? 0 : 1;
            Brand::update($id, array_merge($brand, ['is_active' => $newStatus]));
            session_flash('success', "Brand status updated to " . ($newStatus ? 'Active' : 'Inactive') . ".");
        }
        redirect('/admin/brands');
    }
}

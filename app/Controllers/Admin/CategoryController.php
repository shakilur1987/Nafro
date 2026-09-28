<?php
/**
 * Admin Category Management Controller
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Middleware\AdminAuthMiddleware;
use App\Models\Category;
use App\Services\ImageUploader;
use Exception;

class CategoryController
{
    public function __construct()
    {
        AdminAuthMiddleware::handle();
    }

    /**
     * Display category listing
     */
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');
        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        try {
            $categories = Category::paginate($page, 15, $search ?: null);
        } catch (Exception $e) {
            $categories = ['data' => [], 'total' => 0, 'page' => 1, 'per_page' => 15, 'last_page' => 1];
            if (empty($flashError)) {
                $flashError = "Notice: Categories will load once MySQL is configured in config/config.php.";
            }
        }

        require dirname(__DIR__, 3) . '/admin/views/categories/index.php';
    }

    /**
     * Show form to create new category
     */
    public function create(): void
    {
        try {
            $categories = Category::all();
        } catch (Exception $e) {
            $categories = [];
        }

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/categories/create.php';
    }

    /**
     * Store newly created category
     */
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $metaTitle = trim($_POST['meta_title'] ?? '');
        $metaDescription = trim($_POST['meta_description'] ?? '');

        if (empty($name)) {
            session_flash('error', 'Category name is required.');
            redirect('/admin/categories/create');
            return;
        }

        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = ImageUploader::upload($_FILES['image'], 'categories', 800, 800);
            if ($upload['success']) {
                $imagePath = $upload['path'];
            } else {
                session_flash('error', 'Image upload failed: ' . $upload['error']);
                redirect('/admin/categories/create');
                return;
            }
        }

        try {
            Category::create([
                'parent_id' => $parentId,
                'name' => $name,
                'slug' => $slug ?: slugify($name),
                'description' => $description,
                'image' => $imagePath,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
            ]);

            session_flash('success', "Category '{$name}' created successfully.");
            redirect('/admin/categories');
        } catch (Exception $e) {
            session_flash('error', 'Failed to create category: ' . $e->getMessage());
            redirect('/admin/categories/create');
        }
    }

    /**
     * Show edit form for category
     */
    public function edit(int $id): void
    {
        $category = Category::find($id);
        if (!$category) {
            session_flash('error', 'Category not found.');
            redirect('/admin/categories');
            return;
        }

        $categories = Category::all();
        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/categories/edit.php';
    }

    /**
     * Update existing category
     */
    public function update(int $id): void
    {
        $category = Category::find($id);
        if (!$category) {
            session_flash('error', 'Category not found.');
            redirect('/admin/categories');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $metaTitle = trim($_POST['meta_title'] ?? '');
        $metaDescription = trim($_POST['meta_description'] ?? '');

        if (empty($name)) {
            session_flash('error', 'Category name is required.');
            redirect("/admin/categories/{$id}/edit");
            return;
        }

        $imagePath = $category['image'];

        // Handle image removal request
        if (!empty($_POST['remove_image']) && $imagePath) {
            ImageUploader::delete($imagePath);
            $imagePath = null;
        }

        // Handle new image upload
        if (!empty($_FILES['image']['name'])) {
            $upload = ImageUploader::upload($_FILES['image'], 'categories', 800, 800);
            if ($upload['success']) {
                if ($imagePath) {
                    ImageUploader::delete($imagePath);
                }
                $imagePath = $upload['path'];
            } else {
                session_flash('error', 'Image upload failed: ' . $upload['error']);
                redirect("/admin/categories/{$id}/edit");
                return;
            }
        }

        try {
            Category::update($id, [
                'parent_id' => $parentId !== $id ? $parentId : null,
                'name' => $name,
                'slug' => $slug ?: slugify($name),
                'description' => $description,
                'image' => $imagePath,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
            ]);

            session_flash('success', "Category '{$name}' updated successfully.");
            redirect('/admin/categories');
        } catch (Exception $e) {
            session_flash('error', 'Failed to update category: ' . $e->getMessage());
            redirect("/admin/categories/{$id}/edit");
        }
    }

    /**
     * Delete category
     */
    public function delete(int $id): void
    {
        $category = Category::find($id);
        if (!$category) {
            session_flash('error', 'Category not found.');
            redirect('/admin/categories');
            return;
        }

        try {
            if (!empty($category['image'])) {
                ImageUploader::delete($category['image']);
            }
            Category::delete($id);
            session_flash('success', "Category '{$category['name']}' deleted successfully.");
        } catch (Exception $e) {
            session_flash('error', 'Failed to delete category: ' . $e->getMessage());
        }

        redirect('/admin/categories');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggleStatus(int $id): void
    {
        $category = Category::find($id);
        if ($category) {
            $newStatus = $category['is_active'] ? 0 : 1;
            Category::update($id, array_merge($category, ['is_active' => $newStatus]));
            session_flash('success', "Category status updated to " . ($newStatus ? 'Active' : 'Inactive') . ".");
        }
        redirect('/admin/categories');
    }
}

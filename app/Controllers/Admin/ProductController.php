<?php
/**
 * Admin Product Management Controller
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Middleware\AdminAuthMiddleware;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Services\ImageUploader;
use Exception;

class ProductController
{
    public function __construct()
    {
        AdminAuthMiddleware::handle();
    }

    /**
     * Display product listing with multi-parameter filtering
     */
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'category_id' => !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null,
            'brand_id' => !empty($_GET['brand_id']) ? (int)$_GET['brand_id'] : null,
            'status' => !empty($_GET['status']) ? trim($_GET['status']) : null,
            'stock_status' => !empty($_GET['stock_status']) ? trim($_GET['stock_status']) : null,
            'low_stock' => !empty($_GET['low_stock']),
        ];

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        try {
            $products = Product::paginate($page, 15, $filters);
            $categories = Category::all();
            $brands = Brand::all();
        } catch (Exception $e) {
            $products = ['data' => [], 'total' => 0, 'page' => 1, 'per_page' => 15, 'last_page' => 1];
            $categories = [];
            $brands = [];
            if (empty($flashError)) {
                $flashError = "Notice: Catalog inventory will load once MySQL is configured in config/config.php.";
            }
        }

        require dirname(__DIR__, 3) . '/admin/views/products/index.php';
    }

    /**
     * Show form to create new product
     */
    public function create(): void
    {
        try {
            $categories = Category::all();
            $brands = Brand::all();
        } catch (Exception $e) {
            $categories = [];
            $brands = [];
        }

        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/products/create.php';
    }

    /**
     * Store newly created product
     */
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $regularPrice = (float)($_POST['regular_price'] ?? 0);
        $discountPrice = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
        $stockStatus = trim($_POST['stock_status'] ?? ($stockQuantity > 0 ? 'in_stock' : 'out_of_stock'));

        if (empty($name)) {
            session_flash('error', 'Product name is required.');
            redirect('/admin/products/create');
            return;
        }

        if ($regularPrice <= 0) {
            session_flash('error', 'Product regular price must be greater than zero.');
            redirect('/admin/products/create');
            return;
        }

        try {
            $productId = Product::create([
                'name' => $name,
                'slug' => trim($_POST['slug'] ?? ''),
                'sku' => trim($_POST['sku'] ?? ''),
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'short_description' => trim($_POST['short_description'] ?? ''),
                'full_description' => trim($_POST['full_description'] ?? ''),
                'regular_price' => $regularPrice,
                'discount_price' => $discountPrice,
                'stock_quantity' => $stockQuantity,
                'stock_status' => $stockStatus,
                'weight' => trim($_POST['weight'] ?? ''),
                'unit' => trim($_POST['unit'] ?? 'kg'),
                'status' => trim($_POST['status'] ?? 'active'),
                'low_stock_threshold' => (int)($_POST['low_stock_threshold'] ?? 5),
                'is_featured' => !empty($_POST['is_featured']),
                'is_best_seller' => !empty($_POST['is_best_seller']),
                'is_new' => isset($_POST['is_new']) ? (int)$_POST['is_new'] : 1,
                'tags' => trim($_POST['tags'] ?? ''),
                'seo_title' => trim($_POST['seo_title'] ?? ''),
                'seo_description' => trim($_POST['seo_description'] ?? ''),
            ]);

            // Handle primary thumbnail / uploaded gallery images
            $this->processUploadedImages($productId);

            // Handle Product Variants if submitted
            if (!empty($_POST['variants']) && is_array($_POST['variants'])) {
                ProductVariant::syncForProduct($productId, $_POST['variants']);
            }

            session_flash('success', "Product '{$name}' created successfully.");
            redirect('/admin/products');
        } catch (Exception $e) {
            session_flash('error', 'Failed to create product: ' . $e->getMessage());
            redirect('/admin/products/create');
        }
    }

    /**
     * Show edit form for product
     */
    public function edit(int $id): void
    {
        $product = Product::find($id, true);
        if (!$product) {
            session_flash('error', 'Product not found.');
            redirect('/admin/products');
            return;
        }

        $categories = Category::all();
        $brands = Brand::all();
        $flashSuccess = session_flash('success');
        $flashError = session_flash('error');

        require dirname(__DIR__, 3) . '/admin/views/products/edit.php';
    }

    /**
     * Update existing product
     */
    public function update(int $id): void
    {
        $product = Product::find($id, false);
        if (!$product) {
            session_flash('error', 'Product not found.');
            redirect('/admin/products');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $brandId = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
        $regularPrice = (float)($_POST['regular_price'] ?? 0);
        $discountPrice = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
        $stockStatus = trim($_POST['stock_status'] ?? ($stockQuantity > 0 ? 'in_stock' : 'out_of_stock'));

        if (empty($name)) {
            session_flash('error', 'Product name is required.');
            redirect("/admin/products/{$id}/edit");
            return;
        }

        if ($regularPrice <= 0) {
            session_flash('error', 'Product regular price must be greater than zero.');
            redirect("/admin/products/{$id}/edit");
            return;
        }

        try {
            Product::update($id, [
                'name' => $name,
                'slug' => trim($_POST['slug'] ?? ''),
                'sku' => trim($_POST['sku'] ?? ''),
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'short_description' => trim($_POST['short_description'] ?? ''),
                'full_description' => trim($_POST['full_description'] ?? ''),
                'regular_price' => $regularPrice,
                'discount_price' => $discountPrice,
                'stock_quantity' => $stockQuantity,
                'stock_status' => $stockStatus,
                'weight' => trim($_POST['weight'] ?? ''),
                'unit' => trim($_POST['unit'] ?? 'kg'),
                'status' => trim($_POST['status'] ?? 'active'),
                'low_stock_threshold' => (int)($_POST['low_stock_threshold'] ?? 5),
                'is_featured' => !empty($_POST['is_featured']),
                'is_best_seller' => !empty($_POST['is_best_seller']),
                'is_new' => isset($_POST['is_new']) ? (int)$_POST['is_new'] : 1,
                'tags' => trim($_POST['tags'] ?? ''),
                'seo_title' => trim($_POST['seo_title'] ?? ''),
                'seo_description' => trim($_POST['seo_description'] ?? ''),
            ]);

            // Handle newly uploaded images
            $this->processUploadedImages($id);

            // Handle Product Variants sync
            $variants = !empty($_POST['variants']) && is_array($_POST['variants']) ? $_POST['variants'] : [];
            ProductVariant::syncForProduct($id, $variants);

            session_flash('success', "Product '{$name}' updated successfully.");
            redirect("/admin/products/{$id}/edit");
        } catch (Exception $e) {
            session_flash('error', 'Failed to update product: ' . $e->getMessage());
            redirect("/admin/products/{$id}/edit");
        }
    }

    /**
     * Delete product
     */
    public function delete(int $id): void
    {
        $product = Product::find($id, false);
        if (!$product) {
            session_flash('error', 'Product not found.');
            redirect('/admin/products');
            return;
        }

        try {
            Product::delete($id);
            session_flash('success', "Product '{$product['name']}' deleted successfully.");
        } catch (Exception $e) {
            session_flash('error', 'Failed to delete product: ' . $e->getMessage());
        }

        redirect('/admin/products');
    }

    /**
     * Delete a single product image
     */
    public function deleteImage(int $imageId): void
    {
        $image = ProductImage::find($imageId);
        if ($image) {
            $productId = (int)$image['product_id'];
            ProductImage::delete($imageId);
            session_flash('success', 'Image removed successfully.');
            redirect("/admin/products/{$productId}/edit");
            return;
        }

        session_flash('error', 'Image not found.');
        redirect('/admin/products');
    }

    /**
     * Set a product image as the primary thumbnail
     */
    public function setThumbnail(int $imageId): void
    {
        $image = ProductImage::find($imageId);
        if ($image) {
            $productId = (int)$image['product_id'];
            ProductImage::setThumbnail($imageId, $productId);
            session_flash('success', 'Primary thumbnail updated.');
            redirect("/admin/products/{$productId}/edit");
            return;
        }

        session_flash('error', 'Image not found.');
        redirect('/admin/products');
    }

    /**
     * Quick stock & status update from listing or AJAX
     */
    public function updateStock(int $id): void
    {
        $quantity = (int)($_POST['stock_quantity'] ?? 0);
        $status = !empty($_POST['stock_status']) ? trim($_POST['stock_status']) : ($quantity > 0 ? 'in_stock' : 'out_of_stock');

        Product::updateStock($id, $quantity, $status);
        session_flash('success', 'Stock updated successfully.');
        redirect($_SERVER['HTTP_REFERER'] ?? '/admin/products');
    }

    /**
     * Process multiple uploaded images for a product
     */
    private function processUploadedImages(int $productId): void
    {
        if (empty($_FILES['images']) || !is_array($_FILES['images']['name'])) {
            return;
        }

        $files = $_FILES['images'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if (empty($files['name'][$i]) || $files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $singleFile = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];

            $upload = ImageUploader::upload($singleFile, 'products', 1200, 1200);
            if ($upload['success']) {
                ProductImage::add($productId, $upload['path'], null, false, $i);
            }
        }
    }
}

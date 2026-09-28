<?php
/**
 * Product Model
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

class Product
{
    /**
     * Get all active products
     */
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = "
            SELECT p.*, c.name AS category_name, b.name AS brand_name 
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
        ";
        if ($activeOnly) {
            $sql .= " WHERE p.status = 'active'";
        }
        $sql .= " ORDER BY p.id DESC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Paginate products with extensive search and filtering
     */
    public static function paginate(int $page = 1, int $perPage = 15, array $filters = []): array
    {
        $pdo = Database::getConnection();
        $offset = max(0, ($page - 1) * $perPage);
        $params = [];
        $where = [];

        // Search by name, SKU, tags
        if (!empty($filters['search'])) {
            $where[] = "(p.name LIKE :search OR p.sku LIKE :search OR p.slug LIKE :search OR p.tags LIKE :search)";
            $params[':search'] = '%' . trim($filters['search']) . '%';
        }

        // Filter by category
        if (!empty($filters['category_id'])) {
            $where[] = "p.category_id = :cat_id";
            $params[':cat_id'] = (int)$filters['category_id'];
        }

        // Filter by brand
        if (!empty($filters['brand_id'])) {
            $where[] = "p.brand_id = :brand_id";
            $params[':brand_id'] = (int)$filters['brand_id'];
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $where[] = "p.status = :status";
            $params[':status'] = $filters['status'];
        }

        // Filter by stock status
        if (!empty($filters['stock_status'])) {
            $where[] = "p.stock_status = :stock_status";
            $params[':stock_status'] = $filters['stock_status'];
        }

        // Filter by low stock
        if (!empty($filters['low_stock'])) {
            $where[] = "p.stock_quantity <= p.low_stock_threshold";
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Count total
        $countSql = "SELECT COUNT(*) FROM products p {$whereClause}";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Fetch products with category, brand, and primary thumbnail
        $sql = "
            SELECT p.*, 
                   c.name AS category_name, 
                   b.name AS brand_name,
                   (
                       SELECT image_path 
                       FROM product_images 
                       WHERE product_id = p.id 
                       ORDER BY is_thumbnail DESC, sort_order ASC, id ASC 
                       LIMIT 1
                   ) AS thumbnail_path,
                   (
                       SELECT COUNT(*) 
                       FROM product_variants 
                       WHERE product_id = p.id
                   ) AS variants_count
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            {$whereClause}
            ORDER BY p.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => max(1, (int)ceil($total / $perPage))
        ];
    }

    /**
     * Find single product by ID (including images & variants)
     */
    public static function find(int $id, bool $loadRelations = true): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT p.*, 
                   c.name AS category_name, 
                   b.name AS brand_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            WHERE p.id = :id 
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return null;
        }

        if ($loadRelations) {
            $product['images'] = ProductImage::getByProductId($id);
            $product['variants'] = ProductVariant::getByProductId($id);
            $product['thumbnail'] = ProductImage::getThumbnail($id);
        }

        return $product;
    }

    /**
     * Find product by slug
     */
    public static function findBySlug(string $slug, bool $loadRelations = true): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT p.*, 
                   c.name AS category_name, 
                   b.name AS brand_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            WHERE p.slug = :slug 
            LIMIT 1
        ");
        $stmt->execute([':slug' => $slug]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return null;
        }

        if ($loadRelations) {
            $product['images'] = ProductImage::getByProductId((int)$product['id']);
            $product['variants'] = ProductVariant::getByProductId((int)$product['id']);
            $product['thumbnail'] = ProductImage::getThumbnail((int)$product['id']);
        }

        return $product;
    }

    /**
     * Create a product
     */
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();

        $slug = self::uniqueSlug(!empty($data['slug']) ? $data['slug'] : slugify($data['name']));
        $sku = !empty($data['sku']) ? strtoupper(trim($data['sku'])) : self::generateSku($data['name']);

        $stockQuantity = (int)($data['stock_quantity'] ?? 0);
        $stockStatus = $data['stock_status'] ?? ($stockQuantity > 0 ? 'in_stock' : 'out_of_stock');

        $stmt = $pdo->prepare("
            INSERT INTO products (
                category_id, brand_id, name, slug, sku, 
                short_description, full_description, 
                regular_price, discount_price, 
                stock_quantity, stock_status, weight, unit, 
                status, low_stock_threshold, 
                is_featured, is_best_seller, is_new, 
                tags, seo_title, seo_description,
                canonical_url, og_image
            ) VALUES (
                :category_id, :brand_id, :name, :slug, :sku, 
                :short_description, :full_description, 
                :regular_price, :discount_price, 
                :stock_quantity, :stock_status, :weight, :unit, 
                :status, :low_stock_threshold, 
                :is_featured, :is_best_seller, :is_new, 
                :tags, :seo_title, :seo_description,
                :canonical_url, :og_image
            )
        ");

        $stmt->execute([
            ':category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            ':brand_id' => !empty($data['brand_id']) ? (int)$data['brand_id'] : null,
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':sku' => $sku,
            ':short_description' => $data['short_description'] ?? null,
            ':full_description' => $data['full_description'] ?? null,
            ':regular_price' => (float)($data['regular_price'] ?? 0),
            ':discount_price' => !empty($data['discount_price']) ? (float)$data['discount_price'] : null,
            ':stock_quantity' => $stockQuantity,
            ':stock_status' => $stockStatus,
            ':weight' => $data['weight'] ?? null,
            ':unit' => $data['unit'] ?? 'kg',
            ':status' => $data['status'] ?? 'active',
            ':low_stock_threshold' => (int)($data['low_stock_threshold'] ?? 5),
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_best_seller' => !empty($data['is_best_seller']) ? 1 : 0,
            ':is_new' => isset($data['is_new']) ? (int)$data['is_new'] : 1,
            ':tags' => $data['tags'] ?? null,
            ':seo_title' => $data['seo_title'] ?? null,
            ':seo_description' => $data['seo_description'] ?? null,
            ':canonical_url' => $data['canonical_url'] ?? null,
            ':og_image' => $data['og_image'] ?? null,
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Update an existing product
     */
    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();

        $slug = self::uniqueSlug(!empty($data['slug']) ? $data['slug'] : slugify($data['name']), $id);
        $sku = !empty($data['sku']) ? strtoupper(trim($data['sku'])) : null;

        $stockQuantity = (int)($data['stock_quantity'] ?? 0);
        $stockStatus = $data['stock_status'] ?? ($stockQuantity > 0 ? 'in_stock' : 'out_of_stock');

        $sql = "
            UPDATE products SET
                category_id = :category_id,
                brand_id = :brand_id,
                name = :name,
                slug = :slug,
                short_description = :short_description,
                full_description = :full_description,
                regular_price = :regular_price,
                discount_price = :discount_price,
                stock_quantity = :stock_quantity,
                stock_status = :stock_status,
                weight = :weight,
                unit = :unit,
                status = :status,
                low_stock_threshold = :low_stock_threshold,
                is_featured = :is_featured,
                is_best_seller = :is_best_seller,
                is_new = :is_new,
                tags = :tags,
                seo_title = :seo_title,
                seo_description = :seo_description,
                canonical_url = :canonical_url,
                og_image = :og_image,
                updated_at = NOW()
        ";

        if ($sku) {
            $sql .= ", sku = :sku";
        }

        $sql .= " WHERE id = :id";

        $params = [
            ':id' => $id,
            ':category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            ':brand_id' => !empty($data['brand_id']) ? (int)$data['brand_id'] : null,
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':short_description' => $data['short_description'] ?? null,
            ':full_description' => $data['full_description'] ?? null,
            ':regular_price' => (float)($data['regular_price'] ?? 0),
            ':discount_price' => !empty($data['discount_price']) ? (float)$data['discount_price'] : null,
            ':stock_quantity' => $stockQuantity,
            ':stock_status' => $stockStatus,
            ':weight' => $data['weight'] ?? null,
            ':unit' => $data['unit'] ?? 'kg',
            ':status' => $data['status'] ?? 'active',
            ':low_stock_threshold' => (int)($data['low_stock_threshold'] ?? 5),
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_best_seller' => !empty($data['is_best_seller']) ? 1 : 0,
            ':is_new' => isset($data['is_new']) ? (int)$data['is_new'] : 1,
            ':tags' => $data['tags'] ?? null,
            ':seo_title' => $data['seo_title'] ?? null,
            ':seo_description' => $data['seo_description'] ?? null,
            ':canonical_url' => $data['canonical_url'] ?? null,
            ':og_image' => $data['og_image'] ?? null,
        ];

        if ($sku) {
            $params[':sku'] = $sku;
        }

        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete product (cascades to images and variants in DB, but cleans physical image files)
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();

        // Clean up physical images
        $images = ProductImage::getByProductId($id);
        foreach ($images as $img) {
            ProductImage::delete((int)$img['id']);
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Update stock level and auto-adjust status
     */
    public static function updateStock(int $id, int $quantity, ?string $status = null): bool
    {
        $pdo = Database::getConnection();

        if ($status === null) {
            $status = $quantity > 0 ? 'in_stock' : 'out_of_stock';
        }

        $stmt = $pdo->prepare("
            UPDATE products 
            SET stock_quantity = :quantity, 
                stock_status = :status,
                updated_at = NOW() 
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':quantity' => $quantity,
            ':status' => $status
        ]);
    }

    /**
     * Ensure unique product slug
     */
    public static function uniqueSlug(string $slug, ?int $excludeId = null): string
    {
        $cleanSlug = slugify($slug);

        try {
            $pdo = Database::getConnection();
            $candidate = $cleanSlug;
            $counter = 1;

            while (true) {
                $sql = "SELECT id FROM products WHERE slug = :slug";
                $params = [':slug' => $candidate];
                if ($excludeId !== null) {
                    $sql .= " AND id != :exclude_id";
                    $params[':exclude_id'] = $excludeId;
                }
                $sql .= " LIMIT 1";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);

                if (!$stmt->fetch()) {
                    return $candidate;
                }

                $candidate = $cleanSlug . '-' . (++$counter);
            }
        } catch (Exception $e) {
            return $cleanSlug;
        }
    }

    /**
     * Generate automatic SKU
     */
    public static function generateSku(string $name, string $prefix = 'SHU'): string
    {
        $clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $name));
        $abbrev = substr($clean, 0, 4);
        if (strlen($abbrev) < 3) {
            $abbrev = 'ITEM';
        }

        try {
            $pdo = Database::getConnection();
            $counter = 1;
            while (true) {
                $candidate = sprintf('%s-%s-%03d', $prefix, $abbrev, $counter);
                $stmt = $pdo->prepare("SELECT id FROM products WHERE sku = :sku LIMIT 1");
                $stmt->execute([':sku' => $candidate]);
                if (!$stmt->fetch()) {
                    return $candidate;
                }
                $counter++;
            }
        } catch (Exception $e) {
            return sprintf('%s-%s-%03d', $prefix, $abbrev, mt_rand(100, 999));
        }
    }

    /**
     * Get featured products with thumbnail and category
     */
    public static function getFeatured(int $limit = 8): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name,
                       (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_thumbnail DESC, id ASC LIMIT 1) AS thumbnail_path
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE p.status = 'active' AND p.is_featured = 1
                ORDER BY p.id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Get best selling products
     */
    public static function getBestSellers(int $limit = 8): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name,
                       (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_thumbnail DESC, id ASC LIMIT 1) AS thumbnail_path
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE p.status = 'active' AND p.is_best_seller = 1
                ORDER BY p.id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Get new arrival products
     */
    public static function getNewArrivals(int $limit = 8): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name,
                       (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_thumbnail DESC, id ASC LIMIT 1) AS thumbnail_path
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE p.status = 'active' AND p.is_new = 1
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Get products with special discount offers
     */
    public static function getSpecialOffers(int $limit = 8): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name,
                       (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_thumbnail DESC, id ASC LIMIT 1) AS thumbnail_path
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE p.status = 'active' 
                  AND p.discount_price IS NOT NULL 
                  AND p.discount_price > 0 
                  AND p.discount_price < p.regular_price
                ORDER BY ((p.regular_price - p.discount_price) / p.regular_price) DESC, p.id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Filter catalog products for public shop & search pages
     */
    public static function filterCatalog(array $filters = [], int $page = 1, int $perPage = 16): array
    {
        $pdo = Database::getConnection();
        $offset = max(0, ($page - 1) * $perPage);
        $params = [];
        $where = ["p.status = 'active'"];

        // Category filter (slug or ID)
        if (!empty($filters['category'])) {
            if (is_numeric($filters['category'])) {
                $where[] = "p.category_id = :cat_filter";
                $params[':cat_filter'] = (int)$filters['category'];
            } else {
                $where[] = "c.slug = :cat_filter";
                $params[':cat_filter'] = trim($filters['category']);
            }
        }

        // Brand filter (slug or ID)
        if (!empty($filters['brand'])) {
            if (is_numeric($filters['brand'])) {
                $where[] = "p.brand_id = :brand_filter";
                $params[':brand_filter'] = (int)$filters['brand'];
            } else {
                $where[] = "b.slug = :brand_filter";
                $params[':brand_filter'] = trim($filters['brand']);
            }
        }

        // Search query across name, SKU, tags, category name, brand name
        if (!empty($filters['q'])) {
            $term = '%' . trim($filters['q']) . '%';
            $where[] = "(p.name LIKE :q OR p.sku LIKE :q OR p.tags LIKE :q OR c.name LIKE :q OR b.name LIKE :q)";
            $params[':q'] = $term;
        }

        // Price range
        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $where[] = "COALESCE(p.discount_price, p.regular_price) >= :min_price";
            $params[':min_price'] = (float)$filters['min_price'];
        }
        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $where[] = "COALESCE(p.discount_price, p.regular_price) <= :max_price";
            $params[':max_price'] = (float)$filters['max_price'];
        }

        // In-stock only
        if (!empty($filters['in_stock'])) {
            $where[] = "p.stock_status = 'in_stock' AND p.stock_quantity > 0";
        }

        // Special tabs
        if (!empty($filters['featured'])) {
            $where[] = "p.is_featured = 1";
        }
        if (!empty($filters['best_seller'])) {
            $where[] = "p.is_best_seller = 1";
        }
        if (!empty($filters['offers_only'])) {
            $where[] = "p.discount_price IS NOT NULL AND p.discount_price > 0 AND p.discount_price < p.regular_price";
        }

        $whereClause = 'WHERE ' . implode(' AND ', $where);

        // Sorting
        $sortOrder = 'p.is_featured DESC, p.id DESC';
        $sort = $filters['sort'] ?? 'default';
        switch ($sort) {
            case 'price_low':
                $sortOrder = 'COALESCE(p.discount_price, p.regular_price) ASC';
                break;
            case 'price_high':
                $sortOrder = 'COALESCE(p.discount_price, p.regular_price) DESC';
                break;
            case 'newest':
                $sortOrder = 'p.created_at DESC, p.id DESC';
                break;
            case 'best_selling':
                $sortOrder = 'p.is_best_seller DESC, p.id DESC';
                break;
            case 'name_asc':
                $sortOrder = 'p.name ASC';
                break;
        }

        // Count total
        $countSql = "
            SELECT COUNT(*) 
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            {$whereClause}
        ";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Fetch products
        $sql = "
            SELECT p.*, 
                   c.name AS category_name, 
                   c.slug AS category_slug,
                   b.name AS brand_name,
                   b.slug AS brand_slug,
                   (
                       SELECT image_path 
                       FROM product_images 
                       WHERE product_id = p.id 
                       ORDER BY is_thumbnail DESC, id ASC 
                       LIMIT 1
                   ) AS thumbnail_path,
                   (
                       SELECT COUNT(*) 
                       FROM product_variants 
                       WHERE product_id = p.id AND is_active = 1
                   ) AS active_variants_count
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            {$whereClause}
            ORDER BY {$sortOrder}
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => max(1, (int)ceil($total / $perPage)),
            'sort' => $sort,
            'filters' => $filters
        ];
    }

    /**
     * Fast search suggestions query (real products)
     */
    public static function searchSuggestions(string $term, int $limit = 6): array
    {
        $clean = trim($term);
        if (mb_strlen($clean) < 1) {
            return [];
        }

        try {
            $pdo = Database::getConnection();
            $like = '%' . $clean . '%';
            $stmt = $pdo->prepare("
                SELECT p.id, p.name, p.slug, p.regular_price, p.discount_price, p.weight, p.unit,
                       c.name AS category_name,
                       (SELECT image_path FROM product_images WHERE product_id = p.id ORDER BY is_thumbnail DESC, id ASC LIMIT 1) AS thumbnail_path
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'active'
                  AND (p.name LIKE :q OR p.sku LIKE :q OR p.tags LIKE :q OR c.name LIKE :q)
                ORDER BY p.is_best_seller DESC, p.is_featured DESC, p.id DESC
                LIMIT :lim
            ");
            $stmt->bindValue(':q', $like, PDO::PARAM_STR);
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}

<?php
/**
 * Category Model
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

class Category
{
    /**
     * Get all categories
     */
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT * FROM categories";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY sort_order ASC, name ASC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Paginate categories with optional search
     */
    public static function paginate(int $page = 1, int $perPage = 15, ?string $search = null): array
    {
        $pdo = Database::getConnection();
        $offset = max(0, ($page - 1) * $perPage);
        $params = [];
        $where = [];

        if (!empty($search)) {
            $where[] = "(name LIKE :search OR slug LIKE :search OR description LIKE :search)";
            $params[':search'] = '%' . trim($search) . '%';
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Count total
        $countSql = "SELECT COUNT(*) FROM categories {$whereClause}";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Fetch records with product count
        $sql = "
            SELECT c.*, 
                   COUNT(p.id) AS products_count 
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            {$whereClause}
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.id DESC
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
     * Find single category by ID
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Find category by slug
     */
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Create a category
     */
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $slug = self::uniqueSlug($data['slug'] ?? slugify($data['name']));

        $stmt = $pdo->prepare("
            INSERT INTO categories (parent_id, name, slug, description, image, icon, sort_order, is_active, meta_title, meta_description, canonical_url)
            VALUES (:parent_id, :name, :slug, :description, :image, :icon, :sort_order, :is_active, :meta_title, :meta_description, :canonical_url)
        ");

        $stmt->execute([
            ':parent_id' => !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
            ':icon' => $data['icon'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':meta_title' => $data['meta_title'] ?? null,
            ':meta_description' => $data['meta_description'] ?? null,
            ':canonical_url' => $data['canonical_url'] ?? null,
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Update an existing category
     */
    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $slug = self::uniqueSlug($data['slug'] ?? slugify($data['name']), $id);

        $stmt = $pdo->prepare("
            UPDATE categories 
            SET parent_id = :parent_id,
                name = :name,
                slug = :slug,
                description = :description,
                image = :image,
                icon = :icon,
                sort_order = :sort_order,
                is_active = :is_active,
                meta_title = :meta_title,
                meta_description = :meta_description,
                canonical_url = :canonical_url,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':parent_id' => !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
            ':icon' => $data['icon'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':meta_title' => $data['meta_title'] ?? null,
            ':meta_description' => $data['meta_description'] ?? null,
            ':canonical_url' => $data['canonical_url'] ?? null,
        ]);
    }

    /**
     * Delete category
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Ensure unique slug by appending numeric increment if needed
     */
    public static function uniqueSlug(string $slug, ?int $excludeId = null): string
    {
        $cleanSlug = slugify($slug);

        try {
            $pdo = Database::getConnection();
            $candidate = $cleanSlug;
            $counter = 1;

            while (true) {
                $sql = "SELECT id FROM categories WHERE slug = :slug";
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
}

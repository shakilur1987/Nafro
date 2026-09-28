<?php
/**
 * Brand Model
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

class Brand
{
    /**
     * Get all brands
     */
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT * FROM brands";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY sort_order ASC, name ASC";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Paginate brands with optional search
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
        $countSql = "SELECT COUNT(*) FROM brands {$whereClause}";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Fetch records with product count
        $sql = "
            SELECT b.*, 
                   COUNT(p.id) AS products_count 
            FROM brands b
            LEFT JOIN products p ON p.brand_id = b.id
            {$whereClause}
            GROUP BY b.id
            ORDER BY b.sort_order ASC, b.id DESC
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
     * Find single brand by ID
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM brands WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Find brand by slug
     */
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM brands WHERE slug = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Create a brand
     */
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $slug = self::uniqueSlug($data['slug'] ?? slugify($data['name']));

        $stmt = $pdo->prepare("
            INSERT INTO brands (name, slug, logo, description, website, sort_order, is_active)
            VALUES (:name, :slug, :logo, :description, :website, :sort_order, :is_active)
        ");

        $stmt->execute([
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':logo' => $data['logo'] ?? null,
            ':description' => $data['description'] ?? null,
            ':website' => $data['website'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Update an existing brand
     */
    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $slug = self::uniqueSlug($data['slug'] ?? slugify($data['name']), $id);

        $stmt = $pdo->prepare("
            UPDATE brands 
            SET name = :name,
                slug = :slug,
                logo = :logo,
                description = :description,
                website = :website,
                sort_order = :sort_order,
                is_active = :is_active,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':name' => trim($data['name']),
            ':slug' => $slug,
            ':logo' => $data['logo'] ?? null,
            ':description' => $data['description'] ?? null,
            ':website' => $data['website'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);
    }

    /**
     * Delete brand
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM brands WHERE id = :id");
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
                $sql = "SELECT id FROM brands WHERE slug = :slug";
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

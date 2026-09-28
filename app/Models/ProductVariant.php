<?php
/**
 * Product Variant Model
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Handles packaging variations (e.g. 500ml, 1 Liter, 2 Liter, 5 Liter, 250g, 500g, 1kg)
 */

namespace App\Models;

use App\Config\Database;
use PDO;
use Exception;

class ProductVariant
{
    /**
     * Get all variants for a specific product
     */
    public static function getByProductId(int $productId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM product_variants 
            WHERE product_id = :product_id 
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find variant by ID
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Create a variant
     */
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO product_variants 
            (product_id, title, sku, price, discount_price, stock_quantity, weight, unit, is_active, sort_order)
            VALUES 
            (:product_id, :title, :sku, :price, :discount_price, :stock_quantity, :weight, :unit, :is_active, :sort_order)
        ");

        $stmt->execute([
            ':product_id' => (int)$data['product_id'],
            ':title' => trim($data['title']),
            ':sku' => !empty($data['sku']) ? trim($data['sku']) : null,
            ':price' => (float)($data['price'] ?? 0),
            ':discount_price' => !empty($data['discount_price']) ? (float)$data['discount_price'] : null,
            ':stock_quantity' => (int)($data['stock_quantity'] ?? 0),
            ':weight' => $data['weight'] ?? null,
            ':unit' => $data['unit'] ?? 'kg',
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Update a variant
     */
    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            UPDATE product_variants 
            SET title = :title,
                sku = :sku,
                price = :price,
                discount_price = :discount_price,
                stock_quantity = :stock_quantity,
                weight = :weight,
                unit = :unit,
                is_active = :is_active,
                sort_order = :sort_order,
                updated_at = NOW()
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':title' => trim($data['title']),
            ':sku' => !empty($data['sku']) ? trim($data['sku']) : null,
            ':price' => (float)($data['price'] ?? 0),
            ':discount_price' => !empty($data['discount_price']) ? (float)$data['discount_price'] : null,
            ':stock_quantity' => (int)($data['stock_quantity'] ?? 0),
            ':weight' => $data['weight'] ?? null,
            ':unit' => $data['unit'] ?? 'kg',
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
        ]);
    }

    /**
     * Delete variant
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM product_variants WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Delete all variants for a product
     */
    public static function deleteByProductId(int $productId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM product_variants WHERE product_id = :product_id");
        return $stmt->execute([':product_id' => $productId]);
    }

    /**
     * Bulk save or sync variants for a product from form submission
     */
    public static function syncForProduct(int $productId, array $variantsData): void
    {
        $pdo = Database::getConnection();
        $existing = self::getByProductId($productId);
        $existingIds = array_column($existing, 'id');
        $keptIds = [];

        foreach ($variantsData as $index => $var) {
            if (empty($var['title']) || !isset($var['price'])) {
                continue;
            }

            $varId = !empty($var['id']) ? (int)$var['id'] : null;
            $data = [
                'product_id' => $productId,
                'title' => trim($var['title']),
                'sku' => !empty($var['sku']) ? trim($var['sku']) : null,
                'price' => (float)$var['price'],
                'discount_price' => !empty($var['discount_price']) ? (float)$var['discount_price'] : null,
                'stock_quantity' => (int)($var['stock_quantity'] ?? 0),
                'weight' => $var['weight'] ?? null,
                'unit' => $var['unit'] ?? 'kg',
                'is_active' => isset($var['is_active']) ? (int)$var['is_active'] : 1,
                'sort_order' => (int)($var['sort_order'] ?? $index),
            ];

            if ($varId && in_array($varId, $existingIds)) {
                self::update($varId, $data);
                $keptIds[] = $varId;
            } else {
                $newId = self::create($data);
                $keptIds[] = $newId;
            }
        }

        // Delete variants that were removed in the UI
        $toDelete = array_diff($existingIds, $keptIds);
        foreach ($toDelete as $delId) {
            self::delete($delId);
        }
    }
}

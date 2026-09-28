<?php
/**
 * Product Image Model
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Models;

use App\Config\Database;
use App\Services\ImageUploader;
use PDO;
use Exception;

class ProductImage
{
    /**
     * Get all images for a product
     */
    public static function getByProductId(int $productId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM product_images 
            WHERE product_id = :product_id 
            ORDER BY is_thumbnail DESC, sort_order ASC, id ASC
        ");
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get primary thumbnail for a product
     */
    public static function getThumbnail(int $productId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM product_images 
            WHERE product_id = :product_id AND is_thumbnail = 1 
            LIMIT 1
        ");
        $stmt->execute([':product_id' => $productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            // Fallback to first image
            $stmt = $pdo->prepare("
                SELECT * FROM product_images 
                WHERE product_id = :product_id 
                ORDER BY sort_order ASC, id ASC 
                LIMIT 1
            ");
            $stmt->execute([':product_id' => $productId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        return $row ?: null;
    }

    /**
     * Find single image record by ID
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM product_images WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Add an image record
     */
    public static function add(int $productId, string $imagePath, ?string $altText = null, bool $isThumbnail = false, int $sortOrder = 0): int
    {
        $pdo = Database::getConnection();

        // If marked as thumbnail, clear existing thumbnail flag for this product
        if ($isThumbnail) {
            $stmtClear = $pdo->prepare("UPDATE product_images SET is_thumbnail = 0 WHERE product_id = :product_id");
            $stmtClear->execute([':product_id' => $productId]);
        } else {
            // If this is the very first image for the product, make it thumbnail by default
            $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM product_images WHERE product_id = :product_id");
            $stmtCount->execute([':product_id' => $productId]);
            if ((int)$stmtCount->fetchColumn() === 0) {
                $isThumbnail = true;
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO product_images (product_id, image_path, alt_text, is_thumbnail, sort_order)
            VALUES (:product_id, :image_path, :alt_text, :is_thumbnail, :sort_order)
        ");

        $stmt->execute([
            ':product_id' => $productId,
            ':image_path' => $imagePath,
            ':alt_text' => $altText,
            ':is_thumbnail' => $isThumbnail ? 1 : 0,
            ':sort_order' => $sortOrder,
        ]);

        return (int)$pdo->lastInsertId();
    }

    /**
     * Set a specific image as the thumbnail
     */
    public static function setThumbnail(int $imageId, int $productId): bool
    {
        $pdo = Database::getConnection();

        // Reset all to 0
        $stmtClear = $pdo->prepare("UPDATE product_images SET is_thumbnail = 0 WHERE product_id = :product_id");
        $stmtClear->execute([':product_id' => $productId]);

        // Set target image to 1
        $stmtSet = $pdo->prepare("UPDATE product_images SET is_thumbnail = 1 WHERE id = :id AND product_id = :product_id");
        return $stmtSet->execute([':id' => $imageId, ':product_id' => $productId]);
    }

    /**
     * Delete image record and physical file
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $image = self::find($id);
        if (!$image) {
            return false;
        }

        // Delete physical file
        if (!empty($image['image_path'])) {
            ImageUploader::delete($image['image_path']);
        }

        $stmt = $pdo->prepare("DELETE FROM product_images WHERE id = :id");
        $deleted = $stmt->execute([':id' => $id]);

        // If deleted image was thumbnail, promote another image if available
        if ($deleted && !empty($image['is_thumbnail'])) {
            $stmtNext = $pdo->prepare("
                SELECT id FROM product_images 
                WHERE product_id = :product_id 
                ORDER BY sort_order ASC, id ASC 
                LIMIT 1
            ");
            $stmtNext->execute([':product_id' => $image['product_id']]);
            $nextId = $stmtNext->fetchColumn();
            if ($nextId) {
                self::setThumbnail((int)$nextId, (int)$image['product_id']);
            }
        }

        return $deleted;
    }
}

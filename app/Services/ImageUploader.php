<?php
/**
 * Image Upload & Security Service
 * Shuddho Food & Grocery E-Commerce Platform
 * 
 * Provides hardened image processing:
 * - MIME inspection using PHP finfo (never trust extension)
 * - Binary image header validation via getimagesize()
 * - Cryptographically random filename generation
 * - Path traversal defense
 * - Automatic GD-based resizing & thumbnail generation (fails gracefully if GD missing)
 * - WebP optimization
 */

namespace App\Services;

use Exception;

class ImageUploader
{
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Upload an image file securely
     * 
     * @param array $file The $_FILES['input_name'] array
     * @param string $folder Subfolder under uploads/ (e.g., 'products', 'categories', 'brands')
     * @param int $maxWidth Max width to resize if larger
     * @param int $maxHeight Max height to resize if larger
     * @return array [success => bool, path => string|null, error => string|null]
     */
    public static function upload(array $file, string $folder = 'products', int $maxWidth = 1600, int $maxHeight = 1600): array
    {
        // 1. Basic PHP upload error check
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'path' => null, 'error' => 'Invalid file parameter.'];
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                return ['success' => false, 'path' => null, 'error' => 'No file was uploaded.'];
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'path' => null, 'error' => 'File size exceeds maximum allowed upload limit.'];
            default:
                return ['success' => false, 'path' => null, 'error' => 'Unknown upload error occurred.'];
        }

        // 2. File size verification (Max 5MB)
        $maxSize = (int)config('uploads.max_file_size', 5 * 1024 * 1024);
        if ($file['size'] > $maxSize) {
            $maxMb = round($maxSize / (1024 * 1024), 1);
            return ['success' => false, 'path' => null, 'error' => "File size cannot exceed {$maxMb}MB."];
        }

        $tmpPath = $file['tmp_name'];
        if (!is_uploaded_file($tmpPath)) {
            return ['success' => false, 'path' => null, 'error' => 'Security violation: uploaded file is invalid.'];
        }

        // 3. MIME inspection via FileInfo (deep inspection)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = $finfo ? finfo_file($finfo, $tmpPath) : null;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$mimeType || !array_key_exists(strtolower($mimeType), self::ALLOWED_MIME_TYPES)) {
            return ['success' => false, 'path' => null, 'error' => 'Invalid file format. Only JPG, PNG, and WebP images are allowed.'];
        }

        // 4. Verify extension
        $originalExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($originalExt, self::ALLOWED_EXTENSIONS, true)) {
            return ['success' => false, 'path' => null, 'error' => 'Forbidden file extension.'];
        }

        // 5. Binary image integrity check
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            return ['success' => false, 'path' => null, 'error' => 'File is corrupted or not a valid image.'];
        }

        // 6. Target directory creation
        $sanitizedFolder = trim(preg_replace('/[^a-zA-Z0-9_-]/', '', $folder), '/');
        $baseUploadDir = dirname(__DIR__, 2) . '/uploads';
        $targetDir = $baseUploadDir . '/' . $sanitizedFolder;

        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        // 7. Generate random, unpredictable filename
        $determinedExt = self::ALLOWED_MIME_TYPES[strtolower($mimeType)];
        $newFilename = $sanitizedFolder . '_' . bin2hex(random_bytes(10)) . '.' . $determinedExt;
        $destinationPath = $targetDir . '/' . $newFilename;
        $relativePath = $sanitizedFolder . '/' . $newFilename;

        // 8. Optimization & Resizing (using GD if present)
        $processed = false;
        if (extension_loaded('gd') && function_exists('imagecreatefromstring')) {
            $processed = self::resizeAndSave($tmpPath, $destinationPath, $determinedExt, $maxWidth, $maxHeight);
        }

        // Fallback: standard move_uploaded_file if GD is absent or resizing fails
        if (!$processed) {
            if (!move_uploaded_file($tmpPath, $destinationPath)) {
                return ['success' => false, 'path' => null, 'error' => 'Failed to save uploaded image. Check directory permissions.'];
            }
        }

        @chmod($destinationPath, 0644);

        return [
            'success' => true,
            'path' => $relativePath,
            'error' => null
        ];
    }

    /**
     * Safely delete an uploaded file, guarding against directory traversal attacks
     */
    public static function delete(?string $relativePath): bool
    {
        if (empty($relativePath)) {
            return false;
        }

        $baseUploadDir = realpath(dirname(__DIR__, 2) . '/uploads');
        if (!$baseUploadDir) {
            return false;
        }

        $targetPath = realpath($baseUploadDir . '/' . ltrim($relativePath, '/'));

        // Prevent path traversal outside /uploads
        if ($targetPath && str_starts_with($targetPath, $baseUploadDir) && is_file($targetPath)) {
            return @unlink($targetPath);
        }

        return false;
    }

    /**
     * Resize image preserving aspect ratio and save
     */
    private static function resizeAndSave(string $sourceFile, string $targetFile, string $ext, int $maxWidth, int $maxHeight): bool
    {
        $info = @getimagesize($sourceFile);
        if (!$info) {
            return false;
        }

        [$width, $height, $type] = $info;

        // Load image resource based on type
        $srcImage = null;
        switch ($type) {
            case IMAGETYPE_JPEG:
                $srcImage = @imagecreatefromjpeg($sourceFile);
                break;
            case IMAGETYPE_PNG:
                $srcImage = @imagecreatefrompng($sourceFile);
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    $srcImage = @imagecreatefromwebp($sourceFile);
                }
                break;
        }

        if (!$srcImage) {
            return false;
        }

        // Calculate aspect-ratio dimensions
        $newWidth = $width;
        $newHeight = $height;

        if ($width > $maxWidth || $height > $maxHeight) {
            $ratio = min($maxWidth / $width, $maxHeight / $height);
            $newWidth = (int)round($width * $ratio);
            $newHeight = (int)round($height * $ratio);
        }

        $dstImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG and WebP
        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            imagealphablending($dstImage, false);
            imagesavealpha($dstImage, true);
            $transparent = imagecolorallocatealpha($dstImage, 255, 255, 255, 127);
            imagefilledrectangle($dstImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save output
        $saved = false;
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                $saved = @imagejpeg($dstImage, $targetFile, 88);
                break;
            case 'png':
                $saved = @imagepng($dstImage, $targetFile, 7);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    $saved = @imagewebp($dstImage, $targetFile, 85);
                } else {
                    $saved = @imagejpeg($dstImage, $targetFile, 88);
                }
                break;
        }

        imagedestroy($srcImage);
        imagedestroy($dstImage);

        return $saved;
    }
}

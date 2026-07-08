<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Services;

/**
 * Secure image upload with automatic resize/optimization (Security section:
 * Secure File Upload; Business Rule #12: uploaded images are automatically
 * resized and optimized).
 */
class ImageUploadService
{
    protected string $uploadPath;
    protected array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    protected int $maxWidth  = 1600;
    protected int $maxHeight = 1200;
    protected int $thumbWidth  = 400;
    protected int $thumbHeight = 300;

    public function __construct()
    {
        $this->uploadPath = FCPATH . 'assets/uploads/courts/';

        if (! is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * @return array{success: bool, message: string, path?: string, thumb_path?: string}
     */
    public function uploadCourtImage(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            return ['success' => false, 'message' => 'Upload failed: ' . $file->getErrorString()];
        }

        if ($file->hasMoved()) {
            return ['success' => false, 'message' => 'Tệp này đã được xử lý rồi.'];
        }

        if (! in_array($file->getMimeType(), $this->allowedMimes, true)) {
            return ['success' => false, 'message' => 'Chỉ cho phép ảnh định dạng JPEG, PNG và WEBP.'];
        }

        if ($file->getSizeByUnit('mb') > 5) {
            return ['success' => false, 'message' => 'Ảnh không được vượt quá 5MB.'];
        }

        $newName = $file->getRandomName();
        $file->move($this->uploadPath, $newName);
        $fullPath = $this->uploadPath . $newName;

        // Resize/optimize the main image in place, preserving aspect ratio.
        Services::image()
            ->withFile($fullPath)
            ->resize($this->maxWidth, $this->maxHeight, true, 'width')
            ->save($fullPath, 85);

        $thumbName = 'thumb_' . $newName;
        Services::image()
            ->withFile($fullPath)
            ->fit($this->thumbWidth, $this->thumbHeight, 'center')
            ->save($this->uploadPath . $thumbName, 80);

        return [
            'success'    => true,
            'message'    => 'Tải ảnh lên thành công.',
            'path'       => 'assets/uploads/courts/' . $newName,
            'thumb_path' => 'assets/uploads/courts/' . $thumbName,
        ];
    }

    public function delete(string $relativePath): void
    {
        $full = FCPATH . ltrim($relativePath, '/');
        if (is_file($full)) {
            unlink($full);
        }

        $thumb = dirname($full) . '/thumb_' . basename($full);
        if (is_file($thumb)) {
            unlink($thumb);
        }
    }
}

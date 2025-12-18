<?php

namespace App\Services;

use App\Models\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class FileUploadService
{
    // Default image processing options
    protected array $imageOptions = [
        'avatar' => [
            'width' => 200,
            'height' => 200,
            'quality' => 80,
            'format' => 'webp',
        ],
        'product' => [
            'width' => 800,
            'height' => 800,
            'quality' => 85,
            'format' => 'webp',
        ],
        'thumbnail' => [
            'width' => 150,
            'height' => 150,
            'quality' => 75,
            'format' => 'webp',
        ],
    ];

    // Validation rules for different collections
    protected array $validationRules = [
        'avatar' => [
            'max_size' => 2048, // 2MB in KB
            'mimes' => ['jpeg', 'jpg', 'png', 'webp', 'gif'],
            'min_width' => 100,
            'min_height' => 100,
        ],
        'product' => [
            'max_size' => 5120, // 5MB in KB
            'mimes' => ['jpeg', 'jpg', 'png', 'webp'],
            'min_width' => 200,
            'min_height' => 200,
        ],
        'document' => [
            'max_size' => 10240, // 10MB in KB
            'mimes' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
        ],
    ];

    /**
     * Upload and process an avatar image
     */
    public function uploadAvatar(UploadedFile $file, Model $model): File
    {
        return $this->uploadImage($file, $model, 'avatar');
    }

    /**
     * Upload and process a product image
     */
    public function uploadProductImage(UploadedFile $file, Model $model): File
    {
        return $this->uploadImage($file, $model, 'product');
    }

    /**
     * Upload and process an image with specified collection
     */
    public function uploadImage(UploadedFile $file, Model $model, string $collection = 'default'): File
    {
        // Validate file
        $this->validateFile($file, $collection);

        // Get processing options
        $options = $this->imageOptions[$collection] ?? $this->imageOptions['avatar'];

        // Process image with Intervention Image
        $image = Image::read($file);

        // Resize maintaining aspect ratio, covering the dimensions
        $image->cover($options['width'], $options['height']);

        // Encode to specified format
        $encoded = match ($options['format']) {
            'webp' => $image->toWebp($options['quality']),
            'png' => $image->toPng(),
            'gif' => $image->toGif(),
            default => $image->toJpeg($options['quality']),
        };

        // Generate storage path
        $tenantId = tenant('id') ?? 'global';
        $directory = "{$collection}/{$tenantId}";
        $filename = Str::uuid() . '.' . $options['format'];
        $path = "{$directory}/{$filename}";

        // Ensure directory exists and store file
        Storage::disk('public')->makeDirectory($directory);
        Storage::disk('public')->put($path, $encoded->toString());

        // Get file size after processing
        $size = Storage::disk('public')->size($path);

        // Create file record
        $fileRecord = File::create([
            'tenant_id' => tenant('id'),
            'name' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'disk' => 'public',
            'size' => $size,
            'mime_type' => 'image/' . $options['format'],
            'collection' => $collection,
            'fileable_type' => get_class($model),
            'fileable_id' => $model->id,
            'created_by' => auth()->id(),
        ]);

        return $fileRecord;
    }

    /**
     * Upload a general file without image processing
     */
    public function uploadFile(UploadedFile $file, Model $model, string $collection = 'document'): File
    {
        // Validate file
        $this->validateFile($file, $collection);

        // Generate storage path
        $tenantId = tenant('id') ?? 'global';
        $directory = "{$collection}/{$tenantId}";
        $extension = $file->getClientOriginalExtension();
        $filename = Str::uuid() . '.' . $extension;
        $path = "{$directory}/{$filename}";

        // Store file
        Storage::disk('public')->putFileAs($directory, $file, $filename);

        // Create file record
        return File::create([
            'tenant_id' => tenant('id'),
            'name' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'disk' => 'public',
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'collection' => $collection,
            'fileable_type' => get_class($model),
            'fileable_id' => $model->id,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Delete a file and its record
     */
    public function deleteFile(File $file): bool
    {
        // Mark who deleted
        $file->update(['deleted_by' => auth()->id()]);

        // Soft delete (file will be removed from storage on force delete)
        return $file->delete();
    }

    /**
     * Replace existing file with new one
     */
    public function replaceFile(UploadedFile $newFile, File $oldFile, Model $model): File
    {
        $collection = $oldFile->collection;

        // Upload new file
        if ($oldFile->is_image) {
            $newFileRecord = $this->uploadImage($newFile, $model, $collection);
        } else {
            $newFileRecord = $this->uploadFile($newFile, $model, $collection);
        }

        // Delete old file
        $this->deleteFile($oldFile);

        return $newFileRecord;
    }

    /**
     * Validate uploaded file against rules
     */
    protected function validateFile(UploadedFile $file, string $collection): void
    {
        $rules = $this->validationRules[$collection] ?? $this->validationRules['avatar'];

        // Check file size
        if (isset($rules['max_size'])) {
            $maxBytes = $rules['max_size'] * 1024;
            if ($file->getSize() > $maxBytes) {
                $maxMB = $rules['max_size'] / 1024;
                throw new \InvalidArgumentException(
                    "File quá lớn. Kích thước tối đa cho phép là {$maxMB}MB."
                );
            }
        }

        // Check mime type
        if (isset($rules['mimes'])) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, $rules['mimes'])) {
                $allowed = implode(', ', $rules['mimes']);
                throw new \InvalidArgumentException(
                    "Định dạng file không được hỗ trợ. Chỉ chấp nhận: {$allowed}."
                );
            }
        }

        // Check image dimensions (only for images)
        if ((isset($rules['min_width']) || isset($rules['min_height'])) && $this->isImage($file)) {
            $image = Image::read($file);

            if (isset($rules['min_width']) && $image->width() < $rules['min_width']) {
                throw new \InvalidArgumentException(
                    "Ảnh phải có chiều rộng tối thiểu {$rules['min_width']}px."
                );
            }

            if (isset($rules['min_height']) && $image->height() < $rules['min_height']) {
                throw new \InvalidArgumentException(
                    "Ảnh phải có chiều cao tối thiểu {$rules['min_height']}px."
                );
            }
        }
    }

    /**
     * Check if file is an image
     */
    protected function isImage(UploadedFile $file): bool
    {
        return str_starts_with($file->getMimeType(), 'image/');
    }
}


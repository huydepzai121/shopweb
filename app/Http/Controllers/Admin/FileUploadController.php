<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Product;
use App\Models\Shipper;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FileUploadController extends Controller
{
    public function __construct(
        protected FileUploadService $uploadService
    ) {}

    /**
     * Upload avatar for user or shipper
     */
    public function uploadAvatar(Request $request, string $model, int $id): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|image|max:2048',
            ], [
                'file.required' => 'Vui lòng chọn file để tải lên.',
                'file.image' => 'File phải là hình ảnh.',
                'file.max' => 'Kích thước file tối đa là 2MB.',
            ]);

            // Get model instance
            $instance = $this->getModelInstance($model, $id);

            if (!$instance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đối tượng.',
                ], 404);
            }

            // Delete old avatar if exists
            if ($instance->avatar_id && $oldFile = File::find($instance->avatar_id)) {
                $this->uploadService->deleteFile($oldFile);
            }

            // Upload new avatar
            $file = $this->uploadService->uploadAvatar($request->file('file'), $instance);

            // Update model with new avatar_id
            $instance->update(['avatar_id' => $file->id]);

            return response()->json([
                'success' => true,
                'message' => 'Ảnh đại diện đã được cập nhật.',
                'data' => [
                    'id' => $file->id,
                    'url' => $file->url,
                    'name' => $file->original_name,
                    'size' => $file->human_size,
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải lên file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload product image
     */
    public function uploadProductImage(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|image|max:5120',
            ], [
                'file.required' => 'Vui lòng chọn file để tải lên.',
                'file.image' => 'File phải là hình ảnh.',
                'file.max' => 'Kích thước file tối đa là 5MB.',
            ]);

            $product = Product::findOrFail($id);

            // Delete old image if exists
            if ($product->image_id && $oldFile = File::find($product->image_id)) {
                $this->uploadService->deleteFile($oldFile);
            }

            // Upload new image
            $file = $this->uploadService->uploadProductImage($request->file('file'), $product);

            // Update product with new image_id
            $product->update(['image_id' => $file->id]);

            return response()->json([
                'success' => true,
                'message' => 'Hình ảnh sản phẩm đã được cập nhật.',
                'data' => [
                    'id' => $file->id,
                    'url' => $file->url,
                    'name' => $file->original_name,
                    'size' => $file->human_size,
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải lên file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a file
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $file = File::findOrFail($id);

            $this->uploadService->deleteFile($file);

            return response()->json([
                'success' => true,
                'message' => 'File đã được xóa.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get model instance by type and id
     */
    protected function getModelInstance(string $model, int $id): ?object
    {
        return match ($model) {
            'user' => User::find($id),
            'shipper' => Shipper::find($id),
            default => null,
        };
    }
}


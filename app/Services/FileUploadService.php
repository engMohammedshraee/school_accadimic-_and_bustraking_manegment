<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * رفع ملف واحد مع tracking
     */
    public function upload(
        UploadedFile $file,
        string $folder,
        ?string $prefix = null,
        string $disk = 'public'
    ): array {
        $fileName = $this->generateFileName($file, $prefix);

        $path = $file->storeAs(
            $folder,
            $fileName,
            $disk
        );

        return [
            'disk' => $disk,
            'path' => $path,
            'file_name' => $fileName,
            'original_name' => $file->getClientOriginalName(),
            'extension' => $file->getClientOriginalExtension(),
            'size' => $file->getSize(),
        ];
    }

    /**
     * رفع مجموعة ملفات (موحدة الشكل)
     */
    public function uploadMultiple(array $files, string $folder): array
    {
        $uploaded = [];

        foreach ($files as $key => $file) {
            if (!$file instanceof UploadedFile) continue;

            $uploaded[$key] = $this->upload(
                $file,
                $folder,
                $key
            );
        }

        return $uploaded;
    }

    /**
     * حذف ملف واحد
     */
    public function delete(string $path, string $disk = 'public'): bool
    {
        if (!Storage::disk($disk)->exists($path)) {
            return false;
        }

        return Storage::disk($disk)->delete($path);
    }

    /**
     * حذف مجموعة ملفات
     */
    public function deleteMultiple(array $files): void
    {
        foreach ($files as $file) {

            $this->delete(
                $file['path'] ?? $file
            );
        }
    }

    /**
     * Rollback كامل (مهم جداً للـ transactions)
     */
    public function rollback(array $uploadedFiles): void
    {
        foreach ($uploadedFiles as $file) {
            $this->delete($file['path'] ?? $file);
        }
    }

    /**
     * توليد اسم ملف احترافي
     */
    private function generateFileName(UploadedFile $file, ?string $prefix): string
    {
        $prefix = $prefix ? $prefix . '_' : '';

        return $prefix .
            Str::uuid() .
            '.' .
            $file->getClientOriginalExtension();
    }
}
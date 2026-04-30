<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

trait UserFileTrait
{

    public function uploadFile($request, $name, $folder)
    {
        $file_name = $request->file($name)->getClientOriginalName();
        $path = $request->file($name)->storeAs('attachments', $folder . '/' . $file_name, 'public');
        return $path;
    }

    // دالة جديدة لرفع ملف من UploadedFile مباشرة (بدون Request)
    public function uploadFileDirect(UploadedFile $file, $folder, $customName = null)
    {
        $fileName = $customName ?? $file->getClientOriginalName();
        // إزالة المسافات والأحرف الخاصة من اسم الملف
        $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
        
        $path = $file->storeAs('attachments/' . $folder, $fileName, 'public');
        return $path;
    }

    // دالة لرفع عدة ملفات
    public function uploadMultipleFiles($files, $folder)
    {
        $paths = [];
        foreach ($files as $key => $file) {
            $paths[$key] = $this->uploadFileDirect($file, $folder . '/' . $key);
        }
        return $paths;
    }

    public function deleteFile($name)
    {
        $exists = Storage::disk('public')->exists($name);

        if ($exists) {
            Storage::disk('public')->delete($name);
        }
    }
    
    // دالة لحذف عدة ملفات
    public function deleteMultipleFiles($paths)
    {
        foreach ($paths as $path) {
            $this->deleteFile($path);
        }
    }
}
<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait FilesTrait
{

    // public function uploadFile($request, $name, $folder)
    // {
    //     $file_name = $request->file($name)->getClientOriginalName();
    //    $path= $request->file($name)->storeAs('attachments', $folder . '/' . $file_name, 'public');
    //    return $path;
    // }
    public function uploadFile($request, $name, $folder)
    {
        $file = $request->file($name);

        // إنشاء اسم فريد مع الحفاظ على الامتداد
        $file_name = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('attachments', $folder . '/' . $file_name, 'public');

        return $path;
    }

    public function deleteFile($name)
    {
        $exists = Storage::disk('public')->exists($name);

        if ($exists) {
            Storage::disk('public')->delete($name);
        }
    }
}

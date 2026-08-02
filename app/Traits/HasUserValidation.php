<?php

namespace App\Traits;

trait HasUserValidation
{
    public function userRules($userId = null): array
    {
        return [
            'name' => 'required|string|max:255',
            // نستخدم $userId لتجنب خطأ التكرار عند التعديل
            'email' => 'required|email|unique:users,email' . ($userId ? ",$userId" : ""),
            'country' => 'nullable|string',
            'state' => 'nullable|string', // المديرية أو المحافظة
            'city' => 'nullable|string',
            'neighborhood' => 'nullable|string',
            'street' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'required|string|max:20|min:9|unique:users,phone' . ($userId ? ",$userId" : ""),
            'username' => 'nullable|string|max:255|unique:users,username' . ($userId ? ",$userId" : ""),
            // كلمة المرور مطلوبة فقط عند الإنشاء
            'password' => $userId ? 'nullable|string|min:6' : 'required|string|min:6',
            // 'user_type' => 'required|string|in:student,parent,teacher',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:10120',
            'blood_id' => 'nullable|integer|exists:blood_groups,id',
            'birthdate' => 'nullable|date', // حددنا أنه تاريخ
            'gender' => 'nullable|string|in:male,female',
        ];
    }
}

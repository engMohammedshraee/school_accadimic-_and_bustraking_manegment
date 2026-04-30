<?php

namespace App\Http\Requests\Bus;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $busId = $this->route('bus');
        // dd($busId);

        return [
            // Bus data
            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('buses', 'plate_number')->ignore($busId)
            ],
            'capacity' => 'required|integer|min:1|max:100',
            'bus_number' => 'nullable|integer',
            'status' => 'required|in:active,inactive,maintenance',
            'busAdmin_id' => 'required|integer|exists:teachers,id',

            // Driver data
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->driver_id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|max:5120',

            // Documents
            'license_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'guarantee_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'criminal_record_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'contract_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

            // Delete flags
            'delete_license' => 'nullable|boolean',
            'delete_guarantee' => 'nullable|boolean',
            'delete_criminal_record' => 'nullable|boolean',
            'delete_contract' => 'nullable|boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'plate_number' => 'رقم اللوحة',
            'capacity' => 'السعة',
            'bus_number' => 'رقم الباص',
            'status' => 'الحالة',
            'busAdmin_id' => 'مشرف الباص',
            'name' => 'اسم السائق',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الجوال',
            'password' => 'كلمة المرور',
            'photo' => 'الصورة الشخصية',
            'license_file' => 'رخصة القيادة',
            'guarantee_file' => 'ضمان السائق',
            'criminal_record_file' => 'شهادة لا سوابق',
            'contract_file' => 'عقد العمل',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'unique' => 'هذا :attribute مستخدم بالفعل.',
            'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صالحاً.',
            'min' => 'حقل :attribute يجب أن يكون على الأقل :min أحرف.',
            'file' => 'حقل :attribute يجب أن يكون ملفاً صالحاً.',
            'image' => 'حقل :attribute يجب أن يكون صورة.',
            'mimes' => 'حقل :attribute يجب أن يكون من نوع: :values.',
            'max' => 'حجم ملف :attribute يجب ألا يتجاوز 5 ميجابايت.',
            'in' => 'حقل :attribute يجب أن يكون أحد القيم: :values.',
        ];
    }
}

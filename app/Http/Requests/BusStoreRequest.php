<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // بيانات الباص
            'plate_number' => 'required|string|max:20|unique:buses,plate_number',
            'capacity' => 'required|integer|min:1|max:100',
            'busAdmin_id' => 'required|integer|exists:teachers,id',
            
            // بيانات السائق
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'photo' => 'nullable|image|max:5120', // 5MB
            
            // الوثائق الأربعة
            'license_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'guarantee_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'criminal_record_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'contract_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];
    }

    public function attributes(): array
    {
        return [
            'plate_number' => 'رقم اللوحة',
            'capacity' => 'السعة',
            'busAdmin_id' => 'مشرف الباص',
            'name' => 'اسم السائق',
            'email' => 'بريد السائق',
            'phone' => 'هاتف السائق',
            'password' => 'كلمة مرور السائق',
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
            'email' => 'حقل :attribute يجب أن يكون بريدًا إلكترونيًا صالحًا.',
            'unique' => 'هذا :attribute مستخدم بالفعل.',
            'min' => 'حقل :attribute يجب أن يكون على الأقل :min أحرف.',
            'file' => 'حقل :attribute يجب أن يكون ملفًا صالحًا.',
            'mimes' => 'حقل :attribute يجب أن يكون من نوع: :values.',
            'max' => 'حجم ملف :attribute يجب ألا يتجاوز 5 ميجابايت.',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'capacity' => (int) $this->capacity,
            'busAdmin_id' => (int) $this->busAdmin_id,
        ]);
    }
}
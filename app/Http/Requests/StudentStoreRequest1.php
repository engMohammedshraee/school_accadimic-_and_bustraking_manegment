<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentStoreRequest1 extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // بيانات الطالب الأساسية (جدول users)
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'nullable|email|unique:users,email',
            'username' => 'nullable|string|unique:users,username',
            'password' => 'required|string|min:6',
            'birthdate' => 'nullable|date',
            'gender' => 'required|string|in:male,female',
            'phone' => 'nullable|string|max:20',

            // بيانات ولي الأمر الأساسية (جدول users)
            'parent_name' => 'required|string|max:255|unique:users,name',
            'parent_email' => 'nullable|email|unique:users,email',
            'parent_username' => 'nullable|string|unique:users,username',
            'parent_password' => 'sometimes|string|min:6',
            'parent_phone' => 'nullable|string|max:20',
            'parent_gender' => 'nullable|string|in:male,female',
            'relation_type' => 'required|string|in:father,mother',

            // البيانات الجغرافية
            'country' => 'nullable|integer|exists:countries,id',
            'state' => 'nullable|integer|exists:states,id',
            'city' => 'nullable|integer|exists:cities,id',
            'address' => 'nullable|string|max:500',

            // بيانات إضافية
            'blood_id' => 'nullable|integer|exists:blood_groups,id',
            'photo' => 'nullable|image|max:2048',
            'parent_photo' => 'nullable|image|max:2048',
            'parent_blood_id' => 'nullable|integer|exists:blood_groups,id',

            // الموقع الجغرافي للمنزل
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'home_address' => 'nullable|string|max:500',

            // البيانات الأكاديمية للطالب
            'school_id' => 'required|integer|exists:schools,id',
            'grade_id' => 'required|integer|exists:grades,id',
            'section_id' => 'nullable|integer|exists:sections,id',
            'bus_id' => 'nullable|integer|exists:buses,id',

            // // أولياء أمور إضافيين
            // 'additional_parent_ids' => 'sometimes|array',
            // 'additional_parent_ids.*' => 'integer|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الطالب مطلوب',
            'name.unique' => 'اسم الطالب مسجل مسبقاً',
            'password.required' => 'كلمة مرور الطالب مطلوبة',
            'password.min' => 'كلمة مرور الطالب يجب أن تكون 6 أحرف على الأقل',
            'gender.required' => 'جنس الطالب مطلوب',
            'gender.in' => 'جنس الطالب يجب أن يكون ذكر أو أنثى',

            'parent_name.required' => 'اسم ولي الأمر مطلوب',
            'parent_name.unique' => 'اسم ولي الأمر مسجل مسبقاً',
            'parent_password.min' => 'كلمة مرور ولي الأمر يجب أن تكون 6 أحرف على الأقل',
            'parent_gender.required' => 'جنس ولي الأمر مطلوب',
            'parent_gender.in' => 'جنس ولي الأمر يجب أن يكون ذكر أو أنثى',

            'relation_type.required' => 'نوع العلاقة مطلوب',
            'relation_type.in' => 'نوع العلاقة يجب أن يكون أب أو أم',

            'school_id.required' => 'المدرسة مطلوبة',
            'school_id.exists' => 'المدرسة غير موجودة',

            'grade_id.required' => 'الصف الدراسي مطلوب',
            'grade_id.exists' => 'الصف الدراسي غير موجود',

            'section_id.exists' => 'الفصل الدراسي غير موجود',
            'bus_id.exists' => 'الحافلة غير موجودة',

            'email.unique' => 'البريد الإلكتروني للطالب مسجل مسبقاً',
            'username.unique' => 'اسم المستخدم للطالب مسجل مسبقاً',
            'parent_email.unique' => 'البريد الإلكتروني لولي الأمر مسجل مسبقاً',
            'parent_username.unique' => 'اسم المستخدم لولي الأمر مسجل مسبقاً',

            'latitude.between' => 'خط العرض يجب أن يكون بين -90 و 90',
            'longitude.between' => 'خط الطول يجب أن يكون بين -180 و 180',

            'photo.image' => 'صورة الطالب يجب أن تكون ملف صورة',
            'photo.max' => 'حجم صورة الطالب يجب أن لا يتعدى 2 ميجابايت',
            'parent_photo.image' => 'صورة ولي الأمر يجب أن تكون ملف صورة',
            'parent_photo.max' => 'حجم صورة ولي الأمر يجب أن لا يتعدى 2 ميجابايت',

            'blood_id.exists' => 'فصيلة الدم غير موجودة',
            'parent_blood_id.exists' => 'فصيلة الدم لولي الأمر غير موجودة',
            'country.exists' => 'الدولة غير موجودة',
            'state.exists' => 'المحافظة غير موجودة',
            'city.exists' => 'المدينة غير موجودة',
        ];
    }
}

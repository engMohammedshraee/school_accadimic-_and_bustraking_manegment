<?php

namespace App\Http\Requests;

use App\Traits\HasUserValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class StudentStoreRequest extends FormRequest
{
    use HasUserValidation;
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // dd($this->all());
        return  [
            // بيانات الطالب الأساسية (جدول users)
            'username' => 'nullable|string|unique:users,username',
            'password' => 'nullable|string|min:6',
            'birthdate' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'phone' => 'nullable|string|max:20|min:9',
            'parents_ids' => 'required|array|max:255',
            'parents_ids.*' => 'integer|exists:guardians,id',
            // البيانات الجغرافية
            'country' => 'required|string',

            'address' => 'required|string|max:500',

            // بيانات إضافية
            'blood_id' => 'nullable|integer|exists:blood_groups,id',
            'photo' => 'nullable|image|max:2048',
            // الموقع الجغرافي للمنزل

            // البيانات الأكاديمية للطالب
            // 'school_id' => 'required|integer|exists:schools,id',
            'stage_id' => 'required|integer|exists:stages,id',
            'grade_id' => 'required|integer|exists:grades,id',
            'section_id' => 'nullable|integer|exists:sections,id',
            'bus_id' => 'nullable|integer|exists:buses,id',
            // 'year_admitted' => 'date'

           
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        // طباعة الأخطاء مباشرة
        dd([
            'message' => 'فشل التحقق من صحة البيانات',
            'errors' => $validator->errors()->toArray(),
            'submitted_data' => $this->all()
        ]);
    }
    public function messages(): array
    {
        return [
            'name.required' => 'اسم الطالب مطلوب',
            'password.required' => 'كلمة مرور الطالب مطلوبة',
            'password.min' => 'كلمة مرور الطالب يجب أن تكون 6 أحرف على الأقل',
            'gender.required' => 'جنس الطالب مطلوب',
            'gender.in' => 'جنس الطالب يجب أن يكون ذكر أو أنثى',


            'school_id.required' => 'المدرسة مطلوبة',
            'school_id.exists' => 'المدرسة غير موجودة',
            'stage_id.required' => 'المرحلة الدراسية مطلوبة',
            'stage_id.exists' => 'المرحلة الدراسية غير موجودة',

            'grade_id.required' => 'الصف الدراسي مطلوب',
            'grade_id.exists' => 'الصف الدراسي غير موجود',

            'section_id.exists' => 'الفصل الدراسي غير موجود',
            'bus_id.exists' => 'الحافلة غير موجودة',

            'email.required' => 'البريد الإلكتروني للطالب  مطلوب',
            'email.unique' => 'البريد الإلكتروني للطالب مسجل مسبقاً',

            'username.unique' => 'اسم المستخدم للطالب مسجل مسبقاً',

            'parents_ids.required' => 'يجب اختيار ولي أمر واحد على الأقل',
            'parents_ids.array' => 'بيانات أولياء الأمور غير صحيحة',
            'parents_ids.*.exists' => 'أحد أولياء الأمور المختارين غير موجود',
            'photo.image' => 'صورة الطالب يجب أن تكون ملف صورة',
            'photo.max' => 'حجم صورة الطالب يجب أن لا يتعدى 2 ميجابايت',

            'blood_id.exists' => 'فصيلة الدم غير موجودة',
            'country' => 'الدولة غير موجودة',
            'state' => 'المحافظة غير موجودة',
            'city' => 'المدينة غير موجودة',
        ];
    }
}

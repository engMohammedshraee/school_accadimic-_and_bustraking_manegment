<?php

namespace App\Http\Requests\Teacher;

use App\Models\Teacher;
use App\Traits\HasUserValidation;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class TeacherRequest extends FormRequest
{
    use HasUserValidation;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       $teacher_id = $this->route('teacher');
        $userId = null;

        if ($teacher_id) {
            $teacher= Teacher::find($teacher_id);
            $userId = $teacher?->user_id; // safe operator
        }

        return array_merge($this->userRules($userId), [
            'specilaiz'     => ['required', 'string', 'max:255'],
            'expirt_years'  => ['nullable', 'integer', 'min:0'],
            'degree'        => ['required', 'in:Dib,Bic,master,dr'],
            'salary' => 'nullable|integer',
            'university_certificate' =>      'nullable|image|mimes:jpg,jpeg,png|max:10120',
            'contract_image' =>     'nullable|image|mimes:jpg,jpeg,png|max:10120',
            'Cv_image' =>     'nullable|image|mimes:jpg,jpeg,png|max:10120',
        ]);
    }
    public function failedValidation(Validator $validator)
    {
        dd([
            'message' => 'فشل التحقق من صحة البيانات',
            'errors' => $validator->errors()->toArray(),
            'submitted_data' => $this->all()
        ]);
    }
    public function messages(): array
    {
        return [
            // الاسم
            'name.required' => 'حقل الاسم بالكامل مطلوب ولا يمكن تركه فارغاً.',
            'name.string' => 'الاسم يجب أن يكون نصاً صحيحاً.',
            'name.max' => 'الاسم طويل جداً، يرجى اختصاره لأقل من 255 حرفاً.',

            // البريد الإلكتروني
            'email.required' => 'البريد الإلكتروني مطلوب لعملية التسجيل.',
            'email.email' => 'يرجى إدخال بريد إلكتروني بصيغة صحيحة (مثال: example@mail.com).',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل في النظام.',

            // المدينة والمديرية
            'city.required' => 'يرجى اختيار المدينة.',
            'state.string' => 'اسم المديرية/المحافظة يجب أن يكون نصاً.',

            // الهاتف
            'phone.required' => 'رقم الهاتف مطلوب للتواصل.',
            'phone.min' => 'رقم الهاتف يجب ألا يقل عن 9 أرقام.',
            'phone.max' => 'رقم الهاتف طويل جداً.',
            'phone.unique' => 'رقم الهاتف هذا مسجل مسبقاً لمستخدم آخر.',

            // اسم المستخدم
            'username.unique' => 'اسم المستخدم هذا محجوز، اختر اسماً آخر.',

            // كلمة المرور
            'password.required' => 'يجب تعيين كلمة مرور للحساب الجديد.',
            'password.min' => 'لحماية الحساب، يجب ألا تقل كلمة المرور عن 6 أحرف.',

            // نوع المستخدم
            'user_type.required' => 'يجب تحديد دور المستخدم (طالب، معلم، أو ولي أمر).',
            'user_type.in' => 'القيمة المختارة لنوع المستخدم غير صحيحة.',

            // الصورة الشخصية
            'photo.image' => 'الملف المرفق يجب أن يكون صورة.',
            'photo.mimes' => 'تنسيقات الصور المسموحة هي: jpg, jpeg, png.',
            'photo.max' => 'حجم الصورة كبير جداً، الحد الأقصى هو 2 ميجابايت.',
            //صور المرفقات

            'university_certificate.image' => 'الملف المرفق يجب أن يكون صورة.',
            'university_certificate.mimes' => 'تنسيقات الصور المسموحة هي: jpg, jpeg, png.',
            'university_certificate.max' => 'حجم الصورة كبير جداً، الحد الأقصى هو 2 ميجابايت.',
            'contract_image.image' => 'الملف المرفق يجب أن يكون صورة.',
            'contract_image.mimes' => 'تنسيقات الصور المسموحة هي: jpg, jpeg, png.',
            'contract_image.max' => 'حجم الصورة كبير جداً، الحد الأقصى هو 2 ميجابايت.',
            'Cv_image.image' => 'الملف المرفق يجب أن يكون صورة.',
            'Cv_image.mimes' => 'تنسيقات الصور المسموحة هي: jpg, jpeg, png.',
            'Cv_image.max' => 'حجم الصورة كبير جداً، الحد الأقصى هو 2 ميجابايت.',

            // فصيلة الدم
            'blood_id.exists' => 'فصيلة الدم المختارة غير موجودة في سجلاتنا.',

            // تاريخ الميلاد
            'birthdate.date' => 'يرجى إدخال تاريخ ميلاد صحيح.',

            // الجنس
            'gender.in' => 'يرجى اختيار الجنس بشكل صحيح (ذكر/أنثى).',

            // الموقع الجغرافي (خطوط الطول والعرض)
            'latitude.integer' => 'إحداثيات العرض يجب أن تكون رقماً صحيحاً.',
            'longitude.integer' => 'إحداثيات الطول يجب أن تكون رقماً صحيحاً.',

            // العنوان
            'address.max' => 'تفاصيل العنوان يجب ألا تتجاوز 500 حرف.',
        ];
    }
}

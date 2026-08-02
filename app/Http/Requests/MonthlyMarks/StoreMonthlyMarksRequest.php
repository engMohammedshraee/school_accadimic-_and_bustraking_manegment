<?php

namespace App\Http\Requests\MonthlyMarks;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreMonthlyMarksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Adjust authorization logic as needed
        return true;
        // return Auth::check();
        // Or use: return true; if you handle authorization elsewhere
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // dd($this->all());
        return [
            // General information
            'month_number' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
            // 'month_name' => [
            //     'nullable',
            //     'string',
            //     'max:50',
            // ],
            // 'academic_year' => [
            //     'required',
            //     'string',
            //     'regex:/^\d{4}-\d{4}$/',
            // ],
            'term' => [
                'required',
                'int',
                // 'in:term1,term2,term3',
            ],
            
            // Foreign key references
            // 'teacher_id' => [
            //     'required',
            //     'integer',
            //     'exists:teachers,id',
            // ],
         
            // 'grade_id' => [
            //     'required',
            //     'integer',
            //     'exists:grades,id',
            // ],
            // 'section_id' => [
            //     'required',
            //     'integer',
            //     'exists:sections,id',
            // ],
            
            // Grades array validation الدرجات
            'grades' => [
                'required',
                'array',
                'min:1',
            ],
            'grades.*.student_id' => [
                'required',
                'integer',
                'exists:students,id',
                // Optional: Validate student belongs to the specified section
                // Rule::exists('student_section', 'student_id')->where('section_id', $this->section_id),
            ],
            // 'grades.*.subject_id' => [
            //     'required',
            //     'integer',
            //     'exists:subjects,id',
            // ],
            'grades.*.written' => [
                'required',
                'integer',
                'min:0',
                'max:100', // Adjust max value as needed
            ],
            'grades.*.oral' => [
                'required',
                'integer',
                'min:0',
                'max:100', // Adjust max value as needed
            ],
            'grades.*.homework' => [
                'required',
                'integer',
                'min:0',
                'max:100', // Adjust max value as needed
            ],
            'grades.*.attendance' => [
                'required',
                'integer',
                'min:0',
                'max:100', // Adjust max value as needed
            ],
            //    'grades.*.stage_id' => [
            //     'required',
            //     'integer',
            //     'exists:stages,id',
            // ],
            'subject_assignment_id'=>[
                  'required',
                'integer',
                'exists:subject_assignments,id',
            ]
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'month_number.required' => 'رقم الشهر مطلوب',
            'month_number.integer' => 'رقم الشهر يجب أن يكون رقماً صحيحاً',
            'month_number.min' => 'رقم الشهر يجب أن يكون بين 1 و 12',
            'month_number.max' => 'رقم الشهر يجب أن يكون بين 1 و 12',
            
            'academic_year.required' => 'السنة الأكاديمية مطلوبة',
            'academic_year.regex' => 'صيغة السنة الأكاديمية غير صحيحة. استخدم الصيغة: 2024-2025',
            
            'term.required' => 'الفصل الدراسي مطلوب',
            'term.in' => 'الفصل الدراسي يجب أن يكون term1, term2, أو term3',
            
            'teacher_id.required' => 'المعلم مطلوب',
            'teacher_id.exists' => 'المعلم غير موجود في النظام',
            
            'stage_id.required' => 'المرحلة الدراسية مطلوبة',
            'stage_id.exists' => 'المرحلة الدراسية غير موجودة في النظام',
            
            'grade_id.required' => 'الصف الدراسي مطلوب',
            'grade_id.exists' => 'الصف الدراسي غير موجود في النظام',
            
            'section_id.required' => 'الفصل الدراسي مطلوب',
            'section_id.exists' => 'الفصل الدراسي غير موجود في النظام',
            
            'grades.required' => 'يجب إدخال درجات للطلاب',
            'grades.array' => 'صيغة الدرجات غير صحيحة',
            'grades.min' => 'يجب إدخال درجة لطالب واحد على الأقل',
            
            'grades.*.student_id.required' => 'رقم الطالب مطلوب',
            'grades.*.student_id.exists' => 'الطالب غير موجود في النظام',
            'grades.*.student_id.exists_student_section' => 'الطالب غير مسجل في هذا الفصل',
            
            'grades.*.subject_id.required' => 'المادة الدراسية مطلوبة',
            'grades.*.subject_id.exists' => 'المادة الدراسية غير موجودة في النظام',
            
            'grades.*.written.required' => 'الدرجة التحريرية مطلوبة',
            'grades.*.written.integer' => 'الدرجة التحريرية يجب أن تكون رقماً صحيحاً',
            'grades.*.written.min' => 'الدرجة التحريرية يجب أن تكون صفر أو أكثر',
            'grades.*.written.max' => 'الدرجة التحريرية يجب أن تكون 100 أو أقل',
            
            'grades.*.oral.required' => 'الدرجة الشفهية مطلوبة',
            'grades.*.oral.integer' => 'الدرجة الشفهية يجب أن تكون رقماً صحيحاً',
            'grades.*.oral.min' => 'الدرجة الشفهية يجب أن تكون صفر أو أكثر',
            'grades.*.oral.max' => 'الدرجة الشفهية يجب أن تكون 100 أو أقل',
            
            'grades.*.homework.required' => 'درجة الواجبات مطلوبة',
            'grades.*.homework.integer' => 'درجة الواجبات يجب أن تكون رقماً صحيحاً',
            'grades.*.homework.min' => 'درجة الواجبات يجب أن تكون صفر أو أكثر',
            'grades.*.homework.max' => 'درجة الواجبات يجب أن تكون 100 أو أقل',
            
            'grades.*.attendance.required' => 'درجة المواظبة مطلوبة',
            'grades.*.attendance.integer' => 'درجة المواظبة يجب أن تكون رقماً صحيحاً',
            'grades.*.attendance.min' => 'درجة المواظبة يجب أن تكون صفر أو أكثر',
            'grades.*.attendance.max' => 'درجة المواظبة يجب أن تكون 100 أو أقل',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    // public function attributes(): array
    // {
    //     return [
    //         'month_number' => 'رقم الشهر',
    //         'month_name' => 'اسم الشهر',
    //         'academic_year' => 'السنة الأكاديمية',
    //         'term' => 'الفصل الدراسي',
    //         'teacher_id' => 'المعلم',
    //         'stage_id' => 'المرحلة',
    //         'grade_id' => 'الصف',
    //         'section_id' => 'الفصل',
    //         'grades' => 'الدرجات',
    //         'grades.*.student_id' => 'رقم الطالب',
    //         'grades.*.subject_id' => 'المادة الدراسية',
    //         'grades.*.written' => 'الدرجة التحريرية',
    //         'grades.*.oral' => 'الدرجة الشفهية',
    //         'grades.*.homework' => 'درجة الواجبات',
    //         'grades.*.attendance' => 'درجة المواظبة',
    //     ];
    // }

    /**
     * Prepare the data for validation.
     */
    // protected function prepareForValidation(): void
    // {
    //     // Auto-calculate month name if not provided
    //     if (empty($this->month_name) && !empty($this->month_number)) {
    //         $monthNames = [
    //             1 => 'يناير',
    //             2 => 'فبراير',
    //             3 => 'مارس',
    //             4 => 'أبريل',
    //             5 => 'مايو',
    //             6 => 'يونيو',
    //             7 => 'يوليو',
    //             8 => 'أغسطس',
    //             9 => 'سبتمبر',
    //             10 => 'أكتوبر',
    //             11 => 'نوفمبر',
    //             12 => 'ديسمبر',
    //         ];
            
    //         $this->merge([
    //             'month_name' => $monthNames[$this->month_number] ?? null,
    //         ]);
    //     }
        
    //     // Validate that total doesn't exceed maximum if needed
    //     // You can add additional validation logic here
    // }

    /**
     * Additional validation with validator.
     */
    // public function withValidator($validator): void
    // {
    //     $validator->after(function ($validator) {
    //         // Validate that the teacher teaches this subject in this section
    //         if ($this->teacher_id && $this->section_id) {
    //             // Add logic to check if teacher is assigned to this section
    //             // Example: TeacherSection::where('teacher_id', $this->teacher_id)->where('section_id', $this->section_id)->exists()
    //         }
            
    //         // Validate that grades don't exceed maximum total
    //         if ($this->grades) {
    //             foreach ($this->grades as $index => $grade) {
    //                 $total = $grade['written'] + $grade['oral'] + $grade['homework'] + $grade['attendance'];
    //                 $maxTotal = 400; // Adjust based on your system
                    
    //                 if ($total > $maxTotal) {
    //                     $validator->errors()->add(
    //                         "grades.{$index}.total",
    //                         "المجموع الكلي للدرجات ({$total}) يتجاوز الحد الأقصى ({$maxTotal})"
    //                     );
    //                 }
                    
    //                 // Validate duplicate marks for same student, subject, month, and term
    //                 $exists = \App\Models\MonthlyMark::where([
    //                     'student_id' => $grade['student_id'],
    //                     'subject_id' => $grade['subject_id'],
    //                     'month_number' => $this->month_number,
    //                     'academic_year' => $this->academic_year,
    //                     'term' => $this->term, // Note: You'll need to add 'term' column to your table
    //                 ])->exists();
                    
    //                 if ($exists) {
    //                     $validator->errors()->add(
    //                         "grades.{$index}.duplicate",
    //                         "هذا الطالب لديه درجات مسجلة لنفس المادة والشهر والفصل الدراسي"
    //                     );
    //                 }
    //             }
    //         }
    //     });
    // }
}